<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadDir = 'uploads/'; // المجلد الذي سيتم حفظ الصورة فيه
    $uploadFile = $uploadDir . basename($_FILES['image']['name']);
    $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
    $maxFileSize = 800 * 1024; // 800 كيلو بايت

    // التحقق من أن الملف هو صورة حقيقية
    $check = getimagesize($_FILES['image']['tmp_name']);
    if ($check === false) {
        echo "الملف ليس صورة حقيقية.";
        exit;
    }

    // التحقق من حجم الملف
    if ($_FILES['image']['size'] > $maxFileSize) {
        echo "حجم الملف يتجاوز 800 كيلو بايت.";
        exit;
    }

    // التحقق من امتداد الملف
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowedExtensions)) {
        echo "امتداد الملف غير مسموح به. المسموح به: " . implode(', ', $allowedExtensions);
        exit;
    }

    // إذا تمت جميع التحققات بنجاح، يتم تحميل الملف
    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
        echo "تم تحميل الصورة بنجاح.";
    } else {
        echo "حدث خطأ أثناء تحميل الصورة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تحميل الصورة</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="image">اختر صورة:</label>
        <input type="file" name="image" id="image" required>
        <button type="submit">تحميل</button>
    </form>
</body>
</html>