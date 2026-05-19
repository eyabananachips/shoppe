<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class CartController extends BaseController
{
    // This is the method the 404 error is looking for
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        // Fetch items with product details
        $data['cart_items'] = $db->table('cart')
            ->select('cart.quantity, products.*')
            ->join('products', 'products.product_id = cart.product_id')
            ->where('cart.user_id', $userId)
            ->get()
            ->getResultArray();

        // Calculate Total
        $data['total_amount'] = 0;
        foreach ($data['cart_items'] as $item) {
            $data['total_amount'] += ($item['price'] * $item['quantity']);
        }

        // Check if user has a delivery address
        $data['has_address'] = $db->table('user_addresses')->where('user_id', $userId)->countAllResults() > 0;

        return view('cart/index', $data);
    }

    public function update()
    {
        $json   = $this->request->getJSON();
        $userId = session()->get('user_id');
        $db     = \Config\Database::connect();

        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Not logged in']);
        }

        $db->table('cart')
           ->where('user_id', $userId)
           ->where('product_id', $json->product_id)
           ->update(['quantity' => (int)$json->quantity]);

        return $this->response->setJSON(['status' => 'success']);
    }

    // API method for AJAX updates
   public function add()
{
    $json   = $this->request->getJSON();
    $userId = session()->get('user_id');
    $db     = \Config\Database::connect();

    // ─── BLOCK SELLER FROM BUYING OWN PRODUCT ───
    $product = $db->table('products')
        ->select('seller_id')
        ->where('product_id', $json->product_id)
        ->get()
        ->getRowArray();

    if ($product && $product['seller_id'] == $userId) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'You cannot add your own product to your cart.'
        ]);
    }
    // ────────────────────────────────────────────

    // Check if this product is already in the cart
    $existing = $db->table('cart')
        ->where('user_id', $userId)
        ->where('product_id', $json->product_id)
        ->get()
        ->getRowArray();

    if ($existing) {
        // Product already in cart — just increase the quantity
        $db->table('cart')
           ->where('user_id', $userId)
           ->where('product_id', $json->product_id)
           ->update(['quantity' => $existing['quantity'] + (int)$json->quantity]);
    } else {
        // New product — insert a fresh row
        $db->table('cart')->insert([
            'user_id'    => $userId,
            'product_id' => $json->product_id,
            'quantity'   => (int)$json->quantity
        ]);
    }

    $count = $db->table('cart')->where('user_id', $userId)->countAllResults();
    return $this->response->setJSON(['status' => 'success', 'cart_count' => $count]);
}
    public function delete($id)
{
    $db = \Config\Database::connect();
    $userId = session()->get('user_id');

    if (!$userId) {
        return redirect()->to('/login');
    }

    // Cast $id to int to ensure correct type matching
    $db->table('cart')
       ->where('user_id', (int) $userId)
       ->where('product_id', (int) $id)
       ->delete();

    return redirect()->to('/cart');
}
    public function checkout()
{
    $db = \Config\Database::connect();
    $userId = session()->get('user_id');
    
    // 1. Fetch current cart items
    $cartItems = $db->table('cart')
        ->join('products', 'products.product_id = cart.product_id')
        ->where('user_id', $userId)
        ->get()->getResultArray();

    if (empty($cartItems)) return redirect()->back();

    // 2. Calculate Total
    $total = 0;
    foreach($cartItems as $item) { $total += ($item['price'] * $item['quantity']); }

    // 3. Start Transaction (Ensures both tables save or none do)
    $db->transStart();

    // Insert into 'orders'
    $db->table('orders')->insert([
        'user_id' => $userId,
        'total_amount' => $total,
        'status' => 'Pending'
    ]);
    $orderId = $db->insertID();

    // Insert each item into 'order_items'
    foreach ($cartItems as $item) {
        $db->table('order_items')->insert([
            'order_id'   => $orderId,
            'product_id' => $item['product_id'],
            'quantity'   => $item['quantity'],
            'price'      => $item['price']
        ]);
        
        // Optional: Reduce product stock
        $db->table('products')
           ->where('product_id', $item['product_id'])
           ->set('stock', 'stock - ' . $item['quantity'], false)
           ->update();
    }

    // 4. Clear the cart
    $db->table('cart')->where('user_id', $userId)->delete();

    $db->transComplete();

    return $this->response->setJSON(['status' => 'success', 'order_id' => $orderId]);
}
public function processCheckout()
{
    $db = \Config\Database::connect();
    $userId = session()->get('user_id');

    // ─── CHECK 1: EMAIL VERIFICATION ───
    $user = $db->table('users')->select('is_email_verified')->where('user_id', $userId)->get()->getRowArray();
    
    if (!$user || $user['is_email_verified'] == 0) {
        return $this->response->setJSON([
            'status' => 'error', 
            'message' => 'Unverified Account! Please go to your Account > Privacy Settings to verify your email before placing an order.'
        ]);
    }

    // ─── CHECK 2: DELIVERY ADDRESS ───
    $hasAddress = $db->table('user_addresses')->where('user_id', $userId)->countAllResults();

    if ($hasAddress === 0) {
        return $this->response->setJSON([
            'status'   => 'error',
            'message'  => 'No delivery address found! Please add a delivery address in your Account > My Addresses before placing an order.',
            'redirect' => base_url('/account')
        ]);
    }
    // ──────────────────────────────────

    // 1. Fetch current cart items to calculate the real total
    $cartItems = $db->table('cart')
        ->select('cart.quantity, products.product_id, products.price, products.stock')
        ->join('products', 'products.product_id = cart.product_id')
        ->where('cart.user_id', $userId)
        ->get()->getResultArray();

    if (empty($cartItems)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Cart is empty.']);
    }

    $totalAmount = 0;
    foreach ($cartItems as $item) {
        $totalAmount += ($item['price'] * $item['quantity']);
    }

    // 2. Start a Database Transaction
    $db->transStart();

    // Insert into 'orders' table
    $db->table('orders')->insert([
        'user_id'      => $userId,
        'total_amount' => $totalAmount,
        'status'       => 'Pending',
        'created_at'   => date('Y-m-d H:i:s')
    ]);
    
    $orderId = $db->insertID();

    // Insert into 'order_items' table and update stock
    foreach ($cartItems as $item) {
        $db->table('order_items')->insert([
            'order_id'   => $orderId,
            'product_id' => $item['product_id'],
            'quantity'   => $item['quantity'],
            'price'      => $item['price']
        ]);

        // Reduce stock in products table
        $db->table('products')
            ->where('product_id', $item['product_id'])
            ->set('stock', 'stock - ' . (int)$item['quantity'], false)
            ->update();
    }

    // 3. Clear the user's cart after successful order
    $db->table('cart')->where('user_id', $userId)->delete();

    $db->transComplete();

    if ($db->transStatus() === false) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Database transaction failed.']);
    }

    return $this->response->setJSON([
        'status'   => 'success', 
        'order_id' => $orderId
    ]);
}
}