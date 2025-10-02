<?php
include_once "header.php";
include_once "nav.php";
?>

<div class="content">
    <div class="container">
        <div class="page-title">
            <ol class="breadcrumb">
                <b>

                    </li>
            </ol>
        </div>
        <!--  -->
        <div class="content">
            <div class="container">
                <div class="page-title">
                    <ol class="breadcrumb">
                        <li>
                            <a href="dashboard.php">
                                <em class="fa fa-home"></em>
                            </a>
                        </li>
                        <li class="active">
                            <p3> / إدارة المستخدمين </p3>
                        </li>
                    </ol>
                </div>
                <!--  -->

                <div class="card-body">
                    <p class="card-title"></p>
                    <div id="dataTables-example_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12 col-md-6">

                            </div>
                        </div>

                        <!-- Table for Room Management -->
                        <div class="card">
                            <div class="card-header"><a href="" class='btn btn-outline-info btn-classic'>
                                    <i class='fas fa-sync'></i>
                                </a>
                                <a class="btn btn-outline-success btn-classic" href="add_user.php">
                                    <b>اضافة مستخدم</b><i class="fas fa-plus-circle"></i>
                                </a>
                                </a>
                            </div>
                            <div class="card-body">
                                <p class="card-title"></p>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table width="100%" name="report" class="table table-hover dataTable no-footer dtr-inline" id="dataTables-example" role="grid" aria-describedby="dataTables-example_info" style="width: 100%;">
                                            <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 81px;" aria-label="Name: activate to sort column descending" aria-sort="ascending">اسم المستخدم</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 234px;" aria-label="Email: activate to sort column ascending">الإيميل </th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 106px;" aria-label="Role: activate to sort column ascending">رقم الهاتف</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 55px;" aria-label="Type: activate to sort column ascending">الصلاحية</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 70px;" aria-label="Status: activate to sort column ascending">الصورة</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                require_once('db.php');
                                                $sql = "select * from users order by user_id asc";
                                                $result = mysqli_query($connection, $sql);
                                                if (!$result) {
                                                    die("Selected Error");
                                                }
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $id = $row['user_id'];
                                                    $user_name = $row['user_name'];
                                                    $user_email = $row['user_email'];
                                                    $phone = $row['phone'];
                                                    $user_type = $row['user_type'];
                                                    $user_img = $row['user_img'];


                                                    echo "
                                                                         <tr class='odd'>
                                                                        <td class='dtr-control sorting_1' tabindex='0'> $user_name</td>
                                                                        <td>$user_email</td>
                                                                        <td>$phone</td>
                                                                        <td>$user_type</td>
                                                                        <td>$user_img</td>
                                                                       
                                                                        <td class='text-right'>
                                                                           <a href='edit_user.php?eu=$id' class='btn btn-outline-info btn-rounded' onclick='return confirm(\"هل أنت متأكد أنك تريد تعديل هذا المستخدم؟\");'><i class='fas fa-pen'></i></a>
        <a href='del_user.php?du=$id' class='btn btn-outline-danger btn-rounded' onclick='return confirm(\"هل أنت متأكد أنك تريد حذف هذا المستخدم؟\");'><i class='fas fa-trash'></i></a>
                                                                        </td>
                                                                        </tr>   ";
                                                }
                                                mysqli_close($connection);
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-5">
                                        <a href="" class='btn btn-outline-info btn-classic' onclick="printTable('report')">
                                            <b>طباعة تقرير</b> <i class='fas fa-print'></i>
                                        </a>
                                        <!-- <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 1 to 7 of 7 entries</div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        include_once "footer.php";
        ?>