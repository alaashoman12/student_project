<?php

include('inc/config.php');

// جلب البيانات من قاعدة البيانات
$sql = "SELECT * FROM students ORDER BY id DESC";
$students = $db->GetAll($sql);


$smarty->assign('students', $students);

$smarty->assign('pageTitle', 'عرض الطلبة');

$smarty->display('header.tpl');
$smarty->display('students_list.tpl');
$smarty->display('footer.tpl');
?>
