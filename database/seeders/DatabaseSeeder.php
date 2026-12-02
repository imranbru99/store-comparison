<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StoreComparisonRecord;
use App\Models\StoreComparisonParty;
use App\Models\StoreComparisonCash;
use App\Models\StoreComparisonCrew;
use App\Models\StoreComparisonSupply;
use App\Models\StoreComparisonDiary;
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
                'name' => 'Boldworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000066',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@store-comparison.test'],
            [
                'name' => 'Elena Rossi Boldworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000000661',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@store-comparison.test'],
            [
                'name' => 'Jonas Berg Boldworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000000662',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldworks',
            'legal_name' => 'Boldworks Store Comparison',
            'tagline' => 'Store Comparison in Amsterdam',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '166 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000066',
            'company_email' => 'hello@store-comparison.test',
            'whatsapp' => '3100000066',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'BOLD-0066',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StoreComparisonRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Comparison record 1 · Elena Rossi Boldworks · Boldworks'],
            [
                'counter_name' => 'Store Comparison record 1 · Elena Rossi Boldworks · Boldworks',
                'sku_code' => 'Amsterdam SKU 1',
                'aisle_code' => 'Amsterdam Aisle 1',
                'floor_note' => 'Store Comparison record 1 · Elena Rossi Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1294.00 EUR. It belongs on the Store Comparison book and is not reused by another application.',
                'handler_name' => 'Elena Rossi Boldworks',
                'window_start' => '2026-12-13 08:15:00'
            ]
        );
        StoreComparisonRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Comparison record 2 · Jonas Berg Boldworks · Boldworks'],
            [
                'counter_name' => 'Store Comparison record 2 · Jonas Berg Boldworks · Boldworks',
                'sku_code' => 'Amsterdam SKU 2',
                'aisle_code' => 'Amsterdam Aisle 2',
                'floor_note' => 'Store Comparison record 2 · Jonas Berg Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1318.00 EUR. It belongs on the Store Comparison book and is not reused by another application.',
                'handler_name' => 'Jonas Berg Boldworks',
                'window_start' => '2026-12-14 09:15:00'
            ]
        );
        StoreComparisonRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Comparison record 3 · Ines Rossi Boldworks · Boldworks'],
            [
                'counter_name' => 'Store Comparison record 3 · Ines Rossi Boldworks · Boldworks',
                'sku_code' => 'Amsterdam SKU 3',
                'aisle_code' => 'Amsterdam Aisle 3',
                'floor_note' => 'Store Comparison record 3 · Ines Rossi Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1342.00 EUR. It belongs on the Store Comparison book and is not reused by another application.',
                'handler_name' => 'Ines Rossi Boldworks',
                'window_start' => '2026-12-15 10:15:00'
            ]
        );
        StoreComparisonRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Comparison record 4 · Hugo Berg Boldworks · Boldworks'],
            [
                'counter_name' => 'Store Comparison record 4 · Hugo Berg Boldworks · Boldworks',
                'sku_code' => 'Amsterdam SKU 4',
                'aisle_code' => 'Amsterdam Aisle 4',
                'floor_note' => 'Store Comparison record 4 · Hugo Berg Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1366.00 EUR. It belongs on the Store Comparison book and is not reused by another application.',
                'handler_name' => 'Hugo Berg Boldworks',
                'window_start' => '2026-12-16 11:15:00'
            ]
        );
        StoreComparisonParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Comparison party 1 · Greta Rossi Boldworks · Boldworks'],
            [
                'shopper_name' => 'Store Comparison party 1 · Greta Rossi Boldworks · Boldworks',
                'loyalty_code' => 'Amsterdam Loyalty code 1',
                'visit_count' => 68,
                'last_visit_on' => '2026-12-13',
                'owner_name' => 'Greta Rossi Boldworks',
                'balance_due' => 1305.00
            ]
        );
        StoreComparisonParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Comparison party 2 · Luca Berg Boldworks · Boldworks'],
            [
                'shopper_name' => 'Store Comparison party 2 · Luca Berg Boldworks · Boldworks',
                'loyalty_code' => 'Amsterdam Loyalty code 2',
                'visit_count' => 73,
                'last_visit_on' => '2026-12-14',
                'owner_name' => 'Luca Berg Boldworks',
                'balance_due' => 1329.00
            ]
        );
        StoreComparisonParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Comparison party 3 · Freya Rossi Boldworks · Boldworks'],
            [
                'shopper_name' => 'Store Comparison party 3 · Freya Rossi Boldworks · Boldworks',
                'loyalty_code' => 'Amsterdam Loyalty code 3',
                'visit_count' => 78,
                'last_visit_on' => '2026-12-15',
                'owner_name' => 'Freya Rossi Boldworks',
                'balance_due' => 1353.00
            ]
        );
        StoreComparisonParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Comparison party 4 · Mateo Berg Boldworks · Boldworks'],
            [
                'shopper_name' => 'Store Comparison party 4 · Mateo Berg Boldworks · Boldworks',
                'loyalty_code' => 'Amsterdam Loyalty code 4',
                'visit_count' => 83,
                'last_visit_on' => '2026-12-16',
                'owner_name' => 'Mateo Berg Boldworks',
                'balance_due' => 1377.00
            ]
        );
        StoreComparisonCash::query()->updateOrCreate(
            ['money_title' => 'Store Comparison cash 1 · Clara Rossi Boldworks · Boldworks'],
            [
                'money_title' => 'Store Comparison cash 1 · Clara Rossi Boldworks · Boldworks',
                'issued_on' => '2026-12-13',
                'net_amount' => 1316.00,
                'chase_on' => '2026-12-13',
                'receipt_sent' => true,
                'late_fee' => 1316.00
            ]
        );
        StoreComparisonCash::query()->updateOrCreate(
            ['money_title' => 'Store Comparison cash 2 · Soren Berg Boldworks · Boldworks'],
            [
                'money_title' => 'Store Comparison cash 2 · Soren Berg Boldworks · Boldworks',
                'issued_on' => '2026-12-14',
                'net_amount' => 1340.00,
                'chase_on' => '2026-12-14',
                'receipt_sent' => false,
                'late_fee' => 1340.00
            ]
        );
        StoreComparisonCash::query()->updateOrCreate(
            ['money_title' => 'Store Comparison cash 3 · Petra Rossi Boldworks · Boldworks'],
            [
                'money_title' => 'Store Comparison cash 3 · Petra Rossi Boldworks · Boldworks',
                'issued_on' => '2026-12-15',
                'net_amount' => 1364.00,
                'chase_on' => '2026-12-15',
                'receipt_sent' => true,
                'late_fee' => 1364.00
            ]
        );
        StoreComparisonCash::query()->updateOrCreate(
            ['money_title' => 'Store Comparison cash 4 · Nolan Berg Boldworks · Boldworks'],
            [
                'money_title' => 'Store Comparison cash 4 · Nolan Berg Boldworks · Boldworks',
                'issued_on' => '2026-12-16',
                'net_amount' => 1388.00,
                'chase_on' => '2026-12-16',
                'receipt_sent' => false,
                'late_fee' => 1388.00
            ]
        );
        StoreComparisonCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Comparison crew 1 · Elena Rossi Boldworks · Boldworks'],
            [
                'crew_name' => 'Store Comparison crew 1 · Elena Rossi Boldworks · Boldworks',
                'shift_name' => 'open',
                'hired_on' => '2026-12-13',
                'overtime_ok' => true,
                'badge_code' => 'Amsterdam Badge 1',
                'language_name' => 'Elena Rossi Boldworks'
            ]
        );
        StoreComparisonCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Comparison crew 2 · Jonas Berg Boldworks · Boldworks'],
            [
                'crew_name' => 'Store Comparison crew 2 · Jonas Berg Boldworks · Boldworks',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-14',
                'overtime_ok' => false,
                'badge_code' => 'Amsterdam Badge 2',
                'language_name' => 'Jonas Berg Boldworks'
            ]
        );
        StoreComparisonCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Comparison crew 3 · Ines Rossi Boldworks · Boldworks'],
            [
                'crew_name' => 'Store Comparison crew 3 · Ines Rossi Boldworks · Boldworks',
                'shift_name' => 'close',
                'hired_on' => '2026-12-15',
                'overtime_ok' => true,
                'badge_code' => 'Amsterdam Badge 3',
                'language_name' => 'Ines Rossi Boldworks'
            ]
        );
        StoreComparisonCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Comparison crew 4 · Hugo Berg Boldworks · Boldworks'],
            [
                'crew_name' => 'Store Comparison crew 4 · Hugo Berg Boldworks · Boldworks',
                'shift_name' => 'night',
                'hired_on' => '2026-12-16',
                'overtime_ok' => false,
                'badge_code' => 'Amsterdam Badge 4',
                'language_name' => 'Hugo Berg Boldworks'
            ]
        );
        StoreComparisonSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Comparison supply 1 · Greta Rossi Boldworks · Boldworks'],
            [
                'supplier_name' => 'Store Comparison supply 1 · Greta Rossi Boldworks · Boldworks',
                'sku_code' => 'Amsterdam Supplier SKU 1',
                'preferred' => true,
                'contract_until' => '2026-12-13',
                'quality_ok' => true,
                'currency_code' => 'Amsterdam Currency 1'
            ]
        );
        StoreComparisonSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Comparison supply 2 · Luca Berg Boldworks · Boldworks'],
            [
                'supplier_name' => 'Store Comparison supply 2 · Luca Berg Boldworks · Boldworks',
                'sku_code' => 'Amsterdam Supplier SKU 2',
                'preferred' => false,
                'contract_until' => '2026-12-14',
                'quality_ok' => false,
                'currency_code' => 'Amsterdam Currency 2'
            ]
        );
        StoreComparisonSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Comparison supply 3 · Freya Rossi Boldworks · Boldworks'],
            [
                'supplier_name' => 'Store Comparison supply 3 · Freya Rossi Boldworks · Boldworks',
                'sku_code' => 'Amsterdam Supplier SKU 3',
                'preferred' => true,
                'contract_until' => '2026-12-15',
                'quality_ok' => true,
                'currency_code' => 'Amsterdam Currency 3'
            ]
        );
        StoreComparisonSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Comparison supply 4 · Mateo Berg Boldworks · Boldworks'],
            [
                'supplier_name' => 'Store Comparison supply 4 · Mateo Berg Boldworks · Boldworks',
                'sku_code' => 'Amsterdam Supplier SKU 4',
                'preferred' => false,
                'contract_until' => '2026-12-16',
                'quality_ok' => false,
                'currency_code' => 'Amsterdam Currency 4'
            ]
        );
        StoreComparisonDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Comparison diary 1 · Clara Rossi Boldworks · Boldworks'],
            [
                'entry_title' => 'Store Comparison diary 1 · Clara Rossi Boldworks · Boldworks',
                'owner_name' => 'Clara Rossi Boldworks',
                'location_name' => 'Clara Rossi Boldworks',
                'follow_up_on' => '2026-12-13',
                'next_step' => 'Amsterdam Next step 1',
                'diary_note' => 'Store Comparison diary 1 · Clara Rossi Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1349.00 EUR. It belongs on the Diary · Boldworks book and is not reused by another application.'
            ]
        );
        StoreComparisonDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Comparison diary 2 · Soren Berg Boldworks · Boldworks'],
            [
                'entry_title' => 'Store Comparison diary 2 · Soren Berg Boldworks · Boldworks',
                'owner_name' => 'Soren Berg Boldworks',
                'location_name' => 'Soren Berg Boldworks',
                'follow_up_on' => '2026-12-14',
                'next_step' => 'Amsterdam Next step 2',
                'diary_note' => 'Store Comparison diary 2 · Soren Berg Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1373.00 EUR. It belongs on the Diary · Boldworks book and is not reused by another application.'
            ]
        );
        StoreComparisonDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Comparison diary 3 · Petra Rossi Boldworks · Boldworks'],
            [
                'entry_title' => 'Store Comparison diary 3 · Petra Rossi Boldworks · Boldworks',
                'owner_name' => 'Petra Rossi Boldworks',
                'location_name' => 'Petra Rossi Boldworks',
                'follow_up_on' => '2026-12-15',
                'next_step' => 'Amsterdam Next step 3',
                'diary_note' => 'Store Comparison diary 3 · Petra Rossi Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1397.00 EUR. It belongs on the Diary · Boldworks book and is not reused by another application.'
            ]
        );
        StoreComparisonDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Comparison diary 4 · Nolan Berg Boldworks · Boldworks'],
            [
                'entry_title' => 'Store Comparison diary 4 · Nolan Berg Boldworks · Boldworks',
                'owner_name' => 'Nolan Berg Boldworks',
                'location_name' => 'Nolan Berg Boldworks',
                'follow_up_on' => '2026-12-16',
                'next_step' => 'Amsterdam Next step 4',
                'diary_note' => 'Store Comparison diary 4 · Nolan Berg Boldworks · Boldworks is a retail row for Boldworks in Amsterdam, Netherlands. The amount on this row is 1421.00 EUR. It belongs on the Diary · Boldworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'store-comparison-open'],
            [
                'title' => 'How Boldworks opens Store Comparison',
                'excerpt' => 'In Amsterdam, Boldworks runs Store Comparison as the daily book of the shop, from the first quote to the paid invoice.',
                'body' => 'Boldworks in Amsterdam runs Store Comparison from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'store-comparison-monday'],
            [
                'title' => 'Store Comparison Monday checklist',
                'category' => 'retail',
                'body' => 'Open Store Comparison, then Money · Boldworks, then Diary · Boldworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
