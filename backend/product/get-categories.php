<?php
include "../db.php";

if(isset($_GET['heading_id'])){
    $heading_id = (int)$_GET['heading_id'];

    $data = [];
    $q = mysqli_query($conn,"
        SELECT id, category_name 
        FROM categories 
        WHERE heading_id = $heading_id
        ORDER BY category_name ASC
    ");

    while($row = mysqli_fetch_assoc($q)){
        $data[] = $row;
    }

    echo json_encode($data);
}
