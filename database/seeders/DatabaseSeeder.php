<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InventoryEducationRecord;
use App\Models\InventoryEducationParty;
use App\Models\InventoryEducationCash;
use App\Models\InventoryEducationCrew;
use App\Models\InventoryEducationSupply;
use App\Models\InventoryEducationDiary;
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
                'name' => 'Velvetroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000364',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inventory-education.test'],
            [
                'name' => 'Hana Chen Velvetroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000003641',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@inventory-education.test'],
            [
                'name' => 'Kenji Wong Velvetroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000003642',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetroom',
            'legal_name' => 'Velvetroom Inventory Education',
            'tagline' => 'Inventory Education in Bangkok',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '464 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000364',
            'company_email' => 'hello@inventory-education.test',
            'whatsapp' => '6600000364',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'VELV-0364',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InventoryEducationRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Education record 1 · Hana Chen Velvetroom · Velvetroom'],
            [
                'sku_code' => 'Inventory Education record 1 · Hana Chen Velvetroom · Velvetroom',
                'bin_code' => 'Bangkok Bin 1',
                'reorder_at' => 6,
                'expiry_on' => '2026-12-14',
                'reference_code' => 'Bangkok Reference 1',
                'location_name' => 'Hana Chen Velvetroom'
            ]
        );
        InventoryEducationRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Education record 2 · Kenji Wong Velvetroom · Velvetroom'],
            [
                'sku_code' => 'Inventory Education record 2 · Kenji Wong Velvetroom · Velvetroom',
                'bin_code' => 'Bangkok Bin 2',
                'reorder_at' => 11,
                'expiry_on' => '2026-12-15',
                'reference_code' => 'Bangkok Reference 2',
                'location_name' => 'Kenji Wong Velvetroom'
            ]
        );
        InventoryEducationRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Education record 3 · Mei Chen Velvetroom · Velvetroom'],
            [
                'sku_code' => 'Inventory Education record 3 · Mei Chen Velvetroom · Velvetroom',
                'bin_code' => 'Bangkok Bin 3',
                'reorder_at' => 16,
                'expiry_on' => '2026-12-16',
                'reference_code' => 'Bangkok Reference 3',
                'location_name' => 'Mei Chen Velvetroom'
            ]
        );
        InventoryEducationRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Education record 4 · Sora Wong Velvetroom · Velvetroom'],
            [
                'sku_code' => 'Inventory Education record 4 · Sora Wong Velvetroom · Velvetroom',
                'bin_code' => 'Bangkok Bin 4',
                'reorder_at' => 21,
                'expiry_on' => '2026-12-17',
                'reference_code' => 'Bangkok Reference 4',
                'location_name' => 'Sora Wong Velvetroom'
            ]
        );
        InventoryEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Inventory Education party 1 · Minh Chen Velvetroom · Velvetroom'],
            [
                'learner_name' => 'Inventory Education party 1 · Minh Chen Velvetroom · Velvetroom',
                'guardian_name' => 'Minh Chen Velvetroom',
                'attendance_pct' => 6,
                'enrolled_on' => '2026-12-14',
                'handler_name' => 'Minh Chen Velvetroom',
                'window_end' => '2026-12-14 08:15:00'
            ]
        );
        InventoryEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Inventory Education party 2 · Aya Wong Velvetroom · Velvetroom'],
            [
                'learner_name' => 'Inventory Education party 2 · Aya Wong Velvetroom · Velvetroom',
                'guardian_name' => 'Aya Wong Velvetroom',
                'attendance_pct' => 11,
                'enrolled_on' => '2026-12-15',
                'handler_name' => 'Aya Wong Velvetroom',
                'window_end' => '2026-12-15 09:15:00'
            ]
        );
        InventoryEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Inventory Education party 3 · Wei Chen Velvetroom · Velvetroom'],
            [
                'learner_name' => 'Inventory Education party 3 · Wei Chen Velvetroom · Velvetroom',
                'guardian_name' => 'Wei Chen Velvetroom',
                'attendance_pct' => 16,
                'enrolled_on' => '2026-12-16',
                'handler_name' => 'Wei Chen Velvetroom',
                'window_end' => '2026-12-16 10:15:00'
            ]
        );
        InventoryEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Inventory Education party 4 · Haruto Wong Velvetroom · Velvetroom'],
            [
                'learner_name' => 'Inventory Education party 4 · Haruto Wong Velvetroom · Velvetroom',
                'guardian_name' => 'Haruto Wong Velvetroom',
                'attendance_pct' => 21,
                'enrolled_on' => '2026-12-17',
                'handler_name' => 'Haruto Wong Velvetroom',
                'window_end' => '2026-12-17 11:15:00'
            ]
        );
        InventoryEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Inventory Education cash 1 · Linh Chen Velvetroom · Velvetroom'],
            [
                'reference_code' => 'Inventory Education cash 1 · Linh Chen Velvetroom · Velvetroom',
                'chase_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'net_amount' => 2178.00,
                'paid_amount' => 2178.00,
                'money_state' => 'draft'
            ]
        );
        InventoryEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Inventory Education cash 2 · Jiwoo Wong Velvetroom · Velvetroom'],
            [
                'reference_code' => 'Inventory Education cash 2 · Jiwoo Wong Velvetroom · Velvetroom',
                'chase_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'net_amount' => 2202.00,
                'paid_amount' => 2202.00,
                'money_state' => 'sent'
            ]
        );
        InventoryEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Inventory Education cash 3 · An Chen Velvetroom · Velvetroom'],
            [
                'reference_code' => 'Inventory Education cash 3 · An Chen Velvetroom · Velvetroom',
                'chase_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'net_amount' => 2226.00,
                'paid_amount' => 2226.00,
                'money_state' => 'partial'
            ]
        );
        InventoryEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Inventory Education cash 4 · Riku Wong Velvetroom · Velvetroom'],
            [
                'reference_code' => 'Inventory Education cash 4 · Riku Wong Velvetroom · Velvetroom',
                'chase_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'net_amount' => 2250.00,
                'paid_amount' => 2250.00,
                'money_state' => 'paid'
            ]
        );
        InventoryEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Education crew 1 · Hana Chen Velvetroom · Velvetroom'],
            [
                'phone_no' => 'Inventory Education crew 1 · Hana Chen Velvetroom · Velvetroom',
                'station_name' => 'Hana Chen Velvetroom',
                'skill_name' => 'Hana Chen Velvetroom',
                'crew_note' => 'Inventory Education crew 1 · Hana Chen Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2189.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'emergency_name' => 'Hana Chen Velvetroom',
                'hourly_rate' => 2189.00
            ]
        );
        InventoryEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Education crew 2 · Kenji Wong Velvetroom · Velvetroom'],
            [
                'phone_no' => 'Inventory Education crew 2 · Kenji Wong Velvetroom · Velvetroom',
                'station_name' => 'Kenji Wong Velvetroom',
                'skill_name' => 'Kenji Wong Velvetroom',
                'crew_note' => 'Inventory Education crew 2 · Kenji Wong Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2213.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'emergency_name' => 'Kenji Wong Velvetroom',
                'hourly_rate' => 2213.00
            ]
        );
        InventoryEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Education crew 3 · Mei Chen Velvetroom · Velvetroom'],
            [
                'phone_no' => 'Inventory Education crew 3 · Mei Chen Velvetroom · Velvetroom',
                'station_name' => 'Mei Chen Velvetroom',
                'skill_name' => 'Mei Chen Velvetroom',
                'crew_note' => 'Inventory Education crew 3 · Mei Chen Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2237.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'emergency_name' => 'Mei Chen Velvetroom',
                'hourly_rate' => 2237.00
            ]
        );
        InventoryEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Education crew 4 · Sora Wong Velvetroom · Velvetroom'],
            [
                'phone_no' => 'Inventory Education crew 4 · Sora Wong Velvetroom · Velvetroom',
                'station_name' => 'Sora Wong Velvetroom',
                'skill_name' => 'Sora Wong Velvetroom',
                'crew_note' => 'Inventory Education crew 4 · Sora Wong Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2261.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'emergency_name' => 'Sora Wong Velvetroom',
                'hourly_rate' => 2261.00
            ]
        );
        InventoryEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Inventory Education supply 1 · Minh Chen Velvetroom · Velvetroom'],
            [
                'tax_number' => 'Inventory Education supply 1 · Minh Chen Velvetroom · Velvetroom',
                'currency_code' => 'Bangkok Currency 1',
                'pack_qty' => 6,
                'lead_days' => 6,
                'next_delivery' => '2026-12-14',
                'contract_until' => '2026-12-14'
            ]
        );
        InventoryEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Inventory Education supply 2 · Aya Wong Velvetroom · Velvetroom'],
            [
                'tax_number' => 'Inventory Education supply 2 · Aya Wong Velvetroom · Velvetroom',
                'currency_code' => 'Bangkok Currency 2',
                'pack_qty' => 11,
                'lead_days' => 11,
                'next_delivery' => '2026-12-15',
                'contract_until' => '2026-12-15'
            ]
        );
        InventoryEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Inventory Education supply 3 · Wei Chen Velvetroom · Velvetroom'],
            [
                'tax_number' => 'Inventory Education supply 3 · Wei Chen Velvetroom · Velvetroom',
                'currency_code' => 'Bangkok Currency 3',
                'pack_qty' => 16,
                'lead_days' => 16,
                'next_delivery' => '2026-12-16',
                'contract_until' => '2026-12-16'
            ]
        );
        InventoryEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Inventory Education supply 4 · Haruto Wong Velvetroom · Velvetroom'],
            [
                'tax_number' => 'Inventory Education supply 4 · Haruto Wong Velvetroom · Velvetroom',
                'currency_code' => 'Bangkok Currency 4',
                'pack_qty' => 21,
                'lead_days' => 21,
                'next_delivery' => '2026-12-17',
                'contract_until' => '2026-12-17'
            ]
        );
        InventoryEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Inventory Education diary 1 · Linh Chen Velvetroom · Velvetroom'],
            [
                'owner_name' => 'Inventory Education diary 1 · Linh Chen Velvetroom · Velvetroom',
                'follow_up_on' => '2026-12-14',
                'attachment_ref' => 'Bangkok File reference 1',
                'public_flag' => true,
                'next_step' => 'Bangkok Next step 1',
                'diary_note' => 'Inventory Education diary 1 · Linh Chen Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2211.00 THB. It belongs on the Diary · Velvetroom book and is not reused by another application.'
            ]
        );
        InventoryEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Inventory Education diary 2 · Jiwoo Wong Velvetroom · Velvetroom'],
            [
                'owner_name' => 'Inventory Education diary 2 · Jiwoo Wong Velvetroom · Velvetroom',
                'follow_up_on' => '2026-12-15',
                'attachment_ref' => 'Bangkok File reference 2',
                'public_flag' => false,
                'next_step' => 'Bangkok Next step 2',
                'diary_note' => 'Inventory Education diary 2 · Jiwoo Wong Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2235.00 THB. It belongs on the Diary · Velvetroom book and is not reused by another application.'
            ]
        );
        InventoryEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Inventory Education diary 3 · An Chen Velvetroom · Velvetroom'],
            [
                'owner_name' => 'Inventory Education diary 3 · An Chen Velvetroom · Velvetroom',
                'follow_up_on' => '2026-12-16',
                'attachment_ref' => 'Bangkok File reference 3',
                'public_flag' => true,
                'next_step' => 'Bangkok Next step 3',
                'diary_note' => 'Inventory Education diary 3 · An Chen Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2259.00 THB. It belongs on the Diary · Velvetroom book and is not reused by another application.'
            ]
        );
        InventoryEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Inventory Education diary 4 · Riku Wong Velvetroom · Velvetroom'],
            [
                'owner_name' => 'Inventory Education diary 4 · Riku Wong Velvetroom · Velvetroom',
                'follow_up_on' => '2026-12-17',
                'attachment_ref' => 'Bangkok File reference 4',
                'public_flag' => false,
                'next_step' => 'Bangkok Next step 4',
                'diary_note' => 'Inventory Education diary 4 · Riku Wong Velvetroom · Velvetroom is a education row for Velvetroom in Bangkok, Thailand. The amount on this row is 2283.00 THB. It belongs on the Diary · Velvetroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'inventory-education-open'],
            [
                'title' => 'How Velvetroom opens Inventory Education',
                'excerpt' => 'Inventory Education at Velvetroom is how a Bangkok campus opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Velvetroom in Bangkok runs Inventory Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'inventory-education-monday'],
            [
                'title' => 'Inventory Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Inventory Education, then Money · Velvetroom, then Diary · Velvetroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
