<?php

include 'connect.php';
$mode = $_POST['mode'];

$sql = mysqli_query($conn, "UPDATE khoadangky SET mode = $mode");
if($sql){
    echo json_encode(["status" => "success", "message" => "Đổi chế độ thành công"]);
}else{
    echo json_encode(["status" => "error", "message" => "Thất bại"]);   
}


?>