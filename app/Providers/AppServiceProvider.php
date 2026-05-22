<?php

namespace App\Providers;

use App\Models\MailSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {
            $settings = MailSetting::pluck('value', 'key')->toArray();

            if (!empty($settings['mail_host'])) {
                Config::set('mail.default', $settings['mail_mailer'] ?? 'smtp');
                Config::set('mail.mailers.smtp.host', $settings['mail_host']);
                Config::set('mail.mailers.smtp.port', $settings['mail_port'] ?? '587');
                Config::set('mail.mailers.smtp.username', $settings['mail_username'] ?? '');
                Config::set('mail.mailers.smtp.password', $settings['mail_password'] ?? '');
                Config::set('mail.mailers.smtp.encryption', $settings['mail_encryption'] ?? 'tls');
            }

            if (!empty($settings['mail_from_address'])) {
                Config::set('mail.from.address', $settings['mail_from_address']);
                Config::set('mail.from.name', $settings['mail_from_name'] ?? config('app.name'));
            }
        } catch (\Throwable $e) {
            // Table not ready (fresh install before migrations)
        }
    }
}
