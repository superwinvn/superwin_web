@extends('admin.layouts.app')

@section('title', 'Chỉnh sửa tin tức')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Chỉnh sửa tin tức</h1>
        <a href="{{ route('admin.news.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-arrow-left mr-2"></i>Quay lại
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Nội dung chính -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">Nội dung tin tức</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tiêu đề * <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Nhập tiêu đề tin tức">
                                @error('title')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                    URL Slug
                                </label>
                                <input type="text" id="slug" name="slug" value="{{ old('slug', $news->slug) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Tự động tạo từ tiêu đề">
                                <p class="text-xs text-gray-500 mt-1">Để trống để tự động tạo từ tiêu đề</p>
                                @error('slug')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tóm tắt
                                </label>
                                <textarea id="excerpt" name="excerpt" rows="3" maxlength="500"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                          placeholder="Tóm tắt ngắn gọn về tin tức (tối đa 500 ký tự)">{{ old('excerpt', $news->excerpt) }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Hiển thị ở danh sách tin tức</p>
                                @error('excerpt')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nội dung * <span class="text-red-500">*</span>
                                </label>
                                <div id="editor-container"></div>
                                <textarea id="content" name="content" style="display: none;" required>{{ old('content', $news->content) }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Bạn có thể paste nội dung từ Word, Google Docs hoặc website khác. Hình ảnh sẽ được tự động upload.</p>
                                @error('content')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SEO -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">SEO</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">
                                    Meta Title
                                </label>
                                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $news->meta_title) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Tiêu đề SEO">
                                @error('meta_title')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Meta Description
                                </label>
                                <textarea id="meta_description" name="meta_description" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                          placeholder="Mô tả SEO">{{ old('meta_description', $news->meta_description) }}</textarea>
                                @error('meta_description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-2">
                                    Meta Keywords
                                </label>
                                <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $news->meta_keywords) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Từ khóa SEO (phân cách bằng dấu phẩy)">
                                @error('meta_keywords')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Hình ảnh -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">Hình ảnh</h3>
                        
                        @if($news->image)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hình ảnh hiện tại</label>
                                <img src="{{ asset($news->image) }}" alt="{{ $news->title }}" 
                                     class="w-full h-48 object-cover rounded-lg border">
                            </div>
                        @endif

                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $news->image ? 'Thay đổi hình ảnh' : 'Hình ảnh đại diện' }}
                            </label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-gray-400 transition-colors">
                                <div class="space-y-1 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                <span>Tải lên hình ảnh</span>
                                                <input id="image" name="image" type="file" class="sr-only" accept="image/*" onchange="previewImage(this)">
                                            </label>
                                            <p class="pl-1">hoặc kéo thả</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF, WEBP tối đa 2MB</p>
                                    </div>
                                </div>
                            </div>
                            <div id="image-preview" class="mt-2 hidden">
                                <img id="preview" src="" alt="Preview" class="w-full h-48 object-cover rounded-lg border">
                            </div>
                            @error('image')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @if($news->image)
                            <div class="mt-4">
                                <label class="flex items-center">
                                    <input type="checkbox" name="remove_image" value="1"
                                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                    <span class="ml-2 block text-sm text-red-600">
                                        <i class="fas fa-trash mr-1"></i>Xóa hình ảnh hiện tại
                                    </span>
                                </label>
                            </div>
                        @endif
                    </div>

                    <!-- Cài đặt -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">Cài đặt</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                                       {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                                    <i class="fas fa-star text-yellow-500 mr-1"></i>Tin nổi bật
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" id="is_active" name="is_active" value="1" 
                                       {{ old('is_active', $news->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                    <i class="fas fa-check-circle text-green-500 mr-1"></i>Kích hoạt
                                </label>
                            </div>

                            <div>
                                <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                                    Ngày xuất bản
                                </label>
                                <input type="datetime-local" id="published_at" name="published_at" 
                                       value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('published_at')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                                    Thứ tự sắp xếp
                                </label>
                                <input type="number" id="sort_order" name="sort_order" 
                                       value="{{ old('sort_order', $news->sort_order) }}" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('sort_order')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-4 border-t">
                                <p class="text-sm text-gray-600 mb-2">
                                    <strong>Thống kê:</strong>
                                </p>
                                <div class="space-y-1 text-sm text-gray-500">
                                    <p><i class="fas fa-eye mr-1"></i>Lượt xem: {{ number_format($news->view_count) }}</p>
                                    <p><i class="fas fa-calendar mr-1"></i>Tạo: {{ $news->created_at->format('d/m/Y H:i') }}</p>
                                    <p><i class="fas fa-edit mr-1"></i>Cập nhật: {{ $news->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nút submit -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.news.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">
                    Hủy
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    <i class="fas fa-save mr-2"></i>Cập nhật tin tức
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Quill Rich Text Editor -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<style>
    #editor-container {
        height: 500px;
        margin-bottom: 20px;
    }
    .ql-editor {
        min-height: 500px;
        font-size: 14px;
        line-height: 1.6;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Quill editor
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                [{ 'font': [] }],
                [{ 'size': ['small', false, 'large', 'huge'] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'script': 'sub'}, { 'script': 'super' }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'indent': '-1'}, { 'indent': '+1' }],
                [{ 'align': [] }],
                ['blockquote', 'code-block'],
                ['link', 'image', 'video'],
                ['clean']
            ]
        },
        placeholder: 'Nhập nội dung tin tức hoặc paste từ Word/Google Docs...'
    });

    // Set initial content
    var contentTextarea = document.getElementById('content');
    if (contentTextarea.value) {
        quill.root.innerHTML = contentTextarea.value;
    }

    // Handle image upload
    var toolbar = quill.getModule('toolbar');
    toolbar.addHandler('image', function() {
        var input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();
        
        input.onchange = function() {
            var file = input.files[0];
            if (file) {
                var formData = new FormData();
                formData.append('image', file);
                
                var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch('{{ route("admin.news.upload-content-image") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        var range = quill.getSelection(true);
                        quill.insertEmbed(range.index, 'image', data.url);
                    } else {
                        alert('Lỗi khi tải lên hình ảnh: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Lỗi khi tải lên hình ảnh');
                });
            }
        };
    });

    // Handle paste event to upload images
    quill.root.addEventListener('paste', function(e) {
        var clipboardData = e.clipboardData || window.clipboardData;
        var items = clipboardData.items;
        
        // Find image in clipboard
        for (var i = 0; i < items.length; i++) {
            if (items[i].type.indexOf('image') !== -1) {
                e.preventDefault();
                var file = items[i].getAsFile();
                
                var formData = new FormData();
                formData.append('image', file);
                
                var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch('{{ route("admin.news.upload-content-image") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        var range = quill.getSelection(true);
                        quill.insertEmbed(range.index, 'image', data.url);
                    }
                })
                .catch(error => {
                    console.error('Error uploading pasted image:', error);
                });
                
                break;
            }
        }
    });
    
    // Process images in pasted HTML content
    quill.clipboard.addMatcher(Node.ELEMENT_NODE, function(node, delta) {
        if (node.tagName === 'IMG') {
            var src = node.getAttribute('src');
            if (src && src.startsWith('data:')) {
                // Convert data URL to blob and upload
                var blob = dataURLtoBlob(src);
                var formData = new FormData();
                formData.append('image', blob, 'pasted-image.png');
                
                var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch('{{ route("admin.news.upload-content-image") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        node.setAttribute('src', data.url);
                    }
                })
                .catch(error => {
                    console.error('Error uploading pasted image:', error);
                });
            }
        }
        return delta;
    });
    
    // Helper function to convert data URL to Blob
    function dataURLtoBlob(dataurl) {
        var arr = dataurl.split(',');
        var mime = arr[0].match(/:(.*?);/)[1];
        var bstr = atob(arr[1]);
        var n = bstr.length;
        var u8arr = new Uint8Array(n);
        while(n--){
            u8arr[n] = bstr.charCodeAt(n);
        }
        return new Blob([u8arr], {type:mime});
    }

    // Sync content to textarea before form submit
    var form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        contentTextarea.value = quill.root.innerHTML;
        
        // Validate content
        var text = quill.getText().trim();
        if (!text || text.length === 0) {
            e.preventDefault();
            alert('Vui lòng nhập nội dung tin tức!');
            return false;
        }
    });

    // Also sync on content change
    quill.on('text-change', function() {
        contentTextarea.value = quill.root.innerHTML;
    });

    // Tự động tạo slug từ tiêu đề (chỉ khi slug trống)
    var titleInput = document.getElementById('title');
    var slugInput = document.getElementById('slug');
    
    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function() {
            // Chỉ tự động tạo slug nếu slug đang trống hoặc chưa được chỉnh sửa thủ công
            if (!slugInput.dataset.manualEdit) {
                const title = this.value;
                const slug = title.toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/đ/g, 'd')
                    .replace(/Đ/g, 'D')
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim('-');
                slugInput.value = slug;
            }
        });
        
        // Đánh dấu khi người dùng chỉnh sửa slug thủ công
        slugInput.addEventListener('input', function() {
            this.dataset.manualEdit = 'true';
        });
    }

    // Image preview functionality
    function previewImage(input) {
        const previewContainer = document.getElementById('image-preview');
        const preview = document.getElementById('preview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            previewContainer.classList.add('hidden');
        }
    }

    // Drag and drop functionality
    const dropZone = document.querySelector('.border-dashed');
    const fileInput = document.getElementById('image');

    if (dropZone && fileInput) {
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-blue-400', 'bg-blue-50');
        });

        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                previewImage(fileInput);
            }
        });
    }
});
</script>
@endsection

