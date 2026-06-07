<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Access-Control-Allow-Headers, Authorization, X-Requested-With');


$data = json_decode(file_get_contents("php://input"), true);
$sid = $data['sid'];

include 'config.php';
$sql = "DELETE FROM students WHERE id= $sid";

$result = mysqli_query($conn, $sql);

if ( $result ) {
  echo json_encode( ['message' => 'Record Deleted', 'status' => true] );
} else {
  echo json_encode( ['message' => 'Record Not Deleted', 'status' => false]);
}

?>

