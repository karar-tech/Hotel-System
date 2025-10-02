<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/chartsjs/Chart.min.js"></script>
<script src="assets/js/dashboard-charts.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/vendor/datatables/datatables.min.js"></script>
<script src="assets/js/initiate-datatables.js"></script>
<script src="assets/js/script_validate.js"></script>
<script src="assets/js/Flag.js"></script>
<script src="assets/js/print.js"></script>
<script src="ajax.js"></script>
<!-- <script src="assets/js/foundation-datepicker.min.js"></script> -->
<script src="assets/vendor/airdatepicker/dist/js/datepicker.min.js"></script>
<script src="assets/vendor/airdatepicker/dist/js/i18n/datepicker.en.js"></script>
<script src="assets/vendor/mdtimepicker/mdtimepicker.min.js"></script>
<script type="text/javascript">
    // Initiate time picker
    mdtimepicker('.timepicker', {
        format: 'h:mm tt',
        hourPadding: 'true'
    });
</script>
<script>
    $(document).ready(function() {
        // عند الضغط على زر التعديل
        $('.edit-room-btn').on('click', function() {
            // الحصول على بيانات الغرفة من الزر
            var roomId = $(this).data('room-id');
            var roomNo = $(this).data('room-no');
            var roomTypeId = $(this).data('room-type-id');

            // تعبئة النموذج في النافذة المنبثقة
            $('#editRoomForm input[name="room_no"]').val(roomNo);
            $('#editRoomForm select[name="room_type_id"]').val(roomTypeId);

            // تحديث رابط الإرسال للنموذج
            $('#editRoomForm').attr('action', 'edit_room.php?er=' + roomId);
        });
    });
</script>
</body>

</html>