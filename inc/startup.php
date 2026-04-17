<?php
session_start();

include('libs/smarty/libs/Smarty.class.php');
include('libs/adodb5/adodb.inc.php');
include('functions.php');

$db = ADONewConnection($DBTYPE);
$db->SetFetchMode(ADODB_FETCH_ASSOC);
//$db->debug = true ;
$db->Connect($DBHOST, $DBUSER, $DBPASSWORD, $DBNAME);
$db->setCharset('utf8mb4');

$smarty = new Smarty();
$smarty->setTemplateDir('theme/');
$smarty->setCompileDir('temp/');
?>
