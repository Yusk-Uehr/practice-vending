<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Company;

class ProductController extends Controller
{
    // 商品一覧・検索画面
    public function index(Request $request) {
        $search = $request->validate([
            'product_name' => 'nullable|string',
            'company_id' => 'nullable|integer|exists:companies,id',
        ]);

        $product_name = $search['product_name'] ?? null;
        $company_id = $search['company_id'] ?? null;

        $product_model = new Product();
        $products = $product_model->getProducts($product_name, $company_id);

        $company_model = new Company();
        $companies = $company_model->getCompanies();

        return view('products.index', compact('products', 'companies'));
    }

    // 商品新規登録画面
    public function create() {
        $company_model = new Company();
        $companies = $company_model->getCompanies();

        return view('products.create', compact('companies'));
    }

    // 商品登録処理
    public function store(Request $request) {
        $data = $request->validate([
            'product_name' => 'required',
            'company_id' => 'required|exists:companies,id',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'comment' => 'nullable',
            'img_path' => 'nullable|image',
        ]);

        if ($request->hasFile('img_path')) {
            $data['img_path'] = $request->file('img_path')->store('products', 'public');
        }

        $product_model = new Product();
        $product_model->createProduct($data);

        return redirect('/products/create');
    }

    // 商品詳細画面
    public function show($id) {
        $product_model = new Product();
        $product = $product_model->getProduct($id);

        return view('products.show', compact('product'));
    }

    // 商品編集画面
    public function edit($id) {
        $product_model = new Product();
        $product = $product_model->getProduct($id);

        $company_model = new Company();
        $companies = $company_model->getCompanies();

        return view('products.edit', compact('product', 'companies'));
    }

    // 商品更新処理
    public function update(Request $request, $id) {
        $data = $request->validate([
            'product_name' => 'required',
            'company_id' => 'required|exists:companies,id',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'comment' => 'nullable',
            'img_path' => 'nullable|image',
        ]);

        if ($request->hasFile('img_path')) {
            $data['img_path'] = $request->file('img_path')->store('products', 'public');
        }

        $product_model = new Product();
        $product = $product_model->updateProduct($id, $data);

        return redirect('/products/' . $product->id . '/edit');
    }

    // 商品削除処理
    public function destroy($id) {
        $product_model = new Product();
        $product_model->deleteProduct($id);

        return redirect('/products');
    }
}
