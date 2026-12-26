---
name: generate-lesson
description: Генерирует Markdown-урок с квизами, схемой Mermaid и глоссарием EN/DE/RU и валидирует его парсером.
---

Тема урока и ветка (vertical/horizontal): `\$ARGUMENTS`

1. Изучи `docs/02-ARCHITECTURE-AND-DB.md` и примеры в `content/`.
2. Создай файл `content/<vertical|horizontal>/<group>/<slug>.md` со структурой:
   - **YAML Frontmatter:** `slug`, `title`, `track`, `group_name`, `sort_order`, `tags`.
   - **Суть технологии (Under the Hood):** Лаконичное объяснение + минимум 1 схема **Mermaid.js**.
   - **Тактика на собеседовании (Trade-offs):** *Когда НЕ использовать*, *Что ждет немецкий/европейский тимлид*, *Куда увести разговор*.
   - **Глоссарий (EN / DE / RU):** Таблица 5–7 ключевых терминов.
   - **Квиз и Active Recall (` ```json quiz `):** Минимум 3 вопроса `choice` (с `explanation`) и 2 карточки `recall` (с массивом `checklist`).
3. Запусти гейт качества контента: `docker compose exec -T app php artisan content:sync --dry-run` и исправь любые ошибки парсинга.
4. **ОСТАНОВИСЬ** и попроси владельца прочитать урок перед коммитом.
