<div class="container">
    <h2 class="text-center">تعديل بيانات الطالب</h2>
    
    {if !empty($error)}
    <div class="alert alert-danger">
        {$error}
    </div>
    {/if}

    <form action="edit_student.php?id={$student.id}" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="fullname">الاسم الكامل</label>
            <input type="text" name="fullname" class="form-control" value="{$student.fullname}" required>
        </div>
        <div class="form-group">
            <label for="email">الإيميل</label>
            <input type="email" name="email" class="form-control" value="{$student.email}" required>
        </div>
        <div class="form-group">
            <label for="username">اسم المستخدم</label>
            <input type="text" name="username" class="form-control" value="{$student.username}" required>
        </div>
        <div class="form-group">
            <label for="phone">رقم الهاتف</label>
            <input type="text" name="phone" class="form-control" value="{$student.phone}" required>
        </div>
        <div class="form-group">
            <label for="avatar">الصورة الشخصية</label>
            <input type="file" name="avatar" class="form-control">
            <br>
            {if $student.avatar_filename}
            <img src="upload/students/t/{$student.avatar_filename}" width="500" height="500">
            {/if}
        </div>
        <button type="submit" class="btn btn-primary">تحديث</button>
    </form>
    </div>
    
{include file='sidebar.tpl'}

