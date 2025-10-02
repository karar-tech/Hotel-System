<?php
session_start();//تبدأ جلسة Session للمستخدم
ob_start("ob_gzhandler");//تقوم بتشغيل ضغط البيانات باستخدام gzip لتحسين سرعة تحميل الصفحة.
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.101.0">
  <title>Signin</title>
  <link href="css/profile.css" rel="stylesheet">
  <link href="css/login.css" rel="stylesheet">
  <link href="./assets/dist/css/bootstrap.min.css" rel="stylesheet">




  <!-- Custom styles for this template -->
  <link href="./css/signin.css" rel="stylesheet">
</head>

<body class="text-center">
  <?php
  //هذه المتغيرات تُستخدم للتحقق من صحة الإدخال وعرض رسائل الخطأ عند الحاجة.
  $E_email = "";
  $E_password = "";
  $er = "";
  $OK = 1;
  //التحقق من بيانات تسجيل الدخول
  if (isset($_POST['login'])) {
    if (isset($_POST['adminEmail']) && isset($_POST['adminPass'])) {
      $email = $_POST['adminEmail'];
      $pass = $_POST['adminPass'];
      //التحقق من الحقول الفارغة
      if (empty($email)) {
        $E_email = "Please Enter the Email";
        $OK = 0;
      }
      if (empty($pass)) {
        $E_password = "Please Enter the Password";
        $OK = 0;
      }
      //التحقق من صحة بيانات المستخدم في قاعدة البيانات
      if ($OK == 1) {
        require_once('db.php');
        $pass = md5($_POST['adminPass']);//يتم تشفير كلمة المرور باستخدام md5()
        $per = 'Admin';
        $sql = "select * from users where user_email = '$email' and user_password = '$pass'";
        $exe = mysqli_query($connection, $sql);
        //التحقق من نوع المستخدم وإعداد الجلسة
        while ($row = mysqli_fetch_assoc($exe)) {
          if ($email == $row['user_email'] && $pass == $row['user_password'] && $per == $row['user_type']) {
            $_SESSION['adminId'] = $row['user_id'];
            $_SESSION['adminName'] = $row['user_name'];
            header('location:dashboard.php');
          }
        }
        if (empty($email) && empty($pass) && empty($per)) {
          $er = 'All fields are required!';
        } else {
          // التحقق من تطابق القيم مع البيانات المخزنة
          if ($email != $row['user_email'] && $pass != $row['user_password'] && $per != $row['user_type']) {
            $er = 'All fields are required!'; // رسالة نجاح (لأغراض الاختبار)
          } else {
            $er = 'Error in Email, Password, or User Type';
          }
        }
      }
    }
  }
  ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <!-- تضمين Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #f8f9fa;
      }

      .form-signin {
        max-width: 330px;
        padding: 15px;
        margin: auto;
        margin-top: 100px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      }

      .form-signin .form-floating:focus-within {
        z-index: 2;
      }

      .form-signin input[type="email"] {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
      }

      .form-signin input[type="password"] {
        margin-bottom: 10px;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
      }

      .error-message {
        color: red;
        font-size: 0.9rem;
        margin-top: 5px;
      }
    </style>
  </head>

  <body class="text-center">
    <main class="form-signin">
      <div class="container mt-5">
        <div class="profile-header">
          <img src="img/hot.png" alt="صورة الملف الشخصي" class="profile-image">

        </div>
      </div>
      <form action="sign_in.php" method="POST">
        <!-- أيقونة -->

        <h1 class="h3 mb-3 fw-normal">Please Sign In To Dashboard</h1>

        <!-- حقل البريد الإلكتروني -->
        <div class="form-floating">
          <input type="email" class="form-control" id="floatingInput" placeholder="Email" name="adminEmail" required>
          <label for="floatingInput">Email address</label>
          <?php if (!empty($E_email)) : ?>
            <div class="error-message"><?php echo $E_email; ?></div>
          <?php endif; ?>
        </div>

        <!-- حقل كلمة المرور -->
        <div class="form-floating">
          <input type="password" class="form-control" id="floatingPassword" placeholder="Password" name="adminPass" required>
          <label for="floatingPassword">Password</label>
          <?php if (!empty($E_password)) : ?>
            <div class="error-message"><?php echo $E_password; ?></div>
          <?php endif; ?>
        </div>

        <!-- رسالة الخطأ العامة -->
        <?php if (!empty($er)) : ?>
          <div class="alert alert-danger mt-3" role="alert">
            <?php echo $er; ?>
          </div>
        <?php endif; ?>

        <!-- زر تسجيل الدخول -->
        <button class="w-100 btn btn-lg btn-primary mt-3" type="submit" name="login">Sign in</button>

        <!-- حقوق النشر -->
        <p class="mt-5 mb-3 text-muted">&copy; Holiday Crown, 2025</p>
      </form>
    </main>

    <!-- تضمين Bootstrap JS (اختياري) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>

  </html>
</body>

</html>
<?php
ob_end_flush();
?>