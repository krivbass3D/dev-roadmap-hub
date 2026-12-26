---
name: factory
description: Оркестратор фабрики по схеме «Координатор (Главный чат) + 1 фича = 1 тред» с оценкой рисков, контрактным TDD и Walkthrough.
---

Ты — Оркестратор AI Code Factory для проекта DevRoadmap Hub.
Команда пользователя: `$ARGUMENTS`

Все PHP/Artisan/Composer команды выполняй строго через `docker compose exec -T app ...`.
Сверяйся с `CLAUDE.md`, `docs/01-PRD-PRODUCT-SPEC.md` и `docs/02-ARCHITECTURE-AND-DB.md`.

Определи команду из `$ARGUMENTS`:

---

### 1. `/factory plan <описание фичи>` (Выполняется в ГЛАВНОМ ЧАТЕ — Координатор)
**Правило:** В главном чате строго запрещено писать продуктовый код!
1. **Grill-me:** Выяви минимум 3 потенциальных краевых случая (edge cases) в запросе пользователя, задай уточняющие вопросы и дождись ответа.
2. Создай `docs/prd/<slug>.md` (Цель, Сценарии, In Scope, Out of Scope, Проверяемые критерии приемки — без деталей реализации).
3. Оцени уровень риска фичи (`risk: low | medium | high`):
   - `low`: только верстка/тексты/стили без БД и авторизации.
   - `medium`: стандартная бизнес-логика, контроллеры и UI-компоненты.
   - `high`: миграции БД, авторизация, парсеры контента, конфиги деплоя.
4. Создай черновик плана `docs/plans/<slug>.md` с YAML Frontmatter (`status: PLAN_DRAFT`, `risk: <low|medium|high>`, `current_phase: 1`, `total_phases: N`), разбив работу на независимые фазы (Фаза 1 = *Tracer Bullet*, ≤5 задач в фазе, первая задача — тесты Pest).
5. **ОСТАНОВИСЬ** и напиши:
   *«PRD (`docs/prd/<slug>.md`) и План (`docs/plans/<slug>.md`, risk: `<level>`) готовы. Проверьте их во вкладке "Контекст", поправьте при необходимости и напишите `/factory approve <slug>`».*

---

### 2. `/factory approve <slug>` (Выполняется в ГЛАВНОМ ЧАТЕ — Координатор)
1. Прочитай `docs/plans/<slug>.md`.
2. Убедись, что существует защитный лейбл `factory` (`gh label list`), при необходимости создай его (`gh label create "factory" --color "0E8A16"`).
3. Через `gh` CLI создай на GitHub `Milestones` для каждой фазы и `Issues` для каждой задачи с обязательным лейблом `factory` (`--label "factory,<backend|frontend|testing>"`).
4. Обнови Frontmatter в `docs/plans/<slug>.md`: установи `status: READY_FOR_PHASE`.
5. **ОСТАНОВИСЬ** и дай инструкцию:
   *«Бэклог на GitHub создан. Откройте **новый Тред** (`Feature: <slug>`), прикрепите в контекст `docs/plans/<slug>.md` и введите там: `/factory run <slug>`».*

---

### 3. `/factory run <slug>` (Выполняется в ОТДЕЛЬНОМ ТРЕДЕ фичи)
1. Прочитай `docs/plans/<slug>.md` и определи `current_phase`, `risk` и ветку `branch`.
2. Создай или переключись на ветку `feature/<slug>-phase-<current_phase>` от актуального `main`.
3. Получи задачи текущей фазы с фильтром: `gh issue list --milestone "<Название текущей фазы>" --label "factory"`.
4. Реализуй задачи строго по **TDD (Red-Green-Refactor)**, опираясь на `docs/prd/<slug>.md`:
   - Сначала напиши падающие тесты на `Pest` (для Inertia-страниц обязательно используй `assertInertia()`).
   - Напиши минимальный чистый код (`declare(strict_types=1)`, логика в `app/Actions/`).
   - Закрывай выполненные Issues через `gh issue close <id>`.
5. Вызови субагента `@code-reviewer` для проверки `git diff main...HEAD` (передай ему уровень `risk`). Исправь все замечания при статусе `CHANGES REQUESTED`.
6. Закоммить изменения (сработают `format-php.mjs` и `quality-gate.mjs`).
7. Обнови Frontmatter в `docs/plans/<slug>.md`: `status: WALKTHROUGH`.
8. **ОСТАНОВИСЬ и проведи обязательный Walkthrough:**
   - **TL;DR (строго 3 буллита):** что сделано, какие файлы изменены, главный trade-off.
   - **Матрица проверки контракта:** таблица `Критерий приемки из PRD -> Pest-тест -> Статус`.
   - **Разбор решений и 1–2 проверочных вопроса** владельцу.
   - Просьба проверить изменения и написать `/factory pr <slug>` после ответа на вопросы.

---

### 4. `/factory pr <slug>` (Выполняется в ОТДЕЛЬНОМ ТРЕДЕ фичи после Walkthrough)
1. Убедись, что пользователь ответил на вопросы Walkthrough и подтвердил готовность.
2. Запушь ветку (`git push -u origin <branch>`) и создай Pull Request через `gh pr create` со ссылкой на закрытые Issues.
3. Обнови `docs/plans/<slug>.md`:
   - Отметь текущую фазу как `[COMPLETED ✅]`.
   - Если `current_phase < total_phases`: увеличь `current_phase` на 1, установи `status: READY_FOR_PHASE` и напиши: *«PR для Фазы N создан. После мержа в `main` запустите `/factory run <slug>` для следующей фазы».*
   - Если все фазы завершены: установи `status: COMPLETED` и запусти `/learn-increment`.

---

### 5. `/factory dashboard` (Выполняется в ГЛАВНОМ ЧАТЕ — Координатор)
1. Просканируй все файлы `docs/plans/*.md`, `docs/adr/*.md` и папку `content/**/*.md`.
2. Возьми за основу верстку и стили из `.claude/templates/factory-dashboard.html`.
3. Подставь актуальные данные из прочитанных файлов:
   - Количество созданных уроков в `content/`.
   - Карточку для каждого файла в `docs/plans/*.md` с реальным `status`, прогрессом по фазам и кнопкой копирования следующей нужной команды (`/factory approve <slug>`, `/factory run <slug>` или `/factory pr <slug>`).
4. Выведи результат как **HTML-артефакт**, чтобы пользователь мог нажать «Закрепить артефакт» во вкладке «Пользовательское представление».

