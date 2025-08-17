<?php

include '../connect.php';
if(isset($_POST['idNguoiDung'])){
    $idNguoiDung = $_POST['idNguoiDung'];
    $idCaDaDangKy = $_POST['idCaLamDaDangKy'];

    $getThoiGianBatDau = mysqli_fetch_array(mysqli_query($conn, "SELECT calam.thoigianbatdau FROM calam, dangkycalam WHERE calam.maca = dangkycalam.idcalam AND dangkycalam.ID = $idCaDaDangKy"));
    $GioCheckIn = $getThoiGianBatDau[0];
    $updateQuery = mysqli_query($conn, "UPDATE luong SET checkin = '$GioCheckIn' WHERE iddangkycalam = $idCaDaDangKy");
    if($updateQuery){
        echo json_encode(["status" => "success", "message" => "Check-in thành công"]);
    }
}
?>