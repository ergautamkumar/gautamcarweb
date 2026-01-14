<?php
include "../db.php";

if(isset($_GET['category_id'])){
    $category_id = (int)$_GET['category_id'];

    $data = [];
    $q = mysqli_query($conn,"
        SELECT id, subcategory_name 
        FROM subcategories 
        WHERE category_id = $category_id
        ORDER BY subcategory_name ASC
    ");

    while($row = mysqli_fetch_assoc($q)){
        $data[] = $row;
    }

    echo json_encode($data);
}
