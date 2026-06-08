<?php

namespace App\Http\Controllers;

use App\Models\CampaignGroupContacts;
use App\Models\Dealer;
use App\Models\Dispatch;
use App\Models\Quotation;
use App\Models\RetailContact;
use App\Models\SalesOrder;
use App\Models\WhatsAppSendLogs;
use App\Models\WhatsAppTemplate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignReportController extends Controller
{
    public function index()
    {
        $contact_groups = CampaignGroupContacts::all();
        $whatsapp_templates = WhatsAppTemplate::all();
        $contacts = RetailContact::all();

        return view('campaign_report.index', compact('contact_groups', 'whatsapp_templates', 'contacts'));
    }

    public function campaignReport(Request $request)
    {
        $query = WhatsAppSendLogs::with([
            'campaign',
            'contact',
            'user',
        ])->whereNot('campaign_id', null);

        // Date Filter
        if ($request->filterFromdate && $request->filterTodate) {

            $from = Carbon::parse($request->filterFromdate)->startOfDay();
            $to = Carbon::parse($request->filterTodate)->endOfDay();

            $query->whereBetween('created_at', [$from, $to]);
        }

        // Group Filter
        if ($request->filterpo != 'all') {

            // $query->where('group_id', $request->filterpo);
            $query->whereHas('campaign', function ($q) use ($request) {
                $q->where('group_id', $request->filterpo);
            });
        }

        // Template Filter
        if ($request->filterCompany != 'all') {

            // $query->where('template_id', $request->filterCompany);
            $query->whereHas('campaign', function ($q) use ($request) {
                $q->where('template_id', $request->filterCompany);
            });
        }

        // Contact Filter
        if ($request->filterCustomer != 'all') {

            $query->where('contact_id', $request->filterCustomer);
        }

        // Status Filter
        if ($request->filterStatus != 'all') {
            $query->where('status', $request->filterStatus);

        }

        $reports = $query->latest()->get();

        $data = [];

        foreach ($reports as $report) {

            $data[] = [

                'campaign_name' => $report->campaign->campaign_name ?? '-',

                'campaign_type' => $report->campaign->campaign_type ?? '-',

                'group_name' => $report->campaign->group->group_name ?? '-',

                'template' => $report->campaign->template->name ?? '-',

                'name' => $report->contact_name ?? '-',

                'email' => $report->contact->email ?? '-',
                'message' => $report->campaign->message ?? '-',

                'phone' => $report->contact_number ?? '-',

                'status' => ucfirst($report->status ?? '-'),

                'created_by' => $report->user->name ?? '-',

                'created_at' => $report->created_at
                        ? Carbon::parse(
                            $report->created_at
                        )->format('d-m-Y')
                        : '-',
            ];
        }

        return response()->json($data);
    }

    public function dealer_report()
    {
        $contact_groups = CampaignGroupContacts::all();
        $whatsapp_templates = WhatsAppTemplate::all();
        $contacts = RetailContact::all();

        $dealers = Dealer::all();

        $quatations = Quotation::all();

        $salesOrders = SalesOrder::all();

        $dispatches = Dispatch::all();

        return view('campaign_report.dealer_log_report.index', compact('dispatches', 'salesOrders', 'quatations', 'contact_groups', 'whatsapp_templates', 'contacts', 'dealers'));
    }

    public function dealerReport(Request $request)
    {

    // dd($request->all());
        $query = WhatsAppSendLogs::with([
            'campaign.template',
            'contact',
            'user',
            'dealer_sales.dealer',
            'dealer_quotation.dealer',
        ])
            ->whereNotNull('dealer_sales_id')->orWhereNotNull('dealer_quotation_id');

        if (! empty($request->filterFromdate) && ! empty($request->filterTodate)) {

            $from = Carbon::parse($request->filterFromdate)->startOfDay();
            $to = Carbon::parse($request->filterTodate)->endOfDay();

            $query->whereBetween('created_at', [$from, $to]);
        }
        // dd(
        //     $query->toSql(),
        //     $query->getBindings()
        // );
        // Group Filter

        // Contact Filter
        if ($request->filterDealers != 'all') {
            // $query->where('contact_id', $request->filterCustomer);
            $query->where(function ($q) use ($request) {
                $q->whereHas('dealer_sales', function ($q2) use ($request) {
                    $q2->where('dealer_id', $request->filterDealers);
                })->orWhereHas('dealer_quotation', function ($q3) use ($request) {
                    $q3->where('dealer_id', $request->filterDealers);
                });
            });
        }
        if ($request->filterQuatations != 'all') {
            $query->where('dealer_quotation_id', $request->filterQuatations);
        }
        if ($request->filterSalesOrder != 'all') {
            $query->where('dealer_sales_id', $request->filterSalesOrder);
        }
        if ($request->filterDispatch != 'all') {
            $query->where('dealer_dispatch_id', $request->filterDispatch);
        }

        // Status Filter
        if ($request->filterStatus != 'all') {
            $query->where('status', $request->filterStatus);
        }

        $reports = $query->latest()->get();

        $data = [];

        foreach ($reports as $report) {

            $reference = '-';
            $dealerName = '-';

            if ($report->dealer_quotation_id) {

                $reference = 'Quotation : '.
                    ($report->dealer_quotation->quotation_no ?? '-');

                $dealerName = $report->dealer_quotation->dealer->name ?? '-';
                $template = 'Quotation Template';

            } elseif ($report->dealer_sales_id) {

                $reference = 'Sales Order : '.
                    ($report->dealer_sales->sales_order_number ?? '-');

                $dealerName = $report->dealer_sales->dealer->name ?? '-';
                $template = 'Sales Order Template';
            } else {

                $reference = 'Campaign #'.($report->campaign_id ?? '-');

                $dealerName = $report->contact_name ?? '-';
                $template = '-';
            }

            $data[] = [
                'reference' => $reference,
                'dealer_name' => $dealerName,

                'schedule_date' => $report->created_at ? Carbon::parse($report->created_at)->format('d-m-Y h:i A') : '-',

                'template' => $template,

                'message' => '
        <span>'.Str::words($report->message ?? '-', 10, '...').'</span>
        <a href="javascript:void(0)"
           class="view-message ms-2"
           data-message="'.e($report->message ?? '').'">
            <i class="fa fa-eye text-primary"></i>
        </a>
    ',

                'status' => ucfirst($report->status ?? '-'),

                'created_by' => $report->user->name ?? '-',

                'created_at' => $report->created_at
                    ? Carbon::parse($report->created_at)->format('d-m-Y') : '-',
            ];
        }

        // dd($data);
        return response()->json($data);
    }
}
