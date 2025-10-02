<?php
require_once('header.php');
// require_once('nav.php');
?>
<!-- main  -->
<div style="margin-top:20px;margin-bottom:20px;" class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <h3>Register on the site</h3>
        <form name="Register" id="reg" method="post" enctype="multipart/form-data">
            <table class="table">
                <tr>
                    <td><label class="form-label">Name:</label></td>
                    <td><input class="form-control" id="name" type="text" name="user_name"
                            placeholder="الاسم الأول   الاسم الأخير"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>

                    <td><label for="passwordInput1">Password:</label></td>
                    <td><input class="form-control" id="pass" type="password" name="user_password1"
                            placeholder="يجب أن يكون هناك على الأقل 4 أحرف كبيرة وصغيرة ورقم ورمز"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label>Confirm Password:</label></td>
                    <td><input class="form-control" id="confirmPassword" type="password" name="user_password1" required oninput="checkPasswordMatch()"><br></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label>Email:</label></td>
                    <td><input class="form-control" id="email" type="email" name="user_email"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input class="form-check-input" id="gender" type="radio" name="user_gender"
                            value="Male">Male <br>
                        <input class="form-check-input" id="gender" type="radio" name="user_gender"
                            value="Female"> Female
                    </td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label>Country:</label></td>
                    <td>
                        <div class="custom-select" name="user_country">
                            <div class="selected-item" name="user_country" onclick="toggleDropdown()">
                                <!-- <select id="countries" onchange="setCountryKey()"> -->
                                <img src="Flag/ye.svg" alt="علم اليمن">
                                <span>اليمن</span>
                                <div class="arrow">▼</div>
                            </div>
                            <div class="alaa" id="dropdown0" name="user_country">
                                <div class="option" value="Yemen" onclick="selectCountry('+967 ', 'اليمن')">
                                    <img src="Flag/ye.svg" alt="علم اليمن">
                                    <span>اليمن</span>
                                </div>
                                <div class="option" value="Palastain" onclick="selectCountry('+970 ', 'فلسطين')">
                                    <img src="Flag/ps.svg" alt="علم فلسطين">
                                    <span>فلسطين</span>
                                </div>
                                <div class="option" data-value="lebonan" onclick="selectCountry('+961 ', 'لبنان')">
                                    <img src="Flag/lb.svg" alt="علم لبنان ">
                                    <span>لبنان</span>
                                </div>
                                <div class="option" data-value="eg" onclick="selectCountry('+964 ', 'اليمن')">
                                    <img src="Flag/iq.svg" alt="علم العراق">
                                    <span>العراق</span>
                                </div>
                                <div class="option" data-value="jo" onclick="selectCountry('+963 ', 'اليمن')">
                                    <img src="Flag/sy.svg" alt="علم سوريا">
                                    <span>سوريا</span>

                                </div>
                                <br>
                                <!-- <input type="text" id="countryKey" placeholder="مفتاح الدولة" readonly> -->
                            </div>
                        </div>
                    </td>
                <tr>
                    <td><label>Phone Number:</label></td>
                    <td><input class="form-control" id="countryKey" type="tel" name="user_tel" placeholder="يجب أن يتكون من 9 أرقام"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <td>
                    <pre> *</pre>
                </td>
                </tr>
                <tr>
                    <td>Uplode Image:</td>
                    <td><label id="format"><input class="form-control" type="file" name="user_uplode" id="user_img" onchange="checkImg();">
                            (jpg,png,svg,jpeg)التنسيقات المسموح بها هنا هي </label>
                    </td>
                </tr>
                <tr>
                    <td><label class="form-check-label">Agree:</label> </td>
                    <td><input class="form-check-input" type="checkbox" name="agree" onclick="theChecker();">
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input class="btn btn-primary" type="submit" value="Register" name="ok" disabled="">
                    </td>
                </tr>
            </table>
        </form>
        <?php
        if (isset($_POST['ok'])) {
            require_once('db.php');
            if (empty($_FILES['user_uplode']['name'])) {
                $name = $_POST['user_name'];
                $pass = md5($_POST['user_password1']);
                $email = $_POST['user_email'];
                $phone = $_POST['user_tel'];
                $gender = $_POST['user_gender'];
                $Country = $_POST['user_country'];
                // $type="User";
                $sql = "insert into users(user_name,user_password,user_email,phone,user_gender,user_country,user_type)
                        values ('$name','$pass','$email','$phone','$gender','$Country','User')";
                $exe = mysqli_query($connection, $sql);
                if (!$exe)
                    die("Error");
            } else {
                $folder = "./uplode/";
                $img = $_FILES['user_uplode']['name'];
                $tmp = $_FILES['user_uplode']['tmp_name'];
                $name = $_POST['user_name'];
                $pass = md5($_POST['user_password2']);
                $email = $_POST['user_email'];
                $phone = $_POST['user_tel'];
                $gender = $_POST['user_gender'];
                $Country = $_POST['user_country'];
                // $type="User";
                $sql = "insert into users(user_name,user_password,user_email,phone,user_gender,user_country,user_type,user_img)
                        values ('$name','$pass','$email','$phone','$gender','$Country','User','$img')";
                $exe = mysqli_query($connection, $sql);
                if (!$exe)
                    die("Error");
                move_uploaded_file($tmp, $folder . $img);
            }
            mysqli_close($connection);
        }
        ?>
    </div>
    <div class="col-md-2"></div>
</div>
<!--  -->
<?php
require_once('footer.php');
?>