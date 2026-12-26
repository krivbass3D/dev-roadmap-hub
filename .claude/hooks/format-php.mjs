import { spawnSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import path from 'node:path';

const input = JSON.parse(readFileSync(0, 'utf8'));
const file = input.tool_input?.file_path;
const root = process.env.CLAUDE_PROJECT_DIR || input.cwd;

if (!file?.endsWith('.php')) process.exit(0);

const normalizedFile = file.replace(/\\/g, '/');
const normalizedRoot = root.replace(/\\/g, '/');
const relative = path.posix.relative(normalizedRoot, path.posix.resolve(normalizedRoot, normalizedFile));

if (relative.startsWith('..') || path.posix.isAbsolute(relative)) process.exit(0);
if (!existsSync(path.join(root, relative))) process.exit(0);
if (!existsSync(path.join(root, 'vendor/bin/pint'))) process.exit(0);

const result = spawnSync(
  'docker',
  ['compose', 'exec', '-T', 'app', './vendor/bin/pint', relative, '--quiet'],
  { cwd: root, encoding: 'utf8' },
);

if (result.status !== 0) {
  console.error(`Pint не отформатировал ${relative}:\n${result.error?.message ?? ''}${result.stdout ?? ''}${result.stderr ?? ''}`);
  process.exit(2);
}
