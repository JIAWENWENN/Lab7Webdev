<?php
/**
 * Lab #7 - Main Page with Graphs
 * Server Side Scripting - Graphic Usage using PHP
 * Course: BIC 21203 Web Development
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domestic Expenditure Analysis - Lab #7</title>
    
    <!-- Include Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        header h1 {
            color: #333;
            font-size: 2.2em;
            margin-bottom: 10px;
        }
        
        header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .course-info {
            display: flex;
            gap: 30px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        
        .course-info span {
            background: #f0f0f0;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            color: #555;
        }
        
        .data-selector {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .data-selector h3 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-visitors {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        
        .btn-tourists {
            background: linear-gradient(135deg, #fc4a1a 0%, #f7b733 100%);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .chart-card h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.4em;
        }
        
        .chart-wrapper {
            position: relative;
            height: 400px;
        }
        
        .data-table-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .data-table-section h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .total-row {
            font-weight: bold;
            background: #f0f0f0 !important;
        }
        
        footer {
            background: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        footer p {
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Domestic Visitors & Tourists Expenditure Analysis</h1>
            <p>Statistical Data Visualization using PHP and Chart.js</p>
            <div class="course-info">
                <span>Course: BIC 21203 Web Development</span>
                <span>Lab #7: Server Side Scripting</span>
                <span>Faculty: FSKTM</span>
                <span>Semester: Sem I 2025/2026</span>
            </div>
        </header>
        
        <!-- Data Selection Section -->
        <div class="data-selector">
            <h3>Select Data Source:</h3>
            <div class="btn-group">
                <button class="btn btn-visitors" onclick="loadData('visitors')">
                    Domestic Visitors (2011)
                </button>
                <button class="btn btn-tourists" onclick="loadData('tourists')">
                    Domestic Tourists (2011)
                </button>
            </div>
        </div>
        
        <!-- Charts Container -->
        <div class="charts-container">
            <!-- Bar Chart -->
            <div class="chart-card">
                <h2>Bar Chart - Expenditure by Component</h2>
                <div class="chart-wrapper">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
            
            <!-- Pie Chart -->
            <div class="chart-card">
                <h2>Pie Chart - Percentage Distribution</h2>
                <div class="chart-wrapper">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Data Table Section -->
        <div class="data-table-section">
            <h2>Detailed Expenditure Data</h2>
            <table id="dataTable">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th>Amount (RM)</th>
                        <th>Percentage (%)</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <!-- Data will be loaded dynamically -->
                </tbody>
            </table>
        </div>
        
        <footer>
            <p>Lab #7 Assignment | BIC 21203 Web Development | UTHM</p>
        </footer>
    </div>
    
    <!-- PHP Data (embedded for JavaScript access) -->
    <script>
        // PHP-generated data for JavaScript
        const visitorsData = <?php 
            require_once 'data_functions.php';
            echo json_encode([
                'bar' => getBarChartData('domestic_visitors_expenditure'),
                'pie' => getPieChartData('domestic_visitors_expenditure'),
                'table' => getVisitorsExpenditureData()
            ]);
        ?>;
        
        const touristsData = <?php 
            echo json_encode([
                'bar' => getBarChartData('domestic_tourists_expenditure'),
                'pie' => getPieChartData('domestic_tourists_expenditure'),
                'table' => getTouristsExpenditureData()
            ]);
        ?>;
        
        let currentChartType = 'visitors';
        let barChart, pieChart;
        
        // Color palettes for charts
        const colors = [
            'rgba(255, 99, 132, 0.8)',
            'rgba(54, 162, 235, 0.8)',
            'rgba(255, 206, 86, 0.8)',
            'rgba(75, 192, 192, 0.8)',
            'rgba(153, 102, 255, 0.8)',
            'rgba(255, 159, 64, 0.8)'
        ];
        
        const borderColors = [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)'
        ];
        
        function initCharts(data) {
            // Destroy existing charts if they exist
            if (barChart) barChart.destroy();
            if (pieChart) pieChart.destroy();
            
            // Bar Chart
            const barCtx = document.getElementById('barChart').getContext('2d');
            barChart = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: data.bar.labels,
                    datasets: [{
                        label: 'Expenditure (RM)',
                        data: data.bar.values,
                        backgroundColor: colors,
                        borderColor: borderColors,
                        borderWidth: 2,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Expenditure by Component Category',
                            font: { size: 16 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Amount (RM)',
                                font: { weight: 'bold' }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Expenditure Component',
                                font: { weight: 'bold' }
                            }
                        }
                    }
                }
            });
            
            // Pie Chart
            const pieCtx = document.getElementById('pieChart').getContext('2d');
            pieChart = new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: data.pie.labels,
                    datasets: [{
                        data: data.pie.values,
                        backgroundColor: colors,
                        borderColor: '#fff',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                padding: 15,
                                usePointStyle: true
                            }
                        },
                        title: {
                            display: true,
                            text: 'Percentage Distribution by Component',
                            font: { size: 16 }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed + '%';
                                }
                            }
                        }
                    }
                }
            });
            
            // Update table
            updateTable(data.table);
        }
        
        function updateTable(data) {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';
            
            let total = 0;
            data.forEach(item => {
                total += parseFloat(item.amount);
            });
            
            data.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.component_name}</td>
                    <td>RM ${parseFloat(item.amount).toLocaleString('en-MY', {minimumFractionDigits: 2})}</td>
                    <td>${item.percentage}%</td>
                    <td>${item.category}</td>
                `;
                tbody.appendChild(row);
            });
            
            // Add total row
            const totalRow = document.createElement('tr');
            totalRow.className = 'total-row';
            totalRow.innerHTML = `
                <td><strong>TOTAL</strong></td>
                <td><strong>RM ${total.toLocaleString('en-MY', {minimumFractionDigits: 2})}</strong></td>
                <td><strong>100%</strong></td>
                <td>-</td>
            `;
            tbody.appendChild(totalRow);
        }
        
        function loadData(type) {
            currentChartType = type;
            const data = type === 'visitors' ? visitorsData : touristsData;
            initCharts(data);
        }
        
        // Initialize with visitors data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadData('visitors');
        });
    </script>
</body>
</html>