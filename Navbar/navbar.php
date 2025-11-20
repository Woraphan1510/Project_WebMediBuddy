<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="navbar.js" defer></script>

</head>

<body>
    <div class="navbar">
        <div class="navbar-left">
            <button class="hamburger-menu" id="hamburgerBtn">☰</button>
        </div>

        <div class="navbar-center">
            <h1 class="logo">MediBuddy</h1>
        </div>

        <div class="navbar-right">
            <button class="logout-btn" id="logoutBtn">
                <span class="fas fa-sign-out-alt"></span> Logout
            </button>
        </div>
    </div>

    <div class="overlay" id="overlay"></div>

    <div class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            <li class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'DashBoard.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i><a href="DashBoard.php">แดชบอร์ด</a>
            </li>

            <li class="menu-item has-submenu <?php echo $isUserPage ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <a href="javascript:void(0);" class="submenu-toggle">
                    บัญชีผู้ใช้งาน
                    <i class="fas fa-chevron-right submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    <li><a href="User.php"><i class="fas fa-users"></i> บัญชีผู้ใช้งาน</a></li>
                    <li><a href="AddAdmin.php"><i class="fas fa-user-shield"></i> เพิ่มบัญชีผู้ดูแลระบบ</a></li>
                </ul>
            </li>

            <li class="menu-item has-submenu <?php echo $isMedicinePage ? 'active' : ''; ?>">
                <i class="fas fa-capsules"></i>
                <a href="javascript:void(0);" class="submenu-toggle">
                    ข้อมูลยา
                    <i class="fas fa-chevron-right submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    <li><a href="Medicine.php"><i class="fas fa-capsules"></i> ข้อมูลยา</a></li>
                    <li><a href="AddMedicine.php"><i class="fas fa-plus-circle"></i> เพิ่มข้อมูลยา</a></li>
                </ul>
            </li>

            <li class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'Request.php' ? 'active' : ''; ?>">
                <i class="fas fa-exclamation-circle"></i><a href="Request.php">คำร้องจากผู้ใช้</a>
            </li>
        </ul>
    </div>

    <?php
    $current_page = basename($_SERVER['PHP_SELF']);
    $isUserPage = in_array($current_page, ['User.php', 'AddAdmin.php']);
    $isMedicinePage = in_array($current_page, ['Medicine.php', 'AddMedicine.php']); 
    ?>

    <?php include '..\Page-label.php'; ?>

    <main class="main-content">

    </main>

</body>

</html>