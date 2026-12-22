# Orvec Health + AI Care Coordinator theme

One WordPress theme, two sites (folder name on both servers: `wp-content/themes/ai-care`, installed from this repo by Git Updater):

| Site | What it is | Brand | Pages come from |
|---|---|---|---|
| **orvec.ai** | Product site | Orvec Health (purple) | `inc/pages.php`, `content/*.html`, blog in `inc/posts.php` + `content/blog/` |
| **aicarecoordinator.com** | Feeder: neutral guides about AI care coordinators that link to orvec.ai | AI Care Coordinator (green) | `aicc_feeder_pages()` in `inc/feeder.php`, `content/feeder/*.html`, templates in `feeder/` |

The theme works out which site it is from the install's home URL (`aicc_is_feeder()`), so there is nothing to configure. On the feeder, any old product page, blog post or the blog index redirects (301) to the same path on orvec.ai.

## How changes go live

1. Edit files here and bump `Version:` in `style.css`.
2. Push to `main`.
3. Each site installs the new version through its own Git Updater webhook. Call both (orvec.ai and aicarecoordinator.com); WordPress also auto-updates the theme on both sites when Git Updater sees a new version, but that can take hours:
   `https://SITE/wp-json/git-updater/v1/update/?key=KEY&theme=ai-care&committish=COMMIT_SHA&override=1`
   Each site has its own key.
   Use the full commit SHA: `branch=main` can install a stale copy because GitHub caches the branch zip for a few minutes.
   The key is in that site's Settings > Git Updater > Remote Management. Never commit it; this repo is public.
4. Purge the SiteGround cache (admin bar > Purge SG Cache).

`AICC_VER` in `functions.php` reads the version from `style.css`. A new version re-runs the page installer (`inc/setup.php`), which refreshes page content from `content/*.html` unless a page was edited in WordPress.

## Layout

- `front-page.php`: home page
- `page-coordinator.php`: saved earlier home page (coordinator positioning), served at `/coordinator/`, not indexed
- `inc/pages.php`: page list, titles, descriptions, home FAQ
- `inc/shortcodes.php`: call player, transcript, revenue calculator
- `inc/seo.php`: schema, robots, llms.txt
- `content/*.html`: page bodies
- `assets/`: CSS, JS, images, audio, social images (`assets/img/og/`), EHR logos (`assets/img/ehr/`)
