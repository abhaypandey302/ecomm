<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MailSetting;
use Illuminate\Http\Request;

class MailSettingController extends Controller
{
    public function index()
    {
        $settings = MailSetting::pluck('value', 'key')->toArray();

        return view('admin.mail-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer' => ['required', 'string', 'in:smtp,sendmail,log,ses,postmark,resend'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'string', 'max:10'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'string', 'max:50'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'mail_password' && empty($value)) {
                continue;
            }
            MailSetting::setValue($key, $value ?? '');
        }

        return redirect()->route('admin.mail-settings.index')
            ->with('success', 'Mail settings updated. Run "php artisan config:cache" to apply changes.');
    }

    public function test(Request $request)
    {
        $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw(
                'This is a test email from GoShop. Your mail configuration is working correctly!',
                function ($message) use ($request) {
                    $message->to($request->test_email)
                        ->subject('GoShop - Mail Configuration Test');
                }
            );

            return back()->with('success', 'Test email sent successfully to ' . $request->test_email . '.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }
}
