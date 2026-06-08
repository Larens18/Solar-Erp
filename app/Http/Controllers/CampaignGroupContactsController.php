<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignGroupContactsRequest;
use App\Http\Requests\UpdateCampaignGroupContactsRequest;
use App\Models\CampaignGroupContactItem;
use App\Models\CampaignGroupContacts;
use App\Models\RetailContact;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CampaignGroupContactsController extends Controller
{
    /**Agro\GA018\gupta-agro\resources\views\\form.blade.php
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = CampaignGroupContacts::withTrashed()->with('contactsitem')->orderBy('created_at', 'desc')->get();

            return DataTables::of($data)

                ->addIndexColumn()

                ->editColumn('status', function ($row) {

                    if ($row->deleted_at == null) {

                        return '
                        <span class="badge bg-success">
                            Active
                        </span>
                    ';
                    }

                    return '
                    <span class="badge bg-danger">
                        Inactive
                    </span>
                ';
                })

                ->editColumn('user', function ($row) {

                    return $row->user->first_name.''.' '.$row->user->last_name ?? '-';
                })
                ->editColumn('created_at', function ($row) {

                    return $row->created_at
                        ? $row->created_at->format('d-M-Y')
                        : '-';
                })
                ->addColumn('total_contacts', function ($row) {

                    $count = $row->contactsitem()->count();

                    return '
        <button
            class="btn btn-sm btn-primary viewContactsBtn"
            data-id="'.$row->id.'">

            '.$count.' Contacts
        </button>
    ';
                })->addColumn('action', function ($row) {
                    return view('campaign_group_contacts.action', [
                        'row' => $row,
                    ])->render();
                })

                ->rawColumns([
                    'user',
                    'status',
                    'action',
                    'total_contacts',
                ])

                ->make(true);
        }

        return view('campaign_group_contacts.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $contacts = RetailContact::all();

        return view('campaign_group_contacts.create', compact('contacts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCampaignGroupContactsRequest $request)
    {
        // $request->validate([
        //     'group_name' => 'required',
        //     'contacts' => 'required|array',
        // ]);

        $group = CampaignGroupContacts::create([
            'group_name' => $request->group_name,
            'remark' => $request->remark,
            'created_by' => auth()->id(),
        ]);

        foreach ($request->contacts as $contactId) {

            CampaignGroupContactItem::create([
                'group_id' => $group->id,
                'contact_id' => $contactId,
                'contact_number' => RetailContact::find($contactId)->phone ?? 0,
            ]);
        }

        return redirect()->route('campaign-group-contacts.index')->with('success', 'Group Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $campaignGroupContacts = CampaignGroupContacts::withTrashed()->findOrFail($id);
        $contacts = RetailContact::all();

        return view('campaign_group_contacts.show', compact('campaignGroupContacts', 'contacts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $campaignGroupContacts = CampaignGroupContacts::withTrashed()->findOrFail($id);
        // dd($campaignGroupContacts);
        $contacts = RetailContact::all();

        return view('campaign_group_contacts.edit', compact('campaignGroupContacts', 'contacts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCampaignGroupContactsRequest $request, $id)
    {
        $data = [
            'group_name' => $request->group_name,
            'remark' => $request->remark,
            // 'created_by' => auth()->id(),
        ];

        $group = CampaignGroupContacts::where('id', $id)->update($data);

        CampaignGroupContactItem::where('group_id', $id)->delete();

        foreach ($request->contacts as $contactId) {

            CampaignGroupContactItem::create([
                'group_id' => $id,
                'contact_id' => $contactId,
                'contact_number' => RetailContact::find($contactId)->phone,
            ]);
        }

        return redirect()->route('campaign-group-contacts.index')->with('success', 'Group Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $group = CampaignGroupContacts::withTrashed()->findOrFail($id);

        $group->delete();

        return redirect()
            ->back()
            ->with('success', 'Group Inactivated Successfully');
    }

    public function restore($id)
    {
        $group = CampaignGroupContacts::withTrashed()
            ->findOrFail($id);

        $group->restore();

        return redirect()
            ->back()
            ->with('success', 'Group Activated Successfully');
    }

    public function contacts($id)
    {
        $group = CampaignGroupContacts::withTrashed()->findOrFail($id);

        return view('campaign_group_contacts.contacts_modal', compact('group')
        );
    }
}
