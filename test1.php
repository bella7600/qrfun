<!doctype html>
<html lang="en">

<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QR Fun!好集好禮好有趣!</title>
  <!-- 引入 Google Charts 库 -->
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

  <!-- CSS FILES -->
  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100;300;400;600;700&display=swap" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;700&display=swap" rel="stylesheet">

  <link href="css/bootstrap.min.css" rel="stylesheet">

  <link href="css/bootstrap-icons.css" rel="stylesheet">

  <link href="css/apexcharts.css" rel="stylesheet">

  <link href="css/owl.carousel.min.css" rel="stylesheet">

  <link href="css/owl.theme.default.min.css" rel="stylesheet">

  <link href="css/tooplate-gotto-job.css" rel="stylesheet">

  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

  <?php
  include("includes/connection.php");
  session_start();
  if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];
    require("includes/app_nav.php");
  }else if(isset($_SESSION['uid'])){
    $uid = $_SESSION['uid'];
    require("includes/user_nav.php");
  }else{
    require("includes/nav.php");
  }
  $activity_id = $_GET['aid'];
  //$booth_id = $_GET['bid'];
  ?>


</head>



<body>
    <?php
        $activites = mysqli_query($link, "SELECT * FROM `activites` WHERE `aid` = $activity_id");
        $row_a = mysqli_fetch_assoc($activites);
        echo"<p>活動名稱：".$row_a['aname']."</p>";

        $user_a = mysqli_query($link, "SELECT * FROM `user_activites` WHERE `aid` = $activity_id");
        $nums_a = mysqli_num_rows($user_a);
        echo"<p>活動參與人數：$nums_a</p>";

        $dat_b = array();
        $data_b[] = ['label_b', 'value_b']; 
        
        echo"<h3>攤位</h3>";
        $booth = mysqli_query($link, "SELECT * FROM `booth` WHERE `aid` = $activity_id");
        while ($row_b = mysqli_fetch_array($booth)) {
            echo"<p>攤位名稱：$row_b[3]</p>";
            $user_b = mysqli_query($link, "SELECT * FROM `user_booth` WHERE `bid` = $row_b[2]");
            $nums_b = mysqli_num_rows($user_b);
            echo"<p>參與人數：$nums_b</p>";
            $data_b[] = [$row_b[3], $nums_b];
        }
        $data_json = json_encode($data_b);
        echo'<div id="piechart_b" style="width: 500px; height: 400px;"></div>';
        
        $dat_p = array();
        $data_p[] = ['label_p', 'value_p'];
        $num_p=0;

        $prize = mysqli_query($link, "SELECT * FROM `prize` WHERE `aid` = $activity_id");
        while ($row_p = mysqli_fetch_array($prize)) {
            echo"<p>獎品名稱：$row_p[3]</p>";
            $user_p = mysqli_query($link, "SELECT * FROM `user_prize` WHERE `pid` = $row_p[2]");
            while ($row_userp = mysqli_fetch_array($user_p)){
                $num_p+=$row_userp[4];
            }
            echo"<p>被兌換次數：$num_p</p>";
            $data_p[] = [$row_p[3], $num_p];
            $num_p=0;          
        }   
        $data_json2 = json_encode($data_p);
        echo'<div id="piechart_p" style="width: 500px; height: 400px;"></div>';


?>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable(<?php echo $data_json; ?>);

        var options = {
            title: '攤位參與人數',
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_b'));

        chart.draw(data, options);
    }
</script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable(<?php echo $data_json2; ?>);

        var options = {
            title: '獎品被兌換次數',
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_p'));

        chart.draw(data, options);
    }
</script>
   
    

</body>

</html>