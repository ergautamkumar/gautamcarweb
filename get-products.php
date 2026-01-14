<?php
include 'backend/db.php';

$category_id = (int)($_GET['category_id'] ?? 0);

$q = mysqli_query($conn, "
  SELECT 
    p.id,
    p.image,
    p.description,
    s.subcategory_name,
    s.subcategory_slug,
    c.category_name
  FROM products p
  JOIN subcategories s ON s.id = p.subcategory_id
  JOIN categories c ON c.id = p.category_id
  WHERE p.category_id = $category_id
");

$data = [];

while($row = mysqli_fetch_assoc($q)){
  $data[] = $row;
}

echo json_encode($data);
