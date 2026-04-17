<?php
include('inc/config.php');

// التحقق من إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];

    // التحقق من عدم وجود الإيميل أو اسم المستخدم
    $checkEmail = $db->GetRow("SELECT id FROM students WHERE email = ? " , array($email));
    $checkUsername = $db->GetRow("SELECT id FROM students WHERE username = ?", array($username));

    // if ($checkEmail || $checkUsername) {
    //     $smarty->assign('error', 'الإيميل أو اسم المستخدم موجودين بالفعل.');

    //     if ($checkEmail) {
    //     $smarty->assign('error', 'الإيميل مستخدم من قبل.');
    // } elseif ($checkUsername) {
    //     $smarty->assign('error', 'اسم المستخدم مستخدم من قبل.');}


    $errors = [];

    if ($checkEmail) {
        $errors[] = 'الإيميل مستخدم من قبل.';
    }

    if ($checkUsername) {
        $errors[] = 'اسم المستخدم مستخدم من قبل.';
    }

    // رفع الصورة والتأكد من كونها صورة
    $avatarName = $_FILES['avatar']['name'];
    $avatarFile = $_FILES['avatar']['tmp_name'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $avatar_extension = pathinfo($avatarName, PATHINFO_EXTENSION);
    //
    $theimageinfo = getimagesize($avatarFile);
    if($theimageinfo[2] != 1 && $theimageinfo[2] != 2 && $theimageinfo[2] != 3)
    {
        $errors[] = 'الرجاء رفع صورة بصيغة صحيحة (jpg, jpeg, png, gif)';
    }
    elseif (!in_array(strtolower($avatar_extension), $allowed_extensions)) {
        $errors[] = 'الامتداد غير مسموح بيه';
    }

    if (!empty($errors)) {
        $smarty->assign('error', value: implode('<br>', $errors));
    } else {
        // إعادة تسمية الصورة لتجنب التكرار
        $newAvatarName = uniqid() . '.' . $avatar_extension;

        // رفع الصورة إلى المجلد "o/"
        $uploadPath = "upload/students/o/".$newAvatarName;  // تحديد مسار الصورة
        if (move_uploaded_file($avatarFile, $uploadPath)) {
            
            resize_crop_image(700, 455, $uploadPath, "upload/students/t/".$newAvatarName);
            // إدخال البيانات في قاعدة البيانات
            $db->Execute("INSERT INTO students (fullname, email, username, phone, avatar_filename) VALUES (?, ?, ?, ?, ?)", 
                array($fullname, $email, $username, $phone, $newAvatarName));

            
            header("Location: students_list.php");
            exit;
        } else {
            $smarty->assign('error', 'فشل في تخزين الصورة');
        }
    }
}


$smarty->assign('pageTitle', 'اضافة طالب جديد');
$smarty->display('header.tpl');
$smarty->display('add_student.tpl');
$smarty->display('footer.tpl');
?>
