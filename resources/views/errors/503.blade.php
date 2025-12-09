<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dịch vụ tạm thời không khả dụng - SuperWin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xl w-full">
        <div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
            <!-- Icon -->
            <div class="mb-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 rounded-full mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-3">
                    Dịch vụ không khả dụng
                </h1>
                <p class="text-gray-600 mb-6">
                    Hệ thống đang gặp sự cố tạm thời. Chúng tôi đang khắc phục.
                </p>
            </div>

            <!-- Status -->
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-center text-red-700">
                    <i class="fas fa-server mr-2"></i>
                    <span class="font-medium">Mã lỗi: 503 - Service Unavailable</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-4">
                <button onclick="window.location.reload()" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                    <i class="fas fa-redo mr-2"></i>
                    Thử lại
                </button>
                
                <a href="/" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-lg transition-colors">
                    <i class="fas fa-home mr-2"></i>
                    Về trang chủ
                </a>
            </div>

            <!-- Contact -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500 mb-3">Cần hỗ trợ?</p>
                <div class="flex justify-center space-x-4">
                    <a href="tel:1900xxxx" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="mailto:support@superwin.vn" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
