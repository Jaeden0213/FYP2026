<?php

namespace App\Mail;

use App\Models\Redemption;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class VoucherMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Redemption $redemption)
    {
    }

    public function build()
    {
        $directory = storage_path('app/public/rewards');

        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        $qrPath = $directory . '/voucher_' . $this->redemption->id . '.svg';

        $qrContent = route('voucher.verify', [
            'token' => $this->redemption->qr_token,
        ]);

        QrCode::format('svg')
            ->size(250)
            ->generate($qrContent, $qrPath);

        return $this->subject('Your Voucher QR Code')
            ->view('emails.voucher')
            ->with([
                'redemption' => $this->redemption,
                'user' => $this->redemption->user,
                'qrPath' => $qrPath,
            ])
            ->attach($qrPath, [
                'as' => 'voucher-qr.svg',
                'mime' => 'image/svg+xml',
            ]);
    }
}