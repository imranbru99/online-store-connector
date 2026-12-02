<?php

namespace App\Support;

use App\Models\Setting;

class Office
{
    public static function profile(?string $country): ?array
    {
        $all = self::catalog();
        return $all[$country] ?? null;
    }

    public static function logoUrl(): ?string
    {
        $path = Setting::getValue('logo_path');
        if (!$path) {
            return null;
        }
        if (str_starts_with($path, 'brand/')) {
            return asset($path);
        }
        return asset('storage/'.$path);
    }

    public static function catalog(): array
    {
        return [
            'Bangladesh' => ['currency' => 'BDT', 'tax_name' => 'VAT', 'tax_rate' => '15', 'timezone' => 'Asia/Dhaka', 'locale' => 'bn_BD'],
            'India' => ['currency' => 'INR', 'tax_name' => 'GST', 'tax_rate' => '18', 'timezone' => 'Asia/Kolkata', 'locale' => 'en_IN'],
            'Pakistan' => ['currency' => 'PKR', 'tax_name' => 'GST', 'tax_rate' => '18', 'timezone' => 'Asia/Karachi', 'locale' => 'en_PK'],
            'Nepal' => ['currency' => 'NPR', 'tax_name' => 'VAT', 'tax_rate' => '13', 'timezone' => 'Asia/Kathmandu', 'locale' => 'ne_NP'],
            'Sri Lanka' => ['currency' => 'LKR', 'tax_name' => 'VAT', 'tax_rate' => '18', 'timezone' => 'Asia/Colombo', 'locale' => 'en_LK'],
            'United States' => ['currency' => 'USD', 'tax_name' => 'Sales tax', 'tax_rate' => '8.25', 'timezone' => 'America/Chicago', 'locale' => 'en_US'],
            'Canada' => ['currency' => 'CAD', 'tax_name' => 'HST', 'tax_rate' => '13', 'timezone' => 'America/Toronto', 'locale' => 'en_CA'],
            'Mexico' => ['currency' => 'MXN', 'tax_name' => 'IVA', 'tax_rate' => '16', 'timezone' => 'America/Mexico_City', 'locale' => 'es_MX'],
            'Brazil' => ['currency' => 'BRL', 'tax_name' => 'ICMS', 'tax_rate' => '18', 'timezone' => 'America/Sao_Paulo', 'locale' => 'pt_BR'],
            'Colombia' => ['currency' => 'COP', 'tax_name' => 'IVA', 'tax_rate' => '19', 'timezone' => 'America/Bogota', 'locale' => 'es_CO'],
            'Argentina' => ['currency' => 'ARS', 'tax_name' => 'IVA', 'tax_rate' => '21', 'timezone' => 'America/Argentina/Buenos_Aires', 'locale' => 'es_AR'],
            'Chile' => ['currency' => 'CLP', 'tax_name' => 'IVA', 'tax_rate' => '19', 'timezone' => 'America/Santiago', 'locale' => 'es_CL'],
            'United Kingdom' => ['currency' => 'GBP', 'tax_name' => 'VAT', 'tax_rate' => '20', 'timezone' => 'Europe/London', 'locale' => 'en_GB'],
            'Ireland' => ['currency' => 'EUR', 'tax_name' => 'VAT', 'tax_rate' => '23', 'timezone' => 'Europe/Dublin', 'locale' => 'en_IE'],
            'Germany' => ['currency' => 'EUR', 'tax_name' => 'MwSt', 'tax_rate' => '19', 'timezone' => 'Europe/Berlin', 'locale' => 'de_DE'],
            'France' => ['currency' => 'EUR', 'tax_name' => 'TVA', 'tax_rate' => '20', 'timezone' => 'Europe/Paris', 'locale' => 'fr_FR'],
            'Spain' => ['currency' => 'EUR', 'tax_name' => 'IVA', 'tax_rate' => '21', 'timezone' => 'Europe/Madrid', 'locale' => 'es_ES'],
            'Portugal' => ['currency' => 'EUR', 'tax_name' => 'IVA', 'tax_rate' => '23', 'timezone' => 'Europe/Lisbon', 'locale' => 'pt_PT'],
            'Italy' => ['currency' => 'EUR', 'tax_name' => 'IVA', 'tax_rate' => '22', 'timezone' => 'Europe/Rome', 'locale' => 'it_IT'],
            'Netherlands' => ['currency' => 'EUR', 'tax_name' => 'BTW', 'tax_rate' => '21', 'timezone' => 'Europe/Amsterdam', 'locale' => 'nl_NL'],
            'Sweden' => ['currency' => 'SEK', 'tax_name' => 'Moms', 'tax_rate' => '25', 'timezone' => 'Europe/Stockholm', 'locale' => 'sv_SE'],
            'Norway' => ['currency' => 'NOK', 'tax_name' => 'MVA', 'tax_rate' => '25', 'timezone' => 'Europe/Oslo', 'locale' => 'nb_NO'],
            'Poland' => ['currency' => 'PLN', 'tax_name' => 'VAT', 'tax_rate' => '23', 'timezone' => 'Europe/Warsaw', 'locale' => 'pl_PL'],
            'Turkey' => ['currency' => 'TRY', 'tax_name' => 'KDV', 'tax_rate' => '20', 'timezone' => 'Europe/Istanbul', 'locale' => 'tr_TR'],
            'United Arab Emirates' => ['currency' => 'AED', 'tax_name' => 'VAT', 'tax_rate' => '5', 'timezone' => 'Asia/Dubai', 'locale' => 'en_AE'],
            'Saudi Arabia' => ['currency' => 'SAR', 'tax_name' => 'VAT', 'tax_rate' => '15', 'timezone' => 'Asia/Riyadh', 'locale' => 'ar_SA'],
            'Qatar' => ['currency' => 'QAR', 'tax_name' => 'VAT', 'tax_rate' => '0', 'timezone' => 'Asia/Qatar', 'locale' => 'ar_QA'],
            'Egypt' => ['currency' => 'EGP', 'tax_name' => 'VAT', 'tax_rate' => '14', 'timezone' => 'Africa/Cairo', 'locale' => 'ar_EG'],
            'Morocco' => ['currency' => 'MAD', 'tax_name' => 'VAT', 'tax_rate' => '20', 'timezone' => 'Africa/Casablanca', 'locale' => 'fr_MA'],
            'Kenya' => ['currency' => 'KES', 'tax_name' => 'VAT', 'tax_rate' => '16', 'timezone' => 'Africa/Nairobi', 'locale' => 'en_KE'],
            'Nigeria' => ['currency' => 'NGN', 'tax_name' => 'VAT', 'tax_rate' => '7.5', 'timezone' => 'Africa/Lagos', 'locale' => 'en_NG'],
            'Ghana' => ['currency' => 'GHS', 'tax_name' => 'VAT', 'tax_rate' => '15', 'timezone' => 'Africa/Accra', 'locale' => 'en_GH'],
            'South Africa' => ['currency' => 'ZAR', 'tax_name' => 'VAT', 'tax_rate' => '15', 'timezone' => 'Africa/Johannesburg', 'locale' => 'en_ZA'],
            'Ethiopia' => ['currency' => 'ETB', 'tax_name' => 'VAT', 'tax_rate' => '15', 'timezone' => 'Africa/Addis_Ababa', 'locale' => 'en_ET'],
            'Japan' => ['currency' => 'JPY', 'tax_name' => 'Consumption tax', 'tax_rate' => '10', 'timezone' => 'Asia/Tokyo', 'locale' => 'ja_JP'],
            'South Korea' => ['currency' => 'KRW', 'tax_name' => 'VAT', 'tax_rate' => '10', 'timezone' => 'Asia/Seoul', 'locale' => 'ko_KR'],
            'China' => ['currency' => 'CNY', 'tax_name' => 'VAT', 'tax_rate' => '13', 'timezone' => 'Asia/Shanghai', 'locale' => 'zh_CN'],
            'Taiwan' => ['currency' => 'TWD', 'tax_name' => 'VAT', 'tax_rate' => '5', 'timezone' => 'Asia/Taipei', 'locale' => 'zh_TW'],
            'Singapore' => ['currency' => 'SGD', 'tax_name' => 'GST', 'tax_rate' => '9', 'timezone' => 'Asia/Singapore', 'locale' => 'en_SG'],
            'Malaysia' => ['currency' => 'MYR', 'tax_name' => 'SST', 'tax_rate' => '8', 'timezone' => 'Asia/Kuala_Lumpur', 'locale' => 'en_MY'],
            'Indonesia' => ['currency' => 'IDR', 'tax_name' => 'PPN', 'tax_rate' => '11', 'timezone' => 'Asia/Jakarta', 'locale' => 'id_ID'],
            'Thailand' => ['currency' => 'THB', 'tax_name' => 'VAT', 'tax_rate' => '7', 'timezone' => 'Asia/Bangkok', 'locale' => 'th_TH'],
            'Vietnam' => ['currency' => 'VND', 'tax_name' => 'VAT', 'tax_rate' => '10', 'timezone' => 'Asia/Ho_Chi_Minh', 'locale' => 'vi_VN'],
            'Philippines' => ['currency' => 'PHP', 'tax_name' => 'VAT', 'tax_rate' => '12', 'timezone' => 'Asia/Manila', 'locale' => 'en_PH'],
            'Australia' => ['currency' => 'AUD', 'tax_name' => 'GST', 'tax_rate' => '10', 'timezone' => 'Australia/Sydney', 'locale' => 'en_AU'],
            'New Zealand' => ['currency' => 'NZD', 'tax_name' => 'GST', 'tax_rate' => '15', 'timezone' => 'Pacific/Auckland', 'locale' => 'en_NZ'],
        ];
    }
}
