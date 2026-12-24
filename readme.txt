=== Mhageer Publisher ===
Tags: editorial calendar, content audit, review reminders, featured images, alt text
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find older posts, schedule editorial reviews and spot repeated images from a single screen in the WordPress dashboard.

== Description ==

Mhageer Publisher helps editors keep guides, offers and event listings current. Open Posts > Mhageer Publisher and choose a view.

* All published posts checks 40 posts per page for missing featured images, repeated images and empty alt text.
* Review queue lists overdue posts and reviews scheduled through the next seven days, using the site time zone.
* Unscheduled shows posts last modified at least 180 days ago with no review date, oldest first.

In the post editor, choose a date under Mhageer Editorial review and update the post. Clear the date and update again to remove the reminder. Reminders appear in the dashboard. The plugin never unpublishes articles or sends email.

Image checks use attachment IDs or exact inline URLs. Shared featured images are checked within the current page. Dynamically generated images may be missed. Decorative images can have empty alt text.

No account, tracking or remote scanning service is required. Review dates are stored as _mhp_review post metadata and retained after removal. Clear the dates before uninstalling if you want to remove them.

[Source and issue tracker](https://github.com/mhageeratl-lab/mhageer-publisher)

== Installation ==

1. Install and activate Mhageer Publisher from Plugins.
2. Open Posts > Mhageer Publisher as an editor or administrator.
3. Set a review date on a published post and open the review queue.

== Frequently Asked Questions ==

= Who can use the dashboard? =

Users with permission to edit other authors' posts can open the desk. They see only posts they can edit.

= Does the plugin change my published content? =

No. It stores the review date when you save the post. You decide whether to make changes.

== Changelog ==

= 0.2.2 =
* Use distinct Mhageer Publisher identifiers for the admin page, styles and review form. Existing review dates are preserved.

= 0.2.1 =
* Validate review inputs and add directory documentation.

= 0.2.0 =
* Add the unscheduled queue and last modified dates.
