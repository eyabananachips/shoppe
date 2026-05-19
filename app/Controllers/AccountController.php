<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AddressModel;

class AccountController extends BaseController
{
    protected $helpers = ['form'];

    public function index()
    {
        // 1. Check Login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in to view your account.');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        // 2. Fetch User Profile
        $userModel = new UserModel();
        $data['user'] = $userModel->find($userId);

        // 3. Fetch Orders for the "My Purchases" Tab
        $orders = $db->table('orders')
            ->select('orders.*, order_items.product_id, order_items.price, products.name, products.primary_img_url')
            ->join('order_items', 'order_items.order_id = orders.order_id')
            ->join('products', 'products.product_id = order_items.product_id')
            ->where('orders.user_id', $userId)
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResultArray();

        // 4. Fetch existing reviews by this user to prevent double-rating
        $existingReviews = $db->table('product_reviews')
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();
            
        // Create an easy lookup array: "orderID_productID"
        $reviewedItems = [];
        foreach($existingReviews as $rev) {
            $reviewedItems[$rev['order_id'] . '_' . $rev['product_id']] = true;
        }

        // 5. Group by Order ID and attach the "has_reviewed" flag
        $data['purchase_groups'] = [];
        foreach ($orders as $item) {
            $data['purchase_groups'][$item['order_id']]['info'] = [
                'status'        => $item['status'],
                'date'          => $item['created_at'],
                'total'         => $item['total_amount'],
                'cancel_reason' => $item['cancel_reason'] ?? '',
            ];
            
            // Flag if this specific item in this specific order is already reviewed
            $item['has_reviewed'] = isset($reviewedItems[$item['order_id'] . '_' . $item['product_id']]);
            
            $data['purchase_groups'][$item['order_id']]['items'][] = $item;
        }

        // 6. Return the full dashboard view
        return view('account/index', $data);
    }

    public function updateProfile()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $userModel = new UserModel();
        $userId = session()->get('user_id');
        $user = $userModel->find($userId);

        $rules = [
            'username'  => "required|min_length[3]|is_unique[users.username,user_id,{$userId}]",
            'full_name' => "required",
            'email'     => "required|valid_email|is_unique[users.email,user_id,{$userId}]",
            'avatar'    => 'permit_empty|is_image[avatar]|max_size[avatar,2048]|mime_in[avatar,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $day = $this->request->getPost('dobDay');
        $month = $this->request->getPost('dobMonth');
        $year = $this->request->getPost('dobYear');
        
        $birthDate = null;
        if ($day && $month && $year) {
            $birthDate = "$year-$month-$day";
        }

        $newEmail     = $this->request->getPost('email');
        $emailChanged = ($newEmail !== $user['email']);

        $data = [
            'username'   => $this->request->getPost('username'),
            'full_name'  => $this->request->getPost('full_name'),
            'email'      => $newEmail,
            'phone'      => $this->request->getPost('phone'),
            'gender'     => $this->request->getPost('gender'),
            'birth_date' => $birthDate,
        ];

        // If the email changed, the new address must be re-verified
        if ($emailChanged) {
            $data['is_email_verified']  = 0;
            $data['verification_token'] = null; // invalidate any existing token
        }

        $img = $this->request->getFile('avatar');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            if (!empty($user['avatar']) && $user['avatar'] !== 'default_avatar.jpg') {
                $oldPath = FCPATH . 'uploads/avatars/' . $user['avatar'];
                if (file_exists($oldPath)) @unlink($oldPath);
            }
            $newName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/avatars', $newName);
            $data['avatar'] = $newName;
        }

        $userModel->update($userId, $data);
        session()->set('username', $data['username']);

        $message = 'Profile updated successfully!';
        if ($emailChanged) {
            $message .= ' Please verify your new email address.';
        }

