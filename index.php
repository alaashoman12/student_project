<?php
include('inc/config.php');

$smarty->assign('message', 'مرحبًا بك يا عزيزي الطالب! 🌟');

$smarty->assign('pageTitle', 'ادارة الطلبة');
$smarty->display( 'header.tpl'); 
$smarty->display( 'index.tpl'); 
$smarty->display( 'footer.tpl'); 
?>