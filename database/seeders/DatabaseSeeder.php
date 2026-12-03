<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportWhiteLabelRecord;
use App\Models\TransportWhiteLabelParty;
use App\Models\TransportWhiteLabelCash;
use App\Models\TransportWhiteLabelCrew;
use App\Models\TransportWhiteLabelSupply;
use App\Models\TransportWhiteLabelDiary;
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
                'name' => 'Marrowline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000489',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-white-label.test'],
            [
                'name' => 'Amara Adebayo Marrowline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000004891',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-white-label.test'],
            [
                'name' => 'Chika Abebe Marrowline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000004892',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowline',
            'legal_name' => 'Marrowline Transport White Label',
            'tagline' => 'Transport White Label in Casablanca',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '589 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000489',
            'company_email' => 'hello@transport-white-label.test',
            'whatsapp' => '21200000489',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'MARR-0489',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportWhiteLabelRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport White Label record 1 · Amara Adebayo Marrowline · Marrowline'],
            [
                'unit_code' => 'Transport White Label record 1 · Amara Adebayo Marrowline · Marrowline',
                'plate_no' => 'Casablanca Plate 1',
                'delivered' => true,
                'due_on' => '2026-12-04',
                'priority_band' => 'low',
                'condition_note' => 'Transport White Label record 1 · Amara Adebayo Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4531.00 MAD. It belongs on the Transport White Label book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport White Label record 2 · Chika Abebe Marrowline · Marrowline'],
            [
                'unit_code' => 'Transport White Label record 2 · Chika Abebe Marrowline · Marrowline',
                'plate_no' => 'Casablanca Plate 2',
                'delivered' => false,
                'due_on' => '2026-12-05',
                'priority_band' => 'normal',
                'condition_note' => 'Transport White Label record 2 · Chika Abebe Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4555.00 MAD. It belongs on the Transport White Label book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport White Label record 3 · Kwame Adebayo Marrowline · Marrowline'],
            [
                'unit_code' => 'Transport White Label record 3 · Kwame Adebayo Marrowline · Marrowline',
                'plate_no' => 'Casablanca Plate 3',
                'delivered' => true,
                'due_on' => '2026-12-06',
                'priority_band' => 'high',
                'condition_note' => 'Transport White Label record 3 · Kwame Adebayo Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4579.00 MAD. It belongs on the Transport White Label book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport White Label record 4 · Amina Abebe Marrowline · Marrowline'],
            [
                'unit_code' => 'Transport White Label record 4 · Amina Abebe Marrowline · Marrowline',
                'plate_no' => 'Casablanca Plate 4',
                'delivered' => false,
                'due_on' => '2026-12-07',
                'priority_band' => 'urgent',
                'condition_note' => 'Transport White Label record 4 · Amina Abebe Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4603.00 MAD. It belongs on the Transport White Label book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Transport White Label party 1 · Jelani Adebayo Marrowline · Marrowline'],
            [
                'account_name' => 'Transport White Label party 1 · Jelani Adebayo Marrowline · Marrowline',
                'contact_name' => 'Jelani Adebayo Marrowline',
                'credit_ok' => true,
                'priority_band' => 'low',
                'location_name' => 'Jelani Adebayo Marrowline',
                'external_ref' => 'Casablanca External reference 1'
            ]
        );
        TransportWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Transport White Label party 2 · Zuri Abebe Marrowline · Marrowline'],
            [
                'account_name' => 'Transport White Label party 2 · Zuri Abebe Marrowline · Marrowline',
                'contact_name' => 'Zuri Abebe Marrowline',
                'credit_ok' => false,
                'priority_band' => 'normal',
                'location_name' => 'Zuri Abebe Marrowline',
                'external_ref' => 'Casablanca External reference 2'
            ]
        );
        TransportWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Transport White Label party 3 · Kofi Adebayo Marrowline · Marrowline'],
            [
                'account_name' => 'Transport White Label party 3 · Kofi Adebayo Marrowline · Marrowline',
                'contact_name' => 'Kofi Adebayo Marrowline',
                'credit_ok' => true,
                'priority_band' => 'high',
                'location_name' => 'Kofi Adebayo Marrowline',
                'external_ref' => 'Casablanca External reference 3'
            ]
        );
        TransportWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Transport White Label party 4 · Ayo Abebe Marrowline · Marrowline'],
            [
                'account_name' => 'Transport White Label party 4 · Ayo Abebe Marrowline · Marrowline',
                'contact_name' => 'Ayo Abebe Marrowline',
                'credit_ok' => false,
                'priority_band' => 'urgent',
                'location_name' => 'Ayo Abebe Marrowline',
                'external_ref' => 'Casablanca External reference 4'
            ]
        );
        TransportWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Transport White Label cash 1 · Imani Adebayo Marrowline · Marrowline'],
            [
                'money_title' => 'Transport White Label cash 1 · Imani Adebayo Marrowline · Marrowline',
                'payer_name' => 'Imani Adebayo Marrowline',
                'net_amount' => 4553.00,
                'tax_amount' => 4553.00,
                'approved_flag' => true,
                'money_note' => 'Transport White Label cash 1 · Imani Adebayo Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4553.00 MAD. It belongs on the Money · Marrowline book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Transport White Label cash 2 · Thabo Abebe Marrowline · Marrowline'],
            [
                'money_title' => 'Transport White Label cash 2 · Thabo Abebe Marrowline · Marrowline',
                'payer_name' => 'Thabo Abebe Marrowline',
                'net_amount' => 4577.00,
                'tax_amount' => 4577.00,
                'approved_flag' => false,
                'money_note' => 'Transport White Label cash 2 · Thabo Abebe Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4577.00 MAD. It belongs on the Money · Marrowline book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Transport White Label cash 3 · Nia Adebayo Marrowline · Marrowline'],
            [
                'money_title' => 'Transport White Label cash 3 · Nia Adebayo Marrowline · Marrowline',
                'payer_name' => 'Nia Adebayo Marrowline',
                'net_amount' => 4601.00,
                'tax_amount' => 4601.00,
                'approved_flag' => true,
                'money_note' => 'Transport White Label cash 3 · Nia Adebayo Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4601.00 MAD. It belongs on the Money · Marrowline book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Transport White Label cash 4 · Sefu Abebe Marrowline · Marrowline'],
            [
                'money_title' => 'Transport White Label cash 4 · Sefu Abebe Marrowline · Marrowline',
                'payer_name' => 'Sefu Abebe Marrowline',
                'net_amount' => 4625.00,
                'tax_amount' => 4625.00,
                'approved_flag' => false,
                'money_note' => 'Transport White Label cash 4 · Sefu Abebe Marrowline · Marrowline is a transport row for Marrowline in Casablanca, Morocco. The amount on this row is 4625.00 MAD. It belongs on the Money · Marrowline book and is not reused by another application.'
            ]
        );
        TransportWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport White Label crew 1 · Amara Adebayo Marrowline · Marrowline'],
            [
                'crew_name' => 'Transport White Label crew 1 · Amara Adebayo Marrowline · Marrowline',
                'role_title' => 'Casablanca Role title 1',
                'hired_on' => '2026-12-04',
                'hours_week' => 41,
                'station_name' => 'Amara Adebayo Marrowline',
                'overtime_ok' => true
            ]
        );
        TransportWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport White Label crew 2 · Chika Abebe Marrowline · Marrowline'],
            [
                'crew_name' => 'Transport White Label crew 2 · Chika Abebe Marrowline · Marrowline',
                'role_title' => 'Casablanca Role title 2',
                'hired_on' => '2026-12-05',
                'hours_week' => 46,
                'station_name' => 'Chika Abebe Marrowline',
                'overtime_ok' => false
            ]
        );
        TransportWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport White Label crew 3 · Kwame Adebayo Marrowline · Marrowline'],
            [
                'crew_name' => 'Transport White Label crew 3 · Kwame Adebayo Marrowline · Marrowline',
                'role_title' => 'Casablanca Role title 3',
                'hired_on' => '2026-12-06',
                'hours_week' => 51,
                'station_name' => 'Kwame Adebayo Marrowline',
                'overtime_ok' => true
            ]
        );
        TransportWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport White Label crew 4 · Amina Abebe Marrowline · Marrowline'],
            [
                'crew_name' => 'Transport White Label crew 4 · Amina Abebe Marrowline · Marrowline',
                'role_title' => 'Casablanca Role title 4',
                'hired_on' => '2026-12-07',
                'hours_week' => 56,
                'station_name' => 'Amina Abebe Marrowline',
                'overtime_ok' => false
            ]
        );
        TransportWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport White Label supply 1 · Jelani Adebayo Marrowline · Marrowline'],
            [
                'supplier_name' => 'Transport White Label supply 1 · Jelani Adebayo Marrowline · Marrowline',
                'item_name' => 'Jelani Adebayo Marrowline',
                'next_delivery' => '2026-12-04',
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Casablanca Currency 1'
            ]
        );
        TransportWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport White Label supply 2 · Zuri Abebe Marrowline · Marrowline'],
            [
                'supplier_name' => 'Transport White Label supply 2 · Zuri Abebe Marrowline · Marrowline',
                'item_name' => 'Zuri Abebe Marrowline',
                'next_delivery' => '2026-12-05',
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Casablanca Currency 2'
            ]
        );
        TransportWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport White Label supply 3 · Kofi Adebayo Marrowline · Marrowline'],
            [
                'supplier_name' => 'Transport White Label supply 3 · Kofi Adebayo Marrowline · Marrowline',
                'item_name' => 'Kofi Adebayo Marrowline',
                'next_delivery' => '2026-12-06',
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Casablanca Currency 3'
            ]
        );
        TransportWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport White Label supply 4 · Ayo Abebe Marrowline · Marrowline'],
            [
                'supplier_name' => 'Transport White Label supply 4 · Ayo Abebe Marrowline · Marrowline',
                'item_name' => 'Ayo Abebe Marrowline',
                'next_delivery' => '2026-12-07',
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Casablanca Currency 4'
            ]
        );
        TransportWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport White Label diary 1 · Imani Adebayo Marrowline · Marrowline'],
            [
                'entry_title' => 'Transport White Label diary 1 · Imani Adebayo Marrowline · Marrowline',
                'happened_on' => '2026-12-04',
                'severity' => 'info',
                'witness_name' => 'Imani Adebayo Marrowline',
                'public_flag' => true,
                'next_step' => 'Casablanca Next step 1'
            ]
        );
        TransportWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport White Label diary 2 · Thabo Abebe Marrowline · Marrowline'],
            [
                'entry_title' => 'Transport White Label diary 2 · Thabo Abebe Marrowline · Marrowline',
                'happened_on' => '2026-12-05',
                'severity' => 'watch',
                'witness_name' => 'Thabo Abebe Marrowline',
                'public_flag' => false,
                'next_step' => 'Casablanca Next step 2'
            ]
        );
        TransportWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport White Label diary 3 · Nia Adebayo Marrowline · Marrowline'],
            [
                'entry_title' => 'Transport White Label diary 3 · Nia Adebayo Marrowline · Marrowline',
                'happened_on' => '2026-12-06',
                'severity' => 'act',
                'witness_name' => 'Nia Adebayo Marrowline',
                'public_flag' => true,
                'next_step' => 'Casablanca Next step 3'
            ]
        );
        TransportWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport White Label diary 4 · Sefu Abebe Marrowline · Marrowline'],
            [
                'entry_title' => 'Transport White Label diary 4 · Sefu Abebe Marrowline · Marrowline',
                'happened_on' => '2026-12-07',
                'severity' => 'stop',
                'witness_name' => 'Sefu Abebe Marrowline',
                'public_flag' => false,
                'next_step' => 'Casablanca Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-white-label-open'],
            [
                'title' => 'How Marrowline opens Transport White Label',
                'excerpt' => 'Transport White Label is the operating desk Marrowline uses in Casablanca for transport work: customers, stock, money, and the people on the fleet.',
                'body' => 'Marrowline in Casablanca runs Transport White Label from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-white-label-monday'],
            [
                'title' => 'Transport White Label Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport White Label, then Money · Marrowline, then Diary · Marrowline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
