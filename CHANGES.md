# Changelog

## 1.3.6 (12/30/26)
* Fixed: On PHP older than 8.1 the plugin now turns itself off with a notice in the Dashboard, instead of taking the whole site down.

## 1.3.5 (12/6/26)
* Changed: Requires PHP 8.1 or newer.
* Changed: Updated the plugin updater to version 6.0.
* Fixed: Notices use Mai Engine's content processing when it is active, and block content no longer gets extra paragraph tags.
* Fixed: [Performance] Images added by shortcodes in a notice were missing lazy loading and responsive image attributes.

## 1.3.4 (5/27/26)
* Changed: Updated the updater for PHP 8.4 support.

## 1.3.3 (5/27/26)
* Changed: Updated blocks to Block API v3 for WP 6.9 compatibility.

## 1.3.2 (12/5/24)
* Changed: Updated the updater.
* Changed: [Performance] Only run ACF filters in back end.
* Fixed: Removed unnecessary ACF block validation.

## 1.3.1 (11/27/23)
* Changed: Updated the updater.

## 1.3.0 (8/28/23)
* Added: [Developers] New filter on the SVG markup.
* Changed: Convert block to block.json syntax.
* Changed: Better handling of inline styles via `wp_add_inline_style()`.
* Changed: Updated the updater.

## 1.2.0 (6/16/23)
* Changed: Mai Notice block now requires Mai Engine and Mai Icons plugin.
* Changed: Icons now loaded via Mai Engine and Mai Icons plugin.
* Changed: Spacing now uses Mai Engine spacing variables.
* Changed: Updated updater.

## 1.1.2 (2/13/21)
* Added: Mai logo icon to updater.

## 1.1.1 (12/11/2)
* Changed: General cleanup for official launch on our site.

## 1.1.0 (10/5/20)
* Added: Now supports notices without an icon.
* Changed: More efficient CSS.

## 1.0.2 (9/3/20)
* Changed: Use Mai Theme v2 border and shadow custom properties to inherit styling.

## 1.0.1 (9/2/20)
* Changed: Better formatting of content directly from shortcode and helper function.
* Fixed: Shortcode not passing content correctly.

## 1.0.0 (9/2/20)
* Added: Major update to support inner blocks. No longer uses WYSIWYG editor. Existing instances of the block show a notice to copy and paste your content out of the field, into the block editor if/when you're ready to convert to the new way.

## 0.1.0
* Initial release.
