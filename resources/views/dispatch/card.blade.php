 <div class="">
     <div class="row g-3">
         <div class="col-md-6 d-flex flex-column">
             <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-primary border-4">
                 <div class="card-body p-3">
                     <h6 class="fw-bold text-dark mb-2 border-bottom pb-2"><i
                             class="bi bi-person-badge me-2 text-primary"></i>BOM Details</h6>
                     {{-- <input type="hidden" name="dealer_id" id="dealer_id" value="{{ $dealer->id ?? '' }}"> --}}
                     <table class="table table-sm table-borderless mb-0 small">
                         <tr>
                             <th style="width: 30%" class="text-muted text-uppercase small">BOM Number</th>
                             <td class="fw-bold text-dark "><span
                                     id="bom_number"><a href="{{ route('dealer.bom.show', $dom_details->id) }}" target="_blank">{{ $dom_details->bom_number ?? '' }}</a></span></td>
                         </tr>
                         <tr>
                             <th class="text-muted text-uppercase small">Created By</th>
                             <td class="fw-semibold"><span
                                     id="dealer_mobile">{{ $dom_details->creator->first_name ?? '' }}</span></td>
                         </tr>
                         <tr>
                             <th class="text-muted text-uppercase small">Created Date</th>
                             <td class="fw-semibold"><span
                                     id="dealer_email">{{ $dom_details->created_at->format('d-M-Y') ?? '' }}</span></td>
                         </tr>
                         <tr>
                             <th class="text-muted text-uppercase small">Total Item</th>
                             <td class="text-semibold"><span
                                     id="dealer_address">{{ $dom_details->items->count() ?? '' }}</span>
                             </td>
                         </tr>
                     </table>
                 </div>
             </div>
         </div>
         <input type="hidden" id="company_state_code" value="22">

         <!-- Enquiry Details -->
         <div class="col-md-6 d-flex flex-column">
             <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-success border-4">
                 <div class="card-body p-3">
                     <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                         <h6 class="fw-bold text-dark mb-0"><i
                                 class="bi bi-file-earmark-text me-2 text-success"></i>Sales Order Details</h6>
                         <span
                             class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill"><span
                                 id="enq_no">{{ $enquiry->enq_no ?? '-' }}</span></span>
                     </div>
                     <table class="table table-sm table-borderless mb-0 small">
                         <tr>
                             <th style="width: 35%" class="text-muted text-uppercase small">Sales Order Number</th>
                             <td class="fw-semibold"><span id="enq_date"><a
                                         href="{{ route('sales-order.show', $dom_details->salesOrder->id) }}"
                                         target="_blank">{{ $dom_details->salesOrder->sales_order_number ?? '' }}</a></span>
                             </td>
                         </tr>
                         <tr>
                             <th class="text-muted text-uppercase small">Sales Order Date</th>
                             <td class="fw-bold text-dark"><span
                                     id="enq_name">{{ $dom_details->salesOrder->sales_order_date ?? '' }}</span></td>
                         </tr>
                         <tr>
                             <th class="text-muted text-uppercase small">Dealer Name</th>
                             <td class="text-success fw-bold"><span
                                     id="enq_amount">{{ $dom_details->salesOrder->dealer->name ?? '' }}</span></td>
                         </tr>
                         <tr>
                             <th class="text-muted text-uppercase small">Dealer Number</th>
                             <td class="text-muted small"><span id="enq_description">{!! $dom_details->salesOrder->dealer->mobile ?? '' !!}</span></td>
                         </tr>
                     </table>
                 </div>
             </div>
         </div>
     </div>
     <br>
 </div>
