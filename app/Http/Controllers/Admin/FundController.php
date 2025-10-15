<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fund;
use Illuminate\Http\Request;

class FundController extends Controller
{
    public function index()
    {
        $funds = Fund::orderBy('order')->get();
        return view('admin.funds.index', compact('funds'));
    }

    public function create()
    {
        return view('admin.funds.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:funds,code',
            'currency' => 'nullable|string|max:10',
            'nav_unit' => 'required|numeric|min:0',
            'total_unit' => 'required|integer|min:0',
            'aum' => 'required|numeric|min:0',
            'type' => 'required|string|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['order'] = $validated['order'] ?? 0;
        $validated['currency'] = $validated['currency'] ?? 'IDR';

        Fund::create($validated);

        return redirect()->route('admin.funds.index')
            ->with('success', 'Fund created successfully.');
    }

    public function show(string $id)
    {
        $fund = Fund::findOrFail($id);
        return view('admin.funds.show', compact('fund'));
    }

    public function edit(string $id)
    {
        $fund = Fund::findOrFail($id);
        return view('admin.funds.edit', compact('fund'));
    }

    public function update(Request $request, string $id)
    {
        $fund = Fund::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:funds,code,' . $id,
            'currency' => 'nullable|string|max:10',
            'nav_unit' => 'required|numeric|min:0',
            'total_unit' => 'required|integer|min:0',
            'aum' => 'required|numeric|min:0',
            'type' => 'required|string|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['order'] = $validated['order'] ?? $fund->order;
        $validated['currency'] = $validated['currency'] ?? $fund->currency;

        $fund->update($validated);

        return redirect()->route('admin.funds.index')
            ->with('success', 'Fund updated successfully.');
    }

    public function destroy(string $id)
    {
        $fund = Fund::findOrFail($id);
        $fund->delete();

        return redirect()->route('admin.funds.index')
            ->with('success', 'Fund deleted successfully.');
    }

    public function toggle(string $id)
    {
        $fund = Fund::findOrFail($id);
        $fund->is_active = !$fund->is_active;
        $fund->save();

        return redirect()->route('admin.funds.index')
            ->with('success', 'Fund status updated successfully.');
    }
}
