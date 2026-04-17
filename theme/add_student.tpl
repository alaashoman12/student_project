<div class="container">
    <h2 class="text-center">إضافة طالب جديد</h2>
    
    {if !empty($error)}
    <div class="alert alert-danger">
        {$error}
    </div>
    {/if}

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
{include file='sidebar.tpl'}

