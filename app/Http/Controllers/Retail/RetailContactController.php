<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailContact;
use App\Models\RetailProject;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetailContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Contact-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Contact-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Contact-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Contact-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Contact-Active', ['only' => ['status']]);
    }

    public function index()
    {
        $contacts = RetailContact::with('creator')
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('created_at', 'desc')
            ->get();
        return view('retail.contact.index', compact('contacts'));
    }

    public function create()
    {
        return view('retail.contact.create', [
            'projectTemplates' => $this->loadActiveProjectTemplates(),
            'states'           => $this->loadStates(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateContact($request);

        RetailContact::create(array_merge($validated, [
            'status'     => 'Active',
            'created_by' => Auth::id(),
        ]));

        return redirect()->route('retail.contacts.index')
            ->with('success', 'Contact Created Successfully');
    }

    public function show($id)
    {
        $contact = RetailContact::with('creator')->findOrFail($id);
        return view('retail.contact.show', compact('contact'));
    }

    public function edit($id)
    {
        $contact = RetailContact::findOrFail($id);
        return view('retail.contact.edit', [
            'contact'          => $contact,
            'projectTemplates' => $this->loadActiveProjectTemplates(),
            'states'           => $this->loadStates(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $contact = RetailContact::findOrFail($id);
        $validated = $this->validateContact($request, $id);

        $contact->update($validated);

        return redirect()->route('retail.contacts.index')
            ->with('success', 'Contact Updated Successfully');
    }

    public function destroy($id)
    {
        $contact = RetailContact::findOrFail($id);
        $contact->delete();

        return redirect()->route('retail.contacts.index')
            ->with('success', 'Contact Deleted Successfully');
    }

    public function status($id)
    {
        $contact = RetailContact::findOrFail($id);
        $contact->status = $contact->status === 'Active' ? 'Inactive' : 'Active';
        $contact->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    private function loadActiveProjectTemplates()
    {
        return RetailProject::where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function loadStates()
    {
        return State::orderBy('name')->get(['id', 'name']);
    }

    private function validateContact(Request $request, $id = null): array
    {
        return $request->validate([
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'nullable|string|max:100',
            'email'           => [
                'nullable', 'email', 'max:150',
                Rule::unique('retail_contacts', 'email')->ignore($id),
            ],
            'phone'           => [
                'required', 'string', 'max:20',
                Rule::unique('retail_contacts', 'phone')->ignore($id),
            ],
            'alternate_phone' => 'nullable|string|max:20',
            'gender'          => 'nullable|in:Male,Female,Other',
            'contact_type'    => 'required|in:Individual,Business',
            'company_name'    => 'nullable|string|max:150',
            'designation'     => 'nullable|string|max:100',
            'address_line_1'  => 'nullable|string|max:255',
            'address_line_2'  => 'nullable|string|max:255',
            'district'        => 'nullable|string|max:100',
            'state'           => 'nullable|string|max:100|exists:states,name',
            'pincode'         => 'nullable|string|max:10',
            'country'         => 'nullable|string|max:100',
            'source'          => 'required|in:Walk-in,Reference,Website,Social Media,Advertisement,Cold Call,Exhibition,Other',
            'interest'        => 'nullable|string|max:255',
            'notes'           => 'nullable|string',
        ]);
    }
}
