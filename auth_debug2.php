<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== ALL USERS ===\n";
$users = User::all();
foreach ($users as $u) {
    $pwCheck = Hash::check('password', $u->password) ? 'PASS' : 'FAIL';
    $hashStart = substr($u->password, 0, 15) . '...';
    echo "ID {$u->id}: {$u->name} ({$u->email}) role={$u->role} pw={$pwCheck} hash={$hashStart} verified_at={$u->email_verified_at}\n";
}

echo "\n=== TEST: Simulating registration password ===\n";
$plaintext = 'test1234';
$hashedOnce = Hash::make($plaintext);
echo "Hash::make output: " . $hashedOnce . "\n";
echo "isHashed? " . (Hash::isHashed($hashedOnce) ? "YES" : "NO") . "\n";
echo "Check: " . (Hash::check($plaintext, $hashedOnce) ? "PASS" : "FAIL") . "\n";
