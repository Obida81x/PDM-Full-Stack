<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use App\Support\SiteContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    // ───────── Run ─────────
    /** Creates the first owner account and the factory content. Safe to run again: nothing existing is overwritten. */
    public function run(): void
    {
        $this->owner();

        if (!Setting::whereKey('site')->exists()) {
            SiteContent::resetToDefaults();
        }
    }
    // ───────── End of Run ─────────

    // ───────── Owner account ─────────
    private function owner(): void
    {
        $username = config('pdm.admin_username');
        if (User::where('username', $username)->exists()) {
            return;
        }

        $password = config('pdm.admin_password') ?: Str::password(16, symbols: false);
        User::create([
            'name' => $username,
            'username' => $username,
            'password' => $password,
            'role' => User::OWNER,
            'active' => true,
        ]);

        if (!config('pdm.admin_password')) {
            $this->command->warn("Owner account created — username: {$username}  password: {$password}  (save it now, it is not shown again)");
        }
    }
    // ───────── End of Owner account ─────────
}
