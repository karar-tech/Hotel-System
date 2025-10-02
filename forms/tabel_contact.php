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
                            <p3> / التعليقات  </p3>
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
                            
                            <div class="card-body">
                                <p class="card-title"></p>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table width="100%" name="report" class="table table-hover dataTable no-footer dtr-inline" id="dataTables-example" role="grid" aria-describedby="dataTables-example_info" style="width: 100%;">
                                            <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 81px;" aria-label="Name: activate to sort column descending" aria-sort="ascending">#</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 234px;" aria-label="Email: activate to sort column ascending">الأسم</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 106px;" aria-label="Role: activate to sort column ascending">الأيميل</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 55px;" aria-label="Type: activate to sort column ascending">التعليق</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                require_once('db.php');
                                                $sql = "select * from contact_us order by cont_id desc";
                                                $exe = mysqli_query($connection, $sql);
                                                if (!$exe) {
                                                    echo ("Selected Erorr" . mysqli_error($connection));
                                                }
                                                while ($row = mysqli_fetch_assoc($exe)) {
                                                    $id = $row['cont_id'];
                                                    $name = $row['cont_user_name'];
                                                    $email = $row['cont_user_email'];
                                                    $text = $row['cont_user_text'];
                                                    echo "
                                        <tr>
                                          <td>$id</td>
                                          <td>$name</td>
                                          <td>$email</td>
                                          <td>$text</td>
                                        </tr>
                                      ";
                                                }
                                                mysqli_close($connection);
                                                ?>
                                            </tbody>
                                        </table>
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