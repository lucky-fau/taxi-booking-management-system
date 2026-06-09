<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        $password = Str::random(10);

        $user = User::create([
            'name' => $validated['full_name'],
            'username' => 'CUS' . strtoupper(Str::random(6)),
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'password' => bcrypt($password),
            'role' => 'customer',
        ]);

        Customer::create([
            'user_id' => $user->id,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? 'Kigali',
        ]);

        ActivityLog::log('Created Customer', "Created customer: {$validated['full_name']}");

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer created successfully. Login credentials: Email: ' . $validated['email'] . ', Password: ' . $password);
    }

    public function show(Customer $customer)
    {
        $customer->load(['user', 'rides' => function ($query) {
            $query->with('driver')->latest()->take(20);
        }]);

        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        $customer->update($validated);

        $customer->user->update([
            'name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'] ?? null,
        ]);

        ActivityLog::log('Updated Customer', "Updated customer: {$validated['full_name']}");

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $name = $customer->full_name;
        $customer->user->delete();
        $customer->delete();

        ActivityLog::log('Deleted Customer', "Deleted customer: {$name}");

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        $customers = Customer::with('user')
            ->where('full_name', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.customers.index', compact('customers'));
    }
}
