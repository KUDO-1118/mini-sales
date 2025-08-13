<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $kw = $request->query('q');
        $customers = Customer::query()
            ->search($kw)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers','kw'));
    }

    public function create()
    {
        return view('customers.create', ['customer' => new Customer()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required','string','max:255'],
            'email' => ['nullable','email','max:255','unique:customers,email'],
            'phone' => ['nullable','string','max:50'],
            'note'  => ['nullable','string'],
        ]);

        Customer::create($data);

        return redirect()->route('customers.index')
            ->with('status', '顧客を登録しました。');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'  => ['required','string','max:255'],
            'email' => ['nullable','email','max:255','unique:customers,email,'.$customer->id],
            'phone' => ['nullable','string','max:50'],
            'note'  => ['nullable','string'],
        ]);

        $customer->update($data);

        return redirect()->route('customers.index')
            ->with('status', '顧客を更新しました。');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')
            ->with('status', '顧客を削除しました。');
    }
}
