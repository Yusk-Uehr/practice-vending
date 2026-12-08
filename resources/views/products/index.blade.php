<link rel="stylesheet" href="{{ asset('css/products-index.css') }}">

<div class="product-list">

    <h1>商品一覧画面</h1>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">ログアウト</button>
    </form>

    <form
        action="{{ route('products.index') }}"
        method="GET"
        class="product-list__search-form"
    >
        <input
            type="text"
            name="product_name"
            id="productName"
            class="product-list__search-input"
            placeholder="検索キーワード"
            aria-label="商品名"
            value="{{ request('product_name') }}"
        >

        <select
            name="company_id"
            id="companyId"
            class="product-list__search-select"
            aria-label="メーカー名"
        >
            <option value="">メーカー名（すべて）</option>

            @foreach ($companies as $company)
                <option
                    value="{{ $company->id }}"
                    {{ request('company_id') == $company->id ? 'selected' : '' }}
                >
                    {{ $company->company_name }}
                </option>
            @endforeach
        </select>

        <button type="submit">検索</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>商品画像</th>
                <th>商品名</th>
                <th>価格</th>
                <th>在庫数</th>
                <th>メーカー名</th>
                <th>
                    <a
                        href="{{ route('products.create') }}"
                        class="product-list__button product-list__button--create"
                    >
                        新規登録
                    </a>
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>

                    <td>
                        @if ($product->img_path)
                            <img
                                src="{{ asset('storage/' . $product->img_path) }}"
                                alt="{{ $product->product_name }}"
                                class="product-list__image"
                            >
                        @else
                            画像なし
                        @endif
                    </td>

                    <td>{{ $product->product_name }}</td>
                    <td>¥{{ $product->price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->company->company_name ?? '' }}</td>

                    <td class="product-list__actions">
                        <a
                            href="{{ route('products.show', $product->id) }}"
                            class="product-list__button product-list__button--detail"
                        >
                            詳細
                        </a>

                        <form
                            action="{{ route('products.destroy', $product->id) }}"
                            method="POST"
                            class="product-list__delete-form"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="product-list__button product-list__button--delete"
                            >
                                削除
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">該当する商品がありません。</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

<script src="{{ asset('js/products-index.js') }}" defer></script>
