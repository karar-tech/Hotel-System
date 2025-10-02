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
                            <p3> / إدارة الغرف </p3>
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

                        <!-- Add Room Modal -->
                        <div id="addRoom" class="modal fade" role="dialog">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">اضافة غرفة جديدة</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <form id="addRoom" data-toggle="validator" role="form">
                                                    <div class="response"></div>
                                                    <div class="form-group">
                                                        <label>نوع الغرفة</label>
                                                        <select class="form-control" id="room_type_id" required
                                                            data-error="Select Room Type">
                                                            <option selected disabled>اختار رقم الغرفة</option>
                                                            <?php
                                                            $query = "SELECT * FROM room_type";
                                                            $result = mysqli_query($connection, $query);
                                                            if (mysqli_num_rows($result) > 0) {
                                                                while ($room_type = mysqli_fetch_assoc($result)) {
                                                                    echo '<option value="' . $room_type['room_type_id'] . '">' . $room_type['room_type'] . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        <div class="help-block with-errors"></div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>رقم الغرفة</label>
                                                        <input class="form-control" placeholder="رقم الغرفة" id="room_no"
                                                            data-error="Enter Room No" required>
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                    <button class="btn btn-success pull-right">اضافة</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <!-- Modal for Customer Details -->
                        <div id="cutomerDetailsModal" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title text-center"><b>تفاصيل العميل</b></h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table class="table table-responsive table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <td><b>اسم العميل</b></td>
                                                            <td id="customer_name"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>رقم الهاتف</b></td>
                                                            <td id="customer_contact_no"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>البريد الالكتروني</b></td>
                                                            <td id="customer_email"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>نوع الغرفة</b></td>
                                                            <td id="customer_id_card_type"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>رقم الاثبات الشخصي</b></td>
                                                            <td id="customer_id_card_number"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>العنوان</b></td>
                                                            <td id="customer_address"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>المبلغ المتبقي من اصل المبلغ الكلي</b></td>
                                                            <td id="remaining_price"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Check In Modal -->
                        <div id="checkIn" class="modal fade" role="dialog">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title text-center"><b>معلومات الحجز</b></h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table class="table table-responsive table-bordered">

                                                    <tbody>
                                                        <tr>
                                                            <td><b>اسم العميل</b></td>
                                                            <td id="getCustomerName"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>نوع الغرفة</b></td>
                                                            <td id="getRoomType"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>رقم الغرفة</b></td>
                                                            <td id="getRoomNo"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>تاريخ الحجز</b></td>
                                                            <td id="getCheckIn"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>تاريخ انتهاء الحجز</b></td>
                                                            <td id="getCheckOut"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>المبلغ الكلي</b></td>
                                                            <td id="getTotalPrice"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <form role="form" id="advancePayment">
                                                    <div class="payment-response"></div>
                                                    <div class="form-group col-lg-12">
                                                        <label>دفعة مقدمة</label>
                                                        <input type="number" class="form-control" id="advance_payment"
                                                            placeholder="الرجاء اكتب المبلغ الذي تم دفعة مقدمة..">
                                                    </div>
                                                    <input type="hidden" id="getBookingID" value="">
                                                    <button type="submit" class="btn btn-primary pull-right">الدفع وتسجيل الوصل</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- Check Out Modal-->
                        <div id="checkOut" class="modal fade" role="dialog">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title text-center"><b>تاكيد عملية الدفع ومغادرة الغرفة</b></h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table class="table table-responsive table-bordered">

                                                    <tbody>
                                                        <tr>
                                                            <td><b>اسم العميل</b></td>
                                                            <td id="getCustomerName_n"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>نوع الغرفة</b></td>
                                                            <td id="getRoomType_n"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>رقم الغرفة</b></td>
                                                            <td id="getRoomNo_n"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>تاريخ الحجز</b></td>
                                                            <td id="getCheckIn_n"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>تاريخ الانتهاء</b></td>
                                                            <td id="getCheckOut_n"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>المبلغ الكلي</b></td>
                                                            <td id="getTotalPrice_n"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>المبلغ المتبقي</b></td>
                                                            <td id="getRemainingPrice_n"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <form role="form" id="checkOutRoom_n" data-toggle="validator">
                                                    <div class="checkout-response"></div>
                                                    <div class="form-group col-lg-12">
                                                        <label><b>دفع المبلغ المتبقي</b></label>
                                                        <input type="text" class="form-control" id="remaining_amount"
                                                            placeholder="المبلغ المتبقي" required
                                                            data-error="Please Enter Remaining Amount">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                    <input type="hidden" id="getBookingId_n" value="">
                                                    <button type="submit" class="btn btn-primary pull-right">دفع واغلاق الغرفة</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Table for Room Management -->
                        <div class="card">
                            <div class="card-header"> <a href="" class='btn btn-outline-info btn-classic'>
                                    <i class='fas fa-sync'></i>
                                </a>
                                <a class="btn btn-outline-success btn-classic" data-toggle="modal" data-target="#addRoom">
                                    <b>اضافة غرفة</b><i class="fas fa-plus-circle"></i>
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
                                                    <th class="sorting_asc" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 81px;" aria-label="Name: activate to sort column descending" aria-sort="ascending">رقم الغرفة</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 234px;" aria-label="Email: activate to sort column ascending">نوع الغرفة</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 106px;" aria-label="Role: activate to sort column ascending">حالة حجز الغرفة</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 55px;" aria-label="Type: activate to sort column ascending">دفع</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 70px;" aria-label="Status: activate to sort column ascending">المغادرة</th>
                                                    <th class="sorting" tabindex="0" aria-controls="dataTables-example" rowspan="1" colspan="1" style="width: 58px;" aria-label=": activate to sort column ascending">الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $room_query = "SELECT * FROM room NATURAL JOIN room_type WHERE deleteStatus = 0";
                                                $rooms_result = mysqli_query($connection, $room_query);
                                                if (mysqli_num_rows($rooms_result) > 0) {
                                                    while ($rooms = mysqli_fetch_assoc($rooms_result)) {
                                                        $room_id = $rooms['room_id'];
                                                ?>
                                                        <tr>
                                                            <td><?php echo $rooms['room_no']; ?></td>
                                                            <td><?php echo $rooms['room_type']; ?></td>
                                                            <td>
                                                                <?php
                                                                if ($rooms['status'] == 0) {
                                                                    echo '<a href="reservation.php?room_id=' . $rooms['room_id'] . '&room_type_id=' . $rooms['room_type_id'] . '" class="btn btn-outline-success "><h5>حجز الغرفة</h5></a>';
                                                                } else {
                                                                    echo '<a href="#" class="btn btn-outline-danger " ><h5>محجوزة</h5></a>';
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($rooms['status'] == 1 && $rooms['check_in_status'] == 0) {
                                                                    echo '<button class="btn btn-outline-warning " id="checkInRoom" data-id="' . $rooms['room_id'] . '" data-toggle="modal"  data-target="#checkIn"><h5>دفع</h5></button>';
                                                                } elseif ($rooms['status'] == 0) {
                                                                    echo '-';
                                                                } else {
                                                                    echo '<a href="#" class="btn btn-outline-danger " ><b>تم الدفع</a>';
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($rooms['status'] == 1 && $rooms['check_in_status'] == 1) {
                                                                    echo '<b><button class="btn btn-outline-primary" id="checkOutRoom" data-id="' . $rooms['room_id'] . '"><b>تاكيد عملية الدفع والمغادرة</button>';
                                                                } elseif ($rooms['status'] == 0) {
                                                                    echo '-';
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                echo "
                                                            <a href='edit_room.php?er=$room_id' class='btn btn-outline-info btn-rounded'><i class='fas fa-pen'></i></a>
                                                            <a href='delete_room.php?dr=$room_id' class='btn btn-outline-danger btn-rounded' onclick='return confirm(\"أنت متأكد؟\")'><i class='fas fa-trash'></i></a>
                                                        ";
                                                                if ($rooms['status'] == 1) {
                                                                    echo '<button title="Customer Information" data-toggle="modal" data-target="#cutomerDetailsModal" data-id="' . $rooms['room_id'] . '" id="cutomerDetails" class="btn btn-outline-warning btn-rounded" style="border-radius:60px;"><i class="fas fa-eye"></i></button>';
                                                                }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='6'>No Rooms</td></tr>";
                                                }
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
                                        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 1 to 7 of 7 entries</div>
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