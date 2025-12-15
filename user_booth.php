<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>QR Fun!好集好禮好有趣!</title>

    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100;300;400;600;700&display=swap" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">

    <link href="css/owl.carousel.min.css" rel="stylesheet">

    <link href="css/owl.theme.default.min.css" rel="stylesheet">

    <link href="css/tooplate-gotto-job.css" rel="stylesheet">
    <link href="css/nav.css" rel="stylesheet">

    <?php
        include("includes/connection.php");
        session_start();
        if (isset($_SESSION['uid'])) {
            $uid = $_SESSION['uid'];
            if (isset($_GET['activity_id'])) {
                $activity_id = $_GET['activity_id'];
    
                // 檢查使用者是否已參加過該活動，如果尚未參加，則將活動ID寫入資料表 `user_activities`
                $check_query = mysqli_query($link, "SELECT * FROM `user_activites` WHERE `uid` = '$uid' AND `aid` = '$activity_id'");
                if (mysqli_num_rows($check_query) == 0) {
                    mysqli_query($link, "INSERT INTO `user_activites` (`uid`, `aid`) VALUES ('$uid', '$activity_id')");
                }
            }
            $user_points_result = mysqli_query($link, "SELECT `nowpoint` FROM `user_activites` WHERE `uid` = '$uid'");
            if (mysqli_num_rows($user_points_result) > 0) {
                $user_points_data = mysqli_fetch_assoc($user_points_result);
                $points = $user_points_data['nowpoint'];
            } else {
                $points = 0;
            }
    
    
    
            //$new_points = $points - $qr_code_points;
            //mysqli_query($link, "UPDATE `user_activites` SET `nowpoint` = '$new_points' WHERE `uid` = '$id'");
        } else {
        ?>
            <script>
                alert("請先登入");
                location.href = "login_user.php";
            </script>
    <?php
        }
    ?>
      <style>
        :root {
            --white-color: #ffffff;
            --primary-color: #f1c16d;
            --secondary-color: #f0670d;
            --section-bg-color: #f0f8ff;
            --custom-btn-bg-color: #FFA600;
            --social-icon-link-bg-color: #e7994f;
            --search-activity-bg-color: #FFF3DE;
        }
    </style>
</head>

<body id="top">
    <?php
        require("includes/user_nav.php");
    ?>


    <main>
    <section class="job-section job-featured-section section-padding" id="job-section">
            <div class="container">
                <div class="row">
                    <header class="w3-panel w3-center w3-opacity" style="padding:64px 16px text-center">
                        <h3 class="w3-xlarge">集點過的攤位</h3>
                        <br>
                        <div class="w3-padding-32   text-center">
                            <p>目前累積點數<?php echo $points; ?></p>
                        </div>

                    </header>
                    <!--會員還尚未集點時顯示
                    <h5 class="w3-xlarge w3-center">目前尚未開始集點</h5>
                    -->
                    <div class="col-lg-12 col-12">
                        <?php
                            // 從資料表 `user_activities` 中取得使用者參加過的活動ID及累積點數
                            $user_activities_result = mysqli_query($link, "SELECT `aid`, `nowpoint` FROM `user_activites` WHERE `uid` = '$uid'");
                            $data_nums = mysqli_num_rows($user_activities_result);
                            if ($data_nums > 0) {
                                while ($row = mysqli_fetch_assoc($user_activities_result)) {
                                    $activity_id = $row['aid'];
                                    $nowpoint = $row['nowpoint'];

                                    $booth_result = mysqli_query($link, "SELECT `bid`,`bname`,`address` FROM `booth` WHERE `aid` = '$activity_id'");
                                    $booth_info = mysqli_fetch_assoc($booth_result);
                                    // 輸出活動資訊
                                    if (isset($booth_info['bname']) && !empty($booth_info['bname'])) {
                        ?>

                            <div class="job-thumb d-flex">
                                <div class="job-image-wrap bg-white shadow-lg">
                                    <img src="images/site-header/logo.png" class=" img-fluid" alt="">
                                </div>
                                <div class="job-body d-flex flex-wrap flex-auto align-items-center ms-4">
                                    <div class="mb-3">
                                        <h4 class="job-title mb-lg-0">
                                            <a href="" class="job-title-link"><?php echo  $booth_info['bname'] ?></a>
                                        </h4>

                                        <div class="d-flex flex-wrap align-items-center">
                                            <p class="job-location mb-0">
                                                <i class="custom-icon bi-geo-alt me-1"></i>
                                                <?php echo $booth_info['address'] ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                            } else {
                                echo "<li>攤位信息不存在</li>";
                                    }
                        }
                        ?>


                        <div class="col-lg-12 col-12 text-center mx-auto mb-4">
                            <div class=badge style="text-align:center;" >共N筆資料</div><br>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-center mt-5">
                                    <li class="page-item">
                                        <a class="page-link" href="booth.php?page=1" aria-label="Previous">
                                            <span aria-hidden="true">首頁</span>
                                        </a>
                                    </li>
                                                <li class="page-item active" aria-current="page">
                                                <a class="page-link" href="">1</a></li>
                                            
                                                <li class="page-item">
                                                    <a class="page-link" href="">
                                                    <span aria-hidden="true">></span>
                                                    </a>
                                                </li>
                                            <li class="page-item">
                                                <a class="page-link" href="">
                                                <span aria-hidden="true">末頁</span>
                                                </a>
                                            </li>
                                </ul>
                                <br>
                            </nav>
                            <?php
                                    echo "<a href='user_prize.php?uid=" . $uid . "&activity_id=" . $activity_id . "' aria-label='Previous'><p style='text-align:center'>兌換過的獎品<p></a>";
                                } else {
                                    echo "您尚未參加任何活動。";
                                }
                            ?>                            
                            <a href="user_activity.php" aria-label="Previous"><p style="text-align:center">返回</p></a>
                        </div>

                    </div>
                </div>
        </section>

    <div class="col-lg-50 col-50">
        <div class="w3-container" id="where" style="padding-bottom:64px;">
            <div class="w3-content" style="max-width:700px">
                </dvi>
            </div>
        </div>
    
        </main>
        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/owl.carousel.min.js"></script>
        <script src="js/counter.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/apexcharts.min.js"></script>
        <script type="text/javascript">
            var options = {
                series: [13, 43, 22],
                chart: {
                    width: 380,
                    type: 'pie',
                },
                labels: ['Balance', 'Expense', 'Credit Loan', ],
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            var chart = new ApexCharts(document.querySelector("#pie-chart"), options);
            chart.render();
        </script>

        <script type="text/javascript">
            var options = {
                series: [{
                    name: 'Income',
                    data: [44, 55, 57, 56, 61, 58, 63, 60, 66]
                }, {
                    name: 'Expense',
                    data: [76, 85, 101, 98, 87, 105, 91, 114, 94]
                }, {
                    name: 'Transfer',
                    data: [35, 41, 36, 26, 45, 48, 52, 53, 41]
                }],
                chart: {
                    type: 'bar',
                    height: 350
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
                },
                yaxis: {
                    title: {
                        text: '$ (thousands)'
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return "$ " + val + " thousands"
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#chart"), options);
            chart.render();
        </script>



</body>

</html>