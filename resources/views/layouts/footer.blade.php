<footer class="footer" style="margin: 10px auto">
    <div class="footer-container">
        <div class="footer-column">
            <h3>Hỗ trợ khách hàng</h3>
            <ul>
                <li><span class="hotline">Hotline: 028.2233.9988</span></li>
                <li>(08-17h từ T2-T7)</li>
                <li><a href="#">Các câu hỏi thường gặp</a></li>
                <li><a href="#">Gửi yêu cầu hỗ trợ</a></li>
                <li><a href="#">Hướng dẫn đặt hàng</a></li>
                <li><a href="{{ route('transport') }}">Phương thức vận chuyển</a></li>
                <!-- <li><a href="#">Chính sách đổi trả</a></li> -->
            </ul>
        </div>

        <div class="footer-column">
            <h3>Về SuperWin.vn</h3>
            <ul>
                <li><a href="#">Giới thiệu SuperWin.vn</a></li>
                <li><a href="#">Tuyển dụng</a></li>
                <li><a href="{{ route('security') }}">Chính sách bảo mật</a></li>
                <li><a href="{{ route('terms_of_use') }}">Điều khoản sử dụng</a></li>
                <li><a href="#">Liên hệ</a></li>
            </ul>
        </div>

        <div class="footer-column newsletter-section">
            <h3>Cập nhật thông tin khuyến mãi</h3>
            <div id="phone-error" style="color:red; font-size:0.9em; display:none; margin-bottom:4px; margin-left:10px;"></div>
            <form class="newsletter-form" onsubmit="return validatePhoneNumber(event)">
                <input type="tel" id="newsletter-phone" placeholder="Số điện thoại của bạn">
                <button type="submit">Đăng ký</button>
            </form>
            <script>
                function validatePhoneNumber(event) {
                    var phoneInput = document.getElementById('newsletter-phone');
                    var errorDiv = document.getElementById('phone-error');
                    var phone = phoneInput.value.trim();
                    // Chấp nhận số bắt đầu bằng 0 hoặc +84, theo sau là 9-10 số
                    var phoneRegex = /^(0\d{9,10}|\+84\d{9,10})$/;
                    if (!phoneRegex.test(phone)) {
                        errorDiv.textContent = 'Vui lòng nhập số điện thoại hợp lệ';
                        errorDiv.style.display = 'block';
                        event.preventDefault();
                        return false;
                    } else {
                        errorDiv.style.display = 'none';
                        var now = new Date();
                        var day = now.getDay(); // 0: Chủ nhật, 1: Thứ 2, ..., 6: Thứ 7
                        var hour = now.getHours();
                        if (day >= 1 && day <= 6 && hour >= 8 && hour < 17) {
                            alert('Đã nhận thông tin! Nhân viên tư vấn sẽ gọi cho bạn trong vòng ít phút tới.');
                            window.location.href = '/';
                        } else {
                            alert('Cảm ơn bạn! Chúng tôi sẽ liên hệ lại trong giờ làm việc tiếp theo.');
                            window.location.href = '/';
                        }
                    }
                }
            </script>
            <div class="footer-logo-row">
                <div class="company-info">
                    <div><strong>Địa chỉ:</strong> Lô C2-2, Đường VL3, Khu Công Nghiệp Vĩnh Lộc 2, Quốc Lộ 1, Xã Mỹ Yên, Tỉnh Tây Ninh</div>
                    <div><strong>Chi Nhánh:</strong> 901 Kinh Dương Vương, Phường An Lạc, Tp.HCM</div>
                    <div><strong>Mã số doanh nghiệp:</strong> 1102 046 767</div>
                </div>
                <!-- <a href="#">
                    <img src="/image/logoSaleNoti.png" alt="Bộ Công Thương" style="max-width: 130px; height: auto;">
                </a> -->
            </div>

        </div>
    </div>
    <div class="privacy-footer" style="color: white;">
        <p>&copy; {{ date('Y') }} SuperWin - Công ty Cổ Phần Cơ Điện VinaPump.</p>
            </div>
</footer>

