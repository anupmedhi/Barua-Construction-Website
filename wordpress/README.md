# Local homepage preview
From this directory run `docker compose up -d`, then `docker compose exec -T web php < init-preview.php`. Open http://127.0.0.1:8084. The setup command installs a local database if needed and activates the theme. For a fresh installation, the generated preview username and password are available via `docker compose exec web cat /tmp/barua-preview-login` until the container is recreated. Stop with `docker compose stop`; volumes retain the local database. The compose file and bootstrap are local-only and must not be deployed to Hostinger.

Home and About are local. Run the setup command again on an existing preview to create the About page and enable pretty permalinks. Open http://127.0.0.1:8084/about/. WordPress selects `page-about.php` by slug. Its leadership, values, and milestones live in `content/about.php` inside the theme. Shared links resolve published local pages first; unmigrated destinations still use the public site. No production DNS or deployment workflow changes are required.
## Publishing blog articles

Re-run the local setup command after updating the theme. It assigns Home as the static front page, Blog as the posts page, and configures article URLs as `/blog/%postname%/`. On staging or production, make these same assignments under Settings > Reading and Settings > Permalinks; do not run the local bootstrap there.

In WordPress Admin, use Posts > Add New (not Pages). Give the article a title, slug, excerpt, featured image with alt text, and body. Preview, then publish. Drafts do not appear on the public blog. The listing uses the native posts query and the page size configured in Reading settings. No theme deploy is needed to publish or update a post.
