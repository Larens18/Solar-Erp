<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Enquiry;
use App\Models\EnquiryItem;
use App\Services\TaxonomyGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DealerEnquiryApiController extends Controller
{
    /**
     * Display a listing of enquiries for the authenticated dealer.
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Fetch associated dealer
            $dealer = Dealer::where('user_id', $user->id)->first();

            if (! $dealer) {
                return response()->json([
                    'status' => false,
                    'message' => 'Dealer profile not found for this user.',
                ], 404);
            }

            // Fetch enquiries with loaded items, followups, and attachments
            $enquiries = Enquiry::with(['items', 'followups.addedBy', 'attachments'])
                ->where('dealer_id', $dealer->id)
                ->orderByDesc('id')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Enquiries fetched successfully.',
                'data' => $enquiries,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Enquiry List API Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch enquiries.',
            ], 500);
        }
    }

    /**
     * Store a newly created enquiry in storage.
     */
    public function store(Request $request)
    {
        try {
            $user = $request->user();

            // Fetch associated dealer
            $dealer = Dealer::where('user_id', $user->id)->first();

            if (! $dealer) {
                return response()->json([
                    'status' => false,
                    'message' => 'Dealer profile not found for this user.',
                ], 404);
            }

            // Validation rules
            $validator = Validator::make($request->all(), [
                'enquiry_name' => ['nullable', 'string', 'max:255'],
                'enquiry_description' => ['nullable', 'string'],
                'priority' => ['nullable', 'in:High,Medium,Low'],
                'remarks' => ['nullable', 'string'],
                'net_amount' => ['nullable', 'numeric', 'min:0'],
                'source' => ['nullable', 'string', 'max:50'],
                'enq_date' => ['nullable', 'date'],
                'dealer_mobile' => ['nullable', 'string', 'max:50'],
                'dealer_email' => ['nullable', 'email', 'max:255'],
                'dealer_state' => ['nullable', 'string', 'max:100'],
                'dealer_city' => ['nullable', 'string', 'max:100'],

                // Nested items array
                'items' => ['required', 'array', 'min:1'],
                'items.*.type' => ['required', 'in:item,kit'],
                'items.*.ref_id' => ['required', 'integer'],
                'items.*.qty' => ['required', 'numeric', 'min:0.01'],
                'items.*.unit' => ['nullable', 'string', 'max:50'],
                'items.*.price' => ['nullable', 'numeric', 'min:0'],
                'items.*.quote_price' => ['nullable', 'numeric', 'min:0'],
                'items.*.total_amount' => ['required', 'numeric', 'min:0'],
                'items.*.hsn_code' => ['nullable', 'string', 'max:50'],
                'items.*.category_capacity' => ['nullable', 'string', 'max:100'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $validated = $validator->validated();

            $newEnquiry = null;

            DB::transaction(function () use ($request, $validated, $dealer, $user, &$newEnquiry) {
                // Generate chronological sequential Enquiry Number
                $enq_no = TaxonomyGenerator::generate(Enquiry::class, 'enq_no', 'ENQ');

                // Create the Enquiry
                $newEnquiry = Enquiry::create([
                    'enq_no' => $enq_no,
                    'dealer_id' => $dealer->id,
                    'dealer_mobile' => $validated['dealer_mobile'] ?? $dealer->mobile,
                    'dealer_email' => $validated['dealer_email'] ?? $dealer->email,
                    'dealer_state' => $validated['dealer_state'] ?? $dealer->state,
                    'dealer_city' => $validated['dealer_city'] ?? $dealer->city,
                    'enquiry_created_by' => $user->id, // store the user's id as creator
                    'user_id' => $user->id, // dealer-created enquiries store the authenticated user ID as temporary handler

                    'source' => $validated['source'] ?? 'App',
                    'enq_date' => $validated['enq_date'] ?? now()->format('Y-m-d'),
                    'priority' => $validated['priority'] ?? 'Medium',
                    'status' => 'New',
                    'remarks' => $validated['remarks'] ?? null,
                    'net_amount' => $validated['net_amount'] ?? 0,
                    'enquiry_name' => $validated['enquiry_name'] ?? null,
                    'enquiry_description' => $validated['enquiry_description'] ?? null,
                ]);

                // Save all Enquiry Items
                $totalItems = 0;
                $totalKits = 0;
                $totalSub = 0;
                $taxableAmount = 0;
                $grandTotalAmount = 0;

                foreach ($validated['items'] as $itemRow) {
                    $item = new EnquiryItem;
                    $item->enquiry_id = $newEnquiry->id;
                    $item->type = $itemRow['type'];
                    $item->ref_id = $itemRow['ref_id'];
                    $item->category_capacity = $itemRow['category_capacity'] ?? null;
                    $item->qty = $itemRow['qty'];
                    $item->unit = $itemRow['unit'] ?? null;
                    $item->hsn_code = $itemRow['hsn_code'] ?? null;
                    $item->status = 'New';

                    // Assign web-matched fields directly
                    $item->quote_price = $itemRow['quote_price'] ?? 0;
                    $item->price = $itemRow['price'] ?? 0;
                    $item->rate = $itemRow['quote_price'] ?? 0;

                    $item->sub_total = $itemRow['total_amount'];
                    $item->total_amount = $itemRow['total_amount'];
                    $item->item_name = \App\Helpers\GetItemName::getitemname($itemRow['ref_id'], $itemRow['type']);

                    $item->save();

                    // Accumulate totals
                    if ($itemRow['type'] === 'item') {
                        $totalItems++;
                    } elseif ($itemRow['type'] === 'kit') {
                        $totalKits++;
                    }
                    $totalSub += $itemRow['total_amount'];
                    $taxableAmount += $itemRow['total_amount'];
                    $grandTotalAmount += $itemRow['total_amount'];
                }

                // Update Enquiry with computed summary totals so "Enquiry Summary" card displays correctly
                $newEnquiry->update([
                    'total_items' => $totalItems,
                    'total_kits' => $totalKits,
                    'total_sub' => $totalSub,
                    'taxable_amount' => $taxableAmount,
                    'grand_total_amount' => $grandTotalAmount,
                    'net_amount' => $grandTotalAmount,
                ]);

                // Save Attachments if present (matching web controller logic)
                if ($request->has('attachments') && is_array($request->attachments)) {
                    foreach ($request->attachments as $key => $attachment) {
                        if ($request->hasFile("attachments.$key.file")) {
                            $file = $request->file("attachments.$key.file");

                            $fileName = time().'_'.$file->getClientOriginalName();
                            $filePath = 'uploads/documents/enquiry/attachments/'.$fileName;

                            // Move file to public directory
                            $file->move(public_path('uploads/documents/enquiry/attachments'), $fileName);

                            $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                            // Save attachment model record
                            $newEnquiry->attachments()->create([
                                'enquiry_id' => $newEnquiry->id,
                                'file_path' => $filePath,
                                'real_file_name' => $fileNameWithoutExt,
                                'remark' => $attachment['remark'] ?? null,
                            ]);
                        }
                    }
                }
            });

            // Reload relationships with items and attachments for response
            $newEnquiry->load(['items', 'attachments']);

            return response()->json([
                'status' => true,
                'message' => 'Enquiry created successfully.',
                'data' => $newEnquiry,
            ], 201);

        } catch (\Exception $e) {
            Log::error('Dealer Enquiry Create API Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Failed to create enquiry. Please try again.',
            ], 500);
        }
    }
}
