<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống đang bảo trì - SuperWin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .animate-pulse-slow { animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12 text-center">
            <!-- Icon -->
            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-blue-100 rounded-full mb-6">
                    <i class="fas fa-tools text-blue-600 text-3xl animate-pulse-slow"></i>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    Hệ thống đang bảo trì
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    Chúng tôi đang cập nhật để mang đến trải nghiệm tốt hơn cho bạn
                </p>
            </div>

            <!-- Status Info -->
            <div class="bg-gray-50 rounded-xl p-6 mb-8">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="text-center">
                        <div class="flex items-center justify-center mb-2">
                            <i class="fas fa-clock text-blue-500 mr-2"></i>
                            <span class="font-semibold text-gray-700">Thời gian dự kiến</span>
                        </div>
                        <p class="text-gray-600">15-30 phút</p>
                    </div>
                    <div class="text-center">
                        <div class="flex items-center justify-center mb-2">
                            <i class="fas fa-calendar text-green-500 mr-2"></i>
                            <span class="font-semibold text-gray-700">Ngày bảo trì</span>
                        </div>
                        <p class="text-gray-600" id="maintenance-date"></p>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="border-t border-gray-200 pt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Cần hỗ trợ khẩn cấp?
                </h3>
                <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <a href="tel:1900xxxx" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                        <i class="fas fa-phone mr-2"></i>
                        <span class="font-medium">Hotline: 1900 xxxx</span>
                    </a>
                    <a href="mailto:support@superwin.vn" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                        <i class="fas fa-envelope mr-2"></i>
                        <span class="font-medium">support@superwin.vn</span>
                    </a>
                </div>
            </div>

            <!-- Auto Refresh -->
            <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-700">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Trang sẽ tự động làm mới sau <span id="countdown" class="font-semibold">60</span> giây
                </p>
            </div>

            <!-- Manual Refresh Button -->
            <button onclick="window.location.reload()" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <i class="fas fa-redo mr-2"></i>
                Thử lại ngay
            </button>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-white/80 text-sm">
                © {{ date('Y') }} SuperWin. Cảm ơn sự kiên nhẫn của bạn.
            </p>
        </div>
    </div>

    <script>
        // Set maintenance date
        document.getElementById('maintenance-date').textContent = new Date().toLocaleDateString('vi-VN');
        
        // Countdown timer
        let countdown = 60;
        const countdownElement = document.getElementById('countdown');
        
        const timer = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;
            
            if (countdown <= 0) {
                window.location.reload();
            }
        }, 1000);
        
        // Add some animation on load
        document.addEventListener('DOMContentLoaded', function() {
            document.body.style.opacity = '0';
            document.body.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                document.body.style.transition = 'all 0.5s ease-out';
                document.body.style.opacity = '1';
                document.body.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>
