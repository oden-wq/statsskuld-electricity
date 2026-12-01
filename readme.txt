=== Statsskuld Electricity ===
Contributors: odenwebfinance
Tags: electricity, energy, spot price, chart
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

European day-ahead electricity prices with area selection, responsive charts and customizable Swedish/English widgets.

== Description ==
Display electricity market prices in an informative, responsive widget. Select bidding area, today or tomorrow, light/dark theme, accent color, corner radius and kWh/MWh units. Includes time-weighted daily average, lowest/highest intervals, current interval, chart and accessible interval table. Supports negative prices and local delivery-area timezones.

Prices are day-ahead wholesale observations, NOT an all-inclusive household tariff. Taxes, grid fees and supplier charges are excluded. Currency is retained from the source; the plugin does not convert currencies. Coverage depends on available validated observations. Missing tomorrow prices are shown as unavailable, not zero. Snapshots older than 48 hours are not displayed.

= External service =
After an administrator explicitly enables the service in Settings > Statsskuld Electricity, WordPress requests https://statsskuld.se/api/public/electricity with selected zone/day. The service receives the WordPress server IP and selected zone/day. No visitor identifier is forwarded. Data is provided by ENTSO-E via Statsskuld. Credentials and ingestion remain server-side; no API key is required by the plugin. Successful responses are cached for five minutes; failures have a one-minute retry delay. No external requests occur before administrator consent.

Privacy policy: https://statsskuld.se/artiklar/13718
Site registration terms: https://statsskuld.se/artiklar/13716 (site terms, not a dedicated API agreement).
Source: https://github.com/oden-wq/statsskuld-electricity

== Installation ==
1. Upload the ZIP in Plugins > Add New > Upload Plugin and activate.
2. Enable the external service in Settings > Statsskuld Electricity.
3. Insert a Shortcode block: [statsskuld_electricity zone="SE3" language="sv"]

== Frequently Asked Questions ==
= Can I customize the display? =
[statsskuld_electricity zone="FI" language="en" theme="dark" accent="#d2ae61" radius="16" unit="kwh"]
Language: sv/en. Theme: light/dark. Radius: 0–40 pixels. Unit: kwh/mwh. Multiple independent widgets can be placed on one page.

= Is a backlink required? =
No. The source link is opt-in and disabled by default.

= Why are tomorrow's prices missing? =
They may not yet be published or imported. The widget never substitutes zero for missing data.

= Are Swedish prices in SEK? =
The source currency is shown explicitly. ENTSO-E commonly publishes EUR/MWh, including for Sweden. kWh display divides by 1,000 without currency conversion.

== Screenshots ==
1. Swedish electricity explorer with interval chart and daily statistics.
2. English dark theme with configurable accent and European area selection.

== Changelog ==

= 1.0.2 =
* Use distinctive product prefixes to prevent conflicts with other plugins.
* Preserve existing service consent and source-link settings during upgrades.

= 1.0.1 =
Initial release.
