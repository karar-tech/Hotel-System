<?php
require_once("header.php");
require_once("nav.php");
?>
<div style="margin-top:20px;margin-bottom:20px;" class="row">
    <div class="col-md-3"></div>
    <div class="col-md-6">
        <br>
        <h3>Contact Us</h3>
        <form method="POST" action="#">
            <div class="row">
                <div class="col-md-12">
                    <input placeholder="Enter Your Name" name="name_sender" class="form-control" type="text">
                </div>
            </div>
            <div style="margin-top:20px;margin-bottom:20px;" class="row">
                <div class="col-md-12">
                    <input placeholder="Enter Your Email" name="email_sender" class="form-control" type="email">
                </div>
            </div>
            <div style="margin-top:20px;margin-bottom:20px;" class="row">
                <div class="col-md-12">
                    <textarea name="message" rows="10" class="form-control"></textarea>
                </div>
            </div>
            <div style="margin-top:20px;margin-bottom:20px;" class="row">
                <div class="col-md-12">
                    <input type="submit" value="Send" class="btn btn-success" name="send">
                    <input type="reset" value="Rest" class="btn btn-secondary" name="Reset">
                </div>
            </div>
        </form>
        <?php
        if(isset($_POST['send'])){
            require_once("config.php");
            $name=$_POST['name_sender'];
            $email=$_POST['email_sender'];
            $text=$_POST['message'];
            $textr=str_replace("'","''",$text);
            $sql="insert into contact_us (cont_user_name,cont_user_email,cont_user_text)
            values ('$name','$email','$textr')";
            $exe = mysqli_query($conn,$sql);
            if(!$exe)
                die("Insert Error");
            mysqli_close($conn);
        }
        ?>
    </div>
    <div class="col-md-3"></div>
</div>
<?php
require_once("footer.php");
?>