<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserAccountService;

class CustomerPasswordController extends Controller
{
    public function store(User $customer, UserAccountService $accountService)
    {
        abort_unless($customer->isCustomer(), 404);

        $plainPassword = $accountService->resetPassword($customer);

        session()->flash('new_customer_credentials', [
            'name' => $customer->name,
            'username' => $customer->username,
            'password' => $plainPassword,
            'phone' => $customer->phone,
            'context' => 'reset', // beda dari 'created', jaga-jaga kalau partial alerts butuh teks berbeda
        ]);

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', 'Password customer berhasil direset.');
    }
}