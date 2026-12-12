<?php

use App\Models\User;
use App\Support\Benchmark;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:password {email} {--password= : The new password (without it, the command asks for it)}', function (string $email) {
    $user = User::where('email', Str::lower($email))->first();

    if (! $user) {
        $this->error("No user signs in with {$email}.");

        return 1;
    }

    $password = $this->option('password') ?: $this->secret('New password');

    if (! $password) {
        $this->error('The password cannot be empty.');

        return 1;
    }

    $user->update(['password' => $password]);

    $this->info("Password of {$user->email} updated.");

    return 0;
})->purpose('Set a new password for an admin user');

Artisan::command('blog:benchmark', function () {
    $result = Benchmark::run();

    $this->table(['Time', 'JIT', 'Pixels', 'Iterations'], [[
        $result['milliseconds'].' ms',
        $result['jit'],
        number_format($result['pixels']),
        number_format($result['iterations']),
    ]]);
})->purpose('Run the CPU benchmark of the admin area in this PHP');
