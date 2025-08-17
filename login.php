<?php 
session_start();
$cookieExpiration = time() + (7 * 24 * 60 * 60);
if(isset($_COOKIE['loggin']) == 1){
    echo "<script>window.location.href='index.php'</script>";
}else{
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta property="og:url"                content="https://spacecoffee.io.vn/" />
    <meta property="og:title"              content="Space Coffee & Tea" />
    <meta property="og:image"              content="components/images/logo.jpg" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập | Space Coffee & Tea</title>
    <link rel="icon" href="img/favicon-32x32.png" type="image/x-icon">
    <link href="css/login.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
</head>
<body>
<div class="container-fluid px-1 px-md-5 px-lg-1 px-xl-5 py-5 mx-auto" >
    <div class="card card0 border-0">
        <div class="row d-flex">
            <div class="col-lg-6">
                <div class="card1 pb-5">
                    
                    <div class="px-3 border-line">
                        <img src="components/images/space_bg.jpeg" style="max-width : 100%" class="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <form action="" method="post">
                <div class="card2 card border-0 px-4 py-5">
                    <div class="row px-3">
                        <label class="mb-1"><h6 class="mb-0 text-sm">Tài khoản</h6></label>
                        <input class="mb-4" type="text" name="username" placeholder="Tài khoản">
                    </div>
                    <div class="row px-3">
                        <label class="mb-1"><h6 class="mb-0 text-sm">Mật khẩu</h6></label>
                        <input type="password" name="password" placeholder="Mật khẩu">
                    </div> 
                   
                    
                    <div class="row mb-3 px-3" style="margin-top:20px">
                        <button type="submit" class="btn btn-success text-center" name="submit">Đăng Nhập</button>
                    </div>
                    <!-- <div class="row mb-4 px-3">
                        <small class="font-weight-bold">Don't have an account? <a class="text-danger ">Register</a></small>
                    </div> -->
                </div>
                </form>
            </div>
        </div>
        <div class="bg-blue py-4">
            <div class="row px-3">
                <small class="ml-4 ml-sm-5 mb-2">Copyright &copy; 2024. All rights reserved.</small>
                <div class="social-contact ml-4 ml-sm-auto">
                    <span class="fa fa-facebook mr-4 text-sm"></span>
                    <span class="fa fa-google-plus mr-4 text-sm"></span>
                    <span class="fa fa-linkedin mr-4 text-sm"></span>
                    <span class="fa fa-twitter mr-4 mr-sm-5 text-sm"></span>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include 'connect.php';
    if (isset($_POST['submit'])) {

        // Sanitize user inputs
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
    
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, hoten, vaitro, chinhsua FROM nguoidung WHERE taikhoan = ? AND matkhau = ?");
        $stmt->bind_param("ss", $username, $password); // "ss" indicates both parameters are strings
        $stmt->execute();
    
        // Bind result variables
        $stmt->bind_result($id, $hoten, $vaitro, $chinhsua);
    
        // Fetch the result
        if ($stmt->fetch()) {
            // Start the session and store user details securely
            setcookie('loggin', true, $cookieExpiration, '/', '', false, true);
            setcookie('hoTen', htmlspecialchars($hoten, ENT_QUOTES, 'UTF-8'), $cookieExpiration, '/', '', false, true);
            setcookie('idNguoiDung', $id, $cookieExpiration, '/', '', false, true);
            setcookie('vaiTro', htmlspecialchars($vaitro, ENT_QUOTES, 'UTF-8'), $cookieExpiration, '/', '', false, true);
            setcookie('chinhSua', htmlspecialchars($chinhsua, ENT_QUOTES, 'UTF-8'), $cookieExpiration, '/', '', false, true);
            // Redirect to the index page
            echo "<script>window.location.href='index'</script>";
        } else {
            echo "<script>alert('Tài khoản hoặc mật khẩu không đúng!')</script>";
        }
    
        // Close the statement
        $stmt->close();
    }
    

?>
</html>