Joomla Administrator Module: mod_joomla_security_feed

This module displays the latest items from the Joomla Security Centre RSS feed in the administrator dashboard.

Installation:
1. Zip the `mod_joomla_security_feed` folder and install via Extensions -> Manage -> Install in your Joomla administrator.
2. Go to Extensions -> Modules, find "Joomla Security Feed", set position to a dashboard position (e.g., "cpanel"), and publish for the administrator menu.

Notes:
- Uses Joomla HTTP client and SimpleXML to parse the feed.
- Default feed URL: https://developer.joomla.org/security-centre.feed?type=rss
- Default count: 3

Security:
- The module escapes titles and links. Descriptions are output raw because they may contain HTML; if you require stricter sanitization, update `tmpl/default.php` to sanitize the description HTML.
