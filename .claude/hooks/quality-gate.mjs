import { spawnSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import path from 'node:path';

const input = JSON.parse(readFileSync(0, 'utf8'));
const root = process.env.CLAUDE_PROJECT_DIR || input.cwd;

if (input.stop_hook_active) process.exit(0);
if (!existsSync(path.join(root, 'vendor/bin/phpstan')) || !existsSync(path.join(root, 'vendor/bin/pest'))) {
  process.exit(0);
}

const gitStatus = spawnSync('git', ['status', '--porcelain'], { cwd: root, encoding: 'utf8' });
const changedFiles = (gitStatus.stdout || '')
  .split('\n')
  .map((line) => line.slice(3).trim())
  .filter(Boolean);

const hasCodeChanges = changedFiles.some((file) =>
  /^(app|tests|routes|database|config|resources\/js)\//.test(file)
);

if (!hasCodeChanges) process.exit(0);

const phpstan = spawnSync(
  'docker',
  ['compose', 'exec', '-T', 'app', './vendor/bin/phpstan', 'analyse', '--no-progress'],
  { cwd: root, encoding: 'utf8' }
);

if (phpstan.status !== 0) {
  console.error(`❌ PHPStan Level 8 обнаружил ошибки:\n${phpstan.stdout ?? ''}${phpstan.stderr ?? ''}`);
  process.exit(2);
}

const pest = spawnSync(
  'docker',
  ['compose', 'exec', '-T', 'app', './vendor/bin/pest', '--bail'],
  { cwd: root, encoding: 'utf8' }
);

if (pest.status !== 0) {
  console.error(`❌ Тесты Pest не прошли:\n${pest.stdout ?? ''}${pest.stderr ?? ''}`);
  process.exit(2);
}

process.exit(0);
