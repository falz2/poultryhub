<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.admin', [
            'role' => 'admin',
            'productCount' => Product::count(),
            'activeProductCount' => Product::where('status', 'active')->where('admin_approved', true)->count(),
            'inactiveProductCount' => Product::where(fn ($query) => $query->where('status', 'inactive')->orWhere('admin_approved', false))->count(),
            'farmerCount' => User::whereHas('roles', fn ($query) => $query->where('name', 'farmer'))->count(),
            'supplierCount' => User::whereHas('roles', fn ($query) => $query->where('name', 'supplier'))->count(),
            'consumerCount' => User::whereHas('roles', fn ($query) => $query->where('name', 'consumer'))->count(),
            'userCount' => User::count(),
            'orderCount' => Order::count(),
            'orders' => Order::with(['buyer', 'seller'])->latest()->limit(8)->get(),
        ]);
    }

    public function users(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['admin', 'farmer', 'supplier', 'consumer', 'student', 'lecturer'])],
        ]);

        $users = User::query()
            ->with('roles')
            ->withCount(['products', 'purchases', 'sales'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->whereHas('roles', fn ($query) => $query->where('name', $role)))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users', [
            'role' => 'admin',
            'users' => $users,
            'filters' => $filters,
        ]);
    }

    public function products(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $products = Product::query()
            ->with('seller')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhereHas('seller', fn ($query) => $query->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($filters['status'] ?? null, function ($query, $status) {
                if ($status === 'active') {
                    $query->where('status', 'active')->where('admin_approved', true);
                } else {
                    $query->where(fn ($query) => $query->where('status', 'inactive')->orWhere('admin_approved', false));
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products', [
            'role' => 'admin',
            'products' => $products,
            'filters' => $filters,
        ]);
    }

    public function updateProductStatus(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'approved' => ['required', 'boolean'],
        ]);

        $product->update(['admin_approved' => $data['approved']]);

        return to_route('admin.products')->with(
            'success',
            $data['approved'] ? 'Administrator pause removed. Seller listing status still controls visibility.' : 'Listing paused by an administrator and hidden from the marketplace.'
        );
    }
}
