<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InvoiceProfessionalRecord;
use App\Models\InvoiceProfessionalParty;
use App\Models\InvoiceProfessionalCash;
use App\Models\InvoiceProfessionalCrew;
use App\Models\InvoiceProfessionalSupply;
use App\Models\InvoiceProfessionalDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Summitgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000610',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@invoice-professional.test'],
            [
                'name' => 'Mateo Cunha Summitgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000006101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@invoice-professional.test'],
            [
                'name' => 'Sofia Duarte Summitgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000006102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitgate',
            'legal_name' => 'Summitgate Invoice Professional',
            'tagline' => 'Invoice Professional in Santiago',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '710 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000610',
            'company_email' => 'hello@invoice-professional.test',
            'whatsapp' => '5600000610',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'SUMM-0610',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InvoiceProfessionalRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Professional record 1 · Mateo Cunha Summitgate · Summitgate'],
            [
                'invoice_no' => 'Invoice Professional record 1 · Mateo Cunha Summitgate · Summitgate',
                'bill_to' => 'Santiago Bill to 1',
                'tax_amount' => 2030.00,
                'invoice_note' => 'Invoice Professional record 1 · Mateo Cunha Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2030.00 CLP. It belongs on the Invoice Professional book and is not reused by another application.',
                'location_name' => 'Mateo Cunha Summitgate',
                'quantity_count' => 72
            ]
        );
        InvoiceProfessionalRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Professional record 2 · Sofia Duarte Summitgate · Summitgate'],
            [
                'invoice_no' => 'Invoice Professional record 2 · Sofia Duarte Summitgate · Summitgate',
                'bill_to' => 'Santiago Bill to 2',
                'tax_amount' => 2054.00,
                'invoice_note' => 'Invoice Professional record 2 · Sofia Duarte Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2054.00 CLP. It belongs on the Invoice Professional book and is not reused by another application.',
                'location_name' => 'Sofia Duarte Summitgate',
                'quantity_count' => 77
            ]
        );
        InvoiceProfessionalRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Professional record 3 · Camila Cunha Summitgate · Summitgate'],
            [
                'invoice_no' => 'Invoice Professional record 3 · Camila Cunha Summitgate · Summitgate',
                'bill_to' => 'Santiago Bill to 3',
                'tax_amount' => 2078.00,
                'invoice_note' => 'Invoice Professional record 3 · Camila Cunha Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2078.00 CLP. It belongs on the Invoice Professional book and is not reused by another application.',
                'location_name' => 'Camila Cunha Summitgate',
                'quantity_count' => 82
            ]
        );
        InvoiceProfessionalRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Professional record 4 · Andre Duarte Summitgate · Summitgate'],
            [
                'invoice_no' => 'Invoice Professional record 4 · Andre Duarte Summitgate · Summitgate',
                'bill_to' => 'Santiago Bill to 4',
                'tax_amount' => 2102.00,
                'invoice_note' => 'Invoice Professional record 4 · Andre Duarte Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2102.00 CLP. It belongs on the Invoice Professional book and is not reused by another application.',
                'location_name' => 'Andre Duarte Summitgate',
                'quantity_count' => 87
            ]
        );
        InvoiceProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Professional party 1 · Lucia Cunha Summitgate · Summitgate'],
            [
                'account_name' => 'Invoice Professional party 1 · Lucia Cunha Summitgate · Summitgate',
                'contact_name' => 'Lucia Cunha Summitgate',
                'reference_code' => 'Santiago Reference 1',
                'due_on' => '2026-12-17',
                'window_end' => '2026-12-17 08:15:00',
                'source_name' => 'Lucia Cunha Summitgate'
            ]
        );
        InvoiceProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Professional party 2 · Diego Duarte Summitgate · Summitgate'],
            [
                'account_name' => 'Invoice Professional party 2 · Diego Duarte Summitgate · Summitgate',
                'contact_name' => 'Diego Duarte Summitgate',
                'reference_code' => 'Santiago Reference 2',
                'due_on' => '2026-12-18',
                'window_end' => '2026-12-18 09:15:00',
                'source_name' => 'Diego Duarte Summitgate'
            ]
        );
        InvoiceProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Professional party 3 · Valentina Cunha Summitgate · Summitgate'],
            [
                'account_name' => 'Invoice Professional party 3 · Valentina Cunha Summitgate · Summitgate',
                'contact_name' => 'Valentina Cunha Summitgate',
                'reference_code' => 'Santiago Reference 3',
                'due_on' => '2026-12-19',
                'window_end' => '2026-12-19 10:15:00',
                'source_name' => 'Valentina Cunha Summitgate'
            ]
        );
        InvoiceProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Professional party 4 · Noah Duarte Summitgate · Summitgate'],
            [
                'account_name' => 'Invoice Professional party 4 · Noah Duarte Summitgate · Summitgate',
                'contact_name' => 'Noah Duarte Summitgate',
                'reference_code' => 'Santiago Reference 4',
                'due_on' => '2026-12-20',
                'window_end' => '2026-12-20 11:15:00',
                'source_name' => 'Noah Duarte Summitgate'
            ]
        );
        InvoiceProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Professional cash 1 · Isabella Cunha Summitgate · Summitgate'],
            [
                'money_title' => 'Invoice Professional cash 1 · Isabella Cunha Summitgate · Summitgate',
                'tax_amount' => 2052.00,
                'paid_amount' => 2052.00,
                'chase_on' => '2026-12-17',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        InvoiceProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Professional cash 2 · Leo Duarte Summitgate · Summitgate'],
            [
                'money_title' => 'Invoice Professional cash 2 · Leo Duarte Summitgate · Summitgate',
                'tax_amount' => 2076.00,
                'paid_amount' => 2076.00,
                'chase_on' => '2026-12-18',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        InvoiceProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Professional cash 3 · Maya Cunha Summitgate · Summitgate'],
            [
                'money_title' => 'Invoice Professional cash 3 · Maya Cunha Summitgate · Summitgate',
                'tax_amount' => 2100.00,
                'paid_amount' => 2100.00,
                'chase_on' => '2026-12-19',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        InvoiceProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Professional cash 4 · Owen Duarte Summitgate · Summitgate'],
            [
                'money_title' => 'Invoice Professional cash 4 · Owen Duarte Summitgate · Summitgate',
                'tax_amount' => 2124.00,
                'paid_amount' => 2124.00,
                'chase_on' => '2026-12-20',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        InvoiceProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Professional crew 1 · Mateo Cunha Summitgate · Summitgate'],
            [
                'crew_name' => 'Invoice Professional crew 1 · Mateo Cunha Summitgate · Summitgate',
                'hired_on' => '2026-12-17',
                'review_on' => '2026-12-17',
                'overtime_ok' => true,
                'badge_code' => 'Santiago Badge 1',
                'language_name' => 'Mateo Cunha Summitgate'
            ]
        );
        InvoiceProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Professional crew 2 · Sofia Duarte Summitgate · Summitgate'],
            [
                'crew_name' => 'Invoice Professional crew 2 · Sofia Duarte Summitgate · Summitgate',
                'hired_on' => '2026-12-18',
                'review_on' => '2026-12-18',
                'overtime_ok' => false,
                'badge_code' => 'Santiago Badge 2',
                'language_name' => 'Sofia Duarte Summitgate'
            ]
        );
        InvoiceProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Professional crew 3 · Camila Cunha Summitgate · Summitgate'],
            [
                'crew_name' => 'Invoice Professional crew 3 · Camila Cunha Summitgate · Summitgate',
                'hired_on' => '2026-12-19',
                'review_on' => '2026-12-19',
                'overtime_ok' => true,
                'badge_code' => 'Santiago Badge 3',
                'language_name' => 'Camila Cunha Summitgate'
            ]
        );
        InvoiceProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Professional crew 4 · Andre Duarte Summitgate · Summitgate'],
            [
                'crew_name' => 'Invoice Professional crew 4 · Andre Duarte Summitgate · Summitgate',
                'hired_on' => '2026-12-20',
                'review_on' => '2026-12-20',
                'overtime_ok' => false,
                'badge_code' => 'Santiago Badge 4',
                'language_name' => 'Andre Duarte Summitgate'
            ]
        );
        InvoiceProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Professional supply 1 · Lucia Cunha Summitgate · Summitgate'],
            [
                'supplier_name' => 'Invoice Professional supply 1 · Lucia Cunha Summitgate · Summitgate',
                'next_delivery' => '2026-12-17',
                'contract_until' => '2026-12-17',
                'warehouse_name' => 'Lucia Cunha Summitgate',
                'supply_note' => 'Invoice Professional supply 1 · Lucia Cunha Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2074.00 CLP. It belongs on the Suppliers · Invoice Professional book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 1'
            ]
        );
        InvoiceProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Professional supply 2 · Diego Duarte Summitgate · Summitgate'],
            [
                'supplier_name' => 'Invoice Professional supply 2 · Diego Duarte Summitgate · Summitgate',
                'next_delivery' => '2026-12-18',
                'contract_until' => '2026-12-18',
                'warehouse_name' => 'Diego Duarte Summitgate',
                'supply_note' => 'Invoice Professional supply 2 · Diego Duarte Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2098.00 CLP. It belongs on the Suppliers · Invoice Professional book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 2'
            ]
        );
        InvoiceProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Professional supply 3 · Valentina Cunha Summitgate · Summitgate'],
            [
                'supplier_name' => 'Invoice Professional supply 3 · Valentina Cunha Summitgate · Summitgate',
                'next_delivery' => '2026-12-19',
                'contract_until' => '2026-12-19',
                'warehouse_name' => 'Valentina Cunha Summitgate',
                'supply_note' => 'Invoice Professional supply 3 · Valentina Cunha Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2122.00 CLP. It belongs on the Suppliers · Invoice Professional book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 3'
            ]
        );
        InvoiceProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Professional supply 4 · Noah Duarte Summitgate · Summitgate'],
            [
                'supplier_name' => 'Invoice Professional supply 4 · Noah Duarte Summitgate · Summitgate',
                'next_delivery' => '2026-12-20',
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Noah Duarte Summitgate',
                'supply_note' => 'Invoice Professional supply 4 · Noah Duarte Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2146.00 CLP. It belongs on the Suppliers · Invoice Professional book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 4'
            ]
        );
        InvoiceProfessionalDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Professional diary 1 · Isabella Cunha Summitgate · Summitgate'],
            [
                'entry_title' => 'Invoice Professional diary 1 · Isabella Cunha Summitgate · Summitgate',
                'attachment_ref' => 'Santiago File reference 1',
                'minutes_spent' => 72,
                'public_flag' => true,
                'next_step' => 'Santiago Next step 1',
                'diary_note' => 'Invoice Professional diary 1 · Isabella Cunha Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2085.00 CLP. It belongs on the Diary · Summitgate book and is not reused by another application.'
            ]
        );
        InvoiceProfessionalDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Professional diary 2 · Leo Duarte Summitgate · Summitgate'],
            [
                'entry_title' => 'Invoice Professional diary 2 · Leo Duarte Summitgate · Summitgate',
                'attachment_ref' => 'Santiago File reference 2',
                'minutes_spent' => 77,
                'public_flag' => false,
                'next_step' => 'Santiago Next step 2',
                'diary_note' => 'Invoice Professional diary 2 · Leo Duarte Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2109.00 CLP. It belongs on the Diary · Summitgate book and is not reused by another application.'
            ]
        );
        InvoiceProfessionalDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Professional diary 3 · Maya Cunha Summitgate · Summitgate'],
            [
                'entry_title' => 'Invoice Professional diary 3 · Maya Cunha Summitgate · Summitgate',
                'attachment_ref' => 'Santiago File reference 3',
                'minutes_spent' => 82,
                'public_flag' => true,
                'next_step' => 'Santiago Next step 3',
                'diary_note' => 'Invoice Professional diary 3 · Maya Cunha Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2133.00 CLP. It belongs on the Diary · Summitgate book and is not reused by another application.'
            ]
        );
        InvoiceProfessionalDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Professional diary 4 · Owen Duarte Summitgate · Summitgate'],
            [
                'entry_title' => 'Invoice Professional diary 4 · Owen Duarte Summitgate · Summitgate',
                'attachment_ref' => 'Santiago File reference 4',
                'minutes_spent' => 87,
                'public_flag' => false,
                'next_step' => 'Santiago Next step 4',
                'diary_note' => 'Invoice Professional diary 4 · Owen Duarte Summitgate · Summitgate is a professional services row for Summitgate in Santiago, Chile. The amount on this row is 2157.00 CLP. It belongs on the Diary · Summitgate book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'invoice-professional-open'],
            [
                'title' => 'How Summitgate opens Invoice Professional',
                'excerpt' => 'In Santiago, Summitgate runs Invoice Professional as the daily book of the office, from the first quote to the paid invoice.',
                'body' => 'Summitgate in Santiago runs Invoice Professional from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'invoice-professional-monday'],
            [
                'title' => 'Invoice Professional Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Invoice Professional, then Money · Summitgate, then Diary · Summitgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
