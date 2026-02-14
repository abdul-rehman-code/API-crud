<?php 
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');


$data = json_decode(file_get_contents("php://input"), true);
$student_id = $data['sid'];
include('config.php');
$sql = "SELECT * FROM students WHERE id= $student_id";
$run  = mysqli_query($conn, $sql);
if(mysqli_num_rows($run)>0){
   $output = mysqli_fetch_all($run, MYSQLI_ASSOC);//cmbin associate arry
    echo json_encode($output);
}
else{
    echo json_encode(array('mesage'=>'no records found', 'status'=>false));
}

?>