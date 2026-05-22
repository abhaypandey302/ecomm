<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== SEEDED USERS ===\n";
$users = User::all();
foreach ($users as $u) {
    $pwCheck = Hash::check('password', $u->password) ? 'PASS' : 'FAIL';
    echo "{$u->id}: {$u->name} ({$u->email}) role={$u->role} pw_check={$pwCheck} verified={$u->email_verified_at}\n";
}

echo "\n=== PASSWORD HASH TEST ===\n";
$hash = Hash::make('testpassword');
echo "Hash::make output: " . substr($hash, 0, 20) . "...\n";
echo "Hash::isHashed: " . (Hash::isHashed($hash) ? "YES (won't double-hash)" : "NO") . "\n";
echo "Hash::check('testpassword', hash): " . (Hash::check('testpassword', $hash) ? "PASS" : "FAIL") . "\n";

echo "\n=== CONFIG CHECK ===\n";
echo "Session driver: " . config('session.driver') . "\n";
echo "Session table: " . config('session.table') . "\n";
echo "Auth guard: " . config('auth.defaults.guard') . "\n";
echo "Auth provider model: " . config('auth.providers.users.model') . "\n";
