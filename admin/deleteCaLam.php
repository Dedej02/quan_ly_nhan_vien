<?php
session_start();
include '../connect.php';
if(isset($_POST['id'])){
    $id = $_POST['id'];
    $hoTen = $_COOKIE['hoTen'];
    $getHoTen = mysqli_fetch_array(mysqli_query($conn, "SELECT nguoidung.hoten, calam.tencalam, dangkycalam.ngaydangky FROM nguoidung, dangkycalam, calam WHERE dangkycalam.ID = $id AND dangkycalam.idnguoidung = nguoidung.id AND dangkycalam.idcalam = calam.maca LIMIT 1"));
    $sql = mysqli_query($conn, "DELETE FROM dangkycalam WHERE ID = $id");
    $sql_1 = mysqli_query($conn, "DELETE FROM luong WHERE iddangkycalam = $id");
    $history = "<b>{$hoTen}</b> đã huỷ <b>{$getHoTen[1]}</b> ngày <b>{$getHoTen[2]}</b> của <b>{$getHoTen[0]}</b>";
    $log = mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");
    if($sql && $sql_1){
        echo json_encode(["status" => "success", "message" => "Xoá thành công"]);
    }else{
        echo json_encode(["status" => "error", "message" => "Đã có lỗi xảy ra. Liên hệ người phát triển để xử lí lỗi."]);
    }
}

?>