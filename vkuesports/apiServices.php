<?php

header("Access-Control-Allow-Origin: ");
header("Access-Control-Allow-Methods: GET, POST, DELETE, PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include "connect.php";
$method = $_SERVER['REQUEST_METHOD']; // Get the request method
$request = explode('/', trim($_SERVER['PATH_INFO'], '/')); // Extract the requested path
$resource = $request[0]; // The resource being requested (e.g., 'members')
$id = isset($request[1]) ? intval($request[1]) : null; // Get the member ID if provided
switch ($method) {
    case 'GET':
        if ($resource == 'members') {
            fetchMembers($conn);
        } else if ($resource == 'membersEdit' && $id != null) {
            fetchMembersById($conn, $id);
        } else if ($resource == 'events') {
            fetchEvent($conn);
        } else if ($resource == 'membersCheckIn' && $id != null) {
            fetchMembersCheckIn($conn, $id);
        } else if ($resource == 'loai') {
            fetchLoaiEvent($conn);
        } else if ($resource == 'eventdetail' && $id != null) {
            fetchEventDetail($conn, $id);
        }
        break;

    case 'DELETE':
        if ($resource == 'members' && $id) {
            deleteMember($conn, $id);
        } else if ($resource == 'events' && $id) {
            deleteEvent($conn, $id);
        }
        break;
    case 'PUT':
        if ($resource == 'members') {
            updateMember($conn, $id);
        } else if ($resource == 'events' && $id != null) {
            updateEvent($conn, $id);
        } else if($resource == 'checkin'){
            updateCheckIn($conn);
        }
        break;
    case 'POST':
        if ($resource == 'members') {
            insertMember($conn);
        } else if ($resource == 'checkin') {
            checkIn($conn);
        } else if ($resource == 'events') {
            insertEvent($conn);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
        break;
}


function fetchLoaiEvent($conn)
{
    $sql = "SELECT * FROM loai";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $loais = [];

        while ($row = $result->fetch_assoc()) {
            $loais[] = $row;
        }

        http_response_code(200);
        echo json_encode($loais);
    } else {
        http_response_code(404);
        echo json_encode([
            "message" => "No events found"
        ]);
    }
}
function fetchEventDetail($conn, $id)
{
    $stmt = $conn->prepare("SELECT * FROM event WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        http_response_code(200); // OK
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "No member found with the specified ID."]);
    }
}
function fetchEvent($conn)
{
    $sql = "SELECT event.*, loai.ten
            FROM event 
            JOIN loai ON loai.id = event.loai ORDER BY event.thoigian DESC
        ";
    $sql_2 = "SELECT * FROM thanhvien";
    $totalThanhVien = mysqli_num_rows(mysqli_query($conn, $sql_2));
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $events = [];

        while ($row = $result->fetch_assoc()) {
            $idsukien = $row['id'];
            $diemDanh = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $idsukien AND cophep = 0"));
            $row['checkin'] = $diemDanh;
            $coPhep = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $idsukien AND cophep = 1"));
            $row['phep'] = $coPhep;
            $events[] = $row;
        }

        // Add the total number of members (thanhvien) to the response
        $response = [
            "totalThanhVien" => $totalThanhVien,
            "events" => $events
        ];

        http_response_code(200);
        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode([
            "totalThanhVien" => $totalThanhVien,
            "message" => "No events found"
        ]);
    }
}
function fetchMembersCheckIn($conn, $id)
{
    $sql = "SELECT * FROM thanhvien";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $members = [];

        while ($row = $result->fetch_assoc()) {
            $idThanhVien = $row["id"];
            $checkInCoMat = mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $id AND idthanhvien = $idThanhVien AND cophep = 0");
            $checkInCoPhep = mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $id AND idthanhvien = $idThanhVien AND cophep = 1");

            if(mysqli_num_rows($checkInCoMat)> 0 ){
                $row['diemDanh'] = 1;
            }else if(mysqli_num_rows($checkInCoPhep)> 0){
                $row['diemDanh'] = 2;
                $ghichu = mysqli_fetch_array($checkInCoPhep);
                $row['ghiChu'] = $ghichu['ghichu'];
            }else {
                $row['diemDanh'] = 0;
            }
            $members[] = $row; // Add the modified row to the members array
        }

        http_response_code(200);
        echo json_encode($members);
    } else {
        http_response_code(404);
        echo json_encode([
            "message" => "No members found"
        ]);
    }
}

