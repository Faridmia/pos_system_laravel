<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function show()
    {
        $data['getRecord'] = \App\Models\Setting::first();
        return view('admin.setting.update', $data);
    }

    public function update(Request $request)
    {
        $setting = \App\Models\Setting::first();
        if (!$setting) {
            $setting = new \App\Models\Setting;
        }

        $setting->website_name = trim($request->website_name);

        if (!empty($request->file('logo'))) {
            if (!empty($setting->logo) && file_exists(public_path('upload/setting/' . $setting->logo))) {
                unlink(public_path('upload/setting/' . $setting->logo));
            }
            $ext = $request->file('logo')->getClientOriginalExtension();
            $file = $request->file('logo');
            $randomStr = date('Ymdhis').Str::random(10);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move(public_path('upload/setting/'), $filename);
            $setting->logo = $filename;
        }

        if (!empty($request->file('favicon'))) {
            if (!empty($setting->favicon) && file_exists(public_path('upload/setting/' . $setting->favicon))) {
                unlink(public_path('upload/setting/' . $setting->favicon));
            }
            $ext = $request->file('favicon')->getClientOriginalExtension();
            $file = $request->file('favicon');
            $randomStr = date('Ymdhis').Str::random(10);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move(public_path('upload/setting/'), $filename);
            $setting->favicon = $filename;
        }

        $setting->point_value = $request->point_value ?? 0.10;
        $setting->points_per_dollar = $request->points_per_dollar ?? 0.10;
        $setting->point_expiry_days = $request->point_expiry_days ?? 365;

        $setting->save();

        return redirect()->back()->with('success', 'Website Settings updated successfully');
    }

    public function moduleSettings()
    {
        $data['getRecord'] = \App\Models\Setting::first();
        return view('admin.setting.module_settings', $data);
    }

    public function updateModuleSettings(Request $request)
    {
        $setting = \App\Models\Setting::first();
        if (!$setting) {
            $setting = new \App\Models\Setting;
        }

        $setting->module_pharmacy = $request->has('module_pharmacy') ? 1 : 0;
        $setting->module_restaurant = $request->has('module_restaurant') ? 1 : 0;
        $setting->module_retail = $request->has('module_retail') ? 1 : 0;
        $setting->module_grocery = $request->has('module_grocery') ? 1 : 0;
        $setting->module_fashion = $request->has('module_fashion') ? 1 : 0;
        $setting->module_electronics = $request->has('module_electronics') ? 1 : 0;
        $setting->module_hardware = $request->has('module_hardware') ? 1 : 0;
        $setting->module_wholesale = $request->has('module_wholesale') ? 1 : 0;
        $setting->module_distributor = $request->has('module_distributor') ? 1 : 0;
        $setting->module_warehouse = $request->has('module_warehouse') ? 1 : 0;
        $setting->module_service = $request->has('module_service') ? 1 : 0;
        $setting->module_repair = $request->has('module_repair') ? 1 : 0;

        $setting->save();

        return redirect()->back()->with('success', 'Module Settings updated successfully');
    }
}
