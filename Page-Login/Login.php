<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Page-Login/Login.css">
    <link rel="stylesheet" href="../Navbar/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="../Page-Login/Login.js" defer></script>

    <title>MediBuddy - Login</title>

</head>

<body>
    <!-- หน้า Login -->
    <div class="navbar">
        <div class="navbar-left">
            <button class="hamburger-menu invisible">☰</button>
        </div>
        <div class="navbar-center">
            <h1 class="logo">MediBuddy</h1>
        </div>
        <div class="navbar-right">
            <button class="logout-btn invisible">Logout</button>
        </div>
    </div>


    <div class="main-container">
        <div class="login-card">
            <h2 class="login-title">LogIn</h2>

            <form id="loginForm">
                <div class="form-group">
                    <input type="email" id="email" class="form-input" placeholder="email" required>
                    <div class="error-message" id="emailError"></div>
                </div>

                <div class="form-group">
                    <input type="password" id="password" class="form-input" placeholder="Password" required>
                    <div class="error-message" id="passwordError"></div>
                </div>

                <button type="submit" class="login-button">Log In</button>

                <div class="success-message" id="successMessage">
                    เข้าสู่ระบบสำเร็จ! กำลังเข้าสู่ Web Admin...
                </div>
            </form>

            <div class="forgot-password">
                <a href="forgot-password.html">ลืมรหัสผ่าน ใช่หรือไม่ ?</a>
            </div>
        </div>
    </div>
    
</body>

</html>