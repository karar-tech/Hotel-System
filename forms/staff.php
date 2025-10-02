<?php
include_once "header.php";
include_once "nav.php";
?>

<div class="content">
    <div class="container">
        <div class="page-title">
            <ol class="breadcrumb">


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
                            <p> / إدارة الموظفين </p>
                        </li>
                    </ol>
                </div>
                <!--  -->

                <!-- <div class="card-body">
                    <p class="card-title"></p>
                    <div id="dataTables-example_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12 col-md-6">

                            </div>
                        </div> -->



                <!-- Table for Room Management -->
                <div class="card">
                    <div class="card-header"><a href="staff.php" class='btn btn-outline-info btn-classic'>
                            <i class='fas fa-sync'></i>
                        </a>
                        <a href="add_emp.php" class='btn btn-outline-success btn-classic'>
                            <b>اضافة موظف</b> <i class='fas fa-plus-circle'></i>
                        </a>
                        
                    </div>
                    <div class="card-body">
                        <p class="card-title"></p>
                        <div class="row">
                            <div class="col-sm-12">
                                <table width="100%" name="report" class="table table-hover dataTable no-footer dtr-inline" id="dataTables-example" role="grid" aria-describedby="dataTables-example_info" style="width: 100%;">
                                    <thead>
                                        <tr role="row">
                                            <th class="sorting_asc" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 81px;" aria-label="Name: activate to sort column descending" aria-sort="ascending">رقم الموظف</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 234px;" aria-label="Email: activate to sort column ascending">اسم الموظف</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 106px;" aria-label="Role: activate to sort column ascending"> العنوان </th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 55px;" aria-label="Type: activate to sort column ascending">رقم الهاتف</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 70px;" aria-label="Status: activate to sort column ascending">الراتب</th>
                                            <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        require_once('db.php');
                                        $sql = " select emp_id,emp_name,address,salary,contact_no from staff ";
                                        $result = mysqli_query($connection, $sql);
                                        if (!$result) {
                                            die("Selected Error");
                                        }
                                        //يتم عرض بيانات كل موظف في صفوف الجدول.
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $id = $row['emp_id'];
                                            $name = $row['emp_name'];
                                            $contact_no = $row['contact_no'];
                                            $address = $row['address'];
                                            $salary = $row['salary'];


                                            echo "
                                                                         <tr class='odd'>
                                                                        <td class='dtr-control sorting_1' tabindex='0'>$id</td>
                                                                        <td>$name</td>
                                                                        <td>$address</td>
                                                                        <td>$contact_no</td>
                                                                        <td>$salary</td>
                                                                        <td class='text-right'>
                                                                            <a href='edit_emp.php?em=$id' class='btn btn-outline-info btn-rounded'><i class='fas fa-pen'></i></a>
                                                                            <a href='del_emp.php?dm=$id' class='btn btn-outline-danger btn-rounded'><i class='fas fa-trash'></i></a>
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
                                <a href="" class='btn btn-outline-info btn-lg' onclick="printTable('report')">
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