<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Access-Control-Allow-Headers, Authorization, X-Requested-With');


$data = json_decode(file_get_contents("php://input"), true);
$sid = $data['sid'];
$sname = $data['sname'];
$sage = $data['sage'];
$scity = $data['scity'];

include 'config.php';
$sql = "UPDATE students SET studen_name='$sname', age= $sage, city='$scity' WHERE id= $sid ";

$result = mysqli_query($conn, $sql);

if ( $result ) {
  echo json_encode( ['message' => 'Data Updated', 'status' => true] );
} else {
  echo json_encode( ['message' => 'Data Not Updated', 'status' => false]);
}

?>
