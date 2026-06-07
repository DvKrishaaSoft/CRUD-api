<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Access-Control-Allow-Headers, Authorization, X-Requested-With');


$data = json_decode(file_get_contents("php://input"), true);

$sname = $data['sname'];
$sage = $data['sage'];
$scity = $data['scity'];

include 'config.php';
$sql = "INSERT INTO students ( studen_name, age, city ) VALUES ( '$sname', $sage, '$scity' )";

$result = mysqli_query($conn, $sql);

if ( $result ) {
  echo json_encode(['message' => 'Data Inserted', 'status' => true]);
} else {
  echo json_encode(['message' => 'Data Not Inserted', 'status' => false]);
}


// On postman insert 
// {
//   "sname": "Vinod",
//   "sage": "28",
//   "scity": "Ujjain"
//  }


?>

