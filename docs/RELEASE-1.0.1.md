# Release 1.0.1 — 2026-11-28

- New standalone public WordPress client; no private service source or credentials.
- 40 bidding areas backed by validated ENTSO-E observations through Statsskuld.
- WordPress 7.1.5 installation from the built ZIP; official Plugin Check: no errors or warnings.
- Swedish/light and English/dark checked in a real browser, including 390px mobile width without horizontal overflow.
- Area change SE3 → DE-LU fetched and rendered 96 intervals; missing tomorrow prices hide old statistics and show an explicit unavailable message.
- PHP tests verify consent, bounded requests and invalid feed rejection; JS tests verify time-weighted average, negative values and UTC boundaries.
- Screenshots, WordPress banners/icon and a 53.8-second Swedish narrated demonstration with English scene summaries.
- Film fully decoded; audio/video durations differ by 0.026 seconds. Voice uses sv-SE-MattiasNeural +5%, +1Hz and loudness normalization. No human listening assessment claimed.
- WordPress.org submission is blocked by its one-active-review rule. The existing Statsskuld Currency review must finish first; do not create another account or overwrite the currency submission.

ZIP SHA256: `7c0cf4f761d89bf5467ab477b97cd9eeb62d0c09106ad2e398ed382414b5a1bb`.

Final link QA corrected the optional source URL to /elpris (HTTP200); /elpriser was404. Version1.0.1 supersedes1.0.0.
