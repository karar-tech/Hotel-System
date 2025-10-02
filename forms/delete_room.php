<?php
$room_id = $_GET['dr'];
require_once('db.php');
$sql = "delete from room where room_id = '$room_id' ";
$result = mysqli_query($connection, $sql);
if ($result) {
    header("Location:tables.php");
} else {
    header("Location:tables.php");
}
mysqli_close($connection);
