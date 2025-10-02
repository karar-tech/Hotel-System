<?php
// تعيين زمن انتهاء صلاحية الجلسة(3600 ثوانٍ)
$sessionTimeout = 3600;

// تعيين عمر ملف تعريف الارتباط (Cookie) الخاص بالجلسة
session_set_cookie_params($sessionTimeout);

// تعيين المدة التي يمكن أن تبقى فيها الجلسة نشطة
ini_set('session.gc_maxlifetime', $sessionTimeout);

// بدء الجلسة
session_start();

// التحقق من وجود الجلسة
if (!isset($_SESSION['adminName']) || !isset($_SESSION['adminId'])) {
	header('Location: sign_in.php'); // توجيه المستخدم إلى صفحة تسجيل الدخول
	exit();
}

// تحديث وقت الجلسة في كل طلب
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $sessionTimeout)) {
	// إذا انتهت مدة الجلسة، قم بتدميرها
	echo "انتهت مدة الجلسة";
	session_unset();     // إزالة جميع المتغيرات من الجلسة
	session_destroy();   // تدمير الجلسة
	header('Location: sign_in.php'); // توجيه المستخدم إلى صفحة تسجيل الدخول
	exit();
} else {
	// تحديث وقت النشاط الأخير
	$_SESSION['LAST_ACTIVITY'] = time();
	echo "Session is active.";
}
