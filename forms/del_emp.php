<?php
$id = $_GET['dm'];
require_once('db.php');
$sql = " DELETE FROM `staff` WHERE `emp_id`=$id ";
$exe = mysqli_query($connection, $sql);
if (!$exe) {
    echo "Error delete" . mysqli_error($connection);
}
header('location:staff.php');
mysqli_close($connection);
