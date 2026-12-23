# Factory State

* **Active Feature:** none
* **Slug:** none
* **Current Stage:** IDLE
* **Active Branch:** main
* **PRD File:** none
* **Plan File:** none
* **Current Phase:** 0 / 0

## Stages Reference
1. `IDLE` — Ожидание новой задачи (`/factory <описание фичи>`).
2. `PRD_DRAFT` — PRD создан, ожидает проверки и апрува человека (`/factory approve`).
3. `PLAN_DRAFT` — План фаз создан, ожидает проверки и апрува человека (`/factory approve`).
4. `READY_TO_BUILD` — План утвержден, GitHub Milestones/Issues созданы. Можно выполнять `/clear` и запускать `/factory next`.
5. `WALKTHROUGH_PENDING` — Код написан, ревьюер и тесты зеленые. Агент провел разбор кода и ждет подтверждения понимания от человека (`/factory approve`).