function fetchMembers($conn)
{
    $sql = "SELECT * FROM thanhvien";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $members = [];

        while ($row = $result->fetch_assoc()) {
            $idThanhVien = $row['id'];
            $row['daSinhHoat'] = 0; // Initialize per member
            $row['coPhep'] = 0; // Initialize per member

            // Re-query eventSinhHoat for each member
            $eventSinhHoat = mysqli_query($conn, "SELECT * FROM event WHERE loai = 1"); // sinh hoat events
            $totalSinhHoat = mysqli_num_rows($eventSinhHoat);
            while ($r = mysqli_fetch_array($eventSinhHoat)) {
                $idSuKien = $r['id'];
                
                // Check attendance without permission
                $check = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $idSuKien AND idthanhvien = $idThanhVien AND cophep = 0"));
                if ($check > 0) {
                    $row['daSinhHoat'] += 1;
                }
                
                // Check attendance with permission
                $checkCoPhep = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $idSuKien AND idthanhvien = $idThanhVien AND cophep = 1"));
                if ($checkCoPhep > 0) {
                    $row['coPhep'] += 1;
                }
            }

            $members[] = $row; // Append the member to the list
        }
        $response = [
            "total" => $totalSinhHoat,
            "memberList" => $members
        ];
        http_response_code(200);
        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "No members found"]);
    }
}

function fetchMembersById($conn, $id)
{
    $stmt = $conn->prepare("SELECT * FROM thanhvien WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        http_response_code(200); // OK
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "No member found with the specified ID."]);
    }
}
function deleteMember($conn, $id)
{
    if (!is_numeric($id) || $id <= 0) {
        http_response_code(400); // Bad Request
        echo json_encode(["message" => "Invalid ID provided."]);
        return;
    }
    $hoTen = isset($_COOKIE['hoTen']) ? $_COOKIE['hoTen'] : 'Unknown User';
    $stmt = $conn->prepare("SELECT hoten FROM thanhvien WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(["message" => "Member not found."]);
        return;
    }
    $thanhVienDetail = $result->fetch_assoc();
    $hoTenThanhVien = $thanhVienDetail["hoten"];
    $deleteStmt = $conn->prepare("DELETE FROM thanhvien WHERE id = ?");
    $deleteStmt->bind_param("i", $id);
    $deleteSuccess = $deleteStmt->execute();
    $noiDungLog = "$hoTen đã xóa $hoTenThanhVien";
    $logStmt = $conn->prepare("INSERT INTO log (noidung, createdate) VALUES (?, now())");
    $logStmt->bind_param("s", $noiDungLog);
    $logSuccess = $logStmt->execute();
    if ($logSuccess && $deleteSuccess) {
        http_response_code(200); // OK
        echo json_encode(["message" => "Xóa thành công"]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["message" => "Có lỗi xảy ra"]);
    }
    $stmt->close();
    $deleteStmt->close();
    $logStmt->close();
}
function deleteEvent($conn, $id)
{
    if (!is_numeric($id) || $id <= 0) {
        http_response_code(400); // Bad Request
        echo json_encode(["message" => "Invalid ID provided."]);
        return;
    }
    $hoTen = isset($_COOKIE['hoTen']) ? $_COOKIE['hoTen'] : 'Unknown User';
    $stmt = $conn->prepare("SELECT tensukien FROM event WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(["message" => "Event not found."]);
        return;
    }
    $suKienDetail = $result->fetch_assoc();
    $tenSuKien = $suKienDetail["tensukien"];
    $deleteStmt = $conn->prepare("DELETE FROM event WHERE id = ?");
    $deleteStmt->bind_param("i", $id);
    $deleteSuccess = $deleteStmt->execute();
    $noiDungLog = "$hoTen đã xóa sự kiện <b>$tenSuKien</b>";
    $logStmt = $conn->prepare("INSERT INTO log (noidung, createdate) VALUES (?, now())");
    $logStmt->bind_param("s", $noiDungLog);
    $logSuccess = $logStmt->execute();
    if ($logSuccess && $deleteSuccess) {
        http_response_code(200); // OK
        echo json_encode(["message" => "Xóa thành công"]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["message" => "Có lỗi xảy ra"]);
    }
    $stmt->close();
    $deleteStmt->close();
    $logStmt->close();
}
function updateMember($conn, $id)
{
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['hoten'], $data['msv'], $data['email'], $data['sodienthoai'], $data['lop'])) {
        $stmt = $conn->prepare("UPDATE thanhvien SET hoten=?, msv=?, email=?, sodienthoai=?, lop=? , facebook=? WHERE id=?");
        $stmt->bind_param("ssssssi", $data['hoten'], $data['msv'], $data['email'], $data['sodienthoai'], $data['lop'], $data['facebook'], $id);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Member updated successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Failed to update member."]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Invalid input. All fields are required."]);
    }
}
function updateEvent($conn, $id)
{
    $data = json_decode(file_get_contents("php://input"), true);
    $thoigian = date('Y-m-d H:i:s', strtotime($data['thoigian']));
    $stmt = $conn->prepare("UPDATE event SET tensukien=?, thoigian=?, loai=?, ghichu=? WHERE id=?");
    $stmt->bind_param("ssssi", $data['tensukien'], $thoigian, $data['loai'], $data['ghichu'], $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["message" => "Member updated successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to update member."]);
    }
    $stmt->close();
}
function updateCheckIn($conn)
{
    $data = json_decode(file_get_contents("php://input"), true);
    $ghichu = $data['ghichu'];
    $idsukien = $data['idsukien'];
    $idthanhvien  = $data['idthanhvien'];
    $stmt = $conn->prepare("UPDATE diemdanh SET ghichu=? WHERE idsukien=? AND idthanhvien = ?");
    $stmt->bind_param("sii", $ghichu, $idsukien, $idthanhvien);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["message" => "Member updated successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to update member."]);
    }
    $stmt->close();
}

