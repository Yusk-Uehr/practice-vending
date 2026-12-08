<link rel="stylesheet" href="{{ asset('css/products.css') }}">

<div class="product-form">

    <h1>商品新規登録</h1>

    @if ($errors->any())
        <div class="product-form__errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">

        @csrf

        <div class="product-form__group">
            <label for="productName">商品名 *</label>
            <input
                type="text"
                name="product_name"
                id="productName"
                value="{{ old('product_name') }}"
            >
        </div>

        <div class="product-form__group">
            <label for="companyId">メーカー *</label>
            <select name="company_id" id="companyId">
                <option value="">選択してください</option>

                @foreach ($companies as $company)
                    <option
                        value="{{ $company->id }}"
                        {{ old('company_id') == $company->id ? 'selected' : '' }}
                    >
                        {{ $company->company_name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="product-form__group">
            <label for="price">価格 *</label>
            <input
                type="number"
                name="price"
                id="price"
                value="{{ old('price') }}"
            >
        </div>

        <div class="product-form__group">
            <label for="stock">在庫数 *</label>
            <input
                type="number"
                name="stock"
                id="stock"
                value="{{ old('stock') }}"
            >
        </div>

        <div class="product-form__group">
            <label for="comment">コメント</label>
            <textarea name="comment" id="comment">{{ old('comment') }}</textarea>
        </div>

        <div class="product-form__group">
            <label for="imgPath">商品画像</label>
            <input type="file" name="img_path" id="imgPath">
        </div>

        <div class="product-form__actions">
            <button type="submit">登録</button>
            <a href="{{ route('products.index') }}">戻る</a>
        </div>

    </form>

</div>
