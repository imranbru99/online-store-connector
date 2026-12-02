<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\OnlineStoreConnectorRecord;
use App\Models\OnlineStoreConnectorParty;
use App\Models\OnlineStoreConnectorCash;
use App\Models\OnlineStoreConnectorCrew;
use App\Models\OnlineStoreConnectorSupply;
use App\Models\OnlineStoreConnectorDiary;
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
                'name' => 'Nimbuslane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000040',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@online-store-connector.test'],
            [
                'name' => 'Hana Pham Nimbuslane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000000401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@online-store-connector.test'],
            [
                'name' => 'Kenji Tan Nimbuslane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000000402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbuslane',
            'legal_name' => 'Nimbuslane Online Store Connector',
            'tagline' => 'Online Store Connector in Penang',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '140 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000040',
            'company_email' => 'hello@online-store-connector.test',
            'whatsapp' => '6000000040',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'NIMB-0040',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                OnlineStoreConnectorRecord::query()->updateOrCreate(
            ['counter_name' => 'Online Store Connector record 1 · Hana Pham · Nimbuslane'],
            [
                'counter_name' => 'Online Store Connector record 1 · Hana Pham · Nimbuslane',
                'sku_code' => 'Penang SKU 1',
                'aisle_code' => 'Penang Aisle 1',
                'sold_on' => '2026-12-14',
                'channel_name' => 'Hana Pham',
                'approved_flag' => true
            ]
        );
        OnlineStoreConnectorRecord::query()->updateOrCreate(
            ['counter_name' => 'Online Store Connector record 2 · Kenji Tan · Nimbuslane'],
            [
                'counter_name' => 'Online Store Connector record 2 · Kenji Tan · Nimbuslane',
                'sku_code' => 'Penang SKU 2',
                'aisle_code' => 'Penang Aisle 2',
                'sold_on' => '2026-12-15',
                'channel_name' => 'Kenji Tan',
                'approved_flag' => false
            ]
        );
        OnlineStoreConnectorRecord::query()->updateOrCreate(
            ['counter_name' => 'Online Store Connector record 3 · Mei Pham · Nimbuslane'],
            [
                'counter_name' => 'Online Store Connector record 3 · Mei Pham · Nimbuslane',
                'sku_code' => 'Penang SKU 3',
                'aisle_code' => 'Penang Aisle 3',
                'sold_on' => '2026-12-16',
                'channel_name' => 'Mei Pham',
                'approved_flag' => true
            ]
        );
        OnlineStoreConnectorRecord::query()->updateOrCreate(
            ['counter_name' => 'Online Store Connector record 4 · Sora Tan · Nimbuslane'],
            [
                'counter_name' => 'Online Store Connector record 4 · Sora Tan · Nimbuslane',
                'sku_code' => 'Penang SKU 4',
                'aisle_code' => 'Penang Aisle 4',
                'sold_on' => '2026-12-17',
                'channel_name' => 'Sora Tan',
                'approved_flag' => false
            ]
        );
        OnlineStoreConnectorParty::query()->updateOrCreate(
            ['shopper_name' => 'Online Store Connector party 1 · Minh Pham · Nimbuslane'],
            [
                'shopper_name' => 'Online Store Connector party 1 · Minh Pham · Nimbuslane',
                'loyalty_code' => 'Penang Loyalty code 1',
                'visit_count' => 42,
                'preferred_aisle' => 'Penang Preferred aisle 1',
                'owner_name' => 'Minh Pham',
                'location_name' => 'Minh Pham'
            ]
        );
        OnlineStoreConnectorParty::query()->updateOrCreate(
            ['shopper_name' => 'Online Store Connector party 2 · Aya Tan · Nimbuslane'],
            [
                'shopper_name' => 'Online Store Connector party 2 · Aya Tan · Nimbuslane',
                'loyalty_code' => 'Penang Loyalty code 2',
                'visit_count' => 47,
                'preferred_aisle' => 'Penang Preferred aisle 2',
                'owner_name' => 'Aya Tan',
                'location_name' => 'Aya Tan'
            ]
        );
        OnlineStoreConnectorParty::query()->updateOrCreate(
            ['shopper_name' => 'Online Store Connector party 3 · Wei Pham · Nimbuslane'],
            [
                'shopper_name' => 'Online Store Connector party 3 · Wei Pham · Nimbuslane',
                'loyalty_code' => 'Penang Loyalty code 3',
                'visit_count' => 52,
                'preferred_aisle' => 'Penang Preferred aisle 3',
                'owner_name' => 'Wei Pham',
                'location_name' => 'Wei Pham'
            ]
        );
        OnlineStoreConnectorParty::query()->updateOrCreate(
            ['shopper_name' => 'Online Store Connector party 4 · Haruto Tan · Nimbuslane'],
            [
                'shopper_name' => 'Online Store Connector party 4 · Haruto Tan · Nimbuslane',
                'loyalty_code' => 'Penang Loyalty code 4',
                'visit_count' => 57,
                'preferred_aisle' => 'Penang Preferred aisle 4',
                'owner_name' => 'Haruto Tan',
                'location_name' => 'Haruto Tan'
            ]
        );
        OnlineStoreConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Online Store Connector cash 1 · Linh Pham · Nimbuslane'],
            [
                'money_title' => 'Online Store Connector cash 1 · Linh Pham · Nimbuslane',
                'payer_name' => 'Linh Pham',
                'method_name' => 'cash',
                'receipt_sent' => true,
                'late_fee' => 822.00,
                'money_note' => 'Online Store Connector cash 1 · Linh Pham · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 822.00 MYR. It belongs on the Money · Nimbuslane book and is not reused by another application.'
            ]
        );
        OnlineStoreConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Online Store Connector cash 2 · Jiwoo Tan · Nimbuslane'],
            [
                'money_title' => 'Online Store Connector cash 2 · Jiwoo Tan · Nimbuslane',
                'payer_name' => 'Jiwoo Tan',
                'method_name' => 'card',
                'receipt_sent' => false,
                'late_fee' => 846.00,
                'money_note' => 'Online Store Connector cash 2 · Jiwoo Tan · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 846.00 MYR. It belongs on the Money · Nimbuslane book and is not reused by another application.'
            ]
        );
        OnlineStoreConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Online Store Connector cash 3 · An Pham · Nimbuslane'],
            [
                'money_title' => 'Online Store Connector cash 3 · An Pham · Nimbuslane',
                'payer_name' => 'An Pham',
                'method_name' => 'transfer',
                'receipt_sent' => true,
                'late_fee' => 870.00,
                'money_note' => 'Online Store Connector cash 3 · An Pham · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 870.00 MYR. It belongs on the Money · Nimbuslane book and is not reused by another application.'
            ]
        );
        OnlineStoreConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Online Store Connector cash 4 · Riku Tan · Nimbuslane'],
            [
                'money_title' => 'Online Store Connector cash 4 · Riku Tan · Nimbuslane',
                'payer_name' => 'Riku Tan',
                'method_name' => 'credit',
                'receipt_sent' => false,
                'late_fee' => 894.00,
                'money_note' => 'Online Store Connector cash 4 · Riku Tan · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 894.00 MYR. It belongs on the Money · Nimbuslane book and is not reused by another application.'
            ]
        );
        OnlineStoreConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Store Connector crew 1 · Hana Pham Nimbuslane · Nimbuslane'],
            [
                'crew_name' => 'Online Store Connector crew 1 · Hana Pham Nimbuslane · Nimbuslane',
                'shift_name' => 'open',
                'hourly_rate' => 833.00,
                'hired_on' => '2026-12-14',
                'hours_week' => 42,
                'active_crew' => true
            ]
        );
        OnlineStoreConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Store Connector crew 2 · Kenji Tan Nimbuslane · Nimbuslane'],
            [
                'crew_name' => 'Online Store Connector crew 2 · Kenji Tan Nimbuslane · Nimbuslane',
                'shift_name' => 'mid',
                'hourly_rate' => 857.00,
                'hired_on' => '2026-12-15',
                'hours_week' => 47,
                'active_crew' => false
            ]
        );
        OnlineStoreConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Store Connector crew 3 · Mei Pham Nimbuslane · Nimbuslane'],
            [
                'crew_name' => 'Online Store Connector crew 3 · Mei Pham Nimbuslane · Nimbuslane',
                'shift_name' => 'close',
                'hourly_rate' => 881.00,
                'hired_on' => '2026-12-16',
                'hours_week' => 52,
                'active_crew' => true
            ]
        );
        OnlineStoreConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Store Connector crew 4 · Sora Tan Nimbuslane · Nimbuslane'],
            [
                'crew_name' => 'Online Store Connector crew 4 · Sora Tan Nimbuslane · Nimbuslane',
                'shift_name' => 'night',
                'hourly_rate' => 905.00,
                'hired_on' => '2026-12-17',
                'hours_week' => 57,
                'active_crew' => false
            ]
        );
        OnlineStoreConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Store Connector supply 1 · Minh Pham Nimbuslane · Nimbuslane'],
            [
                'supplier_name' => 'Online Store Connector supply 1 · Minh Pham Nimbuslane · Nimbuslane',
                'sku_code' => 'Penang Supplier SKU 1',
                'pack_qty' => 42,
                'min_order' => 42,
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Minh Pham Nimbuslane'
            ]
        );
        OnlineStoreConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Store Connector supply 2 · Aya Tan Nimbuslane · Nimbuslane'],
            [
                'supplier_name' => 'Online Store Connector supply 2 · Aya Tan Nimbuslane · Nimbuslane',
                'sku_code' => 'Penang Supplier SKU 2',
                'pack_qty' => 47,
                'min_order' => 47,
                'contract_until' => '2026-12-15',
                'warehouse_name' => 'Aya Tan Nimbuslane'
            ]
        );
        OnlineStoreConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Store Connector supply 3 · Wei Pham Nimbuslane · Nimbuslane'],
            [
                'supplier_name' => 'Online Store Connector supply 3 · Wei Pham Nimbuslane · Nimbuslane',
                'sku_code' => 'Penang Supplier SKU 3',
                'pack_qty' => 52,
                'min_order' => 52,
                'contract_until' => '2026-12-16',
                'warehouse_name' => 'Wei Pham Nimbuslane'
            ]
        );
        OnlineStoreConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Store Connector supply 4 · Haruto Tan Nimbuslane · Nimbuslane'],
            [
                'supplier_name' => 'Online Store Connector supply 4 · Haruto Tan Nimbuslane · Nimbuslane',
                'sku_code' => 'Penang Supplier SKU 4',
                'pack_qty' => 57,
                'min_order' => 57,
                'contract_until' => '2026-12-17',
                'warehouse_name' => 'Haruto Tan Nimbuslane'
            ]
        );
        OnlineStoreConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Store Connector diary 1 · Linh Pham Nimbuslane · Nimbuslane'],
            [
                'entry_title' => 'Online Store Connector diary 1 · Linh Pham Nimbuslane · Nimbuslane',
                'happened_at' => '2026-12-14 08:15:00',
                'location_name' => 'Linh Pham Nimbuslane',
                'entry_body' => 'Online Store Connector diary 1 · Linh Pham Nimbuslane · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 855.00 MYR. It belongs on the Diary · Nimbuslane book and is not reused by another application.',
                'attachment_ref' => 'Penang File reference 1',
                'next_step' => 'Penang Next step 1'
            ]
        );
        OnlineStoreConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Store Connector diary 2 · Jiwoo Tan Nimbuslane · Nimbuslane'],
            [
                'entry_title' => 'Online Store Connector diary 2 · Jiwoo Tan Nimbuslane · Nimbuslane',
                'happened_at' => '2026-12-15 09:15:00',
                'location_name' => 'Jiwoo Tan Nimbuslane',
                'entry_body' => 'Online Store Connector diary 2 · Jiwoo Tan Nimbuslane · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 879.00 MYR. It belongs on the Diary · Nimbuslane book and is not reused by another application.',
                'attachment_ref' => 'Penang File reference 2',
                'next_step' => 'Penang Next step 2'
            ]
        );
        OnlineStoreConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Store Connector diary 3 · An Pham Nimbuslane · Nimbuslane'],
            [
                'entry_title' => 'Online Store Connector diary 3 · An Pham Nimbuslane · Nimbuslane',
                'happened_at' => '2026-12-16 10:15:00',
                'location_name' => 'An Pham Nimbuslane',
                'entry_body' => 'Online Store Connector diary 3 · An Pham Nimbuslane · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 903.00 MYR. It belongs on the Diary · Nimbuslane book and is not reused by another application.',
                'attachment_ref' => 'Penang File reference 3',
                'next_step' => 'Penang Next step 3'
            ]
        );
        OnlineStoreConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Store Connector diary 4 · Riku Tan Nimbuslane · Nimbuslane'],
            [
                'entry_title' => 'Online Store Connector diary 4 · Riku Tan Nimbuslane · Nimbuslane',
                'happened_at' => '2026-12-17 11:15:00',
                'location_name' => 'Riku Tan Nimbuslane',
                'entry_body' => 'Online Store Connector diary 4 · Riku Tan Nimbuslane · Nimbuslane is a retail row for Nimbuslane in Penang, Malaysia. The amount on this row is 927.00 MYR. It belongs on the Diary · Nimbuslane book and is not reused by another application.',
                'attachment_ref' => 'Penang File reference 4',
                'next_step' => 'Penang Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'online-store-connector-open'],
            [
                'title' => 'How Nimbuslane opens Online Store Connector',
                'excerpt' => 'For retail in Penang, Nimbuslane uses Online Store Connector instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Nimbuslane in Penang runs Online Store Connector from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'online-store-connector-monday'],
            [
                'title' => 'Online Store Connector Monday checklist',
                'category' => 'retail',
                'body' => 'Open Online Store Connector, then Money · Nimbuslane, then Diary · Nimbuslane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
