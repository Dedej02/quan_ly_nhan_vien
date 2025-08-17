<?php

include '../connect.php';
$hoTen = $_POST['hoTen'];
$idNhanVien = $_POST['idNhanVien'];
$hoTenNhanVien = $_POST['hoTenNhanVien'];
$ngayUngTien = $_POST['ngay'];
$soTien = $_POST['soTien'];
$liDo = $_POST['liDo'];
$ghiChu = "$hoTen đã ứng tiền cho nhân viên $hoTenNhanVien với số tiền : $soTien";

if($idNhanVien == "" || $ngayUngTien == "" || $soTien == "" || $liDo == ""){
    echo json_encode(["status" => "error", "message" => "Vui lòng điền đầy đủ thông tin"]);
}else{
    $sql = mysqli_query($conn, "INSERT INTO ungluong (idnguoidung, ngay, sotien, lido, ghichu) VALUES ($idNhanVien, '$ngayUngTien', $soTien, '$liDo','$ghiChu')");
    if($sql){
        echo json_encode(["status" => "success", "message" => "Xác nhận thành công"]);
    }else{
        echo json_encode(["status" => "error", "message" => "Đã có lỗi xảy ra. Liên hệ người phát triển để xử lí lỗi."]);
    }
}


?>