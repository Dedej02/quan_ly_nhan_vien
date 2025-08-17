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
                        <h1 class="h3 mb-0 text-gray-800">Đổi mật khẩu</h1>
                       
                    </div>
                    
                    <br><br>
                    <div class="col-lg-12">
                    <div class="">
                    <form action="" method=post>
                        <label for="matkhaucu">Mật khẩu cũ</label>
                        <input class='form-control' type="password" name="matkhaucu" id="matkhaucu" value="" required><br/>
                        <label for="matkhaumoi">Mật khẩu mới</label>
                        <input class='form-control' type="password" name="matkhaumoi" id="matkhaumoi" value="" required><br/>
                        <label for="nhaplaimatkhau">Mật khẩu mới</label>
                        <input class='form-control' type="password" name="nhaplaimatkhau" id="nhaplaimatkhau" value="" required><br/>
                        <span id="message" style="color: red;"></span><br><br>
                        <button class='btn btn-success' disabled type="submit" name="doimatkhau" id="doimatkhau">Đổi mật khẩu</button>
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
    <?php
// Assuming $conn is your mysqli connection and $idNguoiDung is sanitized

if (isset($_POST['doimatkhau'])) {
    $matkhaucu = $_POST['matkhaucu'];
    $matkhaumoi = $_POST['matkhaumoi'];
    
    // Prepare statements to avoid SQL injection
    $stmt = $conn->prepare("SELECT matkhau FROM nguoidung WHERE id = ?");
    $stmt->bind_param("i", $idNguoiDung);
    $stmt->execute();
    $result = $stmt->get_result();
    $getMatKhauCu = $result->fetch_assoc();
    
    if ($getMatKhauCu['matkhau'] === $matkhaucu) {
        // Update password
        $stmt = $conn->prepare("UPDATE nguoidung SET matkhau = ? WHERE id = ?");
        $stmt->bind_param("si", $matkhaumoi, $idNguoiDung);
        if ($stmt->execute()) {
            echo "<script>alert('Đổi mật khẩu thành công');</script>";
            echo "<script>window.location.href='quanlythongtin'</script>";
        } else {
            echo "<script>alert('Đã xảy ra lỗi khi đổi mật khẩu');</script>";
        }
    } else {
        echo "<script>alert('Sai mật khẩu cũ');</script>";
    }

    $stmt->close();
}
?>

    <script>
        const password = document.getElementById('matkhaumoi');
        const rePassword = document.getElementById('nhaplaimatkhau');
        const message = document.getElementById('message');
        const submitBtn = document.getElementById('doimatkhau');

        function checkPasswordMatch() {
            if (password.value !== rePassword.value) {
                message.textContent = 'Passwords do not match!';
                message.style.color = 'red';
                submitBtn.disabled = true;
            } else {
                message.textContent = 'Passwords match!';
                message.style.color = 'green';
                submitBtn.disabled = false;
            }
        }

        password.onchange = checkPasswordMatch;
        rePassword.onchange = checkPasswordMatch;
    </script>
    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>
    
    

</body>

</html>