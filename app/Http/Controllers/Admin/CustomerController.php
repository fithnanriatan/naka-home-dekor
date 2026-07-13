<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Models\User;
use App\Services\UserAccountService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', User::ROLE_CUSTOMER)->withCount('projects');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(StoreCustomerRequest $request, UserAccountService $accountService)
    {
        $validated = $request->validated();

        [$customer, $plainPassword] = $accountService->createCustomerAccount(
            $validated['name'],
            $validated['phone'],
            $validated['email'] ?? null
        );

        session()->flash('new_customer_credentials', [
            'name' => $customer->name,
            'username' => $customer->username,
            'password' => $plainPassword,
            'phone' => $customer->phone,
        ]);

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', 'Akun customer berhasil dibuat.');
    }

    public function show(User $customer)
    {
        abort_unless($customer->isCustomer(), 404);

        $customer->load(['projects' => fn ($q) => $q->latest()]);

        return view('admin.customers.show', compact('customer'));
    }
}