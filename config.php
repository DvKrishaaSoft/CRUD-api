
<?php
$servername = '68.178.149.187';
$username = 'api-html';
$password = '4eM{Z#tX8dPF';
$dbname = "api";
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if(!$conn){
    die('Database connection error : ' .mysql_error());
}
?>

