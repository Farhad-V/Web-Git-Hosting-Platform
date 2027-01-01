/* Real isolated API + native HTTP Git + compiled-app browser journey. */
const assert = require('node:assert/strict')
const { execFileSync } = require('node:child_process')
const fs = require('node:fs')
const os = require('node:os')
const path = require('node:path')
const { chromium } = require('playwright-core')
const bundled = require('@sparticuz/chromium').default
const { AxeBuilder } = require('@axe-core/playwright')

const origin = new URL(process.env.QA_BASE_URL || 'http://127.0.0.1:4173')
const gitOrigin = new URL(process.env.QA_GIT_URL || 'http://127.0.0.1:8000')
assert.equal(origin.hostname, '127.0.0.1')
assert.equal(gitOrigin.hostname, '127.0.0.1')
const temporary = fs.realpathSync(os.tmpdir())
const evidence = path.resolve(process.env.QA_CAPTURE_DIR || '')
assert.ok(evidence.startsWith(temporary + path.sep))
fs.mkdirSync(evidence, { recursive: true })
const token = process.env.QA_OWNER_PAT
assert.ok(token?.startsWith('gitforge_pat_'), 'Supply the synthetic owner PAT in the isolated fixture.')
const gitEnv = {
  ...process.env,
  GIT_TERMINAL_PROMPT: '0',
  GIT_CONFIG_COUNT: '1',
  GIT_CONFIG_KEY_0: 'http.extraHeader',
  GIT_CONFIG_VALUE_0: 'Authorization: Basic ' + Buffer.from('qa-owner:' + token).toString('base64'),
}
const identity = (account) => ({ email: `${account}@example.test`, password: 'Synthetic-Audit-123!' })
const browserLogin = async (browser, width, account) => {
  const context = await browser.newContext({ viewport: { width, height: width === 1280 ? 800 : 844 } })
  const page = await context.newPage()
  const { email, password } = identity(account)
  await page.goto(new URL('/login', origin).href)
  await page.getByLabel('Email address').fill(email)
  await page.getByLabel('Password', { exact: true }).fill(password)
  await page.getByRole('button', { name: 'Sign in', exact: true }).click()
  await page.waitForURL('**/dashboard')
  return { context, page }
}

const nav = async (page, name) => page.getByRole('navigation', { name: 'Repository navigation' }).getByRole('button', { name, exact: true }).click()
const protectedPanel = page => page.getByRole('region', { name: 'Protected branch requirements' })
const results = []
async function scan(page, name, captureWidth) {
  const dimensions = await page.evaluate(() => ({ full: document.documentElement.scrollWidth, viewport: innerWidth }))
  assert.ok(dimensions.full <= dimensions.viewport + 1, `${name} overflow: ${dimensions.full}/${dimensions.viewport}`)
  if (dimensions.viewport <= 390 && ['blocked', 'reviewer', 'merged'].includes(name)) {
    const heading = await page.getByRole('heading', { name: /Protected synthetic proposal/ }).boundingBox()
    assert.ok(heading && heading.width > dimensions.viewport * 0.55, 'PR heading is squeezed at a narrow viewport.')
  }
  for (const dark of [false, true]) {
    const toggle = page.getByRole('button', { name: dark ? 'Switch to dark mode' : 'Switch to light mode' })
    if (await toggle.count()) await toggle.click()
    const result = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa']).analyze()
    results.push({ name, width: dimensions.viewport, dark, violations: result.violations.map(v => ({ id: v.id, nodes: v.nodes.map(n => n.target) })) })
    fs.writeFileSync(path.join(evidence, 'findings.json'), JSON.stringify(results, null, 2))
    if (dimensions.viewport === captureWidth) {
      await page.evaluate(() => window.scrollTo(0, 0))
      await page.screenshot({ path: path.join(evidence, `${dimensions.viewport}-${name}-${dark?'dark':'light'}.png`), fullPage: true })
    }
  }
}

