<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết xe | {{ $car->description }} {{ $car->model }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 antialiased min-h-screen selection:bg-indigo-500 selection:text-white">

    <!-- Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2 cursor-pointer" onclick="window.location.href='{{ route('cars.index') }}'">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 text-white font-bold text-xl">
                    C
                </div>
                <h1 class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-900 to-indigo-600 tracking-tight">
                    CarShowroom
                </h1>
            </div>
        </div>
    </header>

    <!-- Main Detail -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <a href="{{ route('cars.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium mb-8 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Quay lại bộ sưu tập
        </a>

        <div class="bg-white rounded-[2rem] shadow-xl shadow-indigo-100/50 overflow-hidden border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <!-- Image Side -->
                <div class="relative h-[400px] lg:h-auto bg-gray-100">
                    <img src="{{ $car->image ? (str_starts_with($car->image, 'http') ? $car->image : asset('storage/' . $car->image)) : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=1200' }}" alt="{{ $car->description }}" class="w-full h-full object-cover">
                    <!-- Badge Hãng Xe -->
                    <div class="absolute top-6 left-6 bg-white/90 backdrop-blur-md px-4 py-2 rounded-full shadow-lg">
                        <span class="text-sm font-bold text-gray-900 tracking-wider uppercase">
                            {{ $car->mf->mf_name ?? 'N/A' }}
                        </span>
                    </div>
                </div>

                <!-- Content Side -->
                <div class="p-10 lg:p-14 flex flex-col justify-center">
                    <div class="mb-8">
                        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                            {{ $car->description }} <span class="text-indigo-600">{{ $car->model }}</span>
                        </h1>
                        <p class="text-lg text-gray-500">Mẫu xe thể hiện đẳng cấp và sự hoàn mỹ trong từng đường nét. Thiết kế ấn tượng mang đến trải nghiệm tuyệt vời trên mọi cung đường.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-10">
                        <div class="bg-indigo-50/50 rounded-2xl p-6 border border-indigo-100/50">
                            <dt class="text-xs font-bold text-indigo-600 mb-1 uppercase tracking-wider">Ngày sản xuất</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $car->produced_on->format('d/m/Y') }}</dd>
                        </div>
                        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                            <dt class="text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">Thương hiệu</dt>
                            <dd class="text-xl font-bold text-gray-900 truncate">{{ $car->mf->mf_name ?? 'Không rõ' }}</dd>
                        </div>
                    </div>

                    <div class="space-y-4 border-t border-gray-100 pt-8">
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Mã định danh (ID)</span>
                            <span class="font-medium text-gray-900">#{{ $car->id }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Ngày tạo bản ghi</span>
                            <span class="font-medium text-gray-900">{{ $car->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-500">Cập nhật lần cuối</span>
                            <span class="font-medium text-gray-900">{{ $car->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12 mt-12 text-center border-t border-gray-800">
        <p class="mb-2">© 2026 CarShowroom. Chi tiết sản phẩm.</p>
    </footer>
</body>
</html>
