<?php 
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With');

// Read the input
$data = json_decode(file_get_contents("php://input"), true);

// MATCH THESE TO YOUR FORM 'name' ATTRIBUTES: sname, sage, scity
$student_name = $data['sname']; 
$student_age = $data['sage'];
$student_city = $data['scity'];

include('config.php');

// It's safer to wrap variables in quotes in SQL
$sql = "INSERT INTO students(name, age, city) VALUES('{$student_name}', '{$student_age}', '{$student_city}')";

if(mysqli_query($conn, $sql)){
   // Note: I fixed the spelling of 'message' below
   echo json_encode(array('message'=>'Data Inserted', 'status'=>true));
}
else{
    echo json_encode(array('message'=>'Data not Inserted', 'status'=>false));
}
?>