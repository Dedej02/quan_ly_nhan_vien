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
        .old {
            color: red;
        }

        .middleaged {
            color: blue;
        }

        .young {
            color: green;
        }
        tbody {
            text-align: center;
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
                    <h3 class="text-center mt-2"><b>ĐIỂM DANH THÀNH VIÊN</b></h3>
                    <a class="btn btn-success mb-3" href="themthanhvien.php">Thêm Thành Viên</a>

                    <table id="thanhVienTable" class="display nowrap mt-4" style="width:100%">
                        <thead style="background-color : #d3f1d3">
                            <tr>
                                <th class="text-center">STT</th>
                                <th class="text-center">Họ và tên</th>
                                <th class="text-center">MSV</th>
                                <th class="text-center">Lớp</th>
                                <th class="text-center">Số điện thoại</th>
                                <th class="text-center">Điểm danh</th>
                                <th class="text-center">Ghi chú </th>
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
        const response = await fetch(`<?php echo $urlApi ?>/membersCheckIn/${<?php echo $_GET['id']; ?>}`);
        const members = await response.json();
        let tableBody = document.getElementById('table-body');
        tableBody.innerHTML = ''; // Clear existing rows

        // Clear the DataTable before adding new data
        dataTable.clear();

        members.forEach((member, index) => {
            let buttonHtml = '';
            if (member.diemDanh === 0) {
                buttonHtml = `<button class="btn btn-danger" onclick="diemDanh(<?php echo $_GET['id']; ?>, ${member.id}, 1)">Vắng</button>`;
            } else if (member.diemDanh === 1) {
                buttonHtml = `<button class="btn btn-success" onclick="diemDanh(<?php echo $_GET['id']; ?>, ${member.id}, 0)">Có Mặt</button>`;
            } else if (member.diemDanh === 2) {
                buttonHtml = `<button class="btn btn-warning" onclick="diemDanh(<?php echo $_GET['id']; ?>, ${member.id}, 0)">Có Phép</button>`;
            }
            let textareaHtml = '';
            if (member.diemDanh === 2) {
                textareaHtml = `<textarea id="ghichu-${member.id}" name="ghichu" oninput="handleTextareaChange(<?php echo $_GET['id']; ?>, ${member.id}, this.value)">${member.ghiChu}</textarea>`;
            }
            // Add data to DataTable
            dataTable.row.add([
                index + 1,
                member.hoten,
                member.msv.toUpperCase(),
                member.lop.toUpperCase(),
                member.sodienthoai,
                buttonHtml,
                textareaHtml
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

    async function diemDanh(idSuKien, idThanhVien, status) {
        const checkInData = {
            idsukien: idSuKien,
            idthanhvien: idThanhVien,
            ghichu: ""
        };

        try {
            const response = await fetch(`<?php echo $urlApi ?>/checkin`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(checkInData)
            });
            if (response.ok) {
                fetchData();
            } else {
                alert('Điểm danh lỗi: ' + response.statusText);
            }
        } catch (error) {
            alert('Error during check-in: ' + error.message);
        }
    }

    async function handleTextareaChange(eventId, memberId, text) {
        const checkInData = {
            ghichu: text,
            idthanhvien: memberId,
            idsukien: eventId
        };

        try {
            const response = await fetch(`<?php echo $urlApi ?>/checkin`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(checkInData)
            });

            if (response.ok) {
                console.log('Note updated successfully');
            } else {
                console.error('Failed to update note:', response.statusText);
            }
        } catch (error) {
            console.error('Error updating note:', error);
        }
    }
</script>


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>


</body>

</html>