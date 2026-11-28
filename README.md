# Statsskuld Electricity

A lightweight WordPress electricity-price explorer by [Statsskuld.se](https://statsskuld.se/elpriser): European bidding zones, clear day-ahead charts, Swedish and English, and styling that fits your website.

![Electricity explorer](docs/images/screenshot-1.png)

## Install

Download the ZIP from [Releases](https://github.com/oden-wq/statsskuld-electricity/releases/latest), install it under **Plugins → Add New → Upload**, and activate. Enable the external data service in **Settings → Statsskuld Electricity**, then add a Shortcode block:

```text
[statsskuld_electricity zone="SE3" language="sv"]
[statsskuld_electricity zone="FI" language="en" theme="dark" accent="#d2ae61" radius="16" unit="kwh"]
```

- Choose area and today/tomorrow in the widget.
- Current interval, duration-weighted average, low/high and accessible interval table.
- Original currency, kWh or MWh units; negative prices supported.
- Local area time and timezone labels; market delivery date retained.
- Responsive light/dark themes, accent colour and 0–40px corners.
- Optional attribution link, off by default. No tracking scripts or API key.
- Server-side five-minute cache and explicit service opt-in.

## Coverage

40 bidding areas verified on 28 November 2026: SE1–SE4, NO1–NO5, DK1–DK2, FI, DE-LU, FR, AT, BE, NL, ES, PT, EE, LV, LT, PL, CZ, SK, SI, HU, HR, RO, BG, GR, CH, IE-SEM, IT-NORD, IT-CNOR, IT-CSUD, IT-SUD, IT-SICI, IT-SARD and IT-CALA. Coverage is not a guarantee of daily availability. Ireland currently publishes hourly intervals; the other tested areas publish quarter-hourly intervals.

For Portugal and Ireland, the published market delivery day follows Central European market boundaries. Displayed clock times remain local, so a delivery day can begin at 23:00 on the preceding local calendar date.

## Understand the prices

These are **day-ahead wholesale prices, not household tariffs**. VAT, energy tax, grid fees and supplier charges are excluded. The source currency is displayed explicitly; selecting kWh divides MWh prices by 1,000 and does **not** convert currency. Missing tomorrow data is not displayed as zero. Snapshots older than 48 hours are rejected by the display.

## Service and privacy

With administrator consent, your WordPress server fetches selected area/day data from Statsskuld's public electricity endpoint. It sends your server IP and selected area/day; visitor identifiers are not forwarded. ENTSO-E credentials and ingestion code remain private on Statsskuld's server. This repository contains only the new public client.

[Privacy policy](https://statsskuld.se/artiklar/13718) · [Site registration terms](https://statsskuld.se/artiklar/13716)

## Media and status

[Demo film](https://github.com/oden-wq/statsskuld-electricity/releases/download/v1.0.0/statsskuld-electricity-demo.mp4) · [Swedish installation guide](docs/SVENSKA.md)

![Dark English theme](docs/images/screenshot-2.png)

GitHub installation is available independently of WordPress.org. **Not yet listed in the WordPress directory**: this account must finish its existing currency-plugin review before submitting another plugin.

## Development

No build tool is required for the shipped JS/CSS. `python3 scripts/build.py` creates the installable ZIP. Tests: `node tests/math.cjs` and `php tests/snapshot.php`. Release 1.0.0 was installed and tested on WordPress 7.1.5 and passed official Plugin Check.

GPL-2.0-or-later. See LICENSE.
