# Project: DevRoadmap Hub (AI Code & Content Factory v2.0)

## 1. Tech Stack & Environment
- **Environment:** Windows Desktop + WSL2 + Docker Compose (`COMPOSE_PROJECT_NAME=dev-roadmap-hub`). Все PHP/Artisan/Composer команды выполняются строго внутри контейнера: `docker compose exec -T app <command>`.
- **Backend:** PHP 8.4 (`declare(strict_types=1)` обязателен), Laravel 12, Action-based архитектура (`app/Actions/<Domain>/<ActionName>.php`). Контроллеры тонкие, бизнес-логика в моделях запрещена.
- **Frontend:** Inertia.js v2, React 19, TypeScript (Strict Mode, без `any`), Tailwind CSS v4.
- **Database:** PostgreSQL 17 (`dev_roadmap` для dev, `dev_roadmap_test` для Pest).

## 2. Архитектура «Координатор + 1 фаза = 1 тред»
- **Главный чат (Координатор):** Только проектирование PRD и планов (`/factory plan`), создание задач на GitHub (`/factory approve`), генерация контента (`/generate-lesson`) и обновление дашборда (`/factory dashboard`). Код приложения здесь НЕ пишется.
- **Отдельный тред (Исполнитель):** Работает строго над одной фазой одной фичи по прикрепленному `docs/plans/<slug>.md` через `/factory run <slug>` и `/factory pr <slug>`. Следующая фаза начинается в новом треде после мержа PR предыдущей.

## 3. Инженерная гигиена и тестирование
- **Git hooks:** Run `git config core.hooksPath .githooks` once per clone. The pre-commit hook runs Pint, PHPStan, `npm run typecheck` and Pest in the `app` container; never bypass it.
- **Fresh clone:** Setup steps live in `README.md`. When you change the environment, update the README in the same PR.
- **README screenshots:** When you change a page shown in the README, replace its images in `docs/images/` in the same PR.
- **Принцип минимализма (Karpathy / Ponytail):** Не создавай лишних абстракций там, где работают встроенные средства Laravel 12, PostgreSQL 17 или нативного HTML5/Tailwind.
- **Проверка слепых зон (Grill-me):** На этапе `/factory plan` Координатор обязан выявить минимум 3 потенциальных edge cases до утверждения плана.
- **Контрактное TDD (Anti-Self-Grading):** Тесты пишутся ДО кода строго по `docs/prd/<slug>.md`. Каждый Inertia-маршрут обязан иметь интеграционный тест `assertInertia()`, проверяющий компонент и структуру пропсов. Запрещены `TODO`, `->skip()` и пустые ассерты.
- **UI-дисциплина:** Для React/Tailwind интерфейса используй чистый инженерный стиль без декоративных фиолетовых градиентов и вложенных рамок.
- **Обязательный Walkthrough перед PR:** Всегда начинай разбор с блока **TL;DR (3 буллита)**, таблицы трассировки `PRD -> Pest-тест`, а затем задай 1–2 проверочных вопроса владельцу.
