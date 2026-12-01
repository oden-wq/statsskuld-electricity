<?php
// Validate consent, upstream boundaries and malformed responses without network access.
define('ABSPATH', __DIR__);
function add_action(...$a){} function add_shortcode(...$a){}
$enabled=false;$calls=0;$body=[];
function get_option(...$a){global $enabled;return ['enabled'=>$enabled];}
function get_transient($k){return false;}function set_transient(...$a){}
function add_query_arg($a,$b){return $b.'?'.http_build_query($a);}
function wp_remote_get($u,$o){global $calls;$calls++;if($o['redirection']!==0||$o['timeout']>8)throw new Exception('Unbounded request');return [];}
function is_wp_error($r){return false;}function wp_remote_retrieve_response_code($r){return 200;}
function wp_remote_retrieve_body($r){global $body;return json_encode($body);}
require __DIR__.'/../statsskuld-electricity.php';
function check($v){if(!$v)throw new Exception('Assertion failed');}
check(statsskuld_electricity_snapshot('SE3','today')===null && $calls===0);
$enabled=true;check(statsskuld_electricity_snapshot('EVIL','today')===null && $calls===0);check(statsskuld_electricity_snapshot('SE3','yesterday')===null&&$calls===0);
$body=['schema_version'=>1,'zone'=>'SE3','zones'=>['SE3'=>['name'=>'Sweden']],'intervals'=>[['start'=>'2026-11-28T00:00:00Z','end'=>'2026-11-28T00:15:00Z','fetched_at'=>'2026-11-28T00:00:00Z','price'=>-12,'currency'=>'EUR','unit'=>'MWH']]];
check(statsskuld_electricity_snapshot('SE3','today')['intervals'][0]['price']===-12);
$body['zone']='FI';check(statsskuld_electricity_snapshot('SE3','today')===null);
$body['zone']='SE3';$body['intervals'][0]['price']='bad';check(statsskuld_electricity_snapshot('SE3','today')===null);
echo "PASS: consent, bounded zones/day/transport, negative price and invalid feed rejection\n";
