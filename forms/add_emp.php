<?php
require_once("header.php");
require_once("nav.php");
?>

<div class="col-lg-12">
    <div class="card shadow-lg">
        <br>
        <div class="card-header bg-primary text-white">
            <h4 class="card-title mb-0">إضافة موظف جديد</h4>
        </div>
        <div class="card-body">
            <div class="emp-response alert" role="alert" style="display: none;"></div>
            <form role="form" id="addEmployee" data-toggle="validator" novalidate="true">
                <div class="row">
                    <!-- المهنة -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-briefcase me-2"></i>المهنة</label>
                        <select class="form-control select2" id="staff_type" required data-error="اختر المهنة">
                            <option selected disabled>اختر المهنة</option>
                            <option value="1">مدير</option>
                            <option value="2">موظف حجوزات</option>
                            <option value="3">موظف استقبال</option>
                            <option value="4">طباخ</option>
                            <option value="5">نادل</option>
                            <option value="6">مضيف الغرف</option>
                            <option value="7">موظف إرشاد</option>
                            <option value="8">مهندس صيانة</option>
                            <option value="9">محاسب</option>
                        </select>
                        <div class="help-block with-errors text-danger"></div>
                    </div>

                    <!-- وقت العمل -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-clock me-2"></i>وقت العمل</label>
                        <select class="form-control select2" id="shift" required data-error="اختر وقت العمل">
                            <option selected disabled>اختر وقت العمل</option>
                            <option value="1">الصباح - 5:00 AM - 10:00 AM</option>
                            <option value="2">الظهر - 10:00 AM - 4:00 PM</option>
                            <option value="3">المغرب - 4:00 PM - 10:00 PM</option>
                            <option value="4">ليلي - 10:00 PM - 5:00 AM</option>
                        </select>
                        <div class="help-block with-errors text-danger"></div>
                    </div>

                    <!-- الاسم -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-user me-2"></i>الاسم</label>
                        <input type="text" class="form-control" placeholder="الاسم" id="first_name" required data-error="أدخل الاسم">
                        <div class="help-block with-errors text-danger"></div>
                    </div>

                    <!-- القب -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-user me-2"></i>اللقب</label>
                        <input type="text" class="form-control" placeholder="اللقب" id="last_name">
                    </div>

                    <!-- نوع الإثبات الشخصي -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-id-card me-2"></i>نوع الإثبات الشخصي</label>
                        <select class="form-control select2" id="id_card_id" required onchange="validId(this.value);">
                            <option selected disabled>اختر</option>
                            <option value="1">الهوية الوطنية</option>
                            <option value="2">بطاقة الناخب</option>
                            <option value="3">جواز السفر</option>
                            <option value="4">إقامة الأجنبي</option>
                            <option value="5">رخصة القيادة</option>
                        </select>
                        <div class="help-block with-errors text-danger"></div>
                    </div>

                    <!-- رقم الإثبات الشخصي -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-id-card me-2"></i>رقم الإثبات الشخصي</label>
                        <input type="text" class="form-control" placeholder="رقم الإثبات الشخصي" id="id_card_no" required>
                        <div class="help-block with-errors text-danger"></div>
                    </div>

                    <!-- رقم الهاتف -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-phone me-2"></i>رقم الهاتف</label>
                        <input type="number" class="form-control" placeholder="رقم الهاتف" id="contact_no" required>
                        <div class="help-block with-errors text-danger"></div>
                    </div>

                    <!-- العنوان -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-map-marker-alt me-2"></i>العنوان</label>
                        <input type="text" class="form-control" placeholder="العنوان" id="address" required>
                        <div class="help-block with-errors text-danger"></div>
                    </div>

                    <!-- الراتب -->
                    <div class="form-group col-lg-6 mb-3">
                        <label class="form-label"><i class="fas fa-money-bill-wave me-2"></i>الراتب</label>
                        <input type="number" class="form-control" placeholder="الراتب" id="salary" required data-error="أدخل الراتب">
                        <div class="help-block with-errors text-danger"></div>
                    </div>
                </div>

                <!-- الأزرار -->
                <div class="text-end">
                    <button type="submit" class="btn btn-outline-success btn-lg"><i class="fas fa-save me-2"></i>حفظ</button>
                    <button type="reset" class="btn btn-outline-danger btn-lg"><i class="fas fa-undo me-2"></i>إعادة تعيين</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('addEmployee').addEventListener('submit', function(event) {
        event.preventDefault(); // منع إرسال النموذج تلقائيًا

        // هنا يمكنك إضافة كود لإرسال البيانات عبر AJAX أو أي طريقة أخرى
        // لأغراض التوضيح، سنفترض أن البيانات تم حفظها بنجاح

        // عرض رسالة نجاح
        alert('تم حفظ البيانات بنجاح!');

        // التوجيه إلى صفحة staff.php
        window.location.href = 'staff.php';
    });
</script>

<?php
require_once("footer.php");
?>