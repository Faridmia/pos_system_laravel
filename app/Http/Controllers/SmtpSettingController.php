<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SmtpSettingController extends Controller
{
    public function update(Request $request)
    {
        $smtp = \App\Models\SmtpSetting::first();
        if (!$smtp) {
            $smtp = new \App\Models\SmtpSetting;
        }

        $smtp->app_name = $request->app_name;
        $smtp->mail_mailer = $request->mail_mailer;
        $smtp->mail_host = $request->mail_host;
        $smtp->mail_port = $request->mail_port;
        $smtp->mail_username = $request->mail_username;
        $smtp->mail_password = $request->mail_password;
        $smtp->mail_encryption = $request->mail_encryption;
        $smtp->mail_from_address = $request->mail_from_address;
        $smtp->mail_from_name = $request->mail_from_name;
        $smtp->save();

        return redirect()->back()->with('success', 'SMTP Settings updated successfully');
    }

    public function show()
    {
        $data['getRecord'] = \App\Models\SmtpSetting::first();
        return view('admin.smtp.update', $data);
    }
}
