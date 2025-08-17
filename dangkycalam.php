<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'connect.php';
require_once './components/tinhLuongTamThoi.php';

$currentDate = date('Y-m-d');
$monday = date('Y-m-d', strtotime('monday next week', strtotime($currentDate)));
$sunday = date('Y-m-d', strtotime('sunday next week', strtotime($currentDate)));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ob_start();

    // Sanitize and validate inputs
    $ngay = $conn->real_escape_string($_POST['ngay'] ?? '');
    $idvitri = intval($_POST['idvitri'] ?? 0);
    $idnguoidung = intval($_POST['idnguoidung'] ?? 0);
    $idcalam = intval($_POST['idcalam'] ?? 0);

    // Determine the alternative position
    $idvitriconlai = $idvitri === 1 ? 2 : 1;

    // Check if the shift is already fully booked
    $kiemtra = $conn->prepare("SELECT * FROM dangkycalam WHERE ngaydangky = ? AND idcalam = ? AND idvitri = ?");
    $kiemtra->bind_param('sii', $ngay, $idcalam, $idvitri);
    $kiemtra->execute();
    $kiemtra_result = $kiemtra->get_result();

    $count_stmt = $conn->prepare("SELECT soluong FROM calam WHERE idvitri = ? AND maca = ?");
    $count_stmt->bind_param('ii', $idvitri, $idcalam);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result()->fetch_assoc();

    if ($kiemtra_result->num_rows >= 150) {
        echo json_encode(["status" => "error", "message" => "Ca làm này đã được người khác đăng ký"]);
    } else {
        // Check if the user has already registered for 8 shifts this week
        $check = $conn->prepare("SELECT * FROM dangkycalam WHERE idnguoidung = ? AND ngaydangky BETWEEN ? AND ?");
        $check->bind_param('iss', $idnguoidung, $monday, $sunday);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows >= 100) {
            echo json_encode(["status" => "error", "message" => "Số ca tối đa là 6 / tuần"]);
        } else {
            // Check if the user has already registered for this shift
            $sql = $conn->prepare("SELECT * FROM dangkycalam WHERE ngaydangky = ? AND idnguoidung = ? AND idcalam = ? AND (idvitri = ? OR idvitri = ?)");
            $sql->bind_param('siiii', $ngay, $idnguoidung, $idcalam, $idvitri, $idvitriconlai);
            $sql->execute();
            $sql_result = $sql->get_result();

            if ($sql_result->num_rows > 0) {
                echo json_encode(["status" => "error", "message" => "Bạn đã đăng ký ở ca này rồi"]);
            } else {
                // Check if the user has already registered for 2 shifts on the same day
                $sql_1 = $conn->prepare("SELECT * FROM dangkycalam WHERE ngaydangky = ? AND idnguoidung = ? AND (idvitri = ? OR idvitri = ?)");
                $sql_1->bind_param('siii', $ngay, $idnguoidung, $idvitri, $idvitriconlai);
                $sql_1->execute();
                $sql_1_result = $sql_1->get_result();

                if ($sql_1_result->num_rows >= 2) {
                    echo json_encode(["status" => "error", "message" => "Bạn chỉ được đăng ký tối đa 2 ca làm / ngày"]);
                } else {
                    // Insert the new shift registration
                    $stmt = $conn->prepare("INSERT INTO dangkycalam (ngaydangky, idvitri, idnguoidung, idcalam) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param('siii', $ngay, $idvitri, $idnguoidung, $idcalam);

                    if ($stmt->execute()) {
                        // Get the ID of the new shift registration
                        $getIdDangKyCaLam = $conn->prepare("SELECT id FROM dangkycalam WHERE idnguoidung = ? AND ngaydangky = ? AND idcalam = ? AND idvitri = ?");
                        $getIdDangKyCaLam->bind_param('isii', $idnguoidung, $ngay, $idcalam, $idvitri);
                        $getIdDangKyCaLam->execute();
                        $resultIdDangKyCaLam = $getIdDangKyCaLam->get_result()->fetch_assoc();
                        $idDangKyCaLam = $resultIdDangKyCaLam['id'];

                        // Calculate temporary salary and insert into the salary table
                        $tien = tinhLuongTamThoi($idnguoidung, $idcalam, $idvitri, $conn);

                        $tamTinhLuong = $conn->prepare("INSERT INTO luong (iddangkycalam, idcalam, idnguoidung, tien) VALUES (?, ?, ?, ?)");
                        $tamTinhLuong->bind_param('iiid', $idDangKyCaLam, $idcalam, $idnguoidung, $tien);
                        ob_clean(); 
                        if ($tamTinhLuong->execute()) {
                            echo json_encode(["status" => "success", "message" => "Đăng ký ca làm thành công"]);
                            $getTen = mysqli_fetch_array(mysqli_query($conn, "SELECT hoten FROM nguoidung WHERE id = $idnguoidung"));
                            $getTenCa = mysqli_fetch_array(mysqli_query($conn, "SELECT tencalam FROM calam WHERE maca = $idcalam LIMIT 1"));
                            $getViTri = mysqli_fetch_array(mysqli_query($conn, "SELECT tenvitri FROM vitri WHERE id = $idvitri"));
                            $history = "<b>{$getTen[0]}</b> đã đăng ký <b>{$getTenCa[0]}</b> ngày {$ngay} vị trí {$getViTri[0]}";
                            $log = mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");
                        } else {
                            echo json_encode(["status" => "error", "message" => "Lỗi khi chèn vào bảng lương: " . $tamTinhLuong->error]);
                        }
                    } else {
                        ob_clean(); 
                        echo json_encode(["status" => "error", "message" => "Lỗi khi chèn vào dangkycalam: " . $stmt->error]);
                    }

                    // Close the statements
                    $stmt->close();
                    $getIdDangKyCaLam->close();
                    $tamTinhLuong->close();
                }
                $sql_1->close();
            }

            // Close the statements
            $sql->close();
            
        }

        // Close the statements
        $check->close();
    }

    // Close the statements
    $kiemtra->close();
    $count_stmt->close();
    $conn->close();
} else {
    echo "No data received";
}
?>
