<?php
if ($_COOKIE['loggin'] != true) {
    echo "<script>alert('Vui lòng đăng nhập trước khi sử dụng hệ thống')</script>";
    echo "<script>window.location.href='login.php'</script>";
}
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>VKU ESPORTS | Thành Viên</title>
    <link rel="icon" type="image/x-icon" href="./assets/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <style>
        body {
            background: #d3f1d3;
        }

        #layoutSidenav_content {
            display: flex;
            justify-content: center;
            /* Center horizontally */
            align-items: center;
            /* Center vertically */
            height: 100vh;
            /* Make the container full height */
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">VKU ESPORTS</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Navbar Search-->

        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <!-- <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li> -->
                    <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <?php include 'header.php'; ?>
        </div>
        <div id="layoutSidenav_content" class="pt-5">
            <main style="padding-top: 20px;" class="bg-white col-md-6 rounded shadow-sm">
                <div class="container-fluid px-4">
                    <div class="form-group bg-white pb-2">
                        <h3 class="text-center">Thêm Thành Viên</h3>
                        <div class="row">
                            <div class="col-12 col-md-6 mt-5">
                                <label for="">Họ và tên</label>
                                <input type="text" name="hoten" id="hoten" value="" class="form-control mt-1" required>
                                <label for="" class="mt-2">Mã sinh viên</label>
                                <input type="text" name="msv" id="msv" value="" class="form-control mt-1" required>
                                <label for="" class="mt-2">Email</label>
                                <input type="text" name="email" id="email" value="" class="form-control mt-1" required>
                                <label for="" class="mt-2">Số điện thoại</label>
                                <input type="text" name="sodienthoai" id="sodienthoai" value="" class="form-control mt-1" required>
                                <label for="" class="mt-2">Lớp</label>
                                <input type="text" name="lop" id="lop" value="" class="form-control mt-1" required>
                                <label for="" class="mt-2">Facebook</label>
                                <input type="text" name="facebook" id="facebook" value="" class="form-control mt-1">
                            </div>
                            <div class="col-md-6 col-12 mt-5">
                                <img style="width: 100%;" src="https://i.ibb.co/zhBFKHr/Anh-avatar-hoat-hinh-de-thuong-xinh-xan-removebg-preview.png" alt="Anh-avatar-hoat-hinh-de-thuong-xinh-xan-removebg-preview" alt="">
                            </div>
                        </div>
                        <div class="text-center mt-5"><button class="btn btn-success" onclick="insertNewMember()">Thêm Thành Viên</button></div>
                    </div>
                    <hr/>
                    
                </div>
            </main>

        </div>
    </div>
    <script>
        async function insertNewMember() {
            const hoten = document.getElementById('hoten').value;
            const msv = document.getElementById('msv').value;
            const email = document.getElementById('email').value;
            const sodienthoai = document.getElementById('sodienthoai').value;
            const lop = document.getElementById('lop').value;
            const facebook = document.getElementById('facebook').value;

            // Check if any fields are empty
            if (!hoten || !msv || !email || !sodienthoai || !lop) {
                alert('Vui lòng điền đầy đủ thông tin.');
                return; // Stop execution if validation fails
            }

            const memberData = {
                hoten,
                msv,
                email,
                sodienthoai,
                lop,
                facebook
            };
            const isConfirmed = confirm('Xác nhận thêm thành viên');
            if (!isConfirmed) {
                return;
            }
        
            try {
                const response = await fetch(`<?php echo $urlApi ?>/members`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(memberData)
                });

                const result = await response.json();
                document.getElementById('hoten').value = "";
                document.getElementById('msv').value = "";
                document.getElementById('email').value = "";
                document.getElementById('sodienthoai').value = "";
                document.getElementById('lop').value = "";
                document.getElementById('facebook').value = "";
                alert('Thêm thành công!');
            } catch (error) {
                alert('Thêm không thành công, vui lòng thử lại.');
            }
        }
       

    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>


</body>

</html>