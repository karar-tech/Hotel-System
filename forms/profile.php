<?php
require_once('header.php');
require_once('nav.php');
?>
<?php



// التحقق من وجود الجلسة
if (isset($_SESSION['adminName'])) {
    // الاتصال بقاعدة البيانات
    require_once('db.php');

    // التحقق من الاتصال
    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    // استعلام مهيأ
    $sql = "SELECT * FROM users WHERE user_name = ?";
    $stmt = $connection->prepare($sql);
    if ($stmt) {
        // ربط المعاملات
        $stmt->bind_param("s", $_SESSION['adminName']);

        // تنفيذ الاستعلام
        $stmt->execute();

        // جلب النتيجة
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $email = $row['user_email'];
            $phone = $row['phone'];
            $type = $row['user_type'];
            $img = $row['user_img'];
            $name = $row['user_name'];
            $coun = $row['user_country']; // جلب اسم المستخدم
            echo "User Name: " . $name;
        }
    }
}
?>


<div class="container mt-5">
    <div class="profile-header">
        <img src="img/user.png" alt="صورة الملف الشخصي" class="profile-image">
        <h2><?php echo "$name"; ?> </h2>
        <p><?php echo "$type"; ?> </p>
        <button class="btn btn-primary">تعديل الملف الشخصي</button>
    </div>

    <div class="profile-info mt-4">
        <h4>معلومات إضافية</h4>
        <ul class="list-group">
            <li class="list-group-item"> <?php echo "$email"; ?></li>
            <li class="list-group-item"><?php echo "$phone"; ?></li>
            <li class="list-group-item"><?php echo "$coun"; ?></li>
            <!-- يمكنك إضافة المزيد من المعلومات هنا -->
        </ul>
    </div>

    <div class="mt-4">
        <h4>الأنشطة الأخيرة</h4>
        <ul class="list-group">
            <li class="list-group-item">نشاط 1</li>
            <li class="list-group-item">نشاط 2</li>
            <li class="list-group-item">نشاط 3</li>
            <!-- يمكنك إضافة المزيد من الأنشطة هنا -->
        </ul>
    </div>
</div>
<?php
require_once('footer.php');
?>