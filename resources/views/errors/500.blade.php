<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lỗi hệ thống - SuperWin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%); }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xl w-full">
        <div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
            <!-- Icon -->
            <div class="mb-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-orange-100 rounded-full mb-4">
                    <i class="fas fa-bug text-orange-600 text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-3">
                    Oops! Có lỗi xảy ra
                </h1>
                <p class="text-gray-600 mb-6">
                    Hệ thống gặp sự cố không mong muốn. Chúng tôi đã được thông báo và đang khắc phục.
                </p>
            </div>

            <!-- Error Info -->
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
                <div class="text-orange-700 text-sm">
                    <div class="flex items-center justify-center mb-2">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span class="font-medium">Mã lỗi: 500 - Internal Server Error</span>
                    </div>
                    <div class="text-xs text-orange-600">
                        Thời gian: {{ date('d/m/Y H:i:s') }}
                    </div>
                </div>
            </div>

            <!-- Suggestions -->
            <div class="text-left mb-6">
                <h3 class="font-semibold text-gray-900 mb-3">Bạn có thể thử:</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        Làm mới trang (F5)
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        Thử lại sau vài phút
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        Xóa cache trình duyệt
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        Liên hệ hỗ trợ nếu vấn đề tiếp diễn
                    </li>
                </ul>
            </div>

            <!-- Actions -->
            <div class="space-y-4">
                <button onclick="window.location.reload()" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                    <i class="fas fa-redo mr-2"></i>
                    Làm mới trang
                </button>
                
                <a href="/" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-lg transition-colors">
                    <i class="fas fa-home mr-2"></i>
                    Về trang chủ
                </a>
            </div>

            <!-- Contact -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500 mb-3">Cần hỗ trợ ngay?</p>
                <div class="flex justify-center space-x-6">
                    <a href="tel:097.168.7711" class="flex items-center text-blue-600 hover:text-blue-800">
                        <i class="fas fa-phone mr-1"></i>
                        <span class="text-sm">097.168.7711 </span>
                    </a>
                    <a href="mailto:support@superwin.vn" class="flex items-center text-blue-600 hover:text-blue-800">
                        <i class="fas fa-envelope mr-1"></i>
                        <span class="text-sm">Gửi email</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>