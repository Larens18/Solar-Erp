<?php

namespace App\Http\Controllers;

use App\Helpers\WhatsAppHelper;
use App\Http\Requests\UpdateCampaignsRequest;
use App\Models\CampaignGroupContacts;
use App\Models\CampaignItems;
use App\Models\Campaigns;
use App\Models\RetailContact;
use App\Models\WhatsAppScheduleReminder;
use App\Models\WhatsAppSendLogs;
use App\Models\WhatsAppTemplate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;

class CampaignsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = Campaigns::with([
                'group',
                'template',
                'items',
                'user',
            ])->latest();

            return DataTables::of($data)

                ->addIndexColumn()

                ->editColumn('campaign_type', function ($row) {

                    if ($row->campaign_type == 'direct') {

                        return '
                        <span class="badge bg-primary">
                            Direct
                        </span>
                    ';
                    }

                    return '
                    <span class="badge bg-info">
                        Group
                    </span>
                ';
                })

                ->addColumn('group_name', function ($row) {

                    return $row->group->group_name ?? '-';
                })

                ->addColumn('template_name', function ($row) {

                    return $row->template->name ?? '-';
                })
                ->addColumn('total_contacts', function ($row) {

                    return '
        <button
            class="btn btn-sm btn-success viewContactsBtn"
            data-id="'.$row->id.'">

            '.$row->items->count().'
        </button>
    ';
                })

                ->editColumn('schedule_at', function ($row) {

                    return $row->schedule_at
                        ? date('d-m-Y h:i A', strtotime($row->schedule_at))
                        : '-';
                })

                ->editColumn('status', function ($row) {

                    return '
                    <span class="badge bg-warning">
                        '.ucfirst($row->status).'
                    </span>
                ';
                })

                ->addColumn('created_by', function ($row) {

                    return $row->user->name ?? '-';
                })

                ->editColumn('created_at', function ($row) {

                    return $row->created_at
                        ? $row->created_at->format('d-m-Y')
                        : '-';
                })

                ->addColumn('action', function ($row) {

                    return view(
                        'campaigns.action',
                        compact('row')
                    );
                })

                ->rawColumns([
                    'campaign_type',
                    'total_contacts',
                    'status',
                    'action',
                ])

                ->make(true);
        }
        $data = CampaignGroupContacts::withTrashed()
            ->with('contactsitem')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('campaigns.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

        $contacts = RetailContact::all();

        $templates = WhatsAppTemplate::all();
        if ($request->has('Direct')) {
            $campaign_group = CampaignGroupContacts::withTrashed()->with('contactsitem')->orderBy('created_at', 'desc')->get();

            return view('campaigns.create_direct', compact('campaign_group', 'contacts', 'templates'));
        } else {
            $groupId = $request->group_id;

            $campaign_groups = CampaignGroupContacts::withTrashed()
                // ->with('contactsitem')
                ->where('id', $groupId)
                ->orderBy('created_at', 'desc')
                ->first();

            // dd($campaign_groups);
            return view('campaigns.create', compact('contacts', 'templates', 'campaign_groups'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([

            'campaign_name' => 'required',

            'campaign_type' => 'required',

            'template_id' => 'required',

            'message' => 'required',

        ]);

        DB::beginTransaction();

        try {

            // CREATE CAMPAIGN
            $campaign = Campaigns::create([

                'campaign_name' => $request->campaign_name,

                'campaign_type' => $request->campaign_type,

                'group_id' => $request->group_id,

                'template_id' => $request->template_id,

                'message' => $request->message,

                'schedule_at' => $request->schedule_at,

                'status' => 'pending',

                'created_by' => auth()->id(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | DIRECT CONTACTS
            |--------------------------------------------------------------------------
            */

            if ($request->campaign_type == 'direct') {

                if ($request->contacts) {

                    foreach ($request->contacts as $contactId) {

                        $contact = RetailContact::find($contactId);

                        if ($contact) {

                            CampaignItems::create([

                                'campaign_id' => $campaign->id,

                                'contact_id' => $contact->id,

                                'contact_name' => $contact->first_name.' '.$contact->last_name,

                                'contact_number' => $contact->phone,

                                'contact_email' => $contact->email,

                                'status' => 'pending',
                            ]);
                        }
                    }
                }
            } else {
                if ($request->contacts) {

                    foreach ($request->contacts as $contactId) {

                        $contact = RetailContact::find($contactId);

                        if ($contact) {

                            CampaignItems::create([

                                'campaign_id' => $campaign->id,

                                'contact_id' => $contact->id,

                                'contact_name' => $contact->first_name.' '.$contact->last_name,

                                'contact_number' => $contact->phone,

                                'contact_email' => $contact->email,

                                'status' => 'pending',
                            ]);
                        }
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | GROUP CONTACTS
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return redirect()
                ->route('campaigns.index')
                ->with(
                    'success',
                    'Campaign Created Successfully'
                );

        } catch (\Exception $e) {

            DB::rollback();

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $campaign = Campaigns::with([

            'template',

            'group',

            'user',

            'items.contact',

        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Analytics
        |--------------------------------------------------------------------------
        */

        $totalContacts = $campaign->items->count();

        $deliveredCount = $campaign->items
            ->where('status', 'delivered')
            ->count();

        $failedCount = $campaign->items
            ->where('status', 'failed')
            ->count();

        $pendingCount = $campaign->items
            ->where('status', 'pending')
            ->count();

        return view(
            'campaigns.show',
            compact(
                'campaign',
                'totalContacts',
                'deliveredCount',
                'failedCount',
                'pendingCount'
            )
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $campaigns = Campaigns::with('items')->findOrFail($id);

        $contacts = RetailContact::all();

        $templates = WhatsAppTemplate::all();

        /*
        |--------------------------------------------------------------------------
        | Selected Contact IDs
        |--------------------------------------------------------------------------
        */

        $selectedContacts = $campaigns->items
            ->pluck('contact_id')
            ->toArray();

        if ($campaigns->campaign_type == 'direct') {

            $campaign_group = CampaignGroupContacts::withTrashed()
                ->with('contactsitem')
                ->orderBy('created_at', 'desc')
                ->get();

            return view(
                'campaigns.edit_direct',
                compact(
                    'campaign_group',
                    'contacts',
                    'templates',
                    'campaigns',
                    'selectedContacts'
                )
            );

        } else {

            $groupId = $campaigns->group_id;

            $campaign_groups = CampaignGroupContacts::withTrashed()
                ->with('contactsitem.contact')
                ->where('id', $groupId)
                ->first();

            return view(
                'campaigns.edit',
                compact(
                    'contacts',
                    'templates',
                    'campaign_groups',
                    'campaigns',
                    'selectedContacts'
                )
            );
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCampaignsRequest $request, $id)
    {
        $request->validate([

            'campaign_name' => 'required',

            'campaign_type' => 'required',

            'template_id' => 'required',

            'message' => 'required',

        ]);

        DB::beginTransaction();

        try {

            // CREATE CAMPAIGN
            $data = [

                'campaign_name' => $request->campaign_name,

                'campaign_type' => $request->campaign_type,

                'template_id' => $request->template_id,

                'message' => $request->message,

                'schedule_at' => $request->schedule_at,

                'status' => 'pending',

                'created_by' => auth()->id(),
            ];
            $campaign = Campaigns::where('id', $id)->update($data);

            /*
            |--------------------------------------------------------------------------
            | DIRECT CONTACTS
            |--------------------------------------------------------------------------
            */
            CampaignItems::where('campaign_id', $id)->delete();
            if ($request->campaign_type == 'direct') {

                if ($request->contacts) {

                    foreach ($request->contacts as $contactId) {

                        $contact = RetailContact::find($contactId);

                        if ($contact) {

                            CampaignItems::create([

                                'campaign_id' => $campaign->id,

                                'contact_id' => $contact->id,

                                'contact_name' => $contact->first_name.' '.$contact->last_name,

                                'contact_number' => $contact->phone,

                                'contact_email' => $contact->email,

                                'status' => 'pending',
                            ]);
                        }
                    }
                }
            } else {
                if ($request->contacts) {

                    foreach ($request->contacts as $contactId) {

                        $contact = RetailContact::find($contactId);

                        if ($contact) {

                            CampaignItems::create([

                                'campaign_id' => $campaign->id,

                                'contact_id' => $contact->id,

                                'contact_name' => $contact->first_name.' '.$contact->last_name,

                                'contact_number' => $contact->phone,

                                'contact_email' => $contact->email,

                                'status' => 'pending',
                            ]);
                        }
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | GROUP CONTACTS
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return redirect()
                ->route('campaigns.index')
                ->with('success', 'Campaign Updated Successfully');

        } catch (\Exception $e) {

            DB::rollback();

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Campaigns $campaigns)
    {
        //
    }

    public function sendCampaign($id)
    {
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
                ->back()
                ->with(
                    'msg',
                    'WhatsApp API Key is missing. Please add it in settings to send campaign.'
                );
        }
        $currentTime = now()->format('H:i:s');
        $campaign = Campaigns::with('items.contact')
            ->findOrFail($id);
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
                'campaign_id' => $campaign->id,
                'schedule_at' => $scheduleDateTime,
                'status' => 'Scheduled',
                'created_by' => auth()->id(),
            ]);

            return redirect()->back()->with(
                'jssuccess',
                'According to your WhatsApp Settings, the message sending time is out of range. The campaign has been scheduled for '.$scheduleDateTime->format('d-m-Y h:i A').'.'
            );
        }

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
                        'created_by' => auth()->id(),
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
                        'created_by' => auth()->id(),
                    ]);
                }

            } catch (\Exception $e) {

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

                    'response' => $response->body(),
                    'status' => 'failed',
                    'created_by' => auth()->id(),
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Campaign Status
        |--------------------------------------------------------------------------
        */

        $campaign->update([

            'status' => 'completed',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Campaign Sent Successfully');
    }

    public function contacts($id)
    {
        $campaign = Campaigns::with([
            'items.contact',
        ])->findOrFail($id);

        return view(
            'campaigns.contacts_modal',
            compact('campaign')
        );
    }

    public function scheduleCampaign(Request $request)
    {

        // dd($request->all());

        if ($request->schedule_at) {
            WhatsAppScheduleReminder::create([
                'campaign_id' => $request->campaign_id,
                'schedule_at' => $request->schedule_at,
                'status' => 'Scheduled',
                'created_by' => auth()->id(),
            ]);

            if ($request->reminder_at) {
                foreach ($request->reminder_at as $reminder) {
                    WhatsAppScheduleReminder::create([
                        'campaign_id' => $request->campaign_id,
                        'schedule_at' => $reminder,
                        'reminder_at' => $reminder,
                        'reminder_note' => $request->reminder_note[array_search($reminder, $request->reminder_at)],
                        'status' => 'Reminder',
                        'created_by' => auth()->id(),
                    ]);
                }
            }
        }
        $campaign = Campaigns::findOrFail(
            $request->campaign_id
        );

        $campaign->update([

            'schedule_at' => $request->schedule_at,

            'status' => 'scheduled',
        ]);

        return redirect()->back()->with('success', 'Campaign Scheduled Successfully');
    }
}
