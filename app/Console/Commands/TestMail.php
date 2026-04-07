<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMail extends Command
{
    protected $signature = 'app:test-mail';
    protected $description = 'Kirim email test SMTP';

    public function handle()
    {
        try {
            Mail::raw('Ini test email dari Lyzee Store - Email ini dikirim dari server untuk memastikan SMTP berfungsi dengan baik.', function($message) {
                $message->to('admin@lyzeestore.online')  // email tujuan
                        ->subject('Test SMTP Lyzee Store - ' . now()->format('Y-m-d H:i:s'))
                        ->from('noreply@lyzeestore.online', 'LyzeeStore');
            });

            $this->info('Email test berhasil dikirim ke admin@lyzeestore.online!');
            $this->info('Periksa inbox/spam folder untuk memastikan email sampai.');
        } catch (\Exception $e) {
            $this->error('Gagal kirim email: ' . $e->getMessage());
            $this->error('Pastikan MAIL_* di .env sudah benar dan server SMTP dapat diakses.');
        }

        return 0;
    }
}
