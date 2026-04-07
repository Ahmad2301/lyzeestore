@component('mail::message')
# Pesanan Kamu Sudah Selesai 🎉

Halo {{ $order->customer->name }},

Pesanan kamu dengan **Ref ID: {{ $order->ref_id }}** sudah selesai dan berhasil diproses oleh admin.

**Detail pesanan:**
- Produk: {{ $order->details ?? 'Joki/Akun Game' }}
- Jumlah: {{ $order->quantity }}
- Total: Rp{{ number_format($order->amount, 0, ',', '.') }}

Terima kasih sudah order di LyzeeStore!

@component('mail::button', ['url' => url('/')])
Cek Pesanan
@endcomponent

Salam hangat,  
**LyzeeStore Team**  
noreply@lyzeestore.online
@endcomponent
