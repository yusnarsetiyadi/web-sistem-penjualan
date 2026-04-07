 <!--sidebar end-->

      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
						<h3>Data Laporan Penjualan</h3>
						<br/>

						<?php
							$tipe  = isset($_GET['tipe']) ? $_GET['tipe'] : '';
							$tgl   = isset($_GET['tgl'])  ? $_GET['tgl']  : date('Y-m-d');
							$bln   = isset($_GET['bln'])  ? $_GET['bln']  : '';
							$thn   = isset($_GET['thn'])  ? $_GET['thn']  : date('Y');

							// Bangun label judul & URL cetak berdasarkan tipe
							$judul_filter = '';
							$url_cetak    = '';
							if ($tipe == 'harian') {
								$judul_filter = 'Laporan Harian - ' . date('d F Y', strtotime($tgl));
								$url_cetak    = 'cetak_laporan.php?tipe=harian&tgl=' . urlencode($tgl);
							} elseif ($tipe == 'bulanan') {
								$nama_bulan = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');
								$judul_filter = 'Laporan Bulanan - ' . ($nama_bulan[$bln] ?? $bln) . ' ' . $thn;
								$url_cetak    = 'cetak_laporan.php?tipe=bulanan&bln=' . urlencode($bln) . '&thn=' . urlencode($thn);
							} elseif ($tipe == 'tahunan') {
								$judul_filter = 'Laporan Tahunan - ' . $thn;
								$url_cetak    = 'cetak_laporan.php?tipe=tahunan&thn=' . urlencode($thn);
							}
						?>

						<!-- FORM FILTER -->
						<div class="panel panel-primary">
							<div class="panel-heading">
								<h4><i class="fa fa-search"></i> Filter Laporan</h4>
							</div>
							<div class="panel-body">

								<!-- Tab Pilihan Tipe -->
								<ul class="nav nav-tabs" style="margin-bottom:15px;">
									<li class="<?php echo ($tipe == 'harian'  || $tipe == '') ? 'active' : ''; ?>">
										<a href="#tab-harian"  data-toggle="tab">Harian</a>
									</li>
									<li class="<?php echo $tipe == 'bulanan'  ? 'active' : ''; ?>">
										<a href="#tab-bulanan" data-toggle="tab">Bulanan</a>
									</li>
									<li class="<?php echo $tipe == 'tahunan'  ? 'active' : ''; ?>">
										<a href="#tab-tahunan" data-toggle="tab">Tahunan</a>
									</li>
								</ul>

								<div class="tab-content">

									<!-- TAB HARIAN -->
									<div class="tab-pane <?php echo ($tipe == 'harian' || $tipe == '') ? 'active' : ''; ?>" id="tab-harian">
										<form method="GET" action="index.php">
											<input type="hidden" name="page" value="laporan">
											<input type="hidden" name="tipe" value="harian">
											<table class="table table-striped">
												<tr>
													<th>Pilih Tanggal</th>
													<th>Aksi</th>
												</tr>
												<tr>
													<td>
														<input type="date" name="tgl" class="form-control" value="<?php echo htmlspecialchars($tgl); ?>" style="max-width:200px;">
													</td>
													<td>
														<button class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
														<a href="index.php?page=laporan" class="btn btn-success"><i class="fa fa-refresh"></i> Refresh</a>
													</td>
												</tr>
											</table>
										</form>
									</div>

									<!-- TAB BULANAN -->
									<div class="tab-pane <?php echo $tipe == 'bulanan' ? 'active' : ''; ?>" id="tab-bulanan">
										<form method="GET" action="index.php">
											<input type="hidden" name="page" value="laporan">
											<input type="hidden" name="tipe" value="bulanan">
											<table class="table table-striped">
												<tr>
													<th>Pilih Bulan</th>
													<th>Pilih Tahun</th>
													<th>Aksi</th>
												</tr>
												<tr>
													<td>
														<select name="bln" class="form-control">
															<option value="">-- Pilih Bulan --</option>
															<?php
																$arr_bulan = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');
																foreach($arr_bulan as $k => $v){
																	$sel = ($bln == $k) ? 'selected' : '';
																	echo "<option value='$k' $sel>$v</option>";
																}
															?>
														</select>
													</td>
													<td>
														<select name="thn" class="form-control">
															<option value="">-- Pilih Tahun --</option>
															<?php for($a=2017; $a<=date('Y'); $a++){ $sel = ($thn == $a) ? 'selected' : ''; echo "<option value='$a' $sel>$a</option>"; } ?>
														</select>
													</td>
													<td>
														<button class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
														<a href="index.php?page=laporan" class="btn btn-success"><i class="fa fa-refresh"></i> Refresh</a>
													</td>
												</tr>
											</table>
										</form>
									</div>

									<!-- TAB TAHUNAN -->
									<div class="tab-pane <?php echo $tipe == 'tahunan' ? 'active' : ''; ?>" id="tab-tahunan">
										<form method="GET" action="index.php">
											<input type="hidden" name="page" value="laporan">
											<input type="hidden" name="tipe" value="tahunan">
											<table class="table table-striped">
												<tr>
													<th>Pilih Tahun</th>
													<th>Aksi</th>
												</tr>
												<tr>
													<td>
														<select name="thn" class="form-control" style="max-width:150px;">
															<option value="">-- Pilih Tahun --</option>
															<?php for($a=2017; $a<=date('Y'); $a++){ $sel = ($thn == $a) ? 'selected' : ''; echo "<option value='$a' $sel>$a</option>"; } ?>
														</select>
													</td>
													<td>
														<button class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
														<a href="index.php?page=laporan" class="btn btn-success"><i class="fa fa-refresh"></i> Refresh</a>
													</td>
												</tr>
											</table>
										</form>
									</div>

								</div><!-- /tab-content -->
							</div><!-- /panel-body -->
						</div><!-- /panel -->

						<div class="clearfix" style="border-top:1px solid #ccc;"></div>
						<br/>

						<?php
							// Ambil data sesuai tipe filter
							$hasil_data  = array();
							$ada_filter  = false;

							if ($tipe == 'harian' && !empty($_GET['tgl'])) {
								$ada_filter = true;
								$hasil_data = $lihat->harian_jual($tgl);
							} elseif ($tipe == 'bulanan' && !empty($bln) && !empty($thn)) {
								$ada_filter = true;
								$periode    = $bln . '-' . $thn;
								$hasil_data = $lihat->periode_jual($periode);
							} elseif ($tipe == 'tahunan' && !empty($thn)) {
								$ada_filter = true;
								$hasil_data = $lihat->tahunan_jual($thn);
							}
						?>

						<?php if ($ada_filter): ?>

							<!-- Judul & tombol cetak -->
							<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
								<h4><?php echo htmlspecialchars($judul_filter); ?></h4>
								<a href="<?php echo $url_cetak; ?>" target="_blank" class="btn btn-danger">
									<i class="fa fa-print"></i> Cetak PDF
								</a>
							</div>

							<div class="modal-view">
								<table class="table table-bordered" id="example1">
									<thead>
										<tr style="background:#DFF0D8;color:#333;">
											<th>No</th>
											<th>ID Barang</th>
											<th>Nota</th>
											<th>Nama Barang</th>
											<th>Kategori</th>
											<th style="width:10%;">Jumlah</th>
											<th style="width:20%;">Total</th>
											<th>Kasir</th>
											<th>Tanggal Transaksi</th>
										</tr>
									</thead>
									<tbody>
										<?php
											$no = 1; $total_jml = 0; $total_bayar = 0;
											foreach($hasil_data as $isi){
												$total_jml   += $isi['jumlah'];
												$total_bayar += $isi['total'];
										?>
										<tr>
											<td><?php echo $no; ?></td>
											<td><?php echo $isi['id_barang']; ?></td>
											<td><?php echo $isi['id_nota']; ?></td>
											<td><?php echo $isi['nama_barang']; ?></td>
											<td><?php echo $isi['nama_kategori']; ?></td>
											<td><?php echo $isi['jumlah']; ?></td>
											<td>Rp.<?php echo number_format($isi['total']); ?>,-</td>
											<td><?php echo $isi['nm_member']; ?></td>
											<td><?php echo $isi['tanggal_input']; ?></td>
										</tr>
										<?php $no++; } ?>
									</tbody>
									<tfoot>
										<tr>
											<th colspan="5">Total Terjual</th>
											<th><?php echo $total_jml; ?></th>
											<th colspan="3">Rp.<?php echo number_format($total_bayar); ?>,-</th>
										</tr>
									</tfoot>
								</table>
							</div>

						<?php else: ?>

							<!-- Tampilan semua data (default) -->
							<h4>Semua Data Transaksi</h4>
							<div class="modal-view">
								<table class="table table-bordered" id="example1">
									<thead>
										<tr style="background:#DFF0D8;color:#333;">
											<th>No</th>
											<th>ID Barang</th>
											<th>Nama Barang</th>
											<th style="width:10%;">Jumlah</th>
											<th style="width:20%;">Total</th>
											<th>Kasir</th>
											<th>Tanggal Input</th>
										</tr>
									</thead>
									<tbody>
										<?php
											$no = 1; $bayar = 0; $jumlah = 0;
											$hasil = $lihat->jual();
											foreach($hasil as $isi){
												$bayar  += $isi['total'];
												$jumlah += $isi['jumlah'];
										?>
										<tr>
											<td><?php echo $no; ?></td>
											<td><?php echo $isi['id_barang']; ?></td>
											<td><?php echo $isi['nama_barang']; ?></td>
											<td><?php echo $isi['jumlah']; ?></td>
											<td>Rp.<?php echo number_format($isi['total']); ?>,-</td>
											<td><?php echo $isi['nm_member']; ?></td>
											<td><?php echo $isi['tanggal_input']; ?></td>
										</tr>
										<?php $no++; } ?>
									</tbody>
									<tfoot>
										<tr>
											<th colspan="3">Total Terjual</th>
											<th><?php echo $jumlah; ?></th>
											<th>Rp.<?php echo number_format($bayar); ?>,-</th>
											<th colspan="2"></th>
										</tr>
									</tfoot>
								</table>
							</div>

						<?php endif; ?>

						<div class="clearfix" style="padding-top:5pc;"></div>
					</div>
				</div>
          </section>
      </section>