async function journey(browser, width) {
  const name = `qa-protected-${Date.now().toString(36)}-${width}`
  const owner = await browserLogin(browser, width, 'qa-owner')
  const reviewer = await browserLogin(browser, width, 'qa-reviewer')
  const errors = []
  owner.page.on('pageerror', e => errors.push(e.message))
  reviewer.page.on('pageerror', e => errors.push(e.message))
  const work = fs.mkdtempSync(path.join(temporary, 'gitforge-protected-work-'))
  const clone = path.join(work, 'verified-clone')
  const git = (...args) => execFileSync('git', ['-C', work, ...args], { env: gitEnv, stdio: 'pipe', encoding: 'utf8' }).trim()
  try {
    await owner.page.getByRole('button', { name: 'New repository' }).click()
    await owner.page.getByLabel('Repository name').fill(name)
    await owner.page.getByRole('dialog').getByRole('button', { name: 'Create repository', exact: true }).click()
    await owner.page.getByRole('link', { name: 'qa-owner/' + name }).click()
    await owner.page.getByRole('heading', { name: 'qa-owner/' + name }).waitFor()
    const repoUrl = new URL(`/qa-owner/${name}.git`, gitOrigin).href
    git('init', '-b', 'main')
    git('config', 'user.name', 'Synthetic QA')
    git('config', 'user.email', 'owner@example.test')
    fs.writeFileSync(path.join(work, 'README.md'), 'Initial fixture.\n')
    git('add', 'README.md')
    git('commit', '-m', 'Initial fixture')
    git('remote', 'add', 'origin', repoUrl)
    git('push', 'origin', 'main')
    git('checkout', '-b', 'feature')
    fs.writeFileSync(path.join(work, 'README.md'), 'Proposed synthetic review.\n')
    git('commit', '-am', 'Proposed review')
    git('push', 'origin', 'feature')
    await owner.page.reload()
    await nav(owner.page, 'Settings')
    await owner.page.getByLabel('Nominated reviewer username').fill('qa-reviewer')
    await owner.page.getByLabel('Branch to protect').selectOption('main')
    await owner.page.getByRole('button', { name: 'Save branch protection' }).click()
    await owner.page.getByText(/Reviewer: @qa-reviewer/).waitFor()
    await scan(owner.page, 'settings', width)
    if (width === 390) {
      await owner.page.setViewportSize({ width: 320, height: 844 })
      await scan(owner.page, 'settings', width)
      await owner.page.setViewportSize({ width, height: 844 })
    }
    await nav(owner.page, 'Branches')
    await owner.page.getByText('Protected', { exact: true }).waitFor()
    assert.throws(() => git('push', 'origin', 'HEAD:refs/heads/main'), /Command failed/)
    await nav(owner.page, 'Pull requests')
    await owner.page.getByRole('button', { name: 'New pull request' }).click()
    await owner.page.getByLabel('Base branch').selectOption('main')
    await owner.page.getByLabel('Compare branch').selectOption('feature')
    await owner.page.getByLabel('Pull request title').fill('Protected synthetic proposal')
    await owner.page.getByRole('button', { name: 'Open pull request', exact: true }).click()
    const ownerPanel = protectedPanel(owner.page)
    await ownerPanel.getByText('Merge blocked until both requirements pass.').waitFor()
    assert.ok(await owner.page.getByRole('button', { name: 'Merge pull request' }).isDisabled())
    assert.equal(await owner.page.getByRole('button', { name: 'Approve current commit' }).count(), 0)
    await ownerPanel.getByRole('button', { name: 'Run required checks' }).click()
    await ownerPanel.getByText('success', { exact: true }).waitFor()
    await scan(owner.page, 'blocked', width)

    await reviewer.page.reload()
    await reviewer.page.getByRole('link', { name: 'qa-owner/' + name }).click()
    await reviewer.page.getByRole('heading', { name: 'qa-owner/' + name }).waitFor()
    assert.equal(await reviewer.page.getByRole('button', {name:'Settings',exact:true}).count(), 0)
    await nav(reviewer.page, 'Pull requests')
    await reviewer.page.getByRole('button', { name: /Protected synthetic proposal/ }).click()
    const reviewPanel = protectedPanel(reviewer.page)
    await reviewPanel.getByRole('button', { name: 'Request changes' }).click()
    await reviewPanel.getByText('changes requested', { exact: true }).waitFor()
    await reviewPanel.getByRole('button', { name: 'Approve current commit' }).click()
    await reviewPanel.getByText('approved', { exact: true }).waitFor()
    assert.equal(await reviewer.page.getByRole('button', { name: 'Merge pull request' }).count(), 0)
    assert.equal(await reviewer.page.getByRole('button', { name: 'Run required checks' }).count(), 0)
    await scan(reviewer.page, 'reviewer', width)

    // Update the actual source ref through authenticated native Git HTTP.
    fs.writeFileSync(path.join(work, 'README.md'), 'Updated source after the first approval.\n')
    git('commit', '-am', 'Source changed after approval')
    const newHead = git('rev-parse', 'HEAD')
    git('push', 'origin', 'feature')
    await owner.page.getByRole('button', { name: 'Refresh comparison' }).click()
    await ownerPanel.getByText('stale', { exact: true }).first().waitFor()
    assert.ok(await owner.page.getByRole('button', { name: 'Merge pull request' }).isDisabled())
    await ownerPanel.getByRole('button', { name: 'Run required checks' }).click()
    await ownerPanel.getByText('success', { exact: true }).waitFor()
    await reviewer.page.getByRole('button', { name: 'Refresh comparison' }).click()
    await reviewPanel.getByText('stale', { exact: true }).first().waitFor()
    await reviewPanel.getByRole('button', { name: 'Approve current commit' }).click()
    await reviewPanel.getByText('Requirements satisfied.').waitFor()
    if (width === 390) {
      await reviewer.page.setViewportSize({ width: 320, height: 844 })
      await scan(reviewer.page, 'reviewer', width)
      await reviewer.page.setViewportSize({ width, height: 844 })
    }
    await owner.page.getByRole('button', { name: 'Refresh comparison' }).click()
    await ownerPanel.getByText('Requirements satisfied.').waitFor()
    await owner.page.getByRole('button', { name: 'Merge pull request' }).click()
    await owner.page.getByRole('button', { name: 'Confirm merge' }).click()
    await owner.page.getByText(/Protected merge: review and successful Actions run/).waitFor()
    await scan(owner.page, 'merged', width)
    execFileSync('git', ['clone', repoUrl, clone], { env: gitEnv, stdio: 'pipe' })
    assert.equal(fs.readFileSync(path.join(clone, 'README.md'), 'utf8'), 'Updated source after the first approval.\n')
    const parents = execFileSync('git', ['-C', clone, 'rev-list', '--parents', '-1', 'HEAD'], { encoding: 'utf8' }).trim().split(' ')
    assert.equal(parents.length, 3)
    assert.equal(parents[2], newHead)
    assert.deepEqual(errors, [])
    console.log(`PASS: real protected merge, stale review/check invalidation, authorized clone and exact reviewed second parent at ${width}px`)
  } finally {
    await owner.context.close()
    await reviewer.context.close()
    fs.rmSync(work, { recursive: true, force: true })
  }
}

async function run() {
  const browser = await chromium.launch({ executablePath: await bundled.executablePath(), args: bundled.args, headless: true })
  try {
    console.log('Chromium:', browser.version())
    const widths = (process.env.QA_WIDTHS || '1280,390').split(',').map(Number)
    assert.ok(widths.length && widths.every(width => [1280, 390].includes(width)))
    for (const [index, width] of widths.entries()) {
      // The API intentionally rate-limits authenticated requests to 60/minute.
      // Do not disable that policy merely to accelerate consecutive QA journeys.
      if (index > 0) await new Promise(resolve => setTimeout(resolve, 61_000))
      await journey(browser, width)
    }
    assert.equal(results.filter(r => r.violations.length).length, 0)
    console.log(`PASS: ${results.length} real page/theme/viewport accessibility scans; no detected rule violations or global overflow.`)
  } finally { await browser.close() }
}
run().catch(error => { console.error(error.message); process.exitCode = 1 })
