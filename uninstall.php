<?php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
delete_option('sse_options');
foreach (['FI','DK1','DK2','FR','SE1','SE2','SE3','SE4','NO1','NO2','NO3','NO4','NO5','AT','BE','NL','ES','PT','EE','LV','LT','PL','CZ','SK','SI','HU','HR','RO','BG','GR','CH','IT-NORD','IT-CNOR','IT-CSUD','IT-SUD','IT-SICI','IT-SARD','IT-CALA','IE-SEM','DE-LU'] as $zone) {
 foreach (['today','tomorrow'] as $day) {
  $key='sse_'.md5($zone.':'.$day); delete_transient($key); delete_transient($key.'_retry');
 }
}
