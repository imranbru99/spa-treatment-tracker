<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SpaTreatmentTrackerRecord;
use App\Models\SpaTreatmentTrackerParty;
use App\Models\SpaTreatmentTrackerCash;
use App\Models\SpaTreatmentTrackerCrew;
use App\Models\SpaTreatmentTrackerSupply;
use App\Models\SpaTreatmentTrackerDiary;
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
                'name' => 'Kindredloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000726',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@spa-treatment-tracker.test'],
            [
                'name' => 'Hana Suzuki Kindredloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000007261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@spa-treatment-tracker.test'],
            [
                'name' => 'Kenji Sato Kindredloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000007262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredloft',
            'legal_name' => 'Kindredloft Spa Treatment Tracker',
            'tagline' => 'Spa Treatment Tracker in Busan',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '826 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000726',
            'company_email' => 'hello@spa-treatment-tracker.test',
            'whatsapp' => '8200000726',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'KIND-0726',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SpaTreatmentTrackerRecord::query()->updateOrCreate(
            ['service_name' => 'Spa Treatment Tracker record 1 · Hana Suzuki Kindredloft · Kindredloft'],
            [
                'service_name' => 'Spa Treatment Tracker record 1 · Hana Suzuki Kindredloft · Kindredloft',
                'stylist_name' => 'Hana Suzuki Kindredloft',
                'opened_on' => '2026-12-25',
                'quantity_count' => 8,
                'tax_amount' => 4234.00,
                'condition_note' => 'Spa Treatment Tracker record 1 · Hana Suzuki Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4234.00 KRW. It belongs on the Spa Treatment Tracker book and is not reused by another application.'
            ]
        );
        SpaTreatmentTrackerRecord::query()->updateOrCreate(
            ['service_name' => 'Spa Treatment Tracker record 2 · Kenji Sato Kindredloft · Kindredloft'],
            [
                'service_name' => 'Spa Treatment Tracker record 2 · Kenji Sato Kindredloft · Kindredloft',
                'stylist_name' => 'Kenji Sato Kindredloft',
                'opened_on' => '2026-12-26',
                'quantity_count' => 13,
                'tax_amount' => 4258.00,
                'condition_note' => 'Spa Treatment Tracker record 2 · Kenji Sato Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4258.00 KRW. It belongs on the Spa Treatment Tracker book and is not reused by another application.'
            ]
        );
        SpaTreatmentTrackerRecord::query()->updateOrCreate(
            ['service_name' => 'Spa Treatment Tracker record 3 · Mei Suzuki Kindredloft · Kindredloft'],
            [
                'service_name' => 'Spa Treatment Tracker record 3 · Mei Suzuki Kindredloft · Kindredloft',
                'stylist_name' => 'Mei Suzuki Kindredloft',
                'opened_on' => '2026-12-27',
                'quantity_count' => 18,
                'tax_amount' => 4282.00,
                'condition_note' => 'Spa Treatment Tracker record 3 · Mei Suzuki Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4282.00 KRW. It belongs on the Spa Treatment Tracker book and is not reused by another application.'
            ]
        );
        SpaTreatmentTrackerRecord::query()->updateOrCreate(
            ['service_name' => 'Spa Treatment Tracker record 4 · Sora Sato Kindredloft · Kindredloft'],
            [
                'service_name' => 'Spa Treatment Tracker record 4 · Sora Sato Kindredloft · Kindredloft',
                'stylist_name' => 'Sora Sato Kindredloft',
                'opened_on' => '2026-12-01',
                'quantity_count' => 23,
                'tax_amount' => 4306.00,
                'condition_note' => 'Spa Treatment Tracker record 4 · Sora Sato Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4306.00 KRW. It belongs on the Spa Treatment Tracker book and is not reused by another application.'
            ]
        );
        SpaTreatmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Spa Treatment Tracker party 1 · Minh Suzuki Kindredloft · Kindredloft'],
            [
                'account_name' => 'Spa Treatment Tracker party 1 · Minh Suzuki Kindredloft · Kindredloft',
                'contact_name' => 'Minh Suzuki Kindredloft',
                'opened_on' => '2026-12-25',
                'window_start' => '2026-12-25 08:15:00',
                'window_end' => '2026-12-25 08:15:00',
                'source_name' => 'Minh Suzuki Kindredloft'
            ]
        );
        SpaTreatmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Spa Treatment Tracker party 2 · Aya Sato Kindredloft · Kindredloft'],
            [
                'account_name' => 'Spa Treatment Tracker party 2 · Aya Sato Kindredloft · Kindredloft',
                'contact_name' => 'Aya Sato Kindredloft',
                'opened_on' => '2026-12-26',
                'window_start' => '2026-12-26 09:15:00',
                'window_end' => '2026-12-26 09:15:00',
                'source_name' => 'Aya Sato Kindredloft'
            ]
        );
        SpaTreatmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Spa Treatment Tracker party 3 · Wei Suzuki Kindredloft · Kindredloft'],
            [
                'account_name' => 'Spa Treatment Tracker party 3 · Wei Suzuki Kindredloft · Kindredloft',
                'contact_name' => 'Wei Suzuki Kindredloft',
                'opened_on' => '2026-12-27',
                'window_start' => '2026-12-27 10:15:00',
                'window_end' => '2026-12-27 10:15:00',
                'source_name' => 'Wei Suzuki Kindredloft'
            ]
        );
        SpaTreatmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Spa Treatment Tracker party 4 · Haruto Sato Kindredloft · Kindredloft'],
            [
                'account_name' => 'Spa Treatment Tracker party 4 · Haruto Sato Kindredloft · Kindredloft',
                'contact_name' => 'Haruto Sato Kindredloft',
                'opened_on' => '2026-12-01',
                'window_start' => '2026-12-01 11:15:00',
                'window_end' => '2026-12-01 11:15:00',
                'source_name' => 'Haruto Sato Kindredloft'
            ]
        );
        SpaTreatmentTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Spa Treatment Tracker cash 1 · Linh Suzuki Kindredloft · Kindredloft'],
            [
                'payer_name' => 'Spa Treatment Tracker cash 1 · Linh Suzuki Kindredloft · Kindredloft',
                'tax_amount' => 4256.00,
                'paid_amount' => 4256.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-25',
                'late_fee' => 4256.00
            ]
        );
        SpaTreatmentTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Spa Treatment Tracker cash 2 · Jiwoo Sato Kindredloft · Kindredloft'],
            [
                'payer_name' => 'Spa Treatment Tracker cash 2 · Jiwoo Sato Kindredloft · Kindredloft',
                'tax_amount' => 4280.00,
                'paid_amount' => 4280.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-26',
                'late_fee' => 4280.00
            ]
        );
        SpaTreatmentTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Spa Treatment Tracker cash 3 · An Suzuki Kindredloft · Kindredloft'],
            [
                'payer_name' => 'Spa Treatment Tracker cash 3 · An Suzuki Kindredloft · Kindredloft',
                'tax_amount' => 4304.00,
                'paid_amount' => 4304.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-27',
                'late_fee' => 4304.00
            ]
        );
        SpaTreatmentTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Spa Treatment Tracker cash 4 · Riku Sato Kindredloft · Kindredloft'],
            [
                'payer_name' => 'Spa Treatment Tracker cash 4 · Riku Sato Kindredloft · Kindredloft',
                'tax_amount' => 4328.00,
                'paid_amount' => 4328.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-01',
                'late_fee' => 4328.00
            ]
        );
        SpaTreatmentTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Spa Treatment Tracker crew 1 · Hana Suzuki Kindredloft · Kindredloft'],
            [
                'role_title' => 'Spa Treatment Tracker crew 1 · Hana Suzuki Kindredloft · Kindredloft',
                'hired_on' => '2026-12-25',
                'station_name' => 'Hana Suzuki Kindredloft',
                'overtime_ok' => true,
                'badge_code' => 'Busan Badge 1',
                'language_name' => 'Hana Suzuki Kindredloft'
            ]
        );
        SpaTreatmentTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Spa Treatment Tracker crew 2 · Kenji Sato Kindredloft · Kindredloft'],
            [
                'role_title' => 'Spa Treatment Tracker crew 2 · Kenji Sato Kindredloft · Kindredloft',
                'hired_on' => '2026-12-26',
                'station_name' => 'Kenji Sato Kindredloft',
                'overtime_ok' => false,
                'badge_code' => 'Busan Badge 2',
                'language_name' => 'Kenji Sato Kindredloft'
            ]
        );
        SpaTreatmentTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Spa Treatment Tracker crew 3 · Mei Suzuki Kindredloft · Kindredloft'],
            [
                'role_title' => 'Spa Treatment Tracker crew 3 · Mei Suzuki Kindredloft · Kindredloft',
                'hired_on' => '2026-12-27',
                'station_name' => 'Mei Suzuki Kindredloft',
                'overtime_ok' => true,
                'badge_code' => 'Busan Badge 3',
                'language_name' => 'Mei Suzuki Kindredloft'
            ]
        );
        SpaTreatmentTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Spa Treatment Tracker crew 4 · Sora Sato Kindredloft · Kindredloft'],
            [
                'role_title' => 'Spa Treatment Tracker crew 4 · Sora Sato Kindredloft · Kindredloft',
                'hired_on' => '2026-12-01',
                'station_name' => 'Sora Sato Kindredloft',
                'overtime_ok' => false,
                'badge_code' => 'Busan Badge 4',
                'language_name' => 'Sora Sato Kindredloft'
            ]
        );
        SpaTreatmentTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Spa Treatment Tracker supply 1 · Minh Suzuki Kindredloft · Kindredloft'],
            [
                'item_name' => 'Spa Treatment Tracker supply 1 · Minh Suzuki Kindredloft · Kindredloft',
                'next_delivery' => '2026-12-25',
                'contact_name' => 'Minh Suzuki Kindredloft',
                'warehouse_name' => 'Minh Suzuki Kindredloft',
                'supply_note' => 'Spa Treatment Tracker supply 1 · Minh Suzuki Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4278.00 KRW. It belongs on the Suppliers · Spa Treatment Tracker book and is not reused by another application.',
                'currency_code' => 'Busan Currency 1'
            ]
        );
        SpaTreatmentTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Spa Treatment Tracker supply 2 · Aya Sato Kindredloft · Kindredloft'],
            [
                'item_name' => 'Spa Treatment Tracker supply 2 · Aya Sato Kindredloft · Kindredloft',
                'next_delivery' => '2026-12-26',
                'contact_name' => 'Aya Sato Kindredloft',
                'warehouse_name' => 'Aya Sato Kindredloft',
                'supply_note' => 'Spa Treatment Tracker supply 2 · Aya Sato Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4302.00 KRW. It belongs on the Suppliers · Spa Treatment Tracker book and is not reused by another application.',
                'currency_code' => 'Busan Currency 2'
            ]
        );
        SpaTreatmentTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Spa Treatment Tracker supply 3 · Wei Suzuki Kindredloft · Kindredloft'],
            [
                'item_name' => 'Spa Treatment Tracker supply 3 · Wei Suzuki Kindredloft · Kindredloft',
                'next_delivery' => '2026-12-27',
                'contact_name' => 'Wei Suzuki Kindredloft',
                'warehouse_name' => 'Wei Suzuki Kindredloft',
                'supply_note' => 'Spa Treatment Tracker supply 3 · Wei Suzuki Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4326.00 KRW. It belongs on the Suppliers · Spa Treatment Tracker book and is not reused by another application.',
                'currency_code' => 'Busan Currency 3'
            ]
        );
        SpaTreatmentTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Spa Treatment Tracker supply 4 · Haruto Sato Kindredloft · Kindredloft'],
            [
                'item_name' => 'Spa Treatment Tracker supply 4 · Haruto Sato Kindredloft · Kindredloft',
                'next_delivery' => '2026-12-01',
                'contact_name' => 'Haruto Sato Kindredloft',
                'warehouse_name' => 'Haruto Sato Kindredloft',
                'supply_note' => 'Spa Treatment Tracker supply 4 · Haruto Sato Kindredloft · Kindredloft is a salon and wellness row for Kindredloft in Busan, South Korea. The amount on this row is 4350.00 KRW. It belongs on the Suppliers · Spa Treatment Tracker book and is not reused by another application.',
                'currency_code' => 'Busan Currency 4'
            ]
        );
        SpaTreatmentTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Spa Treatment Tracker diary 1 · Linh Suzuki Kindredloft · Kindredloft'],
            [
                'attachment_ref' => 'Spa Treatment Tracker diary 1 · Linh Suzuki Kindredloft · Kindredloft',
                'minutes_spent' => 8,
                'public_flag' => true,
                'next_step' => 'Busan Next step 1',
                'happened_on' => '2026-12-25',
                'severity' => 'info'
            ]
        );
        SpaTreatmentTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Spa Treatment Tracker diary 2 · Jiwoo Sato Kindredloft · Kindredloft'],
            [
                'attachment_ref' => 'Spa Treatment Tracker diary 2 · Jiwoo Sato Kindredloft · Kindredloft',
                'minutes_spent' => 13,
                'public_flag' => false,
                'next_step' => 'Busan Next step 2',
                'happened_on' => '2026-12-26',
                'severity' => 'watch'
            ]
        );
        SpaTreatmentTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Spa Treatment Tracker diary 3 · An Suzuki Kindredloft · Kindredloft'],
            [
                'attachment_ref' => 'Spa Treatment Tracker diary 3 · An Suzuki Kindredloft · Kindredloft',
                'minutes_spent' => 18,
                'public_flag' => true,
                'next_step' => 'Busan Next step 3',
                'happened_on' => '2026-12-27',
                'severity' => 'act'
            ]
        );
        SpaTreatmentTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Spa Treatment Tracker diary 4 · Riku Sato Kindredloft · Kindredloft'],
            [
                'attachment_ref' => 'Spa Treatment Tracker diary 4 · Riku Sato Kindredloft · Kindredloft',
                'minutes_spent' => 23,
                'public_flag' => false,
                'next_step' => 'Busan Next step 4',
                'happened_on' => '2026-12-01',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'spa-treatment-tracker-open'],
            [
                'title' => 'How Kindredloft opens Spa Treatment Tracker',
                'excerpt' => 'Busan is where Kindredloft put Spa Treatment Tracker. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Kindredloft in Busan runs Spa Treatment Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'spa-treatment-tracker-monday'],
            [
                'title' => 'Spa Treatment Tracker Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Spa Treatment Tracker, then Money · Kindredloft, then Diary · Kindredloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
