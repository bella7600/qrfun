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

  <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;700&display=swap" rel="stylesheet">

  <link href="css/bootstrap.min.css" rel="stylesheet">

  <link href="css/bootstrap-icons.css" rel="stylesheet">

  <link href="css/apexcharts.css" rel="stylesheet">

  <link href="css/owl.carousel.min.css" rel="stylesheet">

  <link href="css/owl.theme.default.min.css" rel="stylesheet">

  <link href="css/tooplate-gotto-job.css" rel="stylesheet">

  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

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
  <style>
    img {
      width: 50%;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    .new_tit {
      font-size: 30px;
      padding: 10px 0 10px 0;
      border-bottom: 3px solid #E8E8E8;
      position: relative;
      color: #333;
      font-weight: 400;
    }

    .new_tit::before {
      content: "";
      position: absolute;
      height: 3px;
      width: 80px;
      left: 0;
      bottom: -3px;
      background-color: #FFA600;
    }
  </style>
  <!-- 引入 Chart.js 库 -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- 引入 chartjs-plugin-datalabels 插件 -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

</head>



<body>
    <?php
        $data_b = array();
        $data_p = array();
       
        $activites = mysqli_query($link, "SELECT * FROM `activites` WHERE `aid` = $activity_id");
        $row_a = mysqli_fetch_assoc($activites);
        echo"<p>活動名稱：".$row_a['aname']."</p>";

        $user_a = mysqli_query($link, "SELECT * FROM `user_activites` WHERE `aid` = $activity_id");
        $nums_a = mysqli_num_rows($user_a);
        echo"<p>活動參與人數：$nums_a</p>";

        echo"<h3>攤位</h3>";
        $booth = mysqli_query($link, "SELECT * FROM `booth` WHERE `aid` = $activity_id");
        while ($row_b = mysqli_fetch_array($booth)) {
            echo"<p>攤位名稱：$row_b[3]</p>";
            $user_b = mysqli_query($link, "SELECT * FROM `user_booth` WHERE `bid` = $row_b[2]");
            $nums_b = mysqli_num_rows($user_b);
            echo"<p>參與人數：$nums_b</p>";
            // 添加攤位数据到$data数组
            $data_b[] = array("label" => $row_b[3], "value" => $nums_b);

        }
        echo '<canvas id="pieChart_b" style="width: 400px; height: 400px;"></canvas>';
        // 将$data数组转换为 JSON 格式，以便在 JavaScript 部分使用
        $data_json = json_encode($data_b);

        $prize = mysqli_query($link, "SELECT * FROM `prize` WHERE `aid` = $activity_id");
        while ($row_p = mysqli_fetch_array($prize)) {
            echo"<p>獎品名稱：$row_p[3]</p>";
            $user_p = mysqli_query($link, "SELECT * FROM `user_prize` WHERE `pid` = $row_p[2]");
            $nums_p = mysqli_num_rows($user_p);
            echo"<p>被兌換次數：$nums_p</p>";
            // 添加攤位数据到$data数组
            $data_p[] = array("label" => $row_p[3], "value" => $nums_p);
        }
        echo '<canvas id="pieChart_p" style="width: 200px; height: 200px;"></canvas>';
        // 将$data数组转换为 JSON 格式，以便在 JavaScript 部分使用
        $data_json2 = json_encode($data_p);
    ?>
    <script>
    var ctx = document.getElementById('pieChart_b').getContext('2d');
    var data = <?php echo $data_json; ?>;
    var labels = data.map(item => item.label);
    var values = data.map(item => item.value);

    var pieChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: labels,
        datasets: [{
          data: values,
          backgroundColor: [
            '#5b8ff9',
            '#5ad8a6',
            '#5d7092',
            '#f6bd16',
            '#e8684a',
            '#6dc8ec',
            '#9270ca',
            '#ff9d4d',
            '#269a99',
            '#ff99c3',
            '#bdd2fb',
            '#bdf0da',
            '#c2c9d6',
            '#fbe6a2',
            '#f5c5b5',
            '#b7e3f7',
            '#d4c5ea',
            '#fed8b7',
            '#abd9d8',
            '#ffd5ea',
            '#30225d',
            '#d92378',
            '#36cfb0',
            '#a45745',
            '#c5e06f',
            '#bc85a4',
            '#a0cfe1',
            '#e7edf7',
            // Add more colors as needed
          ],
        }]
      },
      options: {
        responsive: false,
        plugins: {
          datalabels: {
            formatter: (value, ctx) => {
                let sum = values.reduce((acc, val) => acc + val, 0);
                let percentage = ((value / sum) * 100).toFixed(2) + "%";
                return percentage;
            },
            color: '#fff',
            font: {
              weight: 'bold'
            }
          }
        }
      }
    });
    var ctx = document.getElementById('pieChart_p').getContext('2d');
    var data = <?php echo $data_json2; ?>;
    var labels = data.map(item => item.label);
    var values = data.map(item => item.value);

    var pieChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: labels,
        datasets: [{
          data: values,
          backgroundColor: [
            '#5b8ff9',
            '#5ad8a6',
            '#5d7092',
            '#f6bd16',
            '#e8684a',
            '#6dc8ec',
            '#9270ca',
            '#ff9d4d',
            '#269a99',
            '#ff99c3',
            '#bdd2fb',
            '#bdf0da',
            '#c2c9d6',
            '#fbe6a2',
            '#f5c5b5',
            '#b7e3f7',
            '#d4c5ea',
            '#fed8b7',
            '#abd9d8',
            '#ffd5ea',
            // Add more colors as needed
          ],
        }]
      },
      options: {
        responsive: false,
        plugins: {
          datalabels: {
            formatter: (value, ctx) => {
              let sum = values.reduce((acc, val) => acc + val, 0);
              let percentage = (value * 100 / sum).toFixed(2) + "%";
              return percentage;
            },
            color: '#fff',
            font: {
              weight: 'bold'
            }
          }
        }
      }
    });
  </script>

</body>

</html>