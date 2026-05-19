<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\SellerApplicationModel;

class SellerAuthController extends BaseController
{
    protected $helpers = ['form'];

    public function login()
    {
        if ($this->request->getMethod() === 'GET' || $this->request->getMethod() === 'get') {
            return view('seller/auth/login');
        }

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('seller/auth/login', ['validation' => $this->validator]);
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $this->request->getPost('email'))->first();

        // 1. Verify Password
        if ($user && password_verify((string)$this->request->getPost('password'), $user['password_hash'])) {
            
            // 2. Security Check: Role and Verification
            if ($user['role'] === 'user/seller' && $user['is_verified_seller'] == 1) {
                $sessionData = [
                    'user_id'          => $user['user_id'],      
                    'username'         => $user['username'],
                    'role'             => $user['role'],         
                    'isLoggedIn'       => true,                  
                    'isSellerLoggedIn' => true                   
                ];
                
                $this->session->set($sessionData);
                return redirect()->to('/seller/dashboard')->with('success', 'Welcome to Seller Center!');
            } else {
                return redirect()->back()->with('error', 'This account is not a verified Seller. Please apply first.');
            }
            
        } else {
            return redirect()->back()->with('error', 'Invalid email or password.');
        }
    }

   public function apply()
{
    if ($this->request->getMethod() === 'GET' || $this->request->getMethod() === 'get') {
        return view('seller/auth/apply');
    }

    $userModel = new UserModel();
    $appModel  = new SellerApplicationModel();
    $email     = $this->request->getPost('email');
    $existingUser = $userModel->where('email', $email)->first();

    // 1. Account must exist
    if (!$existingUser) {
        return redirect()->back()->withInput()
            ->with('error', 'This email is not recognized. You must create a regular Shoppee account first.');
    }

    // 2. Email must be verified
    if (!$existingUser['is_email_verified']) {
        return redirect()->back()->withInput()
            ->with('error', 'Your email address is not verified. Please verify it before applying as a seller.');
    }

    // 3. Must not already have a pending/approved application
    $existingApp = $appModel->where('email', $email)->first();
    if ($existingApp) {
        return redirect()->back()->withInput()
            ->with('error', 'A seller application for this email already exists.');
    }

    // 4. Must not already be a verified seller
    if ($existingUser['role'] === 'user/seller' && $existingUser['is_verified_seller'] == 1) {
        return redirect()->back()->withInput()
            ->with('error', 'This account is already a verified seller. Please log in instead.');
    }

    // Handle file uploads
    $uploadPath = ROOTPATH . 'public/uploads/seller_docs/';
    if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

    $idFront      = $this->request->getFile('id_front');
    $idBack       = $this->request->getFile('id_back');
    $selfie       = $this->request->getFile('selfie_with_id');
    $gcashQr      = $this->request->getFile('gcash_qr');

    $idFrontName  = $idFront->isValid()    ? time() . '_id_front_'  . $idFront->getRandomName()  : null;
    $idBackName   = $idBack->isValid()     ? time() . '_id_back_'   . $idBack->getRandomName()   : null;
    $selfieName   = $selfie->isValid()     ? time() . '_selfie_'    . $selfie->getRandomName()   : null;
    $gcashQrName  = $gcashQr->isValid()    ? time() . '_gcash_qr_'  . $gcashQr->getRandomName()  : null;

    if ($idFrontName)  $idFront->move($uploadPath, $idFrontName);
    if ($idBackName)   $idBack->move($uploadPath, $idBackName);
    if ($selfieName)   $selfie->move($uploadPath, $selfieName);
    if ($gcashQrName)  $gcashQr->move($uploadPath, $gcashQrName);

    $appModel->save([
        'full_name'        => $this->request->getPost('fullName'),
        'shop_name'        => $this->request->getPost('shopName'),
        'email'            => $email,
        'phone'            => $this->request->getPost('phone'),
        'category'         => $this->request->getPost('category'),
        'birthday'         => $this->request->getPost('birthday'),
        'gender'           => $this->request->getPost('gender'),
        'id_type'          => $this->request->getPost('id_type'),
        'id_front'         => $idFrontName,
        'id_back'          => $idBackName,
        'selfie_with_id'   => $selfieName,
        'gcash_number'     => $this->request->getPost('gcash_number'),
        'gcash_qr'         => $gcashQrName,
        'shop_description' => $this->request->getPost('shop_description'),
        'status'           => 'pending'
    ]);

    $this->session->setFlashdata('appData', [
        'fullName' => $this->request->getPost('fullName'),
        'shopName' => $this->request->getPost('shopName'),
        'email'    => $email,
        'category' => $this->request->getPost('category')
    ]);

    return redirect()->to('/seller/applied');
}

    // ── AJAX: check email before proceeding in the apply form ──
    public function checkEmail()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405)->setJSON(['status' => 'error']);
        }

        try {
            $email = trim($this->request->getPost('email') ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Invalid email format']);
            }

            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if (!$user) {
                return $this->response->setJSON(['status' => 'not_found']);
            }

            if (empty($user['is_email_verified']) || $user['is_email_verified'] == 0) {
                return $this->response->setJSON(['status' => 'not_verified']);
            }

            if ($user['role'] === 'user/seller' && $user['is_verified_seller'] == 1) {
                return $this->response->setJSON(['status' => 'already_seller']);
            }

            $appModel    = new SellerApplicationModel();
            $existingApp = $appModel->where('email', $email)->first();
            if ($existingApp) {
                return $this->response->setJSON(['status' => 'already_seller']);
            }

            return $this->response->setJSON(['status' => 'ok']);

        } catch (\Throwable $e) {
            log_message('error', 'checkEmail error: ' . $e->getMessage());
            return $this->response->setJSON(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }
    public function applied()
{
    $appData = $this->session->getFlashdata('appData');

    if (!$appData) {
        return redirect()->to('/seller/apply');
    }

    return view('seller/auth/applied', ['appData' => $appData]);
}

    public function logout()
{
    $this->session->destroy(); // Wipe everything
    return redirect()->to('/seller/login');
}
}