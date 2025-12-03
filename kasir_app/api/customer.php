<?php
// api/customers.php
header('Content-Type: application/json');

require_once '../config/database.php';

 $sql = "SELECT PelangganID as id, NamaPelanggan as name FROM kasir_pelanggan";
 $result = $conn->query($sql);

 $customers = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}

echo json_encode($customers);

 $conn->close();
?>