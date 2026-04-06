@extends('foods.layout')

@push('styles')
<style>
    .detail-container {
        display: flex;
        gap: 50px;
        margin-top: 50px;
        align-items: flex-start;
    }

    .detail-image-wrapper {
        flex: 1;
        position: relative;
        text-align: center;
    }

    .detail-image-wrapper img {
        max-width: 100%;
        max-height: 500px;
        object-fit: contain;
    }

    .nutrition-tag {
        background-color: var(--white);
        border-radius: 20px;
        padding: 5px 15px;
        font-weight: bold;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        position: relative;
    }

    .nutrition-tag::before {
        content: '';
        width: 12px;
        height: 12px;
        background-color: var(--primary);
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 4px rgba(138, 192, 59, 0.2);
    }

    .nutrition-tags-container {
        position: absolute;
        top: 20%;
        right: -10px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .detail-info {
        flex: 1;
    }

    .detail-title {
        font-size: 32px;
        text-transform: uppercase;
        margin-top: 0;
        margin-bottom: 15px;
    }

    .detail-price {
        color: var(--primary);
        font-size: 24px;
        font-weight: bold;
    }

    .detail-original-price {
        color: #aaa;
        font-size: 16px;
        text-decoration: line-through;
        margin-left: 10px;
    }

    .detail-description {
        margin-top: 30px;
        color: var(--gray);
        line-height: 1.6;
    }

    .btn-buy {
        display: inline-block;
        background-color: var(--primary);
        color: var(--white);
        padding: 12px 30px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 20px;
        text-transform: uppercase;
        border: none;
        cursor: pointer;
    }
</style>
@endpush

@section('content')

<a href="{{ route('foods.index') }}" style="text-decoration: none; color: var(--primary);">&lt; Quay lại trang chủ</a>

<div class="detail-container">
    <div class="detail-image-wrapper">
        <img src="{{ $food->image ?? 'https://via.placeholder.com/600x400?text=No+Image' }}" alt="{{ $food->name }}">
    </div>

    <div class="detail-info">
        <h1 class="detail-title">{{ $food->name }}</h1>
        <div>
            <span class="detail-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
            @if($food->original_price)
            <span class="detail-original-price">{{ number_format($food->original_price, 0, ',', '.') }}đ</span>
            @endif
        </div>
        
        <div style="display: flex; gap: 15px; margin-top: 20px; flex-wrap: wrap;">
            @if($food->sodium)
            <div class="nutrition-tag" style="position: static; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">{{ $food->sodium }} Sodium</div>
            @endif
            @if($food->fiber)
            <div class="nutrition-tag" style="position: static; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">{{ $food->fiber }} Fiber</div>
            @endif
            @if($food->vitamin_c)
            <div class="nutrition-tag" style="position: static; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">{{ $food->vitamin_c }} Vitamin C</div>
            @endif
        </div>

        <div class="detail-description">
            {{ $food->description }}
        </div>

        <button class="btn-buy">CHI TIẾT</button>
    </div>
</div>

@endsection
