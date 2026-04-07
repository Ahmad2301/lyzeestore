@component('mail::message')
# Pesanan Selesai

Halo {{ $order->customer->name }},
Pesanan Anda dengan kode **{{ $order->ref_id }}** sudah selesai diproses.

**Detail Pesanan:**
- Jumlah: {{ $order->qty }}
- Harga: Rp{{ number_format($order->price, 0, ',', '.') }}

Terima kasih telah berbelanja di Lyzee Store!

Salam hangat,  
**LyzeeStore Team**  
noreply@lyzeestore.online
@endcomponent
