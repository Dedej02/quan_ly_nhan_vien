<?php
if($_COOKIE['loggin'] != true){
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
        .old {
            color: red;
        }

        .middleaged {
            color: blue;
        }

        .young {
            color: green;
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
        <div id="layoutSidenav_content">
            <main style="padding-top: 20px;" class="bg-white">
                <div class="container-fluid px-4">
                    <h3 class="text-center mt-2"><b>QUẢN LÝ THÀNH VIÊN</b></h3>
                    <a class="btn btn-success mb-3" href="themthanhvien.php">Thêm Thành Viên</a>
                    
                    <table id="thanhVienTable" class="display nowrap mt-4" style="width:100%">
                        <thead style="background-color : #d3f1d3">
                            <tr>
                                <th class="text-center">STT</th>
                                <th class="text-center">Họ và tên</th>
                                <th class="text-center">MSV</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Lớp</th>
                                <th class="text-center">Số điện thoại</th>
                                <th class="text-center">Số lần đi sinh hoạt</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="table-body" style="background-color:white;">
                            
                        </tbody>
                    </table>
                </div>
            </main>

        </div>
    </div>
    <script>
        let dataTable;

async function fetchData() {
    try {
        const response = await fetch(`<?php echo $urlApi ?>/members`); // Replace with your API endpoint
        
        // Check if response is OK
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }

        const members = await response.json();
        console.log(members);

        // Clear existing rows in the DataTable
        dataTable.clear();

        // Populate the DataTable with new data
        members.memberList.forEach((member, index) => {
            // Create a row with the member data
            dataTable.row.add([
                index + 1,
                member.hoten,
                member.msv.toUpperCase(),
                member.email,
                member.lop.toUpperCase(),
                member.sodienthoai,
                `<p class="text-left">- Đã đi sinh hoạt: ${member.daSinhHoat} / ${members.total}</p>
                 <p class="text-left">- Đã xin phép vắng: ${member.coPhep} / ${members.total}</p>`,
                `<button class="btn btn-danger" onclick="deleteMember(${member.id})">Xóa</button>
                 <a class="btn btn-primary" href="chinhsuathongtin.php?id=${member.id}">Chỉnh Sửa</a>`
            ]);
        });

        // Draw the DataTable with new data
        dataTable.draw();
        
    } catch (error) {
        console.error('Error fetching data:', error);
    }
}

$(document).ready(function() {
    // Initialize the DataTable only once
    dataTable = $('#thanhVienTable').DataTable({
        "scrollX": true,
        "language": {
            "search": "Tìm kiếm:",
            "lengthMenu": "Hiển thị _MENU_ mục",
            "info": "Hiển thị _START_ đến _END_ trong tổng số _TOTAL_ mục",
            "paginate": {
                "first": "Trang đầu",
                "last": "Trang cuối",
                "next": "Tiếp",
                "previous": "Trước"
            }
        }
    });

    fetchData(); // Fetch data when the document is ready
});

        // Function to delete a member
        async function deleteMember(memberId) {
            const confirmDelete = confirm('Bạn có chắc chắn muốn xóa?');
            if (confirmDelete) {
                // Call the API to delete the member
                const response = await fetch(`<?php echo $urlApi ?>/members/${memberId}`, {
                    method: 'DELETE'
                });
                if (response.ok) {
                    alert('Xóa thành công!');
                    fetchData(); 
                } else {
                    alert('Error deleting member.');
                }
            }
        }
        document.addEventListener('DOMContentLoaded', fetchData);
    </script>
    <!-- Initialize DataTable -->
   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>


</body>

</html>