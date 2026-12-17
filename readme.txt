=== LumaTally Editorial Metrics ===
Contributors: leonblake786
Tags: reading-time, word-count, editorial, content, writing
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Track article word counts and show estimated reading times in WordPress, with a simple shortcode for readers.

== Description ==

<a href="https://robthecoinsinvesting.net/">robthecoinsinvesting</a> Editorial Metrics gives site owners and editors a quick way to review content length and estimated reading time.

Features:
* Add an estimated reading-time label with the [lumatally_reading_time] shortcode.
* View word counts in the WordPress Posts and Pages lists.
* View estimated reading times in the same admin lists.
* Uses a 200-words-per-minute estimate, rounded up to at least one minute.
* Performs calculations locally without external services, tracking, or advertisements.

Reading-time values are estimates and may vary by reader and content type.

== Installation ==

1. Upload the `lumatally-editorial-metrics` folder to the `/wp-content/plugins/` directory, or upload the ZIP through Plugins > Add New > Upload Plugin.
2. Activate the plugin through the Plugins screen.
3. Add `[lumatally_reading_time]` to a post or page where you want the estimate to appear.
4. Open Posts or Pages in the dashboard to see the editorial columns.

== Frequently Asked Questions ==

= How do I display the reading-time estimate? =

Add `[lumatally_reading_time]` to the content of a post or page. The shortcode uses the current post or page.

= Does the plugin change saved content? =

No. It reads post content to calculate an estimate and does not modify saved posts or pages.

= Does it send data to an external service? =

No. Calculations are performed locally in WordPress.

== Changelog ==

= 1.0.2 =
* Updated plugin identity and text domain.
* Added the submitting WordPress.org username to the contributors list.
* Shortened the directory description.
* Retained the word-count and reading-time features.
