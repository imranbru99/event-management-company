<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EventManagementCompanyRecord;
use App\Models\EventManagementCompanyParty;
use App\Models\EventManagementCompanyCash;
use App\Models\EventManagementCompanyCrew;
use App\Models\EventManagementCompanySupply;
use App\Models\EventManagementCompanyDiary;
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
                'name' => 'Ridgedock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000844',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@event-management-company.test'],
            [
                'name' => 'Elena Moreau Ridgedock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000008441',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@event-management-company.test'],
            [
                'name' => 'Jonas Costa Ridgedock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000008442',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgedock',
            'legal_name' => 'Ridgedock Event Management Company',
            'tagline' => 'Event Management Company in Paris',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '944 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000844',
            'company_email' => 'hello@event-management-company.test',
            'whatsapp' => '3300000844',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'RIDG-0844',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EventManagementCompanyRecord::query()->updateOrCreate(
            ['job_title' => 'Event Management Company record 1 · Elena Moreau Ridgedock · Ridgedock'],
            [
                'job_title' => 'Event Management Company record 1 · Elena Moreau Ridgedock · Ridgedock',
                'booked_for' => '2026-12-08 08:15:00',
                'qty_done' => 36,
                'window_start' => '2026-12-08 08:15:00',
                'condition_note' => 'Event Management Company record 1 · Elena Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1676.00 EUR. It belongs on the Event Management Company book and is not reused by another application.',
                'renewal_on' => '2026-12-08'
            ]
        );
        EventManagementCompanyRecord::query()->updateOrCreate(
            ['job_title' => 'Event Management Company record 2 · Jonas Costa Ridgedock · Ridgedock'],
            [
                'job_title' => 'Event Management Company record 2 · Jonas Costa Ridgedock · Ridgedock',
                'booked_for' => '2026-12-09 09:15:00',
                'qty_done' => 41,
                'window_start' => '2026-12-09 09:15:00',
                'condition_note' => 'Event Management Company record 2 · Jonas Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1700.00 EUR. It belongs on the Event Management Company book and is not reused by another application.',
                'renewal_on' => '2026-12-09'
            ]
        );
        EventManagementCompanyRecord::query()->updateOrCreate(
            ['job_title' => 'Event Management Company record 3 · Ines Moreau Ridgedock · Ridgedock'],
            [
                'job_title' => 'Event Management Company record 3 · Ines Moreau Ridgedock · Ridgedock',
                'booked_for' => '2026-12-10 10:15:00',
                'qty_done' => 46,
                'window_start' => '2026-12-10 10:15:00',
                'condition_note' => 'Event Management Company record 3 · Ines Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1724.00 EUR. It belongs on the Event Management Company book and is not reused by another application.',
                'renewal_on' => '2026-12-10'
            ]
        );
        EventManagementCompanyRecord::query()->updateOrCreate(
            ['job_title' => 'Event Management Company record 4 · Hugo Costa Ridgedock · Ridgedock'],
            [
                'job_title' => 'Event Management Company record 4 · Hugo Costa Ridgedock · Ridgedock',
                'booked_for' => '2026-12-11 11:15:00',
                'qty_done' => 51,
                'window_start' => '2026-12-11 11:15:00',
                'condition_note' => 'Event Management Company record 4 · Hugo Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1748.00 EUR. It belongs on the Event Management Company book and is not reused by another application.',
                'renewal_on' => '2026-12-11'
            ]
        );
        EventManagementCompanyParty::query()->updateOrCreate(
            ['account_name' => 'Event Management Company party 1 · Greta Moreau Ridgedock · Ridgedock'],
            [
                'account_name' => 'Event Management Company party 1 · Greta Moreau Ridgedock · Ridgedock',
                'contact_name' => 'Greta Moreau Ridgedock',
                'money_amount' => 1687.00,
                'handler_name' => 'Greta Moreau Ridgedock',
                'window_start' => '2026-12-08 08:15:00',
                'source_name' => 'Greta Moreau Ridgedock'
            ]
        );
        EventManagementCompanyParty::query()->updateOrCreate(
            ['account_name' => 'Event Management Company party 2 · Luca Costa Ridgedock · Ridgedock'],
            [
                'account_name' => 'Event Management Company party 2 · Luca Costa Ridgedock · Ridgedock',
                'contact_name' => 'Luca Costa Ridgedock',
                'money_amount' => 1711.00,
                'handler_name' => 'Luca Costa Ridgedock',
                'window_start' => '2026-12-09 09:15:00',
                'source_name' => 'Luca Costa Ridgedock'
            ]
        );
        EventManagementCompanyParty::query()->updateOrCreate(
            ['account_name' => 'Event Management Company party 3 · Freya Moreau Ridgedock · Ridgedock'],
            [
                'account_name' => 'Event Management Company party 3 · Freya Moreau Ridgedock · Ridgedock',
                'contact_name' => 'Freya Moreau Ridgedock',
                'money_amount' => 1735.00,
                'handler_name' => 'Freya Moreau Ridgedock',
                'window_start' => '2026-12-10 10:15:00',
                'source_name' => 'Freya Moreau Ridgedock'
            ]
        );
        EventManagementCompanyParty::query()->updateOrCreate(
            ['account_name' => 'Event Management Company party 4 · Mateo Costa Ridgedock · Ridgedock'],
            [
                'account_name' => 'Event Management Company party 4 · Mateo Costa Ridgedock · Ridgedock',
                'contact_name' => 'Mateo Costa Ridgedock',
                'money_amount' => 1759.00,
                'handler_name' => 'Mateo Costa Ridgedock',
                'window_start' => '2026-12-11 11:15:00',
                'source_name' => 'Mateo Costa Ridgedock'
            ]
        );
        EventManagementCompanyCash::query()->updateOrCreate(
            ['currency_code' => 'Event Management Company cash 1 · Clara Moreau Ridgedock · Ridgedock'],
            [
                'currency_code' => 'Event Management Company cash 1 · Clara Moreau Ridgedock · Ridgedock',
                'approved_flag' => true,
                'money_note' => 'Event Management Company cash 1 · Clara Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1698.00 EUR. It belongs on the Money · Ridgedock book and is not reused by another application.',
                'due_on' => '2026-12-08',
                'net_amount' => 1698.00,
                'money_state' => 'draft'
            ]
        );
        EventManagementCompanyCash::query()->updateOrCreate(
            ['currency_code' => 'Event Management Company cash 2 · Soren Costa Ridgedock · Ridgedock'],
            [
                'currency_code' => 'Event Management Company cash 2 · Soren Costa Ridgedock · Ridgedock',
                'approved_flag' => false,
                'money_note' => 'Event Management Company cash 2 · Soren Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1722.00 EUR. It belongs on the Money · Ridgedock book and is not reused by another application.',
                'due_on' => '2026-12-09',
                'net_amount' => 1722.00,
                'money_state' => 'sent'
            ]
        );
        EventManagementCompanyCash::query()->updateOrCreate(
            ['currency_code' => 'Event Management Company cash 3 · Petra Moreau Ridgedock · Ridgedock'],
            [
                'currency_code' => 'Event Management Company cash 3 · Petra Moreau Ridgedock · Ridgedock',
                'approved_flag' => true,
                'money_note' => 'Event Management Company cash 3 · Petra Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1746.00 EUR. It belongs on the Money · Ridgedock book and is not reused by another application.',
                'due_on' => '2026-12-10',
                'net_amount' => 1746.00,
                'money_state' => 'partial'
            ]
        );
        EventManagementCompanyCash::query()->updateOrCreate(
            ['currency_code' => 'Event Management Company cash 4 · Nolan Costa Ridgedock · Ridgedock'],
            [
                'currency_code' => 'Event Management Company cash 4 · Nolan Costa Ridgedock · Ridgedock',
                'approved_flag' => false,
                'money_note' => 'Event Management Company cash 4 · Nolan Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1770.00 EUR. It belongs on the Money · Ridgedock book and is not reused by another application.',
                'due_on' => '2026-12-11',
                'net_amount' => 1770.00,
                'money_state' => 'paid'
            ]
        );
        EventManagementCompanyCrew::query()->updateOrCreate(
            ['station_name' => 'Event Management Company crew 1 · Elena Moreau Ridgedock · Ridgedock'],
            [
                'station_name' => 'Event Management Company crew 1 · Elena Moreau Ridgedock · Ridgedock',
                'review_on' => '2026-12-08',
                'language_name' => 'Elena Moreau Ridgedock',
                'hourly_rate' => 1709.00,
                'hired_on' => '2026-12-08',
                'active_crew' => true
            ]
        );
        EventManagementCompanyCrew::query()->updateOrCreate(
            ['station_name' => 'Event Management Company crew 2 · Jonas Costa Ridgedock · Ridgedock'],
            [
                'station_name' => 'Event Management Company crew 2 · Jonas Costa Ridgedock · Ridgedock',
                'review_on' => '2026-12-09',
                'language_name' => 'Jonas Costa Ridgedock',
                'hourly_rate' => 1733.00,
                'hired_on' => '2026-12-09',
                'active_crew' => false
            ]
        );
        EventManagementCompanyCrew::query()->updateOrCreate(
            ['station_name' => 'Event Management Company crew 3 · Ines Moreau Ridgedock · Ridgedock'],
            [
                'station_name' => 'Event Management Company crew 3 · Ines Moreau Ridgedock · Ridgedock',
                'review_on' => '2026-12-10',
                'language_name' => 'Ines Moreau Ridgedock',
                'hourly_rate' => 1757.00,
                'hired_on' => '2026-12-10',
                'active_crew' => true
            ]
        );
        EventManagementCompanyCrew::query()->updateOrCreate(
            ['station_name' => 'Event Management Company crew 4 · Hugo Costa Ridgedock · Ridgedock'],
            [
                'station_name' => 'Event Management Company crew 4 · Hugo Costa Ridgedock · Ridgedock',
                'review_on' => '2026-12-11',
                'language_name' => 'Hugo Costa Ridgedock',
                'hourly_rate' => 1781.00,
                'hired_on' => '2026-12-11',
                'active_crew' => false
            ]
        );
        EventManagementCompanySupply::query()->updateOrCreate(
            ['contact_name' => 'Event Management Company supply 1 · Greta Moreau Ridgedock · Ridgedock'],
            [
                'contact_name' => 'Event Management Company supply 1 · Greta Moreau Ridgedock · Ridgedock',
                'warehouse_name' => 'Greta Moreau Ridgedock',
                'supply_note' => 'Event Management Company supply 1 · Greta Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1720.00 EUR. It belongs on the Suppliers · Event Management Company book and is not reused by another application.',
                'pack_qty' => 36,
                'next_delivery' => '2026-12-08',
                'preferred' => true
            ]
        );
        EventManagementCompanySupply::query()->updateOrCreate(
            ['contact_name' => 'Event Management Company supply 2 · Luca Costa Ridgedock · Ridgedock'],
            [
                'contact_name' => 'Event Management Company supply 2 · Luca Costa Ridgedock · Ridgedock',
                'warehouse_name' => 'Luca Costa Ridgedock',
                'supply_note' => 'Event Management Company supply 2 · Luca Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1744.00 EUR. It belongs on the Suppliers · Event Management Company book and is not reused by another application.',
                'pack_qty' => 41,
                'next_delivery' => '2026-12-09',
                'preferred' => false
            ]
        );
        EventManagementCompanySupply::query()->updateOrCreate(
            ['contact_name' => 'Event Management Company supply 3 · Freya Moreau Ridgedock · Ridgedock'],
            [
                'contact_name' => 'Event Management Company supply 3 · Freya Moreau Ridgedock · Ridgedock',
                'warehouse_name' => 'Freya Moreau Ridgedock',
                'supply_note' => 'Event Management Company supply 3 · Freya Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1768.00 EUR. It belongs on the Suppliers · Event Management Company book and is not reused by another application.',
                'pack_qty' => 46,
                'next_delivery' => '2026-12-10',
                'preferred' => true
            ]
        );
        EventManagementCompanySupply::query()->updateOrCreate(
            ['contact_name' => 'Event Management Company supply 4 · Mateo Costa Ridgedock · Ridgedock'],
            [
                'contact_name' => 'Event Management Company supply 4 · Mateo Costa Ridgedock · Ridgedock',
                'warehouse_name' => 'Mateo Costa Ridgedock',
                'supply_note' => 'Event Management Company supply 4 · Mateo Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1792.00 EUR. It belongs on the Suppliers · Event Management Company book and is not reused by another application.',
                'pack_qty' => 51,
                'next_delivery' => '2026-12-11',
                'preferred' => false
            ]
        );
        EventManagementCompanyDiary::query()->updateOrCreate(
            ['owner_name' => 'Event Management Company diary 1 · Clara Moreau Ridgedock · Ridgedock'],
            [
                'owner_name' => 'Event Management Company diary 1 · Clara Moreau Ridgedock · Ridgedock',
                'entry_body' => 'Event Management Company diary 1 · Clara Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1731.00 EUR. It belongs on the Diary · Ridgedock book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Paris File reference 1',
                'cost_impact' => 1731.00,
                'next_step' => 'Paris Next step 1'
            ]
        );
        EventManagementCompanyDiary::query()->updateOrCreate(
            ['owner_name' => 'Event Management Company diary 2 · Soren Costa Ridgedock · Ridgedock'],
            [
                'owner_name' => 'Event Management Company diary 2 · Soren Costa Ridgedock · Ridgedock',
                'entry_body' => 'Event Management Company diary 2 · Soren Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1755.00 EUR. It belongs on the Diary · Ridgedock book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Paris File reference 2',
                'cost_impact' => 1755.00,
                'next_step' => 'Paris Next step 2'
            ]
        );
        EventManagementCompanyDiary::query()->updateOrCreate(
            ['owner_name' => 'Event Management Company diary 3 · Petra Moreau Ridgedock · Ridgedock'],
            [
                'owner_name' => 'Event Management Company diary 3 · Petra Moreau Ridgedock · Ridgedock',
                'entry_body' => 'Event Management Company diary 3 · Petra Moreau Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1779.00 EUR. It belongs on the Diary · Ridgedock book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Paris File reference 3',
                'cost_impact' => 1779.00,
                'next_step' => 'Paris Next step 3'
            ]
        );
        EventManagementCompanyDiary::query()->updateOrCreate(
            ['owner_name' => 'Event Management Company diary 4 · Nolan Costa Ridgedock · Ridgedock'],
            [
                'owner_name' => 'Event Management Company diary 4 · Nolan Costa Ridgedock · Ridgedock',
                'entry_body' => 'Event Management Company diary 4 · Nolan Costa Ridgedock · Ridgedock is a local business row for Ridgedock in Paris, France. The amount on this row is 1803.00 EUR. It belongs on the Diary · Ridgedock book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Paris File reference 4',
                'cost_impact' => 1803.00,
                'next_step' => 'Paris Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'event-management-company-open'],
            [
                'title' => 'How Ridgedock opens Event Management Company',
                'excerpt' => 'Event Management Company at Ridgedock is how a Paris desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Ridgedock in Paris runs Event Management Company from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'event-management-company-monday'],
            [
                'title' => 'Event Management Company Monday checklist',
                'category' => 'local business',
                'body' => 'Open Event Management Company, then Money · Ridgedock, then Diary · Ridgedock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
