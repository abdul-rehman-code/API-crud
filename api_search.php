<?php 
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

//////////// for post methode
// $data = json_decode(file_get_contents("php://input"), true);
// $search_value = $data['search'];

///for get methode
$search_value = isset($_GET['search']) ? $_GET['search'] : die();
include('config.php');
$sql = "SELECT * FROM students WHERE name LIKE '%{$search_value}%'";
$run  = mysqli_query($conn, $sql);
if(mysqli_num_rows($run)>0){

   $output = mysqli_fetch_all($run, MYSQLI_ASSOC);//cmbin associate arry
    echo json_encode($output);
}
else{
    echo json_encode(array('message'=>'No Search found', 'status'=>false));
}

?>