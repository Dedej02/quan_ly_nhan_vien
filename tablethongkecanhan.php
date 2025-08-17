<?php session_start();
if(isset($_COOKIE['loggin']) == 1){

}else{
    echo "<script>alert('Vui lòng đăng nhập trước');</script>";
    echo "<script>window.location.href='login.php'</script>";
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
<!DOCTYPE html>
<html lang="vn">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <meta property="og:url"                content="https://spacecoffee.io.vn/" />
    <meta property="og:title"              content="Space Coffee & Tea" />
    <meta property="og:image"              content="components/images/logo.jpg" />

    <title>Space Coffee And Tea</title>
    <link rel="icon" href="img/favicon-32x32.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


</head>


<body id="page-top" style='color:black !important' onload="window.print()">
    <?php
    include 'connect.php';

    // Retrieve user information from cookies
    $idNguoiDung = isset($_COOKIE['idNguoiDung']) ? $_COOKIE['idNguoiDung'] : null;
    $hoTen = isset($_COOKIE['hoTen']) ? $_COOKIE['hoTen'] : null;

    $dateNow = new DateTime();
    $currentDate = $dateNow->format('Y-m-d');

    // Define the current year and month
    $year = 2024;
    if(isset($_GET['month'])){
        $month = $_GET['month'];
    }else{
        $month = date('m');
    }

    // Initialize DateTime objects for the first and last dates of the month
    $firstDate = new DateTime("$year-$month-01");
    $first = $firstDate->format('Y-m-d');

    $lastDate = clone $firstDate; // Clone the firstDate to avoid modifying it
    $lastDate->modify('last day of this month');
    $last = $lastDate->format('Y-m-d');
    
    ?>
                        <table class="table text-center text-black" id="dataTable" width="100%" cellspacing="0">
                            <thead class='bg-white table-bordered' >
                                <tr>
                                    <th scope="col">STT</th>  
                                    <th scope="col">Ca</th>  
                                    <th scope="col"><?php echo htmlspecialchars("Vị trí", ENT_QUOTES, 'UTF-8'); ?></th>
                                    <th scope="col">Mức lương</th>
                                    <th scope="col">Số giờ làm</th>
                                    <th scope="col">Ngày</th>
                                    <th scope="col">Tiền tạm tính</th>
                                    <th scope="col">Tiền phạt</th>
                                    <th scope="col">Ghi chú</th>
                                    <th scope="col">Tổng thực nhận</th>
                                    <th scope="col">Ứng lương</th>
                                </tr>
                            </thead>
                            
                            <tbody class='table-bordered'>
                                <?php
                                    $tongtien = 0;
                                    $tamtinh = 0;
                                    $tongphat = 0;
                                    $ungluong = 0;
                                    $sql = mysqli_query($conn, "SELECT
    calam.tencalam,
    vitri.id,
    vitri.tenvitri,
    dangkycalam.idcalam,
    dangkycalam.ngaydangky,
    luong.tien,
    luong.phat,
    luong.ghichu,
    luong.dahoanthanh,
    luong.checkin,
    luong.checkout,
    dangkycalam.ID
FROM 
    dangkycalam
JOIN 
    luong ON dangkycalam.ID = luong.iddangkycalam
JOIN 
    calam ON calam.maca = dangkycalam.idcalam
JOIN 
    vitri ON dangkycalam.idvitri = vitri.id
WHERE 
    dangkycalam.idnguoidung = $idNguoiDung
    AND dangkycalam.ngaydangky BETWEEN '$first' AND '$last'
    AND calam.idvitri = dangkycalam.idvitri
ORDER BY 
    dangkycalam.ngaydangky ASC;
                                    ");
                                    $i = 0;
                                    $rows = [];
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $rows[$row['ngaydangky']][] = $row;
                                    }

                                    foreach ($rows as $ngaydangky => $dayRows) {
                                        $rowspan = count($dayRows);
                                        foreach ($dayRows as $index => $row) {
                                            $i++;
                                    ?>
                                    <?php echo $row['ngaydangky'] == $currentDate ? "<tr class='bg-white'>" : "<tr>"; ?>

                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['tencalam']; ?></td>
                                        <td><?php echo $row['tenvitri']; ?></td>
                                        <td>
                                            <?php 
                                            if($row['id'] == 1){
                                                $mucluong = mysqli_query($conn, "SELECT luongphache FROM nguoidung WHERE id = $idNguoiDung");
                                            } elseif($row['id'] == 2){
                                                $mucluong = mysqli_query($conn, "SELECT luongphucvu FROM nguoidung WHERE id = $idNguoiDung");
                                            }
                                            $r = mysqli_fetch_array($mucluong);
                                            echo $r[0];
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if($row['idcalam'] == 1 || $row['idcalam'] == 2){
                                                echo "6";
                                            } elseif($row['idcalam'] == 3){
                                                echo "5";
                                            } elseif($row['idcalam'] == 4){
                                                echo "4";
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo date('d-m-Y', strtotime($row['ngaydangky'])); ?></td>
                                        <td><?php echo number_format($row['tien'], 0, ',', '.') . ' đ';
                                        $tamtinh = $tamtinh + $row['tien'];                                    
                                        ?></td>
                                        <td><?php echo number_format($row['phat'], 0, ',', '.') . ' đ';
                                        $tongphat = $tongphat + $row['phat'];
                                        ?></td>
                                        <td style='max-width: 200px;'><?php echo $row['ghichu']; ?></td>
                                        
                                        <td>
                                            <?php
                                            if($row['dahoanthanh'] == 1){
                                                $total = $row['tien'] - $row['phat'];
                                                $tongtien = $tongtien + $total;
                                                echo number_format($total, 0, ',', '.') . ' đ';
                                            } else {
                                                if($row['checkin'] == '00:00:00'){
                                                    echo "<p style='color:red'>Nhân viên chưa check-in</p>";
                                                    echo "<br/>";
                                                    echo "<b>0 đ</b>";
                                                } elseif($row['checkout'] == '00:00:00'){
                                                    echo "<p style='color:red'>Nhân viên chưa check-out</p>";
                                                    echo "<br/>";
                                                    echo "<b>0 đ</b>";
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <?php 
                                        }
                                    } 
                                    ?>
                                <?php
                                    $ungLuong = mysqli_query($conn, "SELECT * FROM ungluong WHERE idnguoidung = $idNguoiDung AND ngay BETWEEN '$first' AND '$last'");
                                    while($row = mysqli_fetch_array($ungLuong)){?>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td><?php echo $row['ngay'] ?></td>
                                            <td colspan="2"></td>
                                            <td><?php echo $row['lido'] ?></td>
                                            <td></td>
                                            <td><?php $ungluong = $ungluong + $row['sotien']; echo number_format( $row['sotien'], 0, ',', '.') . ' đ'; ?></td>
                                        </tr>
                                    <?php    
                                    }
                                    ?>
                                <tr>
                                    <td class='text-left' colspan='6'><b>Tổng</b></td>
                                    <td><b><?php echo number_format( $tamtinh, 0, ',', '.') . ' đ' ?></b></td>
                                    <td><b><?php echo number_format( $tongphat, 0, ',', '.') . ' đ' ?></b></td>
                                    <td></td>
                                    <td><b><?php echo number_format($tongtien, 0, ',', '.') . ' đ' ?></b></td>
                                    <td><b><?php echo number_format( $ungluong, 0, ',', '.') . ' đ' ?></b></td>
                                   
                                </tr>
                                <tr style='color: red'>
                                    <td colspan='1'><b>Thanh toán</b></td>
                                    <td colspan='10'><p>Công thức tính : (Tổng thực nhận) - (Ứng lương)</p>
                                                    <p><b><?php echo number_format($tongtien - $ungluong, 0, ',', '.') . ' đ'; ?></b> </p>
                                </td>
                                </tr>
                            </tbody>
                        </table>


</body>

</html>