function insertEvent($conn)
{
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['tensukien'], $data['loai'], $data['thoigian'])) {
        $thoigian = date('Y-m-d H:i:s', strtotime($data['thoigian']));
        $stmt = $conn->prepare("INSERT INTO event (tensukien, loai, thoigian, ghichu) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $data['tensukien'], $data['loai'], $thoigian, $data['ghichu']);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Insert successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Failed to insert."]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Vui lòng điền đầy đủ thông tin"]);
    }
}
function insertMember($conn)
{
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['hoten'], $data['msv'], $data['email'], $data['sodienthoai'], $data['lop'])) {
        $stmt = $conn->prepare("INSERT INTO thanhvien (hoten, msv, email, sodienthoai, lop, facebook) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $data['hoten'], $data['msv'], $data['email'], $data['sodienthoai'], $data['lop'], $data['facebook']);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Member insert successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Failed to insert member."]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Vui lòng điền đầy đủ thông tin"]);
    }
}
function checkIn($conn)
{
    $data = json_decode(file_get_contents("php://input"), true);
    $idsukien = $data["idsukien"];
    $idthanhvien = $data["idthanhvien"];
    $ghichu = $data["ghichu"];

    $checkBeforeCheckInCoMat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $idsukien AND idthanhvien = $idthanhvien AND cophep = 0"));
    if ($checkBeforeCheckInCoMat > 0) {
        $update = $conn->prepare("UPDATE diemdanh SET cophep = 1 WHERE idsukien = ? AND idthanhvien = ?");
        $update->bind_param("ii", $idsukien, $idthanhvien);
        $updateSuccess = $update->execute();
        if ($updateSuccess) {
            http_response_code(200);
            echo json_encode(["message" => "Điểm danh thành công."]);
        }
    } else {
        $checkCoPhep = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM diemdanh WHERE idsukien = $idsukien AND idthanhvien = $idthanhvien AND cophep = 1"));
        if ($checkCoPhep > 0) {
            $update = $conn->prepare("DELETE FROM diemdanh WHERE idsukien = ? AND idthanhvien = ?");
            $update->bind_param("ii", $idsukien, $idthanhvien);
            $updateSuccess = $update->execute();
            if ($updateSuccess) {
                http_response_code(200);
                echo json_encode(["message" => "Điểm danh thành công."]);
            }
        } else {
            $stmt = $conn->prepare("INSERT INTO diemdanh (idsukien, idthanhvien, ghichu) VALUES (?,?,?)");
            $stmt->bind_param("iis", $data['idsukien'], $data['idthanhvien'], $data['ghichu']);
            if ($stmt->execute()) {
                http_response_code(200);
                echo json_encode(["message" => "Điểm danh thành công."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Failed to insert member."]);
            }
            $stmt->close();
        }
    }
}
