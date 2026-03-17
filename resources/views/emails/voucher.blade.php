<h2>Your Voucher</h2>

<p>Hello {{ $user->name ?? 'User' }},</p>

<p>Your voucher is ready to use.</p>

<p>
    Reward:
    <strong>{{ $redemption->storeItem->name ?? 'Reward Item' }}</strong>
</p>

@if($redemption->expires_at)
    <p>
        Valid until:
        <strong>{{ $redemption->expires_at->format('d M Y, h:i A') }}</strong>
    </p>
@endif

<p>Your voucher QR code is attached to this email.</p>

<p>Thank you for using TaskFlow.</p>