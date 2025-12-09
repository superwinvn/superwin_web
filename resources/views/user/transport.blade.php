@extends('layouts.app')

@section('title', 'Chính Sách Vận chuyển - SuperWin')

@section('content')
<style>
    .shipping-container {
        max-width: 1280px;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        font-size: 16px;
        line-height: 1.8;
        color: #333;
    }

    .shipping-header {
        text-align: center;
        padding: 30px 0;
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 30px;
    }

    .shipping-header h1 {
        font-size: 32px;
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .shipping-header .website-link {
        color: #3498db;
        text-decoration: none;
        font-size: 18px;
    }

    .shipping-header .owner {
        color: #666;
        font-size: 16px;
        margin-top: 5px;
    }

    .shipping-section {
        margin-bottom: 35px;
    }

    .shipping-section h2 {
        font-size: 20px;
        color: #2c3e50;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e0e0e0;
    }

    .shipping-section h3 {
        font-size: 18px;
        color: #2c3e50;
        margin-bottom: 10px;
        margin-top: 15px;
    }

    .shipping-section p {
        margin-bottom: 12px;
        text-align: justify;
    }

    .shipping-section ul {
        margin-left: 25px;
        margin-bottom: 15px;
    }

    .shipping-section ol {
        margin-left: 25px;
        margin-bottom: 15px;
    }

    .shipping-section li {
        margin-bottom: 8px;
    }

    .delivery-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .delivery-table th,
    .delivery-table td {
        padding: 12px 15px;
        text-align: left;
        border: 1px solid #e0e0e0;
    }

    .delivery-table th {
        background-color: #3498db;
        color: white;
        font-weight: 600;
    }

    .delivery-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .delivery-table tr:hover {
        background-color: #f0f0f0;
    }

    .highlight-box {
        background-color: #e8f4f8;
        padding: 15px 20px;
        border-left: 4px solid #3498db;
        margin: 15px 0;
        border-radius: 4px;
    }

    .highlight-box p {
        margin: 0;
        color: #2c3e50;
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
        width: 150px;
        color: #2c3e50;
    }

    .steps-list {
        background-color: #f9f9f9;
        padding: 20px 25px;
        border-radius: 4px;
        margin: 15px 0;
    }

    .steps-list ol {
        margin: 0;
        padding-left: 20px;
    }

    .shipping-footer {
        text-align: center;
        padding: 20px 0;
        margin-top: 40px;
        border-top: 2px solid #e0e0e0;
        color: #666;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .shipping-container {
            padding: 15px;
        }

        .shipping-header h1 {
            font-size: 28px;
        }

        .shipping-section h2 {
            font-size: 18px;
        }

        .shipping-section h3 {
            font-size: 16px;
        }

        .delivery-table {
            font-size: 14px;
        }

        .delivery-table th,
        .delivery-table td {
            padding: 8px 10px;
        }

        .contact-info strong {
            display: block;
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>

<div class="shipping-container">
    <header class="shipping-header">
        <h1>CHÍNH SÁCH VẬN CHUYỂN</h1>
        <a href="https://superwin.vn" class="website-link" target="_blank">https://superwin.vn</a>
        <p class="owner">Chủ sở hữu: Công ty Cổ Phần Cơ Điện VinaPump</p>
    </header>

    <section class="shipping-section">
        <h2>1. MỤC ĐÍCH VÀ PHẠM VI ÁP DỤNG</h2>
        <p>Chính sách vận chuyển này áp dụng cho tất cả các đơn hàng được đặt qua website superwin.vn hoặc kênh bán hàng chính thức của Công ty, bao gồm:</p>
        <ul>
            <li><strong>Khách hàng cá nhân (B2C):</strong> mua hàng trực tiếp trên website.</li>
            <li><strong>Khách hàng doanh nghiệp, đại lý, cửa hàng kỹ thuật (B2B):</strong> ký hợp đồng hoặc đặt hàng sỉ qua hệ thống.</li>
        </ul>
        <p>Công ty luôn nỗ lực đảm bảo hàng hóa đến tay Quý khách nhanh chóng, an toàn, nguyên vẹn và đúng hẹn.</p>
    </section>

    <section class="shipping-section">
        <h2>2. PHẠM VI GIAO HÀNG</h2>
        <p>Công ty giao hàng toàn quốc, bao gồm:</p>
        <ul>
            <li><strong>Khu vực nội thành TP. Hồ Chí Minh:</strong> giao trong ngày hoặc 24h.</li>
            <li><strong>Các tỉnh/thành khác:</strong> giao trong 1–7 ngày làm việc tùy khu vực và đơn vị vận chuyển.</li>
            <li><strong>Đơn hàng B2B hoặc đơn hàng số lượng lớn:</strong> có thể được giao trực tiếp bằng xe tải hoặc xe chở hàng riêng của công ty theo lịch trình thỏa thuận trong hợp đồng.</li>
        </ul>
    </section>

    <section class="shipping-section">
        <h2>3. ĐƠN VỊ VẬN CHUYỂN</h2>
        <p>Công ty hợp tác với các đơn vị vận chuyển uy tín như: <strong>Viettel Post, J&T Express</strong>, các chành xe hoặc xe tải công ty (đối với hàng cồng kềnh).</p>
        <p>Công ty sẽ tư vấn phương án tối ưu nhất về chi phí và thời gian.</p>
    </section>

    <section class="shipping-section">
        <h2>4. THỜI GIAN GIAO HÀNG DỰ KIẾN</h2>
        <table class="delivery-table">
            <thead>
                <tr>
                    <th>Khu vực</th>
                    <th>Thời gian giao hàng dự kiến</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>TP. Hồ Chí Minh</td>
                    <td>1 – 2 ngày làm việc</td>
                </tr>
                <tr>
                    <td>Miền Đông, Tây Nam Bộ</td>
                    <td>2 – 4 ngày làm việc</td>
                </tr>
                <tr>
                    <td>Miền Trung</td>
                    <td>3 – 5 ngày làm việc</td>
                </tr>
                <tr>
                    <td>Miền Bắc</td>
                    <td>4 – 7 ngày làm việc</td>
                </tr>
            </tbody>
        </table>
        <div class="highlight-box">
            <p>⏱ <strong>Lưu ý:</strong> Thời gian trên không tính ngày lễ, Chủ nhật, hoặc trường hợp bất khả kháng (mưa bão, kẹt xe, sự cố kỹ thuật,...).</p>
        </div>
    </section>

    <section class="shipping-section">
        <h2>5. PHÍ VẬN CHUYỂN</h2>
        <ul>
            <li><strong>Đơn hàng dưới 1.000.000đ:</strong> khách hàng chịu phí vận chuyển theo báo giá của đơn vị giao hàng.</li>
            <li><strong>Đơn hàng từ 1.000.000đ trở lên:</strong> Công ty hỗ trợ miễn phí giao hàng nội thành TP.HCM.</li>
            <li><strong>Đơn hàng B2B, số lượng lớn hoặc hàng đặc thù (máy bơm công suất cao):</strong> phí vận chuyển sẽ được thỏa thuận riêng theo hợp đồng hoặc báo giá cụ thể.</li>
        </ul>
        <p>Phí vận chuyển sẽ hiển thị rõ ràng trên đơn hàng hoặc thông báo qua email/xác nhận đơn trước khi giao.</p>
    </section>

    <section class="shipping-section">
        <h2>6. CHÍNH SÁCH KIỂM HÀNG</h2>
        <p>Công ty khuyến khích khách hàng kiểm tra tình trạng sản phẩm trước khi ký nhận.</p>
        <p>Khi nhận hàng, Quý khách vui lòng:</p>
        <div class="steps-list">
            <ol>
                <li>Kiểm tra tình trạng thùng hàng, tem niêm phong.</li>
                <li>Kiểm tra đúng mẫu mã, công suất, số lượng theo đơn đặt hàng.</li>
                <li>Nếu phát hiện sai sót hoặc hư hỏng do vận chuyển, từ chối nhận hàng và liên hệ ngay hotline hỗ trợ: <strong>028.2233.9988</strong> để được xử lý kịp thời.</li>
            </ol>
        </div>
        <div class="highlight-box">
            <p><strong>Quan trọng:</strong> Sau khi ký nhận, mọi vấn đề về hư hỏng do vận chuyển sẽ không còn nằm trong phạm vi trách nhiệm của Công ty.</p>
        </div>
    </section>

    <section class="shipping-section">
        <h2>7. TRÁCH NHIỆM CỦA CÁC BÊN</h2>
        <ul>
            <li><strong>Công ty:</strong> chịu trách nhiệm về hàng hóa cho đến khi giao cho đơn vị vận chuyển hoặc khách hàng (đối với giao trực tiếp).</li>
            <li><strong>Đơn vị vận chuyển:</strong> chịu trách nhiệm vận chuyển hàng đến đúng địa chỉ, đúng người nhận, và nguyên vẹn.</li>
            <li><strong>Khách hàng:</strong> có trách nhiệm cung cấp chính xác địa chỉ nhận hàng, số điện thoại liên hệ và người nhận; phối hợp nhận hàng khi được thông báo.</li>
        </ul>
    </section>

    <section class="shipping-section">
        <h2>8. GIAO HÀNG LẠI</h2>
        <p>Trong trường hợp đơn hàng không được giao thành công vì:</p>
        <ul>
            <li>Khách hàng không liên hệ được,</li>
            <li>Địa chỉ giao hàng không chính xác,</li>
            <li>Người nhận từ chối nhận hàng không lý do,</li>
        </ul>
        <p>→ Công ty sẽ liên hệ lại tối đa 2 lần để sắp xếp giao hàng lại. Nếu vẫn không thành công, đơn hàng sẽ được hủy và khách hàng phải chịu phí vận chuyển hai chiều.</p>
    </section>

    <section class="shipping-section">
        <h2>9. BẤT KHẢ KHÁNG</h2>
        <p>Công ty không chịu trách nhiệm giao hàng trễ hoặc thất lạc trong các trường hợp bất khả kháng như: thiên tai, dịch bệnh, tai nạn, chiến tranh, đình công, hoặc các sự cố khách quan khác ngoài khả năng kiểm soát.</p>
    </section>

    <section class="shipping-section">
        <h2>10. LIÊN HỆ HỖ TRỢ</h2>
        <p>Mọi thắc mắc hoặc yêu cầu liên quan đến vận chuyển, vui lòng liên hệ:</p>
        <div class="contact-info">
            <p><strong>Công ty:</strong> Công ty Cổ Phần Cơ Điện VinaPump</p>
            <p><strong>Website:</strong> <a href="https://superwin.vn" target="_blank">https://superwin.vn</a></p>
            <p><strong>Hotline:</strong> 028.2233.9988</p>
            <p><strong>Email:</strong> <a href="mailto:superwin.vn@gmail.com">superwin.vn@gmail.com</a></p>
            <p><strong>Địa chỉ:</strong> Lô C2-2, Đường VL3, Khu Công Nghiệp Vĩnh Lộc 2, Quốc Lộ 1, Xã Mỹ Yên, Tỉnh Tây Ninh</p>
            <p><strong>Chi nhánh:</strong> 901 Kinh Dương Vương, Phường An Lạc, Tp.HCM</p>
            <p><strong>Thời gian làm việc:</strong> 8h00 – 17h00 (Thứ 2 – Thứ 7)</p>
        </div>
    </section>
</div>
@endsection