<?php

namespace App\Http\Controllers;

use App\Models\PlaceholderMaster;
use App\Models\WhatsAppTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhatsAppTemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:WhatsAppTemplate-Index', ['only' => ['index']]);
        $this->middleware('permission:WhatsAppTemplate-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:WhatsAppTemplate-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:WhatsAppTemplate-View', ['only' => ['show']]);
        $this->middleware('permission:WhatsAppTemplate-Active|WhatsAppTemplate-Inactive', ['only' => ['toggleStatus']]);
        $this->middleware('permission:WhatsAppTemplate-Delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = WhatsAppTemplate::latest('updated_at')->get();

        return view('whatsapp-templates.index', compact('data'));
    }

    public function exportExcel()
    {
        $templates = WhatsAppTemplate::all();
        $filename = 'WhatsApp_Templates_'.date('Y-m-d_H-i-s').'.csv';

        $headers = [
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['ID', 'Name', 'Message Body', 'Status', 'Created At', 'Updated At'];

        $callback = function () use ($templates, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($templates as $template) {
                fputcsv($file, [
                    $template->id,
                    $template->name,
                    $template->body,
                    $template->is_active ? 'Active' : 'Inactive',
                    $template->created_at,
                    $template->updated_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        $placeholders = PlaceholderMaster::whereNotIn('name', ['[Dealer Name]', '[Quotation No]', '[Sales Order No]'])->get();

        return view('whatsapp-templates.create', compact('placeholders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:whats_app_templates',
            'body' => 'required|string',
            'attachment' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        WhatsAppTemplate::create($validated);

        return redirect()->route('whatsapp-templates.index')
            ->with('success', 'WhatsApp Template created successfully!');
    }

    public function show(string $id)
    {
        $template = WhatsAppTemplate::findOrFail($id);

        return view('whatsapp-templates.show', compact('template'));
    }

    public function edit(string $id)
    {
        $template = WhatsAppTemplate::findOrFail($id);

        if ($template->name === 'quotation') {

            $placeholders = PlaceholderMaster::whereNotIn(
                'name',
                ['[Sales Order No]']
            )->get();

        } elseif ($template->name === 'sales_order') {

            $placeholders = PlaceholderMaster::all();

        } else {

            $placeholders = PlaceholderMaster::whereNotIn(
                'name',
                [
                    '[Dealer Name]',
                    '[Quotation No]',
                    '[Sales Order No]',
                ]
            )->get();
        }

        return view(
            'whatsapp-templates.edit',
            compact(
                'template',
                'placeholders'
            )
        );
    }

    public function update(Request $request, string $id)
    {
        $template = WhatsAppTemplate::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:whats_app_templates,name,'.$id,
            'body' => 'required|string',
            'attachment' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        $template->update($validated);

        return redirect()->route('whatsapp-templates.index')
            ->with('success', 'WhatsApp Template updated successfully!');
    }

    public function destroy(string $id)
    {
        $template = WhatsAppTemplate::findOrFail($id);
        $template->delete();

        return redirect()->route('whatsapp-templates.index')
            ->with('success', 'WhatsApp Template deleted successfully!');
    }

    public function toggleStatus(string $id)
    {
        $template = WhatsAppTemplate::findOrFail($id);
        $template->is_active = ! $template->is_active;
        $template->save();

        $status = $template->is_active ? 'activated' : 'deactivated';

        return redirect()->route('whatsapp-templates.show', $id)
            ->with('success', "WhatsApp Template {$status} successfully!");
    }

    public function sync_message_templates()
    {
        $response = Http::get(
            'https://www.cp.bigtos.com/api/v1/templates'
        );

        dd(
            $response->status(),
            $response->json(),
            $response->body()
        );

        foreach ($response['data'] as $template) {

            WhatsAppTemplate::updateOrCreate(

                [
                    'template_id' => $template['id'],
                ],

                [
                    'name' => $template['name'],
                    'category' => $template['category'],
                    'status' => $template['status'],
                    'message' => $template['body'],
                ]
            );
        }

        return redirect()->back()->with('success', 'Template Created Successfully');
    }
}
