<?php

    if (isset($_SESSION['user_id'])) {
        // ถ้ามี user_id ใน session ให้แสดงเมนูสำหรับผู้ใช้ที่ล็อกอินแล้ว
?>
<nav class="navbar navbar-expand-lg navbar-light mb-4" style="background-color: #e3f2fd;">
  <div class="container-fluid">
    <a class="navbar-brand" href="./index.php">
      <span class="text-primary fw-bold">E-marketplace</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="./index.php">หน้าหลัก</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./cart.php">ตะกร้า</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./order.php">ประวัติการสั่งซื้อ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./profile.php">โปรไฟล์</a>
        </li>
        <li class="nav-item">
  <a class="nav-link btn btn-outline-danger" href="../logout.php">ออกจากระบบ</a>
</li>
      </ul>
    </div>
  </div>
</nav>

<?php
    } else {
        // ถ้าไม่มี user_id ใน session ให้แสดงเมนูสำหรับผู้ใช้ที่ยังไม่ได้ล็อกอิน
?>
<nav class="navbar navbar-expand-lg navbar-light mb-4" style="background-color: #e3f2fd;">
  <div class="container-fluid">
    <a class="navbar-brand" href="./index.php">
      <span class="text-primary fw-bold">E-marketplace</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="./index.php">หน้าหลัก</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link" href="../login.php">เข้าสู่ระบบ</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<?php
    }
?>