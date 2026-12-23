// PostToolUse: форматирует изменённый PHP-файл через Laravel Pint в контейнере app.
import { spawnSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import path from 'node:path';

const input = JSON.parse(readFileSync(0, 'utf8'));
const file = input.tool_input?.file_path;
const root = process.env.CLAUDE_PROJECT_DIR || input.cwd;

if (!file?.endsWith('.php')) process.exit(0);

// В контейнере проект лежит по другому пути, поэтому передаём путь от корня проекта.
const relative = path.relative(root, path.resolve(root, file));
if (relative.startsWith('..') || path.isAbsolute(relative)) process.exit(0);

// До установки Laravel форматировать нечем.
if (!existsSync(path.join(root, 'vendor/bin/pint'))) process.exit(0);

const result = spawnSync(
  'docker',
  ['compose', 'exec', '-T', 'app', './vendor/bin/pint', relative.split(path.sep).join('/'), '--quiet'],
  { cwd: root, encoding: 'utf8' },
);

if (result.status !== 0) {
  // Код 2 передаёт текст ошибки агенту.
  console.error(`Pint не отформатировал ${relative}:\n${result.error?.message ?? ''}${result.stdout ?? ''}${result.stderr ?? ''}`);
  process.exit(2);
}
