<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách xe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 antialiased min-h-screen selection:bg-indigo-500 selection:text-white">
    <!-- Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div
                    class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 text-white font-bold text-xl">
                    C
                </div>
                <h1
                    class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-900 to-indigo-600 tracking-tight">
                    CarShowroom
                </h1>
            </div>
            <nav>
                <a href="#" class="text-gray-500 hover:text-indigo-600 font-medium transition-colors">Trang chủ</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Flash Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center shadow-sm">
                <svg class="w-6 h-6 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <h2 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-2">Bộ Sưu Tập Xe</h2>
                <p class="text-gray-500 text-lg">Khám phá những mẫu xe tuyệt đỉnh đến từ các thương hiệu hàng đầu.</p>
            </div>
            <div>
                <a href="{{ route('cars.create') }}"
                    class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-200 transition-all hover:-translate-y-0.5 whitespace-nowrap">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Thêm Xe Mới
                </a>
            </div>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($cars as $car)
                <div
                    class="group bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgb(0,0,0,0.08)] transition-all duration-300 hover:-translate-y-1.5 flex flex-col">
                    <!-- Image Area -->
                    <div class="relative h-56 overflow-hidden bg-gray-100">
                        <img src="{{ $car->image ? (str_starts_with($car->image, 'http') ? $car->image : asset('storage/' . $car->image)) : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=800' }}"
                            alt="{{ $car->description }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <!-- Brand Badge -->
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full shadow-sm">
                            <span class="text-xs font-bold text-gray-900 tracking-wider uppercase">
                                {{ $car->mf->mf_name ?? 'N/A' }}
                            </span>
                        </div>
                    </div>

                    <!-- Content Area -->
                    <div class="p-6 flex flex-col flex-1">
                        <h3
                            class="text-xl font-bold text-gray-900 mb-1 line-clamp-1 group-hover:text-indigo-600 transition-colors">
                            {{ $car->description }} {{ $car->model }}
                        </h3>
                        <div class="flex items-center text-sm text-gray-500 mb-6">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            SX: {{ $car->produced_on->format('d/m/Y') }}
                        </div>

                        <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between gap-2">
                            <a href="{{ route('cars.edit', $car) }}"
                                class="flex-1 text-center py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 hover:text-gray-900 rounded-lg transition-colors">
                                Sửa
                            </a>
                            <form action="{{ route('cars.destroy', $car) }}" method="POST" class="flex-1"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa mẫu xe này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full text-center py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-lg transition-colors">
                                    Xóa
                                </button>
                            </form>
                            <a href="{{ route('cars.show', $car) }}" title="Xem chi tiết"
                                class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white rounded-lg transition-colors group/btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12 text-center border-t border-gray-800">
        <p class="mb-2">© 2026 CarShowroom</p>
        <p class="text-sm">Trình diễn công nghệ UI TailwindCSS</p>
    </footer>
</body>

</html>