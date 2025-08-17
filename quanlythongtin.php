<?php session_start();
if(isset($_COOKIE['loggin']) == 1){

}else{
    echo "<script>alert('Vui lòng đăng nhập trước');</script>";
    echo "<script>window.location.href='login.php'</script>";
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta property="og:url"                content="https://spacecoffee.io.vn/" />
    <meta property="og:title"              content="Space Coffee & Tea" />
    <meta property="og:image"              content="components/images/logo.jpg" />
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    

    <title>Space Coffee And Tea</title>
    <link rel="icon" href="../img/favicon-32x32.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../css/phache.css" rel="stylesheet">
</head>


<body id="page-top">
    
<?php
    include  'connect.php';
    
    $idNguoiDung = $_COOKIE['idNguoiDung'];
    $sql = "SELECT * FROM nguoidung WHERE id = $idNguoiDung";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($query);
    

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
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Thông tin cá nhân</h1>
                       
                    </div>
                    
                    <br><br>
                    <div class="col-lg-12">
                    <div class="">
                    <form action="" method=post>
                        <label for="hoten">Họ và tên</label>
                        <input class='form-control' type="text" name="hoten" id="hoten" value="<?php echo $data['hoten'] ?>"><br/>
                        <label for="sdt">Số điện thoại</label>
                        <input class='form-control' type="number" name="sdt" id="sdt" value="<?php echo $data['sodienthoai'] ?>"><br/>
                        <label for="luongphache">Lương pha chế</label>
                        <input class='form-control' type="number" name="luongphache" id="luongphache" value="<?php echo $data['luongphache'] ?>" disabled><br/>
                        <label for="luongphucvu">Lương phục vụ</label>
                        <input class='form-control' type="number" name="luongphucvu" id="luongphucvu" value="<?php echo $data['luongphucvu'] ?>" disabled><br/>
                        <button class='btn btn-success' type='submit' name='doithongtin'>Đổi thông tin</button>
                        <a class='btn btn-primary' href='doimatkhau.php'>Đổi mật khẩu</a>
                    </form>
                    </div>
                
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

    <!-- Page level plugins -->
    <script src="../vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../js/demo/chart-area-demo.js"></script>
    <script src="../js/demo/chart-pie-demo.js"></script>

    <?php
if (isset($_POST['doithongtin'])) {
    $hoten = trim($_POST['hoten']);
    $sdt = trim($_POST['sdt']);

    if ($hoten == "" || $sdt == "") {
        echo "<script>alert('Vui lòng điền đầy đủ thông tin');</script>";
        exit();
    } elseif (!is_numeric($sdt)) {
        echo "<script>alert('Số điện thoại phải là số');</script>";
        exit();
    } else {
        // Sử dụng prepare statement để tránh SQL Injection
        $stmt = $conn->prepare("UPDATE nguoidung SET hoten = ?, sodienthoai = ? WHERE id = ?");
        $stmt->bind_param("ssi", $hoten, $sdt, $idNguoiDung);

        if ($stmt->execute()) {
            echo "<script>alert('Cập nhật thành công');</script>";
            echo "<script>window.location.href='quanlythongtin.php';</script>";
        } else {
            echo "<script>alert('Cập nhật thất bại');</script>";
        }

        $stmt->close();
    }
}
?>

</body>

</html>