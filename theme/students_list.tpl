<div class="container">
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
            {foreach from=$students item=student}
            <tr>
                <td>
                    <img src="upload/students/t/{$student.avatar_filename}" width="50" height="50" />
                </td>
                <td>{$student.fullname|escape}</td>
                <td>{$student.email|escape}</td>
                <td>{$student.username|escape}</td>
                <td>{$student.phone|escape}</td>
                <td>
                    <a href="edit_student.php?id={$student.id}" class="btn btn-primary btn-sm">تعديل</a>
                </td>
            </tr>
            {/foreach}
        </tbody>
    </table>
</div>
{include file='sidebar.tpl'}