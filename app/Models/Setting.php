<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_name',
        'logo',
        'favicon',
        'point_value',
        'points_per_dollar',
        'point_expiry_days',
        'module_pharmacy',
        'module_restaurant',
        'module_retail',
        'module_grocery',
        'module_fashion',
        'module_electronics',
        'module_hardware',
        'module_wholesale',
        'module_distributor',
        'module_warehouse',
        'module_service',
        'module_repair',
        'restaurant_table_count',
        'restaurant_kot_printer_ip',
        'pharmacy_expiry_alert_days',
        'fashion_default_sizes',
        'retail_default_tax_rate'
    ];

    public function getLogoUrl()
    {
        if (!empty($this->logo) && file_exists(public_path('upload/setting/' . $this->logo))) {
            return url('upload/setting/' . $this->logo);
        } else {
            return asset('assets/img/logo.png'); // Fallback default
        }
    }

    public function getFaviconUrl()
    {
        if (!empty($this->favicon) && file_exists(public_path('upload/setting/' . $this->favicon))) {
            return url('upload/setting/' . $this->favicon);
        } else {
            return asset('assets/img/favicon.png'); // Fallback default
        }
    }
}
