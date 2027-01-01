/* Run only with an isolated local Laravel DB and Git storage fixture. */
const assert = require('node:assert/strict')
const { execFileSync } = require('node:child_process')
const fs = require('node:fs')
const os = require('node:os')
const path = require('node:path')
const { chromium } = require('playwright-core')
const bundled = require('@sparticuz/chromium').default
const { AxeBuilder } = require('@axe-core/playwright')

const origin = new URL(process.env.QA_BASE_URL || 'http://127.0.0.1:4173')
assert.equal(origin.hostname, '127.0.0.1', 'QA must use loopback.')
const temp = fs.realpathSync(os.tmpdir())
const storage = path.resolve(process.env.QA_GIT_ROOT || '')
const capture = path.resolve(process.env.QA_CAPTURE_DIR || '')
for (const directory of [storage,capture]) {
  assert.ok(directory.startsWith(temp + path.sep), 'Only disposable temporary directories are supported.')
}
assert.ok(fs.existsSync(storage), 'Prepare the isolated Git storage.')
fs.mkdirSync(capture,{recursive:true})
const unique = Date.now().toString(36)
const fixtureUsername = 'qa-owner'
const fixtureEmail = 'qa-owner@example.test'
const fixturePassword = 'Synthetic-Audit-123!'

async function run() {
  const browser = await chromium.launch({
    executablePath: await bundled.executablePath(),
    args: bundled.args,
    headless: true,
  })
  const results = []
  try {
    console.log('Chromium:', browser.version())
    for (const width of [1280,390,320]) {
      const context = await browser.newContext({viewport:{width,height:width===1280?800:844}})
      const page = await context.newPage()
      page.on('pageerror', error => results.push({width,pageError:error.message}))
      async function check(name) {
        await page.waitForTimeout(200)
        const dimensions = await page.evaluate(() => ({
          scrollWidth: document.documentElement.scrollWidth,
          viewport: innerWidth,
        }))
        assert.ok(dimensions.scrollWidth <= dimensions.viewport + 1, `${name} overflow at ${width}px`)
        for (const dark of [false,true]) {
          const toggle = page.getByRole('button',{name:dark?'Switch to dark mode':'Switch to light mode'})
          if (await toggle.count()) await toggle.click()
          const {violations} = await new AxeBuilder({page})
            .withTags(['wcag2a','wcag2aa','wcag21a','wcag21aa']).analyze()
          results.push({width,name,dark,violations:violations.map(v=>({id:v.id,impact:v.impact,nodes:v.nodes.map(n=>n.target)}))})
          fs.writeFileSync(path.join(capture,'findings.json'),JSON.stringify(results,null,2))
          if (width !== 320) {
            await page.screenshot({path:path.join(capture,`${width}-${name}-${dark?'dark':'light'}.png`),fullPage:true})
          }
        }
      }
      await page.goto(new URL('/register',origin).href)
      await page.getByLabel('Full name').waitFor()
      await check('register')
      await page.goto(new URL('/login',origin).href)
      await page.getByRole('heading',{name:'Welcome back'}).waitFor()
      await check('login')
      await page.getByLabel('Email address').fill(fixtureEmail)
      await page.getByLabel('Password',{exact:true}).fill(fixturePassword)
      await page.getByRole('button',{name:'Sign in',exact:true}).click()
      await page.getByRole('heading',{name:/Welcome, QA Owner/}).waitFor()
      await check('dashboard')
      const repositoryName=`qa-browser-${unique}-${width}`
      await page.getByRole('button',{name:'New repository'}).click()
      await page.getByLabel('Repository name').fill(repositoryName)
      await page.getByRole('dialog').getByRole('button',{name:'Create repository',exact:true}).click()
      await page.getByRole('link',{name:`${fixtureUsername}/${repositoryName}`}).click()
      await page.getByRole('heading',{name:`${fixtureUsername}/${repositoryName}`}).waitFor()
      const repoId=new URL(page.url()).pathname.match(/\/repositories\/(\d+)$/)[1]
      const work=fs.mkdtempSync(path.join(temp,'gitforge-ui-seed-'))
      try {
        const git=(...args)=>execFileSync('git',['-C',work,...args],{stdio:'ignore'})
        git('init','-b','main')
        git('config','user.name','Synthetic QA')
        git('config','user.email','qa@example.test')
        fs.writeFileSync(path.join(work,'README.md'),'Synthetic GitForge repository. Fictional browser QA record.')
        git('add','README.md')
        git('commit','-m','Initial synthetic commit')
        const bare=fs.realpathSync(path.join(storage,'repositories',repoId+'.git'))
        assert.ok(bare.startsWith(fs.realpathSync(storage)+path.sep))
        git('remote','add','origin',bare)
        git('push','origin','main')
      } finally {
        fs.rmSync(work,{recursive:true,force:true})
      }
      await page.reload()
      await page.getByText('README.md',{exact:true}).first().waitFor()
      await check('repository')
      for (const [tab,name] of [['Branches','branches'],['Pull requests','pulls'],['Actions','actions'],['Commits','commits'],['Tags','tags'],['Settings','settings']]) {
        await page.getByRole('navigation',{name:'Repository navigation'}).getByRole('button',{name:tab,exact:true}).click()
        await check(name)
      }
      await page.goto(new URL('/settings/access-tokens',origin).href)
      await page.getByRole('heading',{name:/Personal access tokens/i}).first().waitFor()
      await check('tokens')
      await context.close()
    }
  } finally { await browser.close() }
  assert.equal(results.length,66)
  assert.equal(results.filter(x=>x.pageError||x.violations?.length).length,0)
  console.log('PASS: 66 viewport/theme/page scans, no detected WCAG A/AA violations, horizontal document overflow, or page errors.')
}

run().catch(error=>{console.error(error);process.exitCode=1})
