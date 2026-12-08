<link rel="stylesheet" href="{{ asset('css/products-show.css') }}">

<div class="product-detail">

    <h1 class="product-detail__title">商品情報詳細画面</h1>

    <div class="product-detail__panel">

        <div class="product-detail__row">
            <span class="product-detail__label">ID</span>
            <span class="product-detail__value">{{ $product->id }}</span>
        </div>

        <div class="product-detail__row">
            <span class="product-detail__label">商品画像</span>

            <div class="product-detail__image-box">
                @if ($product->img_path)
                    <img
                        src="{{ asset('storage/' . $product->img_path) }}"
                        alt="商品画像"
                        class="product-detail__image"
                    >
                @else
                    画像なし
                @endif
            </div>
        </div>

        <div class="product-detail__row">
            <span class="product-detail__label">商品名</span>
            <span class="product-detail__value">
                {{ $product->product_name }}
            </span>
        </div>

        <div class="product-detail__row">
            <span class="product-detail__label">メーカー</span>
            <span class="product-detail__value">
                {{ $product->company->company_name ?? '' }}
            </span>
        </div>

        <div class="product-detail__row">
            <span class="product-detail__label">価格</span>
            <span class="product-detail__value">¥{{ $product->price }}</span>
        </div>

        <div class="product-detail__row">
            <span class="product-detail__label">在庫数</span>
            <span class="product-detail__value">{{ $product->stock }}</span>
        </div>

        <div class="product-detail__row">
            <span class="product-detail__label">コメント</span>

            <div class="product-detail__comment">{{ $product->comment }}</div>
        </div>

        <div class="product-detail__actions">
            <a
                href="{{ route('products.edit', $product->id) }}"
                class="product-detail__button product-detail__button--edit"
            >
                編集
            </a>

            <a
                href="{{ route('products.index') }}"
                class="product-detail__button product-detail__button--back"
            >
                戻る
            </a>
        </div>

    </div>

</div>
