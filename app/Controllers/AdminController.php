<?php

namespace App\Controllers;

use App\Models\SellerApplicationModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    // Ensure only Admins can access these pages
    private function checkAdmin() {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            header('Location: ' . base_url('/login'));
            exit;
        }
    }

    public function dashboard()
    {
        $this->checkAdmin();
        $appModel = new SellerApplicationModel();
        
        // Fetch only pending applications
        $data['applications'] = $appModel->where('status', 'pending')->orderBy('created_at', 'DESC')->findAll();
        
        return view('admin/dashboard', $data);
    }

    public function approveApplication($id)
    {
        $this->checkAdmin();
        $appModel = new SellerApplicationModel();
        $userModel = new UserModel();

        $application = $appModel->find($id);

        if ($application) {
            // 1. Update Application Status
            $appModel->update($id, ['status' => 'approved']);

            // 2. Find the user by email and upgrade them!
            $user = $userModel->where('email', $application['email'])->first();
            
            if ($user) {
                $userModel->update($user['user_id'], [
                    'role' => 'user/seller',
                    'is_verified_seller' => 1
                ]);
            } else {
                // If they applied but haven't registered a normal account yet, 
                // create an account for them with a default password 'shoppee123'
                $userModel->save([
                    'username' => strtolower(str_replace(' ', '', $application['full_name'])),
                    'email' => $application['email'],
                    'password_hash' => password_hash('shoppee123', PASSWORD_DEFAULT),
                    'role' => 'user/seller',
                    'is_verified_seller' => 1
                ]);
            }
        }

        return redirect()->to('/admin/dashboard')->with('success', 'Application Approved! User is now a Verified Seller.');
    }

    public function rejectApplication($id)
    {
        $this->checkAdmin();
        $appModel = new SellerApplicationModel();
        $appModel->update($id, ['status' => 'rejected']);

        return redirect()->to('/admin/dashboard')->with('error', 'Application Rejected.');
    }
}