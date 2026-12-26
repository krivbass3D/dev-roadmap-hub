# Техническое задание: AI Code & Content Factory v2.0

## 1. Общие сведения и архитектура
* **Продукт:** DevRoadmap Hub (PHP 8.4, Laravel 12, Inertia.js v2, React 19, TypeScript, PostgreSQL 17).
* **Среда исполнения:** Windows Desktop Claude App + WSL2 + Docker Compose (`COMPOSE_PROJECT_NAME=dev-roadmap-hub`).
* **Ресурсные рамки:** Подписка **Claude Pro** (экономия контекста за счет изоляции тредов и адаптивного роутинга проверок).
* **Архитектурный принцип:** **Координатор (Главный чат) + 1 Фаза = 1 Тред + Визуальный Дашборд**.

## 2. Матрица ролей в интерфейсе Claude Desktop

| Зона интерфейса | Роль | Доступные команды и действия | Жесткие ограничения |
| :--- | :--- | :--- | :--- |
| **Главный чат (слева)** | **Координатор (PM / Tech Lead)** | `/factory plan <идея>`, `/factory approve <slug>`, `/factory dashboard`, `/generate-lesson <путь> <тема>`. | **ЗАПРЕТ** на изменение кода приложения (`app/`, `resources/js/`, `tests/`). |
| **Вкладка «Треды»** | **Исполнители («1 фаза = 1 тред»)** | `/factory run <slug>`, `/factory pr <slug>`. | Строго 1 фаза на 1 тред в ветке `feature/<slug>-phase-<N>`. |
| **Вкладка «Контекст»** | **Память и Спецификации** | Системные инструкции проекта + прикрепленные `docs/prd/<slug>.md` и `docs/plans/<slug>.md`. | Удаление глобального `docs/factory-state.md` (статус хранится в Frontmatter плана). |
| **Вкладка «Представление»** | **Пульт управления** | Закрепленный интерактивный HTML-артефакт дашборда фабрики. | Обновляется Координатором по команде `/factory dashboard`. |

## 3. Жизненный цикл фичи (Машина состояний)
Состояние фичи фиксируется в YAML Frontmatter файла `docs/plans/<slug>.md`:
1. `PLAN_DRAFT` — Координатор провел *Grill-me* (выявил ≥3 edge cases), оценил `risk` (`low` | `medium` | `high`), создал `docs/prd/<slug>.md` и черновик `docs/plans/<slug>.md` (Фаза 1 = *Tracer Bullet*, ≤5 задач, первая задача — тесты Pest).
2. `READY_FOR_PHASE` — Координатор создал на GitHub `Milestones` и `Issues` с защитным лейблом `factory`.
3. `WALKTHROUGH` — Тред-исполнитель реализовал фазу по TDD (`Red-Green-Refactor`), закоммитил ее через гейты `PHPStan Level 8` + `Pest`, прошел ревью `@code-reviewer`, после чего остановился для разбора кода с владельцем. Следующий статус записывается в план до push и попадает в `main` вместе с PR фазы, Issues закрываются при его мерже.
4. `COMPLETED` — Все фазы влиты в `main` через PR, ADR в `docs/adr/` входит в PR последней фазы.

## 4. Детерминированные и вероятностные гейты качества
* **PostToolUse (`format-php.mjs`):** Автоформатирование измененных `.php` файлов через `Laravel Pint` внутри Docker.
* **Stop Hook (`quality-gate.mjs`):** Срабатывает **только** при изменении файлов кода (`app/`, `tests/`, `routes/`, `database/`, `config/`, `resources/js/`), не тормозя работу Координатора с Markdown. Запускает `PHPStan Level 8` и `Pest` (включая `ArchTest.php`) против изолированной БД `dev_roadmap_test`.
* **Git Pre-commit (`.githooks/pre-commit`):** Финальный барьер перед коммитом.
* **LLM-as-a-Judge (`@code-reviewer` на Sonnet):** Проверка архитектуры, контрактных тестов `assertInertia()` (Anti-Self-Grading) и OWASP Security Audit (при `risk: medium/high`).
* **Контент-гейт (`/generate-lesson`):** Валидация сгенерированных `.md` уроков и JSON-квизов через `php artisan content:sync --dry-run`.
