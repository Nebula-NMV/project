<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// รับค่าค้นหา
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search = $connect->real_escape_string($search);

// SQL
$sql = "SELECT * FROM expenses";
if (!empty($search)) {
    $sql .= " WHERE expense_title LIKE '%$search%'";
}
$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการค่าใช้จ่าย - E-Marketplace Admin</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #3b82f6;
            --hover-blue: #1d4ed8;
            --success-green: #10b981;
            --warning-yellow: #f59e0b;
            --danger-red: #ef4444;
            --text-dark: #374151;
            --text-light: #6b7280;
            --border-color: #e5e7eb;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--text-dark);
            line-height: 1.6;
            padding-top: 0rem;
            padding-bottom: 2rem;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .page-header {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .page-header h1 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .search-section {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .search-title {
            color: var(--primary-blue);
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating>.form-control,
        .form-floating>.form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: var(--bg-white);
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating>.form-control:focus,
        .form-floating>.form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--bg-white);
        }

        .form-floating>label {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label,
        .form-floating>.form-select:focus~label,
        .form-floating>.form-select:not([value=""])~label {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            text-transform: none;
            letter-spacing: 0.025em;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 15px -3px rgba(37, 99, 235, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-green) 0%, #34d399 100%);
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            width: 100%;
            font-size: 1rem;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, var(--success-green) 100%);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6b7280;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
        }

        /* Table Styles */
        .table-container {
            background: var(--bg-white);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            padding: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .table-responsive {
            border-radius: 0;
        }

        .table {
            margin: 0;
            border: none;
        }

        .table th {
            background: var(--bg-light);
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 0.75rem;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        .table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.02);
        }

        .price-value {
            color: var(--success-green);
            font-weight: 600;
            font-size: 1rem;
        }

        .date-cell {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        /* Modal styles */
        .modal {
            backdrop-filter: blur(4px);
        }

        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem 2rem;
            border-bottom: none;
        }

        .modal-header h5 {
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            /* เพิ่มระยะห่างระหว่างปุ่ม */
        }

        .modal-footer .btn {
            flex: 1;
            /* ทำให้ปุ่มมีความกว้างเท่ากัน */
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .btn-edit-sm,
        .btn-delete-sm {
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-edit-sm {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .btn-edit-sm:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px -2px rgba(37, 99, 235, 0.3);
        }

        .btn-delete-sm {
            background: linear-gradient(135deg, var(--danger-red) 0%, #f87171 100%);
        }

        .btn-delete-sm:hover {
            background: linear-gradient(135deg, #b91c1c 0%, var(--danger-red) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px -2px rgba(239, 68, 68, 0.3);
        }
    </style>
</head>

<body>
    <div class="main-container">

        <div class="page-header">
            <h1><i class="bi bi-cash"></i> จัดการค่าใช้จ่าย</h1>
        </div>

        <div class="search-section">
            <h5 class="search-title"><i class="bi bi-search"></i> ค้นหาค่าใช้จ่าย</h5>
            <form action="" method="get" class="row g-3">
                <div class="col-md-12">
                    <div class="input-group">
                        <input type="search" name="search" id="search"
                            class="form-control" placeholder="ค้นหา..."
                            value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn btn-primary">ค้นหา</button>
                    </div>
                </div>
            </form>
            <button type="button" class="btn btn-success mt-3" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                <i class="bi bi-plus-circle"></i> เพิ่มค่าใช้จ่าย
            </button>
        </div>


        <div class="table-container">
            <div class="table-header">
                <h3><i class="bi bi-list-ul"></i> รายการค่าใช้จ่าย</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ชื่อ</th>
                            <th>รายละเอียด</th>
                            <th>จำนวนเงิน</th>
                            <th>วันที่</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['expense_title']) ?></td>
                                    <td><?= htmlspecialchars($row['expense_detail']) ?></td>
                                    <td class="price-value"><?= number_format($row['expense_amount'], 2) ?></td>
                                    <td class="date-cell">
                                        <?= date("d/m/Y", strtotime($row['expense_date'])) ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-edit-sm" data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $row['expense_id'] ?>" title="แก้ไข">
                                            <i class="bi bi-pencil-square"></i> แก้ไข
                                        </button>
                                        <a href="../system/admin/expense.php?delete=<?= $row['expense_id'] ?>"
                                            class="btn btn-delete-sm"
                                            onclick="return confirm('ยืนยันการลบข้อมูล?')" title="ลบ">
                                            <i class="bi bi-trash"></i> ลบ
                                        </a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editModal<?= $row['expense_id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><i class="bi bi-pencil-square"></i> แก้ไขข้อมูลค่าใช้จ่าย</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="../system/admin/expense.php" method="post">
                                                <div class="modal-body">
                                                    <input type="hidden" name="expense_id" value="<?= $row['expense_id'] ?>">
                                                    <label>ชื่อ</label>
                                                    <input type="text" name="expense_title" class="form-control"
                                                        value="<?= htmlspecialchars($row['expense_title']) ?>" required>
                                                    <label class="mt-2">รายละเอียด</label>
                                                    <input type="text" name="expense_detail" class="form-control"
                                                        value="<?= htmlspecialchars($row['expense_detail']) ?>">
                                                    <label class="mt-2">จำนวนเงิน</label>
                                                    <input type="number" name="expense_amount" class="form-control" step="0.01"
                                                        value="<?= htmlspecialchars($row['expense_amount']) ?>" required>
                                                    <label class="mt-2">วันที่</label>
                                                    <input type="date" name="expense_date" class="form-control"
                                                        value="<?= htmlspecialchars($row['expense_date']) ?>" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" name="update" class="btn btn-primary">บันทึก</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">ไม่มีข้อมูลค่าใช้จ่าย</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addExpenseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> เพิ่มค่าใช้จ่ายใหม่</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../system/admin/expense.php" method="post">
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" name="expense_title" id="expense_title" class="form-control" placeholder="ชื่อ" required>
                            <label for="expense_title">ชื่อ</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" name="expense_amount" id="expense_amount" class="form-control" placeholder="จำนวนเงิน" required>
                            <label for="expense_amount">จำนวนเงิน</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="expense_detail" id="expense_detail" class="form-control" placeholder="รายละเอียด">
                            <label for="expense_detail">รายละเอียด</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="date" name="expense_date" id="expense_date" class="form-control" required>
                            <label for="expense_date">วันที่</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="insert" class="btn btn-success">เพิ่มข้อมูล</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <?php if (!empty($_SESSION['alert'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'สำเร็จ!',
                    text: '<?= htmlspecialchars($_SESSION['alert']) ?>',
                    confirmButtonText: 'ตกลง'
                });
            });
        </script>
        <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>

</body>

</html>