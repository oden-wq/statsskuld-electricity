<?php
/**
 * Plugin Name: Statsskuld Electricity
 * Plugin URI: https://github.com/oden-wq/statsskuld-electricity
 * Description: Customizable European day-ahead electricity prices, charts and delivery-area selection.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.0
 * Author: Statsskuld.se
 * Author URI: https://statsskuld.se
 * License: GPL-2.0-or-later
 * Text Domain: statsskuld-electricity
 */
if (!defined('ABSPATH')) exit;
add_action('admin_init', function () {
    register_setting('sse', 'sse_options', ['sanitize_callback' => function ($v) { return ['enabled' => !empty($v['enabled']), 'credit' => !empty($v['credit'])]; }]);
});
add_action('admin_menu', function () {
    add_options_page('Statsskuld Electricity', 'Statsskuld Electricity', 'manage_options', 'sse', function () {
        if (!current_user_can('manage_options')) return;
        $o = get_option('sse_options', []);
        echo '<div class="wrap"><h1>Statsskuld Electricity</h1><form method="post" action="options.php">';
        settings_fields('sse');
        foreach (['enabled' => 'Enable the external Statsskuld electricity service. Your server IP and chosen area/day are sent; no visitor identifiers are sent.', 'credit' => 'Show optional Statsskuld source link.'] as $key => $label) {
            echo '<p><label><input type="checkbox" name="sse_options[' . esc_attr($key) . ']" value="1" ' . checked(!empty($o[$key]), true, false) . '> ' . esc_html($label) . '</label></p>';
        }
        echo '<p><code>[statsskuld_electricity zone="SE3" language="sv" theme="light" accent="#166534" radius="24" unit="kwh"]</code></p><p>Language: sv/en. Theme: light/dark. Unit: kwh/mwh. Visitors can select an area and today/tomorrow. Wholesale prices exclude taxes, grid and supplier charges.</p>';
        submit_button(); echo '</form></div>';
    });
});
function sse_snapshot($zone, $day) {
    if (empty(get_option('sse_options', [])['enabled'])) return null;
    if (!in_array($zone, ['FI','DK1','DK2','FR','SE1','SE2','SE3','SE4','NO1','NO2','NO3','NO4','NO5','AT','BE','NL','ES','PT','EE','LV','LT','PL','CZ','SK','SI','HU','HR','RO','BG','GR','CH','IT-NORD','IT-CNOR','IT-CSUD','IT-SUD','IT-SICI','IT-SARD','IT-CALA','IE-SEM','DE-LU'], true) || !in_array($day, ['today','tomorrow'], true)) return null;
    $key = 'sse_' . md5($zone . ':' . $day);
    $cached = get_transient($key); if (is_array($cached)) return $cached;
    if (get_transient($key . '_retry')) return null;
    set_transient($key . '_retry', 1, 60);
    $url = add_query_arg(['zone' => $zone, 'day' => $day], 'https://statsskuld.se/api/public/electricity');
    $r = wp_remote_get($url, ['timeout' => 8, 'redirection' => 0, 'limit_response_size' => 131072, 'cookies' => []]);
    if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) return null;
    $d = json_decode(wp_remote_retrieve_body($r), true);
    if (!is_array($d) || ($d['schema_version'] ?? 0) !== 1 || ($d['zone'] ?? '') !== $zone || !is_array($d['intervals'] ?? null) || count($d['intervals']) > 100 || !is_array($d['zones'] ?? null)) return null;
    foreach ($d['intervals'] as $row) {
        if (!is_numeric($row['price'] ?? null) || !is_finite((float)$row['price']) || !preg_match('/^[A-Z]{3}$/D', $row['currency'] ?? '') || ($row['unit'] ?? '') !== 'MWH' || !strtotime($row['start'] ?? '') || !strtotime($row['end'] ?? '') || !strtotime($row['fetched_at'] ?? '')) return null;
    }
    set_transient($key, $d, 300); return $d;
}
add_action('rest_api_init', function () {
    register_rest_route('statsskuld-electricity/v1', '/prices', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function ($request) {
        $zone = strtoupper((string)($request->get_param('zone') ?: 'SE3'));
        $day = (string)($request->get_param('day') ?: 'today');
        $d = sse_snapshot($zone, $day);
        return $d ? rest_ensure_response($d) : new WP_Error('sse_unavailable', 'Electricity data unavailable', ['status' => 503]);
    }]);
});
add_shortcode('statsskuld_electricity', function ($attributes) {
    $a = shortcode_atts(['zone' => 'SE3', 'language' => 'en', 'theme' => 'light', 'accent' => '#166534', 'radius' => '24', 'unit' => 'kwh'], $attributes);
    $sv = $a['language'] === 'sv'; $zone = strtoupper($a['zone']);
    if (!preg_match('/^[A-Z0-9-]{2,12}$/D', $zone)) $zone = 'SE3';
    $s = sse_snapshot($zone, 'today');
    wp_enqueue_style('sse', plugins_url('assets/electricity.css', __FILE__), [], '1.0.0');
    wp_enqueue_script('sse', plugins_url('assets/electricity.js', __FILE__), [], '1.0.0', true);
    $accent = sanitize_hex_color($a['accent']) ?: '#166534';
    $theme = $a['theme'] === 'dark' ? 'dark' : 'light';
    ob_start(); ?>
    <section class="sse" data-theme="<?php echo esc_attr($theme); ?>" data-language="<?php echo $sv ? 'sv' : 'en'; ?>" data-unit="<?php echo $a['unit'] === 'mwh' ? 'mwh' : 'kwh'; ?>" data-zone="<?php echo esc_attr($zone); ?>" data-endpoint="<?php echo esc_url(rest_url('statsskuld-electricity/v1/prices')); ?>" data-snapshot="<?php echo esc_attr(wp_json_encode($s)); ?>" style="--sse-accent:<?php echo esc_attr($accent); ?>;--sse-radius:<?php echo (int)max(0,min(40,(int)$a['radius'])); ?>px">
    <div class="sse-kicker"><?php echo $sv ? 'EUROPAS ELPRISER' : 'EUROPEAN ENERGY'; ?></div>
    <h2><?php echo $sv ? 'Se dygnets energi.' : 'See the shape of your day.'; ?></h2>
    <p class="sse-intro"><?php echo $sv ? 'Jämför spotpriser och hitta dygnets billigaste intervall.' : 'Explore spot prices and find the day’s lowest interval.'; ?></p>
    <div class="sse-controls"><label><?php echo $sv ? 'Elområde' : 'Bidding zone'; ?><select class="sse-zone"></select></label><label><?php echo $sv ? 'Leveransdag' : 'Delivery day'; ?><select class="sse-day"><option value="today"><?php echo $sv ? 'Idag' : 'Today'; ?></option><option value="tomorrow"><?php echo $sv ? 'Imorgon' : 'Tomorrow'; ?></option></select></label></div>
    <div class="sse-status" role="status"><?php echo $sv ? 'Laddar elpriser…' : 'Loading electricity prices…'; ?></div>
    <div class="sse-content" hidden><div class="sse-hero"><span class="sse-hero-label"></span><strong class="sse-price"></strong><span class="sse-unit"></span><small class="sse-current-time"></small></div><div class="sse-stats"></div><div class="sse-chart" role="img"></div><p class="sse-date"></p><details><summary><?php echo $sv ? 'Alla intervall' : 'All intervals'; ?></summary><div class="sse-table-wrap"><table><thead><tr><th><?php echo $sv ? 'Tid' : 'Time'; ?></th><th><?php echo $sv ? 'Pris' : 'Price'; ?></th></tr></thead><tbody></tbody></table></div></details></div>
    <p class="sse-disclosure"><?php echo $sv ? 'Dagen-före-pris på elbörsen. Moms, elskatt, elnät och leverantörspåslag ingår inte. Priser i områdets publicerade valuta, utan valutaväxling.' : 'Day-ahead wholesale prices. Excludes VAT, energy tax, grid fees and supplier charges. Original published currency; no currency conversion.'; ?></p>
    <small class="sse-source">ENTSO-E · Statsskuld</small>
    <?php if (!empty(get_option('sse_options', [])['credit'])): ?><a class="sse-credit" href="https://statsskuld.se/elpriser"><?php echo $sv ? 'Mer om elpriser på Statsskuld.se' : 'Explore electricity prices at Statsskuld.se'; ?></a><?php endif; ?>
    <noscript><?php echo $sv ? 'Aktivera JavaScript för att visa diagram och priser.' : 'Enable JavaScript to display prices and charts.'; ?></noscript></section>
    <?php return ob_get_clean();
});
