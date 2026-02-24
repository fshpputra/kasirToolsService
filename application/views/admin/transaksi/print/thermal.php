<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Invoice <?= htmlspecialchars($transaksi->id_transaksi, ENT_QUOTES, 'UTF-8') ?></title>
	<style>
		* { margin: 0; padding: 0; box-sizing: border-box; }
		body {
			font-family: 'Courier New', monospace;
			font-size: 12px;
			width: 80mm;
			margin: 0 auto;
			padding: 5mm;
		}
		.center { text-align: center; }
		.right  { text-align: right; }
		.bold   { font-weight: bold; }
		.divider { border-top: 1px dashed #000; margin: 5px 0; }
		.store-name { font-size: 16px; font-weight: bold; }
		table { width: 100%; border-collapse: collapse; }
		td { vertical-align: top; padding: 1px 0; }
		.item-name { width: 50%; }
		.item-qty  { width: 15%; text-align: center; }
		.item-price{ width: 35%; text-align: right; }
		.total-row td { font-weight: bold; }
		@media print {
			body { width: 80mm; }
			.no-print { display: none; }
		}
	</style>
</head>
<body>

<!-- Header Toko -->
<div class="center">
	<p class="store-name">GadgetShop</p>
	<p>Jl. Munjuljaya Cilengkeng samping masjid ipik gandamanah 2 Purwakarta</p>
	<p>Telp: +62 895385635828</p>
</div>

<div class="divider"></div>

<!-- Info Transaksi -->
<table>
	<tr>
		<td>Invoice</td>
		<td>: <strong><?= htmlspecialchars($transaksi->id_transaksi, ENT_QUOTES, 'UTF-8') ?></strong></td>
	</tr>
	<tr>
		<td>Tanggal</td>
		<td>: <?= htmlspecialchars($transaksi->tanggal_masuk, ENT_QUOTES, 'UTF-8') ?></td>
	</tr>
	<tr>
		<td>Kasir</td>
		<td>: <?= htmlspecialchars($transaksi->nama_pegawai, ENT_QUOTES, 'UTF-8') ?></td>
	</tr>
	<tr>
		<td>Konsumen</td>
		<td>: <?= htmlspecialchars($transaksi->nama_konsumen, ENT_QUOTES, 'UTF-8') ?></td>
	</tr>
	<tr>
		<td>Pembayaran</td>
		<td>: <?= $transaksi->jenis_pembayaran == 2 ? 'Transfer' : 'Cash' ?></td>
	</tr>
</table>

<div class="divider"></div>

<!-- Item Produk -->
<table>
	<thead>
	<tr>
		<td class="item-name bold">Produk</td>
		<td class="item-qty bold">Qty</td>
		<td class="item-price bold">Subtotal</td>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($details as $d): ?>
		<tr>
			<td class="item-name"><?= htmlspecialchars($d->nama_produk, ENT_QUOTES, 'UTF-8') ?></td>
			<td class="item-qty"><?= (int)$d->qty ?></td>
			<td class="item-price">Rp <?= number_format((int)$d->harga_jual * (int)$d->qty) ?></td>
		</tr>
		<tr>
			<td colspan="3" style="font-size:10px;color:#555">
				<?= number_format($d->harga_jual) ?> x <?= $d->qty ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table>

<div class="divider"></div>

<!-- Total -->
<table>
	<tr class="total-row">
		<td>TOTAL</td>
		<td class="right">Rp <?= number_format($transaksi->total_biaya) ?></td>
	</tr>
</table>

<div class="divider"></div>

<!-- Garansi -->
<?php if ($garansi): ?>
	<p>Garansi: <strong><?= htmlspecialchars($garansi->masa_berlaku, ENT_QUOTES, 'UTF-8') ?></strong></p>
	<div class="divider"></div>
<?php endif; ?>

<!-- Footer -->
<div class="center">
	<p>Terima kasih atas pembelian Anda!</p>
	<p>Barang yang sudah dibeli</p>
	<p>tidak dapat dikembalikan</p>
</div>

<!-- Tombol Print -->
<div class="center no-print" style="margin-top:15px">
	<button onclick="window.print()"
			style="padding:8px 20px;cursor:pointer;background:#007bff;color:#fff;border:none;border-radius:4px">
		<b>🖨 Print</b>
	</button>
	<button onclick="window.close()"
			style="padding:8px 20px;cursor:pointer;margin-left:5px;background:#6c757d;color:#fff;border:none;border-radius:4px">
		Tutup
	</button>
</div>

<script>
	// Auto print saat halaman terbuka (opsional, uncomment jika ingin langsung print)
	// window.onload = function() { window.print(); }
</script>

</body>
</html>
