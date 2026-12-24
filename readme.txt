=== WindCodex ScraperBlock – Block AI Scrapers & Bots from WordPress & WooCommerce ===
Contributors: windcodex
Tags: ai scraper, bot protection, block ai bots, content protection, robots.txt
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.1.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block AI scrapers and bots on WordPress and WooCommerce: bot list, robots.txt rules, noai tags and rate limiting. Free, no external service.

== Description ==

**Stop AI scrapers, price bots and content theft – without slowing down real visitors.**

**WindCodex ScraperBlock** is a free WordPress plugin that blocks AI scrapers, content crawlers, and unwanted bots from harvesting your site. Protect blog posts, product pages, and proprietary content from being fed into AI training datasets – without slowing your site down for real visitors.

Setup takes under two minutes: install, enable the protections you want, save.

= How It Works =

1. Install and activate ScraperBlock.
2. Go to **Settings > ScraperBlock**.
3. Enable the protection modules you want (runtime blocking, robots.txt, meta tags, per-page control).
4. Save settings.
5. Monitor blocked requests in the Logs panel and Dashboard count widget.

= Why Your Site Needs Bot Protection =

AI crawlers – including GPTBot (OpenAI), ClaudeBot (Anthropic), Google-Extended, ByteSpider, CCBot (Common Crawl), and dozens more – continuously scrape WordPress sites for training data. For content creators, WooCommerce store owners, and publishers, this means:

* Your original content gets harvested and used without permission or attribution.
* AI training traffic inflates your server load and bandwidth costs.
* **WooCommerce store owners face a specific threat** – price bots and competitor scrapers continuously harvest product prices, stock levels, and catalog data to undercut your pricing in real time.
* Proprietary product descriptions, pricing strategies, and business data are exposed to competitors and AI systems.
* Scraper traffic can mask real user patterns in your analytics.

ScraperBlock gives you practical, layered defences against these threats – all from one settings screen.

= What's Included =

**Protection Controls**
* **Master protection switch** – Enable or disable all ScraperBlock protections with a single toggle.
* **150+ default bot signatures** – Pre-loaded, categorized list of known AI scrapers, content crawlers, price bots, and older scraping tools including GPTBot (OpenAI), ClaudeBot (Anthropic), Google-Extended, ByteSpider (ByteDance), CCBot (Common Crawl), Diffbot, PerplexityBot, HTTrack, libwww-perl, and more. Maintained and updated regularly.
* **REST API protection** – The same bot rules apply to `/wp-json/`, so a blocked bot can't read your posts and pages as JSON. Signed-in users are not affected.
* **Block empty user-agent** – Blocks requests that send no user agent at all, which browsers never do but many old scraping tools do.
* **Custom user-agent rules** – Add your own bot signatures, one per line. Target bots not in the default list.
* **Allow AI search bots** – Optionally let AI search and assistant bots (OAI-SearchBot, ChatGPT-User, Claude-User, Claude-SearchBot, PerplexityBot, Perplexity-User, DuckAssistBot, MistralAI-User) read your pages so your store can appear in AI answers, while AI training crawlers stay blocked. Off by default.

* **Allowed bot groups** – Choose which groups of built-in bots may pass through: SEO tools, regional search engines, social link previews (Facebook, LinkedIn, Slack, Discord), web archives, scripts, libraries and headless browsers, site copiers, outdated browser strings, and data brokers. AI training crawlers always stay blocked. Nothing is allowed by default, so existing protection is unchanged.
* **Never block (safe IPs)** – List up to 10 IP addresses that are never blocked or rate limited, with an "Add my IP" button, so you can't lock yourself or your uptime monitor out.

**Blocking Methods**
* **Runtime user-agent blocking** – Intercepts matching bots at the PHP layer before any content is served. Works on all server types.
* **robots.txt blocking** – Automatically injects `Disallow` directives for blocked bots into your robots.txt file. Signals crawlers to stay away before they visit.
* **Apache `.htaccess` blocking** – Adds server-level `RewriteRule` blocks for matched user-agents. Stops bots before they reach PHP (Apache only).

**AI Opt-Out Meta Tags**
* **`noai` and `noimageai` meta tags** – Outputs `<meta name="robots" content="noai, noimageai">` on your pages. Signals AI training opt-out to crawlers that respect meta directives.
* **Per-page meta control** – Override protection settings on individual posts and pages using a meta box in the editor. Enable, disable, or customize protection per page.

