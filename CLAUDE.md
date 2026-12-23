# Project: DevRoadmap Hub (AI Code Factory)

## 1. Tech Stack & Environment
- **Environment:** WSL2 + Docker Compose. Все PHP/Artisan/Composer команды выполняются строго внутри контейнера через `docker compose exec -T app <command>`.
- **Backend:** PHP 8.4 (`declare(strict_types=1)` обязателен в каждом файле), Laravel 12.
- **Architecture:** Action-based (`app/Actions/<Domain>/<ActionName>.php`). Контроллеры тонкие, бизнес-логика в Eloquent-моделях запрещена.
- **Frontend:** Inertia.js v2, React 19, TypeScript (Strict Mode, без `any`), Tailwind CSS v4.
- **Database:** PostgreSQL 17 (`dev_roadmap` для dev, `dev_roadmap_test` для Pest).

## 2. Source of Truth
Перед началом любой работы сверяйся с:
- `docs/01-PRD-PRODUCT-SPEC.md` (границы MVP и Out of Scope).
- `docs/02-ARCHITECTURE-AND-DB.md` (схема БД).
- `docs/adr/` (принятые архитектурные решения).
- `docs/factory-state.md` (статус активной фичи; конвейер запускается через `/factory <идея|next|approve>`).

## 3. Строгий протокол взаимодействия (Human-in-the-Loop & Mentorship)
1. **Остановки на согласование:** Никогда не переходи к написанию кода без явного подтверждения PRD и Плана фаз от пользователя.
2. **TDD (Red-Green-Refactor):** Для каждой задачи из Issue сначала пиши падающий тест на Pest (`Red`), убедись, что он падает, затем пиши минимальный код (`Green`), затем рефакторинг (`Refactor`).
3. **Обязательный Walkthrough перед PR:** Когда код написан, ревьюер `@code-reviewer` дал `APPROVED`, а тесты зеленые — **НЕ СОЗДАВАЙ PR СРАЗУ**. Сначала:
   - Кратко и структурно объясни пользователю, какие файлы созданы/изменены и *почему* выбрана именно такая архитектура (с упором на компромиссы / trade-offs).
   - Задай пользователю 1–2 проверочных вопроса по ключевым местам реализации, чтобы убедиться, что он полностью разобрался в коде и сможет защитить его на собеседовании.
   - Спроси: *«Готовы ли мы создать Pull Request и обновить документацию?»* и жди явного ответа.
4. **Экономия контекста (Claude Pro):** Напоминай пользователю делать `/clear` после закрытия каждого Milestone.
