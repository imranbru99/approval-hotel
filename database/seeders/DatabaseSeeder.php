<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ApprovalHotelRecord;
use App\Models\ApprovalHotelParty;
use App\Models\ApprovalHotelCash;
use App\Models\ApprovalHotelCrew;
use App\Models\ApprovalHotelSupply;
use App\Models\ApprovalHotelDiary;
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
                'name' => 'Crownmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000579',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@approval-hotel.test'],
            [
                'name' => 'Omar Aziz Crownmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000005791',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@approval-hotel.test'],
            [
                'name' => 'Layla Hassan Crownmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000005792',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownmill',
            'legal_name' => 'Crownmill Approval Hotel',
            'tagline' => 'Approval Hotel in Doha',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '679 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000579',
            'company_email' => 'hello@approval-hotel.test',
            'whatsapp' => '97400000579',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'CROW-0579',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ApprovalHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Approval Hotel record 1 · Omar Aziz Crownmill · Crownmill'],
            [
                'folio_no' => 'Approval Hotel record 1 · Omar Aziz Crownmill · Crownmill',
                'room_code' => 'Doha Room 1',
                'checked_in' => true,
                'channel_name' => 'Omar Aziz Crownmill',
                'window_start' => '2026-12-13 08:15:00',
                'window_end' => '2026-12-13 08:15:00'
            ]
        );
        ApprovalHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Approval Hotel record 2 · Layla Hassan Crownmill · Crownmill'],
            [
                'folio_no' => 'Approval Hotel record 2 · Layla Hassan Crownmill · Crownmill',
                'room_code' => 'Doha Room 2',
                'checked_in' => false,
                'channel_name' => 'Layla Hassan Crownmill',
                'window_start' => '2026-12-14 09:15:00',
                'window_end' => '2026-12-14 09:15:00'
            ]
        );
        ApprovalHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Approval Hotel record 3 · Hassan Aziz Crownmill · Crownmill'],
            [
                'folio_no' => 'Approval Hotel record 3 · Hassan Aziz Crownmill · Crownmill',
                'room_code' => 'Doha Room 3',
                'checked_in' => true,
                'channel_name' => 'Hassan Aziz Crownmill',
                'window_start' => '2026-12-15 10:15:00',
                'window_end' => '2026-12-15 10:15:00'
            ]
        );
        ApprovalHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Approval Hotel record 4 · Yara Hassan Crownmill · Crownmill'],
            [
                'folio_no' => 'Approval Hotel record 4 · Yara Hassan Crownmill · Crownmill',
                'room_code' => 'Doha Room 4',
                'checked_in' => false,
                'channel_name' => 'Yara Hassan Crownmill',
                'window_start' => '2026-12-16 11:15:00',
                'window_end' => '2026-12-16 11:15:00'
            ]
        );
        ApprovalHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Hotel party 1 · Karim Aziz Crownmill · Crownmill'],
            [
                'guest_name' => 'Approval Hotel party 1 · Karim Aziz Crownmill · Crownmill',
                'folio_no' => 'Doha Folio 1',
                'nights' => 41,
                'priority_band' => 'low',
                'condition_note' => 'Approval Hotel party 1 · Karim Aziz Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1452.00 QAR. It belongs on the Accounts · Approval Hotel book and is not reused by another application.',
                'sequence_no' => 41
            ]
        );
        ApprovalHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Hotel party 2 · Hiba Hassan Crownmill · Crownmill'],
            [
                'guest_name' => 'Approval Hotel party 2 · Hiba Hassan Crownmill · Crownmill',
                'folio_no' => 'Doha Folio 2',
                'nights' => 46,
                'priority_band' => 'normal',
                'condition_note' => 'Approval Hotel party 2 · Hiba Hassan Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1476.00 QAR. It belongs on the Accounts · Approval Hotel book and is not reused by another application.',
                'sequence_no' => 46
            ]
        );
        ApprovalHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Hotel party 3 · Samir Aziz Crownmill · Crownmill'],
            [
                'guest_name' => 'Approval Hotel party 3 · Samir Aziz Crownmill · Crownmill',
                'folio_no' => 'Doha Folio 3',
                'nights' => 51,
                'priority_band' => 'high',
                'condition_note' => 'Approval Hotel party 3 · Samir Aziz Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1500.00 QAR. It belongs on the Accounts · Approval Hotel book and is not reused by another application.',
                'sequence_no' => 51
            ]
        );
        ApprovalHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Hotel party 4 · Dina Hassan Crownmill · Crownmill'],
            [
                'guest_name' => 'Approval Hotel party 4 · Dina Hassan Crownmill · Crownmill',
                'folio_no' => 'Doha Folio 4',
                'nights' => 56,
                'priority_band' => 'urgent',
                'condition_note' => 'Approval Hotel party 4 · Dina Hassan Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1524.00 QAR. It belongs on the Accounts · Approval Hotel book and is not reused by another application.',
                'sequence_no' => 56
            ]
        );
        ApprovalHotelCash::query()->updateOrCreate(
            ['money_title' => 'Approval Hotel cash 1 · Rashid Aziz Crownmill · Crownmill'],
            [
                'money_title' => 'Approval Hotel cash 1 · Rashid Aziz Crownmill · Crownmill',
                'due_on' => '2026-12-13',
                'paid_amount' => 1463.00,
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Approval Hotel cash 1 · Rashid Aziz Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1463.00 QAR. It belongs on the Money · Crownmill book and is not reused by another application.'
            ]
        );
        ApprovalHotelCash::query()->updateOrCreate(
            ['money_title' => 'Approval Hotel cash 2 · Salma Hassan Crownmill · Crownmill'],
            [
                'money_title' => 'Approval Hotel cash 2 · Salma Hassan Crownmill · Crownmill',
                'due_on' => '2026-12-14',
                'paid_amount' => 1487.00,
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Approval Hotel cash 2 · Salma Hassan Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1487.00 QAR. It belongs on the Money · Crownmill book and is not reused by another application.'
            ]
        );
        ApprovalHotelCash::query()->updateOrCreate(
            ['money_title' => 'Approval Hotel cash 3 · Farid Aziz Crownmill · Crownmill'],
            [
                'money_title' => 'Approval Hotel cash 3 · Farid Aziz Crownmill · Crownmill',
                'due_on' => '2026-12-15',
                'paid_amount' => 1511.00,
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Approval Hotel cash 3 · Farid Aziz Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1511.00 QAR. It belongs on the Money · Crownmill book and is not reused by another application.'
            ]
        );
        ApprovalHotelCash::query()->updateOrCreate(
            ['money_title' => 'Approval Hotel cash 4 · Amira Hassan Crownmill · Crownmill'],
            [
                'money_title' => 'Approval Hotel cash 4 · Amira Hassan Crownmill · Crownmill',
                'due_on' => '2026-12-16',
                'paid_amount' => 1535.00,
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Approval Hotel cash 4 · Amira Hassan Crownmill · Crownmill is a hospitality row for Crownmill in Doha, Qatar. The amount on this row is 1535.00 QAR. It belongs on the Money · Crownmill book and is not reused by another application.'
            ]
        );
        ApprovalHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Hotel crew 1 · Omar Aziz Crownmill · Crownmill'],
            [
                'crew_name' => 'Approval Hotel crew 1 · Omar Aziz Crownmill · Crownmill',
                'phone_no' => 'Doha Phone 1',
                'hired_on' => '2026-12-13',
                'hours_week' => 41,
                'active_crew' => true,
                'station_name' => 'Omar Aziz Crownmill'
            ]
        );
        ApprovalHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Hotel crew 2 · Layla Hassan Crownmill · Crownmill'],
            [
                'crew_name' => 'Approval Hotel crew 2 · Layla Hassan Crownmill · Crownmill',
                'phone_no' => 'Doha Phone 2',
                'hired_on' => '2026-12-14',
                'hours_week' => 46,
                'active_crew' => false,
                'station_name' => 'Layla Hassan Crownmill'
            ]
        );
        ApprovalHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Hotel crew 3 · Hassan Aziz Crownmill · Crownmill'],
            [
                'crew_name' => 'Approval Hotel crew 3 · Hassan Aziz Crownmill · Crownmill',
                'phone_no' => 'Doha Phone 3',
                'hired_on' => '2026-12-15',
                'hours_week' => 51,
                'active_crew' => true,
                'station_name' => 'Hassan Aziz Crownmill'
            ]
        );
        ApprovalHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Hotel crew 4 · Yara Hassan Crownmill · Crownmill'],
            [
                'crew_name' => 'Approval Hotel crew 4 · Yara Hassan Crownmill · Crownmill',
                'phone_no' => 'Doha Phone 4',
                'hired_on' => '2026-12-16',
                'hours_week' => 56,
                'active_crew' => false,
                'station_name' => 'Yara Hassan Crownmill'
            ]
        );
        ApprovalHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Hotel supply 1 · Karim Aziz Crownmill · Crownmill'],
            [
                'supplier_name' => 'Approval Hotel supply 1 · Karim Aziz Crownmill · Crownmill',
                'last_cost' => 1485.00,
                'next_delivery' => '2026-12-13',
                'preferred' => true,
                'min_order' => 41,
                'tax_number' => 'Doha Tax number 1'
            ]
        );
        ApprovalHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Hotel supply 2 · Hiba Hassan Crownmill · Crownmill'],
            [
                'supplier_name' => 'Approval Hotel supply 2 · Hiba Hassan Crownmill · Crownmill',
                'last_cost' => 1509.00,
                'next_delivery' => '2026-12-14',
                'preferred' => false,
                'min_order' => 46,
                'tax_number' => 'Doha Tax number 2'
            ]
        );
        ApprovalHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Hotel supply 3 · Samir Aziz Crownmill · Crownmill'],
            [
                'supplier_name' => 'Approval Hotel supply 3 · Samir Aziz Crownmill · Crownmill',
                'last_cost' => 1533.00,
                'next_delivery' => '2026-12-15',
                'preferred' => true,
                'min_order' => 51,
                'tax_number' => 'Doha Tax number 3'
            ]
        );
        ApprovalHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Hotel supply 4 · Dina Hassan Crownmill · Crownmill'],
            [
                'supplier_name' => 'Approval Hotel supply 4 · Dina Hassan Crownmill · Crownmill',
                'last_cost' => 1557.00,
                'next_delivery' => '2026-12-16',
                'preferred' => false,
                'min_order' => 56,
                'tax_number' => 'Doha Tax number 4'
            ]
        );
        ApprovalHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Hotel diary 1 · Rashid Aziz Crownmill · Crownmill'],
            [
                'entry_title' => 'Approval Hotel diary 1 · Rashid Aziz Crownmill · Crownmill',
                'location_name' => 'Rashid Aziz Crownmill',
                'severity' => 'info',
                'witness_name' => 'Rashid Aziz Crownmill',
                'attachment_ref' => 'Doha File reference 1',
                'public_flag' => true
            ]
        );
        ApprovalHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Hotel diary 2 · Salma Hassan Crownmill · Crownmill'],
            [
                'entry_title' => 'Approval Hotel diary 2 · Salma Hassan Crownmill · Crownmill',
                'location_name' => 'Salma Hassan Crownmill',
                'severity' => 'watch',
                'witness_name' => 'Salma Hassan Crownmill',
                'attachment_ref' => 'Doha File reference 2',
                'public_flag' => false
            ]
        );
        ApprovalHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Hotel diary 3 · Farid Aziz Crownmill · Crownmill'],
            [
                'entry_title' => 'Approval Hotel diary 3 · Farid Aziz Crownmill · Crownmill',
                'location_name' => 'Farid Aziz Crownmill',
                'severity' => 'act',
                'witness_name' => 'Farid Aziz Crownmill',
                'attachment_ref' => 'Doha File reference 3',
                'public_flag' => true
            ]
        );
        ApprovalHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Hotel diary 4 · Amira Hassan Crownmill · Crownmill'],
            [
                'entry_title' => 'Approval Hotel diary 4 · Amira Hassan Crownmill · Crownmill',
                'location_name' => 'Amira Hassan Crownmill',
                'severity' => 'stop',
                'witness_name' => 'Amira Hassan Crownmill',
                'attachment_ref' => 'Doha File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'approval-hotel-open'],
            [
                'title' => 'How Crownmill opens Approval Hotel',
                'excerpt' => 'Crownmill keeps Approval Hotel on one screen so a hospitality team in Doha can see jobs, stock, and cash together.',
                'body' => 'Crownmill in Doha runs Approval Hotel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'approval-hotel-monday'],
            [
                'title' => 'Approval Hotel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Approval Hotel, then Money · Crownmill, then Diary · Crownmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
