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

    .form-group {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .form-group label {
        width: 120px;
        flex-shrink: 0;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 6px;
    }

    .form-actions {
        margin-top: 25px;
    }

    .form-actions button,
    .form-actions a {
        margin-right: 10px;
        padding: 6px 12px;
    }
</style>

<div class="container">

<h1>商品情報編集</h1>

<form method="POST" action="{{ url('/products/' . $product->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="product_name">商品名</label>
        <input
            type="text"
            name="product_name"
            id="product_name"
            value="{{ $product->product_name }}"
        >
    </div>

    <div class="form-group">
        <label for="company_id">メーカー</label>
        <select name="company_id" id="company_id">
            @foreach ($companies as $company)
                <option
                    value="{{ $company->id }}"
                    {{ $product->company_id == $company->id ? 'selected' : '' }}
                >
                    {{ $company->company_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="price">価格</label>
        <input
            type="number"
            name="price"
            id="price"
            value="{{ $product->price }}"
        >
    </div>

    <div class="form-group">
        <label for="stock">在庫数</label>
        <input
            type="number"
            name="stock"
            id="stock"
            value="{{ $product->stock }}"
        >
    </div>

    <div class="form-group">
        <label for="comment">コメント</label>
        <textarea name="comment" id="comment">{{ $product->comment }}</textarea>
    </div>

    <div class="form-group">
        <label for="img_path">商品画像</label>

        @if ($product->img_path)
            <div>
                <img
                    src="{{ asset('storage/' . $product->img_path) }}"
                    alt="現在の商品画像"
                    width="150"
                >
            </div>
        @endif

        <input type="file" name="img_path" id="img_path">
    </div>

    <div class="form-actions">
    <button type="submit">更新</button>
    <a href="{{ url('/products/' . $product->id) }}">戻る</a>
    </div>
</form>

</div>