<?php

include 'connect.php';
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');
$idNguoiDung = $_COOKIE['idNguoiDung'];
$hoTen = $_COOKIE['hoTen'];
$userDetail = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM nguoidung WHERE id = $idNguoiDung"));
$idDangKyCaLam = $_POST['idDangKyCaLam'];
$lichLam = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM dangkycalam WHERE ID = $idDangKyCaLam"));
$idCaLam = $lichLam['idcalam'];
$idViTri = $lichLam['idvitri'];
$timeCheckOut = $_POST['time'];


$luongDetail = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM luong WHERE iddangkycalam = $idDangKyCaLam"));
$caLamDetail = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM calam WHERE maca = $idCaLam AND idvitri = $idViTri"));
$timeCheckIn = $luongDetail['checkin'];

if($idViTri == 1){
    //luong phache
    $mucLuong = $userDetail['luongphache'] / 60;//luong 1 phut
}else{
    $mucLuong = $userDetail['luongphucvu'] / 60; //luong 1 phut
}

$timeCheckInFormat = new DateTime($timeCheckIn);
$timeCheckOutFormat = new DateTime($timeCheckOut);

$interval = $timeCheckInFormat->diff($timeCheckOutFormat);
$minutes = ($interval->h * 60) + $interval->i;
$luong = $mucLuong * $minutes;
$message = " | $hoTen đã Check-Out vào lúc $timeCheckOut | ";
$checkOutAction = mysqli_query($conn, "UPDATE luong SET checkout = '$timeCheckOut', tien = '$luong', dahoanthanh = 1, ghichu = CONCAT(IFNULL(ghichu, ''), '$message') WHERE iddangkycalam = $idDangKyCaLam");
if($checkOutAction){
    logHistory($timeCheckOut, $hoTen, $conn);
    echo "CHECK-OUT THÀNH CÔNG";
}
function logHistory($currentTime, $hoTen, $conn)
{
    $message = "<b>$hoTen</b> đã CHECK-OUT vào lúc <b>$currentTime</b>";
    $resultQuery = mysqli_query($conn, query: "INSERT INTO loghistory (history, time) VALUES ('$message', now())");
}
?>