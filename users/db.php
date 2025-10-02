<?php
// error_reporting(0);
// ini_set('display_errors', 0);

$server = "localhost"; // 127.0.0.1 // ip hosting
$username = "root";
$pass = "";
$db_name = "hotelms";

$connection = @mysqli_connect($server, $username, $pass, $db_name) or die("Error");

// if ($conn->connect_error) {
//     die("فشل الاتصال بقاعدة البيانات: " . $mysqli->connect_error);
// }



// إنشاء اتصال بقاعدة البيانات
// $mysqli = new mysqli("localhost", "username", "password", "database");

// // التحقق من الاتصال
// if ($mysqli->connect_error) {
//     die("فشل الاتصال بقاعدة البيانات: " . $mysqli->connect_error);
// }
