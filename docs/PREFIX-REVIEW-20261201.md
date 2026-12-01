# Prefix review — 1.0.2

- Replace short internal product prefixes with descriptive product-specific names; public shortcode unchanged.
- Clean WordPress 7.1.5 SQLite installation, PHP 8.5.3, WP_DEBUG=true; exact ZIP installs and activates; official Plugin Check 2.2.0 has no findings.
- Chromium browser: light desktop1440 and dark-preference mobile390; no page errors or horizontal overflow. Existing calculator interactions render results; two independent Currency/Electricity instances coexist with the four local planners.
- Statsskuld service plugins: explicit consent and source-credit settings preserved on upgrade; fresh install remains opted out; existing newer settings take precedence. PHP upgrade/feed checks, JS calculation checks and real WordPress old/new uninstall cleanup pass.
- All fifteen portfolio plugins audited; nine already use long product identifiers and require no change for this finding.
- Legacy option/cache names are referenced only for migration or uninstall cleanup, never for new writes.
- Browser checked using isolated Playwright Chromium, not the managed OpenClaw profile.
