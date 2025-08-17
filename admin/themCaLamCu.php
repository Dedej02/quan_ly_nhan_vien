<?php

include '../connect.php';

$idNguoiDung = $_POST['idNguoiDung'];
$thoiGianBatDau = $_POST['thoigianbatdau'];
$thoiGianKetThuc = $_POST['thoigianketthuc'];
$idCaLam = $_POST['idCaLam'];
$idViTri = $_POST['idViTri'];
$ngayDangKy = $_POST['ngayDangKy'];

$batDauTimestamp = strtotime($thoiGianBatDau);
$ketThucTimestamp = strtotime($thoiGianKetThuc);

$diffInSeconds = $ketThucTimestamp - $batDauTimestamp;

$sophutdalam = $diffInSeconds / 60;
$hours = floor($sophutdalam / 60);
$minutes = $sophutdalam % 60;

// Format the output string
$formattedTime = "";
if ($hours > 0) {
    $formattedTime .= $hours . " giờ ";
}
if ($minutes > 0) {
    $formattedTime .= $minutes . " phút";
}

$dataNguoiDung = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM nguoidung WHERE id = '$idNguoiDung'"));

if($idViTri == 1){
    $luong = ($dataNguoiDung['luongphache'] / 60) * $sophutdalam;
}else{
    $luong = ($dataNguoiDung['luongphucvu'] / 60) * $sophutdalam;
}

$dataCaLam = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM calam WHERE maca = $idCaLam"));
$dataViTri = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM vitri WHERE id = $idViTri"));

$ghichu = "Duy Hùng đã tính ca cho {$dataNguoiDung['hoten']} làm được $formattedTime";
$sql = mysqli_query($conn, "INSERT INTO dangkycalam (ngaydangky, idvitri, idnguoidung, idcalam) VALUES ('$ngayDangKy', '$idViTri', '$idNguoiDung', '$idCaLam') ");
$iddangycalam = mysqli_fetch_array(mysqli_query($conn,"SELECT ID FROM dangkycalam WHERE idnguoidung = $idNguoiDung AND ngaydangky = '$ngayDangKy' AND idcalam = $idCaLam AND idvitri = $idViTri"));
$sql_1 = mysqli_query($conn, "INSERT INTO luong (iddangkycalam, idcalam, idnguoidung, tien, dahoanthanh, checkin, checkout, ghichu) VALUES ('$iddangycalam[0]', $idCaLam, $idNguoiDung, $luong, 1, '$thoiGianBatDau', '$thoiGianKetThuc', '$ghichu')");


$history = "Duy Hùng đã tính ca cho {$dataNguoiDung['hoten']} làm được $formattedTime | {$dataCaLam['tencalam']} | Vị trí : {$dataViTri['tenvitri']} | Ngày : {$ngayDangKy}";
$log = mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");


if($sql && $sql_1 && $log){
    echo json_encode(["status" => "success", "message" => "Thêm thành công"]);
}else{
    echo json_encode(["status" => "error", "message" => "Đã có lỗi xảy ra. Liên hệ người phát triển để xử lí lỗi."]);
}
?>