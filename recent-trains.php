<?php $startTime = array_sum(explode(" ",microtime())); if (!defined('WEBPATH')) die(); 

$key = 'trains';
$popularImageText['key'] = $key;
setCustomPhotostream($popularImageText[$key]['where']);

require_once('includes/uploads-base.php');
?>