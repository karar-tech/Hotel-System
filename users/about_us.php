<?php
require_once('header.php');
require_once('nav.php');
?>
<!-- main  -->
<div class="row">
        <div class="col-2"></div>
        <div class="col-8">
                <h1>About Us</h1>
                <?php
                require_once('db.php');
                $sql = "select * from about_us order by about_id desc";
                $exe = mysqli_query($connection, $sql);
                $row = mysqli_fetch_assoc($exe);
                $text = $row['about_text'];
                echo "<p>$text</p>";
                mysqli_close($connection);
                ?>
        </div>
        <div class="col-2"></div>
</div>
<?php
require_once('footer.php');
?>