**Monitoring**
* **Basic block log** – Stores the last 50 blocked request events with IP, user-agent, URL path, reason, and timestamp.
* **Live dashboard count** – Shows a basic count of blocked requests from the last 24 hours. See activity at a glance without leaving wp-admin.
* **Basic rate limiting** – Limit request frequency from individual IPs to reduce scraper throughput.

= Who Uses ScraperBlock =

* **Bloggers and content creators** – Protect original articles and creative work from AI training scrapes.
* **WooCommerce store owners** – Block competitor price scrapers and AI bots that harvest product prices, descriptions, and stock levels to undercut your pricing or feed your catalog into AI systems.
* **News and media publishers** – Opt out of AI content aggregation and training dataset inclusion.
* **Membership and course sites** – Prevent paid content from being scraped by bots that bypass login pages via API or sitemap traversal.
* **Agencies** – Deploy consistent bot protection across client sites.

= 🚀 Pro Version =

Need a content preview gate, bulk-access detection, content poisoning, honeypot traps, behavioural detection, real-time threat feed, geo-based blocking, IP allowlists, block scheduling, and advanced analytics?
[ScraperBlock Pro is available at windcodex.com](https://windcodex.com/product/woocommerce-bot-protection-plugin/)

ScraperBlock Pro adds advanced features for high-traffic sites and serious content protection:

* **Content preview gate** – Guests read the start of a post and log in for the rest.
* **Bulk-access detection** – Block visitors who open far more pages than a person would.
* **Content poisoning** – Serve subtly corrupted content to detected scrapers, degrading the value of stolen data.
* **Honeypot traps** – Invisible links that only bots follow – automatically flag and block crawlers.
* **Behavioural detection** – Identify bots by traffic pattern, not just user-agent string.
* **Real-time threat feed** – See the latest blocked requests on your site as they happen.
* **Geo-based blocking** – Block all traffic from specific countries at the application layer.
* **IP allowlists & blocklists** – Block individual IP addresses and CIDR ranges in addition to user-agents.
* **Block scheduling** – Define time windows when protection is active or relaxed.
* **Advanced analytics** – Blocked requests by reason, country and IP, with 7, 30 and 90 day trends and CSV export.

= Requirements =

* WordPress 6.0 or higher
* PHP 7.4 or higher
* Apache is required only for `.htaccess` blocking mode. All other modes work on any server.

= Works With =

* **WordPress 6.0 or newer** with PHP 7.4 or newer
* **Any server** for runtime, robots.txt and meta tag blocking – Apache is needed only for `.htaccess` blocking
* **Cloudflare** – runtime and robots.txt/meta modes work independently of it
* **WooCommerce** – optional, protects your shop pages too

= What It Keeps Safe =

* **Permission-checked settings** – only Administrators can change ScraperBlock settings.
* **Protected actions** – per-page settings and admin requests are verified with security nonces.
* **Stays on your server** – no external requests and no tracking.

= Documentation & Support =

* 📖 [ScraperBlock documentation](https://docs.windcodex.com/docs/scraperblock) – setup guides and settings explained
* 💬 [Support forum](https://wordpress.org/support/plugin/windcodex-scraperblock/) – questions and problems, answered on WordPress.org
* ⭐ [Leave a review](https://wordpress.org/support/plugin/windcodex-scraperblock/reviews/#new-post) – it helps other store owners find the plugin

= More Plugins by WindCodex =

* **[AI Agent Control](https://wordpress.org/plugins/windcodex-ai-agent-control/)** – Control what Claude, ChatGPT and other AI apps can do on your site: per-tool permissions, activity log and a kill switch.
* **[GeoBlock](https://wordpress.org/plugins/windcodex-geoblock/)** – Restrict WooCommerce products by country: hide them, block purchase or sell only to chosen countries.
* **[ReturnDesk](https://wordpress.org/plugins/windcodex-returndesk/)** – Self-service returns, refund requests and RMA management for WooCommerce.
* **[SwitchUser](https://wordpress.org/plugins/windcodex-switchuser/)** – Switch to any user or log in as a customer in one click, with no passwords.

Explore everything at [windcodex.com](https://windcodex.com/).

= Privacy =

ScraperBlock stores technical security data (IP address, user-agent string, URL path, block reason, action, and timestamp) in your WordPress database for local monitoring purposes. The free plugin does not require or contact any third-party API. No data is transmitted off your server.

= External Services =

ScraperBlock does not connect to any external service. Bot rules are checked on your own server.

= Bundled Third-Party Code =

None. ScraperBlock does not bundle third-party libraries, fonts or tracking scripts.

== Installation ==

**From your WordPress dashboard:**

1. Go to **Plugins > Add New**.
2. Search for **WindCodex ScraperBlock** or **ScraperBlock**.
3. Click **Install Now**, then **Activate**.
4. Open **Settings > ScraperBlock** to configure your protections.

**Manual installation:**

1. Download the plugin ZIP file.
2. Upload the `windcodex-scraperblock` folder to `/wp-content/plugins/`.
3. Activate through the **Plugins** screen in WordPress.

== Frequently Asked Questions ==

= Does this plugin block all bots automatically? =

ScraperBlock blocks requests that match the built-in default bot list or your custom user-agent signatures. The default list includes 50+ known AI scrapers and content crawlers. Bots not on the list are not blocked unless you add their signature manually.

= Which AI bots does ScraperBlock block by default? =

The default list includes GPTBot (OpenAI), ClaudeBot (Anthropic), Google-Extended (Google AI training), ByteSpider (ByteDance), CCBot (Common Crawl), Diffbot, PerplexityBot, YouBot, and more. The list is maintained and updated with new bot signatures regularly.

= Will ScraperBlock affect Google Search or Bing indexing? =

No. The default bot list targets AI training and content scraping crawlers only. Google Search bot (Googlebot), Bing bot (bingbot), and other standard search engine crawlers are not in the default list and are not blocked. Your SEO and search indexing are unaffected.

= Some scrapers still get through. Why? =

Runtime blocking works by user agent, so it can't stop a scraper that pretends to be a normal browser. Three things to check: (1) if you use a page cache (WP Rocket, LiteSpeed Cache, W3 Total Cache and similar), cached pages are served before WordPress runs, so turn on **.htaccess Blocking** on Apache servers; (2) keep **Protect REST API** and **Block Empty User-Agent** on; (3) add the scraper's user-agent string under **Custom User-agents** - the **Logs** tab shows the user agent of every blocked request, and your server access log shows the ones that were not blocked. Rate limiting also slows down fast scrapers that fake a browser.

= Does blocking bots in robots.txt actually stop them? =

robots.txt is a voluntary standard – compliant crawlers will respect it, but malicious or poorly configured bots may ignore it. For stronger enforcement, use runtime blocking (PHP layer) or .htaccess blocking (Apache) in addition to robots.txt directives. ScraperBlock lets you enable all three simultaneously.

= What is the difference between runtime blocking and .htaccess blocking? =

Runtime blocking intercepts requests at the PHP level – it works on any web server (Apache, Nginx, LiteSpeed, etc.) but runs after the server has already accepted the connection. Apache `.htaccess` blocking runs at the web server level before PHP executes, making it more efficient for high-traffic sites on Apache. Both can be enabled together.

= Does `.htaccess` blocking work on Nginx or LiteSpeed? =

No. `.htaccess` blocking is Apache-specific. For Nginx and LiteSpeed sites, use runtime blocking and robots.txt mode – both work on any server.

= What are noai meta tags? =

`noai` and `noimageai` are meta tag directives that signal to AI crawlers that the page's content and images should not be used for AI training. They follow the same convention as the existing `noindex` and `nofollow` meta robots tags. Compliance varies by crawler – ScraperBlock outputs these tags on all pages (or per-page if configured) so that compliant crawlers respect your opt-out.

= Can I disable protection on a specific page? =

Yes. ScraperBlock adds a meta box to the post and page editor. You can enable or disable protection individually per page, overriding the global settings.

= How do I monitor which bots are being blocked? =

The **Logs** panel shows the last 50 blocked events with IP address, user-agent, URL, reason, and timestamp. The **Dashboard** widget shows a basic count of blocks in the last 24 hours. Advanced analytics with full historical data, filtering, and CSV export are available in ScraperBlock Pro.

= Does ScraperBlock block competitor price scrapers? =

Yes. Price scrapers typically use identifiable user-agent strings. If a competitor's price bot is in the default block list or you add its user-agent signature manually, ScraperBlock will block it at the PHP layer before any content is served. For WooCommerce stores, this prevents competitors from automatically monitoring and undercutting your prices.

= What is content poisoning and is it in the free version? =

Content poisoning is an advanced technique where detected bots are served subtly incorrect or corrupted content instead of a hard block – degrading the quality of scraped data without alerting the scraper operator. Content poisoning is a ScraperBlock Pro feature. The free version uses hard blocking (403 or redirect response) for all matched bots.

= How do I know if my site is being scraped right now? =

Go to **Settings > ScraperBlock > Logs**. The block log shows the last 50 blocked events with IP address, user-agent, URL path, and timestamp. The Dashboard widget shows a count of blocked requests in the last 24 hours. If you see high volume from unfamiliar user-agents not yet in the default list, copy the user-agent string and add it to your custom signatures. Advanced analytics with full historical data and filtering are available in ScraperBlock Pro.

= Does rate limiting affect real visitors? =

Rate limiting counts page requests per visitor (IP address plus browser) and applies to everyone who is not logged in. The default of 60 requests a minute is far more than a person browsing your site will make, so real visitors aren't affected, while scrapers that pretend to be a normal browser are slowed down. Visitors over the limit get a "429 Too Many Requests" response for a minute. Logged-in users are never rate limited.

= Is this plugin compatible with Cloudflare? =

ScraperBlock's runtime and robots.txt/meta modes work independently of Cloudflare. If you use Cloudflare's bot management features, they complement each other – Cloudflare blocks at the edge, ScraperBlock blocks at the application layer for any traffic that reaches your origin server. `.htaccess` mode applies only to requests that reach your Apache server, same as without Cloudflare.

= Does ScraperBlock affect my site's performance? =

ScraperBlock is a lightweight plugin. User-agent matching is a string comparison that runs early in the request lifecycle and exits immediately for legitimate traffic. The performance overhead for real visitors is negligible.

== Screenshots ==

1. **General tab** – Master switch, protection modules and the signals sent to crawlers.
2. **Bots tab** – AI search bot switch, allowed bot groups, custom user-agents and the default bot list.
3. **Block logs** – Last 50 blocked requests with time, bot, IP address, URL and action.
4. **Per-page protection control** – Meta box in the post and page editor for individual page overrides.

== Changelog ==

= 1.1.3 =
* New: Spanish, French, German, Italian, Dutch and Brazilian Portuguese translations.
* Security: A visitor could fake their IP address with request headers to get past rate limiting or pose as a safe IP. Forwarding headers are now trusted only from Cloudflare, a local proxy or an address listed under the new "Trusted Proxies" setting. If your site uses another CDN or load balancer, add its addresses there.
* Fix: Rate limiting now counts per IP address, so changing the user agent no longer resets the count.
* New: a first-order offer box (20% off with code WELCOME20) at the top of the PRO tab.
* Improved: Settings are grouped into General, Bots, Access & Limits and Logs tabs, with matching field widths and translatable labels.
* Fix: Times in the log no longer shift by your site's timezone offset.
* Changed: Lowered the minimum requirement to WordPress 6.0 so more sites can install it.

= 1.1.2 =
* Added: "PRO Features" tab that shows what the PRO edition adds. It replaces the PRO banner on the settings page.
* Improved: Refreshed settings screen: tab icons, a short status summary at the top of each tab, a Save button in each section header and clearer messages.
* Improved: Tested with WordPress 7.2.

= 1.1.1 =
* Fix: Bot blocking did not apply to the REST API, so a blocked bot (for example GPTBot) could still read all your posts and pages as JSON from `/wp-json/`. The same rules now apply to REST requests. Signed-in users and application passwords are not affected. New setting "Protect REST API" (on by default).
* Added: Signatures for older scraping tools: HTTrack, WebCopier, Teleport, Offline Explorer, SiteSucker, libwww-perl, Python-urllib, Java, Apache-HttpClient, Mechanize, Nutch, email harvesters, and the Internet Explorer 5/6 and Mozilla 2/3 browser strings that old scrapers still fake. New allowable groups "Site copiers & offline browsers" and "Outdated browser strings".
* Added: A second batch of signatures (150+ in total): more AI training crawlers (FacebookBot, Timpibot, PanguBot, img2dataset and others), SEO and backlink crawlers (Screaming Frog, SEOkicks, SISTRIX, Rogerbot and others), regional search crawlers (SeznamBot, coccocbot), data-collection and media-monitoring crawlers, more site copiers and scraping libraries.
* Added: Anthropic's Claude-User and Claude-SearchBot and DuckDuckGo's DuckAssistBot are blocked, and are covered by the "Allow AI Search Bots" switch together with the other AI search and assistant bots.
* Added: "Block Empty User-Agent" setting (on by default). Requests with no user agent are blocked, including in `.htaccess` rules. Signed-in users are exempt. Turn it off if one of your own tools sends no user agent, or add its IP under Never Block.
* Improved: The `.htaccess` Blocking hint now explains that it is the setting to use with a page cache.

= 1.1.0 =
* Added: "Allowed Bot Groups" setting. Let whole groups of built-in bots through (SEO tools, regional search engines, social link previews, web archives, scripts and headless browsers, data brokers) while AI training crawlers stay blocked. Applies to runtime blocking, robots.txt directives and `.htaccess` rules. Nothing is allowed by default, so existing protection is unchanged.
* Added: "Never Block (Safe IPs)" setting. Up to 10 IP addresses are never blocked or rate limited, with an "Add my IP" button. Also exempted in `.htaccess` rules when `.htaccess` blocking is on (not effective behind a proxy that hides the visitor IP).
* No database changes. Existing settings are kept.

= 1.0.4 =
* Fix: `.htaccess` blocking didn't block any bots. The rules are now combined correctly (with `[OR]`), so matching bots are rejected by Apache before WordPress loads. Existing rules are rewritten automatically the first time an admin page loads after updating.
* Fix: A custom user agent containing a space could produce an invalid `.htaccess` file. Spaces are now escaped safely.
* Fix: Basic Rate Limiting only applied to bots that were already blocked by user agent, so it never slowed anything down. It now applies to every visitor who is not logged in, which catches scrapers that pretend to be a normal browser. Requests over the limit get a 429 "Too Many Requests" response with a Retry-After header.

= 1.0.3 =
* Added: "Allow AI Search Bots" setting. When enabled, AI search and assistant bots (OAI-SearchBot, ChatGPT-User, PerplexityBot, Perplexity-User, MistralAI-User) can read your pages so your store can appear in AI answers, while AI training crawlers stay blocked. Applies to runtime blocking, robots.txt directives and `.htaccess` rules. Off by default, so existing protection is unchanged.
* Added: "Docs" link next to "Settings" on the Plugins screen.
* Added: Support Forum link in the Help menu.
* Improved: Refreshed Help menu design. The menu now closes with the Escape key and is correctly announced to screen readers.

= 1.0.2 =
* Added: Loads plugin translations via `load_plugin_textdomain()` for full compatibility with translation plugins (Loco Translate, WPML String Translation) and manually installed language packs.
* Updated: Regenerated the `.pot` translation template with the latest translatable strings.

= 1.0.1 =
* Improved: Settings page UI for better usability.
* Added: Admin review request notice.
* Added: Pro features notice.

= 1.0.0 =
* Initial release.
* Runtime user-agent blocking with 50+ default AI scraper and crawler signatures.
* robots.txt blocking directives injection.
* Apache `.htaccess` blocking rules.
* `noai` and `noimageai` meta tag output.
* Per-page protection control in post and page editor.
* Custom user-agent signature editor (one per line).
* Basic rate limiting per IP.
* Basic block log (last 50 events) with IP, user-agent, URL, reason, and timestamp.
* Live dashboard count (last 24 hours blocked requests).

== Upgrade Notice ==

= 1.1.3 =
Security fix: visitors could fake their IP to skip rate limiting. Using a CDN other than Cloudflare? Add it under Trusted Proxies. Adds six translations. No database changes – safe to update.

= 1.1.2 =
Refreshed settings screen and tested with the latest WordPress. No database changes – safe to update.

= 1.1.1 =
Important fix: blocked bots could still read your content through the REST API (/wp-json/). They are now blocked there too, and older scraping tools and requests with no user agent are blocked as well. Signed-in users are not affected. Update recommended.

= 1.1.0 =
Adds allowed bot groups (for example let social link previews through) and a never-block safe IP list. Both are off or empty by default, so your current protection does not change. Safe to update.

= 1.0.4 =
Fixes `.htaccess` blocking, which didn't block any bots, makes custom user agents with spaces safe, and makes Basic Rate Limiting apply to all anonymous visitors. Update recommended.

= 1.0.3 =
Adds an option to allow AI search bots while keeping AI training crawlers blocked (off by default), plus a Docs link on the Plugins screen and Help menu improvements. No database changes – safe to update.

= 1.0.2 =
Loads plugin translations for full compatibility with translation plugins and language packs. No database changes – safe to update.

= 1.0.1 =
Adds inline Pro upsell banner, review request notice, and help button in the settings header. No database changes – safe to update.

= 1.0.0 =
Initial release – no upgrade steps required.
