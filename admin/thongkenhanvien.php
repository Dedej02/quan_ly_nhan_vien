<?php session_start();
if(isset($_COOKIE['loggin']) == 1){
    if($_COOKIE['vaiTro'] == 1){
        echo "<script>alert('Vui lòng đăng nhập trước');</script>";
        echo "<script>window.location.href='../logout.php'</script>";
    }
}else{
    echo "<script>alert('Vui lòng đăng nhập trước');</script>";
    echo "<script>window.location.href='../login.php'</script>";
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
$months = [
    1 => 'Tháng 1',
    2 => 'Tháng 2',
    3 => 'Tháng 3',
    4 => 'Tháng 4',
    5 => 'Tháng 5',
    6 => 'Tháng 6',
    7 => 'Tháng 7',
    8 => 'Tháng 8',
    9 => 'Tháng 9',
    10 => 'Tháng 10',
    11 => 'Tháng 11',
    12 => 'Tháng 12'
];
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Space Coffee And Tea</title>
    <link rel="icon" href="../img/favicon-32x32.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../css/phache.css" rel="stylesheet">
    <link href="components/table.css" rel="stylesheet">
</head>


<body id="page-top">
    
<?php
    include  '../connect.php';
    $idNguoiDung = $_COOKIE['idNguoiDung'];
    $hoTen = $_COOKIE['hoTen'];

    $current = date('Y-m-d');
    $year = 2024;
    $month = 0;
    if(isset($_GET['month'])){
        $month = $_GET['month'];
    }else{
        $month = date('m');
    }

    $firstDate = new DateTime("$year-$month-01");
    $first = $firstDate->format('Y-m-d');

    $lastDate = new DateTime($firstDate->format('Y-m-d'));
    
    $lastDate->modify('last day of this month');
    $last = $lastDate->format('Y-m-d');$months = [
        1 => 'Tháng 1',
        2 => 'Tháng 2',
        3 => 'Tháng 3',
        4 => 'Tháng 4',
        5 => 'Tháng 5',
        6 => 'Tháng 6',
        7 => 'Tháng 7',
        8 => 'Tháng 8',
        9 => 'Tháng 9',
        10 => 'Tháng 10',
        11 => 'Tháng 11',
        12 => 'Tháng 12'
    ];
    
?>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include "./components/Sidebar.php"; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include "./components/header.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <!-- <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Thống kê nhân viên</h1>
                    </div> -->
                    <br/>
                    <div class="col-lg-12">
                        <div class="col-lg-3 col-xs-3 col-md-3">
                            <select name="month" id="month-select" class="form-control">
                                <?php foreach ($months as $key => $m): ?>
                                    <option value="<?= sprintf('%02d', $key) ?>" <?= $key == $month ? 'selected' : '' ?>>
                                        <?= $m ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <br>
                        </div>
                        <table class="table text-center table-bordered bg-white" >
                            <thead >
                                <tr class="bg-success text-white">
                                    <th colspan='4'>THỐNG KÊ NHÂN VIÊN THÁNG <?php echo $month ?></th>
                                </tr>
                                <tr>
                                <br/>     <th>STT</th>
                                    <th>Tên nhân viên</th>
                                    <th>Số ca đã làm trong tháng (Tính từ đầu tháng -> hôm nay)</th>
                                    <th>Chi tiết</th>
                                </tr>
                            </thead>
                            <tbody>
                                    <?php 
                                    $nhanvienQuery = mysqli_query($conn, "SELECT * FROM nguoidung
                                    ");
                                    $i = 0;
                                    while ($row = mysqli_fetch_array($nhanvienQuery)){
                                        $i++;
                                        $id = $row['id'];
                                    ?>
                                    <tr>
                                        <td><?php echo $i ?></td>
                                        <td><?php echo $row['hoten'] ?></td>
                                        <td><?php
                                         $count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total 
                                                FROM luong 
                                                JOIN dangkycalam ON luong.iddangkycalam = dangkycalam.ID 
                                                WHERE luong.dahoanthanh = 1 
                                                AND dangkycalam.ngaydangky BETWEEN '$first' AND '$last' 
                                                AND luong.idnguoidung = $id")); echo $count[0]; ?></td>
                                        <td><a class='btn btn-success' href='chitietnhanvien.php?id=<?php echo $row['id']; ?>'><b>CHI TIẾT</b></a></td>
                                    </tr>
                                    <?php $data = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(luong.tien) as tongtien, SUM(luong.phat) as tongphat FROM luong, dangkycalam WHERE luong.iddangkycalam = dangkycalam.ID AND (dangkycalam.ngaydangky BETWEEN '$first' AND '$last') AND luong.idnguoidung = '$row[0]'")) ?>
                                    <tr >
                                        <td colspan="3"><b>Lương dự tính cần trả trong tháng</b></td>
                                        <td><b><?php  $tong = $data['tongtien'] - $data['tongphat'];
                                        echo number_format($tong, 0, ',', '.') . ' đ';
                                        ?></b></td>
                                    </tr>
                                    <?php } ?>
                            </tbody>
                            <tfoot style='background-color: yellow; font-weight:bold'> 
                                <tr>
                                    <td colspan='3'>
                                        Dự tính lương trả cho nhân viên trong tháng (Chưa tính thưởng phạt)
                                    </td>
                                    <td>
                                        <?php $total = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(luong.tien) AS total FROM luong, dangkycalam WHERE (dangkycalam.ngaydangky BETWEEN '$first' AND '$last') AND dangkycalam.ID = luong.iddangkycalam"));
                                          
                                            echo number_format($total[0], 0, ',', '.') . ' đ';
                                        ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Space Coffee & Tea 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Đăng xuất</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Xác nhận đăng xuất.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Huỷ</button>
                    <a class="btn btn-primary" href="../logout.php">Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>

    

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

<script>
    // Hàm chuyển hướng khi chọn tháng
    document.getElementById('month-select').addEventListener('change', function() {
        const month = this.value; // Lấy giá trị tháng đã chọn
        const url = `https://spacecoffee.io.vn/admin/thongkenhanvien?month=${month}`; // Tạo URL mới
        window.location.href = url; // Chuyển hướng đến URL mới
    });
</script>
</body>

</html>