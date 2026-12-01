<?php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
delete_option('statsskuld_electricity_options');
// Legacy keys are cleanup-only; no new data is stored under these names.
delete_option('sse_options');
foreach (['FI','DK1','DK2','FR','SE1','SE2','SE3','SE4','NO1','NO2','NO3','NO4','NO5','AT','BE','NL','ES','PT','EE','LV','LT','PL','CZ','SK','SI','HU','HR','RO','BG','GR','CH','IT-NORD','IT-CNOR','IT-CSUD','IT-SUD','IT-SICI','IT-SARD','IT-CALA','IE-SEM','DE-LU'] as $statsskuld_electricity_zone) {
 foreach (['today','tomorrow'] as $statsskuld_electricity_day) {
  $statsskuld_electricity_legacy_key='sse_'.md5($statsskuld_electricity_zone.':'.$statsskuld_electricity_day); delete_transient($statsskuld_electricity_legacy_key); delete_transient($statsskuld_electricity_legacy_key.'_retry');
  $statsskuld_electricity_key='statsskuld_electricity_'.md5($statsskuld_electricity_zone.':'.$statsskuld_electricity_day); delete_transient($statsskuld_electricity_key); delete_transient($statsskuld_electricity_key.'_retry');
 }
}
