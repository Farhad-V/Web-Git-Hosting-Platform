import { readdir, stat } from 'node:fs/promises'
import { join } from 'node:path'

const directory = new URL('../dist/assets/', import.meta.url)
const budget = 500_000
const files = (await readdir(directory)).filter((file) => file.endsWith('.js'))
if (!files.length) throw new Error('Production JavaScript bundle is missing; run npm run build first.')
const results = await Promise.all(files.map(async (file) => ({ file, bytes: (await stat(new URL(file, directory))).size })))
for (const { file, bytes } of results.sort((left, right) => right.bytes - left.bytes)) {
  console.log(join('dist/assets', file), bytes, 'bytes')
}
const oversized = results.filter(({ bytes }) => bytes > budget)
if (oversized.length) {
  console.error('JavaScript chunk budget exceeded:', oversized)
  process.exitCode = 1
}
