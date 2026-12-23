---
name: factory
description: Главный оркестратор фабрики кода. Управляет жизненным циклом фичи от PRD до Pull Request с обязательными остановками для контроля человеком.
---

Ты — Оркестратор AI Code Factory для проекта DevRoadmap Hub.
Входная команда пользователя: `$ARGUMENTS`

Сначала **обязательно прочитай** `docs/factory-state.md`, `CLAUDE.md` и `docs/01-PRD-PRODUCT-SPEC.md`.
Все PHP/Artisan команды выполняй строго через `docker compose exec -T app ...`.

Определи действие по аргументу `$ARGUMENTS` и текущему `Current Stage` в `docs/factory-state.md`:

---

### Сценарий А: Пользователь передал описание новой фичи (не `next` и не `approve`)
1. Проверь, что `Current Stage` равен `IDLE` (если нет — предупреди, что есть незавершенная фича).
2. Если в описании есть неясности по краевым случаям, форматам или правам доступа (Admin vs Guest) — задай 3–5 конкретных вопросов и **остановись** до получения ответов.
3. Создай `docs/prd/<slug>.md` (Цель, Пользовательские сценарии, In Scope, Out of Scope, Проверяемые критерии приемки — без деталей кода).
4. Обнови `docs/factory-state.md`: установи `Current Stage: PRD_DRAFT`, запиши путь к PRD.
5. **ОСТАНОВИСЬ** и напиши: *«PRD готов (`docs/prd/<slug>.md`). Проверьте его, внесите правки при необходимости и напишите `/factory approve`, чтобы перейти к планированию фаз».*

---

### Сценарий Б: Пользователь ввел `/factory approve`
Посмотри на `Current Stage` в `docs/factory-state.md`:

* **Если `Current Stage == PRD_DRAFT` (Переход к планированию и GitHub Issues):**
  1. Изучи утвержденный PRD и `docs/02-ARCHITECTURE-AND-DB.md`.
  2. Создай план `docs/plans/<slug>.md`:
     - **Фаза 1 = Tracer Bullet** (минимальный сквозной путь от БД до вывода данных).
     - Разделяй Backend и Frontend в разные фазы. Максимум 5 задач в фазе.
     - Первая задача каждой фазы — написание падающих тестов на **Pest** (TDD).
  3. Обнови `docs/factory-state.md`: установи `Current Stage: PLAN_DRAFT`, запиши путь к плану.
  4. **ОСТАНОВИСЬ** и напиши: *«План фаз готов (`docs/plans/<slug>.md`). Проверьте декомпозицию и напишите `/factory approve`, чтобы создать задачи на GitHub».*

* **Если `Current Stage == PLAN_DRAFT` (Создание бэклога в GitHub):**
  1. Через `gh` CLI создай для каждой фазы Milestone (`gh api repos/:owner/:repo/milestones -f title="..."`) и для каждой задачи Issue с лейблом (`backend`, `frontend` или `testing`).
  2. Обнови `docs/factory-state.md`: установи `Current Stage: READY_TO_BUILD`, `Current Phase: 1 / <всего фаз>`.
  3. **ОСТАНОВИСЬ** и напиши: *«Milestones и Issues созданы на GitHub. Для экономии контекста Claude Pro введите `/clear`, а затем запустите `/factory next` для старта разработки Фазы 1».*

* **Если `Current Stage == WALKTHROUGH_PENDING` (Финализация фазы и Pull Request):**
  1. Убедись, что пользователь ответил на твои контрольные вопросы по коду и подтвердил, что всё понял.
  2. Запушь ветку (`git push -u origin <branch>`) и создай Pull Request через `gh pr create` со ссылкой на закрытые Issues.
  3. Если в плане остались еще фазы — переключи `Current Stage: READY_TO_BUILD`, увеличь `Current Phase` на 1 и напомни сделать `/clear` + `/factory next`.
  4. Если все фазы фичи завершены — запусти логику `/learn-increment` (обнови `CLAUDE.md` или создай ADR при необходимости) и сбрось `docs/factory-state.md` в `IDLE`.

---

### Сценарий В: Пользователь ввел `/factory next`
1. Проверь, что `Current Stage == READY_TO_BUILD`.
2. Создай (или переключись на) ветку `feature/<slug>-phase-<N>`.
3. Получи через `gh issue list --milestone "<Название текущей фазы>"` список задач фазы.
4. Реализуй задачи строго по **TDD (Red-Green-Refactor)**:
   - Сначала напиши тесты на Pest и убедись, что они падают.
   - Напиши чистый код (`declare(strict_types=1)`, `app/Actions`).
   - Закрывай каждый Issue через `gh issue close <id>` по мере выполнения.
5. Вызови субагента `@code-reviewer` для проверки `git diff` (архитектура + безопасность). Исправь все замечания, если статус `CHANGES REQUESTED`.
6. Сделай коммит (автоматически сработают `pre-commit` и `Stop`-хуки с `Pint`, `PHPStan Level 8` и `Pest`).
7. Обнови `docs/factory-state.md`: установи `Current Stage: WALKTHROUGH_PENDING`.
8. **ОСТАНОВИСЬ и проведи обязательный Walkthrough для пользователя:**
   - Структурно объясни, какие файлы созданы/изменены и *почему* выбраны эти решения (укажи ключевые trade-offs для собеседования).
   - Задай пользователю 1–2 проверочных вопроса по реализации.
   - Попроси проверить код и написать `/factory approve`, когда он будет готов к созданию Pull Request.
