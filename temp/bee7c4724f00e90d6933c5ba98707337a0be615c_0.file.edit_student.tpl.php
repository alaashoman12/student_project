<?php
/* Smarty version 4.3.0, created on 2025-06-16 16:07:44
  from 'C:\xampp\htdocs\student_project\theme\edit_student.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.0',
  'unifunc' => 'content_685025301db0e0_43531177',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bee7c4724f00e90d6933c5ba98707337a0be615c' => 
    array (
      0 => 'C:\\xampp\\htdocs\\student_project\\theme\\edit_student.tpl',
      1 => 1747079840,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:sidebar.tpl' => 1,
  ),
),false)) {
function content_685025301db0e0_43531177 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="container">
    <h2 class="text-center">تعديل بيانات الطالب</h2>
    
    <?php if (!empty($_smarty_tpl->tpl_vars['error']->value)) {?>
    <div class="alert alert-danger">
        <?php echo $_smarty_tpl->tpl_vars['error']->value;?>

    </div>
    <?php }?>

    <form action="edit_student.php?id=<?php echo $_smarty_tpl->tpl_vars['student']->value['id'];?>
" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="fullname">الاسم الكامل</label>
            <input type="text" name="fullname" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['student']->value['fullname'];?>
" required>
        </div>
        <div class="form-group">
            <label for="email">الإيميل</label>
            <input type="email" name="email" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['student']->value['email'];?>
" required>
        </div>
        <div class="form-group">
            <label for="username">اسم المستخدم</label>
            <input type="text" name="username" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['student']->value['username'];?>
" required>
        </div>
        <div class="form-group">
            <label for="phone">رقم الهاتف</label>
            <input type="text" name="phone" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['student']->value['phone'];?>
" required>
        </div>
        <div class="form-group">
            <label for="avatar">الصورة الشخصية</label>
            <input type="file" name="avatar" class="form-control">
            <br>
            <?php if ($_smarty_tpl->tpl_vars['student']->value['avatar_filename']) {?>
            <img src="upload/students/t/<?php echo $_smarty_tpl->tpl_vars['student']->value['avatar_filename'];?>
" width="500" height="500">
            <?php }?>
        </div>
        <button type="submit" class="btn btn-primary">تحديث</button>
    </form>
    </div>
    
<?php $_smarty_tpl->_subTemplateRender('file:sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
