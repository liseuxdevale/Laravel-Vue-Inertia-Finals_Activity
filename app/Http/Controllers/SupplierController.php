<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SupplierController extends Controller
{
    /**
     * GET /suppliers
     */
    public function index(Request $request): Response
    {
        $query = Supplier::withCount('products');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('city', 'LIKE', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Suppliers/Index', [
            'suppliers' => $query->orderBy('name')
                                 ->paginate(10)
                                 ->withQueryString(),
            'filters'   => $request->only(['search', 'status']),
        ]);
    }

    /**
     * GET /suppliers/create
     */
    public function create(): Response
    {
        return Inertia::render('Suppliers/Create');
    }

    /**
     * POST /suppliers
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:suppliers,email',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
            'city'           => 'nullable|string|max:100',
            'country'        => 'nullable|string|max:100',
            'contact_person' => 'nullable|string|max:255',
            'status'         => ['required', Rule::in(['active', 'inactive'])],
            'notes'          => 'nullable|string',
        ]);

        $supplier = Supplier::create($validated);

        return redirect()->route('suppliers.index')
                         ->with('success', "Supplier '{$supplier->name}' created.");
    }

    /**
     * GET /suppliers/{supplier}
     */
    public function show(Supplier $supplier): Response
    {
        $supplier->loadCount('products');
        $supplier->load(['products' => fn($q) => $q->with('inventory')->latest()->take(10)]);

        return Inertia::render('Suppliers/Show', ['supplier' => $supplier]);
    }

    /**
     * GET /suppliers/{supplier}/edit
     */
    public function edit(Supplier $supplier): Response
    {
        return Inertia::render('Suppliers/Edit', ['supplier' => $supplier]);
    }

    /**
     * PUT /suppliers/{supplier}
     */
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => ['required', 'email', Rule::unique('suppliers', 'email')->ignore($supplier->id)],
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
            'city'           => 'nullable|string|max:100',
            'country'        => 'nullable|string|max:100',
            'contact_person' => 'nullable|string|max:255',
            'status'         => ['required', Rule::in(['active', 'inactive'])],
            'notes'          => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
                         ->with('success', "Supplier '{$supplier->name}' updated.");
    }

    /**
     * DELETE /suppliers/{supplier}
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $name = $supplier->name;
        $supplier->delete();

        return redirect()->route('suppliers.index')
                         ->with('success', "Supplier '{$name}' deleted.");
    }
}
