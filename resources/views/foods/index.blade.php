@extends('foods.layout')

@push('styles')
<style>
    .category-tabs {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-bottom: 40px;
        border-bottom: 1px solid #eee;
    }

    .category-tabs h3 {
        margin: 0;
        padding-bottom: 10px;
        color: var(--gray);
        font-size: 14px;
        text-transform: uppercase;
        cursor: pointer;
        position: relative;
    }

    .category-tabs h3.active {
        color: var(--primary);
    }

    .category-tabs h3.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: var(--primary);
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 30px;
    }

    .product-card {
        border: 1px solid #f0f0f0;
        text-align: center;
        padding: 0;
        display: flex;
        flex-direction: column;
        transition: box-shadow 0.3s;
        position: relative;
    }

    .product-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .product-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .product-info {
        padding: 20px;
        background-color: var(--white);
        flex-grow: 1;
        transition: background-color 0.3s, color 0.3s;
    }

    .product-card:hover .product-info {
        background-color: var(--primary);
        color: var(--white);
    }

    .product-title {
        font-size: 16px;
        margin: 0 0 10px 0;
        text-transform: uppercase;
    }

    .product-price {
        color: var(--primary);
        font-weight: bold;
        font-size: 18px;
    }
    
    .product-card:hover .product-price {
        color: var(--white);
    }

    .product-original-price {
        color: #aaa;
        text-decoration: line-through;
        font-size: 12px;
        margin-left: 5px;
    }
    
    .product-card:hover .product-original-price {
        color: #eee;
    }

    .btn-detail {
        display: none;
        margin-top: 15px;
        background-color: transparent;
        border: 1px solid var(--white);
        color: var(--white);
        padding: 5px 20px;
        border-radius: 15px;
        text-decoration: none;
        font-size: 14px;
    }

    .product-card:hover .btn-detail {
        display: inline-block;
    }

    .product-link {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }
</style>
@endpush

@section('content')

<div class="category-tabs">
    @foreach($categories as $categoryName => $group)
        <h3 class="{{ $loop->first ? 'active' : '' }}">{{ $categoryName }}</h3>
    @endforeach
</div>

@foreach($categories as $categoryName => $group)
<div class="product-grid" style="display: {{ $loop->first ? 'grid' : 'none' }};">
    @foreach($group as $food)
    <div class="product-card">
        <a href="{{ route('foods.show', $food->id) }}" class="product-link">
            <img src="{{ $food->image ?? 'https://via.placeholder.com/300x200?text=No+Image' }}" alt="{{ $food->name }}">
            <div class="product-info">
                <h4 class="product-title">{{ $food->name }}</h4>
                <div>
                    <span class="product-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                    @if($food->original_price)
                        <span class="product-original-price">{{ number_format($food->original_price, 0, ',', '.') }}đ</span>
                    @endif
                </div>
                <span class="btn-detail">CHI TIẾT</span>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.category-tabs h3');
        const grids = document.querySelectorAll('.product-grid');

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                grids.forEach(g => g.style.display = 'none');
                grids[index].style.display = 'grid';
            });
        });
    });
</script>

@endsection
