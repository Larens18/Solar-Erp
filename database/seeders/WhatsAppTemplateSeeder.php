<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhatsAppTemplate;

class WhatsAppTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'id' => 1,
                'name' => 'good morning greetings',
                'body' => "Good morning to the [First Name] [Last Name]\nI hope your day is as wonderful as you are!\n\nthanks",
                'attachment' => null,
                'is_active' => 1,
            ],
            [
                'id' => 3,
                'name' => 'quotation',
                'body' => "Hello [Dealer Name],\n\nThank you for your enquiry.\n\nQuotation No: [Quotation No]\n\nAmount: ₹[Amount]\n\nPlease find the attached quotation PDF.\n\nRegards,\nGupta Agro",
                'attachment' => null,
                'is_active' => 1,
            ],
            [
                'id' => 4,
                'name' => 'sales_order',
                'body' => "Dear [Dealer Name],\n\nPlease find attached your Sales Order document.\n\nSales Order No: [Sales Order No]\nOrder Value: ₹[Amount]\n\nKindly review the attached document and contact us if any changes are required.\n\nThank you.\n\nRegards,\nGupta Agro Team",
                'attachment' => null,
                'is_active' => 0,
            ],
            [
                'id' => 5,
                'name' => 'dispatch',
                'body' => "Hello [Dealer Name],\n\nYour order has been dispatched successfully.\n\nDispatch No: [Dispatch No]\nOrder No: [Sales Order No]\nDispatch Date: [Date]\n\nThank you for choosing Gupta Agro.",
                'attachment' => null,
                'is_active' => 1,
            ],
        ];

        foreach ($templates as $template) {
            WhatsAppTemplate::updateOrCreate(
                ['id' => $template['id']],
                $template
            );
        }
    }
}