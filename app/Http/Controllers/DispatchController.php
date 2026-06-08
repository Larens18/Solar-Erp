<?php

namespace App\Http\Controllers;

use App\Helpers\DispatchHelper;
use App\Helpers\GetItemName;
use App\Helpers\StockTransactionHelper;
use App\Helpers\WhatsAppHelper;
use App\Http\Requests\StoreDispatchRequest;
use App\Http\Requests\UpdateDispatchRequest;
use App\Models\DealerBom;
use App\Models\DealerBomItem;
use App\Models\Dispatch;
use App\Models\DispatchAttachment;
use App\Models\DispatchItems;
use App\Models\ItemStore;
use App\Models\StockTransactions;
use App\Models\User;
use App\Models\WhatsAppScheduleReminder;
use App\Models\WhatsAppSendLogs;
use App\Models\WhatsAppTemplate;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class DispatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {

            $query = Dispatch::with([
                'user',
                'items',
                'sale_order',
            ])->latest();

            return DataTables::of($query)

                ->addIndexColumn()

                ->editColumn('dispatch_date', function ($row) {

                    // dd($row->sale_order->sale_order_number);

                    return $row->dispatch_date
                        ? Carbon::parse($row->dispatch_date)->format('d-m-Y')
                        : '-';
                })

                ->addColumn('dispatch_by', function ($row) {

                    return $row->user->name ?? '-';
                })
                ->addColumn('total_items', function ($row) {

                    return '
                    <button type="button"
                        class="btn btn-sm btn-primary view-items-btn"
                        data-id="'.$row->id.'">

                        <i class="bi bi-box-seam me-1"></i>

                        Items

                        <span class="badge bg-light text-dark">
                            '.$row->items->count().'
                        </span>

                    </button>
                ';
                })
                ->addColumn('so_number', function ($row) {

                    return $row->sale_order->sales_order_number ?? '-';

                })
                ->addColumn('bom_number', function ($row) {

                    return $row->bom->bom_number ?? '-';
                })

                ->addColumn('action', function ($row) {
                    return view('dispatch.action', [
                        'id' => $row->id,
                        'status' => $row->status,
                        'row' => $row,
                    ])->render();
                })

                ->rawColumns([
                    'so_number',   'total_items', 'action',
                ])

                ->make(true);
        }

        return view('dispatch.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $dom_details = DealerBom::find($request->bom_id);
        if (! $dom_details) {
            return redirect()->route('dealer.bom.index')->with('error', 'BOM not found.');
        }
        $users = User::with('roles')
            ->whereNot('user_type', 'dealer')
            ->get()
            ->map(function ($u) {
                $roles = $u->roles->pluck('name')->toArray();
                $isDealer = $u->user_type === 'dealer' || in_array('Dealer', $roles);
                $roleStr = $isDealer ? 'Dealer' : implode(', ', $roles);

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'roles' => $roles,
                    'is_dealer' => $isDealer,
                    'display_name' => $u->name.($roleStr ? " ({$roleStr})" : ''),
                ];
            });
        // Fetch all stock quantities
        $itemStocks = ItemStore::whereIn('item_id', $dom_details->items->pluck('item_id'))->get()->keyBy('item_id');
        // dd($itemStocks);
        // GROUP ITEMS BY KIT
        $groupedItems = $dom_details->items->groupBy(function ($item) {
            return $item->kit_id ? 'kit_'.$item->kit_id : 'direct_items';
        });

        return view('dispatch.create', compact('users', 'dom_details', 'itemStocks', 'groupedItems'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDispatchRequest $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();
            $dispatch = Dispatch::create([
                'dispatch_number' => DispatchHelper::dispatch_number(),
                'dealer_bom_id' => $request->bom_id,
                'created_by' => auth()->id(),
                'sale_order_id' => $request->sale_order_id,
                'dispatch_date' => $request->dispatch_date,
                'vehicle_number' => $request->vehicle_number,
                'driver_name' => $request->driver_name,
                'driver_phone' => $request->driver_phone,
                'lr_docket_number' => $request->lr_docket_number,
                'expected_delivery_date' => $request->expected_delivery_date,
                'dispatched_by' => $request->dispatched_by,
                'remarks' => $request->remarks,

            ]);
            if ($request->has('attachments') && is_array($request->attachments)) {
                foreach ($request->attachments as $key => $attachment) {

                    if ($request->hasFile("attachments.$key.file")) {

                        $file = $request->file("attachments.$key.file");

                        $fileName = time().'_'.$file->getClientOriginalName();
                        $filePath = 'uploads/documents/dispatch/attachments/'.$fileName;

                        // Move file
                        $file->move(public_path('uploads/documents/dispatch/attachments'), $fileName);

                        $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                        // Save
                        $dispatch->attachments()->create([
                            'dispatch_id' => $dispatch->id,
                            'file_path' => $filePath,
                            'real_file_name' => $fileNameWithoutExt,
                            'remark' => $attachment['remark'] ?? null,
                        ]);
                    }
                }
            }
            if ($request->items) {

                foreach ($request->items as $type => $items) {

                    foreach ($items as $item) {

                        // SKIP ZERO QTY
                        if (($item['dispatch_qty'] ?? 0) <= 0) {
                            continue;
                        }

                        // =========================
                        // SAVE DISPATCH ITEM
                        // =========================

                        $dispatch_item = $dispatch->items()->create([

                            'dispatch_id' => $dispatch->id,

                            'type' => $type,

                            'item_name' => $item['item_name'],

                            'bom_item_id' => $item['bom_item_id'],

                            'item_id' => $item['item_id'],

                            'kit_id' => $item['kit_id'],

                            'dispatch_qty' => $item['dispatch_qty'],

                            'remark' => $item['remark'] ?? null,

                        ]);

                        // =========================
                        // STOCK CHECK
                        // =========================

                        $store = ItemStore::where('item_id', $item['item_id'])
                            ->first();

                        if ($store) {

                            $beforeStock = $store->available_qty;

                            $dispatchQty = (float) $item['dispatch_qty'];

                            $afterStock = $beforeStock - $dispatchQty;

                            // PREVENT NEGATIVE STOCK
                            if ($afterStock < 0) {

                                throw new \Exception(
                                    'Insufficient stock for item: '.$item['item_name']
                                );
                            }

                            // =========================
                            // STOCK TRANSACTION
                            // =========================

                            StockTransactions::create([

                                'transaction_no' => StockTransactionHelper::transaction_no(),

                                'transaction_date' => $request->dispatch_date,

                                'item_id' => $item['item_id'],

                                'item_name' => GetItemName::getitemname(
                                    $item['item_id'],
                                    'item'
                                ),

                                'transaction_type' => 'Dispatch',

                                'qty' => $dispatchQty,

                                'before_stock' => $beforeStock,

                                'after_stock' => $afterStock,

                                'purchase_price' => 0,

                                'selling_price' => 0,

                                'created_by' => Auth::id(),

                                'remarks' => $item['remark'] ?? null,

                                'total_purchase_price' => 0,

                                'total_selling_price' => 0,

                                'dispatch_id' => $dispatch->id,

                                'dispatch_item_id' => $dispatch_item->id,

                                'operation' => 'Substraction',

                            ]);

                            // =========================
                            // UPDATE STOCK
                            // =========================

                            $store->update([
                                'available_qty' => $afterStock,
                            ]);
                            // =========================
                            // UPDATE STOCK
                            // =========================

                            $dom_item = DealerBomItem::where('id', $item['bom_item_id'])->first();

                            if ($dom_item) {

                                $dom_dispatch = $dom_item->dispatched_qty;

                                // $dom_after_dispatch = $dom_before_dispatch + $dispatchQty;

                                $dom_item->update([
                                    'dispatched_qty' => $dom_dispatch + $item['dispatch_qty'],
                                    'rem_qty' => $dom_item->rem_qty - $item['dispatch_qty'],
                                ]);

                            }
                        }
                    }
                }
            }
            DB::commit();

            return redirect()->route('dispatch.index')->with('success', 'Dispatch created successfully.');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollBack();
            Log::error('Dispatch Create Error: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to Dispatch Create: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Dispatch $dispatch)
    {
        return view('dispatch.show', compact('dispatch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dispatch $dispatch)
    {
        $dom_details = DealerBom::find($dispatch->dealer_bom_id);
        if (! $dom_details) {
            return redirect()->route('dealer.bom.index')->with('error', 'BOM not found.');
        }
        $users = User::with('roles')
            ->whereNot('user_type', 'dealer')
            ->get()
            ->map(function ($u) {
                $roles = $u->roles->pluck('name')->toArray();
                $isDealer = $u->user_type === 'dealer' || in_array('Dealer', $roles);
                $roleStr = $isDealer ? 'Dealer' : implode(', ', $roles);

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'roles' => $roles,
                    'is_dealer' => $isDealer,
                    'display_name' => $u->name.($roleStr ? " ({$roleStr})" : ''),
                ];
            });
        // Fetch all stock quantities
        $itemStocks = ItemStore::whereIn('item_id', $dom_details->items->pluck('item_id'))->get()->keyBy('item_id');
        // dd($itemStocks);
        // GROUP ITEMS BY KIT
        $groupedItems = $dom_details->items->groupBy(function ($item) {
            return $item->kit_id ? 'kit_'.$item->kit_id : 'direct_items';
        });
        $dispatchItems = DispatchItems::where('dispatch_id', $dispatch->id)
            ->get()
            ->keyBy('bom_item_id');

        return view('dispatch.edit', compact('users', 'dom_details', 'itemStocks', 'groupedItems', 'dispatch', 'dispatchItems'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDispatchRequest $request, Dispatch $dispatch)
    {
        try {

            DB::beginTransaction();

            // =====================================
            // UPDATE DISPATCH MAIN
            // =====================================

            $dispatch->update([

                'dispatch_date' => $request->dispatch_date,

                'vehicle_number' => $request->vehicle_number,

                'driver_name' => $request->driver_name,

                'driver_phone' => $request->driver_phone,

                'lr_docket_number' => $request->lr_docket_number,

                'expected_delivery_date' => $request->expected_delivery_date,

                'dispatched_by' => $request->dispatched_by,

                'remarks' => $request->remarks,

            ]);

            // =====================================
            // ATTACHMENTS
            // =====================================

            if ($request->has('attachments') && is_array($request->attachments)) {

                foreach ($request->attachments as $key => $attachment) {

                    if ($request->hasFile("attachments.$key.file")) {

                        $file = $request->file("attachments.$key.file");

                        $fileName = time().'_'.$file->getClientOriginalName();

                        $filePath = 'uploads/documents/dispatch/attachments/'.$fileName;

                        $file->move(
                            public_path('uploads/documents/dispatch/attachments'),
                            $fileName
                        );

                        $fileNameWithoutExt = pathinfo(
                            $file->getClientOriginalName(),
                            PATHINFO_FILENAME
                        );

                        $dispatch->attachments()->create([

                            'dispatch_id' => $dispatch->id,

                            'file_path' => $filePath,

                            'real_file_name' => $fileNameWithoutExt,

                            'remark' => $attachment['remark'] ?? null,
                        ]);
                    }
                }
            }

            // =====================================
            // GET OLD ITEMS
            // =====================================

            $oldItems = $dispatch->items;

            // =====================================
            // REVERSE OLD STOCK + BOM
            // =====================================

            foreach ($oldItems as $oldItem) {

                // RETURN STOCK

                $store = ItemStore::where(
                    'item_id',
                    $oldItem->item_id
                )->first();

                if ($store) {

                    $store->increment(
                        'available_qty',
                        $oldItem->dispatch_qty
                    );
                }

                // REVERSE BOM

                $domItem = DealerBomItem::where(
                    'id',
                    $oldItem->bom_item_id
                )->first();

                if ($domItem) {

                    $domItem->update([

                        'dispatched_qty' => $domItem->dispatched_qty - $oldItem->dispatch_qty,

                        'rem_qty' => $domItem->rem_qty + $oldItem->dispatch_qty,
                    ]);
                }

                // DELETE STOCK TXN

                StockTransactions::where(
                    'dispatch_item_id',
                    $oldItem->id
                )->delete();
            }

            // =====================================
            // DELETE OLD ITEMS
            // =====================================

            $dispatch->items()->delete();

            // =====================================
            // SAVE NEW ITEMS
            // =====================================

            if ($request->items) {

                foreach ($request->items as $type => $items) {

                    foreach ($items as $item) {

                        // SKIP ZERO QTY

                        if (($item['dispatch_qty'] ?? 0) <= 0) {

                            continue;
                        }

                        $newQty = (float) $item['dispatch_qty'];

                        // =====================================
                        // SAVE DISPATCH ITEM
                        // =====================================

                        $dispatchItem = $dispatch->items()->create([

                            'dispatch_id' => $dispatch->id,

                            'type' => $type,

                            'item_name' => $item['item_name'],

                            'bom_item_id' => $item['bom_item_id'],

                            'item_id' => $item['item_id'],

                            'kit_id' => $item['kit_id'],

                            'dispatch_qty' => $newQty,

                            'remark' => $item['remark'] ?? null,

                        ]);

                        // =====================================
                        // STOCK CHECK
                        // =====================================

                        $store = ItemStore::where(
                            'item_id',
                            $item['item_id']
                        )->first();

                        if ($store) {

                            $beforeStock = $store->available_qty;

                            $afterStock = $beforeStock - $newQty;

                            // PREVENT NEGATIVE STOCK

                            if ($afterStock < 0) {

                                throw new \Exception(
                                    'Insufficient stock for item: '.
                                    $item['item_name']
                                );
                            }

                            // =====================================
                            // STOCK TRANSACTION
                            // =====================================

                            StockTransactions::create([

                                'transaction_no' => StockTransactionHelper::transaction_no(),

                                'transaction_date' => $request->dispatch_date,

                                'item_id' => $item['item_id'],

                                'item_name' => GetItemName::getitemname(
                                    $item['item_id'],
                                    'item'
                                ),

                                'transaction_type' => 'Dispatch',

                                'qty' => $newQty,

                                'before_stock' => $beforeStock,

                                'after_stock' => $afterStock,

                                'purchase_price' => 0,

                                'selling_price' => 0,

                                'created_by' => Auth::id(),

                                'remarks' => $item['remark'] ?? null,

                                'total_purchase_price' => 0,

                                'total_selling_price' => 0,

                                'dispatch_id' => $dispatch->id,

                                'dispatch_item_id' => $dispatchItem->id,

                                'operation' => 'Substraction',

                            ]);

                            // UPDATE STOCK

                            $store->update([

                                'available_qty' => $afterStock,
                            ]);
                        }

                        // =====================================
                        // UPDATE BOM ITEM
                        // =====================================

                        $domItem = DealerBomItem::where(
                            'id',
                            $item['bom_item_id']
                        )->first();

                        if ($domItem) {

                            $domItem->update([

                                'dispatched_qty' => $domItem->dispatched_qty + $newQty,

                                'rem_qty' => $domItem->rem_qty - $newQty,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('dispatch.index')
                ->with('success', 'Dispatch updated successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error(
                'Dispatch Update Error: '.$e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Failed to update dispatch: '.
                    $e->getMessage()
                );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dispatch $dispatch)
    {
        //
    }

    public function deleteAttachment($id)
    {
        $attachment = DispatchAttachment::findOrFail($id);

        // DELETE FILE
        if ($attachment->file_path &&
            file_exists(public_path($attachment->file_path))) {

            unlink(public_path($attachment->file_path));
        }

        $attachment->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    public function pdf(int $dispatchId)
    {
        $dispatch = Dispatch::with(['items', 'user'])->findOrFail($dispatchId);

        $merged = [];
        foreach ($dispatch->items as $it) {
            $rid = (int) $it->ref_id;
            if (! isset($merged[$rid])) {
                $merged[$rid] = ['label' => $it->item_name, 'qty' => $it->dispatch_qty, 'remark' => []];
            }
            $merged[$rid]['qty'] += (float) $it->qty;
            if ($it->remark) {
                $merged[$rid]['remark'][] = $it->remark;
            }
        }
        $merged = array_map(function ($r) {
            $r['qty'] = rtrim(rtrim(number_format($r['qty'], 2, '.', ''), '0'), '.');
            $r['remark'] = implode('; ', array_unique($r['remark']));

            return $r;
        }, $merged);
        ksort($merged);

        $pdf = Pdf::loadView('dispatch.pdf', [
            'dispatch' => $dispatch,
            'rows' => array_values($merged),

        ]);

        return $pdf->stream('Dispatch-'.$dispatch->dispatch_no.'.pdf');
    }

    public function items($id)
    {
        $dispatch = Dispatch::with([
            'items',
        ])->findOrFail($id);

        return response()->json($dispatch);
    }

    public function whatsappDetails($id)
    {
        $dispatch = Dispatch::findOrFail($id);

        $template = WhatsAppTemplate::where('name', 'dispatch')->first();
        // dd($template);
        $message = $template->body ?? '';

        $message = str_replace(
            '[Dealer Name]',
            $dispatch->sale_order->dealer->name ?? '',
            $message
        );

        $message = str_replace(
            '[Dispatch No]',
            $dispatch->dispatch_number ?? 'N/A',
            $message
        );

        $message = str_replace(
            '[Sales Order No]',
            $dispatch->sale_order->sales_order_number ?? 'N/A',
            $message
        );

        $message = str_replace(
            '[Date]',
            $dispatch->dispatch_date ?? 'N/A',
            $message
        );

        // dd($message);

        return response()->json([

            'customer_name' => $dispatch->sale_order->dealer->name,
            'id' => $dispatch->id,

            'mobile' => $dispatch->sale_order->dealer->mobile,

            'message' => $message,

            'pdf_url' => route(
                'dispatch.pdf',
                $dispatch->id
            ),
        ]);
    }

    public function send_whatsapp(Request $request)
    {
        // dd($request->all());
        $request->validate([
            // 'mobile' => 'required|string',
            'message' => 'required|string',
            // 'pdf_url' => 'nullable|url',
            'dealer_dispatch_id' => 'required|exists:dispatches,id',
        ]);

        try {

            // Implement your WhatsApp sending logic here using the provided mobile, message, and pdf_url
            // This could involve calling an external API or service to send the WhatsApp message

            $dispatch = Dispatch::where('id', $request->dealer_dispatch_id)->first();

            $whatsapp_setting = WhatsAppHelper::whatsapp_setting();
            if (! $whatsapp_setting) {
                return redirect()
                    ->back()
                    ->with(
                        'msg',
                        'WhatsApp API is disabled. Please enable it from settings to send campaign.'
                    );
            }
            if (! $whatsapp_setting->api_key) {
                return redirect()
                    ->back()->with('msg', 'WhatsApp API Key is missing. Please add it in settings to send campaign.');
            }
            $currentTime = now()->format('H:i:s');

            $fromTime = Carbon::parse($whatsapp_setting->from_time)->format('H:i:s');
            $toTime = Carbon::parse($whatsapp_setting->to_time)->format('H:i:s');

            if ($currentTime >= $fromTime && $currentTime <= $toTime) {

                // Allowed timing ke andar hai
                // Campaign abhi send karo

                // your send campaign code here

            } else {

                // Allowed timing ke bahar hai
                // Schedule karo

                $scheduleDateTime = now();

                // Agar current time to_time ke baad hai to kal ke from_time par schedule karo
                if ($currentTime > $toTime) {
                    $scheduleDateTime = now()->addDay();
                }

                $scheduleDateTime->setTimeFrom(
                    Carbon::parse($whatsapp_setting->from_time)
                );

                WhatsAppScheduleReminder::create([
                    'message' => $request->message,
                    'schedule_at' => $scheduleDateTime,
                    'status' => 'Scheduled',
                    'created_by' => auth()->id(),
                    'dealer_dispatch_id' => $request->dealer_dispatch_id,
                ]);

                return redirect()->back()->with(
                    'jssuccess',
                    'According to your WhatsApp Settings, the message sending time is out of range. The campaign has been scheduled for '.$scheduleDateTime->format('d-m-Y h:i A').'.'
                );
            }

            try {
                //    dd(1);
                /*
                |--------------------------------------------------------------------------
                | Dynamic Placeholder Replace
                |--------------------------------------------------------------------------
                */

                $message = $request->message;

                /*
                |--------------------------------------------------------------------------
                | Send WhatsApp Message
                |--------------------------------------------------------------------------
                */

                $pdfUrl = route(
                    'dispatch.pdf',
                    $dispatch->id
                );

                $response = Http::asForm()->post(
                    // 'https://www.cp.bigtos.com/api/v1/sendmessage',
                    'https://www.cp.bigtos.com/api/v/da1/sendmessage',
                    [
                        'key' => $whatsapp_setting->api_key,
                        'mobileno' => $dispatch->sale_order->dealer->mobile,
                        'msg' => $message,
                        'File' => $pdfUrl,
                        // 'File' => 'https://devguptaagro.myakola.com/public/quotation-quotationPdf/4/proforma-invoice',
                        'type' => 'File',
                    ]
                );

                /*
                |--------------------------------------------------------------------------
                | Success Response
                |--------------------------------------------------------------------------
                */

                if ($response->successful()) {

                    WhatsAppSendLogs::create([

                        // 'campaign_id' => $campaign->id,

                        // 'contact_id' => $item->contact_id,
                        'dealer_dispatch_id' => $request->dealer_dispatch_id,
                        'contact_name' => $dispatch->sale_order->dealer->mobile,

                        'contact_number' => $dispatch->sale_order->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'delivered',
                        'created_by' => auth()->id(),
                    ]);

                    return redirect()->back()->with('success', 'WhatsApp message sent successfully.');
                } else {
                    // dd(2);

                    WhatsAppSendLogs::create([

                        'dealer_dispatch_id' => $request->dealer_dispatch_id,

                        'contact_name' => $dispatch->sale_order->dealer->mobile,

                        'contact_number' => $dispatch->sale_order->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'failed',
                        'created_by' => auth()->id(),
                    ]);
                }

            } catch (\Exception $e) {
                // dd(3);
                WhatsAppSendLogs::create([
                    'dealer_dispatch_id' => $request->dealer_dispatch_id,

                    'contact_name' => $dispatch->sale_order->dealer->mobile,
                    'contact_number' => $dispatch->sale_order->dealer->mobile,
                    'message' => $message,
                    'response' => $e->getMessage(),
                    'status' => 'failed',
                    'created_by' => auth()->id(),
                ]);
            }

            // For demonstration, we'll just return a success response
            // return response()->json([
            //     'success' => true,
            //     'message' => 'WhatsApp message sent successfully',
            // ]);
            return redirect()->back()->with('error', 'Failed to send WhatsApp message.');

        } catch (\Exception $e) {
            // dd(4);

            // return response()->json([
            //     'success' => false,
            //     'message' => 'Failed to send WhatsApp message: '.$e->getMessage(),
            // ], 500);
            return redirect()->back()->with('error', 'Failed to send WhatsApp message.');
        }
    }
}
