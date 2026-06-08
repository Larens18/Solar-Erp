<?php

namespace App\Http\Controllers;

use App\Helpers\SalesOrderHelper;
use App\Http\Requests\StorePackinglistRequest;
use App\Http\Requests\UpdatePackinglistRequest;
use App\Models\Packinglist;
use App\Models\SalesOrder;
use Illuminate\Http\Request;

class PackinglistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packinglists = Packinglist::all();

        return view('packinglists.index', compact('packinglists'));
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
    public function store(Request $request)
    {
        $salesOrder = SalesOrder::find($request->sales_id);
        foreach ($salesOrder->items as $row) {

            // ITEM => Single Row
            if ($row->type == 'item') {
                $packing_number = SalesOrderHelper::packing_number();
                Packinglist::create([
                    'packing_number' => $packing_number,
                    'so_id' => $salesOrder->id,
                    'so_item_id' => $row->id,
                    'type' => $row->type,
                    'ref_id' => $row->ref_id,
                    'hsn_code' => $row->hsn_code,
                    'price' => $row->price ?? 0,
                    'qty' => 1,
                    'unit' => $row->unit,
                    'so_price' => $row->quote_price ?? 0,
                    'sub_total' => $row->sub_total ?? 0,
                    'gst_percent' => $row->gst_percent ?? 0,
                    'total_amount' => $row->total_amount ?? 0,
                    'remarks_item' => null,
                    'category_capacity' => $row->category_capacity,
                    'remarks' => $request->remark,
                    'statr_date' => $request->statr_date,
                    'end_date' => $request->end_date,
                ]);
            }

            // KIT => Qty Wise Multiple Rows
            elseif ($row->type == 'kit') {

                for ($i = 0; $i < $row->qty; $i++) {
                    $packing_number = SalesOrderHelper::packing_number();
                    Packinglist::create([
                        'packing_number' => $packing_number,
                        'so_id' => $salesOrder->id,
                        'so_item_id' => $row->id,
                        'type' => $row->type,
                        'ref_id' => $row->ref_id,
                        'hsn_code' => $row->hsn_code,
                        'price' => $row->price ?? 0,
                        'qty' => 1,
                        'unit' => $row->unit,
                        'so_price' => $row->quote_price ?? 0,
                        'sub_total' => $row->quote_price ?? 0,
                        'gst_percent' => $row->gst_percent ?? 0,
                        'total_amount' => $row->quote_price ?? 0,
                        'remarks_item' => null,
                        'category_capacity' => $row->category_capacity,
                        'remarks' => $request->remark,
                        'statr_date' => $request->statr_date,
                        'end_date' => $request->end_date,
                    ]);
                }
            }
        }

        $salesOrder->update([
            'status' => 'Ready For Dispatch',
        ]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Packinglist $packinglist)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Packinglist $packinglist)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePackinglistRequest $request, Packinglist $packinglist)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Packinglist $packinglist)
    {
        //
    }
}
