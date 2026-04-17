<?php
include('inc/config.php');

// استعلام لجلب بيانات الطالب
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id = ?";
$student = $db->GetRow($sql, array($id));
$smarty->assign('student', $student);

// التحقق من إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $newAvatarFile = $_FILES['avatar']['tmp_name'];

    // التحقق من عدم وجود الإيميل أو اسم المستخدم
    $checkEmail = $db->GetRow("SELECT id FROM students WHERE email = ? AND id != ?", array($email, $id));
    $checkUsername = $db->GetRow("SELECT id FROM students WHERE username = ? AND id != ?", array($username, $id));

    $errors = [];
    if ($checkEmail || $checkUsername) {
        $errors[] = 'الإيميل أو اسم المستخدم موجودين بالفعل.';
    }

    if (!empty($newAvatarFile)) {
        $newAvatarName = $_FILES['avatar']['name'];
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $avatar_extension = pathinfo($newAvatarName, PATHINFO_EXTENSION);
        //
        $theimageinfo = getimagesize($newAvatarFile);
        if($theimageinfo[2] != 1 && $theimageinfo[2] != 2 && $theimageinfo[2] != 3)
        {
            $errors[] = 'الرجاء رفع صورة بصيغة صحيحة (jpg, jpeg, png, gif)';
        }
        elseif (!in_array(strtolower($avatar_extension), $allowed_extensions)) {
            $errors[] = 'الامتداد غير مسموح بيه';
        }
    }
       
        
    if (!empty($errors)) {
         $smarty->assign('error', value: implode('<br>', $errors));
   }
    else
    {
        if (!empty($newAvatarFile)) {
            // التحقق من نوع الصورة ورفعها
            $newAvatarName = uniqid() . '.' . $avatar_extension;
            $uploadPath = "upload/students/o/".$newAvatarName;  // تحديد مسار الصورة
            if(move_uploaded_file($newAvatarFile, $uploadPath)){
                 resize_crop_image(700, 455, $uploadPath, "upload/students/t/".$newAvatarName);
                $avatar = $newAvatarName;
            }
             else {
                // إذا لم يتم رفع صورة جديدة، استخدم الصورة القديمة
                $avatar = $student['avatar_filename'];
            }
        } else {
            // إذا لم يتم رفع صورة جديدة، استخدم الصورة القديمة
            $avatar = $student['avatar_filename'];
        }
       
        $db->Execute("UPDATE students SET fullname = ?, email = ?, username = ?, phone = ?, avatar_filename = ? WHERE id = ?", 
            array($fullname, $email, $username, $phone, $avatar, $id));

        header("Location: students_list.php");
        exit;
    }
}

$smarty->assign('pageTitle', 'تعديل الطلاب ');
$smarty->display('header.tpl');
$smarty->display('edit_student.tpl');
$smarty->display('footer.tpl');
?>
