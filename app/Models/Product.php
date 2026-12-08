<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // メーカーとのリレーション
    public function company() {
        return $this->belongsTo(Company::class);
    }

    // 売上情報とのリレーション
    public function sales() {
        return $this->hasMany(Sale::class);
    }

    // 商品一覧を取得・検索する
    public function getProducts($product_name = null, $company_id = null) {
        $query = self::with('company');

        if (filled($product_name)) {
            $query->where('product_name', 'like', '%' . $product_name . '%');
        }

        if (filled($company_id)) {
            $query->where('company_id', $company_id);
        }

        return $query->get();
    }

    // 指定された商品の情報を取得する
    public function getProduct($id) {
        return self::with('company')->findOrFail($id);
    }

    // 商品情報を登録する
    public function createProduct($data) {
        $product = new self();

        $product->product_name = $data['product_name'];
        $product->company_id = $data['company_id'];
        $product->price = $data['price'];
        $product->stock = $data['stock'];
        $product->comment = $data['comment'] ?? null;
        $product->img_path = $data['img_path'] ?? null;

        $product->save();

        return $product;
    }

    // 商品情報を更新する
    public function updateProduct($id, $data) {
        $product = self::findOrFail($id);

        $product->product_name = $data['product_name'];
        $product->company_id = $data['company_id'];
        $product->price = $data['price'];
        $product->stock = $data['stock'];
        $product->comment = $data['comment'] ?? null;

        if (isset($data['img_path'])) {
            $product->img_path = $data['img_path'];
        }

        $product->save();

        return $product;
    }

    // 商品情報を削除する
    public function deleteProduct($id) {
        $product = self::findOrFail($id);

        $product->delete();
    }
}
