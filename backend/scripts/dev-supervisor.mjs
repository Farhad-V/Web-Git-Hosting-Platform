import { spawn } from 'node:child_process'
import { openSync, closeSync, writeFileSync, unlinkSync, existsSync, readFileSync } from 'node:fs'
import { resolve, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'

const backend = resolve(dirname(fileURLToPath(import.meta.url)), '..')

export async function supervise({ lockPath, services, onSignal = process, report = console.log }) {
  // Refuse rather than reclaim an uncertain PID. Never signal unrelated processes.
  let descriptor
  try {
    descriptor = openSync(lockPath, 'wx', 0o600)
  } catch (error) {
    if (error.code === 'EEXIST') {
      throw new Error('A local GitForge supervisor is active or left an uncertain lock. Inspect its PID and children before removing the lock.')
    }
    throw error
  }
  writeFileSync(descriptor, JSON.stringify({ supervisorPid: process.pid, children: [] }))
  closeSync(descriptor)

  const children = []
  let stopping = false
  let exitCode = 0
  let resolveStop
  const stop = new Promise((resolve) => { resolveStop = resolve })
  function shutdown(code) {
    if (stopping) return
    stopping = true
    exitCode = code
    for (const child of children) {
      if (child.exitCode === null && child.signalCode === null) child.kill('SIGTERM')
    }
    resolveStop()
  }
  const onInterrupt = () => shutdown(0)
  onSignal.on('SIGINT', onInterrupt)
  onSignal.on('SIGTERM', onInterrupt)
  try {
    for (const service of services) {
      const environment = { ...process.env }
      delete environment.PHP_CLI_SERVER_WORKERS
      const child = spawn(service.command, service.args, {
        cwd: service.cwd,
        stdio: 'inherit',
        env: environment,
        windowsHide: true,
      })
      children.push(child)
      child.once('error', (error) => { report(`${service.name} failed: ${error.message}`); shutdown(1) })
      child.once('exit', (code, signal) => {
        if (!stopping) {
          report(`${service.name} stopped (${code ?? signal}); stopping local stack. Restart after diagnosis.`)
          shutdown(1)
        }
      })
      writeFileSync(lockPath, JSON.stringify({ supervisorPid: process.pid, children: children.map((item) => item.pid).filter(Boolean) }))
      report(`${service.name} started (PID ${child.pid ?? 'pending'}).`)
    }
    await stop
  } finally {
    shutdown(exitCode)
    const timeout = setTimeout(() => {
      for (const child of children) {
        if (child.exitCode === null && child.signalCode === null) child.kill('SIGKILL')
      }
    }, 5000)
    await Promise.all(children.map((child) => child.exitCode !== null || child.signalCode !== null || !child.pid
      ? Promise.resolve()
      : new Promise((resolve) => child.once('close', resolve))))
    clearTimeout(timeout)
    onSignal.removeListener('SIGINT', onInterrupt)
    onSignal.removeListener('SIGTERM', onInterrupt)
    unlinkSync(lockPath)
  }
  return exitCode
}

export function localServices({ php = process.env.GITFORGE_PHP_BINARY || 'php', workerOnly = false } = {}) {
  const worker = { name: 'Actions worker', command: php, cwd: backend, args: ['artisan', 'queue:work', '--queue=gitforge-actions', '--tries=1', '--timeout=60', '--sleep=1'] }
  if (workerOnly) return [worker]
  return [
    { name: 'Laravel API', command: php, cwd: resolve(backend, 'public'), args: ['-S', '127.0.0.1:8000', '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'] },
    worker,
    { name: 'Vite', command: process.execPath, cwd: resolve(backend, '../frontend'), args: ['node_modules/vite/bin/vite.js'] },
  ]
}

if (process.argv[1] && resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  const legacyPid = resolve(backend, 'storage/app/actions-worker.pid')
  if (existsSync(legacyPid)) {
    const pid = Number(readFileSync(legacyPid, 'utf8').trim())
    if (Number.isSafeInteger(pid) && pid > 0) {
      try {
        process.kill(pid, 0)
        console.error('A legacy Actions worker PID is alive. Verify its identity and stop that worker before supervised startup.')
        process.exit(1)
      } catch (error) {
        if (error.code !== 'ESRCH') throw error
      }
    }
  }
  try {
    process.exitCode = await supervise({
      lockPath: resolve(backend, 'storage/app/gitforge-dev.lock'),
      services: localServices({ workerOnly: process.argv.includes('--worker-only') }),
    })
  } catch (error) {
    console.error(error.message)
    process.exitCode = 1
  }
}
