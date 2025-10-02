<?php
require_once('header.php');
?>

<!-- زر لفتح النافذة المنبثقة -->


<!-- النافذة المنبثقة -->
<div class="modal fade" id="editRoomModal" tabindex="-1" role="dialog" aria-labelledby="editRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">تعديل غرفة</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-left">
                <hr>
                <?php
                if (isset($_GET['er'])) {//التحقق من وجود معرّف الغرفة (room_id) في الرابط
                    $room_id = $_GET['er'];
                    require_once('db.php');
                    $sql = "SELECT * FROM room WHERE room_id = '$room_id'";
                    $exe = mysqli_query($connection, $sql);
                    if (!$exe) {
                        die("Selected Error: " . mysqli_error($connection));
                    }
                    $row = mysqli_fetch_assoc($exe);
                    $room_id = $row['room_id'];
                    $room_type_id = $row['room_type_id'];
                    $room_no = $row['room_no'];

                    if (isset($_POST['edit_room'])) {
                        $room_type_id = $_POST['room_type_id'];
                        $room_no = $_POST['room_no'];

                        $sql = "UPDATE room SET room_type_id = '$room_type_id', room_no = '$room_no' WHERE room_id = '$room_id'";
                        $exe = mysqli_query($connection, $sql);
                        if (!$exe) {
                            echo "Update Error: " . mysqli_error($connection);
                        } else {
                            echo "<script>window.location.href = 'tables.php';</script>";
                        }
                    }
                }
                ?>

                <form name="Register" id="reg" action="" method="post" enctype="multipart/form-data">
                    <div class="exe"></div>
                    <div class="form-group">
                        <label>نوع الغرفة</label>
                        <select class="form-control" name="room_type_id" required data-error="Select Room Type">
                            <option value="<?php echo $room_type_id; ?>"><?php echo $room_type_id; ?></option>
                            <option value="1">غرفة شخص واحد</option>
                            <option value="2">غرفة شخصين</option>
                            <option value="3">غرفة خمس اشخاص</option>
                            <option value="4">غرفة عائلة</option>
                            <option value="5">سويت</option>
                            <option value="6">جناح ملكي</option>
                            <option value="7">غرفة مشتركة</option>
                            <option value="8">غرف VP</option>
                            <option value="9">غرفة سكن طلاب</option>
                            <option value="10">سكن خاص</option>
                        </select>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group">
                        <label>رقم الغرفة</label>
                        <input class="form-control" value="<?php echo $room_no; ?>" name="room_no" data-error="Enter Room No" required>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">إلغاء</button>
                        <input class="btn btn-success" type="submit" value="حفظ التعديلات" name="edit_room">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    // JavaScript to automatically open the modal on page load
    window.onload = function() {
        $('#editRoomModal').modal('show');
    };

    // JavaScript/jQuery to handle the modal display and form submission
    $(document).on('click', '.edit-room', function() {
        var roomId = $(this).data('id');
        var roomNo = $(this).data('room-no');
        var roomTypeId = $(this).data('room-type-id');

        $('#edit_room_no').val(roomNo);
        $('#edit_room_type_id').val(roomTypeId);

        $('#editRoomModal').modal('show');
    });

    $('#editRoomForm').on('submit', function(e) {
        e.preventDefault();
        // You can add AJAX code here to submit the form and update the room information
    });
</script>
<?php
require_once('footer.php');
?>