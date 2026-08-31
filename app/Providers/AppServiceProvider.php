<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        // Load SMTP config
        if (\Illuminate\Support\Facades\Schema::hasTable('smtp_settings')) {
            $smtp = \App\Models\SmtpSetting::first();
            if ($smtp) {
                config([
                    'mail.default' => $smtp->mail_mailer,
                    'mail.mailers.smtp.host' => $smtp->mail_host,
                    'mail.mailers.smtp.port' => $smtp->mail_port,
                    'mail.mailers.smtp.encryption' => $smtp->mail_encryption,
                    'mail.mailers.smtp.username' => $smtp->mail_username,
                    'mail.mailers.smtp.password' => $smtp->mail_password,
                    'mail.from.address' => $smtp->mail_from_address,
                    'mail.from.name' => $smtp->mail_from_name,
                ]);
            }
        }

        // Global Website Settings
        if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            $setting = \App\Models\Setting::first();
            view()->share('getSetting', $setting);
        }
    }
}
