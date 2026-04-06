<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Thông Tin Xe | {{ $car->description }} {{ $car->model }}</title>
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

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <a href="{{ route('cars.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium mb-4 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Quay lại
            </a>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Cập nhật thông tin xe
            </h1>
            <p class="text-gray-500 mt-2">Thay đổi các thông số cho dòng xe <span class="font-bold text-indigo-600">{{ $car->description }} {{ $car->model }}</span></p>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 p-8 border border-gray-100">
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Tên Xe (Description)</label>
                        <input type="text" name="description" id="description" value="{{ old('description', $car->description) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none transition-all placeholder-gray-400">
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Hình ảnh xe mới (để trống nếu không đổi)</label>
                        <input type="file" name="image" id="image" accept="image/*"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none transition-all text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 mb-4">
                        @if($car->image)
                            <div class="rounded-xl overflow-hidden border border-gray-200 h-32 w-48 relative shadow-sm">
                                <img src="{{ str_starts_with($car->image, 'http') ? $car->image : asset('storage/' . $car->image) }}" class="w-full h-full object-cover" alt="Current Image">
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="model" class="block text-sm font-semibold text-gray-700 mb-2">Mã Dòng Xe (Model)</label>
                        <input type="text" name="model" id="model" value="{{ old('model', $car->model) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none transition-all placeholder-gray-400">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="produced_on" class="block text-sm font-semibold text-gray-700 mb-2">Ngày Sản Xuất</label>
                            <input type="date" name="produced_on" id="produced_on" value="{{ old('produced_on', $car->produced_on->format('Y-m-d')) }}" required
                                   class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none transition-all">
                        </div>

                        <div>
                            <label for="mf_id" class="block text-sm font-semibold text-gray-700 mb-2">Hãng Xe</label>
                            <select name="mf_id" id="mf_id" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none transition-all bg-white">
                                <option value="">-- Chọn hãng xe --</option>
                                @foreach($mfs as $mf)
                                    <option value="{{ $mf->id }}" {{ (old('mf_id', $car->mf_id) == $mf->id) ? 'selected' : '' }}>
                                        {{ $mf->mf_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-4 mt-6">
                        <a href="{{ route('cars.index') }}" class="px-6 py-3 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-8 py-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5">
                            Lưu Thay Đổi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
