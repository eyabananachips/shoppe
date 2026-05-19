<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\API\ResponseTrait;

class ApiController extends BaseController
{
    use ResponseTrait;

    public function getProducts()
    {
        $model = new ProductModel();
        $products = $model->findAll();

        foreach ($products as &$p) {
            // Convert JSON strings from DB into arrays for React
            $p['gallery_imgs'] = json_decode($p['gallery_imgs'] ?? '[]');
            $p['colors'] = json_decode($p['colors'] ?? '[]');
            $p['sizes'] = json_decode($p['sizes'] ?? '[]');
            
            // Create a full URL for the image
            $p['image_url'] = base_url('uploads/products/' . $p['primary_img_url']);
        }

        return $this->respond($products);
    }
    public function addToCart()
{
    $db     = \Config\Database::connect();
    $json   = $this->request->getJSON();
    $userId = session()->get('user_id');

    if (!$userId) {
        return $this->respond(['status' => 'error', 'message' => 'Please log in first.'], 401);
    }

    $data = [
        'user_id'        => $userId,
        'product_id'     => $json->product_id,
        'quantity'       => $json->quantity ?? 1,
        'selected_color' => $json->color ?? null,
        'selected_size'  => $json->size ?? null
    ];

    $db->table('cart')->insert($data);
    $count = $db->table('cart')->where('user_id', session()->get('user_id'))->countAllResults();
    return $this->respond(['status' => 'success', 'cart_count' => $count]);
}
}