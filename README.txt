=== WebChange Detector: Visual Regression Testing & Visual Checks After Updates ===
Contributors: Mike.Miler,Repat
Tags: visual regression testing, monitoring, auto update checks, visual checks
Requires at least: 5.5
Tested up to: 7.1
Stable tag: 4.6.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Visual regression testing for WordPress: catch broken layouts after auto-updates, plugin installs, or deploys before your visitors do.

== Description ==

## Find visual bugs before your visitors do

Every time WordPress core, a plugin, or a theme updates, something on your site can quietly break. By the time a visitor reports it, you have already lost trust and probably sales.

WebChange Detector takes a screenshot of your pages **before** the change, another **after**, and tells you exactly what is different on desktop and mobile. The AI check ignores moving parts like sliders, carousels, and animations, so you only get alerts that actually matter.

### What is visual regression testing?

Visual regression testing is the practice of taking a screenshot of a web page in a known-good state, then comparing a new screenshot to it after any change like an update, a deploy, a CSS tweak, or a plugin install. Anything that looks different is flagged. 

It is the fastest way to catch layout breakage that traditional testing like PHP errors or broken links cannot see, because the page can render "successfully" while still looking wrong to a human visitor. WebChange Detector brings this practice to WordPress with one-click setup, no headless-browser scripting, and no Selenium or BackstopJS know-how required.

### What you can detect

* Layout breaks after **WordPress updates** (core, plugins, themes)
* Side effects of **installing or activating a new plugin**
* Visual regressions after **deployments, CSS edits, or pagespeed tweaks**
* Silent breakage from **third-party scripts, fonts, or external APIs**
* **Hacks, defacement, or injected ads** during continuous monitoring
* Theme regressions after switching themes or updating a child theme
* Block library or page-builder breakage (Gutenberg, Elementor, Divi, Beaver Builder, Bricks)
* Mobile-only layout issues that you would never see on desktop
* Scheduled monitoring checks from every 15 minutes up to once per month
* Monitoring checks right after a page is saved, so a broken edit shows up within minutes instead of at the next scheduled run
* Quiet times when monitoring gets skipped to save check credits

### Three ways to detect changes

WebChange Detector gives you three independent check modes. Use one, two, or all three side by side, depending on how you manage your site.

**1. Auto Update Checks: automatic safety net for WordPress auto-updates.**
This mode hooks directly into the WordPress auto-update system. Right before WordPress installs a core, plugin, or theme update automatically, WebChange Detector takes a "before" screenshot of the pages you selected. Right after the native WordPress auto-update finishes, it takes the "after" screenshot. If anything changed visually you get an email with the affected pages highlighted, plus an AI summary of what looks different. This is the mode that lets you actually leave WordPress auto-updates turned on without losing sleep.

**2. On-Demand Checks: visual diffs on your own schedule.**
Run a check on demand right before and right after any change you make: a deploy, a plugin install, a CSS tweak, a theme switch, a hosting migration. On-demand checks are perfect for teams that already have an update workflow in tools like **MainWP, ManageWP, WP Umbrella, InfiniteWP, or WP Remote**. Use those tools to push your updates, and use WebChange Detector to verify visually that nothing broke. The plugin captures the pre-state, you push your changes, you trigger the post-state, and you get a side-by-side diff.

**3. Monitoring: continuous visual surveillance with alerts.**
Schedule recurring checks at fixed intervals. Or let a save trigger it: a few minutes after someone edits a published page, WebChange Detector checks exactly that page. A "Run monitoring now" button starts a full check right away, for example after a deploy. The plugin captures and compares your selected pages on schedule, and emails you the moment a difference appears. Monitoring catches changes that nobody on your team pushed: hacks, defacement, expired SSL, third-party-script breakage, broken CDN assets, accidental edits, server-side issues, theme regressions, vendor outages. It is your "site is silently broken" alarm.

You can mix all three. A typical agency setup: auto-update checks on every client site so nothing breaks silently during automated WordPress updates, monitoring at 24h intervals on the same selection, and on-demand checks fired from the agency's MainWP or ManageWP dashboard before scheduled maintenance windows.

