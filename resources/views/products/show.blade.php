<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 30px;
    }

    .container {
        max-width: 600px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border: 1px solid #ddd;
    }

    .detail-row {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .detail-label {
        width: 120px;
        flex-shrink: 0;
        font-weight: bold;
    }

    .detail-value {
        flex: 1;
    }

    .form-actions {
        margin-top: 25px;
    }

    .form-actions a {
        margin-right: 10px;
        padding: 6px 12px;
    }
</style>

<div class="container">

    <h1>商品情報詳細</h1>

    <div class="detail-row">
        <span class="detail-label">ID</span>
        <span class="detail-value">{{ $product->id }}</span>
    </div>

    <div class="detail-row">
        <span class="detail-label">商品画像</span>
        <span class="detail-value">
            @if ($product->img_path)
                <img
                    src="{{ asset('storage/' . $product->img_path) }}"
                    alt="商品画像"
                    width="150"
                >
            @else
                画像なし
            @endif
        </span>
    </div>

    <div class="detail-row">
        <span class="detail-label">商品名</span>
        <span class="detail-value">{{ $product->product_name }}</span>
    </div>

    <div class="detail-row">
        <span class="detail-label">メーカー</span>
        <span class="detail-value">{{ $product->company->company_name ?? '' }}</span>
    </div>

    <div class="detail-row">
        <span class="detail-label">価格</span>
        <span class="detail-value">{{ $product->price }}</span>
    </div>

    <div class="detail-row">
        <span class="detail-label">在庫数</span>
        <span class="detail-value">{{ $product->stock }}</span>
    </div>

    <div class="detail-row">
        <span class="detail-label">コメント</span>
        <span class="detail-value">{{ $product->comment }}</span>
    </div>

    <div class="form-actions">
        <a href="{{ url('/products/' . $product->id . '/edit') }}">編集</a>
        <a href="{{ url('/products') }}">戻る</a>
    </div>

</div>