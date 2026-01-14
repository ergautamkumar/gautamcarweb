<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("HTTP/1.1 401 Unauthorized");
    exit();
}

include "../db.php";

$heading_id = isset($_GET['heading_id']) ? (int)$_GET['heading_id'] : 0;
$result = [];

if($heading_id > 0){
    $query = mysqli_query($conn,"
        SELECT id, category_name 
        FROM categories 
        WHERE heading_id='$heading_id'
        ORDER BY category_name ASC
    ");

    while($row = mysqli_fetch_assoc($query)){
        $result[] = [
            'id' => $row['id'],
            'category_name' => $row['category_name']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($result);
