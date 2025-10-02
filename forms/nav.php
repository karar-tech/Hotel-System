<body>
    <div class="wrapper">
        <nav id="sidebar" class="active">
          <br>
            <ul class="list-unstyled components text-info">

                </a>
                <li>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i><b> لوحة التحكم </b> </a>
                </li>

                <li>
                    <a href="tables.php"><i class="fas fa-bed"></i><b> الغرف</b></a>
                </li>
                <li>
                    <a href="staff.php"><i class="fas fa-users"></i><b> الموظفين</b></a>
                </li>
                <li>
                    <a href="users.php"><i class="fas fa-user-friends"></i><b> المستخدمين</b></a>
                </li>
                <li>
                    <a href="tabel_contact.php"><i class="fas fa-comments"></i><b>التعليقات</b></a>
                </li>
                <li>
                    <a href="about_us.php"><i class="fas fa-info-circle"></i><b> معلومات التواصل</b></a>
                </li>

        </nav>
        <?php
        require_once("db.php");
        $sql = "select * from user ";
        $result = mysqli_query($connection, $sql);
        if (!$result) {
            die("Selected Error");
        }
        $row = mysqli_fetch_assoc($result);
        $text = $row['name'];

        ?>
        <div id="body" class="active">
            <nav class="navbar navbar-expand-lg navbar-white bg-white">
                <button type="button" id="sidebarCollapse" class="btn btn-light"><i class="fas fa-bars"></i><span></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="nav navbar-nav ml-auto">
                        <li class="nav-item dropdown">
                            <div class="nav-dropdown">
                                <a href="" class="nav-item nav-link dropdown-toggle text-secondary" data-toggle="dropdown"><i class="fas fa-link"></i> <span>Quick Access</span> <i style="font-size: .8em;" class="fas fa-caret-down"></i></a>
                                <div class="dropdown-menu dropdown-menu-right nav-link-menu">
                                    <ul class="nav-list">
                                        <li><a href="" class="dropdown-item"><i class="fas fa-list"></i> Access Logs</a></li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="" class="dropdown-item"><i class="fas fa-database"></i> room_mang</a></li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="" class="dropdown-item"><i class="fas fa-cloud-download-alt"></i> Updates</a></li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="roles.php" class="dropdown-item"><i class="fas fa-user-shield"></i> Roles</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <div class="nav-dropdown">
                                <div class="profile-usertitle-name"></div>
                                <a href="" class="nav-item nav-link dropdown-toggle text-secondary" data-toggle="dropdown"><i class="fas fa-user"></i>
                                    <span><b><?php echo $_SESSION['adminName']; ?> <?php echo " </b> " ?></span> <span class="indicator label-success"></span>
                                    <i style="font-size: .8em;" class="fas fa-caret-down"></i></a>
                                <div class="dropdown-menu dropdown-menu-right nav-link-menu">
                                    <ul class="nav-list">
                                        <li><a href="profile.php" class="dropdown-item"><i class="fas fa-address-card"></i> ملفي الشخصي</a></li>
                                        
                                        <li><a href="sign_in.php" class="dropdown-item"><i class="fas fa-cog"></i> تسجيل الدخول</a></li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="sign_up.php" class="dropdown-item"><i class="fas fa-sign-in-alt"></i> إنشاء حساب جديد</a></li>
                                        <li><a href="sign_out.php" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>