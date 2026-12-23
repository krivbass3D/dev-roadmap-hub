# Техническая архитектура и схема базы данных

## 1. Технологический стек
* **Backend:** PHP 8.4, Laravel 12 (Strict Types во всех файлах).
* **Frontend:** Inertia.js v2, React 19, TypeScript (Strict Mode), Tailwind CSS v4.
* **Визуализация:** Mermaid.js (диаграммы), Lucide Icons.
* **База данных:** PostgreSQL 17 (поддержка JSONB для квизов и терминов).
* **Качество кода:** PHPStan (Level 8), Pest (Feature & Architecture tests), Laravel Pint.
* **Инфраструктура:** Docker (Multi-stage build), GitHub Actions (CI/CD), **Google Cloud Run (GCR)**.

## 2. Поток данных (Git-First Content Pipeline)
1. Контент хранится в директории `/content` в виде структурированных `.md` файлов с YAML Frontmatter.
2. При деплое (или запуске контейнера в GCR) выполняется команда `php artisan content:sync`.
3. Команда парсит YAML и Markdown, валидирует JSON-блоки квизов и выполняет `upsert` в таблицы `roadmap_nodes`, `lessons` и `quiz_questions`, сохраняя привязанный прогресс пользователя (`user_progress`).

## 3. Схема базы данных (PostgreSQL)

### Таблица `roadmap_nodes`
* `id` (BIGINT, PK)
* `slug` (VARCHAR, UNIQUE) — идентификатор узла (например, `postgres-indexes`).
* `title` (VARCHAR) — название темы.
* `track` (VARCHAR) — enum: `vertical` | `horizontal`.
* `group_name` (VARCHAR) — название этажа (`01-foundation`) или ветки (`ai-rag`).
* `sort_order` (INT) — порядок сортировки.
* `tags` (JSONB) — массив тегов `["PostgreSQL", "SQL"]`.

### Таблица `lessons`
* `id` (BIGINT, PK)
* `node_id` (FK -> `roadmap_nodes.id`, CASCADE)
* `content_html` (TEXT) — скомпилированный Markdown.
* `trade_offs` (JSONB) — поля `when_not_to_use`, `interviewer_expects`, `pivot_topics`.
* `glossary` (JSONB) — массив объектов `[{"en": "...", "de": "...", "ru": "..."}]`.
* `content_hash` (VARCHAR) — SHA-256 хэш файла для пропуска неизмененных файлов при синке.

### Таблица `quiz_questions`
* `id` (BIGINT, PK)
* `lesson_id` (FK -> `lessons.id`, CASCADE)
* `type` (VARCHAR) — enum: `choice` | `recall`.
* `question` (TEXT)
* `payload` (JSONB) — для `choice`: `options`, `correct_index`, `explanation`; для `recall`: `checklist[]`.

### Таблица `user_progress` (Прогресс владельца)
* `id` (BIGINT, PK)
* `node_id` (FK -> `roadmap_nodes.id`, UNIQUE)
* `status` (VARCHAR) — `not_started` | `in_progress` | `mastered`.
* `stability` (FLOAT, default: 0) — параметр памяти FSRS.
* `difficulty` (FLOAT, default: 0) — сложность темы FSRS.
* `reps` (INT, default: 0) — количество повторений.
* `next_review_at` (TIMESTAMP, NULLABLE) — дата следующего повторения.
* `last_reviewed_at` (TIMESTAMP, NULLABLE).
