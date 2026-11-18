<?php

namespace App\Http\Controllers\Admin;

use DataTables;
use Auth;
use App\Models\Courier;
use App\Models\PickUpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TrackingController;
use App\Exports\ShipmentSummaryExport;
use App\Http\Requests\CourierRequest;
use App\Models\CourierBillingDetail;
use App\Models\CourierProduct;
use App\Models\CourierShippingDetail;
use App\Models\courier_qc_question;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Remittance;
use App\Exports\RemittanceExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Passbook;
use App\Models\LostCourier;
use App\Models\RateCart;
use App\Models\VendorRateCartAssignment;
use App\Helpers\VendorRateHelper;
use App\Helpers\ShippingZoneHelper;
use App\Exports\OrderReportExport;

class CourierOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userType = Auth::user()->type;
        $type = $request->query('type', 'all');

        // Map type to courier_status if courier_status is not provided for UI highlighting
        if (!$request->has('courier_status')) {
            if ($request->filled('awbno')) {
                $request->merge(['courier_status' => 'all']);
            } else {
                $statusMap = [
                    'cancel' => '2',
                    'cancelled' => '2',
                    'book' => '1,3,4',
                    'pendingPickup' => '1',
                    'inTransit' => '5,6',
                    'outForDelivery' => '7',
                    'delivered' => '8',
                    'actionRequired' => '14',
                    'rto' => '9,10,11,12,13',
                    'rtoInTransit' => '10,11,12',
                    'rtoDelivered' => '13',
                    'lost' => '15',
                ];
                if (isset($statusMap[$type])) {
                    $request->merge(['courier_status' => $statusMap[$type]]);
                }
            }
        }

        if ($request->ajax()) {
            $type = $request->input('type', '');

            // Base query with subquery for grand_total
            $query = $this->getFilteredOrdersQuery($request);

            // Handle sorting

            // Handle sorting
            if ($request->has('order')) {
                $orderColumnIndex = $request->input('order.0.column');
                $orderDirection = $request->input('order.0.dir');
                $requestColumns = $request->input('columns');
                $colObj = $requestColumns[$orderColumnIndex] ?? null;
                $colKey = ($colObj['name'] && $colObj['name'] !== '') ? $colObj['name'] : ($colObj['data'] ?? 'created_at');

                $columnMap = [
                    'order_id' => 'couriers.order_id',
                    'vendor_order_no' => 'couriers.vendor_order_no',
                    'created_date' => 'couriers.created_at',
                    'products' => 'products',
                    'grand_total' => 'grand_total',
                    'customer_details' => 'billingDetail.first_name',
                    'billing_detail.address_1' => 'billingDetail.address_1',
                    'billingDetail.address_1' => 'billingDetail.address_1',
                    'weight' => 'weight',
                ];

                $column = $columnMap[$colKey] ?? 'created_at';
                $direction = in_array($orderDirection, ['asc', 'desc']) ? $orderDirection : 'desc';

                // Handle related table sorting or computed columns
                if (str_contains($column, 'billingDetail.')) {
                    $query->join('courier_billing_details', 'couriers.id', '=', 'courier_billing_details.courier_id')
                        ->orderBy('courier_billing_details.' . str_replace('billingDetail.', '', $column), $direction);
                } elseif ($column === 'grand_total') {
                    $query->orderByRaw('(COALESCE((SELECT SUM(qty * amount) FROM courier_products WHERE courier_products.courier_id = couriers.id), 0) + COALESCE(couriers.tax_amount, 0)) ' . $direction);
                } elseif ($column === 'products') {
                    // Join courier_products and sort by product name
                    $query->join('courier_products', 'couriers.id', '=', 'courier_products.courier_id')
                        ->orderBy('courier_products.name', $direction)
                        ->groupBy('couriers.id'); // Group to avoid duplicate rows
                } else {
                    $query->orderBy($column, $direction);
                }
            } else {
                $query->latest(); // Default sorting if no order is specified
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    // Global Search
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('couriers.order_id', 'like', "%{$search}%")
                              ->orWhere('couriers.shopify_id', 'like', "%{$search}%")
                              ->orWhere('couriers.spid', 'like', "%{$search}%")
                              ->orWhere('couriers.wc_id', 'like', "%{$search}%")
                              ->orWhere('couriers.awb_number', 'like', "%{$search}%")
                              ->orWhere('couriers.vendor_order_no', 'like', "%{$search}%")
                              ->orWhereHas('billingDetail', function ($q2) use ($search) {
                                  $q2->where('first_name', 'like', "%{$search}%")
                                     ->orWhere('phone', 'like', "%{$search}%");
                              })
                              ->orWhereHas('shippingDetail', function ($q3) use ($search) {
                                  $q3->where('first_name', 'like', "%{$search}%")
                                     ->orWhere('phone', 'like', "%{$search}%");
                              })
                              ->orWhereHas('products', function ($q4) use ($search) {
                                  $q4->where('name', 'like', "%{$search}%")
                                     ->orWhere('sku', 'like', "%{$search}%");
                              });
                        });
                    }

                    // Column Specific Search
                    $columns = $request->input('columns');
                    if (is_array($columns)) {
                        foreach ($columns as $column) {
                            $searchValue = $column['search']['value'] ?? null;
                            if ($searchValue && $searchValue !== '') {
                                $colName = ($column['name'] && $column['name'] !== '') ? $column['name'] : ($column['data'] ?? null);
                                Log::info('Datatable column search debug:', [
                                    'searchValue' => $searchValue,
                                    'colName' => $colName,
                                    'column' => $column
                                ]);
                                switch ($colName) {
                                    case 'channels':
                                        if ($searchValue === 'Panel') {
                                            $query->where(function($q) {
                                                $q->whereNull('channels')->orWhere('channels', '');
                                            });
                                        } else {
                                            $query->where('channels', 'like', "%{$searchValue}%");
                                        }
                                        break;
                                    case 'order_id':
                                        $query->where(function($q) use ($searchValue) {
                                            $q->where('order_id', 'like', "%{$searchValue}%")
                                              ->orWhere('shopify_id', 'like', "%{$searchValue}%")
                                              ->orWhere('spid', 'like', "%{$searchValue}%")
                                              ->orWhere('wc_id', 'like', "%{$searchValue}%")
                                              ->orWhere('awb_number', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'vendor_order_no':
                                         $query->whereHas('vendor', function($q) use ($searchValue) {
                                             $q->where('name', 'like', "%{$searchValue}%")
                                               ->orWhere('mobile_no', 'like', "%{$searchValue}%")
                                               ->orWhere('company', 'like', "%{$searchValue}%");
                                         });
                                        break;
                                    case 'products':
                                        $query->whereHas('products', function($q) use ($searchValue) {
                                            $q->where('name', 'like', "%{$searchValue}%")
                                              ->orWhere('sku', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'grand_total':
                                        $query->where(function($q) use ($searchValue) {
                                            $q->whereRaw("CAST((COALESCE((SELECT SUM(qty * amount) FROM courier_products WHERE courier_products.courier_id = couriers.id), 0) + COALESCE(couriers.tax_amount, 0)) AS CHAR) LIKE ?", ["%{$searchValue}%"])
                                              ->orWhere('payment_method', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'transport_mode':
                                        $query->where('transport_mode', 'like', "%{$searchValue}%");
                                        break;
                                    case 'shipping_charges':
                                        $query->where('shipping_charges', 'like', "%{$searchValue}%");
                                        break;
                                     case 'customer_details':
                                          $query->where(function($q) use ($searchValue) {
                                              $q->whereHas('billingDetail', function ($q2) use ($searchValue) {
                                                  $q2->where('first_name', 'like', "%{$searchValue}%");
                                              })->orWhereHas('billingDetail', function ($q2) use ($searchValue) {
                                                  $q2->where('phone', 'like', "%{$searchValue}%");
                                              })->orWhereHas('shippingDetail', function ($q3) use ($searchValue) {
                                                  $q3->where('first_name', 'like', "%{$searchValue}%");
                                              })->orWhereHas('shippingDetail', function ($q3) use ($searchValue) {
                                                  $q3->where('phone', 'like', "%{$searchValue}%");
                                              });
                                          });
                                          break;
                                    case 'billingDetail.address_1':
                                        $query->whereHas('billingDetail', function ($q2) use ($searchValue) {
                                            $q2->where('address_1', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'weight':
                                        $query->whereRaw("CAST(weight/1000 AS CHAR) LIKE ?", ["%{$searchValue}%"]);
                                        break;
                                }
                            }
                        }
                    }
                })

                ->addColumn('channels', function ($row) {
                    if (stripos($row->channels, 'Shopify') !== false) {
                        return '<img src="' . asset('frontend/img/shopify.webp') . '" alt="Shopify" style="width: 90px; height: 90px; object-fit: contain;" title="Shopify">';
                    } elseif (stripos($row->channels, 'WooCommerce') !== false) {
                        return '<img src="' . asset('frontend/img/woocommerce.webp') . '" alt="WooCommerce" style="width: 90px; height: 90px; object-fit: contain;" title="WooCommerce">';
                    } else {
                        return '<img src="' . asset('img/logo-dark.png') . '" alt="Shipping Xpress" style="width: 90px; height: 90px; object-fit: contain;" title="Shipping Xpress">';
                    }
                })

                ->addColumn('order_id', function ($row) {
                    $html = '<div><strong>ID:</strong> ' . ($row->order_id ?? '-') . '</div>';
                    if (stripos($row->channels, 'Shopify') !== false && !empty($row->spid)) {
                        $html .= '<div style="font-size: 11px; color: #566a7f;"><strong>Shopify ID:</strong> ' . $row->spid . '</div>';
                    } elseif (stripos($row->channels, 'WooCommerce') !== false && !empty($row->wc_id)) {
                        $html .= '<div style="font-size: 11px; color: #566a7f;"><strong>WooCommerce ID:</strong> ' . $row->wc_id . '</div>';
                    }
                    if (!empty($row->awb_number)) {
                        $html .= '<div style="font-size: 11px; color: #03c3ec;"><strong>AWB:</strong> ' . $row->awb_number . '</div>';
                    } else {
                        $html .= '<div style="font-size: 11px; color: #a1acb8;"><strong>AWB:</strong> -</div>';
                    }
                    if ($row->error) {
                        $html .= '<div class="text-danger" style="font-size: 10px; line-height: 1.2; margin-top: 2px; display: block; white-space: normal; max-width: 180px;">' . e($row->error) . '</div>';
                    }
                    return $html;
                })

                ->addColumn('vendor_order_no', function ($row) {
                    if ($row->vendor_order_no && $row->vendor_order_no > 0) {
                        $url = route('admin.track_order', ['awbno' => $row->vendor_order_no]);
                        return '<a href="' . $url . '" target="_blank">' . $row->vendor_order_no . '</a>';
                    }
                    return '';
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d h:i A');
                })
                ->addColumn('expected_tat', function ($row) {
                    if (isset($row->expected_tat) && $row->expected_tat) {
                        try {
                            if ($row->expected_tat instanceof \Carbon\Carbon) {
                                return $row->expected_tat->format('Y-m-d');
                            }
                            return \Carbon\Carbon::parse($row->expected_tat)->format('Y-m-d');
                        } catch (\Exception $e) {
                            return '';
                        }
                    }
                    return '';
                })
                ->addColumn('products', function ($row) {
                    $html = '';
                    if (!empty($row->products)) {
                        foreach ($row->products as $product) {
                            $name = $product->name ?? '-';
                            $sku = $product->sku ?? '-';
                            $html .= '<div class="mb-1">';
                            $html .= '<div><strong>Product:</strong> ' . e($name) . '</div>';
                            $html .= '<div style="font-size: 11px; color: #566a7f;"><strong>SKU:</strong> ' . e($sku) . '</div>';
                            $html .= '</div>';
                        }
                    }
                    return $html;
                })

                ->addColumn('grand_total', function ($row) {
                    $totalProductNetPrice = 0;
                    foreach ($row->products ?? [] as $product) {
                        $itemDiscount = (float) ($product->discount_amount ?? 0);
                        $itemGrossPrice = (float) $product->amount * (int) $product->qty;
                        $itemNetPrice = max(0, $itemGrossPrice - $itemDiscount);
                        $totalProductNetPrice += $itemNetPrice;
                    }

                    $taxToAdd = ((int)($row->TaxIncluded ?? 0) === 1) ? 0 : (float)($row->tax_amount ?? 0);

                    $grandTotal = $totalProductNetPrice 
                        - (float)($row->discount ?? 0)
                        - (float)($row->Amt_off ?? 0)
                        + $taxToAdd
                        + (float)($row->cod_charges ?? 0)
                        + (float)($row->shopify_shipping_charges ?? 0)
                        + (float)($row->woocommerce_shipping_charges ?? 0)
                        + (float)($row->fee_amount ?? 0)
                        + (float)($row->shipping_charges ?? 0);

                    $total = max(0, $grandTotal);
                    $html = '<div><strong>Amount:</strong> ' . number_format($total, 2, '.', '') . '</div>';
                    $methodText = e($row->payment_method ?? '-');
                    if (strtoupper($row->payment_method ?? '') === 'COD' && (float)($row->cod_amt ?? 0) > 0) {
                        $methodText .= ' <span class="badge bg-label-warning" style="font-size: 10px;">To Collect: ₹' . number_format((float)$row->cod_amt, 2) . '</span>';
                    }
                    if ($row->transport_mode == 'Surface') {
                        $methodText .= ' <i class="fa fa-truck" style="color: #ec1842;" aria-hidden="true"></i>';
                    } elseif ($row->transport_mode == 'Express') {
                        $methodText .= ' <i class="fa fa-plane" style="color: #ec1842;" aria-hidden="true"></i>';
                    }
                    $html .= '<div style="font-size: 11px; color: #566a7f;"><strong>Method:</strong> ' . $methodText . '</div>';
                    return $html;
                })
                ->addColumn('transport_mode', function ($row) {
                    return $row->transport_mode;
                })
                ->addColumn('customer_details', function ($row) {
                    $name = $row->shippingDetail->first_name ?? $row->billingDetail->first_name ?? '—';
                    $phone = $row->shippingDetail->phone ?? $row->billingDetail->phone ?? '—';
                    $html = '<div><strong>Name:</strong> ' . e($name) . '</div>';
                    $html .= '<div style="font-size: 11px; color: #566a7f;"><strong>Phone:</strong> ' . e($phone) . '</div>';
                    return $html;
                })
                ->addColumn('billing_detail.address_1', function ($row) {
                    return $row->shippingDetail->address_1 ?? $row->billingDetail->address_1 ?? '';
                })
                ->addColumn('billing_detail.city', function ($row) {
                    return $row->shippingDetail->city ?? $row->billingDetail->city ?? '';
                })
                ->addColumn('billing_detail.state', function ($row) {
                    return $row->shippingDetail->state ?? $row->billingDetail->state ?? '';
                })
                ->addColumn('billing_detail.pin_code', function ($row) {
                    return $row->shippingDetail->pin_code ?? $row->billingDetail->pin_code ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('label', function ($row) {
                    $isReadyToShip = !empty($row->warehouse_id) && !empty($row->weight) && !empty($row->length) && !empty($row->breadth) && !empty($row->height);
                    if (!$isReadyToShip) {
                        return '<button class="btn btn-sm btn-info text-nowrap" onclick="myAjax(' . $row->id . ')"><i class="bx bx-edit-alt me-1"></i>Update Weight</button>';
                    }
                    if ($isReadyToShip && $row->courier_status == 0) {
                        return '<button class="btn btn-sm btn-primary text-nowrap" onclick="openShipModal(' . $row->id . ')"><i class="bx bx-package me-1"></i>Ship Now</button>';
                    }
                    return '';
                })
                ->addColumn('action', function ($row) {

                    $viewUrl = route('admin.orders.show', $row->id);
                    $editUrl = route('admin.orders.edit', $row->id);
                    $cloneUrl = route('admin.orders.create', ['clone_id' => $row->id]);

                    $actions = '
                    <div class="dropdown position-static">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="window" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="' . $viewUrl . '">
                                    <i class="bx bx-show me-1"></i> View
                                </a>
                            </li>';
                            if ($row->courier_status == 0) {
                                $actions .= '
                                <li>
                                    <a class="dropdown-item" href="' . $editUrl . '">
                                        <i class="bx bx-edit me-1"></i> Edit
                                    </a>
                                </li>';
                            }
                            $actions .= '
                            <li>
                                <a class="dropdown-item" href="' . $cloneUrl . '">
                                    <i class="bx bx-copy me-1"></i> Clone
                                </a>
                            </li>';
                            if (in_array($row->courier_status, [0, 1, 3, 4, 5, 6, 7])) {
                                $actions .= '
                                    <li>
                                        <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteOrder(' . $row->id . ', ' . $row->courier_status . ')">
                                            Cancel
                                        </a>
                                    </li>';
                            }

                    if ($row->status >= 1 && in_array($row->courier_company, ['xpressbees', 'delhivery', 'ekart', 'dtdc', 'amazon', 'shadowfax'])) {
                        $labelUrl = route('admin.labelPrint', ['orderId' => $row->id]);
                        $actions .= '
                            <li>
                                <a class="dropdown-item text-warning" href="' . $labelUrl . '" target="_blank">
                                    <i class="bx bx-tag me-1"></i> Label
                                </a>
                            </li>';
                    }

                    // Delhivery Update Button
                    if ($row->courier_company == 'delhivery' && !empty($row->awb_number) && in_array($row->courier_status, [1, 5, 14])) {
                        $orderData = [
                            'id' => $row->id,
                            'order_id' => $row->order_id,
                            'spid' => $row->spid ?? null,
                            'vendor_order_no' => $row->vendor_order_no ?? null,
                            'awb' => $row->awb_number,
                            'name' => ($row->shippingDetail->first_name ?? '') . ' ' . ($row->shippingDetail->last_name ?? ''),
                            'phone' => $row->shippingDetail->phone ?? '',
                            'add' => $row->shippingDetail->address_1 ?? '',
                            'pt' => $row->payment_method ?? '',
                            'weight' => $row->weight ?? 0,
                            'height' => $row->height ?? 0,
                            'width' => $row->breadth ?? 0,
                            'length' => $row->length ?? 0
                        ];
                        $actions .= '
                            <li>
                                <a class="dropdown-item text-info" href="javascript:void(0)" onclick=\'openUpdateDelhiveryModal(' . json_encode($orderData) . ')\'>
                                    <i class="bx bx-refresh me-1"></i> Update Delhivery
                                </a>
                            </li>';
                    }

                    // Download POD Button for Delivered/RTO Delivered
                    if (in_array($row->courier_status, [8, 13])) {
                        $podUrl = route('admin.orders.downloadPOD', $row->id);
                        $actions .= '
                            <li>
                                <a class="dropdown-item text-success" href="' . $podUrl . '">
                                    <i class="bx bx-cloud-download me-1"></i> Download POD
                                </a>
                            </li>';
                    }

                    $actions .= '
                        </ul>
                    </div>';

                    return $actions;
                })
                ->rawColumns(['channels', 'order_id', 'products', 'grand_total', 'customer_details', 'vendor_order_no', 'label', 'action'])
                ->make(true);
        }

        $type = $request->query('type', 'all');
        $vendorId = ($userType == 1) ? Auth::id() : null;
        $statusCounts = $this->getStatusCounts($vendorId);

        // Get vendors for filter dropdown (only for admin)
        $vendors = [];
        if ($userType == 0) {
            $vendors = User::where('type', 1)->orderBy('name')->get(['id', 'name']);
        }

        $userId = Auth::id();
        $shopifyIntegration = \App\Models\ShopifyIntegration::where('user_id', $userId)->where('is_active', true)->first();
        $wordpressIntegration = \App\Models\WordPressIntegration::where('user_id', $userId)->where('is_active', true)->first();

        return view('admin.orders.index', compact('type', 'statusCounts', 'vendors', 'shopifyIntegration', 'wordpressIntegration'));
    }

    public function exportOrders(Request $request)
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        $format = $request->get('format', 'excel');
        $query = $this->getFilteredOrdersQuery($request);

        // Apply same search as DataTables if present
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                    ->orWhere('vendor_order_no', 'like', "%{$search}%")
                    ->orWhere('created_at', 'like', "%{$search}%")
                    ->orWhereRaw("CAST((SELECT SUM(qty * amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"])
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhereRaw("CAST(weight/1000 AS CHAR) LIKE ?", ["%{$search}%"])
                    ->orWhereHas('billingDetail', function ($q2) use ($search) {
                        $q2->where('first_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('products', function ($q3) use ($search) {
                        $q3->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Relationships needed for OrderReportExport
        $query->with([
            'shippingDetail:id,courier_id,first_name,last_name,phone,address_1,city,state,pin_code',
            'warehouse:id,warehouse_name',
            'vendor:id,name,email,mobile_no',
            'products:id,courier_id,name,sku,qty,amount,discount_amount'
        ])
        ->withCount('products')
        ->latest('couriers.created_at');

        $orders = $query->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.order_report_pdf', compact('orders'))
                ->setPaper('a4', 'landscape')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => true,
                    'defaultFont'          => 'DejaVu Sans',
                ]);

            return $pdf->download('orders-' . date('Ymd-His') . '.pdf');
        }

        return Excel::download(
            new OrderReportExport($query),
            'orders-' . date('Ymd-His') . '.xlsx'
        );
    }

    private function getFilteredOrdersQuery(Request $request)
    {
        $userType = Auth::user()->type;
        $type = $request->input('type', '');

        $query = Courier::with(['billingDetail', 'shippingDetail', 'firstProduct', 'products', 'productMasters', 'vendor'])
            ->where('is_deleted', 0)
            ->selectRaw('couriers.*, (SELECT SUM(qty * amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) as grand_total');

        // Filter by vendor if user is vendor (type 1)
        if ($userType == 1) {
            $query->where('vendor_id', Auth::id());
        }

        // Apply filters based on type (Legacy support)
        if (!$request->has('courier_status') || $request->courier_status == 'all') {
            if ($type == 'not-ship') {
                $query->where('courier_status', 0);
            } elseif ($type == 'cancel' || $type == 'cancelled') {
                $query->where('courier_status', 2);
            } elseif ($type == 'book') {
                $query->whereIn('courier_status', [1, 3, 4]);
            } elseif ($type == 'inTransit') {
                $query->whereIn('courier_status', [5, 6]);
            } elseif ($type == 'outForDelivery') {
                $query->where('courier_status', 7);
            } elseif ($type == 'delivered') {
                $query->where('courier_status', 8);
            } elseif ($type == 'actionRequired') {
                $query->where('courier_status', 14);
            } elseif ($type == 'rtoInTransit') {
                $query->whereIn('courier_status', [10, 11, 12]);
            } elseif ($type == 'rtoDelivered') {
                $query->where('courier_status', 13);
            } elseif ($type == 'lost') {
                $query->where('courier_status', 15);
            }
        }

        // Apply additional filters
        if ($request->has('courier_status') && $request->courier_status !== 'all') {
            $status = $request->courier_status;
            if ($status === 'ready_to_ship') {
                $query->whereIn('courier_status', [1, 3, 4])->where(function ($q) {
                    $q->whereNull('label')->orWhere('label', '!=', 1);
                });
            } elseif ($status === 'pending_pickup') {
                $query->whereIn('courier_status', [1, 3, 4])->where('label', 1);
            } elseif (str_contains($status, ',')) {
                $query->whereIn('courier_status', explode(',', $status));
            } else {
                $query->where('courier_status', $status);
            }
        }

        if ($request->filled('from_date')) {
            $query->whereDate('couriers.created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('couriers.created_at', '<=', $request->to_date);
        }
        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('awbno')) {
            $awbno = $request->awbno;
            $query->where(function ($q) use ($awbno) {
                $q->where('order_id', 'like', "%{$awbno}%")
                    ->orWhere('awb_number', 'like', "%{$awbno}%")
                    ->orWhere('vendor_order_no', 'like', "%{$awbno}%")
                    ->orWhereHas('billingDetail', function ($q2) use ($awbno) {
                        $q2->where('first_name', 'like', "%{$awbno}%")
                            ->orWhere('phone', 'like', "%{$awbno}%");
                    });
            });
        }
        if ($request->filled('courier_category')) {
            $query->where('courier_category', $request->courier_category);
        }
        if ($request->filled('courier_company')) {
            $courierCompany = $request->courier_company;
            if ($courierCompany === 'dtdc_surface') {
                $query->whereIn('courier_company', ['dtdc_surface', 'dtdc_air', 'dtdc']);
            } elseif ($courierCompany === 'delhivery') {
                $query->whereIn('courier_company', ['delhivery', 'delhivery_air']);
            } else {
                $query->where('courier_company', $courierCompany);
            }
        }

        return $query;
    }

    private function getStatusCounts($vendorId = null)
    {
        $query = Courier::where('is_deleted', 0);
        if ($vendorId) {
            $query->where('vendor_id', $vendorId);
        }

        return [
            'new' => (clone $query)->where('courier_status', 0)->count(),
            'ready_to_ship' => (clone $query)->whereIn('courier_status', [1, 3, 4])->where(function ($q) {
                $q->whereNull('label')->orWhere('label', '!=', 1);
            })->count(),
            'pending_pickup' => (clone $query)->whereIn('courier_status', [1, 3, 4])->where('label', 1)->count(),
            'in_transit' => (clone $query)->whereIn('courier_status', [5, 6])->count(),
            'out_for_delivery' => (clone $query)->where('courier_status', 7)->count(),
            'delivered' => (clone $query)->where('courier_status', 8)->count(),
            'rto_all' => (clone $query)->whereIn('courier_status', [9, 10, 11, 12, 13])->count(),
            'ndr' => (clone $query)->where('courier_status', 14)->count(),
            'all' => (clone $query)->count(),
            'cancelled' => (clone $query)->where('courier_status', 2)->count(),
            'lost' => (clone $query)->where('courier_status', 15)->count(),
            'damaged' => (clone $query)->where('courier_status', 16)->count(),
            'rto_in_transit' => (clone $query)->whereIn('courier_status', [10, 11, 12])->count(),
            'rto_delivered' => (clone $query)->where('courier_status', 13)->count(),
        ];
    }

    public function getCourierCounts(Request $request)
    {
        $userType = Auth::user()->type;
        $vendorId = ($userType == 1) ? Auth::id() : $request->vendor_id;
        $status = $request->courier_status;

        $query = Courier::where('is_deleted', 0);
        if ($vendorId) {
            $query->where('vendor_id', $vendorId);
        }

        if ($status && $status !== 'all') {
            if ($status === 'ready_to_ship') {
                $query->whereIn('courier_status', [1, 3, 4])->where(function ($q) {
                    $q->whereNull('label')->orWhere('label', '!=', 1);
                });
            } elseif ($status === 'pending_pickup') {
                $query->whereIn('courier_status', [1, 3, 4])->where('label', 1);
            } elseif (str_contains($status, ',')) {
                $query->whereIn('courier_status', explode(',', $status));
            } else {
                $query->where('courier_status', $status);
            }
        }

        $couriers = ['xpressbees', 'delhivery', 'ekart', 'dtdc_surface', 'dtdc_air', 'delhivery_air', 'dtdc', 'amazon', 'shadowfax'];
        $counts = [];
        
        // Group by courier_company to get counts in one query
        $dbCounts = (clone $query)->whereIn('courier_company', $couriers)
            ->groupBy('courier_company')
            ->select('courier_company', DB::raw('count(*) as total'))
            ->pluck('total', 'courier_company')
            ->toArray();

        foreach ($couriers as $c) {
            $counts[$c] = $dbCounts[$c] ?? 0;
        }

        return response()->json($counts);
    }

    public function getNextVendorOrderNo(Request $request)
    {
        $vendorId = $request->input('vendor_id');
        $response = ['success' => false, 'message' => ''];

        if ($vendorId) {
            // Get all used vendor order numbers for this vendor
            $usedNumbers = DB::table('couriers')
                ->where('vendor_id', $vendorId)
                ->whereNotNull('vendor_order_no')
                ->pluck('vendor_order_no')
                ->toArray();

            // Get the latest range for this vendor
            $vendorRange = DB::table('vendor_ranges')
                ->where('user_id', $vendorId)
                ->where('is_deleted', 0)
                ->orderByDesc('id')
                ->first();

            if ($vendorRange) {
                // Find the lowest available number in the range
                $startRange = $vendorRange->start_range;
                $endRange = $vendorRange->end_range;

                // Handle not_use_range values
                $notUseRange = [];
                if (!empty($vendorRange->unavailable_range)) {
                    $notUseRange = array_map('intval', explode(',', $vendorRange->unavailable_range));
                }

                // Merge usedNumbers with notUseRange to get all unavailable numbers
                $unavailableNumbers = array_unique(array_merge($usedNumbers, $notUseRange));

                // Find the first number in range that hasn't been used
                $nextNumber = $startRange;
                while ($nextNumber <= $endRange) {
                    if (!in_array($nextNumber, $unavailableNumbers)) {
                        break;
                    }
                    $nextNumber++;
                }

                if ($nextNumber <= $endRange) {
                    $response['success'] = true;
                    $response['next_vendor_order_no'] = $nextNumber;
                    $response['range'] = [
                        'start' => $startRange,
                        'end' => $endRange
                    ];
                } else {
                    $response['message'] = __('No available numbers in the current range. Please add a new range.');
                }
            } else {
                $response['message'] = __('No Vendor Range Defined. Please Add a Range.');
            }
        } else {
            $response['message'] = __('Invalid Vendor ID.');
        }

        return response()->json($response);
    }

    // mobile number to order detail fetch and predefine
    public function getShipmentDetailByMobileNo(Request $request)
    {
        $mobileNo = $request->input('mobile_no');
        $response = ['success' => false, 'message' => '', 'data' => null];

        if ($mobileNo) {
            $billingDetail = DB::table('courier_billing_details')
                ->where('phone', $mobileNo)
                ->orderByDesc('id')
                ->first();

            if ($billingDetail) {
                $response['success'] = true;
                $response['data'] = [
                    'billing_detail' => $billingDetail,
                ];
            } else {
                $response['message'] = __('No order found for this mobile number.');
            }
        } else {
            $response['message'] = __('Invalid mobile number.');
        }

        return response()->json($response);
    }
    // mobile number to order detail fetch and predefine

    // product SKU to product detail fetch and predefine
    public function getProductDetailBySku(Request $request)
    {
        $sku = trim($request->input('sku'));
        $vendorId = $request->input('vendor_id');
        $response = ['success' => false, 'message' => '', 'data' => null];

        if ($sku != '') {
            $query = \App\Models\ProductMaster::where('product_sku', $sku);
            
            // Scope by vendor if logged in as vendor or vendor_id is provided
            if (Auth::user()->type == 1) {
                $query->where('user_id', Auth::user()->id);
            } elseif (!empty($vendorId)) {
                $query->where(function($q) use ($vendorId) {
                    $q->where('user_id', $vendorId)->orWhereNull('user_id');
                });
            }

            $product = $query->latest()->first();

            // Fallback: if not found with user_id, check general SKU match
            if (!$product) {
                $product = \App\Models\ProductMaster::where('product_sku', $sku)->latest()->first();
            }

            if ($product) {
                $response['success'] = true;
                $response['data'] = [
                    'product' => $product,
                ];
            } else {
                $response['message'] = __('No SKU found.');
            }
        } else {
            $response['message'] = __('Invalid SKU.');
        }

        return response()->json($response);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $userType = Auth::user()->type;

        if ($userType == 1) {
            $vendorSql = "SELECT * FROM `users` WHERE type=1 and id=" . Auth::user()->id;
        } else {
            $vendorSql = "SELECT * FROM `users` WHERE type=1";
        }

        $vendorData = DB::select($vendorSql);

        $clonedOrder = null;
        if ($request->has('clone_id')) {
            $clonedOrder = Courier::with(['shippingDetail', 'billingDetail', 'products'])->find($request->clone_id);
            
            // Check if vendor trying to clone someone else's order
            if ($userType == 1 && $clonedOrder && $clonedOrder->vendor_id != Auth::id()) {
                $clonedOrder = null;
            }
        }

        return view('admin.orders.create', compact('vendorData', 'clonedOrder'));
    }

    public function reverseQcOrderCreate()
    {
        $userType = Auth::user()->type;

        if ($userType == 1) {
            $vendorSql = "SELECT * FROM `users` WHERE type=1 and id=" . Auth::user()->id;
        } else {
            $vendorSql = "SELECT * FROM `users` WHERE type=1";
        }

        $vendorData = DB::select($vendorSql);
        $product_categories = DB::select("SELECT * FROM `product_categories`");

        return view('admin.orders.reverseQcOrderCreate', compact('vendorData', 'product_categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourierRequest $request)
    {
        $resonse = DB::transaction(function () use ($request) {
            // Validate vendor order number if provided
            if ($request->vendor_id && $request->vendor_order_no) {
                // Get the latest range for this vendor
                $vendorRange = DB::table('vendor_ranges')
                    ->where('user_id', $request->vendor_id)
                    ->where('is_deleted', 0)
                    ->orderByDesc('id')
                    ->first();

                if (!$vendorRange) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('No Vendor Range Defined. Please Add a Range.'));
                }

                // Check if number is within range
                if ($request->vendor_order_no < $vendorRange->start_range || $request->vendor_order_no > $vendorRange->end_range) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('Vendor order number must be between ') . $vendorRange->start_range . __(' and ') . $vendorRange->end_range);
                }

                // Check if number is already used
                $existingOrder = DB::table('couriers')
                    ->where('vendor_id', $request->vendor_id)
                    ->where('vendor_order_no', $request->vendor_order_no)
                    ->first();

                if ($existingOrder) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('This vendor order number is already in use.'));
                }
            }

            $courier = new Courier();
            $courier->order_id = $request->order_id;
            $courier->courier_category = $request->courier_category;
            $courier->seller_name = $request->seller_name ?? '';
            $courier->courier_type = $request->courier_type;
            $courier->payment_method = $request->payment_method;
            // $courier->weight = $request->weight * 1000;
            $courier->weight = (ceil($request->weight * 2) / 2) * 1000;
            $courier->length = $request->length;
            $courier->breadth = $request->breadth;
            $courier->height = $request->height;
            $courier->volumetric_weight = $request->volumetric_weight; // In Grams
            $courier->vol_weight = $request->vol_weight; // In KG
            // Automatically calculate shipping charges if not provided or 0
            $courier->shipping_charges = $request->shipping_charges ?? 0;

            // Handle COD charges separately
            $courier->cod_charges = $request->cod_charges ?? 0;
            $courier->cod_amt = $request->cod_amt ?? 0;
            $courier->tax_amount = $request->tax_amount ?? 0;
            $courier->TaxIncluded = isset($request->TaxIncluded) ? (int)$request->TaxIncluded : 0;
            $courier->discount = $request->discount ?? 0;
            $courier->status = 0; // 0 = Orders, 1 = Shipments
            $courier->vendor_id = $request->vendor_id;
            $courier->vendor_order_no = $request->vendor_order_no;
            $courier->warehouse_id = $request->warehouse_id;
            $courier->transport_mode = $request->transport_mode ?? 'Surface';
            $courier->awb_number = $request->awb_number;
             if ($request->courier_category === 'B2B') {
                $courier->inv_num = $request->inv_num;
                $courier->inv_amt = $request->inv_amt;
                $courier->box_count = $request->box_count;
                $courier->description = $request->description;
                if ($request->hasFile('doc_file')) {
                    $file = $request->file('doc_file');
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('invoice'), $fileName);
                    $courier->doc_file = $fileName;
                }
            }
            $courier->save();

            $courierShippingDetail = new CourierShippingDetail();
            $courierShippingDetail->courier_id = $courier->id;
            $courierShippingDetail->first_name = $request->shipping_name;
            $courierShippingDetail->last_name = $request->shipping_lname;
            $courierShippingDetail->company_name = $request->shipping_company_name;
            $courierShippingDetail->address_1 = $request->shipping_address_1;
            $courierShippingDetail->address_2 = $request->shipping_address_2;
            $courierShippingDetail->pin_code = $request->shipping_pincode;
            $courierShippingDetail->city = $request->shipping_city;
            $courierShippingDetail->state = $request->shipping_state;
            $courierShippingDetail->phone = $request->shipping_phone;
            $courierShippingDetail->Alternative_phoneno = $request->shipping_Alternative_phoneno;
            $courierShippingDetail->save();

            $courierBillingDetail = new CourierBillingDetail();
            $courierBillingDetail->courier_id = $courier->id;
            if ($request->toshipping_checkbox) {
                $courierBillingDetail->same_as_shipping = "YES"; // enum
            }
            $courierBillingDetail->first_name = $request->billing_name;
            $courierBillingDetail->last_name = $request->billing_lname;
            $courierBillingDetail->company_name = $request->billing_company_name;
            $courierBillingDetail->address_1 = $request->billing_address_1;
            $courierBillingDetail->address_2 = $request->billing_address_2;
            $courierBillingDetail->pin_code = $request->billing_pincode;
            $courierBillingDetail->city = $request->billing_city;
            $courierBillingDetail->state = $request->billing_state;
            $courierBillingDetail->phone = $request->billing_phone;
            $courierBillingDetail->Alternative_phoneNo = $request->billing_Alternative_phoneNo;
            $courierBillingDetail->gst_number = $request->billing_gst_number;
            $courierBillingDetail->save();

            foreach ($request->products as $key => $product) {
                $courierProduct = new CourierProduct();
                $courierProduct->courier_id = $courier->id;
                $courierProduct->name = $product['product_name'];
                $courierProduct->qty = $product['product_qty'] ?? 1;
                $courierProduct->amount = $product['product_price'];
                $courierProduct->sku = $product['product_sku'] ?? NULL;
                $courierProduct->save();
            }

            return true;
        });

        if ($resonse == true) {
            if (Auth::user()->type == 1) {
                return redirect()->route('admin.vendorOrder')->with('success', __('Order Created Successfully'));
            } else {
                return redirect()->route('admin.orders.index')->with('success', __('Order Created Successfully'));
            }
        }

        return redirect()->back()->withInput()->with('error', __('Something Went Wrong.'));
    }

    public function storeNew(Request $request)
    {
        // dd($request->all());die;
        if ($request->qccheck == 1) {
            $this->validate($request, [
                'order_id' => 'required|string|max:254|unique:couriers,order_id',
                'payment_method' => 'required|in:COD,prepaid,reverse',
                'shipping_name' => 'required|string|max:254',
                'seller_name' => 'nullable|string|min:3',
                'shipping_company_name' => 'nullable|string|max:254',
                'shipping_address_1' => 'required',
                'shipping_address_2' => 'nullable',
                'shipping_pincode' => 'required',
                'shipping_city' => 'required|string|max:254',
                'shipping_state' => 'required|string|max:254',
                'shipping_phone' => 'required|string|max:254',  
                'shipping_Alternative_phoneno' => 'required|string|max:254',
                'order_category_id' => 'nullable',
                'weight' => 'required|numeric|min:0',
                'length' => 'required|numeric|min:0',
                'breadth' => 'required|numeric|min:0',
                'height' => 'required|numeric|min:0',
                'volumetric_weight' => 'required|numeric|min:0',
                'vol_weight' => 'required|numeric|min:0',
                'product_usage' => 'nullable|string|min:0',
                'brandname' => 'nullable|string|min:0',
                'productsize' => 'nullable|string|min:0',
                'productcolor' => 'nullable',
                'product_img_1' => 'nullable',
            ]);
        } else {
            $this->validate($request, [
                'order_id' => 'required|string|max:254|unique:couriers,order_id',
                'payment_method' => 'required|in:COD,prepaid,reverse',
                'shipping_name' => 'required|string|max:254',
                'seller_name' => 'nullable|string|min:3',
                // 'shipping_lname' => 'nullable|string|max:254',
                'shipping_company_name' => 'nullable|string|max:254',
                'shipping_address_1' => 'required',
                'shipping_address_2' => 'nullable',
                'shipping_pincode' => 'required',
                'shipping_city' => 'required|string|max:254',
                'shipping_state' => 'required|string|max:254',
                'shipping_phone' => 'required|string|max:254',
                'shipping_Alternative_phoneno' => 'required|string|max:254',
                'weight' => 'required|numeric|min:0',
                'length' => 'required|numeric|min:0',
                'breadth' => 'required|numeric|min:0',
                'height' => 'required|numeric|min:0',
                'vol_weight' => 'required|numeric|min:0',
            ]);
        }

        $resonse = DB::transaction(function () use ($request) {

            // Validate vendor order number if provided
            if ($request->vendor_id && $request->vendor_order_no) {
                // Get the latest range for this vendor
                $vendorRange = DB::table('vendor_ranges')
                    ->where('user_id', $request->vendor_id)
                    ->where('is_deleted', 0)
                    ->orderByDesc('id')
                    ->first();

                if (!$vendorRange) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('No Vendor Range Defined. Please Add a Range.'));
                }

                // Check if number is within range
                if ($request->vendor_order_no < $vendorRange->start_range || $request->vendor_order_no > $vendorRange->end_range) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('Vendor order number must be between ') . $vendorRange->start_range . __(' and ') . $vendorRange->end_range);
                }

                // Check if number is already used
                $existingOrder = DB::table('couriers')
                    ->where('vendor_id', $request->vendor_id)
                    ->where('vendor_order_no', $request->vendor_order_no)
                    ->first();

                if ($existingOrder) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('This vendor order number is already in use.'));
                }
            }
            //
            $courier = new Courier();
            $courier->order_id = $request->order_id;
            $courier->courier_category = $request->courier_category ?? 'B2C';
            $courier->seller_name = $request->seller_name ?? '';
            $courier->courier_type = isset($_GET['ordertype']) ? $_GET['ordertype'] : 'Forward';
            $courier->payment_method = $request->payment_method;
            // $courier->weight = $request->weight * 1000;
            $courier->weight = (ceil($request->weight * 2) / 2) * 1000;
            $courier->length = $request->length;
            $courier->breadth = $request->breadth;
            $courier->height = $request->height;
            $courier->volumetric_weight = $request->volumetric_weight; // In Grams
            $courier->vol_weight = $request->vol_weight; // In KG
            $courier->shipping_charges = $request->shipping_charges ?? 0;
            $courier->cod_charges = $request->cod_charges ?? 0;
            $courier->tax_amount = $request->tax_amount ?? 0;
            $courier->TaxIncluded = isset($request->TaxIncluded) ? (int)$request->TaxIncluded : 0;
            $courier->discount = $request->discount ?? 0;
            $courier->status = 0; // 0 = Orders, 1 = Shipments
            $courier->vendor_id = $request->vendor_id;
            $courier->vendor_order_no = $request->vendor_order_no;
            $courier->return_reason = $request->return_reason;
            $courier->transport_mode = $request->transport_mode ?? 'Surface';
            $courier->save();

            $courierShippingDetail = new CourierShippingDetail();
            $courierShippingDetail->courier_id = $courier->id;
            $courierShippingDetail->first_name = $request->shipping_name;
            $courierShippingDetail->last_name = $request->shipping_lname;
            $courierShippingDetail->company_name = $request->shipping_company_name;
            $courierShippingDetail->address_1 = $request->shipping_address_1;
            $courierShippingDetail->address_2 = $request->shipping_address_2;
            $courierShippingDetail->pin_code = $request->shipping_pincode;
            $courierShippingDetail->city = $request->shipping_city;
            $courierShippingDetail->state = $request->shipping_state;
            $courierShippingDetail->phone = $request->shipping_phone;
            $courierShippingDetail->Alternative_phoneno = $request->shipping_Alternative_phoneno;
            $courierShippingDetail->save();

            $courierBillingDetail = new CourierBillingDetail();
            $courierBillingDetail->courier_id = $courier->id;
            if ($request->toshipping_checkbox) {
                $courierBillingDetail->same_as_shipping = "YES"; // enum
            }
            $courierBillingDetail->first_name = $request->shipping_name;
            $courierBillingDetail->last_name = $request->shipping_lname;
            $courierBillingDetail->company_name = $request->shipping_company_name;
            $courierBillingDetail->address_1 = $request->shipping_address_1;
            $courierBillingDetail->address_2 = $request->shipping_address_2;
            $courierBillingDetail->pin_code = $request->shipping_pincode;
            $courierBillingDetail->city = $request->shipping_city;
            $courierBillingDetail->state = $request->billing_state ?? $request->shipping_state;
            $courierBillingDetail->phone = $request->shipping_phone;
            $courierBillingDetail->Alternative_phoneNo = $request->shipping_Alternative_phoneno;
            $courierBillingDetail->gst_number = $request->billing_gst_number;
            $courierBillingDetail->save();

            $courierProduct = new CourierProduct();
            $courierProduct->courier_id = $courier->id;
            $courierProduct->name = $request->product_name ?? 0;
            $courierProduct->qty = $request->product_qty ?? 1;
            $courierProduct->amount = $request->product_price;
            $courierProduct->sku = $request->product_sku ?? NULL;
            $courierProduct->save();
            if ($request->qccheck == 1) {
                if ($request->hasFile('product_img_1')) {
                    $image = $request->product_img_1;
                    $logo1 = $image->getClientOriginalName();
                    $image->move(public_path('img'), $logo1);
                    $request->product_img_1 = 'img/' . $logo1;
                }
                if ($request->hasFile('product_img_2')) {
                    $image = $request->product_img_2;
                    $logo2 = $image->getClientOriginalName();
                    $image->move(public_path('img'), $logo2);
                    $request->product_img_2 = 'img/' . $logo2;
                }
                if ($request->hasFile('product_img_3')) {
                    $image = $request->product_img_3;
                    $logo3 = $image->getClientOriginalName();
                    $image->move(public_path('img'), $logo3);
                    $request->product_img_3 = 'img/' . $logo3;
                }
                if ($request->hasFile('product_img_4')) {
                    $image = $request->product_img_4;
                    $logo4 = $image->getClientOriginalName();
                    $image->move(public_path('img'), $logo4);
                    $request->product_img_4 = 'img/' . $logo4;
                }

                $DateandTime = date("Y-m-d H:i:s");
                $courier_qc_question = new courier_qc_question();
                $courier_qc_question->courier_id = $courier->id;
                $courier_qc_question->product_category_id = $request->order_category_id;
                $courier_qc_question->used_product = $request->product_usage;
                $courier_qc_question->damaged_product = $request->product_damage;
                $courier_qc_question->match_brand_name = $request->brandname;
                $courier_qc_question->match_product_size = $request->productsize;
                $courier_qc_question->match_product_color = $request->productcolor;
                $courier_qc_question->image1 = $request->product_img_1;
                $courier_qc_question->image2 = $request->product_img_2;
                $courier_qc_question->image3 = $request->product_img_3;
                $courier_qc_question->image4 = $request->product_img_4;
                $courier_qc_question->save();
                // DB::select("Insert into courier_qc_questions (product_category_id,
                // used_product,damaged_product,match_brand_name,match_product_size,match_product_color,
                // image1,image2,image3,image4,updated_at) values ($request->order_category_id,'$request->product_usage',
                // '$request->product_damage','$request->brandname','$request->productsize','$request->productcolor',
                // '$request->product_img_1','$request->product_img_2','$request->product_img_3','$request->uploadedimage_4','$DateandTime')");
            }
            return true;
        });

        if ($resonse == true) {
            if (Auth::user()->type == 1) {
                return redirect()->route('admin.vendorOrder')->with('success', __('Order Created Successfully'));
            } else {
                return redirect()->route('admin.orders.index')->with('success', __('Order Created Successfully'));
            }
        }

        return redirect()->back()->withInput()->with('error', __('Something Went Wrong.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $courier = Courier::findOrFail($id);
        // dd($courier);

        // If AJAX request, return JSON
        if (request()->ajax()) {
            return response()->json($courier);
        }

        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");
        return view('admin.orders.show', compact('courier', 'settingData'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $courier = Courier::with(['shippingDetail', 'billingDetail', 'products', 'qcQuestion'])->findOrFail($id);

        // Get vendor data
        $vendorData = \App\Models\User::where('type', 1)->get();

        // Check if ReverseQC order
        if ($courier->qccheck == 1 || $courier->courier_type == 'reverse' || $courier->courier_type == 'QCReverse') {
            $product_categories = DB::table('product_categories')->get();
            return view('admin.orders.edit', compact('courier', 'product_categories', 'vendorData'));
        }

        return view('admin.orders.edit', compact('courier', 'vendorData'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // $type='Forward';
        // $type=isset($_GET['ordertype'])?$_GET['ordertype']:'';
        $userType = Auth::user()->type;

        $resonse = DB::transaction(function () use ($request) {
            if ($request->courier_type == 'reverse' || $request->courier_type == 'QCReverse') {
                $courier = Courier::find($request->couriersDataId);
                if (!$courier) {
                    return redirect()->back()->with('error', __('Order not found.'));
                }
                $courier->vendor_id = $request->vendor_id;
                $courier->courier_category = $request->courier_category;
                $courier->seller_name = $request->seller_name ?? '';
                $courier->courier_type = $request->courier_type;
                $courier->payment_method = $request->payment_method;
                $courier->warehouse_id = $request->warehouse_id;
                $courier->weight = (ceil($request->weight * 2) / 2) * 1000;
                $courier->length = $request->length;
                $courier->breadth = $request->breadth;
                $courier->height = $request->height;
                $courier->volumetric_weight = $request->volumetric_weight;
                $courier->vol_weight = $request->vol_weight;
                $courier->shipping_charges = $request->shipping_charges;
                $courier->cod_charges = $request->cod_charges;
                $courier->cod_amt = $request->cod_amt ?? 0;
                $courier->tax_amount = $request->tax_amount;
                $courier->discount = $request->discount;
                if ($request->courier_category === 'B2B') {
                    $courier->inv_num = $request->inv_num;
                    $courier->inv_amt = $request->inv_amt;
                    $courier->box_count = $request->box_count;
                    $courier->description = $request->description;
                    if ($request->hasFile('doc_file')) {
                        if ($courier->doc_file && file_exists(public_path('invoice/' . $courier->doc_file))) {
                            @unlink(public_path('invoice/' . $courier->doc_file));
                        }
                        $file = $request->file('doc_file');
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path('invoice'), $fileName);
                        $courier->doc_file = $fileName;
                    }
                }
                $courier->save();

                $courierShippingDetail = CourierShippingDetail::find($request->couriersShippingDataId);
                if (!$courierShippingDetail) {
                    $courierShippingDetail = CourierShippingDetail::where('courier_id', $courier->id)->first();
                }
                
                if ($courierShippingDetail) {
                    $courierShippingDetail->first_name = $request->shipping_name;
                    $courierShippingDetail->last_name = $request->shipping_lname;
                    $courierShippingDetail->company_name = $request->shipping_company_name;
                    $courierShippingDetail->address_1 = $request->shipping_address_1;
                    $courierShippingDetail->address_2 = $request->shipping_address_2;
                    $courierShippingDetail->pin_code = $request->shipping_pincode;
                    $courierShippingDetail->city = $request->shipping_city;
                    $courierShippingDetail->state = $request->shipping_state;
                    $courierShippingDetail->phone = $request->shipping_phone;
                    $courierShippingDetail->Alternative_phoneno = $request->shipping_Alternative_phoneno;
                    $courierShippingDetail->save();
                }

                $courierBillingDetail = CourierBillingDetail::where('courier_id', $courier->id)->first();
                if (!$courierBillingDetail) {
                    $courierBillingDetail = new CourierBillingDetail();
                    $courierBillingDetail->courier_id = $courier->id;
                }
                $courierBillingDetail->first_name = $request->shipping_name;
                $courierBillingDetail->last_name = $request->shipping_lname;
                $courierBillingDetail->company_name = $request->shipping_company_name;
                $courierBillingDetail->address_1 = $request->shipping_address_1;
                $courierBillingDetail->address_2 = $request->shipping_address_2;
                $courierBillingDetail->pin_code = $request->shipping_pincode;
                $courierBillingDetail->city = $request->shipping_city;
                $courierBillingDetail->state = $request->shipping_state;
                $courierBillingDetail->phone = $request->shipping_phone;
                $courierBillingDetail->Alternative_phoneNo = $request->shipping_Alternative_phoneno;
                $courierBillingDetail->save();

                $courierProduct = CourierProduct::find($request->Productid);
                if (!$courierProduct) {
                    $courierProduct = CourierProduct::where('courier_id', $courier->id)->first();
                }
                
                if ($courierProduct) {
                    $courierProduct->name = $request->product_name;
                    $courierProduct->amount = $request->product_price;
                    $courierProduct->save();
                }

                if ($request->qcQuestionId != "") {
                    $courierQCQuestion = courier_qc_question::find($request->qcQuestionId);
                    if (!$courierQCQuestion) {
                        $courierQCQuestion = courier_qc_question::where('courier_id', $courier->id)->first();
                    }
                    
                    if ($courierQCQuestion) {
                        $courierQCQuestion->product_category_id = $request->order_category_id;
                        $courierQCQuestion->used_product = $request->product_usage;
                        $courierQCQuestion->damaged_product = $request->product_damage;
                        $courierQCQuestion->match_brand_name = $request->brandname;
                        $courierQCQuestion->match_product_size = $request->productsize;
                        $courierQCQuestion->match_product_color = $request->productcolor;
                        if ($request->hasFile('product_img_1')) {
                            $image = $request->product_img_1;
                            $logo1 = $image->getClientOriginalName();
                            $image->move(public_path('img'), $logo1);
                            $courierQCQuestion->image1 = 'img/' . $logo1;
                        }
                        if ($request->hasFile('product_img_2')) {
                            $image = $request->product_img_2;
                            $logo2 = $image->getClientOriginalName();
                            $image->move(public_path('img'), $logo2);
                            $courierQCQuestion->image2 = 'img/' . $logo2;
                        }
                        if ($request->hasFile('product_img_3')) {
                            $image = $request->product_img_3;
                            $logo3 = $image->getClientOriginalName();
                            $image->move(public_path('img'), $logo3);
                            $courierQCQuestion->image3 = 'img/' . $logo3;
                        }
                        if ($request->hasFile('product_img_4')) {
                            $image = $request->product_img_4;
                            $logo4 = $image->getClientOriginalName();
                            $image->move(public_path('img'), $logo4);
                            $courierQCQuestion->image4 = 'img/' . $logo4;
                        }

                        if (isset($request->qccheck)) {
                            $courierQCQuestion->courier_qc_status = 0;
                        } else {
                            $courierQCQuestion->courier_qc_status = 1;
                        }
                        $courierQCQuestion->save();
                    }
                }

                // Sync to Shopify
                if (!empty($courier->shopify_id)) {
                    $integration = \App\Models\ShopifyIntegration::where('user_id', $courier->vendor_id)->where('is_active', true)->first();
                    if ($integration) {
                        $shopifyService = app(\App\Services\ShopifyService::class);
                        $shopifyService->updateOrderAddress($integration, $courier->shopify_id, [
                            'address_1' => $request->shipping_address_1,
                            'city' => $request->shipping_city,
                            'state' => $request->shipping_state,
                            'pin_code' => $request->shipping_pincode,
                        ]);
                    }
                }

                return true;
            } else {
                $courier = Courier::find($request->couriersDataId);
                if (!$courier) {
                    return redirect()->back()->with('error', __('Order not found.'));
                }
                $courier->vendor_id = $request->vendor_id;
                $courier->courier_category = $request->courier_category;
                $courier->seller_name = $request->seller_name ?? '';
                $courier->courier_type = $request->courier_type;
                $courier->payment_method = $request->payment_method;
                $courier->warehouse_id = $request->warehouse_id;
                $courier->weight = (ceil($request->weight * 2) / 2) * 1000;
                $courier->length = $request->length;
                $courier->breadth = $request->breadth;
                $courier->height = $request->height;
                $courier->volumetric_weight = $request->volumetric_weight;
                $courier->vol_weight = $request->vol_weight;
                $courier->shipping_charges = $request->shipping_charges;
                $courier->cod_charges = $request->cod_charges;
                $courier->cod_amt = $request->cod_amt ?? 0;
                $courier->tax_amount = $request->tax_amount;
                $courier->discount = $request->discount;
                $courier->transport_mode = $request->transport_mode ?? 'Surface';
                $courier->awb_number = $request->awb_number;
                if ($request->courier_category === 'B2B') {
                    $courier->inv_num = $request->inv_num;
                    $courier->inv_amt = $request->inv_amt;
                    $courier->box_count = $request->box_count;
                    $courier->description = $request->description;
                    if ($request->hasFile('doc_file')) {
                        if ($courier->doc_file && file_exists(public_path('invoice/' . $courier->doc_file))) {
                            @unlink(public_path('invoice/' . $courier->doc_file));
                        }
                        $file = $request->file('doc_file');
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path('invoice'), $fileName);
                        $courier->doc_file = $fileName;
                    }
                }
                $courier->save();

                $courierShippingDetail = CourierShippingDetail::find($request->couriersShippingDataId);
                if (!$courierShippingDetail) {
                    $courierShippingDetail = CourierShippingDetail::where('courier_id', $courier->id)->first();
                }
                
                if ($courierShippingDetail) {
                    $courierShippingDetail->first_name = $request->shipping_name;
                    $courierShippingDetail->last_name = $request->shipping_lname;
                    $courierShippingDetail->company_name = $request->shipping_company_name;
                    $courierShippingDetail->address_1 = $request->shipping_address_1;
                    $courierShippingDetail->address_2 = $request->shipping_address_2;
                    $courierShippingDetail->pin_code = $request->shipping_pincode;
                    $courierShippingDetail->city = $request->shipping_city;
                    $courierShippingDetail->state = $request->shipping_state;
                    $courierShippingDetail->phone = $request->shipping_phone;
                    $courierShippingDetail->Alternative_phoneno = $request->shipping_Alternative_phoneno;
                    $courierShippingDetail->save();
                }

                $courierBillingDetail = CourierBillingDetail::find($request->couriersBillingDataId);
                if (!$courierBillingDetail) {
                    $courierBillingDetail = CourierBillingDetail::where('courier_id', $courier->id)->first();
                }
                
                if ($courierBillingDetail) {
                    $courierBillingDetail->courier_id = $courier->id;
                    if ($request->toshipping_checkbox) {
                        $courierBillingDetail->same_as_shipping = "YES";
                    } else {
                        $courierBillingDetail->same_as_shipping = "NO";
                    }
                    $courierBillingDetail->first_name = $request->billing_name;
                    $courierBillingDetail->last_name = $request->billing_lname;
                    $courierBillingDetail->company_name = $request->billing_company_name;
                    $courierBillingDetail->address_1 = $request->billing_address_1;
                    $courierBillingDetail->address_2 = $request->billing_address_2;
                    $courierBillingDetail->pin_code = $request->billing_pincode;
                    $courierBillingDetail->city = $request->billing_city;
                    $courierBillingDetail->state = $request->billing_state;
                    $courierBillingDetail->phone = $request->billing_phone;
                    $courierBillingDetail->Alternative_phoneNo = $request->billing_Alternative_phoneNo;
                    $courierBillingDetail->gst_number = $request->billing_gst_number;
                    $courierBillingDetail->save();
                }

                if (isset($request->products) && is_array($request->products)) {
                    foreach ($request->products as $key => $product) {
                        $courierProduct = CourierProduct::find($product['Productid']);
                        if (!$courierProduct) {
                            continue; 
                        }
                        $courierProduct->courier_id = $courier->id;
                        $courierProduct->name = $product['product_name'];
                        $courierProduct->qty = $product['product_qty'] ?? 1;
                        $courierProduct->amount = $product['product_price'];
                        $courierProduct->sku = $product['product_sku'] ?? NULL;
                        $courierProduct->save();
                    }
                }

                // Sync to Shopify
                if (!empty($courier->shopify_id)) {
                    $integration = \App\Models\ShopifyIntegration::where('user_id', $courier->vendor_id)->where('is_active', true)->first();
                    if ($integration) {
                        $shopifyService = app(\App\Services\ShopifyService::class);
                        $shopifyService->updateOrderAddress($integration, $courier->shopify_id, [
                            'address_1' => $request->shipping_address_1,
                            'city' => $request->shipping_city,
                            'state' => $request->shipping_state,
                            'pin_code' => $request->shipping_pincode,
                        ]);
                    }
                }

                return true;
            }
        });

        if ($resonse == true) {
            if ($userType == 0 || $userType == 2) {
                return redirect()->route('admin.orders.index')->with('success', __('Order Updated Successfully'));
            } else {
                return redirect()->route('admin.vendorOrder')->with('success', __('Order Updated Successfully'));
            }
        }

        return redirect()->back()->with('error', __('Something Went Wrong.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $courier = Courier::findOrFail($id);
            $courier->is_deleted = 1;
            $courier->save();

            return redirect()->route('admin.orders.index')
                ->with('success', __('Order deleted successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('Failed to delete order'));
        }
    }

    /**
     * Display a listing of the shipments.
     */
    public function shipmentShowOld(Request $request)
    {
        if ($request->ajax()) {
            $type = isset($request->type) ? $request->type : '';
            $awbno = isset($request->awbno) ? $request->awbno : '';

            $query = Courier::with(['billingDetail', 'firstProduct'])->where('is_deleted', 0);

            // Apply filters based on type
            if ($type == 'pendingPickup') {
                $query->where('courier_status', 1);
            } else if ($type == 'inTransit') {
                $query->whereIn('courier_status', [3, 4, 5, 6]);
            } else if ($type == 'outForDelivery') {
                $query->where('courier_status', 7);
            } else if ($type == 'delivered') {
                $query->where('courier_status', 8);
            } else if ($type == 'cancel') {
                $query->where('courier_status', 2);
            } else if ($type == 'rto') {
                $query->where('courier_status', 9);
            } else if ($type == 'rtoInTransit') {
                $query->whereIn('courier_status', [10, 11, 12]);
            } else if ($type == 'rtoDelivered') {
                $query->where('courier_status', 13);
            } else if ($type == 'book') {
                $query->where('courier_status', 0);
            }

            // Apply AWB number filter if it exists
            if (!empty($awbno)) {
                $query->where('awb_number', $awbno);
            }

            $data = $query->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $viewUrl = route('admin.orders.show', $row->id);
                    $editUrl = route('admin.orders.edit', $row->id);
                    $btn = '<a href="' . $viewUrl . '" class="btn btn-sm btn-icon" title="View"><i class="bx bx-show"></i></a>';
                    $btn .= '<a href="' . $editUrl . '" class="btn btn-sm btn-icon" title="Edit"><i class="bx bx-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" onclick="deleteOrder(' . $row->id . ')" class="btn btn-sm btn-icon text-danger" title="Delete"><i class="bx bx-trash"></i></a>';
                    if ($row->courier_status == 0) {
                        $btn .= '<button type="button" onclick="myAjax(' . $row->order_id . ')" class="btn btn-sm btn-primary" data-order-id="' . $row->order_id . '">Ship</button>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        $type = isset($_GET['type']) ? $_GET['type'] : 'all';

        $nonShipCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 0)->where('is_deleted', '=', 0)->latest()->count();
        $pendingPickupCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 1)->where('is_deleted', '=', 0)->latest()->count();
        $inTransitCount = Courier::with(['billingDetail', 'firstProduct'])->whereIn('courier_status', [3, 4, 5, 6])->where('is_deleted', '=', 0)->latest()->count();
        $outForDeliveryCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 7)->where('is_deleted', '=', 0)->latest()->count();
        $deliveredCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 8)->where('is_deleted', '=', 0)->latest()->count();
        $rtoCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 9)->where('is_deleted', '=', 0)->latest()->count();
        $rtoInTransitCount = Courier::with(['billingDetail', 'firstProduct'])->whereIn('courier_status', [10, 11, 12])->where('is_deleted', '=', 0)->latest()->count();
        $rtoDeliveredCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 13)->where('is_deleted', '=', 0)->latest()->count();


        $cancelCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 2)->where('is_deleted', '=', 0)->latest()->count();

        $allCount = Courier::with(['billingDetail', 'firstProduct'])->latest()->where('is_deleted', '=', 0)->count();

        return view('admin.orders.shipments', compact('type', 'nonShipCount', 'cancelCount', 'allCount', 'pendingPickupCount', 'inTransitCount', 'outForDeliveryCount', 'deliveredCount', 'rtoCount', 'rtoInTransitCount', 'rtoDeliveredCount'));
    }
    public function shipmentShow(Request $request)
    {
        if (Auth::user()->type == 1) {
            abort(403, "You don't have permission to access this page.");
        }

        if ($request->ajax()) {
            $type = $request->type ?? '';
            $awbno = $request->awbno ?? '';
            $search = $request->search['value'] ?? '';

            $query = Courier::with(['billingDetail', 'firstProduct', 'vendor', 'lostCourier'])->where('is_deleted', 0);

            // Apply filters based on type
            if ($type == 'pendingPickup') {
                $query->where('courier_status', 1);
            } else if ($type == 'inTransit') {
                $query->whereIn('courier_status', [3, 4, 5, 6]);
            } else if ($type == 'outForDelivery') {
                $query->where('courier_status', 7);
            } else if ($type == 'delivered') {
                $query->where('courier_status', 8);
            } else if ($type == 'cancel') {
                $query->where('courier_status', 2);
            } else if ($type == 'rto') {
                $query->where('courier_status', 9);
            } else if ($type == 'rtoInTransit') {
                $query->whereIn('courier_status', [10, 11, 12]);
            } else if ($type == 'rtoDelivered') {
                $query->where('courier_status', 13);
            } else if ($type == 'book') {
                $query->where('courier_status', 0);
            } else if ($type == 'lost') {
                $query->where('courier_status', 15);
            }

            // Apply AWB number filter if provided
            if (!empty($awbno)) {
                $query->where(function ($q) use ($awbno) {
                    $q->where('order_id', 'like', "%$awbno%")
                        ->orWhere('awb_number', 'like', "%$awbno%")
                        ->orWhere('vendor_order_no', 'like', "%$awbno%")
                        ->orWhereHas('billingDetail', function ($q2) use ($awbno) {
                            $q2->where('first_name', 'like', "%$awbno%")
                                ->orWhere('phone', 'like', "%$awbno%");
                        })
                        ->orWhereHas('products', function ($q3) use ($awbno) {
                            $q3->where('name', 'like', "%$awbno%");
                        });
                });
            }

            // Apply additional filters from the DataTables request
            if ($filter = $request->input('filter')) {
                if (!empty($filter['start_date'])) {
                    $query->whereDate('created_at', '>=', $filter['start_date']);
                }
                if (!empty($filter['end_date'])) {
                    $query->whereDate('created_at', '<=', $filter['end_date']);
                }
                if (!empty($filter['payment_type'])) {
                    $query->where('payment_method', '=', $filter['payment_type']);
                }
                if (!empty($filter['order_ids'])) {
                    $order_ids = explode(',', $filter['order_ids']);
                    $query->whereIn('order_id', $order_ids);
                }
                if (!empty($filter['search_query'])) {
                    $search_query = $filter['search_query'];
                    $query->where(function ($q) use ($search_query) {
                        $q->where('order_id', 'like', "%$search_query%")
                            ->orWhere('awb_number', 'like', "%$search_query%")
                            ->orWhere('vendor_order_no', 'like', "%$search_query%")
                            ->orWhereHas('billingDetail', function ($q2) use ($search_query) {
                                $q2->where('first_name', 'like', "%$search_query%")
                                    ->orWhere('phone', 'like', "%$search_query%");
                            })
                            ->orWhereHas('products', function ($q3) use ($search_query) {
                                $q3->where('name', 'like', "%$search_query%");
                            });
                    });
                }
                if (!empty($filter['awb_nos'])) {
                    $awb_nos = explode(',', $filter['awb_nos']);
                    $query->whereIn('awb_number', $awb_nos);
                }
            }

            // Handle DataTables sorting
            if ($request->has('order')) {
                $order = $request->input('order')[0];
                $columnIndex = $order['column'];
                $direction = $order['dir'];

                // Map DataTables column index to database columns
                $columns = [
                    1 => 'order_id',
                    2 => 'awb_number',
                    3 => 'vendor_order_no',
                    4 => 'created_at',
                    5 => 'grand_total', // Handled separately due to computed value
                    6 => 'shipping_charges',
                    7 => 'payment_method',
                    8 => 'billing_detail.first_name',
                    9 => 'billing_detail.phone',
                    10 => 'weight',
                    11 => 'products', // Handled separately due to computed value
                    12 => 'courier_status',
                ];

                if (isset($columns[$columnIndex])) {
                    $column = $columns[$columnIndex];

                    if ($column === 'grand_total') {
                        // Sort by sum of products' total
                        $query->select('couriers.*')
                            ->leftJoin('courier_products', 'couriers.id', '=', 'courier_products.courier_id')
                            ->groupBy('couriers.id')
                            ->orderByRaw('SUM(courier_products.qty * courier_products.amount) ' . $direction);
                    } elseif ($column === 'products') {
                        // Sort by first product's name
                        $query->select('couriers.*')
                            ->leftJoin('courier_products', 'couriers.id', '=', 'courier_products.courier_id')
                            ->orderBy('courier_products.name', $direction);
                    } elseif (strpos($column, 'billing_detail.') === 0) {
                        // Sort by billing detail fields
                        $query->select('couriers.*')
                            ->leftJoin('courier_billing_details', 'couriers.id', '=', 'courier_billing_details.courier_id')
                            ->orderBy('courier_billing_details.' . str_replace('billing_detail.', '', $column), $direction);
                    } else {
                        // Sort by direct column
                        $query->orderBy($column, $direction);
                    }
                }
            } else {
                // Default sorting
                if ($type == 'delivered') {
                    $query->orderByDesc('courier_status_date')->orderByDesc('created_at');
                } else {
                    $query->orderBy('id', 'desc');
                }
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('order_id', 'like', "%{$search}%")
                                ->orWhere('vendor_order_no', 'like', "%{$search}%")
                                ->orWhere('created_at', 'like', "%{$search}%")
                                ->orWhere(function ($q4) use ($search) {
                                    $q4->whereRaw("CAST((SELECT SUM(qty*amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"]);
                                })
                                ->orWhere('awb_number', 'like', "%{$search}%")
                                ->orWhere('payment_method', 'like', "%{$search}%")
                                ->orWhere('weight', 'like', "%{$search}%")
                                ->orWhereHas('products', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('billingDetail', function ($q) use ($search) {
                                    $q->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addColumn('order_id', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    return '<a href="' . $url . '">' . $row->order_id . '</a>';
                })
                ->addColumn('normal_order_id', function ($row) {
                    return $row->order_id;
                })
                ->addColumn('awb_number', function ($row) {
                    return $row->awb_number;
                })
                ->addColumn('vendor_order_no', function ($row) {
                    return $row->vendor_order_no;
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d h:i A');
                })
                ->addColumn('expected_tat', function ($row) {
                    if (isset($row->expected_tat) && $row->expected_tat) {
                        try {
                            if ($row->expected_tat instanceof \Carbon\Carbon) {
                                return $row->expected_tat->format('Y-m-d');
                            }
                            return \Carbon\Carbon::parse($row->expected_tat)->format('Y-m-d');
                        } catch (\Exception $e) {
                            return '';
                        }
                    }
                    return '';
                })
                ->addColumn('products', function ($row) {
                    return collect($row->products)->pluck('name_qty')->implode(', ');
                })
                ->addColumn('grand_total', function ($row) {
                    return $row->grand_total ?? 0;
                })
                ->addColumn('payment_method', function ($row) {
                    return $row->payment_method;
                })
                ->addColumn('billing_detail.first_name', function ($row) {
                    return $row->billingDetail->first_name ?? '';
                })
                ->addColumn('billing_detail.phone', function ($row) {
                    return $row->billingDetail->phone ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('action', function ($row) {
                    return ''; // Action will be handled in the frontend
                })
                ->rawColumns(['order_id', 'awb_number', 'vendor_order_no', 'action', 'normal_order_id'])
                ->make(true);
        }

        $type = $request->query('type', 'all');

        $nonShipCount = Courier::where('courier_status', 0)->where('is_deleted', 0)->count();
        $pendingPickupCount = Courier::where('courier_status', 1)->where('is_deleted', 0)->count();
        $inTransitCount = Courier::whereIn('courier_status', [3, 4, 5, 6])->where('is_deleted', 0)->count();
        $outForDeliveryCount = Courier::where('courier_status', 7)->where('is_deleted', 0)->count();
        $deliveredCount = Courier::where('courier_status', 8)->where('is_deleted', 0)->count();
        $rtoCount = Courier::where('courier_status', 9)->where('is_deleted', 0)->count();
        $rtoInTransitCount = Courier::whereIn('courier_status', [10, 11, 12])->where('is_deleted', 0)->count();
        $rtoDeliveredCount = Courier::where('courier_status', 13)->where('is_deleted', 0)->count();
        $cancelCount = Courier::where('courier_status', 2)->where('is_deleted', 0)->count();
        $lostCount = Courier::where('courier_status', 15)->where('is_deleted', 0)->count();

        return view('admin.orders.shipments_new', compact('type', 'nonShipCount', 'cancelCount', 'lostCount', 'pendingPickupCount', 'inTransitCount', 'outForDeliveryCount', 'deliveredCount', 'rtoCount', 'rtoInTransitCount', 'rtoDeliveredCount'));
    }

    public function deleteShipment(Request $request)
    {
        if (Auth::user()->type == 1) {
            abort(403, "You don't have permission to access this page.");
        }
        if ($request->ajax()) {
            $type = $request->type ?? '';
            $search = $request->search['value'] ?? '';

            $query = Courier::with(['billingDetail', 'firstProduct', 'vendor'])->where('is_deleted', 1);

            // Apply additional filters from the DataTables request
            if ($filter = $request->input('filter')) {
                if (!empty($filter['start_date'])) {
                    $query->whereDate('created_at', '>=', $filter['start_date']);
                }
                if (!empty($filter['end_date'])) {
                    $query->whereDate('created_at', '<=', $filter['end_date']);
                }
                if (!empty($filter['payment_type'])) {
                    $query->where('payment_method', '=', $filter['payment_type']);
                }
                if (!empty($filter['order_ids'])) {
                    $order_ids = explode(',', $filter['order_ids']);
                    $query->whereIn('order_id', $order_ids);
                }
                if (!empty($filter['search_query'])) {
                    $search_query = $filter['search_query'];
                    $query->where(function ($q) use ($search_query) {
                        $q->where('order_id', 'like', "%$search_query%")
                            ->orWhere('awb_number', 'like', "%$search_query%")
                            ->orWhere('vendor_order_no', 'like', "%$search_query%")
                            ->orWhereHas('billingDetail', function ($q2) use ($search_query) {
                                $q2->where('first_name', 'like', "%$search_query%")
                                    ->orWhere('phone', 'like', "%$search_query%");
                            })
                            ->orWhereHas('products', function ($q3) use ($search_query) {
                                $q3->where('name', 'like', "%$search_query%");
                            });
                    });
                }
                if (!empty($filter['awb_nos'])) {
                    $awb_nos = explode(',', $filter['awb_nos']);
                    $query->whereIn('awb_number', $awb_nos);
                }
            }
            // Apply additional filters from the DataTables request

            $query->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('order_id', 'like', "%{$search}%")
                                ->orWhere('vendor_order_no', 'like', "%{$search}%")
                                ->orWhere('created_at', 'like', "%{$search}%")
                                ->orWhere(function ($q4) use ($search) {
                                    $q4->whereRaw("CAST((SELECT SUM(qty*amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"]);
                                })
                                ->orWhere('awb_number', 'like', "%{$search}%")
                                ->orWhere('payment_method', 'like', "%{$search}%")
                                ->orWhere('weight', 'like', "%{$search}%")
                                ->orWhereHas('products', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%"); // Make sure 'name' exists in your DB
                                })
                                ->orWhereHas('billingDetail', function ($q) use ($search) {
                                    $q->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addColumn('order_id', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    return '<a href="' . $url . '">' . $row->order_id . '</a>';
                })
                ->addColumn('awb_number', function ($row) {
                    return $row->awb_number;
                })
                ->addColumn('vendor_order_no', function ($row) {
                    return $row->vendor_order_no;
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->addColumn('products', function ($row) {
                    return collect($row->products)->pluck('name_qty')->implode(', ');
                })
                ->addColumn('grand_total', function ($row) {
                    return $row->grand_total ?? 0;
                })
                ->addColumn('payment_method', function ($row) {
                    return $row->payment_method;
                })
                ->addColumn('billing_detail.first_name', function ($row) {
                    return $row->billingDetail->first_name ?? '';
                })
                ->addColumn('billing_detail.phone', function ($row) {
                    return $row->billingDetail->phone ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('action', function ($row) {
                    return ''; // Action will be handled in the frontend
                })
                ->rawColumns(['order_id', 'awb_number', 'vendor_order_no', 'action'])
                ->make(true);
        }

        $type = $request->query('type', 'all');

        return view('admin.orders.delete_shipments_new', compact('type'));
    }

    /**
     * Display a listing of the NDR shipments.
     */
    public function ndrShipmentShow(Request $request)
    {
        $userType = Auth::user()->type;
        $courier_company = $request->courier_company ?? '';

        if ($request->ajax()) {
            $type = $request->type ?? '';

            $query = Courier::with(['billingDetail', 'firstProduct', 'products', 'vendor'])
                ->where('is_deleted', 0)
                ->latest()
                ->selectRaw('couriers.*, (SELECT SUM(qty * amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) as grand_total');

            if ($userType != 0) {
                $query->where('vendor_id', Auth::user()->id);
            }

            if (!empty($courier_company)) {
                $query->where('courier_company', $courier_company);
            }

            // Apply filters based on type
            if ($type == 'inTransit') {
                $query->where('ndr_status', 2)
                    ->where('courier_status', 14);
            } else if ($type == 'delivered') {
                $query->whereIn('ndr_status', [1, 2, 3, 4])
                    ->whereNotNull('ndr_type')
                    ->where('courier_status', 8);
            } else if ($type == 'rto') {
                $query->whereIn('ndr_status', [1, 2, 3, 4])
                    ->whereNotNull('ndr_type')
                    ->whereIn('courier_status', [9, 10, 11, 12, 13]);
            } else {
                $query->where('ndr_status', 1)
                    ->where('courier_status', 14);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filterColumn('order_id', function ($query, $keyword) {
                    $query->where('couriers.order_id', 'like', "%{$keyword}%");
                })
                ->filterColumn('awb_number', function ($query, $keyword) {
                    $query->where('couriers.awb_number', 'like', "%{$keyword}%");
                })
                ->filterColumn('payment_method', function ($query, $keyword) {
                    $query->where('couriers.payment_method', 'like', "%{$keyword}%");
                })
                ->filterColumn('ndr_date', function ($query, $keyword) {
                    $query->whereDate('couriers.ndr_date', $keyword);
                })
                ->filterColumn('products', function ($query, $keyword) {
                    $query->whereHas('products', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('grand_total', function ($query, $keyword) {
                    $query->whereRaw("CAST((SELECT SUM(qty * amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$keyword}%"]);
                })
                ->filterColumn('billing_detail', function ($query, $keyword) {
                    $query->whereHas('billingDetail', function ($q) use ($keyword) {
                        $q->where('first_name', 'like', "%{$keyword}%")
                            ->orWhere('phone', 'like', "%{$keyword}%")
                            ->orWhere('address_1', 'like', "%{$keyword}%")
                            ->orWhere('city', 'like', "%{$keyword}%")
                            ->orWhere('state', 'like', "%{$keyword}%")
                            ->orWhere('pin_code', 'like', "%{$keyword}%");
                    });
                })
                ->filter(function ($query) use ($request) {
                    // Date Range Filter (from hidden inputs)
                    if ($request->filled('from_date') && $request->filled('to_date')) {
                        $dateField = $request->input('date_field', 'created_at');
                        if (in_array($dateField, ['ndr_date', 'created_at', 'updated_at'])) {
                            $query->whereBetween("couriers.$dateField", [
                                $request->from_date . ' 00:00:00',
                                $request->to_date . ' 23:59:59'
                            ]);
                        }
                    }

                    // Global Search
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('couriers.order_id', 'like', "%{$search}%")
                                ->orWhere('couriers.awb_number', 'like', "%{$search}%")
                                ->orWhere('couriers.ndr_reason', 'like', "%{$search}%")
                                ->orWhereHas('billingDetail', function ($q2) use ($search) {
                                    $q2->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                })
                                ->orWhereHas('products', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->editColumn('grand_total', function ($row) {
                    return number_format($row->calculated_grand_total ?? 0, 2, '.', '');
                })
                ->addColumn('action', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    if ($row->courier_status == 0) {
                        return '<button type="button" onclick="myAjax(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Ship</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'xpressbees') {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="' . $row->order_id . '">Pickup Shipment</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'delhivery') {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'ekart') {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'amazon') {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>';
                    } else if ($row->courier_status == 2) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Order Cancel</button>';
                    } else if ($row->courier_status == 3) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
                    } else if ($row->courier_status == 4) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Pickup Done</button>';
                    } else if ($row->courier_status == 5) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">In Transit</button>';
                    } else if ($row->courier_status == 6) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Reached at Destination</button>';
                    } else if ($row->courier_status == 7) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if ($row->courier_status == 8) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>&nbsp;&nbsp;<button type="button" onclick="rtoShipment(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable mt-2" data-order-id="' . $row->order_id . '">RTO</button>&nbsp;&nbsp;<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>';
                    } else if ($row->courier_status == 9) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order created</button>';
                    } else if ($row->courier_status == 10) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
                    } else if ($row->courier_status == 11) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
                    } else if ($row->courier_status == 12) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if ($row->courier_status == 13) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
                    }
                    return '';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $type = $request->query('type', 'all');

        $countsQuery = Courier::where('is_deleted', 0);
        if ($userType != 0 && $userType != 2) {
            $countsQuery->where('vendor_id', Auth::user()->id);
        }
        if (!empty($courier_company)) {
            $countsQuery->where('courier_company', $courier_company);
        }

        $ActionRequiredCount = (clone $countsQuery)->where('ndr_status', 1)->where('courier_status', 14)->count();
        $ActionRequestedCount = (clone $countsQuery)->where('ndr_status', 2)->where('courier_status', 14)->count();
        $NDRDeliveredCount = (clone $countsQuery)->whereIn('ndr_status', [1, 2, 3, 4])->where('courier_status', 8)->whereNotNull('ndr_type')->count();
        $NDRRTOCount = (clone $countsQuery)->whereIn('ndr_status', [1, 2, 3, 4])->whereIn('courier_status', [9, 10, 11, 12, 13])->whereNotNull('ndr_type')->count();

        // Get unique courier companies for the filter
        $companiesQuery = Courier::where('is_deleted', 0)->whereNotNull('courier_company');
        if ($userType != 0 && $userType != 2) {
            $companiesQuery->where('vendor_id', Auth::user()->id);
        }
        $courierCompanies = $companiesQuery->distinct()->pluck('courier_company');

        return view('admin.orders.ndrShipments', compact('type', 'ActionRequiredCount', 'ActionRequestedCount', 'NDRDeliveredCount', 'NDRRTOCount', 'courier_company', 'courierCompanies'));
    }

    /**
     * Export NDR shipments to Excel
     */
    public function exportNdrExcel(Request $request)
    {
        $userType = Auth::user()->type;
        $courier_company = $request->courier_company ?? '';
        $type = $request->type ?? '';

        $query = Courier::with(['billingDetail', 'firstProduct', 'products', 'vendor'])
            ->where('is_deleted', 0)
            ->latest()
            ->selectRaw('couriers.*, (SELECT SUM(qty * amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) as grand_total');

        if ($userType != 0) {
            $query->where('vendor_id', Auth::user()->id);
        }

        if (!empty($courier_company)) {
            $query->where('courier_company', $courier_company);
        }

        // Apply filters based on type
        if ($type == 'inTransit') {
            $query->where('ndr_status', 2)
                ->where('courier_status', 14);
        } else if ($type == 'delivered') {
            $query->whereIn('ndr_status', [1, 2, 3, 4])
                ->whereNotNull('ndr_type')
                ->where('courier_status', 8);
        } else if ($type == 'rto') {
            $query->whereIn('ndr_status', [1, 2, 3, 4])
                ->whereNotNull('ndr_type')
                ->whereIn('courier_status', [9, 10, 11, 12, 13]);
        } else {
            $query->where('ndr_status', 1)
                ->where('courier_status', 14);
        }

        // Apply date range filters if provided
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $dateField = $request->input('date_field', 'created_at');
            if (in_array($dateField, ['ndr_date', 'created_at', 'updated_at'])) {
                $query->whereBetween("couriers.$dateField", [
                    $request->from_date . ' 00:00:00',
                    $request->to_date . ' 23:59:59'
                ]);
            }
        }

        // Apply global search if provided
        if ($search = $request->input('search_value')) {
            $query->where(function ($q) use ($search) {
                $q->where('couriers.order_id', 'like', "%{$search}%")
                    ->orWhere('couriers.awb_number', 'like', "%{$search}%")
                    ->orWhere('couriers.ndr_reason', 'like', "%{$search}%")
                    ->orWhereHas('billingDetail', function ($q2) use ($search) {
                        $q2->where('first_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('products', function ($q3) use ($search) {
                        $q3->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $filename = 'ndr-shipments-' . ($type ?: 'actionRequired') . '-' . date('Ymd-His') . '.xlsx';

        return Excel::download(
            new \App\Exports\NdrExport($query),
            $filename
        );
    }

    /**
     * Display a listing of the remittancesShow.
     */
    public function remittancesShow(Request $request)
    {
        $userType = Auth::user()->type;

        if ($request->ajax()) {
            $vendorId = $request->input('vendor_id');
            $courier_company = $request->input('courier_company');
            $from_date = $request->input('from_date');
            $to_date = $request->input('to_date');

            $query = Courier::join('users', 'couriers.vendor_id', '=', 'users.id')
                ->latest()
                ->leftJoin('courier_products', 'courier_products.courier_id', '=', 'couriers.id')
                ->select([
                    'couriers.id as courier_id',
                    'couriers.order_id',
                    'couriers.awb_number',
                    'couriers.courier_company',
                    'couriers.courier_status as courier_status_code',
                    'couriers.updated_at',
                    'couriers.bank_transaction_id',
                    'couriers.remittances_status',
                    'couriers.transaction_image',
                    'couriers.created_at',
                    'users.name as seller_name',
                    'users.email as seller_email',
                    DB::raw('SUM(couriers.cod_amt * courier_products.qty) as product_amount')
                ])
                ->where('couriers.payment_method', 'COD')
                ->where('couriers.is_deleted', 0)
                ->whereIn('couriers.courier_status', [8, 13])
                ->groupBy(
                    'couriers.id',
                    'couriers.order_id',
                    'couriers.awb_number',
                    'couriers.courier_company',
                    'couriers.courier_status',
                    'couriers.updated_at',
                    'couriers.created_at',
                    'couriers.bank_transaction_id',
                    'couriers.remittances_status',
                    'couriers.transaction_image',
                    'users.name',
                    'users.email'
                );

            // Apply filters
            if ($userType != 0 && $userType != 2) {
                $query->where('couriers.vendor_id', Auth::user()->id);
            } elseif (!empty($vendorId)) {
                $query->where('couriers.vendor_id', $vendorId);
            }

            if (!empty($courier_company)) {
                $query->where('couriers.courier_company', $courier_company);
            }

            if (!empty($from_date) && !empty($to_date)) {
                $query->whereBetween('couriers.updated_at', [
                    \Carbon\Carbon::parse($from_date)->startOfDay(),
                    \Carbon\Carbon::parse($to_date)->endOfDay()
                ]);
            } elseif (!empty($from_date)) {
                $query->whereDate('couriers.updated_at', '>=', $from_date);
            } elseif (!empty($to_date)) {
                $query->whereDate('couriers.updated_at', '<=', $to_date);
            }

            $query->latest('couriers.created_at');

            return DataTables::of($query)
                ->addIndexColumn()
                ->filterColumn('order_id', function ($query, $keyword) {
                    $query->where('couriers.order_id', 'like', "%{$keyword}%");
                })
                ->filterColumn('seller_details', function ($query, $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->where('users.name', 'like', "%{$keyword}%")
                            ->orWhere('users.email', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('awb_number', function ($query, $keyword) {
                    $query->where('couriers.awb_number', 'like', "%{$keyword}%");
                })
                ->filterColumn('product_amount', function ($query, $keyword) {
                    $query->whereRaw('(SELECT SUM(cp.qty * couriers.cod_amt) FROM courier_products cp WHERE cp.courier_id = couriers.id) like ?', ["%{$keyword}%"]);
                })
                ->filterColumn('delivery_date', function ($query, $keyword) {
                    $query->whereDate('couriers.updated_at', $keyword);
                })
                ->filterColumn('courier_status', function ($query, $keyword) {
                    if (stripos('Delivered', $keyword) !== false) {
                        $query->where('couriers.courier_status', 8);
                    } elseif (stripos('RTO Delivered', $keyword) !== false) {
                        $query->where('couriers.courier_status', 13);
                    } else {
                        $query->where('couriers.remittances_status', 'like', "%{$keyword}%");
                    }
                })
                ->addColumn('order_id', fn($row) => $row->order_id ?? '')
                ->addColumn('seller_name', fn($row) => $row->seller_name ?? '')
                ->addColumn('seller_email', fn($row) => $row->seller_email ?? '')
                ->addColumn(
                    'delivery_date',
                    fn($row) =>
                    $row->updated_at ? \Carbon\Carbon::parse($row->updated_at)->format('d-m-Y') : ''
                )
                ->addColumn('product_amount', fn($row) => $row->product_amount ?? 0)
                ->addColumn(
                    'courier_details',
                    fn($row) => ($row->courier_company ?? 'N/A') . '<br/>' . ($row->awb_number ?? 'N/A')
                )
                ->addColumn('courier_status', function ($row) {
                    return match ((int)$row->courier_status_code) {
                        8  => '<span class="badge bg-success">Delivered</span>',
                        13 => '<span class="badge bg-success">RTO Delivered</span>',
                        default => '<span class="badge bg-secondary">Unknown</span>',
                    };
                })
                ->addColumn('transaction_id', fn($row) => $row->bank_transaction_id ?? '')
                ->addColumn('action', function ($row) {
                    if ($row->remittances_status === 'Pending') {
                        return '<button type="button" onclick="showRemittancesModel('
                            . $row->courier_id . ')" class="btn btn-outline-primary btn-sm">Add Remittances</button>';
                    }
                    $url = asset('storage/remittances_img/' . $row->transaction_image);
                    return '<button type="button" class="btn btn-success btn-sm">Completed</button>'
                        . '&nbsp;<a href="' . $url . '" target="_blank"><i class="fa fa-file"></i></a>';
                })
                ->rawColumns(['courier_details', 'courier_status', 'action'])
                ->make(true);
        }

        $allVendorData = DB::table('users')->where('type', 1)->get();
        $courierCompanies = Courier::where('payment_method', 'COD')
            ->where('is_deleted', 0)
            ->whereIn('courier_status', [8, 13])
            ->whereNotNull('courier_company')
            ->distinct()
            ->pluck('courier_company');

        return view('admin.orders.remittances', compact('allVendorData', 'courierCompanies'));
    }
    public function remittancesDetailVednorShow(Request $request)
    {
        // dd($date);
        $userType = Auth::user()->type;
        if ($request->ajax()) {
            $date = isset($request->date) ? $request->date : '';

            $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct'])
                ->whereHas('courier', function ($q) use ($date) {
                    $q->where('payment_method', 'COD')
                        ->where('is_deleted', 0);

                    $q->where('vendor_id', Auth::user()->id);
                    // $q->where('status', 'done');
                    // $q->whereIn('next_remittance', [2]);
                    $q->where('date', date('Y-m-d', strtotime($date)));
                });

            $data = $query->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $viewUrl = route('admin.orders.show', $row->id);
                    $editUrl = route('admin.orders.edit', $row->id);
                    $btn = '<a href="' . $viewUrl . '" class="btn btn-sm btn-icon" title="View"><i class="bx bx-show"></i></a>';
                    $btn .= '<a href="' . $editUrl . '" class="btn btn-sm btn-icon" title="Edit"><i class="bx bx-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" onclick="deleteOrder(' . $row->id . ')" class="btn btn-sm btn-icon text-danger" title="Delete"><i class="bx bx-trash"></i></a>';
                    if ($row->courier_status == 0) {
                        $btn .= '<button type="button" onclick="myAjax(' . $row->id . ')" class="btn btn-sm btn-primary" data-order-id="' . $row->id . '">Ship</button>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        $remittance_type = isset($_GET['date']) ? $_GET['date'] : '';

        return view('admin.orders.vendor_remittances', compact('remittance_type'));
    }

    /**
     * report.
     */
    public function report(Request $request)
    {
        $type = isset($_GET['type']) ? $_GET['type'] : 'all';

        $nonShipCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 0)->latest()->count();
        $pendingPickupCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 1)->latest()->count();
        $inTransitCount = Courier::with(['billingDetail', 'firstProduct'])->whereIn('courier_status', [3, 4, 5, 6])->latest()->count();
        $outForDeliveryCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 7)->latest()->count();
        $deliveredCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 8)->latest()->count();


        $cancelCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 2)->latest()->count();
        $allCount = Courier::with(['billingDetail', 'firstProduct'])->latest()->count();

        return view('admin.orders.reports', compact('type', 'nonShipCount', 'cancelCount', 'allCount', 'pendingPickupCount', 'inTransitCount', 'outForDeliveryCount', 'deliveredCount'));
    }

    public function dailyReport(Request $request)
    {
        if ($request->ajax()) {
            $type = isset($request->type) ? $request->type : '';
            $getDate = isset($request->range) ? $request->range : '';
            $dateArray = explode('-', $getDate);
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d', strtotime('-30 days'));
            if (isset($dateArray[0])) {
                $dateArray1 = explode('/', $dateArray[0]);
                $startDate = trim($dateArray1[2]) . '-' . trim($dateArray1[1]) . '-' . trim($dateArray1[0]);
            }

            if (isset($dateArray[1])) {
                $dateArray2 = explode('/', $dateArray[1]);
                $endDate = trim($dateArray2[2]) . '-' . trim($dateArray2[1]) . '-' . trim($dateArray2[0]);
            }
            //     echo $startDate.' = '.$endDate;
            //     $period = new DatePeriod(
            //         new DateTime('2010-10-01'),
            //         new DateInterval('P1D'),
            //         new DateTime('2010-10-05')
            //    );
            //     echo "<pre>";print_r($dateArray);die;

            if ($type == 'pendingPickup') {
                $data = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 1)->latest()->get();
            } else if ($type == 'inTransit') {
                $data = Courier::with(['billingDetail', 'firstProduct'])->whereIn('courier_status', [3, 4, 5, 6])->latest()->get();
            } else if ($type == 'outForDelivery') {
                $data = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 7)->latest()->get();
            } else if ($type == 'delivered') {
                $data = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 8)->latest()->get();
            } else {
                $data = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 0)->latest()->get();
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $viewUrl = route('admin.orders.show', $row->id);
                    $editUrl = route('admin.orders.edit', $row->id);
                    $btn = '<a href="' . $viewUrl . '" class="btn btn-sm btn-icon" title="View"><i class="bx bx-show"></i></a>';
                    $btn .= '<a href="' . $editUrl . '" class="btn btn-sm btn-icon" title="Edit"><i class="bx bx-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" onclick="deleteOrder(' . $row->id . ')" class="btn btn-sm btn-icon text-danger" title="Delete"><i class="bx bx-trash"></i></a>';
                    if ($row->courier_status == 0) {
                        $btn .= '<button type="button" onclick="myAjax(' . $row->id . ')" class="btn btn-sm btn-primary" data-order-id="' . $row->id . '">Ship</button>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    // delivery order pickup count count
    public function deliveryShipmentCount()
    {
        $userType = Auth::user()->type;

        if ($userType == 0) {
            $courierDetailSql = "SELECT id FROM `couriers` WHERE courier_status=1 AND courier_company='delhivery'";
        } else {
            $courierDetailSql = "SELECT id FROM `couriers` WHERE courier_status=1 AND courier_company='delhivery' AND vendor_id=" . Auth::user()->id;
        }

        $courierDetails = DB::select($courierDetailSql);
        // echo "<pre>";print_r($courierDetails);die;
        if (empty($courierDetails)) {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Data Not Found"
            );
        } else {
            $reponse = array(
                'status' => true,
                'data' => array(
                    'count' => count($courierDetails)
                ),
                'message' => "Shipment Found successfully"
            );
        }
        return $reponse;
    }

    // vendor order show - Use index method instead for unified functionality
    public function vendorOrder(Request $request)
    {
        // Redirect to unified index method
        return $this->index($request);
    }

    public function vendorShipmentShow(Request $request)
    {
        $userId = Auth::id();
        if ($request->ajax()) {
            $type = $request->type ?? '';
            $awbno = $request->awbno ?? '';
            $search = $request->search['value'] ?? '';

            $query = Courier::with(['billingDetail', 'firstProduct'])
                ->where('is_deleted', 0)
                ->where('vendor_id', $userId);

            // Apply filters based on type
            if ($type == 'pendingPickup') {
                $query->where('courier_status', 1);
            } else if ($type == 'inTransit') {
                $query->whereIn('courier_status', [3, 4, 5, 6]);
            } else if ($type == 'outForDelivery') {
                $query->where('courier_status', 7);
            } else if ($type == 'delivered') {
                $query->where('courier_status', 8);
            } else if ($type == 'cancel') {
                $query->where('courier_status', 2);
            } else if ($type == 'rto') {
                $query->where('courier_status', 9);
            } else if ($type == 'rtoInTransit') {
                $query->whereIn('courier_status', [10, 11, 12]);
            } else if ($type == 'rtoDelivered') {
                $query->where('courier_status', 13);
            } else if ($type == 'book') {
                $query->where('courier_status', 0);
            }

            // Apply AWB number filter if provided
            if (!empty($awbno)) {
                $query->where('awb_number', $awbno);
            }

            // Apply additional filters from the DataTables request
            if ($filter = $request->input('filter')) {
                if (!empty($filter['start_date'])) {
                    $query->whereDate('created_at', '>=', $filter['start_date']);
                }
                if (!empty($filter['end_date'])) {
                    $query->whereDate('created_at', '<=', $filter['end_date']);
                }
                if (!empty($filter['payment_type'])) {
                    $query->where('payment_method', '=', $filter['payment_type']);
                }
                if (!empty($filter['order_ids'])) {
                    $order_ids = explode(',', $filter['order_ids']);
                    $query->whereIn('order_id', $order_ids);
                }
                if (!empty($filter['search_query'])) {
                    $search_query = $filter['search_query'];
                    $query->where(function ($q) use ($search_query) {
                        $q->where('order_id', 'like', "%$search_query%")
                            ->orWhere('awb_number', 'like', "%$search_query%")
                            ->orWhere('vendor_order_no', 'like', "%$search_query%")
                            ->orWhereHas('billingDetail', function ($q2) use ($search_query) {
                                $q2->where('first_name', 'like', "%$search_query%")
                                    ->orWhere('phone', 'like', "%$search_query%");
                            })
                            ->orWhereHas('products', function ($q3) use ($search_query) {
                                $q3->where('name', 'like', "%$search_query%");
                            });
                    });
                }
                if (!empty($filter['awb_nos'])) {
                    $awb_nos = explode(',', $filter['awb_nos']);
                    $query->whereIn('awb_number', $awb_nos);
                }
            }

            if ($type == 'delivered') {
                $query->orderByDesc('courier_status_date')->orderByDesc('created_at');
            } else {
                $query->orderBy('id', 'desc');
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('order_id', 'like', "%{$search}%")
                                ->orWhere('vendor_order_no', 'like', "%{$search}%")
                                ->orWhere('created_at', 'like', "%{$search}%")
                                ->orWhere(function ($q4) use ($search) {
                                    $q4->whereRaw("CAST((SELECT SUM(qty*amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"]);
                                })
                                ->orWhere('awb_number', 'like', "%{$search}%")
                                ->orWhere('payment_method', 'like', "%{$search}%")
                                ->orWhere('weight', 'like', "%{$search}%")
                                ->orWhereHas('products', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('billingDetail', function ($q) use ($search) {
                                    $q->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addColumn('order_id', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    return '<a href="' . $url . '">' . $row->order_id . '</a>';
                })
                ->addColumn('normal_order_id', function ($row) {
                    return $row->order_id;
                })
                ->addColumn('awb_number', function ($row) {
                    return $row->awb_number;
                })
                ->addColumn('vendor_order_no', function ($row) {
                    return $row->vendor_order_no;
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d h:i A');
                })
                ->addColumn('products', function ($row) {
                    return collect($row->products)->pluck('name_qty')->implode(', ');
                })
                ->addColumn('grand_total', function ($row) {
                    return $row->grand_total ?? 0;
                })
                ->addColumn('payment_method', function ($row) {
                    return $row->payment_method;
                })
                ->addColumn('billing_detail.first_name', function ($row) {
                    return $row->billingDetail->first_name ?? '';
                })
                ->addColumn('billing_detail.phone', function ($row) {
                    return $row->billingDetail->phone ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('action', function ($row) {
                    $viewUrl = route('admin.orders.show', $row->id);
                    $cloneUrl = route('admin.orders.create', ['clone_id' => $row->id]);

                    $cloneBtn = '<a href="' . $cloneUrl . '" class="btn btn-sm btn-icon" title="Clone"><i class="bx bx-copy"></i></a>';

                    if ($row->courier_status == 0) {
                        return $cloneBtn . '<button type="button" onclick="openShipModal(' . $row->id . ')" class="btn btn-outline-primary shipnowbtn btn-sm" data-order-id="' . $row->id . '">Ship</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'xpressbee') {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="' . $row->order_id . '">Pickup Shipment</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'delhivery') {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>';
                    } else if ($row->courier_status == 2) {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-danger shipnowbtn btn-sm btn-disable">Order Cancelled</button>';
                    } else if ($row->courier_status == 3) {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
                    } else if ($row->courier_status == 4) {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Pickup Done</button>';
                    } else if ($row->courier_status == 5) {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">In Transit</button>';
                    } else if ($row->courier_status == 6) {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Reached at Destination</button>';
                    } else if ($row->courier_status == 7) {
                        return $cloneBtn . '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if ($row->courier_status == 8) {
                        return $cloneBtn . '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>&nbsp;&nbsp;<button type="button" onclick="rtoShipment(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable mt-2" data-order-id="' . $row->order_id . '">RTO</button>&nbsp;&nbsp;<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>';
                    } else if ($row->courier_status == 9) {
                        return $cloneBtn . '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order created</button>';
                    } else if ($row->courier_status == 10) {
                        return $cloneBtn . '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
                    } else if ($row->courier_status == 11) {
                        return $cloneBtn . '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
                    } else if ($row->courier_status == 12) {
                        return $cloneBtn . '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if ($row->courier_status == 13) {
                        return $cloneBtn . '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
                    }
                    return $cloneBtn;
                    return '';
                })
                ->rawColumns(['order_id', 'awb_number', 'vendor_order_no', 'action', 'normal_order_id'])
                ->make(true);
        }
        $type = isset($_GET['type']) ? $_GET['type'] : 'all';

        $nonShipCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 0)->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();
        $pendingPickupCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 1)->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();
        $inTransitCount = Courier::with(['billingDetail', 'firstProduct'])->whereIn('courier_status', [3, 4, 5, 6])->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();
        $outForDeliveryCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 7)->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();
        $deliveredCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 8)->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();
        $rtoCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 9)->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();
        $rtoInTransitCount = Courier::with(['billingDetail', 'firstProduct'])->whereIn('courier_status', [10, 11, 12])->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();
        $rtoDeliveredCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 13)->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();

        $cancelCount = Courier::with(['billingDetail', 'firstProduct'])->where('courier_status', '=', 2)->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->latest()->count();

        $allCount = Courier::with(['billingDetail', 'firstProduct'])->latest()->where('vendor_id', '=', $userId)->where('is_deleted', '=', 0)->count();

        return view('admin.orders.vendorShipments', compact('type', 'nonShipCount', 'cancelCount', 'allCount', 'pendingPickupCount', 'inTransitCount', 'outForDeliveryCount', 'deliveredCount', 'rtoCount', 'rtoInTransitCount', 'rtoDeliveredCount'));
    }

    public function deleteOrder(Request $request)
    {
        $idString = $request->input('id');
        $ids = explode(',', $idString);
        $successCount = 0;
        $failedCount = 0;

        foreach ($ids as $orderId) {
            $response = DB::transaction(function () use ($orderId) {
                $courier = Courier::find($orderId);
                if (!$courier) {
                    return false;
                }

                $courierCompany = strtolower($courier->courier_company ?? '');
                $awbNumber = $courier->awb_number;
                $result = ['status' => true];

                // If courier company and AWB exist then call courier partner's cancel shipment API
                if (!empty($courierCompany) && !empty($awbNumber)) {
                    try {
                        switch ($courierCompany) {
                            case 'xpressbees':
                                $xpressbeeService = new \App\Services\XpressbeeShipmentService();
                                $result = $xpressbeeService->cancelShipment($awbNumber, $courier->id);
                                break;
                            case 'delhivery':
                                if ($courier->courier_category === 'B2B') {
                                    $delhiveryB2BService = new \App\Services\DelhiveryB2BShipmentService();
                                    $result = $delhiveryB2BService->cancelShipment($courier->lrnum ?? $awbNumber);
                                } else {
                                    $delhiveryService = new \App\Services\DelhiveryShipmentService();
                                    $result = $delhiveryService->cancelShipment($awbNumber);
                                }
                                break;
                            case 'ekart':
                                $ekartService = new \App\Services\EkartShipmentService();
                                $ekartService->setCourierName('ekart');
                                $result = $ekartService->cancelShipment($awbNumber, $courier->id);
                                break;
                            case 'dtdc':
                                $dtdcService = new \App\Services\DTDCShipmentService();
                                $result = $dtdcService->cancelShipment($awbNumber, $courier->id);
                                break;
                            case 'amazon':
                                $amazonService = new \App\Services\Amazonservice();
                                $result = $amazonService->cancelShipment($courier->shipping_id);
                                break;
                            case 'shadowfax':
                                $shadowfaxService = new \App\Services\Shadowfaxservice();
                                $result = $shadowfaxService->cancelShipment($awbNumber);
                                break;
                            default:
                                $result = ['status' => true];
                        }
                    } catch (\Throwable $e) {
                        Log::warning("Courier cancellation exception for Order ID {$courier->order_id} ({$courierCompany}): " . $e->getMessage());
                        $result = ['status' => false, 'message' => $e->getMessage()];
                    }

                    // Check for common carrier responses indicating shipment is already cancelled
                    $cancelMsg = strtolower($result['message'] ?? '');
                    if (str_contains($cancelMsg, 'already cancelled') || 
                        str_contains($cancelMsg, 'already in cancel') || 
                        str_contains($cancelMsg, 'already been cancelled') ||
                        str_contains($cancelMsg, 'not found') ||
                        str_contains($cancelMsg, 'record not found')) {
                        $result['status'] = true;
                    }
                }

                // If courier status is in transit or out for delivery (5, 6, 7), mark as RTO
                if (in_array($courier->courier_status, [5, 6, 7])) {
                    $result = ['status' => true];
                }

                // Professional fallback: If courier API cancellation failed (e.g. carrier network down, API error, invalid token)
                // but order has NOT been delivered (status is 0, 1, 3, or 4), allow cancellation locally so order doesn't get stuck forever
                $courierApiFailed = empty($result['status']);
                if ($courierApiFailed && in_array($courier->courier_status, [0, 1, 2, 3, 4])) {
                    Log::warning("Courier partner cancellation returned error for Order ID {$courier->order_id} ({$courierCompany}), proceeding with local cancellation: " . ($result['message'] ?? 'Unknown'));
                    $courier->error = 'Carrier cancel response: ' . ($result['message'] ?? 'Failed at courier');
                    $result['status'] = true;
                }

                // If cancel success OR no courier then proceed with cancellation
                if ($result['status']) {
                    $oldStatus = $courier->courier_status;

                    // Handle RTO charge deduction if order status is 5 or 6 and rto_disabled is enabled
                    $this->handleRtoDeductionForCancelledOrder($courier, $oldStatus);

                    // Refund shipping charges if status is 0, 1, 3, or 4
                    if (in_array($oldStatus, [0, 1, 3, 4])) {
                        $refundAmount = floatval($courier->shipping_charges);

                        if ($refundAmount > 0) {
                            $vendor = User::find($courier->vendor_id);
                            if ($vendor) {
                                // Update vendor balance
                                $vendor->wallet_balance = ($vendor->wallet_balance ?? 0) + $refundAmount;
                                $vendor->save();

                                // Create Passbook Entry
                                Passbook::create([
                                    'user_id' => $vendor->id,
                                    'description' => "Order Cancelled Refund (Order ID: {$courier->order_id})",
                                    'credit' => $refundAmount,
                                    'debit' => 0,
                                    'balance' => $vendor->wallet_balance,
                                    'courier_id' => $courier->id,
                                ]);

                                Log::info('Order Cancelled Refund processed', [
                                    'order_id' => $courier->order_id,
                                    'vendor_id' => $vendor->id,
                                    'amount' => $refundAmount,
                                    'old_status' => $oldStatus
                                ]);
                            }
                        }
                    }

                    // Conditional COD refund for status 5 & 7
                    if (in_array($oldStatus, [5, 7]) && strtoupper($courier->payment_method) === 'COD') {
                        $vendorId = $courier->vendor_id;
                        $companyName = $courier->courier_company;

                        // Map company name as per VendorRateHelper logic
                        $searchCompany = strtolower($companyName);
                        if (str_contains($searchCompany, 'ekart')) $searchCompany = 'Ekart Logistics';
                        if (str_contains($searchCompany, 'amazon')) $searchCompany = 'Amazon Shipping';
                        if (str_contains($searchCompany, 'xpressbees')) $searchCompany = 'Xpressbees';
                        if (str_contains($searchCompany, 'delhivery b2b')) $searchCompany = 'Delhivery B2B';
                        else if (str_contains($searchCompany, 'delhivery air')) $searchCompany = 'Delhivery Air';
                        else if (str_contains($searchCompany, 'delhivery')) $searchCompany = 'Delhivery Surface';
                        if (str_contains($searchCompany, 'dtdc air')) $searchCompany = 'DTDC AIR';
                        else if (str_contains($searchCompany, 'dtdc')) $searchCompany = 'DTDC Surface';

                        // Get the vendor's assigned rate cart or fallback to default
                        $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
                        $rateCart = null;
                        if ($assignment && !$assignment->is_custom) {
                            $rateCart = RateCart::find($assignment->rate_cart_id);
                        } else {
                            $rateCart = RateCart::where('status', 1)->first();
                        }

                        if ($rateCart) {
                            $rateItem = $rateCart->items()
                                ->where('company_name', 'LIKE', "%$searchCompany%")
                                ->first();

                            // If cod_disabled is 1, refund cod_charges
                            if ($rateItem && $rateItem->cod_disabled == 1) {
                                $refundCodAmount = floatval($courier->cod_charges);

                                if ($refundCodAmount > 0) {
                                    $vendor = User::find($vendorId);
                                    if ($vendor) {
                                        $vendor->wallet_balance = ($vendor->wallet_balance ?? 0) + $refundCodAmount;
                                        $vendor->save();

                                        Passbook::create([
                                            'user_id' => $vendor->id,
                                            'description' => "Order Cancelled COD Refund (Order ID: {$courier->order_id})",
                                            'credit' => $refundCodAmount,
                                            'debit' => 0,
                                            'balance' => $vendor->wallet_balance,
                                            'courier_id' => $courier->id,
                                        ]);

                                        Log::info('Order COD Refund processed', [
                                            'order_id' => $courier->order_id,
                                            'vendor_id' => $vendor->id,
                                            'amount' => $refundCodAmount,
                                            'old_status' => $oldStatus
                                        ]);
                                    }
                                }
                            }
                        }
                    }

                    $oldStatus = $courier->courier_status;
                    $newStatus = in_array($oldStatus, [5, 6, 7]) ? 9 : 2;
                    $courier->courier_status = $newStatus;
                    $courier->save();

                    // Shopify Cancel API logic
                    if (in_array($oldStatus, [0, 1, 3, 4]) && !empty($courier->shopify_id)) {
                        $integration = \App\Models\ShopifyIntegration::where('user_id', $courier->vendor_id)->where('is_active', true)->first();
                        if ($integration) {
                            $shopifyService = app(\App\Services\ShopifyService::class);
                            $shopifyService->cancelOrder($integration, $courier->shopify_id);
                        }
                    }

                    \App\Models\TrackingHistory::create([
                        'courier_id' => $courier->id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'status_message' => $newStatus == 9 ? 'Order Marked as RTO' : 'Order Cancelled',
                        'tracking_data' => ['event' => $newStatus == 9 ? 'order_rto' : 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
                    ]);
                    return true;
                }
                return false;
            });

            if ($response) {
                $successCount++;
            } else {
                $failedCount++;
            }
        }

        if ($successCount > 0) {
            $msg = count($ids) > 1 ? "$successCount orders cancelled successfully." : "Order cancelled successfully.";
            if ($failedCount > 0) {
                $msg .= " ($failedCount failed)";
            }
            return response()->json([
                'status' => true,
                'message' => $msg
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Order cancel failed.'
        ]);
    }

    public function deleteMultipleOrder(Request $request)
    {
        $resonse = DB::transaction(function () use ($request) {
            $ids = '';
            for ($i = 0; $i < count($request->id); $i++) {
                if ($i == count($request->id) - 1) {
                    $ids .= $request->id[$i];
                } else {
                    $ids .= $request->id[$i] . ',';
                }
            }

            $delhiveryOrderSql = "update `couriers` set is_deleted=1 WHERE couriers.id IN (" . $ids . ")";
            $delhiveryCourier = DB::select($delhiveryOrderSql);
            return true;
        });

        if ($resonse == true) {
            return 1;
        }

        return 0;
    }

    // parameter delete
    public function parameterDeleteMultipleOrder(Request $request)
    {
        $resonse = DB::transaction(function () use ($request) {
            $ids = '';
            for ($i = 0; $i < count($request->id); $i++) {
                if ($i == count($request->id) - 1) {
                    $ids .= $request->id[$i];
                } else {
                    $ids .= $request->id[$i] . ',';
                }
            }

            $delhiveryOrderSql = "DELETE FROM `couriers` WHERE couriers.id IN (" . $ids . ")";
            $delhiveryCourier = DB::select($delhiveryOrderSql);
            return true;
        });

        if ($resonse == true) {
            return 1;
        }

        return 0;
    }
    // parameter delete

    // restore delete multiple order
    public function restoreDeleteMultipleOrder(Request $request)
    {
        $resonse = DB::transaction(function () use ($request) {
            $ids = '';
            for ($i = 0; $i < count($request->id); $i++) {
                if ($i == count($request->id) - 1) {
                    $ids .= $request->id[$i];
                } else {
                    $ids .= $request->id[$i] . ',';
                }
            }

            $delhiveryOrderSql = "UPDATE `couriers` SET is_deleted=0 WHERE couriers.id IN (" . $ids . ")";
            $delhiveryCourier = DB::select($delhiveryOrderSql);
            return true;
        });

        if ($resonse == true) {
            return 1;
        }

        return 0;
    }

    // sjr add for print multiple invoice 17-11-2023
    public function invoicePrintAll()
    {
        $orderId = $_GET['orderId'];

        $courierDetailSqlNew = "SELECT * FROM `couriers` WHERE couriers.id IN (" . $orderId . ")";
        $courier = DB::select($courierDetailSqlNew);

        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");
        // echo "<pre>";print_r($courier);die;
        return view('admin.orders.showAllInvoice', compact('courier', 'settingData'));
    }
    // sjr end

    // sjr add for print multiple invoice 17-11-2023
    public function printPickList()
    {
        $orderId = $_GET['orderId'];

        // $courierDetailSqlNew="SELECT * FROM `couriers` WHERE couriers.id IN (".$orderId.")";
        $courierDetailSqlNew = "SELECT *,SUM(qty) as total_qty FROM `courier_products` WHERE courier_id IN(" . $orderId . ") GROUP BY name";
        $courier = DB::select($courierDetailSqlNew);

        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");
        // echo "<pre>";print_r($courier);die;
        return view('admin.orders.showPickupList', compact('courier', 'settingData'));
    }
    // sjr end

    // sjr add show Shipment Summary report
    // public function shipmentSummaryReport(Request $request)
    // {
    //     $data = array();
    //     if ($request->isMethod('post'))
    //     {
    //         $selectedFields = $request->input('fields', []);

    //         // Fetch your data based on ShipmentType or other filters
    //         $query = Courier::with(['billingDetail', 'products'])->where('is_deleted', 0);

    //         if (auth()->user()->type == 1) {
    //             $vendorId = auth()->user()->id;
    //             $query->where('vendor_id', $vendorId);
    //         }

    //         // Filter by date range
    //         if ($request->has('date_range') && !empty($request->input('date_range'))) {
    //             $dateRange = explode(' - ', $request->input('date_range'));
    //             if (count($dateRange) === 2) {
    //                 $startDate = date('Y-m-d 00:00:00', strtotime($dateRange[0]));
    //                 $endDate = date('Y-m-d 23:59:59', strtotime($dateRange[1]));
    //                 $query->whereBetween('created_at', [$startDate, $endDate]);
    //             }
    //         } else {
    //             $startDate = now()->startOfMonth()->format('Y-m-d 00:00:00');
    //             $endDate = now()->endOfMonth()->format('Y-m-d 23:59:59');
    //             $query->whereBetween('created_at', [$startDate, $endDate]);
    //         }

    //         $data = $query->latest()->get();

    //         foreach ($data as $courier) {
    //             $courier->product_summary = $courier->products->map(function ($product) {
    //                 return $product['name'] . ' (' . $product['qty'] . ')';
    //             })->implode(', ');

    //             $courier->total_qty = $courier->products->sum('qty');
    //         }
    //         // Store data in session
    //         $request->session()->put('shipment_summary_data', $data);
    //         $request->session()->put('shipment_summary_fields', $selectedFields);
    //         return redirect()->route('admin.orders.downloadShipmentSummary');
    //     }

    //     return view('admin.orders.shipmentSummaryReport',compact('data'));
    // }
    // public function shipmentSummaryReport(Request $request)
    // {
    //     $data = array();
    //     if ($request->isMethod('post'))
    //     {
    //         $selectedFields = $request->input('fields', []);

    //         // Fetch your data based on ShipmentType or other filters
    //         $query = Courier::with(['billingDetail', 'products'])->where('is_deleted', 0);

    //         if (auth()->user()->type == 1) {
    //             $vendorId = auth()->user()->id;
    //             $query->where('vendor_id', $vendorId);
    //         }

    //         // Filter by date range
    //         if ($request->has('date_range') && !empty($request->input('date_range'))) {
    //             $dateRange = explode(' - ', $request->input('date_range'));
    //             if (count($dateRange) === 2) {
    //                 $startDate = date('Y-m-d 00:00:00', strtotime($dateRange[0]));
    //                 $endDate = date('Y-m-d 23:59:59', strtotime($dateRange[1]));
    //                 $query->whereBetween('created_at', [$startDate, $endDate]);
    //             }
    //         } else {
    //             $startDate = now()->startOfMonth()->format('Y-m-d 00:00:00');
    //             $endDate = now()->endOfMonth()->format('Y-m-d 23:59:59');
    //             $query->whereBetween('created_at', [$startDate, $endDate]);
    //         }

    //         $data = $query->latest()->get();

    //         foreach ($data as $courier) {
    //             $courier->product_summary = $courier->products->map(function ($product) {
    //                 return $product['name'] . ' (' . $product['qty'] . ')';
    //             })->implode(', ');

    //             $courier->total_qty = $courier->products->sum('qty');
    //         }
    //         // Store data in session
    //         $request->session()->put('shipment_summary_data', $data);
    //         $request->session()->put('shipment_summary_fields', $selectedFields);

    //         return redirect()->route('admin.orders.showBlankPage');
    //     }

    //     return view('admin.orders.shipmentSummaryReport', compact('data'));
    // }

    public function shipmentSummaryReport(Request $request)
    {
        $data = array();
        if ($request->isMethod('post')) {
            $selectedFields = $request->input('fields', []);

            // Fetch your data based on ShipmentType or other filters
            $query = Courier::with(['billingDetail', 'products'])->where('is_deleted', 0);

            if (auth()->user()->type == 1) {
                $vendorId = auth()->user()->id;
                $query->where('vendor_id', $vendorId);
            }

            // Filter by date range
            if ($request->has('date_range') && !empty($request->input('date_range'))) {
                $dateRange = explode(' - ', $request->input('date_range'));
                if (count($dateRange) === 2) {
                    $startDate = date('Y-m-d 00:00:00', strtotime($dateRange[0]));
                    $endDate = date('Y-m-d 23:59:59', strtotime($dateRange[1]));
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
            } else {
                $startDate = now()->startOfMonth()->format('Y-m-d 00:00:00');
                $endDate = now()->endOfMonth()->format('Y-m-d 23:59:59');
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            $data = $query->latest()->get();

            foreach ($data as $courier) {
                $courier->product_summary = $courier->products->map(function ($product) {
                    return $product['name'] . ' (' . $product['qty'] . ')';
                })->implode(', ');

                $courier->total_qty = $courier->products->sum('qty');
            }
            // Store data in session
            $request->session()->put('shipment_summary_data', $data);
            $request->session()->put('shipment_summary_fields', $selectedFields);

            $returnUrl = url()->previous();
            $request->session()->put('return_url', $returnUrl);

            return redirect()->route('admin.orders.showBlankPage');
        }

        return view('admin.orders.shipmentSummaryReport', compact('data'));
    }

    public function downloadShipmentSummary(Request $request)
    {
        $data = $request->session()->get('shipment_summary_data');
        $selectedFields = $request->session()->get('shipment_summary_fields');

        if (!$data) {
            return redirect()->back()->with('error', 'No data available for download.');
        }

        $request->session()->forget(['shipment_summary_data', 'shipment_summary_fields', 'return_url']);

        return Excel::download(new ShipmentSummaryExport($data, $selectedFields), 'shipment_summary.xlsx');
    }

    public function showBlankPage(Request $request)
    {
        $data = $request->session()->get('shipment_summary_data');
        $selectedFields = $request->session()->get('shipment_summary_fields', []);
        $returnUrl = $request->session()->get('return_url', route('admin.shipmentSummaryReport'));

        if (!$data) {
            $query = Courier::with(['billingDetail', 'products'])->where('is_deleted', 0);

            if (auth()->user()->type == 1) {
                $vendorId = auth()->user()->id;
                $query->where('vendor_id', $vendorId);
            }

            $startDate = now()->startOfMonth()->format('Y-m-d 00:00:00');
            $endDate = now()->endOfMonth()->format('Y-m-d 23:59:59');
            $query->whereBetween('created_at', [$startDate, $endDate]);

            $data = $query->latest()->get();

            foreach ($data as $courier) {
                $courier->product_summary = $courier->products->map(function ($product) {
                    return $product['name'] . ' (' . $product['qty'] . ')';
                })->implode(', ');

                $courier->total_qty = $courier->products->sum('qty');
            }

            $request->session()->put('shipment_summary_data', $data);
            $request->session()->put('shipment_summary_fields', $selectedFields);
        }

        return view('admin.orders.blank', compact('returnUrl', 'data', 'selectedFields'));
    }
    // sjr end

    // sjr add for Add Remittances
    public function addRemittances(Request $request)
    {
        $this->validate($request, [
            'transactionId' => 'required',
        ]);

        $resonse = DB::transaction(function () use ($request) {
            if ($request->hasFile('transactionSlipImage')) {
                $image = $request->transactionSlipImage;
                $logo1 = $image->getClientOriginalName();
                $image->storeAs('public/remittances_img', $logo1);
                $request->transactionSlipImage = $logo1;
            } else {
                $request->transactionSlipImage = "NULL";
            }

            if ($request->remittancesType == 'all') {
                if ($request->next_remittance == 'today')
                    $delhiveryOrderSql = "update `couriers` set transaction_image='" . $request->transactionSlipImage . "',remittances_status='Completed',bank_transaction_id='" . $request->transactionId . "',remittances_payment_date='" . date('Y-m-d H:i:s') . "',next_remittance=2 WHERE couriers.id IN (" . $request->remittancesOrderId . ")";
                else
                    $delhiveryOrderSql = "update `couriers` set transaction_image='" . $request->transactionSlipImage . "',remittances_status='Completed',bank_transaction_id='" . $request->transactionId . "',remittances_payment_date='" . date('Y-m-d H:i:s') . "',next_remittance=2 WHERE couriers.id IN (" . $request->remittancesOrderId . ")";
                $delhiveryCourier = DB::select($delhiveryOrderSql);

                // Get the awb_number for this orderId
                $couriers = DB::table('couriers')->whereIn('id', explode(',', $request->remittancesOrderId))->get();

                foreach ($couriers as $courier) {
                    $awbNumber = $courier->awb_number ?? null;
                    if ($awbNumber) {
                        $delhiveryOrderSql = "update `remittances` set status='done' WHERE awb = ?";
                        DB::update($delhiveryOrderSql, [$awbNumber]);
                    }
                }
                // Get the awb_number for this orderId
            } else {
                $courier = new Courier();
                $courier = Courier::find($request->remittancesOrderId);
                $courier->transaction_image = $request->transactionSlipImage;
                $courier->remittances_status = 'Completed';
                $courier->bank_transaction_id = $request->transactionId;

                // if($request->next_remittance == 'today')
                $courier->next_remittance = '2';

                $courier->remittances_payment_date = date('Y-m-d H:i:s');
                $courier->save();

                // Get the awb_number for this orderId
                $courier = DB::table('couriers')->where('id', $request->remittancesOrderId)->first();
                $awbNumber = $courier ? $courier->awb_number : null;

                if ($awbNumber) {
                    $delhiveryOrderSql = "update `remittances` set status='done' WHERE awb = ?";
                    $delhiveryCourier = DB::update($delhiveryOrderSql, [$awbNumber]);
                }
                // Get the awb_number for this orderId
            }
            return true;
        });

        if ($resonse == true) {
            $reponse = array(
                'status' => true,
                'data' => array(),
                'message' => "Remittances detail added successfully."
            );
        } else {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Something Went Wrong."
            );
        }

        return $reponse;
    }
    // sjr end

    // sjr add for Add Remittances
    public function todayExpectedRemittance(Request $request)
    {
        $validatedData = $request->validate([
            '*' => 'integer|exists:couriers,id',
        ]);

        $resonse = DB::transaction(function () use ($request) {
            $orderIds = $request->json()->all();
            foreach ($orderIds as $orderId) {
                $order = Courier::find($orderId);
                if ($order) {
                    $delhiveryOrderSql = "update `couriers` set next_remittance='1' WHERE id = " . $orderId;
                    $delhiveryCourier = DB::select($delhiveryOrderSql);

                    // Get the awb_number for this orderId
                    $courier = DB::table('couriers')->where('id', $orderId)->first();
                    $awbNumber = $courier ? $courier->awb_number : null;

                    // Update remittances table with status='today' for this awb_number
                    if ($awbNumber) {
                        $delhiveryOrderSql = "update `remittances` set status='today' WHERE awb = ?";
                        $delhiveryCourier = DB::update($delhiveryOrderSql, [$awbNumber]);
                    }
                }
            }
            return true;
        });

        if ($resonse == true) {
            $reponse = array(
                'status' => true,
                'data' => array(),
                'message' => "Today Expected Remittance added successfully."
            );
        } else {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Something Went Wrong."
            );
        }

        return $reponse;
    }
    // sjr end

    public function fetchNdr()
    {
        try {
            \Artisan::call('get:ndr-list');
            return response()->json([
                'status' => true,
                'message' => 'NDR records fetched successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching NDR records: ' . $e->getMessage()
            ]);
        }
    }

    public function downloadRemittances(Request $request)
    {
        $userType = Auth::user()->type;
        $remittance_type = $request->input('remittance_type', '');
        // $vendorId = $request->input('vendor_id');

        $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct'])
            ->whereHas('courier', function ($q) use ($remittance_type) {
                $q->where('payment_method', 'COD')
                    ->where('is_deleted', 0);

                $q->where('vendor_id', Auth::user()->id);
                $q->where('status', 'done');
                $q->whereIn('next_remittance', [2]);
                $q->where('date', date('Y-m-d', strtotime($remittance_type)));
            });

        $data = $query->latest()->get();

        return Excel::download(new RemittanceExport($data), 'remittances.xlsx');
    }

    public function downloadRemittancesPdf($date)
    {
        // Static data based on the provided image
        $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct'])
            ->whereHas('courier', function ($q) use ($date) {
                $q->where('payment_method', 'COD')
                    ->where('is_deleted', 0);

                $q->where('vendor_id', Auth::user()->id);
                $q->where('status', 'done');
                $q->whereIn('next_remittance', [2]);
                $q->where('date', date('Y-m-d', strtotime($date)));
            });

        $data = $query->latest()->get();
        // dd($data);
        //
        $delivered = [];
        $returned = [];

        $totalCodAmount = 0;
        $totalRtoAmount = 0;
        $totalCourierChargeDelivered = 0;
        $totalCourierChargeReturned = 0;

        foreach ($data as $item) {
            $commonData = [
                'booking_date' => \Carbon\Carbon::parse($item->created_at)->format('d/m/Y'),
                'consignment_no' => $item->courier->awb_number,
                'receiver' => $item->courier->billingDetail->first_name . ' ' . $item->courier->billingDetail->last_name,
                'pincode' => $item->courier->billingDetail->pin_code,
                'shipping_mode' => $item->courier->transport_mode,
                'weight' => $item->courier->weight . ' gm',
                'cod_charge' => $item->courier->grand_total,
                'courier_charge' => $item->shipping_charge,
            ];

            if ($item->courier->courier_status == 8) {
                // Delivered
                $delivered[] = array_merge($commonData, [
                    'refundal_amount' => $item->courier->grand_total - $item->shipping_charge,
                ]);
                $totalCodAmount += (int) $item->courier->grand_total;
                $totalCourierChargeDelivered += (int) $item->shipping_charge;
            } elseif (in_array($item->courier->courier_status, [9, 10, 11, 12, 13, 14])) {
                // Returned/rejected
                $returned[] = array_merge($commonData, [
                    'return_charge' => 0,
                ]);
                $totalRtoAmount += (int) $item->courier->grand_total;
                $totalCourierChargeReturned += (int) $item->shipping_charge;
            }
        }

        // Use first item for top-level info
        $first = $data->first();

        $remittanceData = [
            'remittance_id' => $first->courier->bank_transaction_id ?? '',
            'vendor_firm_name' => Auth::user()->name ?? '',
            'remittance_date' => \Carbon\Carbon::parse($first->date)->format('d/m/Y'),
            'total_consignments' => $data->count(),
            'returned_rejected_consignments' => $returned,
            'delivered_consignments' => $delivered,
            'rto_consignment_charge' => $totalCourierChargeReturned,
            'delivered_consignment_charge' => $totalCourierChargeDelivered,
            'total_return_rejected_consignments' => count($returned),
            'total_delivered_consignments' => count($delivered),
            'return_extra_charge' => 0,
            'total_cod_amount' => number_format($totalCodAmount),
            'total_rto_amount' => number_format($totalRtoAmount),
            'final_remittance_amount' => $totalCodAmount - ($totalCourierChargeDelivered + $totalCourierChargeReturned),
        ];
        //

        // dd($remittanceData);die;
        // $remittanceData = [
        //     'remittance_id' => '17890416131050',
        //     'vendor_firm_name' => 'Ali',
        //     'remittance_date' => '16/04/2025',
        //     'total_consignments' => 7,
        //     'returned_rejected_consignments' => [
        //         [
        //             'booking_date' => '24/03/2025',
        //             'consignment_no' => '32653810870531',
        //             'receiver' => 'ANUSURI',
        //             'pincode' => '533232',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1399',
        //             'courier_charge' => '140',
        //             'return_charge' => '70',
        //         ],
        //         [
        //             'booking_date' => '24/03/2025',
        //             'consignment_no' => '32653810870402',
        //             'receiver' => 'SANDIP CHOUHAN',
        //             'pincode' => '260005',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '1000 gm',
        //             'cod_charge' => '5000',
        //             'courier_charge' => '245',
        //             'return_charge' => '70',
        //         ],
        //     ],
        //     'delivered_consignments' => [
        //         [
        //             'booking_date' => '14/03/2025\n12:00:00 AM',
        //             'consignment_no' => '32653810874090\n100',
        //             'receiver' => 'DEEP DASGUPTA\n550',
        //             'pincode' => '799002',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1300',
        //             'courier_charge' => '160',
        //             'refundal_amount' => '1140',
        //         ],
        //         [
        //             'booking_date' => '14/07/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811075874\n100',
        //             'receiver' => 'NIKHIL\n1400',
        //             'pincode' => '201005',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '2300',
        //             'courier_charge' => '140',
        //             'refundal_amount' => '2160',
        //         ],
        //         [
        //             'booking_date' => '14/08/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811076832\n100',
        //             'receiver' => 'MARIF ALI\n550',
        //             'pincode' => '277232',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1400',
        //             'courier_charge' => '140',
        //             'refundal_amount' => '1260',
        //         ],
        //         [
        //             'booking_date' => '14/09/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811077893\n100.',
        //             'receiver' => 'RAM DHARMEDDI\n600',
        //             'pincode' => '530006',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1700',
        //             'courier_charge' => '140',
        //             'refundal_amount' => '1560',
        //         ],
        //         [
        //             'booking_date' => '14/10/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811078066\n100.',
        //             'receiver' => 'AMARNATH\n1000',
        //             'pincode' => '272151',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '1000 gm',
        //             'cod_charge' => '2000',
        //             'courier_charge' => '180',
        //             'refundal_amount' => '1820',
        //         ],
        //     ],
        //     'rto_consignment_charge' => '385',
        //     'delivered_consignment_charge' => '760',
        //     'total_return_rejected_consignments' => 2,
        //     'total_delivered_consignments' => 5,
        //     'return_extra_charge' => '0',
        //     'total_cod_amount' => '8,700',
        //     'final_remittance_amount' => '7555',
        // ];

        // Read the logo file and encode it as a data URI
        $generalSetting = \App\Models\GeneralSetting::first();
        $logoFile = ($generalSetting && $generalSetting->company_logo) ? 'img/' . $generalSetting->company_logo : 'img/logo-dark.png';
        $logoPath = public_path($logoFile);
        if (!file_exists($logoPath)) {
            $logoPath = public_path('img/logo-dark.png');
        }
        $logoData = file_get_contents($logoPath);
        $logoBase64 = base64_encode($logoData);
        $logoMime = mime_content_type($logoPath);
        $logoDataUri = 'data:' . $logoMime . ';base64,' . $logoBase64;

        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");
        $pdf = PDF::loadView('admin.remittances.remittance_pdf', compact('remittanceData', 'logoDataUri', 'settingData'));
        // Show PDF in browser for testing
        // return $pdf->stream('remittance_' . date('Y-m-d', strtotime($date)) . '.pdf');
        return $pdf->download('remittance_' . date('Y-m-d', strtotime($date)) . '.pdf');
    }

    public function verifyVendorOrderNo(Request $request)
    {
        $vendorId = $request->input('vendor_id');
        $vendorOrderNo = $request->input('vendor_order_no');
        $response = ['success' => false, 'message' => ''];

        if (!$vendorId || !$vendorOrderNo) {
            $response['message'] = __('Invalid vendor ID or order number.');
            return response()->json($response);
        }

        // Get the latest range for this vendor
        $vendorRange = DB::table('vendor_ranges')
            ->where('user_id', $vendorId)
            ->where('is_deleted', 0)
            ->orderByDesc('id')
            ->first();

        if (!$vendorRange) {
            $response['message'] = __('No Vendor Range Defined. Please Add a Range.');
            return response()->json($response);
        }

        // Check if number is within range
        if ($vendorOrderNo < $vendorRange->start_range || $vendorOrderNo > $vendorRange->end_range) {
            $response['message'] = __('Vendor order number must be between ') . $vendorRange->start_range . __(' and ') . $vendorRange->end_range;
            return response()->json($response);
        }

        // Check if number is in unavailable range
        if (!empty($vendorRange->unavailable_range)) {
            $unavailableNumbers = explode(',', $vendorRange->unavailable_range);
            if (in_array($vendorOrderNo, $unavailableNumbers)) {
                $response['message'] = __('This vendor order number is unavailable.');
                return response()->json($response);
            }
        }

        // Check if number is already used
        $existingOrder = DB::table('couriers')
            ->where('vendor_id', $vendorId)
            ->where('vendor_order_no', $vendorOrderNo)
            ->first();

        if ($existingOrder) {
            $response['message'] = __('This vendor order number is already in use.');
            return response()->json($response);
        }

        $response['success'] = true;
        return response()->json($response);
    }

    /**
     * Update shipping charges via AJAX
     */
    public function updateShippingCharges(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:couriers,id',
            'shipping_charges' => 'required|numeric|min:0',
        ]);

        $courier = Courier::find($request->id);
        $courier->shipping_charges = $request->shipping_charges;
        $courier->save();

        return response()->json([
            'status' => true,
            'message' => __('Shipping charges updated successfully.'),
        ]);
    }

    /**
     * Update weight via AJAX
     */
    public function updateWeight(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:couriers,id',
            'weight' => 'required|numeric|min:0',
        ]);

        $courier = Courier::find($request->id);
        // $courier->weight = $request->weight * 1000;
        $courier->weight = (ceil($request->weight * 2) / 2) * 1000;
        $courier->save();

        return response()->json([
            'status' => true,
            'message' => __('Weight updated successfully.'),
        ]);
    }

    public function updateField(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:couriers,id',
                'field' => 'required|string',
                'value' => 'required',
            ]);

            $courier = Courier::find($request->id);
            $field = $request->field;
            $value = $request->value;

            // Handle specific field logic
            if ($field == 'weight') {
                $courier->weight = (ceil($value * 2) / 2) * 1000;
            } elseif ($field == 'grand_total') {
                // grand_total is usually computed but if stored:
                $courier->$field = $value;
            } else {
                $courier->$field = $value;
            }

            $courier->save();

            return response()->json([
                'status' => true,
                'message' => __(':field updated successfully.', ['field' => ucfirst(str_replace('_', ' ', $field))]),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function bulkOrder()
    {
        return view('admin.orders.bulk-order');
    }

    // public function downloadBulkOrderSample()
    // {
    //     $filePath = public_path('samples/bulk_order_sample.csv');
    //     $headers = ['Content-Type: text/csv'];

    //     if (file_exists($filePath)) {
    //         return response()->download($filePath, 'bulk_order_sample.csv', $headers);
    //     }

    //     return redirect()->back()->with('error', 'Sample file not found.');
    // }

    public function downloadBulkOrderSample()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="bulk_order_sample.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, [
                'Order Type',
                'courier category',
                'Vendor Name',
                'First Name',
                'Last Name',
                'Company Name',
                'Address',
                'Pin Code',
                'City',
                'State',
                'Phone',
                'Alternative_phoneno',
                'GST Number',
                'Product',
                'Quantity',
                'Amount(Rs.)',
                'SKU',
                'Weight(in KG)',
                'Length',
                'Breadth',
                'Height',
                'Seller Name',
            ]);

            // Add sample data - COD example
            fputcsv($file, [
                'COD',
                'B2B',
                'Sample Vendor',
                'John',
                'Doe',
                'Sample Company',
                '123 Main Street',
                '123456',
                'Mumbai',
                'Maharashtra',
                '9876543210',
                '9876543211',
                '22AAAAA0000A1Z5',
                'Sample Product',
                '1',
                '500.00',
                'SKU001',
                '1.5',
                '20',
                '15',
                '10',
                ''
            ]);

            // Add sample data - Prepaid example
            fputcsv($file, [
                'Prepaid',
                'B2C',
                'Sample Vendor 2',
                'Jane',
                'Smith',
                'Another Company',
                '456 Second Street',
                '654321',
                'Delhi',
                'Delhi',
                '9876543211',
                '9876543212',
                '33BBBBB0000B2Z6',
                'Another Product',
                '2',
                '750.00',
                'SKU002',
                '2.0',
                '25',
                '20',
                '15',
                ''
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // public function processBulkOrderForImport(Request $request)
    // {
    //     if (Auth::user()->type == 1) {
    //         return response()->json(['error' => "You don't have permission to access this page."], 403);
    //     }

    //     $validator = Validator::make($request->all(), [
    //         'csv_file' => 'required|mimes:csv,txt|max:2048',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['error' => $validator->errors()->first()], 422);
    //     }

    //     $file = $request->file('csv_file');
    //     $file_path = $file->getRealPath();

    //     $csv_data = array_map('str_getcsv', file($file_path));
    //     $header = array_shift($csv_data);
    //     // Normalize headers: trim spaces, remove quotes, standardize spacing
    //     $header = array_map(function($h) {
    //         $h = trim($h, " \t\n\r\0\x0B\"'");
    //         $h = preg_replace('/\s+/', ' ', $h);
    //         return $h;
    //     }, $header);
    //     \Log::info('Normalized Header:', $header);
    //     $processed_data = [];

    //     $rules = [
    //         'Order Type' => 'required|in:COD,Prepaid',
    //         'Vendor Name' => 'nullable|string',
    //         'First Name' => 'required|string|max:255',
    //         'Last Name' => 'nullable|string|max:255',
    //         'Company Name' => 'nullable|string|max:255',
    //         'Address' => 'required|string',
    //         'Pin Code' => 'required|string|max:10',
    //         'City' => 'required|string|max:255',
    //         'State' => 'required|string|max:255',
    //         'Phone' => 'required|string|max:15',
    //         'GST Number' => 'nullable|string|max:100',
    //         'Product' => 'required|string',
    //         'Quantity' => 'required|integer|min:1',
    //         'Amount(Rs.)' => 'required|numeric|min:0',
    //         'SKU' => 'nullable|string|max:254',
    //         'Weight(in KG)' => 'required|numeric|min:0',
    //         'Length' => 'required|numeric|min:0',
    //         'Breadth' => 'required|numeric|min:0',
    //         'Height' => 'required|numeric|min:0',
    //     ];

    //     foreach ($csv_data as $rowIndex => $row) {
    //         if (count($header) != count($row)) {
    //             $processed_data[] = [
    //                 'data' => array_pad($row, count($header), ''),
    //                 'errors' => ['Row has incorrect number of columns.'],
    //             ];
    //             continue;
    //         }
    //         $rowData = array_combine($header, $row);

    //         // Map 'Amount(Rs.)' to 'Amount' to avoid Laravel validation issues
    //         if (isset($rowData['Amount(Rs.)'])) {
    //             $rowData['Amount'] = trim($rowData['Amount(Rs.)']);
    //             if ($rowData['Amount'] !== '') {
    //                 $rowData['Amount'] = is_numeric($rowData['Amount']) ? $rowData['Amount'] + 0 : $rowData['Amount'];
    //             }
    //             // unset($rowData['Amount(Rs.)']);
    //             \Log::info('Amount Value (casted):', [$rowData['Amount']]);
    //         }
    //         // Cast other numeric fields
    //         $numericFields = ['Quantity', 'Weight(in KG)', 'Length', 'Breadth', 'Height'];
    //         foreach ($numericFields as $field) {
    //             if (isset($rowData[$field])) {
    //                 $rowData[$field] = trim($rowData[$field]);
    //                 if ($rowData[$field] !== '') {
    //                     $rowData[$field] = is_numeric($rowData[$field]) ? $rowData[$field] + 0 : $rowData[$field];
    //                 }
    //                 \Log::info("$field Value (casted):", [$rowData[$field]]);
    //             }
    //         }
    //         \Log::info('Full RowData:', $rowData);

    //         // Add custom attribute mapping for error message
    //         $attributes = [
    //             'Amount' => 'Amount(Rs.)'
    //         ];
    //         $rules = [
    //             'Order Type' => 'required|in:COD,cod,PRIPAID,prepaid,Prepaid',
    //             'Vendor Name' => 'nullable|string',
    //             'First Name' => 'required|string|max:255',
    //             'Last Name' => 'nullable|string|max:255',
    //             'Company Name' => 'nullable|string|max:255',
    //             'Address' => 'required|string',
    //             'Pin Code' => 'required|string|max:10',
    //             'City' => 'required|string|max:255',
    //             'State' => 'required|string|max:255',
    //             'Phone' => 'required|string|max:15',
    //             'GST Number' => 'nullable|string|max:100',
    //             'Product' => 'required|string',
    //             'Quantity' => 'required|numeric|min:1',
    //             'Amount' => 'required|numeric|min:0',
    //             'SKU' => 'nullable|string|max:254',
    //             'Weight(in KG)' => 'required|numeric|min:0',
    //             'Length' => 'required|numeric|min:0',
    //             'Breadth' => 'required|numeric|min:0',
    //             'Height' => 'required|numeric|min:0',
    //         ];
    //         $validator = Validator::make($rowData, $rules, [], $attributes);
    //         if ($validator->fails()) {
    //             \Log::info('Validation Error Keys:', array_keys($validator->errors()->toArray()));
    //             \Log::info('Validation Errors:', $validator->errors()->all());
    //         }

    //         $processed_data[] = [
    //             'data' => $rowData,
    //             'errors' => $validator->fails() ? $validator->errors()->all() : null,
    //         ];
    //     }
    //     $vendors = User::where('type', 1)->orderBy('id', 'desc')->get(['id', 'name']);
    //     return response()->json(['data' => $processed_data, 'header' => $header,'vendors' => $vendors,]);
    // }

    public function processBulkOrderForImport(Request $request)
    {
        // Accept both 'csv_file' (custom) and 'file' (Dropzone default)
        $fileField = $request->hasFile('csv_file') ? 'csv_file' : 'file';

        $validator = Validator::make($request->all(), [
            $fileField => 'required|mimes:csv,txt|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $file = $request->file($fileField);
        $file_path = $file->getRealPath();

        $csv_data = array_map('str_getcsv', file($file_path));
        $header = array_shift($csv_data);
        // Normalize headers: trim spaces, remove quotes, standardize spacing
        $header = array_map(function ($h) {
            $h = trim($h, " \t\n\r\0\x0B\"'");
            $h = preg_replace('/\s+/', ' ', $h);
            return $h;
        }, $header);
        \Log::info('Normalized Header:', $header);
        $processed_data = [];

        $rules = [
            'Order Type' => 'required|in:COD,cod,PREPAID,prepaid,Prepaid',
            'courier category' => 'nullable|string',
            'Vendor Name' => 'nullable|string',
            'First Name' => 'required|string|max:255',
            'Last Name' => 'nullable|string|max:255',
            'Company Name' => 'nullable|string|max:255',
            'Address' => 'required|string',
            'Pin Code' => 'required|string|max:10',
            'City' => 'nullable|string|max:255',
            'State' => 'nullable|string|max:255',
            'Phone' => 'required|string|max:15',
            'Alternative_phoneno' => 'required|string|max:15',
            'GST Number' => 'nullable|string|max:100',
            'Product' => 'required|string',
            'Quantity' => 'required|numeric|min:1',
            'Amount' => 'required|numeric|min:0',
            'SKU' => 'nullable|string|max:254',
            'Weight(in KG)' => 'required|numeric|min:0',
            'Length' => 'required|numeric|min:0',
            'Breadth' => 'required|numeric|min:0',
            'Height' => 'required|numeric|min:0',
        ];

        foreach ($csv_data as $rowIndex => $row) {
            if (count($header) != count($row)) {
                $processed_data[] = [
                    'data' => array_pad($row, count($header), ''),
                    'errors' => ['Row has incorrect number of columns.'],
                ];
                continue;
            }
            $rowData = array_combine($header, $row);

            // Map 'Amount(Rs.)' to 'Amount' to avoid Laravel validation issues
            if (isset($rowData['Amount(Rs.)'])) {
                $rowData['Amount'] = trim($rowData['Amount(Rs.)']);
                if ($rowData['Amount'] !== '') {
                    $rowData['Amount'] = is_numeric($rowData['Amount']) ? $rowData['Amount'] + 0 : $rowData['Amount'];
                }
                \Log::info('Amount Value (casted):', [$rowData['Amount']]);
            }

            // Cast other numeric fields
            $numericFields = ['Quantity', 'Weight(in KG)', 'Length', 'Breadth', 'Height'];
            foreach ($numericFields as $field) {
                if (isset($rowData[$field])) {
                    $rowData[$field] = trim($rowData[$field]);
                    if ($rowData[$field] !== '') {
                        $rowData[$field] = is_numeric($rowData[$field]) ? $rowData[$field] + 0 : $rowData[$field];
                    }
                    \Log::info("$field Value (casted):", [$rowData[$field]]);
                }
            }

            // Fetch City and State using Pin Code
            if (isset($rowData['Pin Code'])) {

                $excelCity  = $rowData['City']  ?? '';
                $excelState = $rowData['State'] ?? '';

                $pincodeResponse = getCityState(trim($rowData['Pin Code']));

                // If getCityState returns array
                $pincodeData = is_array($pincodeResponse)
                    ? $pincodeResponse
                    : $pincodeResponse->getData(true);

                // API value has priority, else Excel value
                $rowData['City'] = !empty($pincodeData['city'])
                    ? $pincodeData['city']
                    : $excelCity;

                $rowData['State'] = !empty($pincodeData['state'])
                    ? $pincodeData['state']
                    : $excelState;

                \Log::info('City/State resolved for Pin Code ' . $rowData['Pin Code'], [
                    'API_City'    => $pincodeData['city'] ?? null,
                    'API_State'   => $pincodeData['state'] ?? null,
                    'Final_City'  => $rowData['City'],
                    'Final_State' => $rowData['State'],
                ]);
            }

            \Log::info('Full RowData:', $rowData);

            // Add custom attribute mapping for error message
            $attributes = [
                'Amount' => 'Amount(Rs.)'
            ];

            $validator = Validator::make($rowData, $rules, [], $attributes);
            if ($validator->fails()) {
                \Log::info('Validation Error Keys:', array_keys($validator->errors()->toArray()));
                \Log::info('Validation Errors:', $validator->errors()->all());
            }

            $processed_data[] = [
                'data' => $rowData,
                'errors' => $validator->fails() ? $validator->errors()->all() : null,
            ];
        }

        $vendors = User::where('type', 1)->orderBy('id', 'desc')->get(['id', 'name']);
        return response()->json(['data' => $processed_data, 'header' => $header, 'vendors' => $vendors]);
    }

    public function importProcessedOrders(Request $request)
    {

        $orders = $request->input('orders');
        $warehouseId = $request->input('warehouse_id');
        $importedCount = 0;
        $errorCount = 0;
        $validationErrors = [];
        $successOrders = [];
        $failedOrders = [];

        // Validation rules from CourierRequest
        $rules = [
            'order_id' => 'required|string|max:254|unique:couriers,order_id',
            'courier_category' => 'nullable|string|max:254',
            'payment_method' => 'required|in:COD,prepaid',
            'shipping_name' => 'required|string|max:254',
            'seller_name' => 'nullable|string|min:3',
            'shipping_company_name' => 'nullable|string|max:254',
            'shipping_address_1' => 'required',
            'shipping_address_2' => 'nullable',
            'shipping_pincode' => 'required',
            'shipping_city' => 'required|string|max:254',
            'shipping_state' => 'required|string|max:254',
            'shipping_phone' => 'required|string|regex:/^[0-9]{10}$/|max:10',
            'shipping_alternative_phoneno' => 'required|string|regex:/^[0-9]{10}$/|max:10',
            'billing_name' => 'required|string|max:254',
            'billing_company_name' => 'nullable|string|max:254',
            'billing_address_1' => 'required',
            'billing_address_2' => 'nullable',
            'billing_pincode' => 'required|string|max:254',
            'billing_city' => 'required|string|max:254',
            'billing_state' => 'required|string|max:254',
            'billing_phone' => 'required|string|regex:/^[0-9]{10}$/|max:10',
            'billing_alternative_phoneno' => 'required|string|regex:/^[0-9]{10}$/|max:10',
            'billing_gst_number' => 'nullable|string|max:100',
            'weight' => 'required|numeric|min:0',
            'length' => 'required|numeric|min:0',
            'breadth' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'volumetric_weight' => 'nullable|numeric|min:0',
            'vol_weight' => 'nullable|numeric|min:0',
            'shipping_charges' => 'nullable|numeric|min:0',
            'cod_charges' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ];

        // Add warehouse_id validation if provided
        if ($warehouseId) {
            $rules['warehouse_id'] = 'required|exists:warehouses,id';
        }

        foreach (
            $orders as $orderData
        ) {
            // Generate unique order_id for each order
            do {
                $orderId = time() . rand(1000, 9999);
            } while (\App\Models\Courier::where('order_id', $orderId)->exists());
            $orderData['order_id'] = $orderId;
            $uniqueKey = isset($orderData['unique_key']) ? $orderData['unique_key'] : $orderId;
            $orderData['courier_category'] = $orderData['courier category'] ?? $orderData['courier_category'] ?? null;

            // Normalize payment method from Order Type
            $orderType = strtolower(trim($orderData['Order Type'] ?? 'COD'));
            if (in_array($orderType, ['cod'])) {
                $orderData['payment_method'] = 'COD';
            } elseif (in_array($orderType, ['prepaid', 'prpaid'])) {
                $orderData['payment_method'] = 'prepaid';
            } else {
                $orderData['payment_method'] = 'COD'; // Default fallback
            }
            $orderData['shipping_name'] = $orderData['First Name'] ?? '';
            $orderData['seller_name'] = $orderData['Seller Name'] ?? '';
            $orderData['shipping_company_name'] = $orderData['Company Name'] ?? '';
            $orderData['shipping_address_1'] = $orderData['Address'] ?? '';
            $orderData['shipping_pincode'] = $orderData['Pin Code'] ?? '';
            $orderData['shipping_city'] = $orderData['City'] ?? '';
            $orderData['shipping_state'] = $orderData['State'] ?? '';
            $orderData['shipping_phone'] = $orderData['Phone'] ?? '';
            $orderData['shipping_alternative_phoneno'] = $orderData['Alternative_phoneno'] ?? '';
            $orderData['billing_name'] = $orderData['First Name'] ?? '';
            $orderData['billing_company_name'] = $orderData['Company Name'] ?? '';
            $orderData['billing_address_1'] = $orderData['Address'] ?? '';
            $orderData['billing_pincode'] = $orderData['Pin Code'] ?? '';
            $orderData['billing_city'] = $orderData['City'] ?? '';
            $orderData['billing_state'] = $orderData['State'] ?? '';
            $orderData['billing_phone'] = $orderData['Phone'] ?? '';
            $orderData['billing_alternative_phoneno'] = $orderData['Alternative_phoneno'] ?? '';
            $orderData['billing_gst_number'] = $orderData['GST Number'] ?? null;
            $orderData['weight'] = $orderData['Weight(in KG)'] ?? 0;
            $orderData['length'] = $orderData['Length'] ?? 0;
            $orderData['breadth'] = $orderData['Breadth'] ?? 0;
            $orderData['height'] = $orderData['Height'] ?? 0;
            // Calculate volumetric_weight and vol_weight as per JS logic
            $length = floatval($orderData['length'] ?? 0);
            $breadth = floatval($orderData['breadth'] ?? 0);
            $height = floatval($orderData['height'] ?? 0);
            $sum = $length * $breadth * $height;
            $totalsum = $sum / 5000;
            $volumetric_weight = $totalsum * 1000; // in grams
            $orderData['volumetric_weight'] = round($volumetric_weight);
            if (intval($totalsum) > 0) {
                $orderData['vol_weight'] = number_format($totalsum, 2, '.', '');
            } else {
                $orderData['vol_weight'] = round($volumetric_weight);
            }
            $orderData['shipping_charges'] = 0;
            $orderData['cod_charges'] = 0;
            $orderData['tax_amount'] = 0;
            $orderData['discount'] = 0;
            // $orderData['seller_name'] = $orderData['Vendor Name'] ?? '';
            $orderData['warehouse_id'] = $warehouseId;

            // Vendor order number logic
            $vendor_order_no = null;
            $vendor = null;
            if (!empty($orderData['Vendor Name'])) {
                $vendor = \App\Models\User::where('name', $orderData['Vendor Name'])->first();
                // if ($vendor) {
                //     // Get the latest range for this vendor
                //     $vendorRange = \DB::table('vendor_ranges')
                //         ->where('user_id', $vendor->id)
                //         ->where('is_deleted', 0)
                //         ->orderByDesc('id')
                //         ->first();
                //     if ($vendorRange) {
                //         // Get all used vendor order numbers for this vendor
                //         $usedNumbers = \DB::table('couriers')
                //             ->where('vendor_id', $vendor->id)
                //             ->whereNotNull('vendor_order_no')
                //             ->pluck('vendor_order_no')
                //             ->toArray();
                //         // Handle not_use_range values
                //         $notUseRange = [];
                //         if (!empty($vendorRange->unavailable_range)) {
                //             $notUseRange = array_map('intval', explode(',', $vendorRange->unavailable_range));
                //         }
                //         $unavailableNumbers = array_unique(array_merge($usedNumbers, $notUseRange));
                //         $startRange = $vendorRange->start_range;
                //         $endRange = $vendorRange->end_range;
                //         $nextNumber = $startRange;
                //         while ($nextNumber <= $endRange) {
                //             if (!in_array($nextNumber, $unavailableNumbers)) {
                //                 break;
                //             }
                //             $nextNumber++;
                //         }
                //         if ($nextNumber <= $endRange) {
                //             $vendor_order_no = $nextNumber;
                //         } else {
                //             $errorCount++;
                //             $failedOrders[] = [
                //                 'unique_key' => $uniqueKey,
                //                 'errors' => ['No available numbers in the current vendor range. Please add a new range.'],
                //                 'row_data' => $orderData
                //             ];
                //             continue;
                //         }
                //     } else {
                //         $errorCount++;
                //         $failedOrders[] = [
                //             'unique_key' => $uniqueKey,
                //             'errors' => ['No Vendor Range Defined. Please Add a Range.'],
                //             'row_data' => $orderData
                //         ];
                //         continue;
                //     }
                // } else {
                //     $errorCount++;
                //     $failedOrders[] = [
                //         'unique_key' => $uniqueKey,
                //         'errors' => ['Vendor not found for Vendor Name: ' . $orderData['Vendor Name']],
                //         'row_data' => $orderData
                //     ];
                //     continue;
                // }
            }
            $orderData['vendor_order_no'] = $vendor_order_no;

            $validator = \Validator::make($orderData, $rules);
            if ($validator->fails()) {
                $errorCount++;
                $failedOrders[] = [
                    'unique_key' => $uniqueKey,
                    'errors' => $validator->errors()->all(),
                    'row_data' => $orderData
                ];
                continue;
            }

            try {
                DB::beginTransaction();
                $courier = new Courier();
                $courier->order_id = $orderId;
                $courier->courier_category = $orderData['courier_category'];
                $courier->seller_name = $orderData['seller_name'];
                $courier->courier_type = 'forward';
                $courier->payment_method = $orderData['payment_method'];
                $courier->weight = $orderData['weight'] * 1000;
                $courier->length = $orderData['length'];
                $courier->breadth = $orderData['breadth'];
                $courier->height = $orderData['height'];
                $courier->volumetric_weight = $orderData['volumetric_weight'];
                $courier->vol_weight = $orderData['vol_weight'];
                // Automatically calculate shipping charges during bulk import
                $calcShippingCharges = VendorRateHelper::calculateShippingRate(
                    $vendor ? $vendor->id : null,
                    (float)$orderData['weight'] * 1000,
                    (float)($orderData['Amount'] ?? 0),
                    $orderData['payment_method'],
                    'Surface',
                    null, // Origin (let helper find from warehouse)
                    $orderData['shipping_pincode'],
                    $warehouseId
                );

                $courier->shipping_charges = $calcShippingCharges > 0 ? $calcShippingCharges : $orderData['shipping_charges'];
                $courier->cod_charges = $orderData['cod_charges'];
                $courier->tax_amount = $orderData['tax_amount'];
                $courier->discount = $orderData['discount'];
                $courier->status = 0;
                if ($vendor) {
                    $courier->vendor_id = $vendor->id;
                }
                $courier->vendor_order_no = $vendor_order_no;
                $courier->warehouse_id = $warehouseId;
                $courier->save();

                $billing = new CourierBillingDetail();
                $billing->courier_id = $courier->id;
                $billing->first_name = $orderData['billing_name'];
                $billing->last_name = $orderData['Last Name'] ?? null;
                $billing->company_name = $orderData['billing_company_name'];
                $billing->address_1 = $orderData['billing_address_1'];
                $billing->address_2 = null;
                $billing->pin_code = $orderData['billing_pincode'];
                $billing->city = $orderData['billing_city'];
                $billing->state = $orderData['billing_state'];
                $billing->phone = $orderData['billing_phone'];
                $billing->Alternative_phoneno = $orderData['billing_alternative_phoneno'];
                $billing->gst_number = $orderData['billing_gst_number'];
                $billing->save();

                $product = new CourierProduct();
                $product->courier_id = $courier->id;
                $product->name = $orderData['Product'] ?? '';
                $product->sku = $orderData['SKU'] ?? null;
                $product->qty = $orderData['Quantity'] ?? 1;
                $product->amount = $orderData['Amount(Rs.)'] ?? 0;
                $product->save();

                $shipping = new CourierShippingDetail();
                $shipping->courier_id = $courier->id;
                $shipping->first_name = $orderData['shipping_name'];
                $shipping->last_name = $orderData['Last Name'] ?? null;
                $shipping->company_name = $orderData['shipping_company_name'];
                $shipping->address_1 = $orderData['shipping_address_1'];
                $shipping->address_2 = null;
                $shipping->pin_code = $orderData['shipping_pincode'];
                $shipping->city = $orderData['shipping_city'];
                $shipping->state = $orderData['shipping_state'];
                $shipping->phone = $orderData['shipping_phone'];
                $shipping->Alternative_phoneno = $orderData['shipping_alternative_phoneno'];
                $shipping->save();

                DB::commit();
                $importedCount++;
                $successOrders[] = $uniqueKey;
            } catch (\Exception $e) {
                DB::rollBack();
                $errorCount++;
                //  Log::error('Bulk import failed for unique key', [
                //     'unique_key' => $uniqueKey,
                //     'error'      => $e->getMessage(),
                //     'row_data'   => $orderData,
                // ]);
                $failedOrders[] = [
                    'unique_key' => $uniqueKey,
                    'errors' => ['Bulk import error: ' . $e->getMessage()],
                    'row_data' => $orderData
                ];
            }
        }

        return response()->json([
            'success_orders' => $successOrders,
            'failed_orders' => $failedOrders,
        ]);
    }

    /**
     * Calculate shipping rate for a vendor based on weight
     * This method demonstrates how to use the vendor rate logic
     */
    public function calculateVendorRate(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:users,id',
            'weight' => 'required|numeric|min:0.1'
        ]);

        $vendorId = $request->vendor_id;
        $weight = $request->weight;

        // Get vendor rate using the helper
        $rateItem = VendorRateHelper::calculateShippingRate($vendorId, $weight);

        if (!$rateItem) {
            return response()->json([
                'success' => false,
                'message' => 'No rate found for this weight'
            ], 404);
        }

        // Check if vendor has custom rate cart
        $hasCustomRateCart = VendorRateHelper::hasCustomRateCart($vendorId);

        return response()->json([
            'success' => true,
            'data' => [
                'weight' => $weight,
                'rate' => $rateItem->rate,
                'cod_charge' => $rateItem->cod_charge,
                'cod_percent' => $rateItem->cod_percent,
                'rto_amount' => $rateItem->rto_amount,
                'is_custom_rate' => $hasCustomRateCart,
                'rate_cart_name' => $rateItem->rateCart->name
            ]
        ]);
    }

    public function storeLost(Request $request)
    {
        $validated = $request->validate([
            'lost_description' => 'required|string|max:1000',
            'lost_image' => 'nullable',
            'lost_amount' => 'nullable',
        ]);

        if ($request->hasFile('lost_image')) {
            $path = $request->file('lost_image')->store('lost_images', 'public');
            $request->lost_image = $path;
        }
        LostCourier::create([
            'courier_id' => $request->courier_id,
            'lost_description' => $validated['lost_description'],
            'lost_image' => $request->lost_image,
            'lost_amount' => $request->lost_amount,
        ]);

        return redirect()->back()->with('success', 'Lost courier details added successfully.');
    }

    public function getWarehousesByVendor(Request $request)
    {
        $vendorName = $request->get('vendor_name');
        $userId = $request->get('user_id');

        \Log::info('getWarehousesByVendor called', [
            'vendor_name' => $vendorName,
            'user_id' => $userId,
            'all_params' => $request->all()
        ]);

        if ($vendorName) {
            $user = User::where('name', $vendorName)->first();
            \Log::info('User lookup by name', [
                'vendor_name' => $vendorName,
                'user_found' => $user ? $user->id : 'not found'
            ]);
            if ($user) {
                $warehouses = \App\Models\Warehouse::where('contact_name', $user->id)->get(['id', 'warehouse_name', 'address', 'city', 'state']);
                \Log::info('Warehouses found', [
                    'user_id' => $user->id,
                    'warehouse_count' => $warehouses->count(),
                    'warehouses' => $warehouses->toArray()
                ]);
                return response()->json($warehouses);
            }
        }

        if ($userId) {
            $warehouses = \App\Models\Warehouse::where('contact_name', $userId)->get(['id', 'warehouse_name', 'address', 'city', 'state']);
            \Log::info('Warehouses found by user_id', [
                'user_id' => $userId,
                'warehouse_count' => $warehouses->count(),
                'warehouses' => $warehouses->toArray()
            ]);
            return response()->json($warehouses);
        }

        \Log::info('No warehouses found - returning empty array');
        return response()->json([]);
    }

    public function showLost($courier_id)
    {
        $lostCourier = LostCourier::where('courier_id', $courier_id)->first();
        return response()->json(['lost_courier' => $lostCourier]);
    }

    public function getCityState(Request $request)
    {
        $pincode = $request->input('pincode');
        $response = getCityState($pincode);
        return response()->json($response);
    }

    public function updateShipmentDetails(Request $request)
    {
        $request->validate([
            'courier_id' => 'required', // Can be a single ID or comma-separated string
            'warehouse_id' => 'required|exists:warehouses,id',
            'weight' => 'required|numeric|min:0',
            'length' => 'required|numeric|min:0',
            'breadth' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
        ]);

        $ids = explode(',', $request->courier_id);
        $updateCount = 0;

        foreach ($ids as $id) {
            $courier = Courier::find($id);
            if ($courier) {
                $courier->warehouse_id = $request->warehouse_id;
                $courier->weight = (ceil($request->weight * 2) / 2) * 1000; // Convert to grams
                $courier->length = $request->length;
                $courier->breadth = $request->breadth;
                $courier->height = $request->height;

                // Calculate volumetric weight
                $sum = $request->length * $request->breadth * $request->height;
                $totalsum = $sum / 5000;
                $courier->volumetric_weight = round($totalsum * 1000);
                $courier->vol_weight = $totalsum > 1 ? number_format($totalsum, 2, '.', '') : round($totalsum * 1000);

                $courier->weight_status = 1;
                $courier->save();
                $updateCount++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => count($ids) > 1
                ? __(':count shipment details updated successfully.', ['count' => $updateCount])
                : __('Shipment details updated successfully.'),
        ]);
    }
    public function bulkUpdateCourierCompany(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:couriers,id',
            'courier_company' => 'required|string',
        ]);

        Courier::whereIn('id', $request->order_ids)
            ->update(['courier_company' => $request->courier_company]);

        return response()->json([
            'status' => true,
            'message' => __('Courier company updated for :count orders', ['count' => count($request->order_ids)]),
        ]);
    }

    /**
     * Create Shadowfax shipment for bulk orders
     */
    public function createShadowfaxShipment(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:couriers,id',
            'courier_company' => 'nullable|string',
            'eway_no' => 'nullable|string',
            'transport_id' => 'nullable|string'
        ]);

        $courierCompany = $request->input('courier_company', 'shadowfax');

        $shadowfaxService = new \App\Services\Shadowfaxservice();
        $shadowfaxService->setCourierName($courierCompany);

        $successCount = 0;
        $failedOrders = [];

        foreach ($request->order_ids as $orderId) {
            $courier = Courier::with([
                'billingDetail',
                'shippingDetail',
                'products',
                'vendor',
                'vendor.vendorDetails',
                'qcQuestion',
                'warehouse.user'
            ])->find($orderId);

            if (!$courier) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $hasRateCard = \App\Models\VendorRateCartAssignment::where('vendor_id', $courier->vendor_id)->exists();
            if (!$hasRateCard) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Cannot ship order: Rate card is not assigned to this vendor. Please contact admin.'
                ];
                continue;
            }

            $grandTotal = $courier->products->sum(function ($product) {
                return (float)$product->qty * (float)$product->amount;
            });

            $finalAmount = ($courier->payment_method == 'COD') ? (float)$courier->cod_amt : $grandTotal;

            if ($finalAmount > 50000) {
                $ewayVal = $request->eway_no ?? $courier->eway_no;
                $transportVal = $request->transport_id ?? $courier->transport_id;

                if (empty($ewayVal) || empty($transportVal)) {
                    $msg = 'E-way bill number and Transport ID are required for orders above ₹50,000';
                    $failedOrders[] = [
                        'order_id' => $orderId,
                        'message' => $msg
                    ];
                    $courier->error = $msg;
                    $courier->save();
                    continue;
                }
            }

            \Log::info("Recalculating shipment charges for Shadowfax", ['order_id' => $courier->order_id]);
            $calcCodCharge = 0;
            $newRate = VendorRateHelper::calculateShippingRate(
                $courier->vendor_id,
                $courier->weight,
                $finalAmount,
                $courier->payment_method,
                $courier->transport_mode ?? 'Surface',
                $courier->warehouse->zip_code ?? null,
                $courier->shippingDetail->pin_code,
                $courier->warehouse_id,
                'Shadowfax',
                $calcCodCharge
            );

            if ($newRate > 0) {
                $courier->shipping_charges = $newRate;
                $courier->cod_charges = $calcCodCharge;
                $courier->save();
                \Log::info("Shipment charge updated to: " . $newRate);
            }

            $deductAmount = floatval($courier->shipping_charges);
            $vendor = $courier->vendor;

            if (!$vendor || ($vendor->wallet_balance ?? 0) < $deductAmount) {
                $msg = 'Insufficient wallet balance';
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $msg
                ];
                $courier->error = $msg;
                $courier->save();
                continue;
            }

            $firstProduct = $courier->products->first();

            $orderData = [
                'order_id' => $courier->order_id,
                'courier_type' => $courier->courier_type,
                'payment_method' => $courier->payment_method,
                'weight' => $courier->weight / 1000,
                'length' => $courier->length,
                'breadth' => $courier->breadth,
                'height' => $courier->height,
                'volumetric_weight' => $courier->volumetric_weight,
                'vol_weight' => $courier->vol_weight,
                'shipping_charges' => $courier->shipping_charges,
                'cod_charges' => $courier->cod_charges,
                'cod_amt' => $courier->cod_amt,
                'tax_amount' => $courier->tax_amount,
                'discount' => $courier->discount,
                'seller_name' => $courier->seller_name,
                'return_reason' => $courier->return_reason,
                'eway_number' => $request->eway_no ?? $courier->eway_no,

                'customer_name' => $courier->shippingDetail->first_name . ' ' . ($courier->shippingDetail->last_name ?? ''),
                'customer_phone' => $courier->shippingDetail->phone,
                'customer_alternate_phone' => $courier->shippingDetail->Alternative_phoneno ?? '',
                'customer_address' => $courier->shippingDetail->address_1 . ($courier->shippingDetail->address_2 ? ', ' . $courier->shippingDetail->address_2 : ''),
                'customer_address_1' => $courier->shippingDetail->address_1,
                'customer_address_2' => $courier->shippingDetail->address_2 ?? '',
                'customer_city' => $courier->shippingDetail->city,
                'customer_state' => $courier->shippingDetail->state,
                'customer_pincode' => $courier->shippingDetail->pin_code,
                'customer_company_name' => $courier->shippingDetail->company_name ?? '',

                'billing_name' => $courier->billingDetail->first_name . ' ' . ($courier->billingDetail->last_name ?? ''),
                'billing_address' => $courier->billingDetail->address_1 . ($courier->billingDetail->address_2 ? ', ' . $courier->billingDetail->address_2 : ''),
                'billing_city' => $courier->billingDetail->city,
                'billing_state' => $courier->billingDetail->state,
                'billing_pincode' => $courier->billingDetail->pin_code,
                'billing_phone' => $courier->billingDetail->phone,
                'billing_gst_number' => $courier->billingDetail->gst_number ?? '',

                'product_name' => $courier->products->pluck('name')->implode(', '),
                'product_sku' => $firstProduct->sku ?? '',
                'product_images' => array_filter([
                    $courier->qcQuestion->image1 ?? null,
                    $courier->qcQuestion->image2 ?? null,
                    $courier->qcQuestion->image3 ?? null,
                    $courier->qcQuestion->image4 ?? null,
                ]),
                'product_qty' => $courier->products->sum('qty'),
                'product_amount' => $finalAmount,
                'products' => $courier->products->map(function ($product) {
                    return [
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'qty' => $product->qty,
                        'amount' => $product->amount,
                        'total' => (float)$product->qty * (float)$product->amount
                    ];
                })->toArray(),

                'vendor_name' => $courier->vendor->name ?? '',
                'vendor_email' => $courier->vendor->email ?? '',
                'vendor_phone' => $courier->vendor->mobile_no ?? '',
                'vendor_address' => $courier->vendor->address ?? '',
                'vendor_city' => $courier->vendor->city ?? '',
                'vendor_state' => $courier->vendor->state ?? '',
                'vendor_zip_code' => $courier->vendor->zip_code ?? '',
                'vendor_gst_number' => $courier->vendor->vendorDetails->gst_no ?? '',
                'seller_address' => $courier->vendor->address . ',' . $courier->vendor->city . ',' . $courier->vendor->state ?? '0',

                'pickup_warehouse_name' => $courier->warehouse->warehouse_name ?? '',
                'pickup_address' => $courier->warehouse->address ?? '',
                'pickup_city' => $courier->warehouse->city ?? '',
                'pickup_state' => $courier->warehouse->state ?? '',
                'pickup_pin' => $courier->warehouse->zip_code ?? '',
                'pickup_phone' => $courier->warehouse->contact_number ?? '',
                'pickup_contact_name' => $courier->warehouse->user->name ?? $courier->warehouse->contact_name ?? '',

                'return_address' => $courier->warehouse->address ?? '',
                'return_city' => $courier->warehouse->city ?? '',
                'return_state' => $courier->warehouse->state ?? '',
                'return_pin' => $courier->warehouse->zip_code ?? '',
                'return_phone' => $courier->warehouse->phone ?? '',
                'return_contact_name' => $courier->warehouse->user->name ?? $courier->warehouse->contact_name ?? '',

                'cod_amount' => $courier->payment_method == 'COD' ? $finalAmount : 0,
                'total_amount' => $finalAmount,
                'taxable_amount' => $finalAmount - ($courier->tax_amount ?? 0),
                'commodity_value' => $finalAmount,
                'tax_value' => $courier->tax_amount ?? 0,

                'invoice_number' => 'INV-' . $courier->order_id,
                'invoice_date' => $courier->created_at->format('d-m-Y'),

                'courier_category' => $courier->courier_category,
                'inv_num' => $courier->inv_num,
                'inv_amt' => $courier->inv_amt,
            ];
            // dd($orderData);
            $result = $shadowfaxService->createShipment($orderData);

            if ($result['status']) {
                $courier->courier_company = 'shadowfax';
                $courier->status = 1;
                $courier->awb_number = $result['data']['awb'] ?? $result['data']['data']['awb'] ?? $result['data']['data']['awb_number'] ?? null;
                $courier->shipping_id = $result['data']['sfx_order_id'] ?? $result['data']['data']['sfx_order_id'] ?? $result['data']['data']['id'] ?? null;
                $courier->error = null;
                $courier->eway_no = $request->eway_no ?? $courier->eway_no;
                $courier->transport_id = $request->transport_id ?? $courier->transport_id;
                $courier->save();

                if (isset($vendor)) {
                    $vendor->wallet_balance -= $deductAmount;
                    $vendor->save();

                    Passbook::create([
                        'user_id' => $vendor->id,
                        'description' => "Shadowfax Shipment Created (AWB: {$courier->awb_number})",
                        'credit' => 0,
                        'debit' => $deductAmount,
                        'balance' => $vendor->wallet_balance,
                        'courier_id' => $courier->id,
                    ]);

                    \Log::info('Wallet balance deducted for Shadowfax shipment creation', [
                        'order_id' => $courier->order_id,
                        'vendor_id' => $vendor->id,
                        'amount' => $deductAmount
                    ]);
                }

                // Immediately fetch initial tracking status
                $this->triggerImmediateTracking($courier);

                $successCount++;
            } else {
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $result['message']
                ];
                $courier->error = $result['message'];
                $courier->save();
            }
        }

        $status = empty($failedOrders);

        return response()->json([
            'status' => $status,
            'message' => $status
                ? "Successfully created $successCount shipments"
                : "Some shipments failed",
            'success_count' => $successCount,
            'failed_orders' => $failedOrders
        ]);
    }

    /**
     * Create Ekart shipment for bulk orders
     * This function can be extended to support other courier companies
     */
    public function createEkartShipment(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:couriers,id',
            'courier_company' => 'nullable|string',
            'eway_no' => 'nullable|string',
            'transport_id' => 'nullable|string'
        ]);

        // Get courier company from request or default to 'Ekart'
        $courierCompany = $request->input('courier_company', 'Ekart');

        $ekartService = new \App\Services\EkartShipmentService();

        // Set courier name dynamically to get correct credentials from database
        $ekartService->setCourierName($courierCompany);

        $successCount = 0;
        $failedOrders = [];

        foreach ($request->order_ids as $orderId) {
            // Fetch data from multiple databases: couriers, courier_shipping_details, courier_billing_details, courier_products, users, warehouses
            $courier = Courier::with([
                'billingDetail',
                'shippingDetail',
                'products',
                'vendor',
                'vendor.vendorDetails',
                'qcQuestion',
                'warehouse.user'
            ])->find($orderId);

            if (!$courier) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $hasRateCard = \App\Models\VendorRateCartAssignment::where('vendor_id', $courier->vendor_id)->exists();
            if (!$hasRateCard) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Cannot ship order: Rate card is not assigned to this vendor. Please contact admin.'
                ];
                continue;
            }

            // Calculate grand total from products
            $grandTotal = $courier->products->sum(function ($product) {
                return (float)$product->qty * (float)$product->amount;
            });

            // Use cod_amt for COD orders, otherwise use grandTotal
            $finalAmount = ($courier->payment_method == 'COD') ? (float)$courier->cod_amt : $grandTotal;

            if ($finalAmount > 50000) {
                $ewayVal = $request->eway_no ?? $courier->eway_no;
                $transportVal = $request->transport_id ?? $courier->transport_id;

                if (empty($ewayVal) || empty($transportVal)) {
                    $msg = 'E-way bill number and Transport ID are required for orders above ₹50,000';
                    $failedOrders[] = [
                        'order_id' => $orderId,
                        'message' => $msg
                    ];
                    $courier->error = $msg;
                    $courier->save();
                    continue;
                }
            }

            // --- Recalculate Shipping Charges for the selected company ---
            \Log::info("Recalculating shipment charges for Ekart", ['order_id' => $courier->order_id]);
            $calcCodCharge = 0;
            $newRate = VendorRateHelper::calculateShippingRate(
                $courier->vendor_id,
                $courier->weight,
                $finalAmount,
                $courier->payment_method,
                $courier->transport_mode ?? 'Surface',
                $courier->warehouse->zip_code ?? null,
                $courier->shippingDetail->pin_code,
                $courier->warehouse_id,
                'Ekart Logistics',
                $calcCodCharge
            );

            if ($newRate > 0) {
                $courier->shipping_charges = $newRate;
                $courier->cod_charges = $calcCodCharge;
                $courier->save();
                \Log::info("Shipment charge updated to: $newRate");
            } else {
                \Log::warning("Shipment charge calculation returned 0 for Ekart. Keeping old value: {$courier->shipping_charges}");
            }
            // -----------------------------------------------------------

            // Get first product for basic product info (can be extended for multiple products)
            $firstProduct = $courier->products->first();

            // Prepare order data for Ekart from multiple database tables
            $orderData = [
                // From couriers table
                'order_id' => $courier->order_id,
                'courier_type' => $courier->courier_type,
                'payment_method' => $courier->payment_method,
                'weight' => $courier->weight / 1000, // Convert to KG
                'length' => $courier->length,
                'breadth' => $courier->breadth,
                'height' => $courier->height,
                'volumetric_weight' => $courier->volumetric_weight,
                'vol_weight' => $courier->vol_weight,
                'shipping_charges' => $courier->shipping_charges,
                'cod_charges' => $courier->cod_charges,
                'cod_amt' => $courier->cod_amt,
                'tax_amount' => $courier->tax_amount,
                'discount' => $courier->discount,
                'seller_name' => $courier->seller_name,
                'return_reason' => $courier->return_reason,
                'eway_number' => $request->eway_no ?? $courier->eway_no,

                // From courier_shipping_details table (consignee/customer info)
                'customer_name' => $courier->shippingDetail->first_name . ' ' . ($courier->shippingDetail->last_name ?? ''),
                'customer_phone' => $courier->shippingDetail->phone,
                'customer_alternate_phone' => $courier->shippingDetail->Alternative_phoneno ?? '',
                'customer_address' => $courier->shippingDetail->address_1 . ($courier->shippingDetail->address_2 ? ', ' . $courier->shippingDetail->address_2 : ''),
                'customer_address_1' => $courier->shippingDetail->address_1,
                'customer_address_2' => $courier->shippingDetail->address_2 ?? '',
                'customer_city' => $courier->shippingDetail->city,
                'customer_state' => $courier->shippingDetail->state,
                'customer_pincode' => $courier->shippingDetail->pin_code,
                'customer_company_name' => $courier->shippingDetail->company_name ?? '',

                // From courier_billing_details table
                'billing_name' => $courier->billingDetail->first_name . ' ' . ($courier->billingDetail->last_name ?? ''),
                'billing_address' => $courier->billingDetail->address_1 . ($courier->billingDetail->address_2 ? ', ' . $courier->billingDetail->address_2 : ''),
                'billing_city' => $courier->billingDetail->city,
                'billing_state' => $courier->billingDetail->state,
                'billing_pincode' => $courier->billingDetail->pin_code,
                'billing_phone' => $courier->billingDetail->phone,
                'billing_gst_number' => $courier->billingDetail->gst_number ?? '',

                // From courier_products table (product details)
                'product_name' => $courier->products->pluck('name')->implode(', '),
                'product_sku' => $firstProduct->sku ?? '', // Added for QC details
                'product_images' => array_filter([
                    $courier->qcQuestion->image1 ?? null,
                    $courier->qcQuestion->image2 ?? null,
                    $courier->qcQuestion->image3 ?? null,
                    $courier->qcQuestion->image4 ?? null,
                ]), // Added for QC details
                'product_qty' => $courier->products->sum('qty'),
                'product_amount' => $finalAmount,
                'products' => $courier->products->map(function ($product) {
                    return [
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'qty' => $product->qty,
                        'amount' => $product->amount,
                        'total' => (float)$product->qty * (float)$product->amount
                    ];
                })->toArray(),

                // From users table (vendor/seller info)
                'vendor_name' => $courier->vendor->name ?? '',
                'vendor_email' => $courier->vendor->email ?? '',
                'vendor_phone' => $courier->vendor->mobile_no ?? '',
                'vendor_address' => $courier->vendor->address ?? '',
                'vendor_city' => $courier->vendor->city ?? '',
                'vendor_state' => $courier->vendor->state ?? '',
                'vendor_zip_code' => $courier->vendor->zip_code ?? '',
                'vendor_gst_number' => $courier->vendor->vendorDetails->gst_no ?? '',
                'seller_address' => $courier->vendor->address . ',' . $courier->vendor->city . ',' . $courier->vendor->state ?? '0',

                // From warehouses table (pickup/return location)
                'pickup_warehouse_name' => $courier->warehouse->warehouse_name ?? '',
                'pickup_address' => $courier->warehouse->address ?? '',
                'pickup_city' => $courier->warehouse->city ?? '',
                'pickup_state' => $courier->warehouse->state ?? '',
                'pickup_pin' => $courier->warehouse->zip_code ?? '',
                'pickup_phone' => $courier->warehouse->phone ?? '',
                'pickup_contact_name' => $courier->warehouse->user->name ?? $courier->warehouse->contact_name ?? '',

                // Return location (same as pickup warehouse)
                'return_address' => $courier->warehouse->address ?? '',
                'return_city' => $courier->warehouse->city ?? '',
                'return_state' => $courier->warehouse->state ?? '',
                'return_pin' => $courier->warehouse->zip_code ?? '',
                'return_phone' => $courier->warehouse->phone ?? '',
                'return_contact_name' => $courier->warehouse->user->name ?? $courier->warehouse->contact_name ?? '',

                // COD and financial details
                'cod_amount' => $courier->payment_method == 'COD' ? $finalAmount : 0,
                'total_amount' => $finalAmount,
                'taxable_amount' => 1,
                'commodity_value' => $finalAmount,
                'tax_value' => $courier->tax_amount ?? 0,

                // Invoice details
                'invoice_number' => 'INV-' . $courier->order_id,
                'invoice_date' => $courier->created_at->format('d-m-Y'),

                // B2B fields
                'courier_category' => $courier->courier_category,
                'inv_num' => $courier->inv_num,
                'inv_amt' => $courier->inv_amt,
                'box_count' => $courier->box_count,
                'description' => $courier->description,
                'waybills' => $courier->waybills,
                'doc_file' => $courier->doc_file ? url('invoice/' . $courier->doc_file) : '',
                'doc_file_path' => $courier->doc_file ? public_path('invoice/' . $courier->doc_file) : '',

                // GST details
                'seller_gst_tin' => $courier->vendor->vendorDetails->gst_no ?? '',
                'consignee_gst_amount' => $courier->billingDetail->gst_number ? $finalAmount : 0,

                // Category and return reason
                'category_of_goods' => $courier->courier_category ?? 'General',

                // Drop Location (Consignee Address)
                'drop_location' => [
                    'location_type' => 'Home',
                    'address' => $courier->shippingDetail->address_1 ?? '',
                    'city' => $courier->shippingDetail->city,
                    'state' => $courier->shippingDetail->state,
                    'country' => 'India',
                    'name' => $courier->shippingDetail->first_name . ' ' . ($courier->shippingDetail->last_name ?? ''),
                    'phone' => $courier->shippingDetail->phone,
                    'pin' => $courier->shippingDetail->pin_code
                ],

                // Pickup Location (Warehouse)
                'pickup_location' => [
                    'location_type' => 'Office',
                    'address' => $courier->warehouse->address ?? '',
                    'city' => $courier->warehouse->city ?? '',
                    'state' => $courier->warehouse->state ?? '',
                    'country' => 'India',
                    'name' => $courier->warehouse->warehouse_name ?? '',
                    'phone' => $courier->warehouse->contact_number ?? '',
                    'pin' => $courier->warehouse->zip_code ?? ''
                ],

                // Return Location (Same as Warehouse)
                'return_location' => [
                    'location_type' => 'Office',
                    'address' => $courier->warehouse->address ?? '',
                    'city' => $courier->warehouse->city ?? '',
                    'state' => $courier->warehouse->state ?? '',
                    'country' => 'India',
                    'name' => $courier->warehouse->warehouse_name ?? '',
                    'phone' => $courier->warehouse->contact_number ?? '',
                    'pin' => $courier->warehouse->zip_code ?? ''
                ],
            ];
            // Check for sufficient wallet balance
            $deductAmount = floatval($courier->shipping_charges);
            $vendor = $courier->vendor;

            if (!$vendor || ($vendor->wallet_balance ?? 0) < $deductAmount) {
                $msg = 'Insufficient wallet balance';
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $msg
                ];
                $courier->error = $msg;
                $courier->save();
                continue;
            }

            // dd($orderData);
            if ($courier->courier_type == 'reverse') {
                $result = $ekartService->createReverseShipment($orderData);
            } else {
                $result = $ekartService->createShipment($orderData);
            }

            if ($result['status']) {
                $courier->courier_company = 'ekart';
                $courier->status = 1;
                $courier->awb_number = $result['data']['barcodes']['wbn'] ?? $result['data']['tracking_id'] ?? null;
                $courier->error = null;
                $courier->eway_no = $request->eway_no ?? $courier->eway_no;
                $courier->transport_id = $request->transport_id ?? $courier->transport_id;
                $courier->save();

                // Deduct from wallet balance
                if (isset($vendor)) {
                    $vendor->wallet_balance -= $deductAmount;
                    $vendor->save();

                    // Create Passbook Entry
                    Passbook::create([
                        'user_id' => $vendor->id,
                        'description' => "Shipment Created (AWB: {$courier->awb_number})",
                        'credit' => 0,
                        'debit' => $deductAmount,
                        'balance' => $vendor->wallet_balance,
                        'courier_id' => $courier->id,
                    ]);

                    \Log::info('Wallet balance deducted for Ekart shipment creation', [
                        'order_id' => $courier->order_id,
                        'vendor_id' => $vendor->id,
                        'amount' => $deductAmount
                    ]);
                }

                // Immediately fetch initial tracking status
                $this->triggerImmediateTracking($courier);

                $successCount++;
            } else {
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $result['message']
                ];
                $courier->error = $result['message'];
                $courier->save();
            }
        }

        $status = empty($failedOrders); // true only if no failed orders

        return response()->json([
            'status' => $status,
            'message' => $status
                ? "Successfully created $successCount shipments"
                : "Some shipments failed",
            'success_count' => $successCount,
            'failed_orders' => $failedOrders
        ]);
    }

    /**
     * Create Xpressbee shipment for bulk orders
     */
    public function createXpressbeeShipment(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:couriers,id',
            'courier_company' => 'nullable|string',
            'eway_no' => 'nullable|string',
            'transport_id' => 'nullable|string'
        ]);

        $courierCompany = $request->input('courier_company', 'xpressbees');
        $xpressbeeService = new \App\Services\XpressbeeShipmentService();
        $xpressbeeService->setCourierName($courierCompany);

        $successCount = 0;
        $failedOrders = [];

        foreach ($request->order_ids as $orderId) {
            $courier = Courier::with([
                'billingDetail',
                'shippingDetail',
                'products',
                'vendor',
                'warehouse.user',
                'vendor.vendorDetails',
                'qcQuestion',
            ])->find($orderId);

            if (!$courier) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $hasRateCard = \App\Models\VendorRateCartAssignment::where('vendor_id', $courier->vendor_id)->exists();
            if (!$hasRateCard) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Cannot ship order: Rate card is not assigned to this vendor. Please contact admin.'
                ];
                continue;
            }

            $grandTotal = $courier->products->sum(function ($product) {
                return (float)$product->qty * (float)$product->amount;
            });

            // Use cod_amt for COD orders, otherwise use grandTotal
            $finalAmount = ($courier->payment_method == 'COD') ? (float)$courier->cod_amt : $grandTotal;

            if ($finalAmount > 50000) {
                $ewayVal = $request->eway_no ?? $courier->eway_no;
                $transportVal = $request->transport_id ?? $courier->transport_id;

                if (empty($ewayVal) || empty($transportVal)) {
                    $msg = 'E-way bill number and Transport ID are required for orders above ₹50,000';
                    $failedOrders[] = [
                        'order_id' => $orderId,
                        'message' => $msg
                    ];
                    $courier->error = $msg;
                    $courier->save();
                    continue;
                }
            }


            // --- Recalculate Shipping Charges for Xpressbees ---
            \Log::info("Recalculating shipment charges for Xpressbees", ["order_id" => $courier->order_id]);
            $calcCodCharge = 0;
            $newRate = VendorRateHelper::calculateShippingRate(
                $courier->vendor_id,
                $courier->weight,
                $finalAmount,
                $courier->payment_method,
                $courier->transport_mode ?? 'Surface',
                $courier->warehouse->zip_code ?? null,
                $courier->shippingDetail->pin_code,
                $courier->warehouse_id,
                'Xpressbees',
                $calcCodCharge
            );

            $originalShippingCharges = $courier->shipping_charges;
            $originalCodCharges = $courier->cod_charges;

            if ($newRate > 0) {
                $courier->shipping_charges = $newRate;
                $courier->cod_charges = $calcCodCharge;
            }

            $orderData = [
                'order_id' => $courier->order_id,
                'payment_method' => $courier->payment_method,
                'weight' => $courier->weight,
                'length' => $courier->length,
                'breadth' => $courier->breadth,
                'height' => $courier->height,
                'shipping_charges' => $courier->shipping_charges,
                'cod_charges' => $courier->cod_charges,
                'total_amount' => max($grandTotal, $finalAmount),
                'cod_amount' => $courier->payment_method == 'COD' ? $finalAmount : 0,

                'customer_name' => $courier->shippingDetail->first_name . ' ' . ($courier->shippingDetail->last_name ?? ''),
                'customer_phone' => $courier->shippingDetail->phone,
                'customer_address_1' => $courier->shippingDetail->address_1 ?? '',
                'customer_address_2' => $courier->shippingDetail->address_2 ?? '',
                'customer_city' => $courier->shippingDetail->city,
                'customer_state' => $courier->shippingDetail->state,
                'customer_pincode' => $courier->shippingDetail->pin_code,

                'pickup_warehouse_name' => $courier->warehouse->warehouse_name ?? '',
                'pickup_contact_name' => $courier->warehouse->user->name ?? '',
                'pickup_address' => $courier->warehouse->address ?? '',
                'pickup_address_2' => '',
                'pickup_city' => $courier->warehouse->city ?? '',
                'pickup_state' => $courier->warehouse->state ?? '',
                'pickup_pin' => $courier->warehouse->zip_code ?? '',
                'pickup_phone' => $courier->warehouse->contact_number ?? '',

                'return_warehouse_name' => $courier->warehouse->warehouse_name ?? '',
                'return_contact_name' => $courier->warehouse->user->name ?? '',
                'return_address' => $courier->warehouse->address ?? '',
                'return_address_2' => '',
                'return_city' => $courier->warehouse->city ?? '',
                'return_state' => $courier->warehouse->state ?? '',
                'return_pin' => $courier->warehouse->zip_code ?? '',
                'return_phone' => $courier->warehouse->contact_number ?? '',
                
                'uploadedimage' => $courier->qcQuestion->image1 ?? '',
                'uploadedimage2' => $courier->qcQuestion->image2 ?? '',
                'uploadedimage3' => $courier->qcQuestion->image3 ?? '',
                'uploadedimage4' => $courier->qcQuestion->image4 ?? '',
                'product_usage' => $courier->qcQuestion->used_product ?? '',
                'product_damage' => $courier->qcQuestion->damaged_product ?? '',
                'product_brand' => $courier->qcQuestion->match_brand_name ?? '',
                'product_size' => $courier->qcQuestion->match_product_size ?? '',
                'product_color' => $courier->qcQuestion->match_product_color ?? '',
                'qccheck' => $courier->qcQuestion->courier_qc_status ?? '',
                'product_name' => $courier->products->first()->name ?? '',
                'product_sku' => $courier->products->first()->sku ?? '',
                'product_qty' => $courier->products->first()->qty ?? '',
                'product_amount' => $courier->products->first()->amount ?? '',
                
                
                
                'products' => $courier->products->map(function ($product) {
                    return [
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'qty' => $product->qty,
                        'amount' => $product->amount,
                    ];
                })->toArray(),
            ];

            // Check for sufficient wallet balance
            $deductAmount = floatval($courier->shipping_charges);
            $vendor = $courier->vendor;

            if (!$vendor || ($vendor->wallet_balance ?? 0) < $deductAmount) {
                $msg = 'Insufficient wallet balance';
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $msg
                ];
                $courier->error = $msg;
                $courier->save();
                continue;
            }
            // dd($courier->courier_type);
            // $result = $xpressbeeService->createShipment($orderData);
            if($courier->courier_type == 'reverse'){
                $result = $xpressbeeService->createReverseShipment($orderData);
            }else{
                $result = $xpressbeeService->createShipment($orderData);
            }

            if ($result['status']) {

                $awb = $result['data']['data']['awb_number'] ?? null;
                $shipmentId = $result['data']['data']['shipment_id'] ?? null;

                $courier->courier_company = 'xpressbees';
                $courier->status = 1;
                $courier->awb_number = $awb;
                $courier->shipping_id = $shipmentId; // new field
                $courier->error = null;
                $courier->eway_no = $request->eway_no ?? $courier->eway_no;
                $courier->transport_id = $request->transport_id ?? $courier->transport_id;
                $courier->save();

                // Deduct from wallet balance
                if (isset($vendor)) {
                    $vendor->wallet_balance -= $deductAmount;
                    $vendor->save();

                    // Create Passbook Entry
                    Passbook::create([
                        'user_id' => $vendor->id,
                        'description' => "Shipment Created (AWB: {$courier->awb_number})",
                        'credit' => 0,
                        'debit' => $deductAmount,
                        'balance' => $vendor->wallet_balance,
                        'courier_id' => $courier->id,
                    ]);

                    \Log::info('Wallet balance deducted for Xpressbees shipment creation', [
                        'order_id' => $courier->order_id,
                        'vendor_id' => $vendor->id,
                        'amount' => $deductAmount
                    ]);
                }

                // Immediately fetch initial tracking status
                $this->triggerImmediateTracking($courier);

                $successCount++;
                $courier->error = null; // Clear any previous error
                $courier->save();
            } else {

                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $result['message']
                ];
                $courier->error = $result['message'];
                $courier->shipping_charges = $originalShippingCharges;
                $courier->cod_charges = $originalCodCharges;
                $courier->save();
            }
        }

        $status = empty($failedOrders); // true only if no failed orders

        return response()->json([
            'status' => $status,
            'message' => $status
                ? "Successfully created $successCount shipments"
                : "Some shipments failed",
            'success_count' => $successCount,
            'failed_orders' => $failedOrders
        ]);
    }

    /**
     * Create Delhivery shipment for bulk orders
     */
    public function createDelhiveryShipment(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:couriers,id',
            'courier_company' => 'nullable|string',
            'eway_no' => 'nullable|string',
            'transport_id' => 'nullable|string'
        ]);

        $delhiveryService = new \App\Services\DelhiveryShipmentService();

        $successCount = 0;
        $failedOrders = [];

        foreach ($request->order_ids as $orderId) {
            $courier = Courier::with([
                'billingDetail',
                'shippingDetail',
                'products',
                'vendor',
                'warehouse.user'
            ])->find($orderId);

            if (!$courier) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $hasRateCard = \App\Models\VendorRateCartAssignment::where('vendor_id', $courier->vendor_id)->exists();
            if (!$hasRateCard) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Cannot ship order: Rate card is not assigned to this vendor. Please contact admin.'
                ];
                continue;
            }
            $grandTotal = $courier->products->sum(function ($product) {
                return (float)$product->qty * (float)$product->amount;
            });

            // Use cod_amt for COD orders, otherwise use grandTotal
            $finalAmount = ($courier->payment_method == 'COD') ? (float)$courier->cod_amt : $grandTotal;

            if ($finalAmount > 50000) {
                $ewayVal = $request->eway_no ?? $courier->eway_no;
                $transportVal = $request->transport_id ?? $courier->transport_id;

                if (empty($ewayVal) || empty($transportVal)) {
                    $msg = 'E-way bill number and Transport ID are required for orders above ₹50,000';
                    $failedOrders[] = [
                        'order_id' => $orderId,
                        'message' => $msg
                    ];
                    $courier->error = $msg;
                    $courier->save();
                    continue;
                }
            }


            // --- Recalculate Shipping Charges for Delhivery ---
            \Log::info("Recalculating shipment charges for Delhivery", ["order_id" => $courier->order_id]);
            $calcCodCharge = 0;
            
            $rateCompanyName = 'Delhivery Surface';
            if ($courier->courier_category === 'B2B') {
                $rateCompanyName = 'Delhivery B2B';
            } elseif (strtolower($courier->transport_mode ?? 'Surface') == 'express' || strtolower($courier->transport_mode ?? 'Surface') == 'air') {
                $rateCompanyName = 'Delhivery Air';
            }

            $newRate = VendorRateHelper::calculateShippingRate(
                $courier->vendor_id,
                $courier->weight,
                $finalAmount,
                $courier->payment_method,
                $courier->transport_mode ?? 'Surface',
                $courier->warehouse->zip_code ?? null,
                $courier->shippingDetail->pin_code,
                $courier->warehouse_id,
                $rateCompanyName,
                $calcCodCharge
            );
            if ($newRate > 0) {
                $courier->shipping_charges = $newRate;
                $courier->cod_charges = $calcCodCharge;
                $courier->save();
                \Log::info("Shipment charge updated to: " . $newRate);
            }
            // ------------------------------------------------

            $orderData = [
                'order_id' => $courier->order_id,
                'payment_method' => $courier->payment_method,
                'weight' => $courier->weight / 1000,
                'length' => $courier->length,
                'breadth' => $courier->breadth,
                'height' => $courier->height,
                'total_amount' => $finalAmount,
                'cod_amount' => $courier->payment_method == 'COD' ? $finalAmount : 0,
                'transport_mode' => $courier->transport_mode ?? 'Surface',
                'eway_no' => $request->eway_no ?? $courier->eway_no,
                'awb_number' => $courier->awb_number,
                'seller_name'=> $courier->seller_name,

                'customer_name' => $courier->shippingDetail->first_name . ' ' . ($courier->shippingDetail->last_name ?? ''),
                'customer_phone' => $courier->shippingDetail->phone,
                'customer_address' => $courier->shippingDetail->address_1 . ' ' . ($courier->shippingDetail->address_2 ?? ''),
                'customer_city' => $courier->shippingDetail->city,
                'customer_state' => $courier->shippingDetail->state,
                'customer_pincode' => $courier->shippingDetail->pin_code,

                'pickup_contact_name' => $courier->warehouse->user->name ?? '',
                'pickup_address' => $courier->warehouse->address ?? '',
                'pickup_phone' => $courier->warehouse->phone ?? '',
                'pickup_warehouse_name' => $courier->warehouse->warehouse_name ?? '',

                'return_address' => $courier->warehouse->address ?? '',
                'return_city' => $courier->warehouse->city ?? '',
                'return_state' => $courier->warehouse->state ?? '',
                'return_pin' => $courier->warehouse->zip_code ?? '',
                'return_phone' => $courier->warehouse->contact_number ?? '',

                'product_name' => $courier->products->pluck('name')->implode(', '),
                'product_qty' => $courier->products->sum('qty'),
                'invoice_number' => 'INV-' . $courier->order_id,
                'seller_gst_tin' => $courier->vendor->vendorDetails->gst_no ?? '',

                // B2B fields
                'inv_num' => $courier->inv_num,
                'inv_amt' => $courier->inv_amt,
                'box_count' => $courier->box_count,
                'description' => $courier->description,
                'waybills' => $courier->waybills,
                'doc_file' => $courier->doc_file ? url('invoice/' . $courier->doc_file) : '',
                'doc_file_path' => $courier->doc_file ? public_path('invoice/' . $courier->doc_file) : '',
                'billing_name' => $courier->vendor->name ?? $courier->seller_name ?? '',
                'billing_company' => $courier->vendor->company ?? $courier->seller_name ?? '',
                'billing_consignor' => $courier->vendor->company ?? $courier->vendor->name ?? $courier->seller_name ?? '',
                'billing_address' => $courier->vendor->address ?? $courier->warehouse->address ?? '',
                'billing_city' => $courier->vendor->city ?? $courier->warehouse->city ?? '',
                'billing_state' => $courier->vendor->state ?? $courier->warehouse->state ?? '',
                'billing_pin' => $courier->vendor->zip_code ?? $courier->warehouse->zip_code ?? '',
                'billing_phone' => $courier->vendor->mobile_no ?? $courier->warehouse->phone ?? '',
                'billing_gst_number' => $courier->vendor->vendorDetails->gst_no ?? $courier->vendor->vendorDetails->pancard_no ?? '',
            ];
            // Check for sufficient wallet balance
            $deductAmount = floatval($courier->shipping_charges);
            $vendor = $courier->vendor;

            if (!$vendor || ($vendor->wallet_balance ?? 0) < $deductAmount) {
                $msg = 'Insufficient wallet balance';
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $msg
                ];
                $courier->error = $msg;
                $courier->save();
                continue;
            }

            if ($courier->courier_category === 'B2B') {
                $delhiveryB2BService = new \App\Services\DelhiveryB2BShipmentService();
                $result = $delhiveryB2BService->createShipment($orderData);
            } else {
                if ($courier->courier_type == 'reverse') {
                    $result = $delhiveryService->createReverseShipment($orderData);
                } else {
                    $result = $delhiveryService->createShipment($orderData);
                }
            }

            if ($result['status']) {
                $courier->courier_company = 'delhivery';
                $courier->status = 1;
                if ($courier->courier_category === 'B2B') {
                    $courier->job_id = $result['job_id'] ?? null;
                    $courier->lrnum = $result['lrnum'] ?? null;
                    if (!empty($result['waybills'])) {
                        $waybillsStr = is_array($result['waybills']) ? implode(',', $result['waybills']) : $result['waybills'];
                        $courier->waybills = $waybillsStr;
                        $courier->awb_number = $waybillsStr;
                    }
                } else {
                    $courier->awb_number = $result['data']['waybill'] ?? $result['data']['waybills'][0] ?? $result['data']['packages'][0]['waybill'] ?? $result['data']['data']['waybill'] ?? null;
                }
                $courier->error = null;
                $courier->eway_no = $request->eway_no ?? $courier->eway_no;
                $courier->transport_id = $request->transport_id ?? $courier->transport_id;
                $courier->save();

                // Deduct from wallet balance
                if (isset($vendor)) {
                    $vendor->wallet_balance -= $deductAmount;
                    $vendor->save();

                    // Create Passbook Entry
                    Passbook::create([
                        'user_id' => $vendor->id,
                        'description' => "Shipment Created (AWB: {$courier->awb_number})",
                        'credit' => 0,
                        'debit' => $deductAmount,
                        'balance' => $vendor->wallet_balance,
                        'courier_id' => $courier->id,
                    ]);

                    \Log::info('Wallet balance deducted for Delhivery shipment creation', [
                        'order_id' => $courier->order_id,
                        'vendor_id' => $vendor->id,
                        'amount' => $deductAmount
                    ]);
                }

                // Immediately fetch initial tracking status
                $this->triggerImmediateTracking($courier);

                $successCount++;
            } else {
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $result['message']
                ];
                $courier->error = $result['message'];
                $courier->save();
            }
        }

        $status = empty($failedOrders); // true only if no failed orders

        return response()->json([
            'status' => $status,
            'message' => $status
                ? "Successfully created $successCount shipments"
                : "Some shipments failed",
            'success_count' => $successCount,
            'failed_orders' => $failedOrders
        ]);
    }

    /**
     * Create DTDC shipment for bulk orders
     */
    public function createDtdcShipment(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:couriers,id',
            'courier_company' => 'nullable|string',
            'eway_no' => 'nullable|string',
            'transport_id' => 'nullable|string'
        ]);

        $dtdcService = new \App\Services\DTDCShipmentService();

        $successCount = 0;
        $failedOrders = [];

        foreach ($request->order_ids as $orderId) {
            $courier = Courier::with([
                'billingDetail',
                'shippingDetail',
                'products',
                'vendor',
                'warehouse.user'
            ])->find($orderId);

            if (!$courier) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $hasRateCard = \App\Models\VendorRateCartAssignment::where('vendor_id', $courier->vendor_id)->exists();
            if (!$hasRateCard) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Cannot ship order: Rate card is not assigned to this vendor. Please contact admin.'
                ];
                continue;
            }
            $grandTotal = $courier->products->sum(function ($product) {
                return (float)$product->qty * (float)$product->amount;
            });

            // Use cod_amt for COD orders, otherwise use grandTotal
            $finalAmount = ($courier->payment_method == 'COD') ? (float)$courier->cod_amt : $grandTotal;

            if ($finalAmount > 50000) {
                $ewayVal = $request->eway_no ?? $courier->eway_no;
                $transportVal = $request->transport_id ?? $courier->transport_id;

                if (empty($ewayVal) || empty($transportVal)) {
                    $msg = 'E-way bill number and Transport ID are required for orders above ₹50,000';
                    $failedOrders[] = [
                        'order_id' => $orderId,
                        'message' => $msg
                    ];
                    $courier->error = $msg;
                    $courier->save();
                    continue;
                }
            }


            // --- Recalculate Shipping Charges for DTDC ---
            \Log::info("Recalculating shipment charges for DTDC", ["order_id" => $courier->order_id]);
            $calcCodCharge = 0;
            $newRate = VendorRateHelper::calculateShippingRate(
                $courier->vendor_id,
                $courier->weight,
                $finalAmount,
                $courier->payment_method,
                $courier->transport_mode ?? 'Surface',
                $courier->warehouse->zip_code ?? null,
                $courier->shippingDetail->pin_code,
                $courier->warehouse_id,
                (strtolower($courier->transport_mode ?? 'Surface') == 'express' || strtolower($courier->transport_mode ?? 'Surface') == 'air') ? 'DTDC AIR' : 'DTDC Surface',
                $calcCodCharge
            );

            if ($newRate > 0) {
                $courier->shipping_charges = $newRate;
                $courier->cod_charges = $calcCodCharge;
                $courier->save();
                \Log::info("Shipment charge updated to: " . $newRate);
            }

            $orderData = [
                'order_id' => $courier->order_id,
                'payment_method' => $courier->payment_method,
                'weight' => $courier->weight / 1000,
                'length' => $courier->length,
                'breadth' => $courier->breadth,
                'height' => $courier->height,
                'total_amount' => $finalAmount,
                'cod_amount' => $courier->payment_method == 'COD' ? $finalAmount : 0,
                'transport_mode' => $courier->transport_mode ?? 'Surface',
                'consigment_type' => $courier->courier_type ?? 'forward',
                'eway_no' => $request->eway_no ?? $courier->eway_no,
                // 'Service_type' => $courier->courier_category ?? 'B2C',

                'customer_name' => $courier->shippingDetail->first_name . ' ' . ($courier->shippingDetail->last_name ?? ''),
                'customer_phone' => $courier->shippingDetail->phone,
                'customer_address' => $courier->shippingDetail->address_1 . ' ' . ($courier->shippingDetail->address_2 ?? ''),
                'customer_city' => $courier->shippingDetail->city,
                'customer_state' => $courier->shippingDetail->state,
                'customer_pincode' => $courier->shippingDetail->pin_code,
                'customer_code' => $courier->shippingDetail->id,
                'customer_alternative_phone' => $courier->shippingDetail->Alternative_phoneno ?? '',

                'pickup_contact_name' => $courier->warehouse->user->name ?? '',
                'pickup_address' => $courier->warehouse->address ?? '',
                'pickup_phone' => $courier->warehouse->contact_number ?? '',
                'pickup_warehouse_name' => $courier->warehouse->warehouse_name ?? '',
                'pickup_city' => $courier->warehouse->city ?? '',
                'pickup_state' => $courier->warehouse->state ?? '',
                'pickup_pin' => $courier->warehouse->zip_code ?? '',

                'return_address' => $courier->warehouse->address ?? '',
                'return_city' => $courier->warehouse->city ?? '',
                'return_state' => $courier->warehouse->state ?? '',
                'return_pin' => $courier->warehouse->zip_code ?? '',
                'return_phone' => $courier->warehouse->contact_number ?? '',

                'products' => $courier->products->map(function ($product) {
                    return [
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'qty' => $product->qty,
                        'amount' => $product->amount,
                    ];
                })->toArray(),
                'product_name' => $courier->products->pluck('name')->implode(', '),
                'product_qty' => $courier->products->sum('qty'),
                'invoice_number' => 'INV-' . $courier->order_id,
                'seller_gst_tin' => $courier->vendor->vendorDetails->gst_no ?? '',
            ];

            // Check for sufficient wallet balance
            $deductAmount = floatval($courier->shipping_charges);
            $vendor = $courier->vendor;

            if (!$vendor || ($vendor->wallet_balance ?? 0) < $deductAmount) {
                $msg = 'Insufficient wallet balance';
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $msg
                ];
                $courier->error = $msg;
                $courier->save();
                continue;
            }

            $result = $dtdcService->createShipment($orderData);

            if ($result['status']) {
                $courier->courier_company = 'dtdc';
                $courier->status = 1;
                $courier->awb_number = $result['awb'] ?? $result['data']['awb'] ?? null;
                $courier->error = null;
                $courier->eway_no = $request->eway_no ?? $courier->eway_no;
                $courier->transport_id = $request->transport_id ?? $courier->transport_id;
                $courier->save();

                // Deduct from wallet balance
                if (isset($vendor)) {
                    $vendor->wallet_balance -= $deductAmount;
                    $vendor->save();

                    // Create Passbook Entry
                    Passbook::create([
                        'user_id' => $vendor->id,
                        'description' => "Shipment Created (AWB: {$courier->awb_number})",
                        'credit' => 0,
                        'debit' => $deductAmount,
                        'balance' => $vendor->wallet_balance,
                        'courier_id' => $courier->id,
                    ]);

                    \Log::info('Wallet balance deducted for DTDC shipment creation', [
                        'order_id' => $courier->order_id,
                        'vendor_id' => $vendor->id,
                        'amount' => $deductAmount
                    ]);
                }

                // Immediately fetch initial tracking status
                $this->triggerImmediateTracking($courier);

                $successCount++;
            } else {
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $result['message']
                ];
                $courier->error = $result['message'];
                $courier->save();
            }
        }

        $status = empty($failedOrders); // true only if no failed orders

        return response()->json([
            'status' => $status,
            'message' => $status
                ? "Successfully created $successCount shipments"
                : "Some shipments failed",
            'success_count' => $successCount,
            'failed_orders' => $failedOrders
        ]);
    }

    public function createAmazonShipment(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:couriers,id',
            'courier_company' => 'nullable|string',
        ]);

        $courierCompany = $request->input('courier_company', 'Amazon');

        $amazonService = new \App\Services\Amazonservice();

        $successCount = 0;
        $failedOrders = [];

        foreach ($request->order_ids as $orderId) {
            $courier = Courier::with([
                'billingDetail',
                'shippingDetail',
                'products',
                'vendor',
                'warehouse.user'
            ])->find($orderId);

            if (!$courier) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $hasRateCard = \App\Models\VendorRateCartAssignment::where('vendor_id', $courier->vendor_id)->exists();
            if (!$hasRateCard) {
                $failedOrders[] = [
                    'order_id' => $orderId,
                    'message' => 'Cannot ship order: Rate card is not assigned to this vendor. Please contact admin.'
                ];
                continue;
            }

            $grandTotal = $courier->products->sum(function ($product) {
                return (float)$product->qty * (float)$product->amount;
            });

            $finalAmount = ($courier->payment_method == 'COD') ? (float)$courier->cod_amt : $grandTotal;

            // --- Recalculate Shipping Charges for Amazon ---
            \Log::info("Recalculating shipment charges for Amazon", ["order_id" => $courier->order_id]);
            $calcCodCharge = 0;
            $newRate = VendorRateHelper::calculateShippingRate(
                $courier->vendor_id,
                $courier->weight,
                $finalAmount,
                $courier->payment_method,
                $courier->transport_mode ?? 'Surface',
                $courier->warehouse->zip_code ?? null,
                $courier->shippingDetail->pin_code,
                $courier->warehouse_id,
                'Amazon Shipping',
                $calcCodCharge
            );

            if ($newRate > 0) {
                $courier->shipping_charges = $newRate;
                $courier->cod_charges = $calcCodCharge;
                $courier->save();
                \Log::info("Shipment charge updated to: " . $newRate);
            }

            // Check for sufficient wallet balance
            $deductAmount = floatval($courier->shipping_charges);
            $vendor = $courier->vendor;

            if (!$vendor || ($vendor->wallet_balance ?? 0) < $deductAmount) {
                $msg = 'Insufficient wallet balance';
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $msg
                ];
                $courier->error = $msg;
                $courier->save();
                continue;
            }

            $payload = $amazonService->preparePayload($courier, $finalAmount);

            $result = $amazonService->createShipment($payload);

            if ($result['status']) {
                $trackingId = $result['data']['payload']['packageDocumentDetails'][0]['trackingId'] ?? null;
                $shipmentId = $result['data']['payload']['shipmentId'] ?? null;

                $courier->courier_company = 'amazon';
                $courier->status = 1;
                $courier->awb_number = $trackingId;
                $courier->shipping_id = $shipmentId;
                $courier->error = null;
                $courier->eway_no = $request->eway_no ?? $courier->eway_no;
                $courier->transport_id = $request->transport_id ?? $courier->transport_id;
                $courier->save();

                // Deduct from wallet balance
                if (isset($vendor)) {
                    $vendor->wallet_balance -= $deductAmount;
                    $vendor->save();

                    // Create Passbook Entry
                    Passbook::create([
                        'user_id' => $vendor->id,
                        'description' => "Amazon Shipment Created (AWB: {$courier->awb_number})",
                        'credit' => 0,
                        'debit' => $deductAmount,
                        'balance' => $vendor->wallet_balance,
                        'courier_id' => $courier->id,
                    ]);

                    \Log::info('Wallet balance deducted for Amazon shipment creation', [
                        'order_id' => $courier->order_id,
                        'vendor_id' => $vendor->id,
                        'amount' => $deductAmount
                    ]);
                }

                // Immediately fetch initial tracking status
                $this->triggerImmediateTracking($courier);

                $successCount++;
            } else {
                $failedOrders[] = [
                    'order_id' => $courier->order_id,
                    'message' => $result['message']
                ];
                $courier->error = $result['message'];
                $courier->save();
            }
        }

        $status = empty($failedOrders);

        return response()->json([
            'status' => $status,
            'message' => $status
                ? "Successfully created $successCount shipments"
                : "Some shipments failed",
            'success_count' => $successCount,
            'failed_orders' => $failedOrders
        ]);
    }

    /**
     * Dynamic update for inline editing
     */
    public function dynamicUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:couriers,id',
            'field' => 'required|string',
            'value' => 'required',
            'table' => 'nullable|string'
        ]);

        $id = $request->id;
        $field = $request->field;
        $value = $request->value;
        $table = $request->table ?? 'couriers';

        try {
            DB::beginTransaction();

            if ($table == 'couriers') {
                $courier = Courier::find($id);
                if ($field == 'weight') {
                    // Convert kg to grams and round as per store logic
                    $courier->weight = (ceil($value * 2) / 2) * 1000;
                } else {
                    $courier->$field = $value;
                }
                $courier->save();
            } elseif ($table == 'courier_billing_details') {
                DB::table('courier_billing_details')->where('courier_id', $id)->update([$field => $value]);
                DB::table('courier_shipping_details')->where('courier_id', $id)->update([$field => $value]);
            } elseif ($table == 'courier_shipping_details') {
                DB::table('courier_shipping_details')->where('courier_id', $id)->update([$field => $value]);
            } elseif ($table == 'courier_products') {
                // Update the first product or all? Usually the first one if it's a single value edit
                // For 'name' or 'amount' (Payment), we update the linked product
                DB::table('courier_products')->where('courier_id', $id)->update([$field => $value]);
            }

            DB::commit();

            // Format return value if needed
            $displayValue = $value;
            if ($field == 'weight') {
                $displayValue = round((ceil($value * 2) / 2), 2) . ' Kg';
            }

            return response()->json([
                'status' => true,
                'message' => 'Updated successfully',
                'new_value' => $displayValue
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to update: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel order - checks courier_company and calls appropriate courier cancel API
     */
    public function updateDelhiveryShipment(Request $request)
    {
        $request->validate([
            'order_id'         => 'required|exists:couriers,id',
            'waybill'          => 'required|string',
            'name'             => 'nullable|string',
            'phone'            => 'nullable|string',
            'pt'               => 'nullable|string|in:Prepaid,COD,Reverse',
            'add'              => 'nullable|string',
            'products_desc'    => 'nullable|string',
            'gm'               => 'nullable|numeric',
            'shipment_height'  => 'nullable|numeric',
            'shipment_width'   => 'nullable|numeric',
            'shipment_length'  => 'nullable|numeric',
        ]);

        $courierId = $request->order_id;
        $courier = Courier::with(['billingDetail', 'shippingDetail'])->find($courierId);

        if (!$courier) {
            return response()->json(['status' => false, 'message' => 'Order not found']);
        }

        // ✅ Payment type map — DB value => Delhivery API value
        $paymentTypeMap = [
            'Prepaid' => 'Pre-paid',
            'COD'     => 'COD',
            'Reverse' => 'Reverse',
        ];

        $delhiveryService = new \App\Services\DelhiveryShipmentService();

        // Build payload for Delhivery API
        $updateData = [
            'waybill' => $request->waybill,
        ];

        if ($request->filled('name'))         $updateData['name']             = $request->name;
        if ($request->filled('phone'))        $updateData['phone']            = $request->phone;
        if ($request->filled('pt'))           $updateData['pt']               = $paymentTypeMap[$request->pt] ?? $request->pt; // ✅ "Pre-paid"
        if ($request->filled('add'))          $updateData['add']              = $request->add;
        if ($request->filled('products_desc'))$updateData['products_desc']    = $request->products_desc;
        if ($request->filled('gm'))           $updateData['gm']               = (float) $request->gm;
        if ($request->filled('shipment_height')) $updateData['shipment_height'] = (float) $request->shipment_height;
        if ($request->filled('shipment_width'))  $updateData['shipment_width']  = (float) $request->shipment_width;
        if ($request->filled('shipment_length')) $updateData['shipment_length'] = (float) $request->shipment_length;

        $result = $delhiveryService->updateShipment($updateData);

        if ($result['status']) {

            // Update shipping details
            if ($courier->shippingDetail) {
                if ($request->filled('name')) {
                    $names = explode(' ', $request->name, 2);
                    $courier->shippingDetail->first_name = $names[0];
                    $courier->shippingDetail->last_name  = $names[1] ?? '';
                }
                if ($request->filled('phone')) $courier->shippingDetail->phone     = $request->phone;
                if ($request->filled('add'))   $courier->shippingDetail->address_1 = $request->add;
                $courier->shippingDetail->save();
            }

            if($courier->billingDetail){
                if ($request->filled('name')) {
                    $names = explode(' ', $request->name, 2);
                    $courier->billingDetail->first_name = $names[0];
                    $courier->billingDetail->last_name  = $names[1] ?? '';
                }
                if ($request->filled('phone')) $courier->billingDetail->phone     = $request->phone;
                if ($request->filled('add'))   $courier->billingDetail->address_1 = $request->add;
                $courier->billingDetail->save();
            }

            // ✅ Store original DB-friendly values (not Delhivery mapped values)
            if ($request->filled('gm'))              $courier->weight         = $request->gm;
            if ($request->filled('shipment_height')) $courier->height         = $request->shipment_height;
            if ($request->filled('shipment_width'))  $courier->breadth        = $request->shipment_width;
            if ($request->filled('shipment_length')) $courier->length         = $request->shipment_length;
            if ($request->filled('pt'))              $courier->payment_method = $request->pt; // ✅ "Prepaid" stored in DB

            $courier->save();

            return response()->json(['status' => true, 'message' => 'Shipment updated successfully']);
        }

        return response()->json([
            'status'  => false,
            'message' => $result['message'] ?? 'Failed to update shipment in Delhivery',
            'error'   => $result['error'] ?? null
        ]);
    }

    public function cancelOrder(Request $request)
    {
        $orderId = $request->input('id');

        $courier = Courier::find($orderId);

        if (!$courier) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found'
            ]);
        }

        $courierCompany = strtolower($courier->courier_company ?? '');
        $awbNumber = $courier->awb_number;

        if (empty($courierCompany) || empty($awbNumber)) {
            $oldStatus = $courier->courier_status;
            
            // Shopify Cancel API logic
            if (in_array($oldStatus, [0, 1, 3, 4]) && !empty($courier->shopify_id)) {
                $integration = \App\Models\ShopifyIntegration::where('user_id', $courier->vendor_id)->where('is_active', true)->first();
                if ($integration) {
                    $shopifyService = app(\App\Services\ShopifyService::class);
                    $shopifyService->cancelOrder($integration, $courier->shopify_id);
                }
            }

            // WooCommerce Cancel API logic
            if (in_array($oldStatus, [0, 1, 3, 4]) && !empty($courier->wc_id)) {
                $wcIntegration = \App\Models\WordPressIntegration::where('user_id', $courier->vendor_id)->where('is_active', true)->first();
                if ($wcIntegration) {
                    $wordPressService = app(\App\Services\WordPressService::class);
                    $wordPressService->cancelOrder($wcIntegration, $courier->wc_id);
                }
            }

            $courier->courier_status = 2;
            $courier->save();

            \App\Models\TrackingHistory::create([
                'courier_id' => $courier->id,
                'old_status' => $oldStatus,
                'new_status' => 2,
                'status_message' => 'Order Cancelled (No carrier details)',
                'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Order cancelled successfully (soft deleted)'
            ]);
        }

        $result = null;

        // Call appropriate service based on courier company
        switch ($courierCompany) {
            case 'xpressbees':
                $xpressbeeService = new \App\Services\XpressbeeShipmentService();
                $result = $xpressbeeService->cancelShipment($awbNumber, $orderId);
                break;

            case 'delhivery':
                if ($courier->courier_category === 'B2B') {
                    $delhiveryB2BService = new \App\Services\DelhiveryB2BShipmentService();
                    $result = $delhiveryB2BService->cancelShipment($courier->lrnum ?? $awbNumber);
                } else {
                    $delhiveryService = new \App\Services\DelhiveryShipmentService();
                    $result = $delhiveryService->cancelShipment($awbNumber);
                }
                break;

            case 'ekart':
                $ekartService = new \App\Services\EkartShipmentService();
                $ekartService->setCourierName('ekart');
                $result = $ekartService->cancelShipment($awbNumber, $orderId);
                break;

            case 'dtdc':
            case 'dtdc_surface':
            case 'dtdc_air':
                $dtdcService = new \App\Services\DTDCShipmentService();
                $result = $dtdcService->cancelShipment($awbNumber, $orderId);
                break;

            case 'amazon':
                $amazonService = new \App\Services\Amazonservice();
                $result = $amazonService->cancelShipment($courier->shipping_id);
                break;

            case 'shadowfax':
                $shadowfaxService = new \App\Services\Shadowfaxservice();
                $result = $shadowfaxService->cancelShipment($awbNumber);
                break;

            default:
                $oldStatus = $courier->courier_status;
                $courier->is_deleted = 0;
                $courier->courier_status = 2;
                $courier->save();

                \App\Models\TrackingHistory::create([
                    'courier_id' => $courier->id,
                    'old_status' => $oldStatus,
                    'new_status' => 2,
                    'status_message' => 'Order Cancelled (Unknown carrier)',
                    'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
                ]);

                return response()->json([
                    'status' => true,
                    'message' => 'No courier company found. Order cancelled (soft deleted)'
                ]);
        }

        if (in_array($courier->courier_status, [5, 6, 7])) {
            $result = ['status' => true];
        }

        if ($result && $result['status']) {
            $oldStatus = $courier->courier_status;

            // Shopify Cancel API logic
            if (in_array($oldStatus, [0, 1, 3, 4]) && !empty($courier->shopify_id)) {
                $integration = \App\Models\ShopifyIntegration::where('user_id', $courier->vendor_id)->where('is_active', true)->first();
                if ($integration) {
                    $shopifyService = app(\App\Services\ShopifyService::class);
                    $shopifyService->cancelOrder($integration, $courier->shopify_id);
                }
            }

            // WooCommerce Cancel API logic
            if (in_array($oldStatus, [0, 1, 3, 4]) && !empty($courier->wc_id)) {
                $wcIntegration = \App\Models\WordPressIntegration::where('user_id', $courier->vendor_id)->where('is_active', true)->first();
                if ($wcIntegration) {
                    $wordPressService = app(\App\Services\WordPressService::class);
                    $wordPressService->cancelOrder($wcIntegration, $courier->wc_id);
                }
            }

            // Handle RTO charge deduction if order status is 5, 6, 7 and rto_disabled is enabled
            $this->handleRtoDeductionForCancelledOrder($courier, $oldStatus);

            $newStatus = in_array($oldStatus, [5, 6, 7]) ? 9 : 2;
            $courier->is_deleted = $newStatus == 9 ? 0 : 1;
            $courier->courier_status = $newStatus;
            $courier->save();

            \App\Models\TrackingHistory::create([
                'courier_id' => $courier->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'status_message' => $newStatus == 9 ? 'Order Marked as RTO successfully' : 'Order Cancelled successfully',
                'tracking_data' => ['event' => $newStatus == 9 ? 'order_rto' : 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
            ]);

            return response()->json([
                'status' => true,
                'message' => $newStatus == 9 ? 'Order marked as RTO successfully' : 'Order cancelled successfully'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => $result['message'] ?? 'Failed to cancel order'
        ]);
    }
    public function downloadManifest(Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'Please select at least one order');
        }

        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        $orders = Courier::with(['vendor', 'products', 'warehouse', 'billingDetail'])
            ->whereIn('id', $ids)
            ->get();

        if ($orders->isEmpty()) {
            return back()->with('error', 'No orders found');
        }

        // Group by vendor and courier company
        $groupedOrders = $orders->groupBy(function ($order) {
            $vendorId = $order->vendor_id ?? '0';
            $courier = $order->courier_company ?? 'unknown';
            return $vendorId . '_' . $courier;
        });

        $pdf = Pdf::loadView('admin.orders.manifest_pdf', [
            'groupedOrders' => $groupedOrders,
            'manifestDate' => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('Manifest_' . now()->format('Ymd_His') . '.pdf');
    }

    public function downloadPOD($id)
    {
        $courier = Courier::with(['shippingDetail', 'billingDetail', 'vendor', 'products',])->find($id);

        if (!$courier) {
            return back()->with('error', 'Order not found');
        }

        $delivery_time = $courier->courier_status_date;
        $receiver_name = ($courier->shippingDetail->first_name ?? '') . ' ' . ($courier->shippingDetail->last_name ?? '');
        $courier_name = $courier->courier_company;

        // For Delhivery, fetch EPOD from API
        if ($courier->courier_company == 'delhivery' && ($courier->awb_number || $courier->lrnum)) {
            if ($courier->courier_category === 'B2B') {
                $delhiveryB2BService = new \App\Services\DelhiveryB2BShipmentService();
                $podResult = $delhiveryB2BService->downloadPOD($courier->lrnum ?? $courier->awb_number);
                if ($podResult['status']) {
                    $decoded = $podResult['data'];
                    $contentType = $podResult['content_type'];
                    $extension = 'pdf';
                    if (strpos($decoded, "\xff\xd8\xff") === 0) {
                        $contentType = 'image/jpeg';
                        $extension = 'jpg';
                    } elseif (strpos($decoded, "\x89PNG\r\n\x1a\n") === 0) {
                        $contentType = 'image/png';
                        $extension = 'png';
                    }
                    return response($decoded)
                        ->header('Content-Type', $contentType)
                        ->header('Content-Disposition', 'attachment; filename="POD_' . ($courier->lrnum ?? $courier->awb_number) . '.' . $extension . '"');
                } else {
                    \Illuminate\Support\Facades\Log::warning("Delhivery B2B POD download failed: " . $podResult['message']);
                }
            }

            \Illuminate\Support\Facades\Log::info("Delhivery EPOD download triggered", [
                'awb' => $courier->awb_number,
                'courier_company' => $courier->courier_company
            ]);

            $credential = \App\Models\CourierCredential::getByCourierName('delhivery');
            if ($credential && $credential->status) {
                $apiUrl = rtrim($credential->api_url ?? 'https://track.delhivery.com', '/');
                $token = $credential->bearer_token;
                
                \Illuminate\Support\Facades\Log::info("Delhivery credentials checked", [
                    'apiUrl' => $apiUrl,
                    'has_token' => !empty($token)
                ]);

                if ($token) {
                    try {
                        \Illuminate\Support\Facades\Log::info("Sending request to Delhivery EPOD API", [
                            'url' => $apiUrl . '/api/rest/fetch/pkg/document/',
                            'waybill' => $courier->awb_number
                        ]);

                        $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                            ->timeout(30)
                            ->withHeaders([
                                'Authorization' => 'Token ' . $token,
                                'Cookie' => 'sessionid=14901340921'
                            ])
                            ->get($apiUrl . '/api/rest/fetch/pkg/document/', [
                                'doc_type' => 'EPOD',
                                'waybill' => $courier->awb_number
                            ]);
                            
                        \Illuminate\Support\Facades\Log::info("Delhivery EPOD API response received", [
                            'status' => $response->status(),
                            'body' => $response->body()
                        ]);

                        if ($response->successful()) {
                            $resData = $response->json();
                            $epodArray = $resData['data']['EPOD'] ?? null;
                            if ($epodArray && is_array($epodArray) && !empty($epodArray)) {
                                $epodValue = $epodArray[0];
                                $decoded = null;
                                
                                if (filter_var($epodValue, FILTER_VALIDATE_URL)) {
                                    \Illuminate\Support\Facades\Log::info("EPOD is a URL, downloading content...", ['url' => $epodValue]);
                                    $fileResponse = \Illuminate\Support\Facades\Http::withoutVerifying()
                                        ->timeout(60)
                                        ->get($epodValue);
                                    
                                    if ($fileResponse->successful()) {
                                        $decoded = $fileResponse->body();
                                    } else {
                                        throw new \Exception("Failed to download EPOD file from URL: " . $epodValue);
                                    }
                                } else {
                                    \Illuminate\Support\Facades\Log::info("EPOD data found as base64, decoding...");
                                    $base64 = $epodValue;
                                    if (strpos($base64, ',') !== false) {
                                        $base64 = explode(',', $base64)[1];
                                    }
                                    $decoded = base64_decode($base64);
                                }
                                
                                if ($decoded) {
                                    $contentType = 'application/pdf';
                                    $extension = 'pdf';
                                    if (strpos($decoded, "\xff\xd8\xff") === 0) {
                                        $contentType = 'image/jpeg';
                                        $extension = 'jpg';
                                    } elseif (strpos($decoded, "\x89PNG\r\n\x1a\n") === 0) {
                                        $contentType = 'image/png';
                                        $extension = 'png';
                                    }
                                    
                                    \Illuminate\Support\Facades\Log::info("Serving EPOD file", [
                                        'contentType' => $contentType,
                                        'extension' => $extension,
                                        'size' => strlen($decoded)
                                    ]);

                                    return response($decoded)
                                        ->header('Content-Type', $contentType)
                                        ->header('Content-Disposition', 'attachment; filename="POD_' . $courier->awb_number . '.' . $extension . '"');
                                }
                            } else {
                                \Illuminate\Support\Facades\Log::warning("Delhivery EPOD array is empty or missing in response data");
                            }
                        } else {
                            \Illuminate\Support\Facades\Log::warning("Delhivery EPOD API request failed with status: " . $response->status());
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Delhivery EPOD API error: ' . $e->getMessage(), [
                            'exception' => $e
                        ]);
                    }
                } else {
                    \Illuminate\Support\Facades\Log::warning("Delhivery token is empty in credentials");
                }
            } else {
                \Illuminate\Support\Facades\Log::warning("Delhivery credentials not found or inactive", [
                    'found' => !empty($credential),
                    'status' => $credential->status ?? null
                ]);
            }
        }

        // For Delhivery (fallback) or other courier companies, try to get exact time from tracking or generate PDF
        if ($courier->courier_company == 'delhivery' && $courier->awb_number) {
            $delhiveryService = new \App\Services\DelhiveryShipmentService();
            $tracking = $delhiveryService->getTrackingStatus($courier->awb_number);
            
            if ($tracking['status'] && isset($tracking['data']['ShipmentData'][0]['Shipment']['Scans'])) {
                $scans = $tracking['data']['ShipmentData'][0]['Shipment']['Scans'];
                foreach ($scans as $scan) {
                    $status = $scan['ScanDetail']['Scan'] ?? '';
                    if (stripos($status, 'Delivered') !== false) {
                        $dateTime = $scan['ScanDetail']['StatusDateTime'] ?? '';
                        if ($dateTime) {
                            $delivery_time = \Carbon\Carbon::parse($dateTime)->format('d M Y, h:i a');
                        }
                        break;
                    }
                }
            }
        }

        $pdf = Pdf::loadView('admin.orders.pod', [
            'order' => $courier,
            'delivery_time' => $delivery_time,
            'receiver_name' => $receiver_name,
            'courier_name' => $courier_name,
        ]);

        return $pdf->download('POD_' . ($courier->awb_number ?? $courier->id) . '.pdf');
    }

    /**
     * Update courier status by AWB number
     */
    public function updateStatusByAwb(Request $request)
    {
        $request->validate([
            'awb_number' => 'required|string',
            'courier_status' => 'required|integer|min:0|max:17'
        ]);

        $awbNumber = trim($request->awb_number);
        $courierStatus = $request->courier_status;

        // Find courier by AWB number
        $courier = Courier::where('awb_number', $awbNumber)->first();

        if (!$courier) {
            return response()->json([
                'status' => false,
                'message' => 'No order found with AWB number: ' . $awbNumber
            ]);
        }

        $oldStatus = $courier->courier_status;

        // If transitioning from RTO (9) to In Transit (5), refund/reverse the RTO charge if rto_disabled is enabled
        if ($oldStatus == 9 || $oldStatus == 10 && $courierStatus == 5) {
            $vendorId = $courier->vendor_id;
            $companyName = $courier->courier_company;

            // Map company name as per VendorRateHelper logic
            $searchCompany = strtolower($companyName);
            if (str_contains($searchCompany, 'ekart')) $searchCompany = 'Ekart Logistics';
            if (str_contains($searchCompany, 'amazon')) $searchCompany = 'Amazon Shipping';
            if (str_contains($searchCompany, 'xpressbees')) $searchCompany = 'Xpressbees';
            if (str_contains($searchCompany, 'delhivery b2b')) $searchCompany = 'Delhivery B2B';
            else if (str_contains($searchCompany, 'delhivery air')) $searchCompany = 'Delhivery Air';
            else if (str_contains($searchCompany, 'delhivery')) $searchCompany = 'Delhivery Surface';
            if (str_contains($searchCompany, 'dtdc air')) $searchCompany = 'DTDC AIR';
            else if (str_contains($searchCompany, 'dtdc')) $searchCompany = 'DTDC Surface';

            // Get the vendor's assigned rate cart or fallback to default
            $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
            $rateCart = null;
            if ($assignment && !$assignment->is_custom) {
                $rateCart = RateCart::find($assignment->rate_cart_id);
            } else {
                $rateCart = RateCart::where('status', 1)->first();
            }

            if ($rateCart) {
                $rateItem = $rateCart->items()
                    ->where('company_name', 'LIKE', "%$searchCompany%")
                    ->first();

                if ($rateItem && $rateItem->rto_disabled == 1) {
                    $shippingAmount = floatval($courier->shipping_charges);

                    if ($shippingAmount > 0) {
                        $vendor = User::find($vendorId);
                        if ($vendor) {
                            $vendor->wallet_balance = ($vendor->wallet_balance ?? 0) + $shippingAmount;
                            $vendor->save();

                            Passbook::create([
                                'user_id' => $vendor->id,
                                'description' => "RTO Reversal Charge (Order ID: {$courier->order_id})",
                                'credit' => $shippingAmount,
                                'debit' => 0,
                                'balance' => $vendor->wallet_balance,
                                'courier_id' => $courier->id,
                            ]);

                            Log::info('RTO Reversal Charge processed on manual status update', [
                                'order_id' => $courier->order_id,
                                'vendor_id' => $vendor->id,
                                'amount' => $shippingAmount,
                                'old_status' => $oldStatus
                            ]);
                        }
                    }
                }
            }
        }

        // Update the courier status
        $courier->courier_status = $courierStatus;
        $courier->courier_status_date = now();
        $courier->save();

        // Get status name for response
        $statusNames = [
            0 => 'New Order',
            1 => 'Ready to Ship',
            2 => 'Cancelled',
            3 => 'Pickup Scheduled',
            4 => 'Pickup Done',
            5 => 'In Transit',
            6 => 'Reached Destination',
            7 => 'Out for Delivery',
            8 => 'Delivered',
            9 => 'RTO Initiated',
            10 => 'RTO In Transit',
            11 => 'RTO Reached Origin',
            12 => 'RTO Out for Delivery',
            13 => 'RTO Delivered',
            15 => 'Lost',
            16 => 'Damaged',
            17 => 'RTO Damaged'
        ];

        $statusName = $statusNames[$courierStatus] ?? 'Unknown Status';

        return response()->json([
            'status' => true,
            'message' => 'Order status updated successfully to "' . $statusName . '" for AWB: ' . $awbNumber,
            'data' => [
                'order_id' => $courier->order_id,
                'awb_number' => $awbNumber,
                'new_status' => $courierStatus,
                'status_name' => $statusName
            ]
        ]);
    }

    public function getOrderShipmentRates(Request $request)
    {
        $id = $request->id;
        $courier = Courier::with(['shippingDetail', 'billingDetail', 'warehouse', 'products'])->find($id);
        
        if (!$courier) {
            return response()->json(['status' => false, 'message' => 'Order not found']);
        }

        $originPincode = $courier->warehouse->zip_code ?? null;
        $destPincode = $courier->shippingDetail->pin_code ?? null;
        $weightInGrams = $courier->weight;
        $paymentMethod = $courier->payment_method;
        $transportMode = $courier->transport_mode ?? 'Surface';
        
        $grandTotal = $courier->products->sum(function ($product) {
            return (float)$product->qty * (float)$product->amount;
        });
        
        $orderValue = ($paymentMethod == 'COD') ? (float)$courier->cod_amt : (float)$grandTotal;

        $courierRates = [];
        
        // --- Pre-calculate Zone for Performance ---
        $originCity = $courier->warehouse->city ?? '';
        $originState = $courier->warehouse->state ?? '';
        $deliverCity = $courier->shippingDetail->city ?? '';
        $deliverState = $courier->shippingDetail->state ?? '';

        // If city/state are missing, fetch them once from pincode
        if (!$originCity || !$originState) {
            $originData = getCityState($originPincode);
            $originCity = $originData['city'] ?? '';
            $originState = $originData['state'] ?? '';
        }
        if (!$deliverCity || !$deliverState) {
            $destData = getCityState($destPincode);
            $deliverCity = $destData['city'] ?? '';
            $deliverState = $destData['state'] ?? '';
        }

        $preCalculatedZone = ShippingZoneHelper::determineZone($originCity, $originState, $deliverCity, $deliverState, $originPincode, $destPincode);
        // ------------------------------------------

        if ($courier->courier_category === 'B2B') {
            $companies = [
                'Delhivery' => 'Delhivery B2B',
                'Ekart' => 'Ekart Logistics',
            ];
        } else {
            if (strtolower($transportMode) == 'express' || strtolower($transportMode) == 'air') {
                $companies = [
                    'Delhivery' => 'Delhivery Air',
                    'DTDC' => 'DTDC AIR',
                    'Amazon' => 'Amazon Shipping',
                ];
            } else {
                $companies = [
                    'Ekart' => 'Ekart Logistics',
                    'Xpressbees' => 'Xpressbees',
                    'Delhivery' => 'Delhivery Surface',
                    'DTDC' => 'DTDC Surface',
                    'Amazon' => 'Amazon Shipping',
                    'Shadowfax' => 'Shadowfax',
                ];
            }
        }

        foreach ($companies as $key => $companyName) {
            $calcCodCharge = 0;
            $rate = VendorRateHelper::calculateShippingRate(
                $courier->vendor_id,
                $weightInGrams,
                $orderValue,
                $paymentMethod,
                $transportMode,
                $originPincode,
                $destPincode,
                $courier->warehouse_id,
                $companyName,
                $calcCodCharge,
                $preCalculatedZone // Pass pre-calculated zone
            );

            // Fetch actual company names for the "Ship Now" key
            $shipKey = strtolower($key);
            if ($shipKey == 'delhivery' && (strtolower($transportMode) == 'express' || strtolower($transportMode) == 'air')) $shipKey = 'delhivery_air';
            if ($shipKey == 'dtdc' && (strtolower($transportMode) == 'express' || strtolower($transportMode) == 'air')) $shipKey = 'dtdc_air';

            $courierRates[] = [
                'name' => $companyName,
                'key' => $shipKey,
                'weight' => ($weightInGrams / 1000) . ' Kg',
                'rate' => round($rate, 2),
                'cod_charges' => round($calcCodCharge, 2)
            ];
        }

        $pickupCity = $originCity;
        $pickupState = $originState;
        $deliverCity = $deliverCity;
        $deliverState = $deliverState;

        $estimatedDays = '5–7 days';
        $zoneLabel = 'Rest of India (ROI)';
        if ($preCalculatedZone === 'within_city') {
            $estimatedDays = '1–2 days';
            $zoneLabel = 'Within City';
        } elseif ($preCalculatedZone === 'within_state') {
            $estimatedDays = '3–5 days';
            $zoneLabel = 'Within State';
        } elseif ($preCalculatedZone === 'regional') {
            $estimatedDays = '3–4 days';
            $zoneLabel = 'Regional';
        } elseif ($preCalculatedZone === 'metro') {
            $estimatedDays = '3–4 days';
            $zoneLabel = 'Metro to Metro';
        } elseif ($preCalculatedZone === 'ne_jk') {
            $estimatedDays = '8–10 days';
            $zoneLabel = 'North East';
        }

        return response()->json([
            'status' => true,
            'order_details' => [
                'pickup' => ($courier->warehouse->zip_code ?? '') . ' (' . $pickupCity . ', ' . $pickupState . ')',
                'deliver' => ($courier->shippingDetail->pin_code ?? '') . ' (' . $deliverCity . ', ' . $deliverState . ')',
                'value' => '₹' . number_format($orderValue, 2),
                'raw_value' => (float)$orderValue,
                'payment_mode' => $paymentMethod,
                'weight' => ($weightInGrams / 1000) . ' Kg',
                'est_delivery_days' => $estimatedDays,
                'zone_label' => $zoneLabel,
            ],
            'rates' => $courierRates
        ]);
    }

    public function processSingleShipment(Request $request)
    {
        $orderId = $request->order_id;
        $courierCompany = $request->courier_company;
        
        $order = Courier::find($orderId);
        if ($order) {
            $hasRateCard = \App\Models\VendorRateCartAssignment::where('vendor_id', $order->vendor_id)->exists();
            if (!$hasRateCard) {
                return response()->json(['status' => false, 'message' => 'Cannot ship order: Rate card is not assigned to this vendor. Please contact admin.']);
            }
        }

        // Wrap ID in array because bulk methods expect an array
        $request->merge([
            'order_ids' => [$orderId],
            'eway_no' => $request->eway_no,
            'transport_id' => $request->transport_id
        ]);

        if (str_contains($courierCompany, 'ekart')) {
            return $this->createEkartShipment($request);
        } elseif (str_contains($courierCompany, 'xpressbee')) {
            return $this->createXpressbeeShipment($request);
        } elseif (str_contains($courierCompany, 'delhivery')) {
            return $this->createDelhiveryShipment($request);
        } elseif (str_contains($courierCompany, 'dtdc')) {
            return $this->createDtdcShipment($request);
        } elseif (str_contains($courierCompany, 'amazon')) {
            return $this->createAmazonShipment($request);
        } elseif (str_contains($courierCompany, 'shadowfax')) {
            return $this->createShadowfaxShipment($request);
        }

        return response()->json(['status' => false, 'message' => 'Invalid courier partner selected']);
    }

    /**
     * Handle RTO charge deduction on cancellation if order was in-transit/destination status (5, 6)
     * and rto_disabled is enabled in the vendor rate cart.
     */
    private function handleRtoDeductionForCancelledOrder(Courier $courier, $oldStatus)
    {
        if (in_array($oldStatus, [5, 6, 7])) {
            $vendorId = $courier->vendor_id;
            $companyName = $courier->courier_company;

            // Map company name as per VendorRateHelper logic
            $searchCompany = strtolower($companyName);
            if (str_contains($searchCompany, 'ekart')) $searchCompany = 'Ekart Logistics';
            if (str_contains($searchCompany, 'amazon')) $searchCompany = 'Amazon Shipping';
            if (str_contains($searchCompany, 'xpressbees')) $searchCompany = 'Xpressbees';
            if (str_contains($searchCompany, 'delhivery b2b')) $searchCompany = 'Delhivery B2B';
            else if (str_contains($searchCompany, 'delhivery air')) $searchCompany = 'Delhivery Air';
            else if (str_contains($searchCompany, 'delhivery')) $searchCompany = 'Delhivery Surface';
            if (str_contains($searchCompany, 'dtdc air')) $searchCompany = 'DTDC AIR';
            else if (str_contains($searchCompany, 'dtdc')) $searchCompany = 'DTDC Surface';
            else if (str_contains($searchCompany, 'amazon')) $searchCompany = 'Amazon Shipping';

            // Get the vendor's assigned rate cart or fallback to default
            $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
            $rateCart = null;
            if ($assignment && !$assignment->is_custom) {
                $rateCart = RateCart::find($assignment->rate_cart_id);
            } else {
                $rateCart = RateCart::where('status', 1)->first();
            }

            if ($rateCart) {
                $rateItem = $rateCart->items()
                    ->where('company_name', 'LIKE', "%$searchCompany%")
                    ->first();

                if ($rateItem && $rateItem->rto_disabled == 1) {
                    $shippingAmount = floatval($courier->shipping_charges);

                    if ($shippingAmount > 0) {
                        $vendor = User::find($vendorId);
                        if ($vendor) {
                            $vendor->wallet_balance = ($vendor->wallet_balance ?? 0) - $shippingAmount;
                            $vendor->save();

                            Passbook::create([
                                'user_id' => $vendor->id,
                                'description' => "RTO Charge on Cancel (Order ID: {$courier->order_id})",
                                'credit' => 0,
                                'debit' => $shippingAmount,
                                'balance' => $vendor->wallet_balance,
                                'courier_id' => $courier->id,
                            ]);

                            Log::info('RTO Charge on Cancel processed', [
                                'order_id' => $courier->order_id,
                                'vendor_id' => $vendor->id,
                                'amount' => $shippingAmount,
                                'old_status' => $oldStatus
                            ]);
                        }
                    }
                }
            }
        }
    }

    /**
     * Trigger tracking API directly upon shipment creation so the courier status is updated immediately.
     */
    protected function triggerImmediateTracking(Courier $courier): void
    {
        try {
            $trackingController = new TrackingController();
            $trackingRequest = new Request(['courier_id' => $courier->id]);
            $response = $trackingController->getTrackingStatus($trackingRequest);
            $responseData = method_exists($response, 'getData') ? $response->getData(true) : $response;
            $courier->refresh();
            Log::info("Immediate tracking triggered for Courier ID {$courier->id} (AWB: {$courier->awb_number})", [
                'courier_status' => $courier->courier_status,
                'response' => $responseData
            ]);
        } catch (\Throwable $e) {
            Log::warning("Immediate tracking fetch failed for Courier ID {$courier->id} (AWB: {$courier->awb_number}): " . $e->getMessage());
        }
    }
}