<style>
    .footer {
        width: 100%;
        margin: 20px auto 0;
        background: #4facfe;
        color: white;
        padding: 30px 20px 20px;
    }

    .footer-container {
        display: grid;
        grid-template-columns: 1fr 1fr 1.2fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .footer-column h3 {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-column ul li {
        margin-bottom: 8px;
        font-size: 13px;
    }

    .footer-column ul li a {
        color: white;
        text-decoration: none;
        transition: opacity 0.3s ease;
    }

    .footer-column ul li a:hover {
        opacity: 0.8;
    }

    .hotline {
        font-weight: bold;
        color: #ffeb3b;
    }

    .newsletter-form {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
    }

    .newsletter-form input {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
    }

    .newsletter-form button {
        padding: 10px 20px;
        background: #ff6b35;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .newsletter-form button:hover {
        background: #e55a2b;
    }

    .footer-logo-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-top: 12px;
    }

    .company-info {
        font-size: 13px;
        flex: 1;
    }

    .company-info div {
        margin-bottom: 5px;
        line-height: 1.4;
    }

    .logo-link {
        flex-shrink: 0;
    }

    .footer-logo {
        max-width: 130px;
        height: auto;
    }

    .privacy-footer {
        text-align: center;
        padding: 20px 0;
        margin-top: 40px;
        color: #666;
        font-size: 18px;
    }
    /* Responsive Design */
    
    /* Tablet (768px - 1024px) */
    @media (max-width: 1024px) {
        .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }   
        
        .newsletter-section {
            grid-column: 1 / -1;
            margin-top: 20px;
        }
        
        .footer-logo-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .company-info {
            font-size: 12px;
        }
        
        .footer-logo {
            max-width: 120px;
        }
    }

    /* Mobile Large (481px - 767px) */
    @media (max-width: 767px) {
        .footer {
            padding: 25px 15px 15px;
        }
        
        .footer-container {
            grid-template-columns: 1fr;
            gap: 25px;
        }
        
        /* Ẩn các footer-column thông thường trên mobile */
        .footer-column:not(.newsletter-section) {
            display: none;
        }
        
        /* Hiển thị newsletter section trên mobile */
        .footer-column.newsletter-section {
            display: block;
            grid-column: 1;
        }
        
        .footer-column h3 {
            font-size: 15px;
            margin-bottom: 12px;
        }
        
        .footer-column ul li {
            font-size: 15px;
            margin-bottom: 6px;
        }
        
        .newsletter-form {
            flex-direction: column;
            gap: 8px;
        }
        
        .newsletter-form input,
        .newsletter-form button {
            width: 100%;
            padding: 12px;
            font-size: 15px;
        }
        
        .footer-logo-row {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 15px;
        }
        
        .company-info {
            font-size: 11px;
            text-align: center;
        }
        
        .footer-logo {
            max-width: 100px;
        }
    }

    /* Mobile Small (320px - 480px) */
    @media (max-width: 480px) {
        .footer {
            padding: 20px 10px 10px;
            margin: 10px auto 0;
        }
        
        .footer-container {
            gap: 20px;
        }
        
        /* Ẩn các footer-column thông thường trên mobile */
        .footer-column:not(.newsletter-section) {
            display: none;
        }
        
        /* Hiển thị newsletter section trên mobile */
        .footer-column.newsletter-section {
            display: block;
            grid-column: 1;
        }
        
        .footer-column h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }
        
        .footer-column ul li {
            font-size: 15px;
            margin-bottom: 5px;
        }
        
        .newsletter-form input,
        .newsletter-form button {
            padding: 10px;
            font-size: 15px;
        }
        
        .company-info {
            font-size: 15px;
        }
        
        .footer-logo {
            max-width: 80px;
        }
        
        .hotline {
            font-size: 12px;
        }
    }

    /* Extra Small Mobile (under 320px) */
    @media (max-width: 320px) {
        .footer {
            padding: 15px 8px 8px;
        }
        
        .footer-container {
            gap: 15px;
        }
        
        /* Ẩn các footer-column thông thường trên mobile */
        .footer-column:not(.newsletter-section) {
            display: none;
        }
        
        /* Hiển thị newsletter section trên mobile */
        .footer-column.newsletter-section {
            display: block;
            grid-column: 1;
        }
        
        .footer-column h3 {
            font-size: 15px;
        }
        
        .footer-column ul li {
            font-size: 15px;
        }
        
        .newsletter-form input,
        .newsletter-form button {
            padding: 8px;
            font-size: 15px;
        }
        
        .company-info {
            font-size: 15px;
        }
        
        .footer-logo {
            max-width: 70px;
        }
    }
</style>
