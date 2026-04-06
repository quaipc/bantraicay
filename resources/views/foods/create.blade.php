@extends('foods.layout')

@push('styles')
<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 30px;
        border: 1px solid #ebebeb;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--dark);
    }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-control:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 2px rgba(138, 192, 59, 0.2);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .alert-danger ul {
        margin: 0;
        padding-left: 20px;
    }
</style>
@endpush

@section('content')

<div class="form-container">
    <h2 style="text-align: center; color: var(--primary); margin-top: 0;">THÊM SẢN PHẨM MỚI</h2>

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('foods.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="name">Tên sản phẩm *</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="category">Danh mục *</label>
            <select name="category" id="category" class="form-control @error('category') is-invalid @enderror">
                <option value="">-- Chọn danh mục --</option>
                <option value="Hoa quả" {{ old('category') == 'Hoa quả' ? 'selected' : '' }}>Hoa quả</option>
                <option value="Thực phẩm khô" {{ old('category') == 'Thực phẩm khô' ? 'selected' : '' }}>Thực phẩm khô</option>
                <option value="Rau hữu cơ" {{ old('category') == 'Rau hữu cơ' ? 'selected' : '' }}>Rau hữu cơ</option>
            </select>
            @error('category')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Giá bán (đ) *</label>
            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">
            @error('price')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="original_price">Giá gốc (đ)</label>
            <input type="number" name="original_price" id="original_price" class="form-control @error('original_price') is-invalid @enderror" value="{{ old('original_price') }}">
            @error('original_price')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">URL Hình ảnh</label>
            <input type="url" name="image" id="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image') }}">
            @error('image')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Mô tả chi tiết</label>
            <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <h4 style="margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Thành phần dinh dưỡng</h4>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label for="sodium">Sodium</label>
                <input type="text" name="sodium" id="sodium" class="form-control @error('sodium') is-invalid @enderror" value="{{ old('sodium') }}" placeholder="VD: 10mg">
            </div>

            <div class="form-group" style="flex: 1;">
                <label for="fiber">Fiber</label>
                <input type="text" name="fiber" id="fiber" class="form-control @error('fiber') is-invalid @enderror" value="{{ old('fiber') }}" placeholder="VD: 2g">
            </div>

            <div class="form-group" style="flex: 1;">
                <label for="vitamin_c">Vitamin C</label>
                <input type="text" name="vitamin_c" id="vitamin_c" class="form-control @error('vitamin_c') is-invalid @enderror" value="{{ old('vitamin_c') }}" placeholder="VD: 17mg">
            </div>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <button type="submit" class="btn" style="padding: 12px 40px; font-size: 16px;">LƯU SẢN PHẨM</button>
        </div>
    </form>
</div>

@endsection
