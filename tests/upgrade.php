<?php
// Exercise upgrade boundaries without network access.
define('ABSPATH', __DIR__);
$options = [];
function add_action(...$a) {}
function add_shortcode(...$a) {}
function get_option($key, $default = false) { global $options; return $options[$key] ?? $default; }
function add_option($key, $value) { global $options; if (array_key_exists($key, $options)) return false; $options[$key] = $value; return true; }
function delete_option($key) { global $options; unset($options[$key]); }
require __DIR__ . '/../statsskuld-electricity.php';
function verify($condition) { if (!$condition) throw new Exception('Upgrade boundary failed'); }
statsskuld_electricity_migrate_options();
verify($options === []); // Clean install must remain opted out.
foreach ([false, true] as $enabled) {
    foreach ([false, true] as $credit) {
        $options = ['sse_options' => compact('enabled', 'credit')];
        statsskuld_electricity_migrate_options();
        verify($options === ['statsskuld_electricity_options' => compact('enabled', 'credit')]);
        statsskuld_electricity_migrate_options();
        verify(count($options) === 1); // Idempotent.
    }
}
$options = ['sse_options' => ['enabled' => true, 'credit' => true], 'statsskuld_electricity_options' => ['enabled' => false, 'credit' => false]];
statsskuld_electricity_migrate_options();
verify($options['statsskuld_electricity_options'] === ['enabled' => false, 'credit' => false]); // Never overwrite current consent.
$options = ['sse_options' => 'invalid'];
statsskuld_electricity_migrate_options();
verify(!isset($options['statsskuld_electricity_options']));
echo "PASS: clean-install opt-out, consent/credit preservation, idempotency, existing-setting precedence and malformed legacy data\n";
