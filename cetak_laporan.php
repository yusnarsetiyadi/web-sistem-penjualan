<?php
	require 'config.php';
	include $view;
	$lihat = new view($config);
	$toko  = $lihat->toko();

	$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
	$tgl  = isset($_GET['tgl'])  ? $_GET['tgl']  : '';
	$bln  = isset($_GET['bln'])  ? $_GET['bln']  : '';
	$thn  = isset($_GET['thn'])  ? $_GET['thn']  : '';

	$hasil_data  = array();
	$judul_cetak = '';

	$arr_bulan = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
	                   '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');

	if ($tipe == 'harian' && !empty($tgl)) {
		$hasil_data  = $lihat->harian_jual($tgl);
		$judul_cetak = 'Laporan Harian - ' . date('d F Y', strtotime($tgl));
	} elseif ($tipe == 'bulanan' && !empty($bln) && !empty($thn)) {
		$periode     = $bln . '-' . $thn;
		$hasil_data  = $lihat->periode_jual($periode);
		$judul_cetak = 'Laporan Bulanan - ' . ($arr_bulan[$bln] ?? $bln) . ' ' . $thn;
	} elseif ($tipe == 'tahunan' && !empty($thn)) {
		$hasil_data  = $lihat->tahunan_jual($thn);
		$judul_cetak = 'Laporan Tahunan - ' . $thn;
	}

	$total_jml   = 0;
	$total_bayar = 0;
	foreach($hasil_data as $row){
		$total_jml   += $row['jumlah'];
		$total_bayar += $row['total'];
	}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Cetak Laporan - <?php echo htmlspecialchars($judul_cetak); ?></title>
	<link rel="stylesheet" href="assets/css/bootstrap.css">
	<style>
		body { font-family: Arial, sans-serif; font-size: 13px; margin: 20px; }
		h4, h5 { margin: 4px 0; }
		.toko-header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #333; padding-bottom: 10px; }
		table { width: 100%; border-collapse: collapse; margin-top: 10px; }
		table th, table td { border: 1px solid #555; padding: 5px 8px; }
		table thead tr { background-color: #d4edda; }
		table tfoot tr { background-color: #f5f5f5; font-weight: bold; }
		.text-right { text-align: right; }
		.footer-note { text-align: center; margin-top: 20px; font-size: 12px; color: #555; }
		.info-row { margin-bottom: 5px; }
		@media print {
			.no-print { display: none !important; }
			body { margin: 0; }
		}
	</style>
</head>
<body>

	<!-- Tombol cetak (hilang saat print) -->
	<div class="no-print" style="margin-bottom:15px;">
		<button onclick="window.print()" class="btn btn-danger btn-sm">
			<span class="glyphicon glyphicon-print"></span> Cetak / Simpan PDF
		</button>
		<button onclick="window.close()" class="btn btn-default btn-sm">Tutup</button>
	</div>

	<!-- Header toko -->
	<div class="toko-header">
		<h4><?php echo htmlspecialchars($toko['nama_toko']); ?></h4>
		<h5><?php echo htmlspecialchars($toko['alamat_toko']); ?></h5>
	</div>

	<!-- Info laporan -->
	<div class="info-row"><strong><?php echo htmlspecialchars($judul_cetak); ?></strong></div>
	<div class="info-row">Dicetak pada : <?php echo date('d F Y, H:i'); ?> WIB</div>

	<!-- Tabel data -->
	<?php if (empty($hasil_data)): ?>
		<p style="margin-top:20px; color:#888;">Tidak ada data untuk periode ini.</p>
	<?php else: ?>
	<table>
		<thead>
			<tr>
				<th>No</th>
				<th>ID Barang</th>
				<th>No. Nota</th>
				<th>Nama Barang</th>
				<th>Kategori</th>
				<th>Jumlah</th>
				<th>Total</th>
				<th>Kasir</th>
				<th>Tanggal</th>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1; foreach($hasil_data as $isi): ?>
			<tr>
				<td><?php echo $no; ?></td>
				<td><?php echo htmlspecialchars($isi['id_barang']); ?></td>
				<td><?php echo htmlspecialchars($isi['id_nota']); ?></td>
				<td><?php echo htmlspecialchars($isi['nama_barang']); ?></td>
				<td><?php echo htmlspecialchars($isi['nama_kategori']); ?></td>
				<td><?php echo $isi['jumlah']; ?></td>
				<td class="text-right">Rp.<?php echo number_format($isi['total']); ?>,-</td>
				<td><?php echo htmlspecialchars($isi['nm_member']); ?></td>
				<td><?php echo $isi['tanggal_input']; ?></td>
			</tr>
			<?php $no++; endforeach; ?>
		</tbody>
		<tfoot>
			<tr>
				<td colspan="5" style="text-align:right;"><strong>Total Keseluruhan</strong></td>
				<td><strong><?php echo $total_jml; ?></strong></td>
				<td class="text-right"><strong>Rp.<?php echo number_format($total_bayar); ?>,-</strong></td>
				<td colspan="2"></td>
			</tr>
		</tfoot>
	</table>
	<?php endif; ?>

	<div class="footer-note">
		--- Dokumen ini dicetak secara otomatis oleh sistem ---
	</div>

</body>
</html>
