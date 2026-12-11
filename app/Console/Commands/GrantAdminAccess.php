<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class GrantAdminAccess extends Command
{
    protected $signature = 'focusplay:grant-admin {firebase_uid : UID akun yang sudah login di FocusPlay}';

    protected $description = 'Tetapkan hak admin pada satu akun Firebase melalui terminal terpercaya';

    public function handle(): int
    {
        $uid = $this->argument('firebase_uid');
        $user = User::where('firebase_uid', $uid)->first();

        if ($user === null || $user->firebase_uid !== $uid) {
            $this->error('Tidak ada akun FocusPlay dengan UID Firebase tersebut.');

            return self::FAILURE;
        }

        if ($user->is_admin) {
            $this->info('Akun tersebut sudah memiliki akses admin.');

            return self::SUCCESS;
        }

        if (! $this->input->isInteractive() || ! $this->confirm("Berikan akses admin kepada {$user->email} (ID {$user->id})?")) {
            $this->comment('Pemberian akses dibatalkan.');

            return self::FAILURE;
        }

        $user->is_admin = true;
        $user->saveOrFail();
        $this->info('Akses admin diberikan.');

        return self::SUCCESS;
    }
}
