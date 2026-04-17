<?php
/* Smarty version 4.3.0, created on 2025-05-12 20:39:42
  from 'C:\xampp\htdocs\student_project\templates\sidebar.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.0',
  'unifunc' => 'content_6822406e0adf17_37405590',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1adf8933fc07b43c99baca0737a193a17c5188a5' => 
    array (
      0 => 'C:\\xampp\\htdocs\\student_project\\templates\\sidebar.tpl',
      1 => 1747070118,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6822406e0adf17_37405590 (Smarty_Internal_Template $_smarty_tpl) {
?> <!-- Sidebar -->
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

    <?php echo '<script'; ?>
>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('main');
            sidebar.classList.toggle('open');
            main.classList.toggle('shifted');
        }
    <?php echo '</script'; ?>
>

</body>
</html>
<?php }
}
