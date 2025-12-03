<?php
require_once '../config.php';

header('Content-Type: application/json');

 $period = $_GET['period'] ?? 'week';
 $data = [];

if ($period == 'month') {
    // Get last 30 days data
    for ($i = 29; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $day_name = $i % 5 == 0 ? date('d M', strtotime("-$i days")) : '';
        
        $daily_sales_query = "SELECT COALESCE(SUM(total), 0) as daily_sales FROM transactions WHERE DATE(created_at) = '$date'";
        $daily_sales_result = $conn->query($daily_sales_query);
        $daily_sales = $daily_sales_result->fetch_assoc()['daily_sales'];
        
        $data['labels'][] = $day_name;
        $data['values'][] = $daily_sales;
    }
} else {
    // Get last 7 days data (default)
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $day_name = date('D', strtotime("-$i days"));
        
        $daily_sales_query = "SELECT COALESCE(SUM(total), 0) as daily_sales FROM transactions WHERE DATE(created_at) = '$date'";
        $daily_sales_result = $conn->query($daily_sales_query);
        $daily_sales = $daily_sales_result->fetch_assoc()['daily_sales'];
        
        $data['labels'][] = $day_name;
        $data['values'][] = $daily_sales;
    }
}

echo json_encode($data);
?>