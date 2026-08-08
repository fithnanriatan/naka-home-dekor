<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\Models\User;
use App\Services\UserAccountService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('customer')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $projects = $query->paginate(15)->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $customers = User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get();

        return view('admin.projects.create', compact('customers'));
    }

    public function store(StoreProjectRequest $request, UserAccountService $accountService)
    {
        $validated = $request->validated();
        $newCustomerCredentials = null;

        $project = DB::transaction(function () use ($validated, $accountService, &$newCustomerCredentials) {
            if ($validated['customer_mode'] === 'existing') {
                $customer = User::where('role', User::ROLE_CUSTOMER)->findOrFail($validated['customer_id']);
            } else {
                [$customer, $plainPassword] = $accountService->findOrCreateByPhone(
                    $validated['customer_name'],
                    $validated['customer_phone'],
                    $validated['customer_email'] ?? null
                );

                // $plainPassword null berarti customer dengan nomor telepon ini sudah ada sebelumnya.
                if ($plainPassword !== null) {
                    $newCustomerCredentials = [
                        'name' => $customer->name,
                        'username' => $customer->username,
                        'password' => $plainPassword,
                        'phone' => $customer->phone,
                    ];
                }
            }

            $project = Project::create([
                'customer_id' => $customer->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'address' => $validated['address'] ?? null,
                'start_date' => $validated['start_date'] ?? null,
                'target_date' => $validated['target_date'] ?? null,
            ]);

            foreach ($validated['items'] as $index => $item) {
                $project->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'unit_price' => $item['unit_price'],
                    'amount' => round($item['quantity'] * $item['unit_price'], 2),
                    'order_number' => $index,
                ]);
            }

            $project->recalculateTotalAmount();

            return $project;
        });

        if ($newCustomerCredentials) {
            session()->flash('new_customer_credentials', $newCustomerCredentials);
        }

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Proyek berhasil dibuat.');
    }

    public function show(Project $project)
    {
        $project->load([
            'customer',
            'items',
            'payments',
            'versions.items',
            'versions.media',
            'versions.creator',
        ]);

        return view('admin.projects.show', compact('project'));
    }

    public function invoice(Project $project)
    {
        $project->load(['customer', 'items', 'payments']);

        $invoiceNumber = $project->created_at->format('Ymd') . '/NHD/' . str_pad($project->id, 3, '0', STR_PAD_LEFT);
        $invoiceDate   = $project->created_at->locale('id')->translatedFormat('d F Y');

        $pdf = Pdf::loadView('admin.projects.invoice', compact('project', 'invoiceNumber', 'invoiceDate'))
            ->setPaper('a4', 'portrait');

        $filename = 'invoice-' . str_replace(['/', ' '], ['-', '_'], $invoiceNumber) . '.pdf';

        return $pdf->download($filename);
    }

    public function markAsCompleted(Project $project)
    {
        $project->update(['status' => Project::STATUS_COMPLETED]);

        return back()->with('success', 'Status proyek berhasil diubah menjadi Selesai.');
    }
}
