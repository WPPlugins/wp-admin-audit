=== WP Admin Audit ===
Contributors: brandtoss
Tags: activity log, admin activity report, audit log, audit trail, security audit log, security event log, security incident log, siem, wordpress admin tracking, wordpress admin monitoring
Tested up to: 6.2
Stable tag: 1.2.3
License: GPLv2
License URI: http://www.gnu.org/licenses/gpl-2.0.html

WP Admin Audit monitors the security relevant activities on your site, keeps an event log and tells you when something out of the usual is happening.

== Description ==

<strong>Know what happened - all important events are in the activity log!</strong>

[WP Admin Audit](https://wpadminaudit.com/?utm_source=wordpress.org&utm_medium=referral&utm_campaign=WADA&utm_content=plugin+repo+description) allows you to monitor the security relevant activities on your site.
The event log allows you to find out who did what at which time.

Ever wondered

* who unpublished that blog post?
* when the new media files were uploaded?
* how that weird user account was created?

The event log in WP Admin Audit is your central hub to answer your questions.
Quickly find the info you're looking for with state of the art filtering and search functionality. Follow an administrator's journey via the activities recorded.

== Frequently Asked Questions ==

= Will you add event x?  =
Most probably yes!
It is early days for our plugin, and we know there are dozens of WP core events still missing. This applies even more to 3rd party plugins.
The good news is that we very actively developing the plugin and look for the feedback of the users to know which events first to add. You can share your feedback directly within the plugin, there is a link in the <strong>Sensor</strong> menu item.

= Can the plugin track the pages my visitors are browsing? =
No, and we do not have any intention to add that kind of functionality.
WP Admin Audit focuses on actions done by administrators and actions done by users which could be security relevant (e.g. user account creation, user role changes, ...).

== Screenshots ==

1. The dashboard provides an overview of the overall status (number of events and sensors)
2. All available sensors can be activated/deactivated and categorized for the severity (i.e. how important the events recognized by the sensors are considered to be)
3. The event log is the central hub of WP Admin Audit. It is essentially an audit trail of all the activities of your admin(s) and other security relevant events.
4. Each event is stored with a series of data that allows you to understand who did what and which time
5. Example event: a user account was edited where the password was changed and the role was promoted from subscriber to editor
6. Example event: password reset
7. Example event: a page was published
8. Example event: a plugin was activated
9. Find the important sensors with the built-in search
10. Search through the event log with the powerful built-in search and filter capabilities
11. Filter the event log by the type of event / sensor

== Changelog ==

= 1.2.3 =
*Release Date - April 2nd, 2023*

*   Add support for new extension for the third-party plugin WPForms
*   Compatible with WordPress 6.2
*   Fix: check for available extensions working
*   Fix: avoid PHP warnings

= 1.2.2 =
*Release Date - February 17th, 2023*

*   Four new sensors: Option create / update (core) / update (other) / delete
*   Improvement: login audit view gets filter (to filter to IP addresses that once/never had a successful login attempt), show percentage of successful logins, show percentage of existing usernames used in login attempts
*   Improvement: for failed login attempts that tried to login into an existing username, show the user account in the Event log list view, too
*   Improvement: In diagnosis view add event log stats (e.g. top five event types)
*   Fixing issues when WADA table collation is different from core (user / usermeta) table
*   Fix: password resets (through frontend/user) are recorded
*   Fix: enforce password change only when enabled

= 1.2.1 =
*Release Date - November 2nd, 2022*

*   Fix potential infinite loop (in logging functionality)
*   User interface improvements in settings (quicker load times)
*   Prepare database to support extensions that record events of third-party plugins

= 1.2.0 =
*Release Date - August 26th, 2022*

*   Total of additional 19 new sensors for WP core events (categories, tags, comments, menus)
*   Plugin now keeps track of last user activity, and allows to for example identify inactive admins
*   Plugin now monitors login attempts, and allows to find the source (IP addresses) of automated / brute-force login attempts
*   New admin dashboard widget: "Last Activities" (can be disabled in settings)
*   User interface improvement: add severity filter to events list
*   Bug fix: post meta data changes are recorded as well on post update

= 1.1.2 =
*Release Date - July 3rd, 2022*

*   Fix installation issue

= 1.1.1 =
*Release Date - July 2nd, 2022*

*   Fix issue where new sensors were not installed by default
*   Fix "join beta tester" button
*   UI improvement: add loading indicators for admin tables when sorting/filtering/etc.
*   UI improvement: change pagination "items per page" setting from screen option to dropdown

= 1.1.0 =
*Release Date - June 27th, 2022*

*   New sensors: WP general/writing/reading/discussion/media/permalink/privacy settings
*   New feature: discover & install (missed) sensors via diagnostics view
*   Fix for diagnostics view: download and delete log file buttons now work
*   Fix for statistics on dashboard

= 1.0.3 =
*Release Date - April 20th, 2022*

*   Fix the sorting functionality on the sensor list view
*   Improve rendering for deleted posts
*   Various other small UI improvements

= 1.0.2 =
*Release Date - February 18th, 2022*

*   Fixes issue saving the event log retention period
*   Introducing German translation
*   Adding description (icons) in settings view

= 1.0.1 =
*Release Date - February 1st, 2022*

*   Fixes installation problem

= 1.0.0 =
*Release Date - January 24th, 2022*

*   Initial release


== Upgrade Notice ==
= 1.2.3 =
Add new extension, compatible with WordPress 6.2, fix extensions available check, avoid PHP warnings

= 1.2.2 =
Four new sensors (for options), improvements for login audit view, fix database collation issue, password resets are recorded, enforce password change only when enabled

= 1.2.1 =
Fix potential loop, user interface improvements, internal structure optimized for coming extensions

= 1.2.0 =
19 additional sensors/events supported, track user active status, monitor login attempts, dashboard widgets, bug fixes

