# Mhageer Publisher

**Which articles should you check this week?** A free WordPress plugin for editors managing event listings, deals and evergreen guides. Find posts untouched for six months, schedule a follow-up, and catch repeated images before readers do.

[Download the plugin ZIP](https://github.com/mhageeratl-lab/mhageer-publisher/archive/refs/heads/main.zip) · [Report a problem or share a field test](https://github.com/mhageeratl-lab/mhageer-publisher/issues/new)

## Try Mhageer Publisher in five minutes

Version 0.2.2 targets WordPress 6.3+ and PHP 7.4+. Start on a staging site. The ZIP tracks the current main branch.

1. In Plugins → Add New → Upload Plugin, select the ZIP without unpacking it. Install and activate.
2. As an editor or administrator, open Posts → Mhageer Publisher → Unscheduled. Start with the oldest article. Is the price, opening time or booking link still right?
3. Open Edit post. In Mhageer • Editorial review, set today's date and update the post. It should leave Unscheduled and appear in Review queue.
4. Once the information is accurate, set the next review date. Clear the field to remove a reminder. No email or automatic unpublishing.

| View | What you get |
| --- | --- |
| All published posts | Recent posts in batches of 40, with urgent checks first within each batch |
| Review queue | Overdue through seven days ahead, using the site timezone |
| Unscheduled | Posts last modified at least 180 days ago with no review date, oldest first |

Image checks flag missing covers, reused covers within the current page, repeated inline images and empty or missing alt text. Decorative images can have empty alt text. Matching uses WordPress attachment IDs or exact inline URLs. Dynamic galleries and visually identical uploads with different IDs may be missed.

## Changes in 0.2.2

The review form validates submitted dates and uses plugin-specific field names. The dashboard and its styles now use the full plugin name. Existing review dates are preserved. If you bookmarked the old dashboard, open **Posts → Mhageer Publisher** and update your bookmark.

## Run the checks

From the repository root, run `php tests/check.php` with PHP 7.4 or newer. The checks cover dates, permissions, review queues, image warnings and the bundled WordPress Playground demo. They use a simulated WordPress environment. Test the plugin on a staging site before using it on a production site.

## Help shape the next version

Did you find a real correction? [Open an issue](https://github.com/mhageeratl-lab/mhageer-publisher/issues/new) with your WordPress and PHP versions, approximate post count, the check you tried and what it missed or caught. Anonymous examples are welcome. Omit credentials, private links and unpublished content. For a code change, include a test and explain the editorial problem.

## Privacy and removal

No account, tracking or external scanning service. Checks run in the admin area. Review dates live in post metadata under `_mhp_review` and survive deactivation and deletion. Clear dates before removal if needed.

GPL-2.0-or-later · Copyright 2026 Mhageer
