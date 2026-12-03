<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MachineMaintenanceLogRecord;
use App\Models\MachineMaintenanceLogParty;
use App\Models\MachineMaintenanceLogCash;
use App\Models\MachineMaintenanceLogCrew;
use App\Models\MachineMaintenanceLogSupply;
use App\Models\MachineMaintenanceLogDiary;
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
                'name' => 'Brighthouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000156',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@machine-maintenance-log.test'],
            [
                'name' => 'Elena Rossi Brighthouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000001561',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@machine-maintenance-log.test'],
            [
                'name' => 'Jonas Berg Brighthouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000001562',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brighthouse',
            'legal_name' => 'Brighthouse Machine Maintenance Log',
            'tagline' => 'Machine Maintenance Log in Lisbon',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '256 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000156',
            'company_email' => 'hello@machine-maintenance-log.test',
            'whatsapp' => '35100000156',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'BRIG-0156',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MachineMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Machine Maintenance Log record 1 · Elena Rossi Brighthouse · Brighthouse'],
            [
                'asset_code' => 'Machine Maintenance Log record 1 · Elena Rossi Brighthouse · Brighthouse',
                'fault_title' => 'Lisbon Fault 1',
                'reported_on' => '2026-12-22',
                'batch_code' => 'Lisbon Batch 1',
                'released' => true,
                'handler_name' => 'Elena Rossi Brighthouse'
            ]
        );
        MachineMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Machine Maintenance Log record 2 · Jonas Berg Brighthouse · Brighthouse'],
            [
                'asset_code' => 'Machine Maintenance Log record 2 · Jonas Berg Brighthouse · Brighthouse',
                'fault_title' => 'Lisbon Fault 2',
                'reported_on' => '2026-12-23',
                'batch_code' => 'Lisbon Batch 2',
                'released' => false,
                'handler_name' => 'Jonas Berg Brighthouse'
            ]
        );
        MachineMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Machine Maintenance Log record 3 · Ines Rossi Brighthouse · Brighthouse'],
            [
                'asset_code' => 'Machine Maintenance Log record 3 · Ines Rossi Brighthouse · Brighthouse',
                'fault_title' => 'Lisbon Fault 3',
                'reported_on' => '2026-12-24',
                'batch_code' => 'Lisbon Batch 3',
                'released' => true,
                'handler_name' => 'Ines Rossi Brighthouse'
            ]
        );
        MachineMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Machine Maintenance Log record 4 · Hugo Berg Brighthouse · Brighthouse'],
            [
                'asset_code' => 'Machine Maintenance Log record 4 · Hugo Berg Brighthouse · Brighthouse',
                'fault_title' => 'Lisbon Fault 4',
                'reported_on' => '2026-12-25',
                'batch_code' => 'Lisbon Batch 4',
                'released' => false,
                'handler_name' => 'Hugo Berg Brighthouse'
            ]
        );
        MachineMaintenanceLogParty::query()->updateOrCreate(
            ['account_name' => 'Machine Maintenance Log party 1 · Greta Rossi Brighthouse · Brighthouse'],
            [
                'account_name' => 'Machine Maintenance Log party 1 · Greta Rossi Brighthouse · Brighthouse',
                'contact_name' => 'Greta Rossi Brighthouse',
                'city_name' => 'Greta Rossi Brighthouse',
                'since_on' => '2026-12-22',
                'balance_due' => 3015.00,
                'renewal_on' => '2026-12-22'
            ]
        );
        MachineMaintenanceLogParty::query()->updateOrCreate(
            ['account_name' => 'Machine Maintenance Log party 2 · Luca Berg Brighthouse · Brighthouse'],
            [
                'account_name' => 'Machine Maintenance Log party 2 · Luca Berg Brighthouse · Brighthouse',
                'contact_name' => 'Luca Berg Brighthouse',
                'city_name' => 'Luca Berg Brighthouse',
                'since_on' => '2026-12-23',
                'balance_due' => 3039.00,
                'renewal_on' => '2026-12-23'
            ]
        );
        MachineMaintenanceLogParty::query()->updateOrCreate(
            ['account_name' => 'Machine Maintenance Log party 3 · Freya Rossi Brighthouse · Brighthouse'],
            [
                'account_name' => 'Machine Maintenance Log party 3 · Freya Rossi Brighthouse · Brighthouse',
                'contact_name' => 'Freya Rossi Brighthouse',
                'city_name' => 'Freya Rossi Brighthouse',
                'since_on' => '2026-12-24',
                'balance_due' => 3063.00,
                'renewal_on' => '2026-12-24'
            ]
        );
        MachineMaintenanceLogParty::query()->updateOrCreate(
            ['account_name' => 'Machine Maintenance Log party 4 · Mateo Berg Brighthouse · Brighthouse'],
            [
                'account_name' => 'Machine Maintenance Log party 4 · Mateo Berg Brighthouse · Brighthouse',
                'contact_name' => 'Mateo Berg Brighthouse',
                'city_name' => 'Mateo Berg Brighthouse',
                'since_on' => '2026-12-25',
                'balance_due' => 3087.00,
                'renewal_on' => '2026-12-25'
            ]
        );
        MachineMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Machine Maintenance Log cash 1 · Clara Rossi Brighthouse · Brighthouse'],
            [
                'money_title' => 'Machine Maintenance Log cash 1 · Clara Rossi Brighthouse · Brighthouse',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-22',
                'currency_code' => 'Lisbon Currency 1',
                'approved_flag' => true
            ]
        );
        MachineMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Machine Maintenance Log cash 2 · Soren Berg Brighthouse · Brighthouse'],
            [
                'money_title' => 'Machine Maintenance Log cash 2 · Soren Berg Brighthouse · Brighthouse',
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-23',
                'currency_code' => 'Lisbon Currency 2',
                'approved_flag' => false
            ]
        );
        MachineMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Machine Maintenance Log cash 3 · Petra Rossi Brighthouse · Brighthouse'],
            [
                'money_title' => 'Machine Maintenance Log cash 3 · Petra Rossi Brighthouse · Brighthouse',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-24',
                'currency_code' => 'Lisbon Currency 3',
                'approved_flag' => true
            ]
        );
        MachineMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Machine Maintenance Log cash 4 · Nolan Berg Brighthouse · Brighthouse'],
            [
                'money_title' => 'Machine Maintenance Log cash 4 · Nolan Berg Brighthouse · Brighthouse',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-25',
                'currency_code' => 'Lisbon Currency 4',
                'approved_flag' => false
            ]
        );
        MachineMaintenanceLogCrew::query()->updateOrCreate(
            ['role_title' => 'Machine Maintenance Log crew 1 · Elena Rossi Brighthouse · Brighthouse'],
            [
                'role_title' => 'Machine Maintenance Log crew 1 · Elena Rossi Brighthouse · Brighthouse',
                'shift_name' => 'open',
                'hourly_rate' => 3037.00,
                'phone_no' => 'Lisbon Phone 1',
                'active_crew' => true,
                'emergency_name' => 'Elena Rossi Brighthouse'
            ]
        );
        MachineMaintenanceLogCrew::query()->updateOrCreate(
            ['role_title' => 'Machine Maintenance Log crew 2 · Jonas Berg Brighthouse · Brighthouse'],
            [
                'role_title' => 'Machine Maintenance Log crew 2 · Jonas Berg Brighthouse · Brighthouse',
                'shift_name' => 'mid',
                'hourly_rate' => 3061.00,
                'phone_no' => 'Lisbon Phone 2',
                'active_crew' => false,
                'emergency_name' => 'Jonas Berg Brighthouse'
            ]
        );
        MachineMaintenanceLogCrew::query()->updateOrCreate(
            ['role_title' => 'Machine Maintenance Log crew 3 · Ines Rossi Brighthouse · Brighthouse'],
            [
                'role_title' => 'Machine Maintenance Log crew 3 · Ines Rossi Brighthouse · Brighthouse',
                'shift_name' => 'close',
                'hourly_rate' => 3085.00,
                'phone_no' => 'Lisbon Phone 3',
                'active_crew' => true,
                'emergency_name' => 'Ines Rossi Brighthouse'
            ]
        );
        MachineMaintenanceLogCrew::query()->updateOrCreate(
            ['role_title' => 'Machine Maintenance Log crew 4 · Hugo Berg Brighthouse · Brighthouse'],
            [
                'role_title' => 'Machine Maintenance Log crew 4 · Hugo Berg Brighthouse · Brighthouse',
                'shift_name' => 'night',
                'hourly_rate' => 3109.00,
                'phone_no' => 'Lisbon Phone 4',
                'active_crew' => false,
                'emergency_name' => 'Hugo Berg Brighthouse'
            ]
        );
        MachineMaintenanceLogSupply::query()->updateOrCreate(
            ['item_name' => 'Machine Maintenance Log supply 1 · Greta Rossi Brighthouse · Brighthouse'],
            [
                'item_name' => 'Machine Maintenance Log supply 1 · Greta Rossi Brighthouse · Brighthouse',
                'sku_code' => 'Lisbon Supplier SKU 1',
                'pack_qty' => 68,
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Lisbon Tax number 1'
            ]
        );
        MachineMaintenanceLogSupply::query()->updateOrCreate(
            ['item_name' => 'Machine Maintenance Log supply 2 · Luca Berg Brighthouse · Brighthouse'],
            [
                'item_name' => 'Machine Maintenance Log supply 2 · Luca Berg Brighthouse · Brighthouse',
                'sku_code' => 'Lisbon Supplier SKU 2',
                'pack_qty' => 73,
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Lisbon Tax number 2'
            ]
        );
        MachineMaintenanceLogSupply::query()->updateOrCreate(
            ['item_name' => 'Machine Maintenance Log supply 3 · Freya Rossi Brighthouse · Brighthouse'],
            [
                'item_name' => 'Machine Maintenance Log supply 3 · Freya Rossi Brighthouse · Brighthouse',
                'sku_code' => 'Lisbon Supplier SKU 3',
                'pack_qty' => 78,
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Lisbon Tax number 3'
            ]
        );
        MachineMaintenanceLogSupply::query()->updateOrCreate(
            ['item_name' => 'Machine Maintenance Log supply 4 · Mateo Berg Brighthouse · Brighthouse'],
            [
                'item_name' => 'Machine Maintenance Log supply 4 · Mateo Berg Brighthouse · Brighthouse',
                'sku_code' => 'Lisbon Supplier SKU 4',
                'pack_qty' => 83,
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Lisbon Tax number 4'
            ]
        );
        MachineMaintenanceLogDiary::query()->updateOrCreate(
            ['location_name' => 'Machine Maintenance Log diary 1 · Clara Rossi Brighthouse · Brighthouse'],
            [
                'location_name' => 'Machine Maintenance Log diary 1 · Clara Rossi Brighthouse · Brighthouse',
                'closed_flag' => true,
                'attachment_ref' => 'Lisbon File reference 1',
                'cost_impact' => 3059.00,
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 08:15:00'
            ]
        );
        MachineMaintenanceLogDiary::query()->updateOrCreate(
            ['location_name' => 'Machine Maintenance Log diary 2 · Soren Berg Brighthouse · Brighthouse'],
            [
                'location_name' => 'Machine Maintenance Log diary 2 · Soren Berg Brighthouse · Brighthouse',
                'closed_flag' => false,
                'attachment_ref' => 'Lisbon File reference 2',
                'cost_impact' => 3083.00,
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 09:15:00'
            ]
        );
        MachineMaintenanceLogDiary::query()->updateOrCreate(
            ['location_name' => 'Machine Maintenance Log diary 3 · Petra Rossi Brighthouse · Brighthouse'],
            [
                'location_name' => 'Machine Maintenance Log diary 3 · Petra Rossi Brighthouse · Brighthouse',
                'closed_flag' => true,
                'attachment_ref' => 'Lisbon File reference 3',
                'cost_impact' => 3107.00,
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 10:15:00'
            ]
        );
        MachineMaintenanceLogDiary::query()->updateOrCreate(
            ['location_name' => 'Machine Maintenance Log diary 4 · Nolan Berg Brighthouse · Brighthouse'],
            [
                'location_name' => 'Machine Maintenance Log diary 4 · Nolan Berg Brighthouse · Brighthouse',
                'closed_flag' => false,
                'attachment_ref' => 'Lisbon File reference 4',
                'cost_impact' => 3131.00,
                'happened_on' => '2026-12-25',
                'happened_at' => '2026-12-25 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'machine-maintenance-log-open'],
            [
                'title' => 'How Brighthouse opens Machine Maintenance Log',
                'excerpt' => 'Machine Maintenance Log at Brighthouse is how a Lisbon plant opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Brighthouse in Lisbon runs Machine Maintenance Log from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'machine-maintenance-log-monday'],
            [
                'title' => 'Machine Maintenance Log Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Machine Maintenance Log, then Money · Brighthouse, then Diary · Brighthouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
