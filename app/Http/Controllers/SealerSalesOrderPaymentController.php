<?php

namespace App\Http\Controllers;

use App\Models\SealerSalesOrderPayment;
use App\Http\Requests\StoreSealerSalesOrderPaymentRequest;
use App\Http\Requests\UpdateSealerSalesOrderPaymentRequest;

class SealerSalesOrderPaymentController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Payment-Index', ['only' => ['index']]);
        $this->middleware('permission:Payment-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Payment-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Payment-View', ['only' => ['show']]);
        $this->middleware('permission:Payment-Delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoreSealerSalesOrderPaymentRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SealerSalesOrderPayment $sealerSalesOrderPayment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SealerSalesOrderPayment $sealerSalesOrderPayment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSealerSalesOrderPaymentRequest $request, SealerSalesOrderPayment $sealerSalesOrderPayment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SealerSalesOrderPayment $sealerSalesOrderPayment)
    {
        //
    }
}
