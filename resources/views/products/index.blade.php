<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 30px;
    }

    h1 {
        margin-bottom: 25px;
    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
        background-color: white;
        padding: 25px;
        border: 1px solid #ddd;
    }

    .search-form {
        margin: 20px 0;
    }

    .search-form input,
    .search-form select {
        padding: 6px;
        margin-right: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #eeeeee;
    }

    button, .btn {
        padding: 6px 12px;
        cursor: pointer;
    }
</style>

<div class="container">

<h1>商品一覧</h1>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">ログアウト</button>
</form>
<a href="{{ url('/products/create') }}" class="btn">新規登録</a>

<form action="{{ url('/products') }}" method="GET" class="search-form">

    <label for="product_name">商品名</label>
    <input
    type="text"
    name="product_name"
    id="product_name"
    value="{{ request('product_name') }}"
    >

    <label for="company_id">メーカー</label>

    <select name="company_id" id="company_id">
        <option value="">すべて</option>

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
            <th>商品名</th>
            <th>メーカー</th>
            <th>価格</th>
            <th>在庫数</th>
            <th>操作</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->company->company_name ?? '' }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    <a href="{{ url('/products/' . $product->id) }}">詳細</a>
                    <a href="{{ url('/products/' . $product->id . '/edit') }}">編集</a>
                    <form
    action="{{ url('/products/' . $product->id) }}"
    method="POST"
    style="display: inline;"
    onsubmit="return confirm('この商品を削除してもよろしいですか？');"
>
    @csrf
    @method('DELETE')

    <button type="submit">削除</button>
</form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</div>