### Features

* Automatic cookie banner opt-in to load all content which is blocked initially.
* Hiding ads that might cause changes on every check.
* AI classification of whether a change is an actual change or just a moving element.
* Train the AI to recognize intentional changes like A/B tests so specific patterns get ignored.
* Smart shift detection: if your hero section gets taller, we don't flag the entire page below it as 'changed'.
* Check desktop and mobile screen sizes.
* Pausing dynamic content like sliders, carousels, GIFs, videos, etc. before taking screenshots.
* Trigger lazy load elements before starting the visual regression testing.
* Check browser console logs for new errors to detect errors like a broken contact form.
* WPML and Polylang support.
* WP Multisite support.
* Publicly accessible link to a check to share with your agency or developer.
* Basic Auth support to check websites behind a password.
* Static IP proxy to whitelist the IP in a firewall which blocks other users.


### Why site owners and agencies pick WebChange Detector

* **Works on staging, password-protected, and firewalled sites.** Basic-auth credentials and an optional static IP for firewall whitelisting come built in. Most visual-regression plugins refuse to run on anything that is not public.
* **Free plan with 10 monthly checks.** On-demand checks, auto-update checks, and the API are all included; no paywall on the core workflow.
* **AI-powered noise filtering.** Sliders, counters and other randomized content are filtered out automatically so you stop drowning in false positives.
* **Built for multisite.** Network-activated or per-site, with sub-site allowances so agencies can hand each client a controlled slice of features, and agencies can hide the plugin from a client's WP admin entirely while updates and checks keep running.
* **WPML and Polylang ready.** Each language version is synced and checked separately.
* **Share results without giving WP access.** Every comparison has a public link you can paste into Slack or send to a designer.
* **Desktop and/or mobile in every check.** Choose which screen size(s) you want to check per site.

### How it works

1. Install the plugin and create a free account from inside WordPress.
2. Pick the pages you want watched (posts, pages, custom post types, taxonomies, custom URLs).
3. Pick your check mode: auto-update checks, on-demand checks, monitoring, or any combination.
4. Get an email alert with the changed pages highlighted. Open the slider view to compare before/after, mark the result Ok / To Fix / False Positive, and share the link with your team.

### Manual QA vs. automated visual regression testing

Most WordPress site owners check their site after an update by clicking through a few pages and trusting their memory. That works until it does not.

A manual click-through covers only the pages you happen to remember, takes 10 to 60 minutes per round, almost never includes the mobile viewport, and depends on your eyes catching pixel shifts that the human visual system is genuinely bad at. The output, when something does break, is usually a panicked Slack message after a customer noticed first.

WebChange Detector checks every URL you selected, every single time, on desktop *and* mobile, in seconds. It runs unattended while you sleep (in monitoring and auto-update modes), and produces a public side-by-side comparison link you can paste straight to a designer or developer.

Manual QA is fine for one-off changes. WebChange Detector pays for itself the first time an auto-update silently breaks a checkout button at 3 a.m.

### Who is WebChange Detector for?

**Site owners and freelancers** who do not want to spend half a Sunday afternoon clicking through 30 pages after the WordPress auto-update ran.

**Agencies and maintenance providers** running MainWP, ManageWP, WP Umbrella, InfiniteWP, or WP Remote across dozens or hundreds of client sites. WebChange Detector slots into your existing update workflow as the visual-verification layer those tools do not provide on their own.

**WooCommerce and shop owners** who cannot afford a broken checkout, cart, or product page after a WooCommerce or payment-gateway update.

**Publishers and news sites** that release content many times a day on top of fragile templates and ad scripts.

**SaaS and lead-gen teams** running landing-page experiments where every CRO test carries layout risk.

**Multilingual sites** running WPML or Polylang where breakage often hides in non-English language versions.

**Multisite networks** where one update can ripple across dozens of sub-sites and a single dashboard view is the only way to stay sane.

### Compatibility

