{* <div class="sidebar">
    <a href="add_student.php">إضافة طالب</a>
    <a href="students_list.php">قائمة الطلاب</a>
    <a href="edit_student.php">تعديل طالب</a>
</div> *}
{* <div class="sidebar" style="position: fixed; left: 0; top: 0; width: 200px; height: 100%; background-color: #f1f1f1; padding-top: 20px;">
    <a href="index.php?action=add_student" style="display: block; padding: 10px; color: #333; text-decoration: none;">إضافة طالب</a>
    <a href="index.php?action=students_list" style="display: block; padding: 10px; color: #333; text-decoration: none;">قائمة الطلاب</a>
    <a href="index.php?action=edit_student" style="display: block; padding: 10px; color: #333; text-decoration: none;">تعديل طالب</a>
</div> *}
{* <div class="sidebar" id="sidebar">
        <a href="index.php">🏠 الرئيسية</a>
        <a href="students_list.php">📋 قائمة الطلاب</a>
        <a href="add_student.php">➕ إضافة طالب</a>
     
     
    </div>


<style>
    /* تصميم الشريط الجانبي */
    .sidebar {
        height: 100%;
        width: 250px;
        background-color: #2C3E50;
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 20px;
        box-shadow: 4px 0px 8px rgba(0,0,0,0.2);
    }

    .sidebar-links {
        list-style-type: none;
        padding: 0;
    }

    .sidebar-links li {
        text-align: center;
        margin: 15px 0;
    }

    .sidebar-links li a {
        text-decoration: none;
        color: white;
        font-size: 18px;
        display: block;
        padding: 15px;
        border-radius: 4px;
        transition: background-color 0.3s ease;
    }

    /* تأثيرات عند التمرير */
    .sidebar-links li a:hover {
        background-color: #3498DB;
    }

    /* عند التمرير على الرابط، تغيير اللون */
    .sidebar-links li a:active {
        background-color: #2980B9;
    }

    /* المسافة التي تتركها الصفحة الرئيسية */
    .container {
        margin-left: 260px;
        padding: 20px;
    }

    /* تأثير عند التمرير على الرابط */
    .sidebar-links li a:hover {
        transform: translateX(5px);
    }
</style>
 *}
 <!-- Sidebar -->
 <!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Sidebar تفاعلي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            direction: ltr;
            background-color: #f4f4f4;
        }

        /* الزر لفتح/إغلاق السايدبار */
        .toggle-btn {
            position: fixed;
            right: 10px;
            top: 10px;
            z-index: 1001;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        /* sidebar */
        .sidebar {
            position: fixed;
            right: -250px; 
            top: 0;
            width: 250px;
            height: 100%;
            background-color: #2c3e50;
            transition: right 0.3s ease;
            z-index: 1000;
            padding-top: 60px;
        }

        .sidebar.open {
            right: 0;
        }

        .sidebar a {
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #34495e;
        }

        /* محتوى الصفحة */
        .main-content {
            padding: 20px;
            transition: margin-right 0.3s ease;
        }

        .shifted {
            margin-right: 250px;
        }
    </style>
</head>
<body>

    <!-- زر فتح السايدبار -->
    <button class="toggle-btn" onclick="toggleSidebar()">☰ القائمة</button>

    <!-- الشريط الجانبي -->
    <div class="sidebar" id="sidebar">
        <a href="index.php">🏠 الرئيسية</a>
        <a href="students_list.php">📋 قائمة الطلاب</a>
        <a href="add_student.php">➕ إضافة طالب</a>
  
     
    </div>

    <!-- محتوى الصفحة -->
    <div class="main-content" id="main">
        <h2>مرحبا بك يا شومان 👑</h2>
        <p>ابدأ باستخدام القوائم على اليمين للتنقل في النظام.</p>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('main');
            sidebar.classList.toggle('open');
            main.classList.toggle('shifted');
        }
    </script>

</body>
</html>
