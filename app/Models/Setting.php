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
        'point_expiry_days'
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
