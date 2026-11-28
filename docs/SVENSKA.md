# Elpriser på din WordPress-sida

1. Hämta ZIP-filen från GitHub-releasen.
2. Öppna **Tillägg → Lägg till nytt → Ladda upp tillägg**, välj ZIP-filen och aktivera.
3. Öppna **Inställningar → Statsskuld Electricity**. Aktivera datatjänsten. Källänken är separat och valfri.
4. Lägg till ett kortkodsblock: `[statsskuld_electricity zone="SE3" language="sv"]`.

Exempel med mörkt tema:

`[statsskuld_electricity zone="SE4" language="sv" theme="dark" accent="#d2ae61" radius="16" unit="kwh"]`

Besökaren väljer elområde och leveransdag. Kortet visar aktuellt intervall eller dygnssnitt när vald dag inte pågår, lägsta/högsta pris, diagram och utfällbar tabell. Tidzonerna följer området.

Priserna är spotpriser från dagen-före-marknaden, utan skatt, elnätsavgift och leverantörspåslag. Svenska områden kan visas i EUR: tillägget behåller källans valuta och gör ingen valutaväxling. Uppgifter för morgondagen visas först när de publicerats och importerats.

Om data saknas visas ett tydligt meddelande. Kontrollera att tjänsten är aktiverad och att WordPress-servern kan ansluta till statsskuld.se via HTTPS. Cache uppdateras efter fem minuter.
