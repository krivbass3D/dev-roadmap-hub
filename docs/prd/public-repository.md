# PRD: Public repository for recruiters (public-repository)

* **Status:** Approved by the owner on 2026-12-26
* **Date:** 2026-12-26
* **Sources:** `README.md`, `docs/01-PRD-PRODUCT-SPEC.md`

## 1. Goal
A recruiter opens the GitHub repository without an invitation and understands from the README what the project is, how it looks and what stage it is at.

## 2. Scenarios
1. **A recruiter** opens the repository page and sees a short description, the project stage and screenshots of the running application.
2. **A recruiter on a phone** sees the same README, and the screenshots stay readable.
3. **The owner** opens the repository knowing that its history contains no secrets.

## 3. In Scope
* A check of all branches, pull requests and issues for secrets and personal data.
* Desktop and mobile screenshots of the home page in the README.
* A neutral owner description in the product specification: it describes the product, not the owner's plans.
* Changing the repository visibility to public after the pull request is merged.

## 4. Out of Scope
* A link to the site: the site is not deployed. The link is added together with the deployment.
* Translation of the existing Russian documents, issues and pull requests.
* Rewriting Git history: earlier versions of the files stay visible in old commits.
* A license: without one, others may read the code, but the rights stay with the owner.
* Changes to the application itself.

## 5. Edge cases
1. **A secret appears after the first check.** The check is repeated on the merged `main` right before the repository is opened. Any finding stops the opening.
2. **The site link is missing.** The README says that the project is not deployed yet and contains no placeholder link.
3. **The page changes and the screenshots become outdated.** The README names the stage they show. Replacing them is part of the feature that changes the page.
4. **Publishing cannot be undone.** Copies may remain after the repository is made private again, so it is opened only after the merge.

## 6. Acceptance criteria
- [ ] The README shows a desktop and a mobile screenshot, each with a text description.
- [ ] Every image used in the README is stored in the repository and is a valid PNG file.
- [ ] The README states that the project is in early development and not deployed yet.
- [ ] The owner description in the product specification covers only the purpose of the platform.
- [ ] The repeated check of the history finds no real secrets.
- [ ] After the merge, the repository page opens without signing in to GitHub.
