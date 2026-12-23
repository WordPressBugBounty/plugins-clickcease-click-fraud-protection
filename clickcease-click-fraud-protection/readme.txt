=== ClickCease Click Fraud Protection ===
Contributors: ClickCease 
Tags: fraud protection, bot protection, website protection, click fraud, clickcease
Requires at least: 5.6
Tested up to: 7.1
Requires PHP: 5.6
Stable tag: 3.3.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Protect your website and ad campaigns from bots, competitors, and click fraud with ClickCease's advanced fraud prevention and real-time monitoring.

== Description ==
Bots and invalid traffic can reach your site through paid, organic, and direct traffic, resulting in a wasted ad budget and disrupted marketing funnels.

Prevent bots, competitors, and malicious users from damaging your marketing performance with ClickCease, the industry-leading service that keeps your website and ads safe from fraud. Quick installation and real-time protection for all your website’s incoming traffic.

ClickCease protects you from invalid traffic by monitoring and protecting your:

* Paid traffic (Google, Facebook, & Microsoft)
* Organic traffic
* Direct traffic

Put a stop to ad and click fraud on your website with our market-leading AI software. Allow yourself to fully focus on growing your business without having online fraud distract you.

You will need an active ClickCease subscription to use this WordPress plugin.

**Lead Shield form validation.** Validate leads from Gravity Forms, WPForms and Contact Form 7. Choose the forms to protect in your ClickCease dashboard; verdicts are added to Gravity Forms and WPForms entries and shown in the dashboard for all three.

== External services ==
The plugin uses services provided by CHEQ, the company behind ClickCease ([Terms of Service](https://www.clickcease.com/tos.html), [Privacy Policy](https://cheq.ai/privacy-policy/)):

* Bot detection: when Bot Zapping is active, each visitor page load sends the visitor's IP address, page URL, browser headers and the CHEQ cookie, to decide whether to block the visit.
* CHEQ tag and ClickCease tracking: scripts loaded in the visitor's browser to detect invalid traffic and click fraud. ClickCease tracking can be turned off in the plugin settings.
* Account and diagnostics: your ClickCease keys are verified, and the plugin's status, version, site domain and logs (including visitor IP addresses) are sent to support your installation.
* Lead Shield: on sites connected to a ClickCease 2.0 account with Lead Shield, Gravity Forms, WPForms and Contact Form 7 submissions (email address, phone number, form identifiers and the ClickCease visit identifier) and the list of form names are sent to CHEQ. Only the forms you choose in the dashboard are validated; other submissions are discarded.

The plugin settings page uses Mixpanel for usage analytics, linked to your ClickCease client ID ([Terms of Use](https://mixpanel.com/legal/terms-of-use/), [Privacy Policy](https://mixpanel.com/legal/privacy-policy/)).

== Installation ==
1. Install the plugin from the WordPress Plugin Directory or upload it manually.
2. Activate the plugin through the "Plugins" menu in WordPress.
3. Enter your ClickCease API keys in the plugin settings.
4. Click "Save" to enable protection.

== Frequently Asked Questions ==
**Is there a free protection package?**
ClickCease offers a 7 day free trial for you to run a traffic audit.

**Will your plugin slow down my website?**
No. ClickCease uses a synchronous code that does not slow down page or site load speeds.

**What are the benefits of using ClickCease?**
Secure your ad campaigns and website from malicious bots and competitors with ClickCease. Using advanced click fraud protection to protect your ad campaigns as well as accurate on-site bot detection and prevention, ClickCease makes sure all your marketing efforts are going towards real and potential customers only.

**What else do I need for this plugin to work?**
You will need to sign up for a ClickCease subscription at ClickCease.com. Our free 7 day trial allows you to get started blocking bad traffic.

== Changelog ==

= 3.3.2
* Improvement: bot detection requests go to the nearest CHEQ region, so pages load faster on sites hosted outside Europe.

= 3.3.1
* Security: the public validation request can no longer turn off server-side protection.
* Improvement: code updates for the WordPress Plugin Check.

= 3.3.0
* New: Lead Shield form validation for Gravity Forms, WPForms and Contact Form 7, managed from the ClickCease dashboard.

= 3.2.15
* Minor updates: bug fix.

= 3.2.14
* Minor updates: tag domain cache fix.

= 3.2.13
* Minor updates: script ref updated.

= 3.2.12
* Upgraded min support version.

= 3.2.11
* Fixed an issue where admin users were being blocked in certain cases. 

= 3.2.10
* From service Fix.

= 3.2.9
* Fix issue loading installation form.

= 3.2.8
* Implemented security fixes and general enhancements to improve performance and stability.

= 3.2.7
* Improved Protection Logic.
