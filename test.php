<!DOCTYPE html>
<html>
<head>
  <title>Pie Chart Example</title>
  <!-- 引入 Chart.js 库 -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <canvas id="myPieChart" style="width: 400px; height: 400px;"></canvas>

  <script>
    
    // 獲取 canvas 元素
    var ctx = document.getElementById('myPieChart').getContext('2d');

    // 數據
    var data = {
      labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple'],
      datasets: [{
        data: [12, 22, 3, 5, 2],
        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4CAF50', '#9C27B0']
      }]
    };

    // 計算總數
    var total = data.datasets[0].data.reduce(function(sum, value) {
      return sum + value;
    }, 0);
    
    // 計算百分比
    var percentages = data.datasets[0].data.map(function(value) {
      return Math.round((value / total) * 100);
    });
    document.write(percentages);

    // 創建圓餅圖
    var myPieChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: data.labels,
        datasets: [{
          data: percentages, // 使用百分比數據
          backgroundColor: data.datasets[0].backgroundColor
        }]
      },
      options: {
        responsive: false,
        tooltips: {
          callbacks: {
            label: function(tooltipItem, data) {
              var dataset = data.datasets[tooltipItem.datasetIndex];
              var percent = dataset.data[tooltipItem.index];
              return data.labels[tooltipItem.index] + ': ' + percent + '%'; // 添加 % 符號
            }
          }
        }
      }
    });
  </script>
</body>
</html>
