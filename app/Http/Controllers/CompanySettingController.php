<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\Company;
use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class CompanySettingController extends Controller
{


        public function __construct()
    {
        $this->middleware('permission:CompanySetting-Index', ['only' => ['index']]);
        $this->middleware('permission:CompanySetting-Update', ['only' => ['update']]);
    }

    // function __construct()
    // {
    //     $this->middleware('permission:GST-Index', ['only' => ['gstindex']]);
    //     $this->middleware('permission:GST-Edit', ['only' => ['gst_update']]);
    //     $this->middleware('permission:GST-Delete', ['only' => ['gst_setting_delete']]);

    //     $this->middleware('permission:Company-Index', ['only' => ['index']]);
    //     $this->middleware('permission:Company-Update', ['only' => ['update']]);
    // }

    

    public function index()
    {

        $data = CompanySetting::first(); // Retrieve the first contact
        $states = CityState::select('state')
            ->distinct()->get();

        return view('settings.company_setting.index', compact('data', 'states'));
    }

    public function update(Request $request)
    {
        // Check if a record with the provided email exists
        $contact = CompanySetting::firstOrNew();
        // Update the existing instance or set the values for the new instance
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone_number = $request->phone_number;
        $contact->country = $request->country;
        $contact->state = $request->state;
        $contact->city = $request->city;
        $contact->address = $request->address;
        $contact->gst_no = $request->gst_no;
        $contact->pan = $request->pan;
        $contact->tan = $request->tan;
        $contact->ac_number = $request->ac_number;
        $contact->ifsc_code = $request->ifsc_code;
        $contact->bank_name = $request->bank_name;
        $contact->branch = $request->branch;
        $contact->term_condition = $request->term_condition;
        $contact->threshold_value = $request->threshold_value;
        $contact->shortage_value = $request->shortage_value;
        $contact->address_2 = $request->address_2;
        $contact->mobile_number = $request->mobile_number;
        $contact->state_2 = $request->state_2;
        $contact->city_2 = $request->city_2;
        $contact->cin_no = $request->cin_no;
        $contact->pincode = $request->pincode;
        $contact->delivery_address = $request->delivery_address;

        $contact->updated_at = now(); // Update updated_at

        // Save the instance to the database
        $contact->save();

        // Redirect back to the index page with a success message
        return redirect()->back()->with('update', 'Company Updated Successfully.');
    }

   

  

  
   
}
