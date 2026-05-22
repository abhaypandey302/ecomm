<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'app_email' => ['required', 'email'],
            'maintenance_mode' => ['nullable', 'boolean'],
        ]);

        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);

        $envContent = preg_replace('/^APP_NAME=.*/m', 'APP_NAME="' . $validated['app_name'] . '"', $envContent);

        file_put_contents($envPath, $envContent);

        Artisan::call('config:clear');

        $message = $request->filled('maintenance_mode')
            ? 'Settings saved. Maintenance mode enabled.'
            : 'Settings saved.';

        return redirect()->back()->with('success', $message);
    }

    public function clearCache()
    {
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return redirect()->back()->with('success', 'All cache cleared successfully.');
    }
}
