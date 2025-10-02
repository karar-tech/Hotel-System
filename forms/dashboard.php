<?php
require_once("header.php");
require_once("nav.php");
?>


<?php
// جلب بيانات الغرف
$query = "SELECT 
            SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS booked_rooms,
            SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS available_rooms
          FROM room";
$result = mysqli_query($connection, $query);
$data = mysqli_fetch_assoc($result);//يجلب النتيجة على شكل مصفوفة تحتوي على القيم المطلوبة.

// تحويل البيانات إلى JSON
$json_data = json_encode([// يحوّل مصفوفة PHP إلى JSON حتى يمكن استخدامها في JavaScript لرسم المخطط.
    'booked_rooms' => $data['booked_rooms'],
    'available_rooms' => $data['available_rooms']
]);
?>

<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 page-header">
                <div class="page-pretitle">Overview</div>
                <h2 class="page-title">Dashboard</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6 col-md-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="icon-big text-center">
                                    <i class="teal fas fa-shopping-cart"></i>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="detail">
                                    <p class="detail-subtitle">New Orders</p>
                                    <span class="number">6,267</span>
                                </div>
                            </div>
                        </div>
                        <div class="footer">
                            <hr>
                            <div class="stats">
                                <i class="fas fa-calendar"></i> For this Week
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="icon-big text-center">
                                    <i class="olive fas fa-money-bill-alt"></i>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="detail">
                                    <p class="detail-subtitle">Revenue</p>
                                    <span class="number">$180,900</span>
                                </div>
                            </div>
                        </div>
                        <div class="footer">
                            <hr>
                            <div class="stats">
                                <i class="fas fa-calendar"></i> For this Month
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="icon-big text-center">
                                    <i class="violet fas fa-eye"></i>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="detail">
                                    <p class="detail-subtitle">Page views</p>
                                    <span class="number">28,210</span>
                                </div>
                            </div>
                        </div>
                        <div class="footer">
                            <hr>
                            <div class="stats">
                                <i class="fas fa-stopwatch"></i> For this Month
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3 mt-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="icon-big text-center">
                                    <i class="orange fas fa-envelope"></i>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="detail">
                                    <p class="detail-subtitle">Support Request</p>
                                    <span class="number">75</span>
                                </div>
                            </div>
                        </div>
                        <div class="footer">
                            <hr>
                            <div class="stats">
                                <i class="fas fa-envelope-open-text"></i> For this week
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="content">
                                <div class="head">
                                    <h5 class="mb-0">Traffic Overview</h5>
                                    <p class="text-muted">Current year website visitor data</p>
                                </div>
                                <div class="canvas-wrapper">
                                    <div class="chartjs-size-monitor">
                                        <div class="chartjs-size-monitor-expand">
                                            <div class=""></div>
                                        </div>
                                        <div class="chartjs-size-monitor-shrink">
                                            <div class=""></div>
                                        </div>
                                    </div>
                                    <canvas class="chart chartjs-render-monitor" id="trafficflow" style="display: block; width: 418px; height: 209px;" width="418" height="209"></canvas>
                                </div>
                                <div class="ui hidden divider"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="content">
                                <div class="head">
                                    <h5 class="mb-0">Sales Overview</h5>
                                    <p class="text-muted">Current year sales data</p>
                                </div>
                                <div class="canvas-wrapper">
                                    <div class="chartjs-size-monitor">
                                        <div class="chartjs-size-monitor-expand">
                                            <div class=""></div>
                                        </div>
                                        <div class="chartjs-size-monitor-shrink">
                                            <div class=""></div>
                                        </div>
                                    </div>
                                    <canvas class="chart chartjs-render-monitor" id="sales" width="418" height="209" style="display: block; width: 418px; height: 209px;"></canvas>
                                </div>
                                <div class="ui hidden divider"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">

                </div>
            </div>
            <div class="col-md-6">
                <div class="card">

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6 col-md-6 col-lg-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="dfd text-center">
                                <i class="blue large-icon mb-2 fas fa-thumbs-up"></i>
                                <h4 class="mb-0">+21,900</h4>
                                <p class="text-muted">FACEBOOK PAGE LIKES</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="dfd text-center">
                                <i class="orange large-icon mb-2 fas fa-reply-all"></i>
                                <h4 class="mb-0">+22,566</h4>
                                <p class="text-muted">INSTAGRAM FOLLOWERS</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="dfd text-center">
                                <i class="grey large-icon mb-2 fas fa-envelope"></i>
                                <h4 class="mb-0">+15,566</h4>
                                <p class="text-muted">E-MAIL SUBSCRIBERS</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3">
                <div class="card">
                    <div class="content">
                        <div class="row">
                            <div class="dfd text-center">
                                <i class="olive large-icon mb-2 fas fa-dollar-sign"></i>
                                <h4 class="mb-0">+98,601</h4>
                                <p class="text-muted">TOTAL SALES</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>

<div style="width: 50%; margin: auto;">
    <canvas id="roomPieChart"></canvas>
</div>

<script>
    // تحويل البيانات من PHP إلى JavaScript
    var roomData = <?php echo $json_data; ?>;

    // إنشاء المخطط الدائري
    var ctx = document.getElementById('roomPieChart').getContext('2d');
    var roomPieChart = new Chart(ctx, {
        type: 'pie', // نوع المخطط (دائري)
        data: {
            labels: ['غرف محجوزة', 'غرف متاحة'], // تسميات الأجزاء
            datasets: [{
                data: [roomData.booked_rooms, roomData.available_rooms], // البيانات
                backgroundColor: ['#FF6384', '#36A2EB'], // ألوان الأجزاء
                hoverBackgroundColor: ['#FF6384', '#36A2EB'] // ألوان عند التمرير
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top', // موقع وسيلة الإيضاح
                },
                title: {
                    display: true,
                    text: 'حالة الغرف' // عنوان المخطط
                }
            }
        }
    });
</script>
<?php
require_once("footer.php");
?>