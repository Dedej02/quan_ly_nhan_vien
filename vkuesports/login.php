<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VKU ESPORTS | Đăng Nhập</title>
    <link rel="icon" type="image/x-icon" href="./assets/favicon.ico">
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        body{
            background :#d3f1d3;
        }
        .container {
            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            height: 100vh; /* Make the container full height */
        }
    </style>
</head>
<body>
    <div class="container">
    <form class="bg-white form-group col-md-3 col-12 p-5 rounded" action="" method="post">
        <label>Tài khoản</label>
        <input class="form-control" name="username" id="username" type="text"/>
        <label class="mt-3">Mật khẩu</label>
        <input class="form-control" name="password" id="password" type="password"/>
        <button class="btn btn-success mt-3" type="submit" name="submit">Đăng Nhập</button>
    </form>
    </div>
    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    $cookieExpiration = time() + (7 * 24 * 60 * 60); // 7 ngày sau

    include 'connect.php';
    if (isset($_POST['submit'])) {

        // Sanitize user inputs
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
    
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, fullname FROM account WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password); // "ss" indicates both parameters are strings
        $stmt->execute();
    
        // Bind result variables
        $stmt->bind_result($id, $hoten);
    
        // Fetch the result
        if ($stmt->fetch()) {
            // Start the session and store user details securely
            setcookie('loggin', true, $cookieExpiration, '/', '', false, true);
            setcookie('hoTen', htmlspecialchars($hoten, ENT_QUOTES, 'UTF-8'), $cookieExpiration, '/', '', false, true);
            setcookie('idNguoiDung', $id, $cookieExpiration, '/', '', false, true);
            echo "<script>window.location.href='index.php'</script>";
        } else {
            echo "<script>alert('Tài khoản hoặc mật khẩu không đúng!')</script>";
        }
    
        // Close the statement
        $stmt->close();
    }
    

?>
</body>
</html>