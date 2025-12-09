@extends('layouts.app')

@section('title', 'Bảo mật thông tin - SuperWin')

@section('content')
<style>
    .privacy-policy-container {
        max-width: 1280px;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        font-size: 16px;
        line-height: 1.8;
        color: #333;
    }

    .privacy-policy-header {
        text-align: center;
        padding: 30px 0;
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 30px;
    }

    .privacy-policy-header h1 {
        font-size: 32px;
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .privacy-policy-header .website-link {
        color: #3498db;
        text-decoration: none;
        font-size: 18px;
    }

    .privacy-policy-header .owner {
        color: #666;
        font-size: 16px;
        margin-top: 5px;
    }

    .privacy-section {
        margin-bottom: 35px;
    }

    .privacy-section h2 {
        font-size: 20px;
        color: #2c3e50;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e0e0e0;
    }

    .privacy-section p {
        margin-bottom: 12px;
        text-align: justify;
    }

    .privacy-section ul {
        margin-left: 25px;
        margin-bottom: 15px;
    }

    .privacy-section li {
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


    @media (max-width: 768px) {
        .privacy-policy-container {
            padding: 15px;
        }

        .privacy-policy-header h1 {
            font-size: 28px;
        }

        .privacy-section h2 {
            font-size: 18px;
        }

        .contact-info strong {
            display: block;
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>

<div class="privacy-policy-container">
    <header class="privacy-policy-header">
        <h1>CHÍNH SÁCH BẢO MẬT</h1>
        <a href="https://superwin.vn" class="website-link" target="_blank">https://superwin.vn</a>
        <p class="owner">Chủ sở hữu: Công ty Cổ Phần Cơ Điện VinaPump</p>
    </header>

    <section class="privacy-section">
        <h2>1. MỤC ĐÍCH VÀ PHẠM VI THU THẬP THÔNG TIN</h2>
        <p>Công ty thu thập thông tin cá nhân của khách hàng nhằm mục đích:</p>
        <ul>
            <li>Xác nhận và xử lý đơn hàng.</li>
            <li>Giao hàng, cung cấp dịch vụ và hỗ trợ kỹ thuật.</li>
            <li>Gửi thông tin về sản phẩm, khuyến mãi, ưu đãi hoặc chính sách mới (nếu khách hàng đồng ý).</li>
            <li>Liên hệ giải quyết khiếu nại, phản hồi, hoặc tranh chấp phát sinh.</li>
            <li>Cải thiện chất lượng dịch vụ và trải nghiệm người dùng trên website superwin.vn.</li>
        </ul>
        <p><strong>Các loại thông tin có thể được thu thập:</strong></p>
        <ul>
            <li>Họ tên, ngày sinh.</li>
            <li>Số điện thoại, email, địa chỉ nhận hàng, địa chỉ công ty.</li>
            <li>Thông tin đăng nhập (tên đăng nhập, mật khẩu).</li>
            <li>Mã số thuế doanh nghiệp (đối với khách hàng B2B).</li>
            <li>Thông tin thanh toán, lịch sử mua hàng, và phản hồi người dùng.</li>
        </ul>
    </section>

    <section class="privacy-section">
        <h2>2. PHẠM VI SỬ DỤNG THÔNG TIN</h2>
        <p>Công ty sử dụng thông tin khách hàng chỉ cho các mục đích liên quan trực tiếp đến giao dịch giữa hai bên, cụ thể:</p>
        <ul>
            <li>Xác minh danh tính khi đăng nhập và thực hiện giao dịch.</li>
            <li>Xử lý đơn hàng, thanh toán, giao nhận và chăm sóc hậu mãi.</li>
            <li>Gửi thông tin marketing, ưu đãi, khuyến mãi nếu khách hàng đồng ý.</li>
            <li>Thông báo thay đổi về điều khoản, chính sách hoặc dịch vụ.</li>
            <li>Phân tích dữ liệu mua hàng để nâng cao chất lượng sản phẩm và trải nghiệm người dùng.</li>
        </ul>
        <p>Công ty không sử dụng thông tin cá nhân của khách hàng vào mục đích trái pháp luật.</p>
    </section>

    <section class="privacy-section">
        <h2>3. THỜI GIAN LƯU TRỮ THÔNG TIN</h2>
        <ul>
            <li>Dữ liệu cá nhân được lưu trữ trong hệ thống bảo mật nội bộ của Công ty trong suốt thời gian khách hàng có tài khoản hoạt động tại website.</li>
            <li>Khi khách hàng yêu cầu xóa tài khoản hoặc sau 12 tháng không phát sinh giao dịch, dữ liệu sẽ được ẩn hoặc xóa vĩnh viễn, trừ khi pháp luật yêu cầu lưu trữ lâu hơn.</li>
        </ul>
    </section>

    <section class="privacy-section">
        <h2>4. ĐỊA CHỈ ĐƠN VỊ THU THẬP VÀ QUẢN LÝ THÔNG TIN</h2>
        <div class="contact-info">
            <p><strong>Công ty:</strong> CÔNG TY Cổ Phần Cơ Điện VinaPump</p>
            <p><strong>Website:</strong> <a href="https://superwin.vn" target="_blank">https://superwin.vn</a></p>
            <p><strong>Email:</strong> <a href="mailto:superwin.vn@gmail.com">superwin.vn@gmail.com</a></p>
            <p><strong>Hotline:</strong> 028.2233.9988</p>
            <p><strong>Địa chỉ:</strong> Lô C2-2, Đường VL3, Khu Công Nghiệp Vĩnh Lộc 2, Quốc Lộ 1, Xã Mỹ Yên, Tỉnh Tây Ninh</p>
            <p><strong>Chi nhánh:</strong> 901 Kinh Dương Vương, Phường An Lạc, Tp.HCM</p>
            <p><strong>MST:</strong> 1102 046 767</p>
        </div>
    </section>

    <section class="privacy-section">
        <h2>5. PHƯƠNG TIỆN VÀ CÔNG CỤ ĐỂ KHÁCH HÀNG CHỈNH SỬA DỮ LIỆU</h2>
        <p>Khách hàng có quyền:</p>
        <ul>
            <li>Tự đăng nhập tài khoản để chỉnh sửa, cập nhật hoặc xóa thông tin cá nhân bất kỳ lúc nào.</li>
            <li>Gửi yêu cầu hỗ trợ qua email superwin.vn@gmail.com để được cập nhật, xóa, hoặc ngừng sử dụng dữ liệu.</li>
            <li>Từ chối nhận thông tin quảng cáo, khuyến mãi từ Công ty qua email hoặc SMS.</li>
        </ul>
        <p>Công ty sẽ phản hồi và xử lý yêu cầu trong vòng 3–5 ngày làm việc.</p>
    </section>

    <section class="privacy-section">
        <h2>6. CAM KẾT BẢO MẬT THÔNG TIN KHÁCH HÀNG</h2>
        <p>Công ty cam kết:</p>
        <ul>
            <li>Bảo mật tuyệt đối thông tin cá nhân của khách hàng theo chính sách bảo mật nội bộ và quy định pháp luật Việt Nam.</li>
            <li>Không chia sẻ, mua bán hoặc cho thuê thông tin khách hàng cho bên thứ ba vì mục đích thương mại.</li>
            <li>Chỉ cung cấp thông tin cho bên thứ ba trong các trường hợp:
                <ul>
                    <li>Có sự đồng ý của khách hàng.</li>
                    <li>Theo yêu cầu bằng văn bản của cơ quan Nhà nước có thẩm quyền.</li>
                </ul>
            </li>
            <li>Dữ liệu người dùng được bảo vệ bằng các biện pháp kỹ thuật, tường lửa, mã hóa và kiểm soát truy cập.</li>
        </ul>
    </section>

    <section class="privacy-section">
        <h2>7. TRÁCH NHIỆM CỦA KHÁCH HÀNG</h2>
        <ul>
            <li>Khách hàng có trách nhiệm bảo quản tài khoản, mật khẩu và thiết bị truy cập của mình.</li>
            <li>Không tiết lộ thông tin đăng nhập cho bất kỳ bên thứ ba nào.</li>
            <li>Nếu phát hiện hành vi truy cập trái phép, khách hàng phải thông báo ngay cho Super Win qua hotline hoặc email.</li>
        </ul>
        <p>Super Win không chịu trách nhiệm cho mọi thiệt hại phát sinh nếu khách hàng vi phạm quy định này.</p>
    </section>

    <section class="privacy-section">
        <h2>8. CƠ CHẾ TIẾP NHẬN VÀ GIẢI QUYẾT KHIẾU NẠI</h2>
        <p>Khi phát hiện thông tin cá nhân bị sử dụng sai mục đích hoặc rò rỉ, khách hàng có thể khiếu nại qua các kênh sau:</p>
        <ul>
            <li>Email: <a href="mailto:superwin.vn@gmail.com">superwin.vn@gmail.com</a></li>
            <li>Hotline: 028.2233.9988</li>
        </ul>
        <p>Công ty sẽ tiếp nhận và xử lý trong vòng 7 ngày làm việc, đồng thời thông báo kết quả cho khách hàng.</p>
    </section>

    <section class="privacy-section">
        <h2>9. THAY ĐỔI CHÍNH SÁCH</h2>
        <p>Công ty có quyền thay đổi, cập nhật Chính sách bảo mật này bất kỳ lúc nào. Các thay đổi sẽ được công bố công khai trên website superwin.vn.</p>
        <p>Khách hàng nên thường xuyên truy cập để nắm các cập nhật mới nhất.</p>
    </section>

    <section class="privacy-section">
        <h2>10. HIỆU LỰC</h2>
        <p>Chính sách bảo mật này có hiệu lực kể từ ngày đăng tải và áp dụng cho toàn bộ khách hàng truy cập hoặc thực hiện giao dịch tại superwin.vn.</p>
    </section>

</div>
@endsection