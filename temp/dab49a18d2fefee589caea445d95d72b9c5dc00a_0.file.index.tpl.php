<?php
/* Smarty version 4.3.0, created on 2025-06-16 16:07:36
  from 'C:\xampp\htdocs\student_project\theme\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.0',
  'unifunc' => 'content_68502528391067_54627956',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dab49a18d2fefee589caea445d95d72b9c5dc00a' => 
    array (
      0 => 'C:\\xampp\\htdocs\\student_project\\theme\\index.tpl',
      1 => 1747075925,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68502528391067_54627956 (Smarty_Internal_Template $_smarty_tpl) {
?>    <div class="container text-center">
        <div class="main-container center-block">
            <h3 class="text-center">عرض الطلاب يا وحش 😎</h3>
            <img src="alaa.jpg" alt="شعار الموقع" class="logo">

            <div class="alert alert-info">
                <?php echo $_smarty_tpl->tpl_vars['message']->value;?>

            </div>

            <a href="students_list.php" class="btn btn-primary">عرض قائمة الطلاب</a>
        </div>
    </div><?php }
}
