<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Company;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with('company');

    if ($request->filled('product_name')) {
        $query->where('product_name', 'like', '%' . $request->product_name . '%');
    }

    if ($request->filled('company_id')) {
    $query->where('company_id', $request->company_id);
}

    $products = $query->get();
    $companies = Company::all();

    return view('products.index', compact('products', 'companies'));
}
public function create()
{
    $companies = Company::all();

    return view('products.create', compact('companies'));

}

public function store(Request $request)
{
    // 入力内容をチェック
    $request->validate([
        'product_name' => 'required',
        'company_id' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'comment' => 'nullable',
        'img_path' => 'nullable|image',
    ]);

    // 商品情報を作成
    $product = new Product();

    $product->product_name = $request->product_name;
    $product->company_id = $request->company_id;
    $product->price = $request->price;
    $product->stock = $request->stock;
    $product->comment = $request->comment;

    // 画像が選択されている場合は保存
    if ($request->hasFile('img_path')) {
        $imagePath = $request->file('img_path')->store('products', 'public');
        $product->img_path = $imagePath;
    }

    // データベースに保存
    $product->save();

    return redirect('/products');
}

public function show($id)
{
    $product = Product::with('company')->findOrFail($id);

    return view('products.show', compact('product'));
}

public function edit($id)
{
    $product = Product::findOrFail($id);

    $companies = Company::all();

    return view('products.edit', compact('product', 'companies'));
}

public function update(Request $request, $id)
{
    // 入力内容をチェック
    $request->validate([
        'product_name' => 'required',
        'company_id' => 'required|exists:companies,id',
        'price' => 'required|integer|min:0',
        'stock' => 'required|integer|min:0',
        'comment' => 'nullable',
        'img_path' => 'nullable|image',
    ]);

    // 更新対象の商品を取得
    $product = Product::findOrFail($id);

    // 入力内容を商品情報に反映
    $product->product_name = $request->product_name;
    $product->company_id = $request->company_id;
    $product->price = $request->price;
    $product->stock = $request->stock;
    $product->comment = $request->comment;

    // 新しい画像が選択されている場合
    if ($request->hasFile('img_path')) {
        $imagePath = $request->file('img_path')->store('products', 'public');
        $product->img_path = $imagePath;
    }

    // データベースを更新
    $product->save();

    // 更新後の商品詳細画面へ移動
    return redirect('/products/' . $product->id);
}

public function destroy($id)
{
    // 削除する商品を取得
    $product = Product::findOrFail($id);

    // 商品を削除
    $product->delete();

    // 商品一覧画面へ戻る
    return redirect('/products');
}

}
