 // ข้อมูลผู้ใช้ที่ถูกต้อง (ในระบบจริงจะเก็บในฐานข้อมูล)
        const validUsers = [{
                email: 'admin@gmail.com',
                password: '123456'
            },
            {
                email: 'user@medibuddy.com',
                password: 'password'
            },
            {
                email: 'test@test.com',
                password: 'test123'
            }
        ];

        const loginForm = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const successMessage = document.getElementById('successMessage');

        // ฟังก์ชันล้างข้อผิดพลาด
        function clearErrors() {
            emailInput.classList.remove('error');
            passwordInput.classList.remove('error');
            emailError.style.display = 'none';
            passwordError.style.display = 'none';
            successMessage.style.display = 'none';
        }

        // ฟังก์ชันแสดงข้อผิดพลาด
        function showError(input, errorElement, message) {
            input.classList.add('error');
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }

        // ฟังก์ชันตรวจสอบข้อมูล
        function validateForm() {
            const email = emailInput.value.trim();
            const password = passwordInput.value.trim();
            let isValid = true;

            clearErrors();

            // ตรวจสอบว่ากรอกข้อมูลครบหรือไม่
            if (!email && !password) {
                showError(emailInput, emailError, 'กรุณากรอกข้อมูลให้ครบถ้วน');
                showError(passwordInput, passwordError, 'กรุณากรอกข้อมูลให้ครบถ้วน');
                isValid = false;
            } else if (!email) {
                showError(emailInput, emailError, 'กรุณากรอกข้อมูลให้ครบถ้วน');
                isValid = false;
            } else if (!password) {
                showError(passwordInput, passwordError, 'กรุณากรอกข้อมูลให้ครบถ้วน');
                isValid = false;
            } else {
                // ตรวจสอบว่าข้อมูลถูกต้องหรือไม่
                const user = validUsers.find(u => u.email === email && u.password === password);
                if (!user) {
                    showError(emailInput, emailError, 'รหัสผ่านหรือ email ไม่ถูกต้อง');
                    showError(passwordInput, passwordError, 'รหัสผ่านหรือ email ไม่ถูกต้อง');
                    isValid = false;
                }
            }

            return isValid;
        }

        // เหตุการณ์เมื่อส่งฟอร์ม
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (validateForm()) {
                // แสดงข้อความสำเร็จ
                successMessage.style.display = 'block';

                // นำไปยังหน้า Dashboard หลังจาก 0.5 วินาที
                setTimeout(() => {
                    window.location.href = '../Hamberger/DashBoard.php';
                }, 500);
            }
        });

        // ล้างข้อผิดพลาดเมื่อผู้ใช้เริ่มพิมพ์
        emailInput.addEventListener('input', clearErrors);
        passwordInput.addEventListener('input', clearErrors);