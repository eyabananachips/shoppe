<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
   public function view($id)
{
    $db = \Config\Database::connect();

    $product = $db->table('products')
        ->select('products.*, users.username as shop_display_name, users.is_verified_seller')
        ->join('users', 'users.user_id = products.seller_id', 'left')
        ->where('products.product_id', $id)
        ->get()
        ->getRowArray();

    if (!$product) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Product not found.");
    }

    $soldQuery = $db->table('order_items')
        ->selectSum('quantity', 'total_sold')
        ->join('orders', 'orders.order_id = order_items.order_id')
        ->where('order_items.product_id', $id)
        ->where('orders.status !=', 'Cancelled')
        ->get()
        ->getRowArray();

    $product['actual_sold'] = $soldQuery['total_sold'] ?? 0;

    $reviews = $db->table('product_reviews')
        ->select('product_reviews.*, users.username, users.avatar')
        ->join('users', 'users.user_id = product_reviews.user_id')
        ->where('product_id', $id)
        ->orderBy('created_at', 'DESC')
        ->get()
        ->getResultArray();

    // ─── CHECK IF THIS IS THE SELLER'S OWN PRODUCT ───
    $userId       = session()->get('user_id');
    $isOwnProduct = $userId && ($product['seller_id'] == $userId);
    // ─────────────────────────────────────────────────

    return view('product/view', [
        'product'      => $product,
        'reviews'      => $reviews,
        'isOwnProduct' => $isOwnProduct   // <── new flag
    ]);
}
}