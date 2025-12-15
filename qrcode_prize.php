<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">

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

    <?php
    include("includes/connection.php");
    session_start();
    if (isset($_SESSION['uid'])) {
        $uid = $_SESSION['uid'];
        $pid = $_GET['pid'];
    } else {
        $pid = $_GET['pid'];
        $result = mysqli_query($link, "SELECT `appid`,`aid` FROM `prize` WHERE `pid` = '$pid'"); //查出appid,aid
        $row = mysqli_fetch_assoc($result);
    ?>
        <script>
            alert("請先登入");
            location.href = "login_user.php?appid=<?php echo $row['appid'] ?>&aid=<?php echo $row['aid'] ?>&pid=<?php echo $pid ?>";
        </script>
    <?php
    }
    # 設定時區
    date_default_timezone_set('Asia/Taipei');
    $today = date('Y-m-d H:i:s'); // 目前的日期


    $result = mysqli_query($link, "SELECT `appid`,`aid`,`point`,`redeemcount` FROM `prize` WHERE `pid` = '$pid'"); //查出appid,aid,point
    $row = mysqli_fetch_assoc($result);

    $result2 = mysqli_query($link, "SELECT `nowpoint` FROM `user_activites` WHERE `uid` = '$uid' AND `aid`='" . $row['aid'] . "'"); //判斷user是否集點資料
    $row2 = mysqli_fetch_assoc($result2);
    $data_nums2 = mysqli_num_rows($result2);
    $result5 = mysqli_query($link, "SELECT aname FROM `activites` WHERE `appid`='" . $row['appid'] . "' AND `aid`='" . $row['aid'] . "'");
    $row5 = mysqli_fetch_assoc($result5);

    ?>

    </script>
    <style>
        .banner {
            /* Set the background image and position */
            background-image: url("images/pointcard/prize.png");
            background-size: cover;
            /* Scale the image to cover the entire element */
            background-position: center center;
            /* Center the image horizontally and vertically */
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            /* 調整高度以適應視窗大小 */
        }

        @media (max-width: 768px) {
            /* Adjust properties for smaller screens */

            /* Scale the image to fit within the element */

        }
    </style>
</head>

<body id="top">


    <?php
    require("includes/user_nav.php");
    ?>
    <main>

        <section class="contact-section section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-12 mx-auto" style="border:3px #696969 solid;">
                        <form class="custom-form contact-form" action="#" method="post" role="form">
                            <form method="POST" enctype="multipart/form-data" action="" class="custom-form hero-form">
                                <div class="col-lg-12 col-md-12 col-12">
                                    <div class="banner">

                                        <?php
                                        if ($data_nums2 > 0) {
                                            if ($row2['nowpoint'] >= $row['point']) {
                                                $nowpoint = $row2['nowpoint'] - $row['point'];
                                                mysqli_query($link, "INSERT INTO `user_prize` (`uid`,`appid`,`aid`,`pid`,`counted`,`datetime`) VALUES ('$uid','" . $row['appid'] . "','" . $row['aid'] . "','$pid','" . $row['redeemcount'] . "','$today')");
                                                $UPDATE = mysqli_query($link, "UPDATE `user_activites` SET `nowpoint` = '$nowpoint' WHERE `uid`='$uid' AND `aid`= '" . $row['aid'] . "'");
                                        ?>
                                               <div class='text-center'>
                                                <br><br>
                                                    <h1 style="color:#787878;padding:20px;"><?php echo $row5['aname']  ?></h1>
                                                    <!--掃描還未掃描過的攤位時顯示-->
                                                    <p style="padding:15px;"></p>
                                                    <div>
                                                        <h5 style="text-align:left; padding:5px;">會員帳號： <?php echo $uid  ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">累積點數： <?php echo $nowpoint ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">兌換獎品點數： <?php echo $row['point'] ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">成功兌換</h5>
                                                    </div>
                                                    <!---->

                                                    <!--掃描已掃過的攤位時顯示
                        <p style="padding:90px;"></p>
                        <div>
                            <h3 style="text-align:left; padding:25px;">同一攤位無法重複集點！</h3>
                        </div>
                        -->

                                                </div>


                                            <?php
                                            } else {
                                                //echo"$nowpoint";
                                            ?>
                                                 <div class='text-center'>
                                                    <br><br>
                                                    <h1 style="color:#787878;padding:20px;"><?php echo $row5['aname']  ?></h1>
                                                    <!--掃描還未掃描過的攤位時顯示-->
                                                    <p style="padding:15px;"></p>
                                                    <div>
                                                        <h5 style="text-align:left; padding:5px;">會員帳號： <?php echo $uid  ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">累積點數： <?php echo $row2['nowpoint'] ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">兌換獎品點數： <?php echo $row['point'] ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">點數不夠不能兌換</h5>
                                                    </div>
                                                    <!---->

                                                    <!--掃描已掃過的攤位時顯示
                        <p style="padding:90px;"></p>
                        <div>
                            <h3 style="text-align:left; padding:25px;">同一攤位無法重複集點！</h3>
                        </div>
                        -->

                                                </div>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                             <div class='text-center'>
                                                    <br><br>
                                                    <h1 style="color:#787878;padding:20px;"><?php echo $row5['aname']  ?></h1>
                                                    <!--掃描還未掃描過的攤位時顯示-->
                                                    <p style="padding:15px;"></p>
                                                    <div>
                                                        <h5 style="text-align:left; padding:5px;">會員帳號： <?php echo $uid  ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">累積點數： <? echo $row2['nowpoint'] ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">要獎品點數： <?php echo $row['point'] ?></h5>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <h5 style="text-align:left; padding:5px;">點數不夠不能兌換</h5>
                                                    </div>
                                                    <!---->

                                                    <!--掃描已掃過的攤位時顯示
                        <p style="padding:90px;"></p>
                        <div>
                            <h3 style="text-align:left; padding:25px;">同一攤位無法重複集點！</h3>
                        </div>
                        -->

                                                </div>
                                        <?php

                                        }
                                        ?>