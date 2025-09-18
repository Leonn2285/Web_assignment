<?php
$NhanVien = array(
    'id' => null,
    'hoten' => null,
    'tuoi' => null,
    'hsl' => null
);

function taoNhanVien($id, $hoten, $tuoi, $hsl) {
    return [
        'id' => $id,
        'hoten' => $hoten,
        'tuoi' => $tuoi,
        'hsl' => $hsl
    ];
}

function taoMangNhanVien() {
    return [
        taoNhanVien(1, 'Nguyễn Văn Leon', 28, 4.5),
        taoNhanVien(2, 'Trần Thị Minh Anh', 26, 4.2),
        taoNhanVien(3, 'Lê Hoàng Dũng', 30, 3.8),
        taoNhanVien(4, 'Phạm Thị Lan Hương', 29, 4.0),
        taoNhanVien(5, 'Võ Minh Quân', 32, 4.3),
        taoNhanVien(6, 'Đặng Thị Thu Thảo', 27, 3.9),
        taoNhanVien(7, 'Bùi Văn Khôi', 31, 4.1),
        taoNhanVien(8, 'Ngô Thị Bích Ngọc', 25, 3.7)
    ];
}

// Tạo dữ liệu cho JavaScript
$mangNhanVien = taoMangNhanVien();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý nhân viên - PHP + JavaScript</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 30px;
        }
        .table th {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%) !important;
            color: white !important;
            font-weight: 600;
            text-align: center;
            border: none !important;
            padding: 15px 8px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        .table td {
            border: 2px solid #ffffff !important;
            padding: 12px 8px;
            font-weight: 500;
            text-align: center;
        }
        
        .table tbody tr td {
            background-color: inherit !important;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .card-header {
            background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            padding: 20px;
            border: none;
        }
        .card-title {
            font-size: 28px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            letter-spacing: 1px;
        }
        .btn-delete {
            background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            background: linear-gradient(135deg, #e84393 0%, #d63384 100%);
        }
        #employeeTable tr {
            transition: all 0.3s ease;
        }
        #employeeTable tbody tr:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            margin: 5px;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .btn-primary {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        }
        .btn-success {
            background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
        }
        .btn-warning {
            background: linear-gradient(135deg, #fdcb6e 0%, #f39c12 100%);
        }
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .table {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0 text-center">Hệ Thống Quản Lý Nhân Viên</h3>
                    <p class="text-center mb-0 mt-2" style="font-size: 16px; opacity: 0.9;"></p>
                </div>
            <div class="card-body">
                <!-- Buttons điều khiển -->
                <div class="mb-4 text-center">
                    <button id="loadBtn" class="btn btn-primary">Load Dữ Liệu</button>
                    <button id="evenOddBtn" class="btn btn-success">Màu Chẵn/Lẻ</button>
                    <button id="randomBtn" class="btn btn-warning">Màu Ngẫu Nhiên</button>
                </div>
                
                <!-- Container cho bảng -->
                <div class="table-responsive">
                    <div id="tableContainer">
                        <div class="text-center" style="padding: 40px;">
                            <h4 style="color: #6c5ce7;">Chào mừng đến với hệ thống quản lý nhân viên!</h4>
                            <p class="text-muted">Nhấn "Load Dữ Liệu" để hiển thị bảng nhân viên với giao diện hiện đại</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let employeeData = [...<?php echo json_encode($mangNhanVien); ?>];
        let currentStyle = 'evenOdd';
        
        // d) Hàm tạo bảng table
        function createTable(data, style = 'evenOdd') {
            const luongCoBan = 3500000; // Lương cơ bản 3,500,000 VND
            
            let html = `
                <table id="employeeTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Họ tên</th>
                            <th>Tuổi</th>
                            <th>Hệ số lương</th>
                            <th>Lương (VND)</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            data.forEach((employee, index) => {
                const bgColor = (style === 'evenOdd') ? getEvenOddColor(index) : getRandomColor();
                const luong = employee.hsl * luongCoBan;
                const luongFormatted = new Intl.NumberFormat('vi-VN').format(luong);
                
                html += `
                    <tr style="background-color: ${bgColor}" data-employee-id="${employee.id}">
                        <td>${employee.id}</td>
                        <td>${employee.hoten}</td>
                        <td>${employee.tuoi}</td>
                        <td>${employee.hsl}</td>
                        <td class="text-end">${luongFormatted}</td>
                        <td><button class="btn-delete" onclick="deleteEmployee(${employee.id}, this)">🗑️ Xóa</button></td>
                    </tr>
                `;
            });
            
            html += `
                    </tbody>
                </table>
                <div class="mt-3">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-info">📊 Hiện có <strong>${data.length}</strong> nhân viên trong hệ thống</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-success">💰 Tổng lương: <strong>${calculateTotalSalary(data)}</strong> VND</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-warning">⚠️ <em>Lương cơ bản: 3,500,000 VND</em></p>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('tableContainer').innerHTML = html;
        }
        
        // Hàm tính tổng lương
        function calculateTotalSalary(data) {
            const luongCoBan = 3500000;
            const total = data.reduce((sum, employee) => sum + (employee.hsl * luongCoBan), 0);
            return new Intl.NumberFormat('vi-VN').format(total);
        }
        
        // f) Hàm màu chẵn lẻ (dòng chẵn sáng, dòng lẻ tối)
        function getEvenOddColor(index) {
            return (index % 2 === 0) ? '#ffffff26' : '#c3cfdaff';
        }
        
        function getRandomColor() {
            const beautifulColors = [
                '#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#ffeaa7',
                '#dda0dd', '#98d8c8', '#ffb3ba', '#bae1ff', '#ffffba'
            ];
            return beautifulColors[Math.floor(Math.random() * beautifulColors.length)];
        }
        
        function deleteEmployee(employeeId, button) {
            if (confirm(`Bạn có chắc muốn xóa nhân viên ID: ${employeeId} không?`)) {
                const row = button.closest('tr');
                
                row.style.transition = 'all 0.5s ease';
                row.style.opacity = '0';
                row.style.transform = 'scale(0.8)';
                
                setTimeout(() => {
                    employeeData = employeeData.filter(emp => emp.id !== employeeId);
                    
                    createTable(employeeData, currentStyle);
                    
                    console.log(`Đã xóa nhân viên ID: ${employeeId}`);
                    console.log(`Còn lại: ${employeeData.length} nhân viên`);
                }, 500);
            }
        }
        
        function deleteRow(button) {
            if (confirm('🗑️ Bạn có chắc muốn xóa dòng này không? (Chỉ ẩn giao diện)')) {
                const row = button.closest('tr');
                
                // Hiệu ứng fade out trước khi xóa
                row.style.transition = 'all 0.5s ease';
                row.style.opacity = '0';
                row.style.transform = 'scale(0.8)';
                
                setTimeout(() => {
                    row.remove();

                    if (currentStyle === 'evenOdd') {
                        updateEvenOddColors();
                    }
                }, 500);
            }
        }
        
        // Cập nhật màu chẵn lẻ sau khi xóa
        function updateEvenOddColors() {
            const rows = document.querySelectorAll('#employeeTable tbody tr');
            rows.forEach((row, index) => {
                row.style.backgroundColor = getEvenOddColor(index);
            });
        }
        
        function applyEvenOddStyle() {
            currentStyle = 'evenOdd';
            const table = document.getElementById('employeeTable');
            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach((row, index) => {
                    row.style.backgroundColor = getEvenOddColor(index);
                });
                console.log('Applied even/odd style to', rows.length, 'rows');
            }
        }
        
        function applyRandomStyle() {
            currentStyle = 'random';
            const table = document.getElementById('employeeTable');
            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach((row) => {
                    row.style.backgroundColor = getRandomColor();
                });
                console.log('Applied random style to', rows.length, 'rows');
            }
        }
        
        // Event listeners
        document.getElementById('loadBtn').addEventListener('click', function() {
            createTable(employeeData, currentStyle);
            console.log('Table loaded with style:', currentStyle);
        });
        
        document.getElementById('evenOddBtn').addEventListener('click', function() {
            const table = document.getElementById('employeeTable');
            if (table) {
                applyEvenOddStyle();
            } else {
                alert('Vui lòng load data trước!');
            }
        });
        
        document.getElementById('randomBtn').addEventListener('click', function() {
            const table = document.getElementById('employeeTable');
            if (table) {
                applyRandomStyle();
            } else {
                alert('Vui lòng load data trước!');
            }
        });
    </script>
</body>
</html>