<div class="page-label">
  <?php
  $pages = [
    'DashBoard.php' => ['label' => 'แดชบอร์ด', 'icon' => 'fa-solid fa-house'],
    'User.php' => ['label' => 'บัญชีผู้ใช้งาน', 'icon' => 'fa-solid fas fa-users'],
    'AddAdmin.php' => ['label' => 'เพิ่มบัญชีผู้ดูแลระบบ', 'icon' => 'fa-solid fas fa-user-shield'],
    'Medicine.php' => ['label' => 'ข้อมูลยา', 'icon' => 'fa-solid fa-capsules'],
    'AddMedicine.php' => ['label' => 'เพิ่มข้อมูลยา', 'icon' => 'fa-solid fas fa-plus-circle"'],
    'Request.php' => ['label' => 'คำร้องจากผู้ใช้', 'icon' => 'fa-solid fa-exclamation-circle']
  ];

  $currentPage = basename($_SERVER['PHP_SELF']);

  if (isset($pages[$currentPage])) {
    echo '<i class="' . $pages[$currentPage]['icon'] . '"></i> ' . $pages[$currentPage]['label'];
  } else {
    echo '<i class="fa-solid fa-circle-question"></i> หน้าไม่ระบุ';
  }
  ?>
</div>
