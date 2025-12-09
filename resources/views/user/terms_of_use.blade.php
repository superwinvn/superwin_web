@extends('layouts.app')

@section('title', 'Điều khoản sử dụng - SuperWin')

@section('content')
<style>
    .terms-container {
        max-width: 1280px;
        margin: 20px     auto;
        padding: 20px;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        font-size: 16px;
        line-height: 1.8;
        color: #333;
    }

    .terms-header {
        text-align: center;
        padding: 30px 0;
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 30px;
    }

    .terms-header h1 {
        font-size: 32px;
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .terms-header .website-link {
        color: #3498db;
        text-decoration: none;
        font-size: 18px;
    }

    .terms-header .owner {
        color: #666;
        font-size: 16px;
        margin-top: 5px;
    }

    .terms-section {
        margin-bottom: 35px;
    }

    .terms-section h2 {
        font-size: 20px;
        color: #2c3e50;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e0e0e0;
    }

    .terms-section h3 {
        font-size: 18px;
        color: #2c3e50;
        margin-bottom: 10px;
        margin-top: 15px;
    }

    .terms-section p {
        margin-bottom: 12px;
        text-align: justify;
    }

    .terms-section ul {
        margin-left: 25px;
        margin-bottom: 15px;
    }

    .terms-section ol {
        margin-left: 25px;
        margin-bottom: 15px;
    }

    .terms-section li {
        margin-bottom: 8px;
    }

    .contact-info {
        background-color: #f9f9f9;
        padding: 20px;
        border-left: 3px solid #3498db;
        margin: 15px 0;
    }

    .contact-info p {
        margin-bottom: 8px;
    }

    .contact-info strong {
        display: inline-block;
        width: 120px;
        color: #2c3e50;
    }

    .terms-footer {
        text-align: center;
        padding: 20px 0;
        margin-top: 40px;
        border-top: 2px solid #e0e0e0;
        color: #666;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .terms-container {
            padding: 15px;
        }

        .terms-header h1 {
            font-size: 28px;
        }

        .terms-section h2 {
            font-size: 18px;
        }

        .terms-section h3 {
            font-size: 16px;
        }

        .contact-info strong {
            display: block;
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>

<div class="terms-container">
    <header class="terms-header">
        <h1>ĐIỀU KHOẢN SỬ DỤNG</h1>
        <a href="https://superwin.vn" class="website-link" target="_blank">https://superwin.vn</a>
        <p class="owner">Chủ sở hữu: Công ty Cổ Phần Cơ Điện VinaPump</p>
    </header>

    <section class="terms-section">
        <h2>1. GIỚI THIỆU CHUNG</h2>
        <p>Chào mừng Quý khách đến với website <a href="https://superwin.vn" target="_blank">superwin.vn</a> – kênh thông tin và thương mại điện tử chính thức của Super Win, chuyên cung cấp các loại máy bơm và quạt công nghiệp.</p>
        <p>Việc truy cập, đăng ký tài khoản hoặc thực hiện giao dịch trên website đồng nghĩa với việc Quý khách đồng ý tuân thủ toàn bộ Điều khoản sử dụng này.</p>
        <p>Công ty có quyền cập nhật, chỉnh sửa nội dung Điều khoản bất kỳ lúc nào mà không cần thông báo trước. Các thay đổi sẽ có hiệu lực ngay khi được đăng tải.</p>
    </section>

    <section class="terms-section">
        <h2>2. PHẠM VI ÁP DỤNG</h2>
        <p>Điều khoản này áp dụng cho:</p>
        <ul>
            <li><strong>Khách hàng cá nhân (B2C):</strong> người tiêu dùng mua hàng để sử dụng, không nhằm mục đích kinh doanh lại.</li>
            <li><strong>Khách hàng doanh nghiệp (B2B):</strong> các công ty, đại lý, nhà phân phối, tổ chức kỹ thuật mua hàng để sử dụng trong sản xuất, lắp đặt hoặc bán lại.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>3. TÀI KHOẢN NGƯỜI DÙNG</h2>
        <ul>
            <li>Khi đăng ký, Quý khách cần cung cấp thông tin chính xác, đầy đủ và cập nhật.</li>
            <li>Quý khách chịu trách nhiệm bảo mật tài khoản, mật khẩu và mọi hoạt động phát sinh từ tài khoản đó.</li>
            <li>Công ty có quyền tạm khóa hoặc hủy tài khoản nếu phát hiện hành vi gian lận, cung cấp thông tin sai hoặc vi phạm quy định sử dụng.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>4. QUYỀN VÀ NGHĨA VỤ CỦA NGƯỜI DÙNG</h2>
        
        <h3>4.1 Đối với khách hàng B2C</h3>
        <ul>
            <li>Mua hàng với mục đích tiêu dùng, không thương mại.</li>
            <li>Có quyền đổi trả theo chính sách công bố.</li>
            <li>Có nghĩa vụ thanh toán đầy đủ, đúng hạn; cung cấp thông tin nhận hàng chính xác.</li>
        </ul>

        <h3>4.2 Đối với khách hàng B2B</h3>
        <ul>
            <li>Có thể yêu cầu báo giá, ký hợp đồng cung cấp, đặt hàng số lượng lớn và được hưởng chính sách giá sỉ, chiết khấu, vận chuyển riêng.</li>
            <li>Có trách nhiệm cung cấp thông tin pháp lý của doanh nghiệp (MST, GPKD, thông tin đại diện).</li>
            <li>Việc đặt hàng B2B chỉ được xác nhận sau khi hai bên ký hợp đồng hoặc có xác nhận qua email chính thức từ Super Win.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>5. GIÁ CẢ, THANH TOÁN VÀ HÓA ĐƠN</h2>
        <ul>
            <li>Tất cả giá hiển thị trên website đã bao gồm thuế VAT, trừ khi có ghi chú khác.</li>
            <li>Công ty có quyền thay đổi giá mà không cần báo trước; giá tại thời điểm đặt hàng là giá áp dụng cho đơn hàng đó.</li>
            <li>Các phương thức thanh toán gồm: COD (thanh toán khi nhận hàng), hoặc theo hợp đồng riêng (đối với B2B).</li>
            <li>Hóa đơn VAT được xuất theo thông tin khách hàng cung cấp; Super Win không chịu trách nhiệm nếu thông tin sai lệch do người mua.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>6. CHÍNH SÁCH GIAO HÀNG</h2>
        <ul>
            <li>Công ty giao hàng toàn quốc qua đơn vị vận chuyển uy tín.</li>
            <li>Thời gian giao hàng dao động 1–7 ngày làm việc tùy khu vực và tình trạng tồn kho.</li>
            <li>Đối với đơn hàng B2B, Super Win có thể giao theo lịch trình hoặc địa điểm được thỏa thuận trong hợp đồng.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>7. ĐỔI TRẢ & BẢO HÀNH</h2>
        <ul>
            <li><strong>Hàng B2C:</strong> Được đổi hoặc trả trong vòng 7 ngày nếu sản phẩm lỗi kỹ thuật, còn nguyên tem và chưa qua sử dụng.</li>
            <li><strong>Hàng B2B:</strong> Chính sách đổi trả, bảo hành, hỗ trợ kỹ thuật sẽ được ghi rõ trong hợp đồng.</li>
            <li>Công ty hỗ trợ bảo hành chính hãng, theo quy định từng dòng sản phẩm.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>8. BẢN QUYỀN VÀ SỞ HỮU TRÍ TUỆ</h2>
        <ul>
            <li>Mọi nội dung, thiết kế, logo, hình ảnh, video, mã nguồn và tài liệu kỹ thuật thuộc quyền sở hữu của Công ty hoặc đối tác cấp phép.</li>
            <li>Nghiêm cấm sao chép, chỉnh sửa, phân phối hoặc sử dụng vì mục đích thương mại khi chưa có sự đồng ý bằng văn bản.</li>
            <li>Vi phạm bản quyền có thể bị xử lý theo quy định pháp luật Việt Nam.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>9. MIỄN TRỪ TRÁCH NHIỆM</h2>
        <ul>
            <li>Công ty không chịu trách nhiệm cho các thiệt hại gián tiếp, mất mát dữ liệu hoặc lợi nhuận do việc sử dụng website.</li>
            <li>Công ty không bảo đảm website sẽ hoạt động liên tục, không lỗi hoặc không bị gián đoạn do nguyên nhân khách quan (mạng, bảo trì, sự cố kỹ thuật).</li>
            <li>Các hình ảnh, thông số kỹ thuật chỉ mang tính minh họa; sản phẩm thực tế có thể thay đổi nhẹ tùy lô sản xuất.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>10. QUYỀN SỬ DỤNG DỮ LIỆU VÀ BẢO MẬT THÔNG TIN</h2>
        <ul>
            <li>Mọi thông tin khách hàng cung cấp cho Công ty sẽ được bảo mật và chỉ sử dụng để: xử lý đơn hàng, giao hàng, chăm sóc khách hàng hoặc gửi ưu đãi.</li>
            <li>Công ty không chia sẻ dữ liệu khách hàng cho bên thứ ba ngoài mục đích nêu trên, trừ khi có yêu cầu từ cơ quan Nhà nước có thẩm quyền.</li>
            <li>Người dùng có quyền yêu cầu chỉnh sửa hoặc xoá thông tin cá nhân bằng cách liên hệ qua email hỗ trợ.</li>
        </ul>
    </section>

    <section class="terms-section">
        <h2>11. GIẢI QUYẾT TRANH CHẤP</h2>
        <p>Mọi tranh chấp phát sinh liên quan đến việc sử dụng website hoặc giao dịch giữa khách hàng và Công ty sẽ được giải quyết theo các bước:</p>
        <ol>
            <li>Thương lượng, hòa giải trên tinh thần hợp tác.</li>
            <li>Nếu không đạt được thỏa thuận, tranh chấp sẽ được đưa ra Tòa án có thẩm quyền tại TP. Hồ Chí Minh.</li>
        </ol>
        <p><strong>Luật áp dụng:</strong> Luật Cộng hòa Xã hội Chủ nghĩa Việt Nam.</p>
    </section>

    <section class="terms-section">
        <h2>12. LIÊN HỆ</h2>
        <div class="contact-info">
            <p><strong>Công ty:</strong> CÔNG TY Cổ Phần Cơ Điện VinaPump</p>
            <p><strong>Website:</strong> <a href="https://superwin.vn" target="_blank">https://superwin.vn</a></p>
            <p><strong>Email:</strong> <a href="mailto:superwin@gmail.vn">superwin@gmail.vn</a></p>
            <p><strong>Hotline:</strong> 028.2233.9988</p>
            <p><strong>Địa chỉ:</strong> Lô C2-2, Đường VL3, Khu Công Nghiệp Vĩnh Lộc 2, Quốc Lộ 1, Xã Mỹ Yên, Tỉnh Tây Ninh</p>
            <p><strong>Chi nhánh:</strong> 901 Kinh Dương Vương, Phường An Lạc, Tp.HCM</p>
            <p><strong>MST:</strong> 1102 046 767</p>
        </div>
    </section>

    <section class="terms-section">
        <h2>13. HIỆU LỰC</h2>
        <p>Điều khoản sử dụng này có hiệu lực kể từ ngày đăng tải và áp dụng cho tất cả khách hàng truy cập hoặc giao dịch tại <a href="https://superwin.vn" target="_blank">superwin.vn</a>.</p>
    </section>
</div>
@endsection