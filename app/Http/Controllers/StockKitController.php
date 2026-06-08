<?php

namespace App\Http\Controllers;

use App\Models\StockKit;
use App\Http\Requests\StoreStockKitRequest;
use App\Http\Requests\UpdateStockKitRequest;

class StockKitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $stockkits = StockKit::all();
         return view('inventory.stock_kit.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('inventory.stock_kit.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStockKitRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(StockKit $stockKit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockKit $stockKit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStockKitRequest $request, StockKit $stockKit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockKit $stockKit)
    {
        //
    }
}
