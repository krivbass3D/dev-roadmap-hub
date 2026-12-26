---
slug: public-repository
title: "Public repository for recruiters"
status: COMPLETED
risk: low
branch: feature/public-repository-phase-1
prd: docs/prd/public-repository.md
current_phase: 1
total_phases: 1
---

# Phase plan: Public repository for recruiters (public-repository)

* **Status:** Approved by the owner on 2026-12-26
* **Date:** 2026-12-26
* **PRD:** `docs/prd/public-repository.md`

## Phase 1. README for recruiters and opening the repository [COMPLETED ✅]
**Branch:** `feature/public-repository-phase-1`
**Result:** the repository is public, and its README shows the running application.

1. **[testing] Failing tests.** The README contains two images with text descriptions, the image files are tracked in Git and are valid PNG files, the README states that the project is not deployed yet, and the product specification contains the neutral owner description.
2. **[frontend] Screenshots.** Capture the home page with the database available at 1280 px and 375 px. Store the files in `docs/images/`.
3. **[frontend] README and product specification.** Add the screenshots and the deployment status. Include the owner's edits to `docs/01-PRD-PRODUCT-SPEC.md`.
4. **[testing] Check before opening.** Repeat the search for secrets in all branches, pull requests and issues.

**Done when:** Pest, PHPStan, Pint and the TypeScript check pass, and the README has been viewed on GitHub.

**After the merge:** repeat the check on `main`, change the visibility to public, and open the repository page without signing in.

## Trade-offs
* **Opening now, not after the roadmap is built.** Recruiters see one simple page, but also the tests, the checks and the development process.
* **Screenshots are stored in Git.** They work without external services, but each replacement adds to the repository size.

## Risks
* **Publishing cannot be undone.** The search uses text patterns and a review of the matches, not a dedicated scanner.
