<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
// $data = json_decode(file_get_contents("php://input"), true); // Yaha True associative array dega
// $search_value = $data['search'];

$search_value = isset($_GET['search']) ? $_GET['search'] : die();

include 'config.php';
$sql = "select * from students where studen_name LIKE '%$search_value%' ";
$result = mysqli_query($conn, $sql);

if ( mysqli_num_rows($result) > 0) {
// mysqli_fetch_all gives us the data in 2D array format.
// It's second parameter decide whether its assoc array or indexed. Or maybe both
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
  echo json_encode($data);
} else {
  echo json_encode(['message' => 'Not Any Search..', 'status' => false]);
}



?>