WebChange Detector renders the front-end of your site through a real browser, so anything that renders for a human visitor renders for our screenshot engine. We are tested with:

* **Page builders**: Gutenberg, Elementor, Divi, Beaver Builder, Oxygen, Bricks, GenerateBlocks, Cwicly, Spectra, Stackable.
* **Themes**: Astra, GeneratePress, Kadence, Blocksy, Hello, Divi, Avada, Storefront, and any well-coded theme.
* **WooCommerce**, EDD, MemberPress, LearnDash, BuddyBoss, bbPress, and most WordPress ecosystems.
* **Caching plugins**: WP Rocket, W3 Total Cache, LiteSpeed Cache, WP Super Cache, FlyingPress.
* **Multilingual**: WPML, Polylang.
* **Hosts**: works on shared hosting, VPS, managed (Kinsta, WP Engine, SiteGround, Pressable, Cloudways), and on-premise.

### Trial plan

* **1,000 checks during your 14-day trial**
* Use and test all features mentioned above

### Free plan

After the trial, you are automatically switched to our free plan with some restrictions:
* 10 checks per month
* No browser console log errors

### Premium plans

Need more checks and all features unlocked? See the pricing page at [webchangedetector.com/pricing](https://www.webchangedetector.com/pricing/).

### Privacy and data

Screenshots are taken from our servers only for publicly available sites or sites you give access to via our proxy or basic auth. We never inject anything into your site or load any styles or scripts on the public site. We operate under GDPR.

### About WebChange Detector

WebChange Detector started because we kept finding client sites broken after updates. We first built it for our own web agency. Now we help other agencies catch problems before their clients do.

== Installation ==

1. From your WordPress admin, go to **Plugins > Add New**, search for "WebChange Detector", and click Install.
2. Activate the plugin through the **Plugins** menu.
3. Open **WebChange Detector** in the sidebar and complete the short signup form to create a free account.
4. Click **Activate Account** in the email we send you.
5. Pick the pages you want to monitor and run your first check.

Manual install: upload the `webchangedetector` folder to `/wp-content/plugins/`, then follow steps 2 through 5 above.

== Frequently Asked Questions ==

= What is the difference between auto-update checks, on-demand checks, and monitoring? =

These are the three check modes the plugin offers. **Auto-update checks** are fired automatically by the WordPress auto-update system: a "before" screenshot right before the update runs, an "after" screenshot right after, and an email if anything looks different. **On-demand checks** are run by you on demand, typically right before and after a deploy or update you trigger yourself. **Monitoring** is a recurring schedule that catches changes nobody pushed. You can use one, two, or all three at the same time.

= Can I use it with MainWP, ManageWP, WP Umbrella, or InfiniteWP? =

Yes. WebChange Detector is the visual-verification layer those tools might not provide. Run your updates through whichever dashboard you already use, and let WebChange Detector handle the before/after visual diff. On-demand checks can be triggered from the WordPress admin, the webapp or the REST API, so you can also wire them into your own scripts or pipelines.

= Will it work on a staging site or behind a password? =

Yes. WebChange Detector supports HTTP basic auth credentials and an optional static IP proxy that you can whitelist in your firewall.

= How does it differ from manually clicking through pages after an update? =

Manual QA does not scale, you forget pages, and you cannot remember the exact pixel state from yesterday. WebChange Detector compares the rendered page at the pixel level on desktop and mobile, highlights the differences, and emails you only when something actually changed.

= How does the AI know what to ignore? =

The AI is trained to recognize dynamic elements that are designed to change every page load: image sliders, ad slots, randomized testimonials, live counters. You can also create your own per-URL or per-website rules to ignore specific classifications permanently.

= Does it work with WordPress multisite? =

Yes. The plugin supports both network-activated and per-site activation modes. From the network admin you can register sub-sites, set per-site allowances, and run pre/post screenshots across the whole network during auto-updates.

= Does it work with WPML or Polylang? =

Yes. URLs are synced per language and each language version is checked independently.

= Are mobile and desktop both checked? =

Yes. You can select per URL whether to check the desktop and/or mobile viewport.

= Does it work with Elementor, Divi, Gutenberg, or other page builders? =

Yes. We screenshot the rendered front-end, so any builder, theme, or block library is supported by default.

= Can I share a result with a designer or developer who is not in WordPress? =

Yes. Every check has a public share link that opens the comparison view in a browser, no login required.

= What does the free plan include? =

1,000 checks during the 14-day trial, then 10 free checks every month after. The free plan activates automatically after your trial with some restrictions (no browser console log monitoring).

= Can I trigger checks from a deploy pipeline? =

Yes. The REST API covers websites, groups, comparisons, AI rules, and webhooks. One API call starts a monitoring run of all monitored pages, ideal as the last step of a deploy script. 

= What is monitored besides visual changes? =

In addition to layout, the browser console log is checked for errors.

== Screenshots ==
1. Check view: before-screenshot left and after-screenshot right with highlighted changes.
2. Dashboard: account overview, recent checks, and quick actions.
3. On-Demand Checks: settings for the auto update checks and on-demand checks. Also run an on-demand visual diff before and after updates or other changes.
4. Monitoring settings: select pages, intervals and other settings for continuous monitoring.
5. Checks list: every result, grouped by source (monitoring, on-demand, auto-update) and filterable by status.
6. After On-Demand Checks: see the results immediatelly after the checks ran.
7. AI rules: train AI to ignore regions of a check in future runs to eliminate false-positive alarms.

== Changelog ==
= 4.6.3 =
* Fix: When an Auto Update Check is overdue because WP-Cron has not run it yet, the Auto Update Checks status card now shows "Next check: Overdue" with a short hint, instead of a wrong countdown such as "Next check in 1 month". Upcoming checks show the countdown as before

= 4.6.2 =
* Improvement: The screenshot delay in the group settings can now be set up to 180 seconds (before 60). Minimum and default stay at 10 seconds

= 4.6.1 =
* Improvement: The screenshot delay in the group settings now has a minimum of 10 seconds, and the default is 10 seconds. A lower delay saved earlier is shown as 10 seconds and saved as 10 seconds the next time the settings are saved
* Fix: Auto Update Checks now start only when WordPress will actually install an update. Before, a check could run and use up checks although WordPress then skipped the update, for example because it needed FTP credentials to write files, the plugin or theme is managed with Git or SVN, or the update requires a newer PHP version
* Fix: Auto Update Checks are skipped when your hosting provider or an update manager has turned off WordPress's own automatic update process, and the Logs page explains why
* Fix: Clearing the screenshot delay field now resets the group to the default of 10 seconds instead of silently keeping the old value
* Fix: In multisite "All Websites" mode, saving the settings with an empty screenshot delay now resets the delay of every sub-site to the default of 10 seconds, including sub-sites that had their own delay

= 4.6.0 =
* Feature: Check when a page is saved: a few minutes after a logged-in person saves a published page or post with changed content, WebChange Detector checks only that page against its last monitoring screenshot. Opt-in in the Monitoring settings, uses checks, requires WordPress 5.6 or newer. Automated saves (WP-Cron, WP-CLI, imports) never start a check, bulk edits are capped, and saving is never slowed down by the WebChange Detector service
* Feature: New Monitoring schedule option "Never", so checks run only when a page is saved
* Feature: "Run monitoring now" button on the Monitoring status card checks every selected URL once, right away (uses checks)
* Feature: The Monitoring status card shows "Monitoring running…" while a monitoring run is in progress, and a summary with a link to the checks when a run you started has finished
* Feature: Agencies can hide the plugin menu and admin bar entry from the WebChange Detector dashboard; URL sync, Auto Update Checks and Monitoring keep running. Network super admins always keep access, the plugin shows up again when the site is no longer connected, and define( 'WCD_FORCE_SHOW_UI', true ); in wp-config.php brings it back at any time
* Improvement: Page builder layouts (Elementor, Bricks, Beaver Builder, Oxygen) and a changed featured image count as a change when a page is saved
* Improvement: While you keep editing a page, the check waits until you stop, so intermediate states are not checked
* Improvement: The Monitoring schedule setting "Run on" is now called "Run in intervals"
* Fix: Monitoring settings that the WebChange Detector service rejects now show an error instead of a success message
* Fix: Auto Update Checks wait for WordPress maintenance mode to end before taking the after-update screenshots, so the maintenance page is no longer captured by mistake

= 4.5.1 =
* Feature: Install WordPress security releases immediately, even outside the Auto Update Check timeframe (on by default; plugin, theme and major WordPress updates still wait for the next scheduled check)
* Feature: Alert emails for On-Demand Checks can now be set in the On-Demand Check settings
* Improvement: The Auto Update Check result email is now sent by the WebChange Detector service instead of your website, so delivery no longer depends on your site's mail setup
* Improvement: On-Demand Checks now send the plugins, themes and WordPress versions that changed between the pre-update and post-update screenshots to the WebChange Detector service
* Improvement: Clearer next steps after an On-Demand Check: "Start a new check" or "Check again"
* Improvement: Security updates installed without checks are marked as such in the update history
* Fix: Quotes and special characters in AI analysis descriptions are no longer shown as HTML codes
* Fix: The activation link in the trial signup email now uses https when your site runs on https

= 4.4.0 =
* Feature: New dashboard with more details on your checks and recent changes
* Feature: Select all URLs across all pages at once
* Feature: Screenshot Region setting: US, EU, or auto-detect
* Feature: Auto-activate newly synced URLs for desktop and/or mobile, per group
* Feature: Detect and optionally re-enable auto updates disabled by your host or another tool
* Improvement: More reliable Auto Update Checks in the website's own timezone
* Improvement: Support for more cache plugins and hosts when clearing caches
* Improvement: Fewer background requests to the WebChange Detector service
* Improvement: "Change Detections" are now called "Checks"
* Improvement: Refreshed card design and removed legacy code
* Improvement: Update history shows the actual failure reason for failed auto updates
* Fix: Auto Update Checks no longer run twice, get stuck, or stay blocked
* Fix: Temporary connection problems no longer reset the website connection
* Fix: PHP error on cron runs when setup was not finished
* Fix: Premium plugin and theme updates are no longer skipped during Auto Update Checks
* Fix: Creating a trial account no longer leaves the plugin with a broken connection
* Fix: Schedule fields in the monitoring settings are no longer shown while monitoring is off
* Fix: Checks and monitoring settings that no longer exist now show a clear message instead of a blank page
* Fix: The dashboard now shows the warning when no notification email is set for Auto Update Checks
* Fix: Alternating row colors in the Auto Update Checks result email are displayed correctly

= 4.3.2 =
* Improvement: Change wording from "manual checks" to "on-demand checks"
* Fix: View for mobile change detections

= 4.3.1 =
* Fix: Calendar selector in change detections
* Fix: Show only batches with comparisons in dashboard

= 4.3.0 =
* Feature: Multisite support (network-activated and per-site activation)
* Feature: Sub-site allowance management on the network admin layer
* Fix: Change detection view on mobile devices
* Fix: Translations

= 4.2.2 =
* Feature: AI analysis included in auto-update notification emails
* Fix: Filter behavior in change detections
* Fix: Calculation of available checks

= 4.2.1 =
* Fix: Possible stuck manual checks in rare cases
* Fix: Updated translations

= 4.2.0 =
* Feature: AI analysis for comparisons
* Feature: AI rules for ignoring detected changes in future checks
* Improvement: New change detection view
* Improvement: More details during manual checks
* Improvement: Better filters in change detections

= 4.1.1 =
* Improvement: Move cooldown messages to debug logs
* Fix: Checks were made without updates in some cases

= 4.1.0 =
* Feature: Basic auth support for sites behind authentication
* Feature: Optional static IP proxy for firewall whitelisting
* Feature: Individual delays between screenshots to prevent server overload
* Feature: Advanced monitoring settings for intervals longer than 24h
* Fix: Auto-update cooldown lock was set without actual running updates in some cases

= 4.0.6 =
* Fix: Consider summer/winter time for auto-update checks
* Improvement: Logging for skipped auto-update checks

= 4.0.5 =
* Fix: Update auto-update check times after saving

= 4.0.4 =
* Improvement: Skip creating an external webhook when auto-update checks are disabled

= 4.0.3 =
* Fix: Remove development folders from distribution

= 4.0.2 =
* Improvement: Backup cron for auto-updates when default WP cron is unavailable
* Improvement: Only load JS and CSS when necessary

= 4.0.1 =
* Fix: URL selection from the front-end admin bar
* Fix: Pre-update versions in logs
* Improvement: Countdown to next auto-update considers weekday settings

= 4.0.0 =
* Improvement: New design and code refactor
* Improvement: Optimized URL sync
* Improvement: More robust auto-update check system
* Improvement: URL sync for Polylang and WPML
* Feature: 1,000 checks free for the first month at signup
* Feature: Browser console-log checks
* Feature: Cache clearing on auto-update checks
* Feature: Optional debug logging system
* Feature: Multilingual support
* Feature: Auto-update history
* Feature: Health-check observer

= 3.2.4 =
* Improvement: URL sync via daily cron
* Improvement: JS file loading optimization

= 3.2.3 =
* Fix: In some cases error after signup

= 3.2.2 =
* Fix when creating account

= 3.2.1 =
* Fix in sync

= 3.2.0 =
* Fix: Message about no selected urls
* Fix: Delete of url settings in rare cases
* Improvement: New Wizard
* Feature: Beta updates with Git Updater plugin

= 3.1.8 =
* Fix: Error for new installations
* Fix: Warnings when there are no checks yet
* Fix: Selecting URLs the traditional way
* Fix: Show processing URLs during manual checks

= 3.1.7 =
* Feature: Select urls in frontend from admin bar
* Improvement: External cron for auto-update process
* Improvement: Show currently enabled auto-updates
* Fix: Show only change detections current domain

= 3.1.6 =
* Feature: Diffbar in Change Detection for easier detection where changes are
* Improvement: Load faster jpeg screenshots instead of pngs
* Fix: Missing frontpage in other languages when blog is homepage
* Fix: Cannot see bottom changes if post-screenshot is higher than pre-screenshot

= 3.1.5 =
* Fix: Improved compatibility with webapp
* Fix: Checks at auto-updates in some cases

= 3.1.4 =
* Fix: Error on activate / deactivate plugins when no api token provided

= 3.1.3 =
* Fix: Auto-update weekday settings from webapp were ignored

= 3.1.2 =
* Fix: Use local auto update settings (for real)

= 3.1.1 =
* Fix: Use local auto update settings

= 3.1.0 =
* Feature: Limitations for agencies
* Improvement: URL sync for large amount of pages
* Improvement: Show failed change detections
* Fix: Upgrade account URL

= 3.0.4 =
* Fix: Error handling

= 3.0.3 =
* Fix: Signup issues

= 3.0.2 =
* Fix: Multiple API token usage

= 3.0.1 =
* Fix: Activate account

= 3.0.0 =
* Feature: Checks on WP auto updates
* Feature: Set status for change detections
* Improvement: Group change detections
* Improvement: Cleaner design
* Improvement: Better URL sync
* Improvement: Filter and search urls to select
* Fix: Calculation of available checks
* Fix: Compatibility with WPML and Polylang
* Fix: Saving of settings with more than 500 pages

= 2.3.3 =
* Show updated pricing calculations
* Fix when API is down

= 2.3.2 =
* Fix: Activating mobile pages

= 2.3.1 =
* Fix: Signup process
* Test: Current WordPress version

= 2.3.0 =
* Improvement: Integration of new account structure
* Improvement: Changed names for screenshot types
* Test: Current WordPress Version
* Test: Current PHP Version

= 2.2.3 =
* Fix: Upgrade Link
* Test: Current WordPress version

= 2.2.2 =
* Feature: Auto Detection Intervals of 15min and 30 min
* Fix: Finish update change detections

= 2.2.1 =
* Fix: Sync post_types

= 2.2.0 =
* Fix: Bulk select in tables
* Improvement: Simplify update detection wizard
* Feature: Sync additional post types and taxonomies

= 2.1.2 =
* Fix: Update Detection not shown

= 2.1.1 =
* Testing compatibility for WP 5.7
* Filter for urls
* Compatibility fixes for api requests
* Show selected URLs on top

= 2.1.0 =
* Feature: Add threshold setting for change detections
* Fix: Saving settings for auto and update detections

= 2.0.0 =
* Feature: Create account directly from plugin
* Feature: Slider for comparing screenshots
* Feature: Navigate directly through change detections
* Feature: Show browser time for next auto detections
* Feature: Copy url settings to other detection type
* Feature: Compare before and after screenshot with slider
* Feature: Show live status when taking screenshots
* Feature: Pagination for logs
* Feature: Show change detections and screenshots in logs
* Improvement: Available screenshot overview
* Improvement: User experience
* Fix: Error handling when changing domain
* Fix: Skip URL sync for other post types

= 1.1.6 =
* Fix comparison view

= 1.1.5 =
* Fix for new accounts
* Fix link to create free account
* Update readme

= 1.1.4 =
* Validation fixes

= 1.1.3 =
* Remove Plugin Updater
* Prepare for WP Directory

= 1.1.2 =
* Update repository url

= 1.1.1 =
* Fix initial sync of urls

= 1.1.0 =
* New Layout
* New dashboard
* New Change Detection tab
* Help texts
* Directlink to upgrades

= 1.0.8 =
* Redesign selecting urls
* Move Change Detections to seperate tab

= 1.0.7 =
* Switch to new API

= 1.0.6 =
* Improvement: Free account with 50 change detections every month
* Improvement: Only show change detections with differences
* Improvement: Show icons for devices
* Feature: Show queue for currently processing urls and already processed ones
* Feature: Pre- and post-update change detections for less unnecessary compares
* Feature: Filter showing change detections by days

= 1.0.5 =
* Fix: Prepare Plugin for changes in API

= 1.0.4 =
* Fix: Change in API for Amount of selected urls in Update Change Detection

= 1.0.3 =
* Fix: Disabled auto sync after publishing posts. This caused issues on publishing posts.

= 1.0.2 =
* Feature: Order urls by page title

= 1.0.1 =
* Feature: Sync new posts with API

= 1.0.0 =
* Launch Stable Version

== Upgrade Notice ==

= 4.6.3 =
The Auto Update Checks status card now shows an overdue check as "Overdue" instead of a wrong countdown.

= 4.6.2 =
The screenshot delay can now be set up to 180 seconds.

= 4.6.1 =
Auto Update Checks now start only when WordPress will really install an update, so no checks are used for skipped updates. The screenshot delay minimum and default are now 10 seconds. Note for multisite: saving "All Websites" settings with an empty screenshot delay resets all sub-sites to the default.

= 4.6.0 =
Adds Monitoring checks when a page is saved, a "Run monitoring now" button with a live running status, and an option for agencies to hide the plugin UI. Auto Update Checks now wait for WordPress maintenance mode to end. Recommended for all users.

= 4.5.1 =
Installs WordPress security releases immediately even outside your Auto Update Check timeframe, adds alert emails for On-Demand Checks, and moves the Auto Update Check result email to the WebChange Detector service for more reliable delivery. Recommended for all users.

= 4.4.0 =
Adds a new dashboard, a Screenshot Region setting, and detection when WordPress auto updates were disabled by your host, plus several reliability fixes for Auto Update Checks. Recommended for all users.

= 4.3.0 =
Adds full WordPress multisite support (network-activated and per-site) plus sub-site allowance management for agencies. Recommended for all users.

= 4.2.0 =
Adds AI analysis and per-URL rules for filtering noise from dynamic elements. Major reduction in false positives.

= 4.1.0 =
Adds basic-auth and static-IP-proxy support so checks now work on staging, password-protected, and firewalled sites.
