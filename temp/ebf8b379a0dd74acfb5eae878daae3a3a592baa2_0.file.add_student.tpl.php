<?php
/* Smarty version 4.3.0, created on 2025-05-12 21:06:03
  from 'C:\xampp\htdocs\student_project\templates\add_student.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.0',
  'unifunc' => 'content_6822469b2590d9_80471886',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ebf8b379a0dd74acfb5eae878daae3a3a592baa2' => 
    array (
      0 => 'C:\\xampp\\htdocs\\student_project\\templates\\add_student.tpl',
      1 => 1747076595,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:sidebar.tpl' => 1,
  ),
),false)) {
function content_6822469b2590d9_80471886 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="container">
    <h2 class="text-center">إضافة طالب جديد</h2>
    
    <?php if (!empty($_smarty_tpl->tpl_vars['error']->value)) {?>
    <div class="alert alert-danger">
        <?php echo $_smarty_tpl->tpl_vars['error']->value;?>

    </div>
    <?php }?>

    <form action="add_student.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="fullname">الاسم الكامل</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email">الإيميل</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="username">اسم المستخدم</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="phone">رقم الهاتف</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="avatar">الصورة الشخصية</label>
            <input type="file" name="avatar" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">إضافة</button>
    </form>
</div>
<?php $_smarty_tpl->_subTemplateRender('file:sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
