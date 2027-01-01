import { test } from 'node:test'
import assert from 'node:assert/strict'
import { mkdtemp, readFile, rm, access } from 'node:fs/promises'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { EventEmitter } from 'node:events'
import { localServices, supervise } from './dev-supervisor.mjs'

test('dedicated queue settings and directly owned processes', () => {
  const services = localServices()
  assert.equal(services.length, 3)
  assert.deepEqual(services[1].args, ['artisan', 'queue:work', '--queue=gitforge-actions', '--tries=1', '--timeout=60', '--sleep=1'])
  assert.deepEqual(localServices({ workerOnly: true }), [services[1]])
})

test('exclusive ownership, failure cleanup, restart and interrupt', async () => {
  const root = await mkdtemp(join(tmpdir(), 'gitforge-supervisor-'))
  const lockPath = join(root, 'lock')
  const onSignal = new EventEmitter()
  const report = () => {}
  const keepAlive = { name: 'long-lived fixture', command: process.execPath, cwd: root, args: ['-e', 'setInterval(()=>{},1000)'] }
  const fail = { name: 'failing fixture', command: process.execPath, cwd: root, args: ['-e', 'setTimeout(()=>process.exit(3),300)'] }
  try {
    const first = supervise({ lockPath, services:[keepAlive,fail], onSignal, report })
    const { children } = JSON.parse(await readFile(lockPath,'utf8'))
    assert.equal(children.length,2)
    await assert.rejects(supervise({lockPath, services:[keepAlive], onSignal, report}), /uncertain lock/)
    assert.equal(await first, 1)
    for (const pid of children) assert.throws(()=>process.kill(pid,0), {code:'ESRCH'})
    await assert.rejects(access(lockPath), {code:'ENOENT'})
    const restarted = supervise({lockPath, services:[keepAlive], onSignal, report})
    onSignal.emit('SIGINT')
    assert.equal(await restarted,0)
    await assert.rejects(access(lockPath), {code:'ENOENT'})
  } finally {
    await rm(root,{recursive:true,force:true})
  }
})