        return redirect()->back()->with('success', $message);
    }

    public function addAddress()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $addressModel = new \App\Models\AddressModel();
        $userId = session()->get('user_id');

        $addressModel->save([
            'user_id'        => $userId,
            'delivery_name'  => $this->request->getPost('delivery_name'),
            'delivery_phone' => $this->request->getPost('delivery_phone'),
            'street'         => $this->request->getPost('street'),
            'city_prov'      => $this->request->getPost('city_prov'),
            'label'          => 'Other',
            'is_default'     => ($addressModel->where('user_id', $userId)->countAllResults() === 0) ? 1 : 0
        ]);

        return redirect()->back()->with('success', 'Address added successfully!');
    }

    public function updateAddress($id)
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $addressModel = new \App\Models\AddressModel();
        $data = [
            'delivery_name'  => $this->request->getPost('delivery_name'),
            'delivery_phone' => $this->request->getPost('delivery_phone'),
            'street'         => $this->request->getPost('street'),
            'city_prov'      => $this->request->getPost('city_prov'),
        ];

        $addressModel->update($id, $data);
        return redirect()->back()->with('success', 'Address updated successfully!');
    }

    public function submitReview() 
    {
        $db      = \Config\Database::connect();
        $userId  = session()->get('user_id');
        $prodId  = $this->request->getPost('product_id');
        $orderId = $this->request->getPost('order_id');
        $rating  = (int) $this->request->getPost('rating');
        $comment = $this->request->getPost('comment');

        // ── SECURITY: Verify the order belongs to this user AND is Delivered ──
        $order = $db->table('orders')
            ->where(['order_id' => $orderId, 'user_id' => $userId, 'status' => 'Delivered'])
            ->get()->getRowArray();

        if (!$order) {
            return redirect()->back()->with('error', 'Invalid order or order has not been delivered yet.');
        }

        // ── SECURITY: Verify the product is part of this order ──
        $orderItem = $db->table('order_items')
            ->where(['order_id' => $orderId, 'product_id' => $prodId])
            ->get()->getRowArray();

        if (!$orderItem) {
            return redirect()->back()->with('error', 'This product is not part of the specified order.');
        }

        // ── SECURITY: Prevent duplicate reviews ──
        $alreadyReviewed = $db->table('product_reviews')
            ->where(['user_id' => $userId, 'order_id' => $orderId, 'product_id' => $prodId])
            ->countAllResults();

        if ($alreadyReviewed > 0) {
            return redirect()->back()->with('error', 'You have already rated this product!');
        }

        // ── SECURITY: 5-star reviews require photo/video proof ──
        $mediaFiles  = $this->request->getFiles();
        $uploadedMedia = [];

        if (!empty($mediaFiles['review_media'])) {
            $files = is_array($mediaFiles['review_media']) ? $mediaFiles['review_media'] : [$mediaFiles['review_media']];

            // Filter out empty file inputs (browser sends empty file when no file selected)
            $validFiles = array_filter($files, fn($f) => $f->isValid() && !$f->hasMoved());

            if ($rating === 5 && count($validFiles) === 0) {
                return redirect()->back()->with('error', '5-star reviews require at least one photo or video as proof.');
            }

            foreach ($validFiles as $file) {
                $allowedMime = ['image/jpeg','image/png','image/gif','image/webp','video/mp4','video/quicktime','video/webm'];
                if (!in_array($file->getMimeType(), $allowedMime)) {
                    return redirect()->back()->with('error', 'Invalid file type. Only images and videos are allowed.');
                }
                if ($file->getSize() > 10 * 1024 * 1024) { // 10 MB max
                    return redirect()->back()->with('error', 'Each file must be under 10MB.');
                }
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/reviews/', $newName);
                $uploadedMedia[] = $newName;
            }
        } elseif ($rating === 5) {
            return redirect()->back()->with('error', '5-star reviews require at least one photo or video as proof.');
        }

        // ── Insert the verified review ──
        $db->table('product_reviews')->insert([
            'user_id'    => $userId,
            'product_id' => $prodId,
            'order_id'   => $orderId,
            'rating'     => $rating,
            'comment'    => $comment,
            'media_files' => !empty($uploadedMedia) ? json_encode($uploadedMedia) : null,
        ]);

        // ── Recalculate average and update products table ──
        $avg = $db->table('product_reviews')
                  ->where('product_id', $prodId)
                  ->selectAvg('rating')
                  ->get()->getRow()->rating;

        $db->table('products')
           ->where('product_id', $prodId)
           ->update(['ratings' => $avg]);

        return redirect()->back()->with('success', 'Thank you for your verified review!');
    }

    // ─── EMAIL VERIFICATION FLOW ───

    public function verifyEmail()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        $username = session()->get('username');
        
        // 1. Generate a secure, unique random token
        $token = bin2hex(random_bytes(32));
        
        // 2. Save the token to the database for this specific user
        $db->table('users')->where('user_id', $userId)->update([
            'verification_token' => $token
        ]);
        
        // 3. Create the secure link with the username and token
        $verifyLink = base_url('/account/verify-process?username=' . urlencode($username) . '&token=' . $token);
        
        // 4. Simulate the user clicking the email link
        return redirect()->to($verifyLink)->with('success', 'Simulation: Secure link generated and saved to DB!');
    }

    public function verifyEmailLink()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');
        
        $userModel = new \App\Models\UserModel();
        $data['user'] = $userModel->find(session()->get('user_id'));
        
        // Grab the token from the URL so we can put it in the hidden form
        $data['token'] = $this->request->getGet('token');
        
        return view('account/verify_email', $data);
    }

    public function processVerification()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        
        $password = $this->request->getPost('password');
        $terms = $this->request->getPost('terms');
        $token = $this->request->getPost('token');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        if ($user['is_email_verified'] == 1) {
            return redirect()->to('/account')->with('error', 'Account is already verified.');
        }

        if (!$terms) return redirect()->back()->with('error', 'You must accept the Terms and Conditions.');

        // Verify password
        if (!password_verify((string)$password, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Incorrect password.');
        }

        // Verify the token matches the database!
        if (empty($user['verification_token']) || $user['verification_token'] !== $token) {
            return redirect()->to('/account')->with('error', 'Invalid or expired verification link. Please request a new one.');
        }

        // Success! Set verified to 1 and clear the token so it can't be reused
        $db->table('users')->where('user_id', $userId)->update([
            'is_email_verified' => 1,
            'verification_token' => null
        ]);

        return redirect()->to('/account')->with('success', 'Email verified successfully! You can now place orders. 🎉');
    }

    // ─── CHANGE PASSWORD ───

    public function changePassword()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $userId    = session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        $currentPassword = $this->request->getPost('current_password');
        $newPassword     = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // 1. Verify current password
        if (!password_verify((string)$currentPassword, $user['password_hash'])) {
            return redirect()->to('/account?tab=password')->with('pw_error', 'Current password is incorrect.');
        }

        // 2. Check new password length
        if (strlen($newPassword) < 8) {
            return redirect()->to('/account?tab=password')->with('pw_error', 'New password must be at least 8 characters.');
        }

        // 3. Confirm passwords match
        if ($newPassword !== $confirmPassword) {
            return redirect()->to('/account?tab=password')->with('pw_error', 'New passwords do not match.');
        }

        // 4. Prevent reusing the same password
        if (password_verify((string)$newPassword, $user['password_hash'])) {
            return redirect()->to('/account?tab=password')->with('pw_error', 'New password must be different from your current password.');
        }

        // 5. Update the password
        $userModel->update($userId, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/account?tab=password')->with('pw_success', 'Password changed successfully!');
    }

    // ─── DELETE ACCOUNT FLOW ───
    
    public function deleteAccount()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        try {
            // Delete the user from the database. 
            $db->table('users')->where('user_id', $userId)->delete();
            
            // Destroy the session and log them out
            session()->destroy();
            
            return redirect()->to('/login')->with('success', 'Your account has been permanently deleted.');
            
        } catch (\Exception $e) {
            // Catches error if they have pending orders that prevent deletion
            return redirect()->back()->with('error', 'Cannot delete account right now. You may have pending orders that need to be completed first.');
        }
    }

    // ─── CANCEL ORDER ───

    public function cancelOrder()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please log in first.']);
        }

        $db      = \Config\Database::connect();
        $userId  = session()->get('user_id');
        $json    = $this->request->getJSON();
        $orderId = (int)($json->order_id ?? 0);
        $reason  = trim($json->reason ?? '');

        if (!$orderId || !$reason) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing order ID or reason.']);
        }

        // Verify order belongs to this user
        $order = $db->table('orders')
                    ->where('order_id', $orderId)
                    ->where('user_id',  $userId)
                    ->get()->getRowArray();

        if (!$order) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Order not found.']);
        }

        // Only Pending or Processing orders can be cancelled
        if (!in_array($order['status'], ['Pending', 'Processing'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Cannot cancel — order is already ' . $order['status'] . '.',
            ]);
        }

        // Update status and store the cancellation reason
        $db->table('orders')
           ->where('order_id', $orderId)
           ->update(['status' => 'Cancelled', 'cancel_reason' => $reason]);

        // Restore stock for each cancelled item
        $items = $db->table('order_items')->where('order_id', $orderId)->get()->getResultArray();
        foreach ($items as $item) {
            $db->table('products')
               ->where('product_id', $item['product_id'])
               ->set('stock', 'stock + ' . (int)$item['quantity'], false)
               ->update();
        }

        return $this->response->setJSON(['status' => 'success']);
    }
}