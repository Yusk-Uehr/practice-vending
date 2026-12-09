<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Company;
use App\Http\Requests\SearchProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    // 商品一覧・検索画面
    public function index(SearchProductRequest $request) {
        $search = $request->validated();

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
    public function store(StoreProductRequest $request) {
        $data = $request->validated();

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
    public function update(UpdateProductRequest $request, $id) {
        $data = $request->validated();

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
