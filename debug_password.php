<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'pembeli1@ecanteen.test')->first();

if (!$user) {
    echo "User not found.\n";
    exit;
}

echo "Stored Password Hash: " . $user->password . "\n";
echo "Testing 'password123': " . (Hash::check('password123', $user->password) ? 'MATCH' : 'FAIL') . "\n";

// Check if double hashing occurred (roughly)
// If the stored password matches the result of hashing the valid hash of 'password123'... actually hard to check reverse.
// But if 'password123' fails, it's likely the issue.

// Let's try to update it manually to correct one and see if it works.
$user->password = 'password123'; // With cast 'hashed', this should work.
$user->save();
echo "Updated password to 'password123' using model setter.\n";
echo "New Stored Hash: " . $user->password . "\n";
echo "Testing 'password123' again: " . (Hash::check('password123', $user->password) ? 'MATCH' : 'FAIL') . "\n";
