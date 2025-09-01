<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RateCart;
use App\Models\RateCartItem;

class RateCartController extends Controller
{
    public function index()
    {
        $rateCarts = RateCart::all();
        return view('admin.rate_carts.index', compact('rateCarts'));
    }

    public function create()
    {
        return view('admin.rate_carts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = \App\Models\RateCart::whereRaw('LOWER(name) = ?', [strtolower($value)])
                        ->exists();
                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken.');
                    }
                },
            ],
            'type' => 'required|string|max:255',
            'cod_amount' => 'required|numeric|min:0',
        ]);
        $rateCart = RateCart::create([
            'name' => $request->name,
            'type' => $request->type,
            'cod_amount' => $request->cod_amount,
            'created_by' => auth()->id(),
        ]);
        // Save RateCartItems
        $weights = $request->input('weights', []);
        $surface_rates = $request->input('surface_rates', []);
        $air_rates = $request->input('air_rates', []);
        $cod_charges = $request->input('cod_charges', []);
        $cod_percents = $request->input('cod_percents', []);
        $rto_amounts = $request->input('rto_amounts', []);
        foreach ($weights as $i => $weight) {
            RateCartItem::create([
                'rate_cart_id' => $rateCart->id,
                'weight' => $weight,
                'surface_rate' => $surface_rates[$i] ?? 0,
                'air_rate' => $air_rates[$i] ?? 0,
                'cod_charge' => $cod_charges[$i],
                'cod_percent' => $cod_percents[$i],
                'rto_amount' => $rto_amounts[$i],
            ]);
        }
        return redirect()->route('admin.rate_carts.index')->with('success', 'Rate cart created successfully.');
    }

    public function edit($id)
    {
        $rateCart = RateCart::findOrFail($id);
        $items = $rateCart->items;
        return view('admin.rate_carts.edit', compact('rateCart', 'items'));
    }

    public function update(Request $request, $id)
    {
        $rateCart = RateCart::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'cod_amount' => 'required|numeric|min:0',
        ]);
        $rateCart->update([
            'name' => $request->name,
            'type' => $request->type,
            'cod_amount' => $request->cod_amount,
        ]);
        // Delete old items
        $rateCart->items()->delete();
        // Save new RateCartItems
        $weights = $request->input('weights', []);
        $surface_rates = $request->input('surface_rates', []);
        $air_rates = $request->input('air_rates', []);
        $cod_charges = $request->input('cod_charges', []);
        $cod_percents = $request->input('cod_percents', []);
        $rto_amounts = $request->input('rto_amounts', []);
        foreach ($weights as $i => $weight) {
            RateCartItem::create([
                'rate_cart_id' => $rateCart->id,
                'weight' => $weight,
                'surface_rate' => $surface_rates[$i] ?? 0,
                'air_rate' => $air_rates[$i] ?? 0,
                'cod_charge' => $cod_charges[$i],
                'cod_percent' => $cod_percents[$i],
                'rto_amount' => $rto_amounts[$i],
            ]);
        }
        return redirect()->route('admin.rate_carts.index')->with('success', 'Rate cart updated successfully.');
    }

    public function destroy($id)
    {
        $rateCart = RateCart::findOrFail($id);
        $rateCart->delete();
        return redirect()->route('admin.rate_carts.index')->with('success', 'Rate cart deleted successfully.');
    }
} 