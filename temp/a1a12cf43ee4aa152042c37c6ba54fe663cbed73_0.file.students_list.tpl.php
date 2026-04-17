<?php
/* Smarty version 4.3.0, created on 2025-05-12 21:57:50
  from 'C:\xampp\htdocs\student_project\templates\students_list.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.0',
  'unifunc' => 'content_682252be40cda2_19090390',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a1a12cf43ee4aa152042c37c6ba54fe663cbed73' => 
    array (
      0 => 'C:\\xampp\\htdocs\\student_project\\templates\\students_list.tpl',
      1 => 1747079862,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:sidebar.tpl' => 1,
  ),
),false)) {
function content_682252be40cda2_19090390 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="container">
    <h2 class="text-center">قائمة الطلبة</h2>
    
    <a href="add_student.php" class="btn btn-success" style="margin-bottom: 15px;">إضافة طالب جديد</a>
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>الصورة</th>
                <th>الاسم الكامل</th>
                <th>الإيميل</th>
                <th>اسم المستخدم</th>
                <th>رقم الهاتف</th>
                <th>تعديل</th>
            </tr>
        </thead>
        <tbody>
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['students']->value, 'student');
$_smarty_tpl->tpl_vars['student']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['student']->value) {
$_smarty_tpl->tpl_vars['student']->do_else = false;
?>
            <tr>
                <td>
                    <img src="upload/students/t/<?php echo $_smarty_tpl->tpl_vars['student']->value['avatar_filename'];?>
" width="50" height="50" />
                </td>
                <td><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['student']->value['fullname'], ENT_QUOTES, 'UTF-8', true);?>
</td>
                <td><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['student']->value['email'], ENT_QUOTES, 'UTF-8', true);?>
</td>
                <td><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['student']->value['username'], ENT_QUOTES, 'UTF-8', true);?>
</td>
                <td><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['student']->value['phone'], ENT_QUOTES, 'UTF-8', true);?>
</td>
                <td>
                    <a href="edit_student.php?id=<?php echo $_smarty_tpl->tpl_vars['student']->value['id'];?>
" class="btn btn-primary btn-sm">تعديل</a>
                </td>
            </tr>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </tbody>
    </table>
</div>
<?php $_smarty_tpl->_subTemplateRender('file:sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
