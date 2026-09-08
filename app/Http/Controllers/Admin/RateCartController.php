<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\RateCart;
use App\Models\RateCartItems;

class RateCartController extends Controller
{
    public function index()
    {
        $rateCarts = RateCart::where('status', 1)->latest()->get();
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
                $exists = RateCart::whereRaw(
                    'LOWER(name) = ?',
                    [strtolower($value)]
                )->exists();

                if ($exists) {
                    $fail('The ' . $attribute . ' has already been taken.');
                }
            },
        ],
        'status' => 'required|boolean',
        'companies' => 'required|array',
        'companies.*.company_name' => 'required|string|max:255',
        'companies.*.rate_details' => 'nullable|array',
    ]);

    /** 1️⃣ Create Rate Cart */
    $rateCart = RateCart::create([
        'name'       => $request->name,
        'status'     => $request->status,
        // 'created_by' => auth()->id(),
    ]);

    /** 2️⃣ Store company-wise rate details */
    foreach ($request->companies as $company) {
        if (empty($company['rate_details'])) {
            continue;
        }

        $normalizedRates = [];

        foreach ($company['rate_details'] as $weight => $rates) {

            if (is_array($rates)) {
                $normalizedRates[$weight] = [
                    'within_city'  => $rates['within_city'] ?? null,
                    'within_state' => $rates['within_state'] ?? null,
                    'regional'     => $rates['regional'] ?? null,
                    'metro'        => $rates['metro'] ?? null,
                    'roi'          => $rates['roi'] ?? null,
                    'ne_jk'        => $rates['ne_jk'] ?? null,
                    'cod_charges'  => $rates['cod_charges'] ?? null,
                ];
            }
            else {
                $normalizedRates[$weight] = [
                    'within_city'  => $rates,
                    'within_state' => $rates,
                    'regional'     => $rates,
                    'metro'        => $rates,
                    'roi'          => $rates,
                    'ne_jk'        => $rates,
                    'cod_charges'  => $rates,
                ];
            }
        }

        // Sort weights numerically (0.5, 1, 2, 5, 10 ...)
        $normalizedRates = collect($normalizedRates)
            ->sortKeysUsing(fn ($a, $b) => (float)$a <=> (float)$b)
            ->toArray();

        RateCartItems::create([
            'rate_cart_id' => $rateCart->id,
            'company_name' => $company['company_name'],
            'rate_details' => $normalizedRates, // JSON cast
            'cod_disabled' => isset($company['rate_details'][array_key_first($company['rate_details'])]['cod_disabled']) ? 1 : 0,
            'rto_disabled' => isset($company['rate_details'][array_key_first($company['rate_details'])]['rto_disabled']) ? 1 : 0,
        ]);
    }

    return redirect()
        ->route('admin.rate_carts.index')
        ->with('success', 'Rate cart created successfully.');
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
            'name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($id) {
                    $exists = RateCart::whereRaw(
                        'LOWER(name) = ?',
                        [strtolower($value)]
                    )->where('id', '!=', $id)->exists();

                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken.');
                    }
                },
            ],
            'status' => 'required|boolean',
            'companies' => 'required|array',
            'companies.*.company_name' => 'required|string|max:255',
            'companies.*.rate_details' => 'nullable|array',
        ]);

        // Update rate cart
        $rateCart->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        // Delete old items
        $rateCart->items()->delete();

        // Store updated company-wise rate details
        foreach ($request->companies as $company) {
            if (empty($company['rate_details'])) {
                continue;
            }
            $normalizedRates = [];

            foreach ($company['rate_details'] as $weight => $rates) {
                if (is_array($rates)) {
                    $normalizedRates[$weight] = [
                        'within_city'  => $rates['within_city'] ?? null,
                        'within_state' => $rates['within_state'] ?? null,
                        'regional'     => $rates['regional'] ?? null,
                        'metro'        => $rates['metro'] ?? null,
                        'roi'          => $rates['roi'] ?? null,
                        'ne_jk'        => $rates['ne_jk'] ?? null,
                        'cod_charges'  => $rates['cod_charges'] ?? null,
                    ];
                }
            }

            // Sort weights numerically
            $normalizedRates = collect($normalizedRates)
                ->sortKeysUsing(fn ($a, $b) => (float)$a <=> (float)$b)
                ->toArray();

            RateCartItems::create([
                'rate_cart_id' => $rateCart->id,
                'company_name' => $company['company_name'],
                'rate_details' => $normalizedRates,
                'cod_disabled' => isset($company['rate_details'][array_key_first($company['rate_details'])]['cod_disabled']) ? 1 : 0,
                'rto_disabled' => isset($company['rate_details'][array_key_first($company['rate_details'])]['rto_disabled']) ? 1 : 0,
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

    public function compare(Request $request)
    {
        $user = auth()->user();
        if ($user->type == 1) {
            $vendor_id = $user->id;
            $vendors = \App\Models\User::where('id', $user->id)->get();
        } else {
            $vendors = \App\Models\User::where('type', 1)->where('status', 1)->get();
            $vendor_id = $request->vendor_id;
        }

        $weights = [];
        $comparisonData = [];
        $rate_cart_id = $request->rate_cart_id;

        if ($vendor_id) {
            $assignment = \App\Models\VendorRateCartAssignment::where('vendor_id', $vendor_id)->first();
            if ($assignment) {
                $rate_cart_id = $assignment->rate_cart_id;
            }
        }

        if ($rate_cart_id) {
            $rateCart = RateCart::findOrFail($rate_cart_id);
            $items = $rateCart->items;

            // Get all unique weights from all companies
            foreach ($items as $item) {
                if ($item->rate_details) {
                    $weights = array_merge($weights, array_keys($item->rate_details));
                }
            }
            $weights = array_unique($weights);
            sort($weights, SORT_NUMERIC);

            // If weight is selected, get comparison data
            if ($request->weight) {
                foreach ($items as $item) {
                    if (isset($item->rate_details[$request->weight])) {
                        $comparisonData[] = [
                            'company_name' => $item->company_name,
                            'weight' => $request->weight,
                            'rates' => $item->rate_details[$request->weight]
                        ];
                    }
                }
            }
        }

        return view('admin.rate_carts.compare', compact('vendors', 'weights', 'comparisonData', 'request', 'rate_cart_id', 'vendor_id'));
    }
}
