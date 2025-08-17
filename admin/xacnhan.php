<?php

include '../connect.php';

if (isset($_POST['id'])) {
    $idXacNhan = $_POST['id'];

    $XacNhanDon = mysqli_query($conn, "UPDATE vesom SET dongy = 1 WHERE id = $idXacNhan");

    if ($XacNhanDon) {
        $ChiTietDon = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM vesom WHERE id = $idXacNhan"));
        $time = $ChiTietDon['thoigian'];
        $idNguoiDungTruoc = $ChiTietDon['idnguoidungtruoc'];
        $idNguoiDungSau = $ChiTietDon['idnguoidungsau'];
        $idDangKyCaLamTruoc = $ChiTietDon['iddangkycalamhientai'];
        $idDangKyCaLamSau = $ChiTietDon['iddangkycalamtieptheo'];

        // Fetch position ID and shift times
        $result = mysqli_query($conn, "
            SELECT dangkycalam.idvitri, 
                   (SELECT calam.thoigianketthuc FROM calam WHERE calam.maca = dangkycalam.idcalam AND calam.idvitri = dangkycalam.idvitri AND dangkycalam.ID = $idDangKyCaLamTruoc) AS gioKetthuc,
                   (SELECT calam.thoigianbatdau FROM calam WHERE calam.maca = dangkycalam.idcalam AND calam.idvitri = dangkycalam.idvitri AND dangkycalam.ID = $idDangKyCaLamSau) AS gioBatdau
            FROM dangkycalam
            WHERE dangkycalam.ID = $idDangKyCaLamTruoc OR dangkycalam.ID = $idDangKyCaLamSau
        ");
        
        $data = mysqli_fetch_assoc($result);
        $idvitri = $data['idvitri'];
        $gioKetthuc = $data['gioKetthuc'];
        $gioBatdau = $data['gioBatdau'];

        // Fetch salary rates
        $salaryColumn = ($idvitri == 1) ? 'luongphache' : 'luongphucvu';
        $mucLuongNguoiDungTruoc = mysqli_fetch_array(mysqli_query($conn, "SELECT $salaryColumn FROM nguoidung WHERE id = $idNguoiDungTruoc"))[0];
        $mucLuongNguoiDungSau = mysqli_fetch_array(mysqli_query($conn, "SELECT $salaryColumn FROM nguoidung WHERE id = $idNguoiDungSau"))[0];

        // Calculate salary
        list($hours, $minutes, $seconds) = explode(':', $time);
        $totalHours = $hours + ($minutes / 60) + ($seconds / 3600);

        $luongNguoiTruoc = $totalHours * $mucLuongNguoiDungTruoc;
        $luongNguoiSau = $totalHours * $mucLuongNguoiDungSau;

        // Update salary and shift records
        if ($ChiTietDon['options'] == "vesom") {
            $sql = mysqli_query($conn, "
                UPDATE luong 
                SET tien = tien - $luongNguoiTruoc, 
                    checkout = '$gioKetthuc', 
                    dahoanthanh = 1, 
                    ghichu = CONCAT(IFNULL(ghichu, ''), ' | Xin về sớm ', '$time', ' | ') 
                WHERE iddangkycalam = $idDangKyCaLamTruoc
            ");
            $sql_1 = mysqli_query($conn, "
                UPDATE luong 
                SET tien = tien + $luongNguoiSau, 
                    checkin = '$gioBatdau', 
                    ghichu = CONCAT(IFNULL(ghichu, ''), ' | Đi sớm ', '$time', ' | ') 
                WHERE iddangkycalam = $idDangKyCaLamSau
            ");
        } else {
            $sql = mysqli_query($conn, "
                UPDATE luong 
                SET tien = tien - $luongNguoiTruoc, 
                    checkin = '$gioBatdau', 
                    ghichu = CONCAT(IFNULL(ghichu, ''), ' | Xin về đến muộn ', '$time', ' | ') 
                WHERE iddangkycalam = $idDangKyCaLamTruoc
            ");
            $sql_1 = mysqli_query($conn, "
                UPDATE luong 
                SET tien = tien + $luongNguoiSau, 
                    checkout = '$gioKetthuc', 
                    dahoanthanh = 1, 
                    ghichu = CONCAT(IFNULL(ghichu, ''), ' | Hỗ trợ ca trước đến muộn ', '$time', ' | ') 
                WHERE iddangkycalam = $idDangKyCaLamSau
            ");
        }

        if ($sql && $sql_1) {
            echo json_encode(["status" => "success", "message" => "Xác nhận thành công"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Cập nhật thất bại"]);
        }
    }
}

?>
