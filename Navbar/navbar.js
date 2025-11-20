// ตัวแปรสำหรับปุ่ม hamburger, sidebar, overlay และปุ่ม logout
const hamburgerBtn = document.getElementById('hamburgerBtn');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const logoutBtn = document.getElementById('logoutBtn');

// เมื่อคลิกปุ่ม hamburger ให้เปิด/ปิด sidebar และ overlay
hamburgerBtn.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
});

// เมื่อคลิก overlay (พื้นที่มืดรอบๆ sidebar) ให้ปิด sidebar และ overlay
overlay.addEventListener('click', () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
});

// เมื่อคลิกปุ่ม logout ให้ยืนยัน และ redirect ไปหน้า login
logoutBtn.addEventListener('click', () => {
    if (confirm('คุณต้องการออกจากระบบหรือไม่?')) {
        logoutBtn.innerHTML = '<span>กำลังออกจากระบบ...</span>';
        setTimeout(() => {
            window.location.href = '../Page-Login/Login.php';
        }, 500);
    }
});

// จับเมนูที่เป็นลิงก์ <a> เท่านั้น เพื่อให้เปลี่ยนหน้าได้ปกติ
const menuLinks = document.querySelectorAll('.sidebar-menu li a');
menuLinks.forEach(link => {
    link.addEventListener('click', () => {
        // หน่วงเวลา 100ms ก่อนปิด sidebar เพื่อให้ browser โหลดหน้าก่อน
        setTimeout(() => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }, 100);
    });
});
