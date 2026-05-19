<?php

namespace App\Controllers;

use App\Models\ProductModel;

class SellerController extends BaseController
{
    protected $helpers = ['form'];

    /**
     * Guard: ensure only verified sellers can access dashboard methods.
     */
    private function guardSeller()
    {
        if (!session()->get('isSellerLoggedIn')) {
            return redirect()->to('/seller/login')->with('error', 'Please log in as a seller first.');
        }
        return null;
    }

    // ── Dashboard ──────────────────────────────────────────────────
    public function index()
    {
        $guard = $this->guardSeller();
        if ($guard !== null) return $guard;

        $userId       = session()->get('user_id');
        $productModel = new ProductModel();

        $products = $productModel->where('seller_id', $userId)->findAll();

        // Load orders that contain this seller's products
        $db     = \Config\Database::connect();
        $orders = $db->table('orders o')
                     ->select('o.order_id, o.total_amount, o.status, o.cancel_reason, o.created_at,
                               oi.product_id, oi.quantity,
                               oi.price AS price,
                               p.name AS product_name,
                               u.full_name AS buyer_name,
                               u.email AS buyer_email,
                               pr.rating AS rating')
                     ->join('order_items oi',    'oi.order_id = o.order_id', 'left')
                     ->join('products p',         'p.product_id = oi.product_id', 'left')
                     ->join('users u',            'u.user_id = o.user_id', 'left')
                     ->join('product_reviews pr', 'pr.order_id = o.order_id AND pr.product_id = oi.product_id', 'left')
                     ->where('p.seller_id', $userId)
                     ->orderBy('o.created_at', 'DESC')
                     ->get()->getResultArray();

        return view('seller/dashboard', [
            'products' => $products,
            'orders'   => $orders,
        ]);
    }

    // ── Add Product ────────────────────────────────────────────────
    public function addProduct()
    {
        $guard = $this->guardSeller();
        if ($guard !== null) return $guard;

        $userId       = session()->get('user_id');
        $productModel = new ProductModel();

        $uploadPath = ROOTPATH . 'public/uploads/products/';
        if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

        $imgFile  = $this->request->getFile('primary_img');
        $imgName  = null;
        if ($imgFile && $imgFile->isValid() && !$imgFile->hasMoved()) {
            $imgName = time() . '_' . $imgFile->getRandomName();
            $imgFile->move($uploadPath, $imgName);
        }

        $productModel->save([
            'seller_id'       => $userId,
            'name'            => $this->request->getPost('name'),
            'description'     => $this->request->getPost('description'),
            'price'           => $this->request->getPost('price'),
            'stock'           => $this->request->getPost('stock'),
            'category_id'     => $this->request->getPost('category_id') ?: null,
            'primary_img_url' => $imgName ? 'uploads/products/' . $imgName : null,
        ]);

        return redirect()->to('/seller/dashboard')->with('success', 'Product added successfully!');
    }

    // ── Delete Product ─────────────────────────────────────────────
    public function deleteProduct($productId)
    {
        $guard = $this->guardSeller();
        if ($guard !== null) return $guard;

        $userId       = session()->get('user_id');
        $productModel = new ProductModel();

        $product = $productModel->find($productId);
        if ($product && (int)$product['seller_id'] === (int)$userId) {
            $productModel->delete($productId);
            return redirect()->to('/seller/dashboard')->with('success', 'Product deleted.');
        }

        return redirect()->to('/seller/dashboard')->with('error', 'Product not found or access denied.');
    }

    // ── Update Product ─────────────────────────────────────────────
    public function updateProduct($productId)
    {
        $guard = $this->guardSeller();
        if ($guard !== null) return $guard;

        $userId       = session()->get('user_id');
        $productModel = new ProductModel();

        $product = $productModel->find($productId);
        if (!$product || (int)$product['seller_id'] !== (int)$userId) {
            return redirect()->to('/seller/dashboard')->with('error', 'Product not found or access denied.');
        }

        $uploadPath = ROOTPATH . 'public/uploads/products/';
        if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

        $imgFile = $this->request->getFile('primary_img');
        $imgName = $product['primary_img_url'];
        if ($imgFile && $imgFile->isValid() && !$imgFile->hasMoved()) {
            $newName = time() . '_' . $imgFile->getRandomName();
            $imgFile->move($uploadPath, $newName);
            $imgName = 'uploads/products/' . $newName;
        }

        $productModel->update($productId, [
            'name'            => $this->request->getPost('name'),
            'description'     => $this->request->getPost('description'),
            'price'           => $this->request->getPost('price'),
            'stock'           => $this->request->getPost('stock'),
            'category_id'     => $this->request->getPost('category_id') ?: null,
            'primary_img_url' => $imgName,
        ]);

        return redirect()->to('/seller/dashboard')->with('success', 'Product updated successfully!');
    }

    // ── Update Order Status ────────────────────────────────────────
    public function updateOrderStatus($orderId)
    {
        $guard = $this->guardSeller();
        if ($guard !== null) return $guard;

        $db     = \Config\Database::connect();
        $status = $this->request->getPost('status');

        $db->table('orders')->where('order_id', $orderId)->update(['status' => $status]);

        return redirect()->to('/seller/dashboard')->with('success', 'Order status updated.');
    }

    // ── Submit Rating ──────────────────────────────────────────────
    public function submitRating($orderId)
    {
        $guard = $this->guardSeller();
        if ($guard !== null) return $guard;

        $db     = \Config\Database::connect();
        $rating = (int) $this->request->getPost('rating');
        $review = $this->request->getPost('review');

        $db->table('order_ratings')->insert([
            'order_id'   => $orderId,
            'rating'     => $rating,
            'review'     => $review,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/seller/dashboard')->with('success', 'Rating submitted.');
    }
}