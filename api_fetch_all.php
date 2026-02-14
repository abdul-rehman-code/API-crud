<?php 
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
include('config.php');
$sql = "SELECT * FROM students";
$run  = mysqli_query($conn, $sql);
if(mysqli_num_rows($run)>0){
   $output = mysqli_fetch_all($run, MYSQLI_ASSOC);//cmbin associate arry
    echo json_encode($output);
}
else{
    echo json_encode(array('mesage'=>'no records found', 'status'=>false));
}

?>