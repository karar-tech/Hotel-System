<?php
$id = $_GET['du'];
require_once('db.php');
$sql = "delete from users where user_id = $id ";
$exe = mysqli_query($connection, $sql);
if (!$exe) {
    echo "Error delete" . mysqli_error($connection);
}
header('location:users.php');
mysqli_close($connection);
