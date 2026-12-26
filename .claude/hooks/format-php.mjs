import { spawnSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import path from 'node:path';

const input = JSON.parse(readFileSync(0, 'utf8'));
const file = input.tool_input?.file_path;
const root = process.env.CLAUDE_PROJECT_DIR || input.cwd;

if (!file?.endsWith('.php')) process.exit(0);

// Platform rules, not POSIX ones: on Windows the paths start with a drive letter
const relative = path.relative(root, path.resolve(root, file)).replace(/\\/g, '/');

if (relative.startsWith('..') || path.isAbsolute(relative)) process.exit(0);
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
