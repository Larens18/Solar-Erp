<?php

namespace App\Http\Controllers;

use App\Helpers\WhatsAppHelper;
use App\Http\Requests\StoreWhatsAppScheduleReminderRequest;
use App\Http\Requests\UpdateWhatsAppScheduleReminderRequest;
use App\Models\Campaigns;
use App\Models\WhatsAppScheduleReminder;
use App\Models\WhatsAppSendLogs;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class WhatsAppScheduleReminderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = WhatsAppScheduleReminder::with([
                'campaign',
                'campaign.items',
                'creator',
            ])
                ->whereNot('campaign_id', null)
                ->latest();
            // dd($data->get());

            return DataTables::of($data)

                ->addIndexColumn()

                ->addColumn('schedule_date', function ($row) {

                    return $row->schedule_at
                        ? Carbon::parse($row->schedule_at)
                            ->format('d-M-Y h:i A')
                        : '-';
                })

                ->addColumn('campaign_name', function ($row) {

                    return $row->campaign->campaign_name ?? '-';
                })

                ->addColumn('campaign_type', function ($row) {

                    if (($row->campaign->campaign_type ?? '') == 'direct') {

                        return '<span class="badge bg-primary">Direct</span>';
                    }

                    return '<span class="badge bg-info">Group</span>';
                })

                ->addColumn('template_name', function ($row) {

                    return $row->campaign->template->name ?? '-';
                })
                ->addColumn('campaign_contacts', function ($row) {

                    return '
                        <button
                            class="btn btn-sm btn-success viewContactsBtn"
                            data-id="'.$row->campaign_id.'">

                            '.$row->campaign->items->count().'
                        </button>
                    ';
                })
                ->addColumn('status', function ($row) {

                    $color = 'warning';

                    if ($row->status == 'Scheduled' || $row->status == 'Rescheduled') {
                        $color = 'success';
                    } elseif ($row->status == 'failed') {
                        $color = 'danger';
                    } elseif ($row->status == 'Cancelled') {
                        $color = 'danger';
                    } elseif ($row->status == 'Reminder') {
                        $color = 'primary';
                    }

                    return '<span class="badge bg-'.$color.'">'
                        .ucfirst($row->status)
                        .'</span>';
                })

                ->addColumn('created_by', function ($row) {

                    return $row->creator->first_name.' '.$row->creator->last_name ?? '-';
                })

                ->editColumn('created_at', function ($row) {

                    return $row->created_at
                        ? $row->created_at->format('d-M-Y')
                        : '-';
                })

                ->addColumn('action', function ($row) {

                    return view(
                        'schedule_reminders.action',
                        compact('row')
                    )->render();
                })

                ->rawColumns([
                    'campaign_type',
                    'campaign_contacts',
                    'status',
                    'action',
                ])

                ->make(true);
        }

        return view('schedule_reminders.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWhatsAppScheduleReminderRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(WhatsAppScheduleReminder $whatsAppScheduleReminder)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WhatsAppScheduleReminder $whatsAppScheduleReminder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWhatsAppScheduleReminderRequest $request, WhatsAppScheduleReminder $whatsAppScheduleReminder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WhatsAppScheduleReminder $whatsAppScheduleReminder)
    {
        //
    }

    public function reschedule(Request $request)
    {
        // dd($request->all());
        // $request->validate([
        //     'campaign_id' => 'required|exists:whats_app_schedule_reminders,campaign_id',
        //     'schedule_date' => 'required|date|after:now',
        // ]);

        $scheduleReminder = WhatsAppScheduleReminder::where('id', $request->campaign_id)->first();
        // dd($scheduleReminder);
        if ($scheduleReminder) {
            $scheduleReminder->update([
                'schedule_at' => $request->schedule_date,
                'status' => 'Rescheduled',
            ]);

            return redirect()->back()->with('success', 'Campaign rescheduled successfully.');
            // return response()->json([
            //     'message' => 'Campaign rescheduled successfully.',
            // ]);
        }

        // return response()->json([
        //     'message' => 'Schedule reminder not found for the given campaign.',
        // ], 404);
        return redirect()->back()->with('error', 'Schedule reminder not found for the given campaign.');
    }

    public function cancel(Request $request)
    {
        // $request->validate([
        //     'campaign_id' => 'required|exists:whats_app_schedule_reminders,campaign_id',
        // ]);

        $scheduleReminder = WhatsAppScheduleReminder::where('id', $request->campaign_id)->first();
        // dd($scheduleReminder);
        if ($scheduleReminder) {
            $scheduleReminder->update([
                'status' => 'Cancelled',
            ]);

            return redirect()->back()->with('success', 'Campaign cancelled successfully.');
            //     'message' => 'Campaign cancelled successfully.',
            // ]);
        }

        return redirect()->back()->with('error', 'Schedule reminder not found for the given campaign.');
        // return response()->json([
        //     'message' => 'Schedule reminder not found for the given campaign.',
        // ], 404);
    }

    public function sendmessages()
    {

        $scheduleReminders = WhatsAppScheduleReminder::with('campaign', 'campaign.items')
            ->whereIn('status', ['Scheduled', 'Rescheduled', 'Reminder'])
            ->where('schedule_at', '<=', Carbon::now())
            ->whereNot('campaign_id', null)
            ->get();
        $whatsapp_setting = WhatsAppHelper::whatsapp_setting();
        if (! $whatsapp_setting) {
            Log::error('WhatsApp API is disabled. Please enable it from settings to send campaign.');

            return redirect()
                ->back();
            // ->with(
            //     'msg',
            //     'WhatsApp API is disabled. Please enable it from settings to send campaign.'
            // );
        }
        if (! $whatsapp_setting->api_key) {
            Log::error('WhatsApp API Key is missing. Please add it in settings to send campaign.');

            return redirect()
                ->back();
            // ->with(
            //     'msg',
            //     'WhatsApp API Key is missing. Please add it in settings to send campaign.'
            // );
        }

        foreach ($scheduleReminders as $reminder) {
            $campaign = Campaigns::with('items.contact')
                ->find($reminder->campaign_id);
            // Logic to send WhatsApp messages using the campaign and its items
            // You can integrate with a WhatsApp API provider here
            foreach ($campaign->items as $item) {

                try {

                    /*
                    |--------------------------------------------------------------------------
                    | Dynamic Placeholder Replace
                    |--------------------------------------------------------------------------
                    */

                    $message = $campaign->message;

                    $message = str_replace(
                        '[First Name]',
                        $item->contact->first_name ?? '',
                        $message
                    );

                    $message = str_replace(
                        '[Last Name]',
                        $item->contact->last_name ?? '',
                        $message
                    );

                    $message = str_replace(
                        '[Phone]',
                        $item->contact->phone ?? '',
                        $message
                    );

                    $message = str_replace(
                        '[Email]',
                        $item->contact->email ?? '',
                        $message
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Send WhatsApp Message
                    |--------------------------------------------------------------------------
                    */

                    $response = Http::asForm()->post(
                        // 'https://www.cp.bigtos.com/api/v1/sendmessage',
                        'https://www.cp.bigtos.com/test/api/v1/sendmessage',
                        [

                            'key' => $whatsapp_setting->api_key,

                            'mobileno' => $item->contact->phone,

                            'msg' => $message,

                            'type' => 'Text',
                        ]
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Success Response
                    |--------------------------------------------------------------------------
                    */

                    if ($response->successful()) {

                        $item->update([

                            'status' => 'delivered',

                            'sent_at' => now(),

                            'response' => $response->body(),
                        ]);
                        WhatsAppSendLogs::create([

                            'campaign_id' => $campaign->id,

                            'contact_id' => $item->contact_id,

                            'contact_name' => $item->contact_name,

                            'contact_number' => $item->contact_number,

                            'message' => $message,

                            'response' => $response->body(),
                            'status' => 'delivered',
                            'created_by' => $campaign->created_by,
                        ]);

                    } else {

                        $item->update([

                            'status' => 'failed',

                            'response' => $response->body(),
                        ]);
                        WhatsAppSendLogs::create([

                            'campaign_id' => $campaign->id,

                            'contact_id' => $item->contact_id,

                            'contact_name' => $item->contact_name,

                            'contact_number' => $item->contact_number,

                            'message' => $message,

                            'response' => $response->body(),
                            'status' => 'failed',
                            'created_by' => $campaign->created_by,
                        ]);
                    }

                } catch (\Exception $e) {

                    Log::error(
                        'Error sending WhatsApp message: '.
                        $e->getMessage()
                    );

                    $item->update([
                        'status' => 'failed',
                        'response' => $e->getMessage(),
                    ]);

                    WhatsAppSendLogs::create([

                        'campaign_id' => $campaign->id,

                        'contact_id' => $item->contact_id,

                        'contact_name' => $item->contact_name,

                        'contact_number' => $item->contact_number,

                        'message' => $message,

                        'response' => $e->getMessage(),

                        'status' => 'failed',

                        'created_by' => $campaign->created_by,
                    ]);
                }
            }

            // For demonstration, we'll just update the status to 'Sent'
            $reminder->update([
                'status' => 'Sent',
            ]);
        }

        $dealer_quotation = WhatsAppScheduleReminder::with('campaign', 'campaign.items')
            ->whereIn('status', ['Scheduled', 'Rescheduled', 'Reminder'])
            ->where('schedule_at', '<=', Carbon::now())
            ->whereNot('dealer_quotation_id', null)
            ->get();

        foreach ($dealer_quotation as $quotations) {
            $quotation = $quotations->dealer_quotation;

            try {
                //    dd(1);
                /*
                |--------------------------------------------------------------------------
                | Dynamic Placeholder Replace
                |--------------------------------------------------------------------------
                */

                $message = $quotations->message;

                /*
                |--------------------------------------------------------------------------
                | Send WhatsApp Message
                |--------------------------------------------------------------------------
                */

                $pdfUrl = route(
                    'quotation.pdf',
                    $quotation->id
                );

                $response = Http::asForm()->post(
                    'https://www.cp.bigtos.com/api/v1/sendmessage',
                    [
                        'key' => $whatsapp_setting->api_key,
                        'mobileno' => $quotation->dealer->mobile,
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
                        'dealer_sales_id' => $quotations->dealer_quotation_id,
                        'contact_name' => $quotation->dealer->mobile,

                        'contact_number' => $quotation->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'delivered',
                        'created_by' => $quotations->created_by,
                    ]);

                    
                } else {
                    // dd(2);

                    WhatsAppSendLogs::create([

                        'dealer_sales_id' => $quotations->dealer_quotation_id,

                        'contact_name' => $quotation->dealer->mobile,

                        'contact_number' => $quotation->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'failed',
                        'created_by' => $quotations->created_by,
                    ]);
                }

            } catch (\Exception $e) {
                // dd(3);
                WhatsAppSendLogs::create([
                    'dealer_sales_id' => $quotations->dealer_quotation_id,

                    'contact_name' => $quotation->dealer->mobile,
                    'contact_number' => $quotation->dealer->mobile,
                    'message' => $message,
                    'response' => $e->getMessage(),
                    'status' => 'failed',
                    'created_by' => $quotations->created_by,
                ]);
            }
        }

        $dealer_sales = WhatsAppScheduleReminder::with('campaign', 'campaign.items')
            ->whereIn('status', ['Scheduled', 'Rescheduled', 'Reminder'])
            ->where('schedule_at', '<=', Carbon::now())
            ->whereNot('dealer_sales_id', null)
            ->get();

        foreach ($dealer_sales as $sales) {
            try {
                $salesOrder = $sales->dealer_sales;
                //    dd(1);
                /*
                |--------------------------------------------------------------------------
                | Dynamic Placeholder Replace
                |--------------------------------------------------------------------------
                */

                $message = $sales->message;

                /*
                |--------------------------------------------------------------------------
                | Send WhatsApp Message
                |--------------------------------------------------------------------------
                */

                $pdfUrl = route(
                    'sales-order.pdf',
                    $salesOrder->id
                );

                $response = Http::asForm()->post(
                    'https://www.cp.bigtos.com/api/v1/sendmessage',
                    // 'https://www.cp.bigtos.com/api/text/v1/sendmessage',
                    [
                        'key' => $whatsapp_setting->api_key,
                        'mobileno' => $salesOrder->dealer->mobile,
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
                        'dealer_sales_id' => $sales->dealer_sales_id,
                        'contact_name' => $salesOrder->dealer->mobile,

                        'contact_number' => $salesOrder->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'delivered',
                        'created_by' => $sales->created_by,
                    ]);

                    
                } else {
                    // dd(2);

                    WhatsAppSendLogs::create([

                        'dealer_sales_id' => $sales->dealer_sales_id,

                        'contact_name' => $salesOrder->dealer->mobile,

                        'contact_number' => $salesOrder->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'failed',
                        'created_by' => $sales->created_by,
                    ]);

                    // return redirect()->back()->with('error', 'Failed to send WhatsApp message.');
                }

            } catch (\Exception $e) {
                // dd($e->getMessage());
                WhatsAppSendLogs::create([
                    'dealer_sales_id' => $sales->dealer_sales_id,

                    'contact_name' => $salesOrder->dealer->mobile,
                    'contact_number' => $salesOrder->dealer->mobile,
                    'message' => $message,
                    'response' => $e->getMessage(),
                    'status' => 'failed',
                    'created_by' => $sales->created_by,
                ]);
            }
        }

        $dealer_dispatch = WhatsAppScheduleReminder::with('campaign', 'campaign.items')
            ->whereIn('status', ['Scheduled', 'Rescheduled', 'Reminder'])
            ->where('schedule_at', '<=', Carbon::now())
            ->whereNot('dealer_dispatch_id', null)
            ->get();

        foreach ($dealer_dispatch as $dispatch) {
            try {
                //    dd(1);
                /*
                |--------------------------------------------------------------------------
                | Dynamic Placeholder Replace
                |--------------------------------------------------------------------------
                */

                $message = $dispatch->message;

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
                    'https://www.cp.bigtos.com/api/v1/sendmessage',
                    // 'https://www.cp.bigtos.com/api/v/da1/sendmessage',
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
                        'dealer_dispatch_id' => $dispatch->dealer_dispatch_id,
                        'contact_name' => $dispatch->sale_order->dealer->mobile,

                        'contact_number' => $dispatch->sale_order->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'delivered',
                        'created_by' => $dispatch->created_by,
                    ]);

                    
                } else {
                    // dd(2);

                    WhatsAppSendLogs::create([

                        'dealer_dispatch_id' => $dispatch->dealer_dispatch_id,

                        'contact_name' => $dispatch->sale_order->dealer->mobile,

                        'contact_number' => $dispatch->sale_order->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'failed',
                        'created_by' => $dispatch->created_by,
                    ]);
                }

            } catch (\Exception $e) {
                // dd(3);
                WhatsAppSendLogs::create([
                    'dealer_dispatch_id' => $dispatch->dealer_dispatch_id,

                    'contact_name' => $dispatch->sale_order->dealer->mobile,
                    'contact_number' => $dispatch->sale_order->dealer->mobile,
                    'message' => $message,
                    'response' => $e->getMessage(),
                    'status' => 'failed',
                    'created_by' => $dispatch->created_by,
                ]);
            }
        }

        return response()->json([
            'message' => 'Scheduled reminders processed successfully.',
        ]);
    }

    public function contactStatus(Request $request)
    {
        if ($request->ajax()) {

            $data = WhatsAppScheduleReminder::with([
                'campaign.template',
            ])->where('campaign_id', null)->latest();

            return DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('reference', function ($row) {

                    if ($row->dealer_quotation_id) {

                        return 'Quotation : '.
                            ($row->dealer_quotation->quotation_no ?? '-');

                    } elseif ($row->dealer_sales_id) {

                        return 'Sales Order : '.
                            ($row->dealer_sales->sales_order_number ?? '-');
                    } elseif ($row->dealer_dispatch_id) {

                        return 'Dispatch : '.
                            ($row->dealer_dispatch->dispatch_number ?? '-');
                    }

                    return '-';
                })
                ->addColumn('template_name', function ($row) {

                    if ($row->dealer_quotation_id) {
                        return 'Quotation';
                    }

                    if ($row->dealer_sales_id) {
                        return 'Sales Order';
                    }
                    if ($row->dealer_dispatch_id) {
                        return 'Dispatch';
                    }

                    return '-';
                })
                ->addColumn('dealer_name', function ($row) {

                    if ($row->dealer_quotation_id) {
                        return $row->dealer_quotation->dealer->name ?? '-';
                    }

                    if ($row->dealer_sales_id) {
                        return $row->dealer_sales->dealer->name ?? '-';
                    }
                    if ($row->dealer_dispatch_id) {
                        return $row->dealer_dispatch->sale_order->dealer->name ?? '-';
                    }

                    return '-';
                })

                ->addColumn('mobile', function ($row) {

                    return $row->dealer_quotation->dealer->mobile ?? '-';
                })

                ->addColumn('status', function ($row) {

                    $color = match ($row->status) {

                        'delivered' => 'success',

                        'failed' => 'danger',
                        'Scheduled' => 'success',

                        default => 'success',
                    };

                    return '<span class="badge bg-'.$color.'">'
                        .ucfirst($row->status)
                        .'</span>';
                })

                ->editColumn('schedule_date', function ($row) {

                    return $row->schedule_at
                        ? Carbon::parse($row->schedule_at)
                            ->format('d-m-Y h:i A')
                        : '-';
                })
                ->addColumn('created_by', function ($row) {

                    return $row->creator->first_name.' '.$row->creator->last_name ?? '-';
                })

                ->editColumn('created_at', function ($row) {

                    return $row->created_at
                        ? $row->created_at->format('d-M-Y')
                        : '-';
                })
                ->rawColumns(['status'])
                ->addColumn('action', function ($row) {

                    return view(
                        'schedule_reminders.action',
                        compact('row')
                    )->render();
                })
                ->rawColumns([
                    'schedule_date',
                    'status',
                    'action',
                ])
                ->make(true);

        }
    }
}
