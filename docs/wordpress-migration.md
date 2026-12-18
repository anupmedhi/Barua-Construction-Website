# Barua Construction: WordPress migration checklist

**Decision:** Build a custom PHP theme for self-hosted WordPress. Keep project content in Git; use WordPress Posts for the blog. No headless frontend, bookings, page builder, paid plugin, or change of domain is required.

**Starting point:** The migration branch is `codex/wordpress-migration`, created from `content-updates`. The existing Next.js static export and GitHub Pages workflow remain the production system until launch. The steps below are planned, not completed.

## 1. Record what must stay the same

- [ ] Compare the branch with the currently deployed revision. Capture desktop and mobile references for Home, About, Projects, Shri Bishnu, and Contact.
- [ ] Inventory page URLs, trailing slashes, section anchors, PDFs, image paths, titles, descriptions, canonical URLs, and social previews. Record the current DNS records and production commit for rollback.
- [ ] Use `data/settings.ts`, `data/about.ts`, and `data/projects.ts` as the starting content. Check that the company office and Shri Bishnu project address remain distinct.
- [ ] Record the behaviours to preserve: navigation, project filters, gallery, plans, FAQs, brochure download, telephone and WhatsApp links.

**Review:** Agree on the reference screenshots and URL list before rewriting templates. No DNS or production credentials needed.

## 2. Set up a local WordPress site

- [ ] Run WordPress with PHP and a local database on a separate local address. Keep the Next.js preview available for side-by-side comparison.
- [ ] Add the theme under `wordpress/wp-content/themes/barua-construction/`. Start with `style.css`, `functions.php`, `index.php`, `header.php`, `footer.php`, `front-page.php`, `template-parts/`, and `assets/`.
- [ ] Document local setup, theme activation, permalink settings, and which pages to create. Exclude credentials, database dumps, WordPress core, uploads, and caches from Git.

**Review:** A fresh local install can activate the theme and render a page with its CSS. The existing site still runs independently.

## 3. Build the PHP homepage first

- [ ] Port the approved logo, teal palette, typography, header, mobile menu, and footer. Enqueue the theme stylesheet and only the scripts needed for interaction.
- [ ] Use the approved Shri Bishnu hero photo with responsive sources, reserved dimensions, and no initial fade from blank. Lazy-load below-the-fold images, not the hero.
- [ ] Port the project cards, company introduction, trust section, statistics, and WhatsApp CTA from the current homepage. Reuse PHP template parts rather than maintaining separate mobile and desktop markup.
- [ ] Compare at 360, 390, 768, and 1440 px. Check menu focus, tap targets, long text, horizontal overflow, and a cold reload on a throttled connection.

**Owner approval:** Review the local homepage on a phone and desktop. Decide which spacing or typography improvements to keep before applying them elsewhere.

## 4. Port the rest of the site

- [ ] About: preserve the approved founder photo and brochure-based company history.
- [ ] Projects: convert the project data to a single version-controlled PHP data source used by both the homepage and listing. Preserve completed projects and status filtering.
- [ ] Shri Bishnu: port, do not redesign. Preserve its URL, RERA number, address, gallery order, full-size floor plans, brochure, FAQ, and WhatsApp destination. Check direct links to each section.
- [ ] Contact: preserve the office address, phone, email, business hours, and map. Use shared settings so future edits update both visible content and structured data.
- [ ] Add a useful 404 page. Compare the migrated routes against the inventory and redirect only URLs that genuinely changed.

**Review:** All existing routes and downloads work without the Next.js runtime; no invented project details or placeholder photography.

## 5. Make blog publishing work without a developer

- [ ] Use native WordPress Posts and the block editor. Configure a static homepage and a posts page at `/blog/`. Set post permalinks to `/blog/%postname%/` and confirm project page URLs are unaffected.
- [ ] Build the post index (`home.php`), article (`single.php`), pagination, and an empty state. Style headings, lists, captions, quotes, and images inside real article content.
- [ ] Give the writer an Editor account, not Administrator. Provide a publishing checklist: title, slug, excerpt, featured image, descriptive alt text, category, SEO description, preview, and publish.
- [ ] Use one free SEO plugin, such as Yoast SEO Free. Decide whether the plugin or theme owns each metadata field; avoid duplicate canonical tags, schema, and sitemaps.

**Review:** An editor drafts, previews, publishes, edits, and unpublishes a test article without a Git commit. Confirm the article renders in the initial HTML and appears on the blog index.

## 6. Make enquiries and operations reliable

- [ ] Replace the current browser-only success state in `components/contact-form.tsx` with a working WordPress form, for example Contact Form 7. Configure validated fields, spam protection, and an authenticated sender; the visitor address belongs in Reply-To.
- [ ] Test a real delivery to the company inbox and an invalid submission. Verify the WhatsApp link separately on a phone.
- [ ] Enable HTTPS, least-privilege accounts, backups for database and media, and a restore procedure. Keep mail credentials and hosting secrets outside the repository.

**Review:** The team receives and can reply to an actual test enquiry. A backup can be restored to a non-production installation.

## 7. Stage and deploy code through Git

- [ ] Check hPanel for existing PHP hosting, database, SSH/SFTP, backups, and space for a separate staging install. Do not buy duplicate hosting. A domain registration alone is not hosting.
- [ ] Create password-protected, noindex staging with a separate database. Store its deployment credentials separately from production credentials.
- [ ] On pull requests, lint PHP, build or validate theme assets, and package only the theme. Deploy a tested artifact to staging; do not sync the entire WordPress installation.
- [ ] Use an explicitly approved production release. Never overwrite blog posts, uploads, configuration, or plugins during a theme deploy. Retain the previous theme artifact.
- [ ] Prove the separation: publish a staging article with an uploaded image, deploy a second theme revision, and verify both survive.

**Review:** The same tested artifact is eligible for production. The existing push-to-main Pages workflow has not inadvertently switched the live domain.

## 8. Launch and verify

- [ ] On staging, compare visual references, crawl routes and assets, validate metadata, and test mobile navigation, form delivery, brochure downloads, and blog publishing. Target Lighthouse 90+ on key templates; record the actual mobile results and resolve regressions.
- [ ] Back up the new installation; tag the last good static revision. Prepare production URLs, certificate, indexing settings, and a DNS rollback record. Do not change mail DNS records.
- [ ] After owner approval, point only the web records to WordPress. Check the apex and www over HTTPS, canonical redirects, sitemap, robots rules, Shri Bishnu links, and a real enquiry from the public domain.
- [ ] Keep the prior GitHub Pages deployment available during verification. If the new site cannot serve critical pages or enquiries, restore the prior web DNS records; allow for DNS caching. For a theme-only regression after launch, redeploy the previous artifact without rolling back editorial content.
- [ ] After acceptance, retire the automatic Pages deployment, document the new release process, and hand over the editor checklist and backup schedule.

**Done means:** Visitors reach the same branded site at the same domain; the team can publish a searchable article and receive an enquiry; developers can ship or roll back a design change without touching either.
