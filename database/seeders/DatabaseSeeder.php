<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertyComplianceRecord;
use App\Models\PropertyComplianceParty;
use App\Models\PropertyComplianceCash;
use App\Models\PropertyComplianceCrew;
use App\Models\PropertyComplianceSupply;
use App\Models\PropertyComplianceDiary;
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
                'name' => 'Primetable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000417',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-compliance.test'],
            [
                'name' => 'Amina Sultana Primetable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000004171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-compliance.test'],
            [
                'name' => 'Yusuf Hossain Primetable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000004172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primetable',
            'legal_name' => 'Primetable Property Compliance',
            'tagline' => 'Property Compliance in Karachi',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '517 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000417',
            'company_email' => 'hello@property-compliance.test',
            'whatsapp' => '9200000417',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'PRIM-0417',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertyComplianceRecord::query()->updateOrCreate(
            ['property_code' => 'Property Compliance record 1 · Amina Sultana Primetable · Primetable'],
            [
                'property_code' => 'Property Compliance record 1 · Amina Sultana Primetable · Primetable',
                'address_line' => 'Karachi Address 1',
                'listing_price' => 3163.00,
                'window_end' => '2026-12-13 08:15:00',
                'approved_flag' => true,
                'source_name' => 'Amina Sultana Primetable'
            ]
        );
        PropertyComplianceRecord::query()->updateOrCreate(
            ['property_code' => 'Property Compliance record 2 · Yusuf Hossain Primetable · Primetable'],
            [
                'property_code' => 'Property Compliance record 2 · Yusuf Hossain Primetable · Primetable',
                'address_line' => 'Karachi Address 2',
                'listing_price' => 3187.00,
                'window_end' => '2026-12-14 09:15:00',
                'approved_flag' => false,
                'source_name' => 'Yusuf Hossain Primetable'
            ]
        );
        PropertyComplianceRecord::query()->updateOrCreate(
            ['property_code' => 'Property Compliance record 3 · Noor Sultana Primetable · Primetable'],
            [
                'property_code' => 'Property Compliance record 3 · Noor Sultana Primetable · Primetable',
                'address_line' => 'Karachi Address 3',
                'listing_price' => 3211.00,
                'window_end' => '2026-12-15 10:15:00',
                'approved_flag' => true,
                'source_name' => 'Noor Sultana Primetable'
            ]
        );
        PropertyComplianceRecord::query()->updateOrCreate(
            ['property_code' => 'Property Compliance record 4 · Farid Hossain Primetable · Primetable'],
            [
                'property_code' => 'Property Compliance record 4 · Farid Hossain Primetable · Primetable',
                'address_line' => 'Karachi Address 4',
                'listing_price' => 3235.00,
                'window_end' => '2026-12-16 11:15:00',
                'approved_flag' => false,
                'source_name' => 'Farid Hossain Primetable'
            ]
        );
        PropertyComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Property Compliance party 1 · Hana Sultana Primetable · Primetable'],
            [
                'account_name' => 'Property Compliance party 1 · Hana Sultana Primetable · Primetable',
                'contact_name' => 'Hana Sultana Primetable',
                'since_on' => '2026-12-13',
                'channel_name' => 'Hana Sultana Primetable',
                'quantity_count' => 59,
                'source_name' => 'Hana Sultana Primetable'
            ]
        );
        PropertyComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Property Compliance party 2 · Imran Hossain Primetable · Primetable'],
            [
                'account_name' => 'Property Compliance party 2 · Imran Hossain Primetable · Primetable',
                'contact_name' => 'Imran Hossain Primetable',
                'since_on' => '2026-12-14',
                'channel_name' => 'Imran Hossain Primetable',
                'quantity_count' => 64,
                'source_name' => 'Imran Hossain Primetable'
            ]
        );
        PropertyComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Property Compliance party 3 · Sadia Sultana Primetable · Primetable'],
            [
                'account_name' => 'Property Compliance party 3 · Sadia Sultana Primetable · Primetable',
                'contact_name' => 'Sadia Sultana Primetable',
                'since_on' => '2026-12-15',
                'channel_name' => 'Sadia Sultana Primetable',
                'quantity_count' => 69,
                'source_name' => 'Sadia Sultana Primetable'
            ]
        );
        PropertyComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Property Compliance party 4 · Rahim Hossain Primetable · Primetable'],
            [
                'account_name' => 'Property Compliance party 4 · Rahim Hossain Primetable · Primetable',
                'contact_name' => 'Rahim Hossain Primetable',
                'since_on' => '2026-12-16',
                'channel_name' => 'Rahim Hossain Primetable',
                'quantity_count' => 74,
                'source_name' => 'Rahim Hossain Primetable'
            ]
        );
        PropertyComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance cash 1 · Lamia Sultana Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance cash 1 · Lamia Sultana Primetable · Primetable',
                'late_fee' => 3185.00,
                'net_amount' => 3185.00,
                'paid_amount' => 3185.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-13'
            ]
        );
        PropertyComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance cash 2 · Kabir Hossain Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance cash 2 · Kabir Hossain Primetable · Primetable',
                'late_fee' => 3209.00,
                'net_amount' => 3209.00,
                'paid_amount' => 3209.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-14'
            ]
        );
        PropertyComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance cash 3 · Nusrat Sultana Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance cash 3 · Nusrat Sultana Primetable · Primetable',
                'late_fee' => 3233.00,
                'net_amount' => 3233.00,
                'paid_amount' => 3233.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-15'
            ]
        );
        PropertyComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance cash 4 · Tariq Hossain Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance cash 4 · Tariq Hossain Primetable · Primetable',
                'late_fee' => 3257.00,
                'net_amount' => 3257.00,
                'paid_amount' => 3257.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-16'
            ]
        );
        PropertyComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Compliance crew 1 · Amina Sultana Primetable · Primetable'],
            [
                'phone_no' => 'Property Compliance crew 1 · Amina Sultana Primetable · Primetable',
                'active_crew' => true,
                'skill_name' => 'Amina Sultana Primetable',
                'overtime_ok' => true,
                'badge_code' => 'Karachi Badge 1',
                'crew_note' => 'Property Compliance crew 1 · Amina Sultana Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3196.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        PropertyComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Compliance crew 2 · Yusuf Hossain Primetable · Primetable'],
            [
                'phone_no' => 'Property Compliance crew 2 · Yusuf Hossain Primetable · Primetable',
                'active_crew' => false,
                'skill_name' => 'Yusuf Hossain Primetable',
                'overtime_ok' => false,
                'badge_code' => 'Karachi Badge 2',
                'crew_note' => 'Property Compliance crew 2 · Yusuf Hossain Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3220.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        PropertyComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Compliance crew 3 · Noor Sultana Primetable · Primetable'],
            [
                'phone_no' => 'Property Compliance crew 3 · Noor Sultana Primetable · Primetable',
                'active_crew' => true,
                'skill_name' => 'Noor Sultana Primetable',
                'overtime_ok' => true,
                'badge_code' => 'Karachi Badge 3',
                'crew_note' => 'Property Compliance crew 3 · Noor Sultana Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3244.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        PropertyComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Compliance crew 4 · Farid Hossain Primetable · Primetable'],
            [
                'phone_no' => 'Property Compliance crew 4 · Farid Hossain Primetable · Primetable',
                'active_crew' => false,
                'skill_name' => 'Farid Hossain Primetable',
                'overtime_ok' => false,
                'badge_code' => 'Karachi Badge 4',
                'crew_note' => 'Property Compliance crew 4 · Farid Hossain Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3268.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        PropertyComplianceSupply::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance supply 1 · Hana Sultana Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance supply 1 · Hana Sultana Primetable · Primetable',
                'lead_days' => 59,
                'next_delivery' => '2026-12-13',
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Property Compliance supply 1 · Hana Sultana Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3207.00 PKR. It belongs on the Suppliers · Property Compliance book and is not reused by another application.'
            ]
        );
        PropertyComplianceSupply::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance supply 2 · Imran Hossain Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance supply 2 · Imran Hossain Primetable · Primetable',
                'lead_days' => 64,
                'next_delivery' => '2026-12-14',
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Property Compliance supply 2 · Imran Hossain Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3231.00 PKR. It belongs on the Suppliers · Property Compliance book and is not reused by another application.'
            ]
        );
        PropertyComplianceSupply::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance supply 3 · Sadia Sultana Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance supply 3 · Sadia Sultana Primetable · Primetable',
                'lead_days' => 69,
                'next_delivery' => '2026-12-15',
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Property Compliance supply 3 · Sadia Sultana Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3255.00 PKR. It belongs on the Suppliers · Property Compliance book and is not reused by another application.'
            ]
        );
        PropertyComplianceSupply::query()->updateOrCreate(
            ['currency_code' => 'Property Compliance supply 4 · Rahim Hossain Primetable · Primetable'],
            [
                'currency_code' => 'Property Compliance supply 4 · Rahim Hossain Primetable · Primetable',
                'lead_days' => 74,
                'next_delivery' => '2026-12-16',
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Property Compliance supply 4 · Rahim Hossain Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3279.00 PKR. It belongs on the Suppliers · Property Compliance book and is not reused by another application.'
            ]
        );
        PropertyComplianceDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Compliance diary 1 · Lamia Sultana Primetable · Primetable'],
            [
                'attachment_ref' => 'Property Compliance diary 1 · Lamia Sultana Primetable · Primetable',
                'minutes_spent' => 59,
                'cost_impact' => 3218.00,
                'public_flag' => true,
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'Property Compliance diary 1 · Lamia Sultana Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3218.00 PKR. It belongs on the Diary · Primetable book and is not reused by another application.'
            ]
        );
        PropertyComplianceDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Compliance diary 2 · Kabir Hossain Primetable · Primetable'],
            [
                'attachment_ref' => 'Property Compliance diary 2 · Kabir Hossain Primetable · Primetable',
                'minutes_spent' => 64,
                'cost_impact' => 3242.00,
                'public_flag' => false,
                'follow_up_on' => '2026-12-14',
                'entry_body' => 'Property Compliance diary 2 · Kabir Hossain Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3242.00 PKR. It belongs on the Diary · Primetable book and is not reused by another application.'
            ]
        );
        PropertyComplianceDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Compliance diary 3 · Nusrat Sultana Primetable · Primetable'],
            [
                'attachment_ref' => 'Property Compliance diary 3 · Nusrat Sultana Primetable · Primetable',
                'minutes_spent' => 69,
                'cost_impact' => 3266.00,
                'public_flag' => true,
                'follow_up_on' => '2026-12-15',
                'entry_body' => 'Property Compliance diary 3 · Nusrat Sultana Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3266.00 PKR. It belongs on the Diary · Primetable book and is not reused by another application.'
            ]
        );
        PropertyComplianceDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Compliance diary 4 · Tariq Hossain Primetable · Primetable'],
            [
                'attachment_ref' => 'Property Compliance diary 4 · Tariq Hossain Primetable · Primetable',
                'minutes_spent' => 74,
                'cost_impact' => 3290.00,
                'public_flag' => false,
                'follow_up_on' => '2026-12-16',
                'entry_body' => 'Property Compliance diary 4 · Tariq Hossain Primetable · Primetable is a real estate row for Primetable in Karachi, Pakistan. The amount on this row is 3290.00 PKR. It belongs on the Diary · Primetable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-compliance-open'],
            [
                'title' => 'How Primetable opens Property Compliance',
                'excerpt' => 'Property Compliance is the operating desk Primetable uses in Karachi for real estate work: customers, stock, money, and the people on the portfolio.',
                'body' => 'Primetable in Karachi runs Property Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-compliance-monday'],
            [
                'title' => 'Property Compliance Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Compliance, then Money · Primetable, then Diary · Primetable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
