<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="AddAdmin.css">
    <link rel="stylesheet" href="../Navbar/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="../Navbar/navbar.js" defer></script>

    <title>MediBuddy - AddAdmin</title>
</head>

<body>
    <?php include '..\Navbar\navbar.php'; ?>
    <?php include '..\Page-label.php'; ?>

    <div class="main-container">
        <div class="login-card">
            <h2 class="login-title">เพิ่มบัญชีผู้ดูแลระบบ</h2>

            <form action="add_admin.php" method="POST">
                <div class="form-group">
                    <input type="email" name="email" class="form-input" placeholder="email" required>
                    <div class="error-message" id="emailError"></div>
                </div>

                <div class="form-group">
                    <input type="password" name="password" class="form-input" placeholder="Password" required>
                    <div class="error-message" id="passwordError"></div>
                </div>

                <div class="form-group status-group">
                    <label style="display: block; margin-bottom: 10px; text-align: center;">Status</label>
                    <div class="status-toggle">
                        <label class="switch">
                            <input type="checkbox" name="status" value="1" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>


                <button type="submit" class="login-button">เพิ่มบัญชีผู้ดูแลระบบ</button>

                <div class="success-message" id="successMessage">
                    เพิ่มบัญชีผู้ดูแลระบบสำเร็จ!
                </div>
            </form>
        </div>
    </div>

</body>

</html>