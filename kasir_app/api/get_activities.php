<?php
require_once '../config.php';

header('Content-Type: application/json');

 $activities_query = "SELECT * FROM activity_log ORDER BY created_at DESC LIMIT 5";
 $activities_result = $conn->query($activities_query);
 $activities = [];

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'Baru saja';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' menit yang lalu';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' jam yang lalu';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' hari yang lalu';
    } else {
        return date('d M Y', $time);
    }
}

while ($row = $activities_result->fetch_assoc()) {
    $activities[] = [
        'description' => $row['description'],
        'time_ago' => timeAgo($row['created_at'])
    ];
}

echo json_encode($activities);
?>