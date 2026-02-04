@extends('layouts.kasir')

@section('content')
<style>
	.receipt { max-width: 380px; margin: 0 auto; background:#fff; color:#000; padding:16px; border:1px solid #e5e7eb; border-radius:12px; }
	.receipt h5 { margin:0 0 8px 0; }
	.receipt .muted { color:#64748b; font-size:.9rem; }
	.receipt table { width:100%; font-size:.9rem; }
	.receipt table td { padding:4px 0; }
    /* Theme Overrides */
    .btn-primary { background-color: #795548 !important; border-color: #795548 !important; color: #fff; }
    .btn-outline-secondary { border-color: #795548 !important; color: #795548 !important; }
    .btn-outline-secondary:hover { background-color: #795548 !important; color: #fff !important; }
	@media print { .no-print { display:none !important; } body { background:#fff !important; } }
</style>
<div class="container py-3">
	<div class="receipt">
		<h5>Loka Coffee Space</h5>
		<div class="muted">{{ $order->created_at->format('d M Y H:i') }} • Kasir: {{ $order->user?->name }}</div>
		@if($order->customer_name)
		<div><strong>Pemesan:</strong> {{ $order->customer_name }}</div>
		@endif
		<hr>
		<table>
			@foreach($order->items as $it)
			<tr>
				<td>{{ $it->barang?->nama }}</td>
				<td class="text-end">{{ $it->quantity }} x Rp {{ number_format($it->price,0,',','.') }}</td>
			</tr>
			@endforeach
		</table>
		<hr>
		<table>
			<tr><td>Subtotal</td><td class="text-end">Rp {{ number_format($order->subtotal,0,',','.') }}</td></tr>
			<tr><td>Metode</td><td class="text-end">{{ strtoupper($order->payment_method) }}</td></tr>
			@if($order->payment_method === 'cash')
			<tr><td>Dibayar</td><td class="text-end">Rp {{ number_format($order->paid,0,',','.') }}</td></tr>
			<tr><td>Kembalian</td><td class="text-end">Rp {{ number_format($order->change,0,',','.') }}</td></tr>
			@endif
			<tr><td><strong>Total</strong></td><td class="text-end"><strong>Rp {{ number_format($order->total,0,',','.') }}</strong></td></tr>
		</table>
		<hr>
		<div class="no-print d-flex gap-2">
			<a href="{{ route('kasir.transaksi') }}" class="btn btn-outline-secondary">Kembali</a>
			<button class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
		</div>
	</div>
</div>
@endsection