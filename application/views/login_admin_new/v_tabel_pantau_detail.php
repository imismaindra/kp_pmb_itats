<!doctype html>
<html>

<head>
	<?php $this->load->view('login_admin_new/_partials/head.php'); ?>
</head>

<body>
	<div class="header-container">
		<?php $this->load->view('login_admin_new/_partials/header.php'); ?>
	</div>
	<div class="main-container" id="container">
		<div class="overlay"></div>
		<?php $this->load->view('login_admin_new/_partials/topbar.php'); ?>
		<div id="content" class="main-content">
			<div class="layout-px-spacing">
				<?php $this->load->view('login_admin_new/_partials/breadcumbs.php'); ?>
				<?php echo $this->session->flashdata('msg'); ?>
				<div class="row layout-top-spacing">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
						<div class="statbox widget box box-shadow">                              
							<div class="widget-content widget-content-area" style="border-radius: 6px;">
                              	<div class="d-flex justify-content-between mb-3">
                                      <h3>Table <?= $title?></h3>       
                                      <a href="<?= $urlexport; ?>" class="btn btn-primary" role="btn">Export to Excel</a> 
                                </div>
							    <?php if(is_null($datauser)):  ?>
							        <div class="col-12 position-relative">
							            <div class="position-absolute top-50 start-50 translate-middle">
    							            <h1>HEYHOOO KOSONG BOSSS T-T</h1>  
							            </div>
						            </div>
							    <?php else:  ?>
									<?php if($this->input->get('type') == 'JDUPagi' || $this->input->get('type') == 'JDUMalam'): ?>
										<div class="d-flex justify-content-start text-center mb-3">
											<span class="badge badge-warning"> 
												<b id="pagi"></b> Siswa Pagi</span>
											<div class="p-1"></div>
											<span class="badge badge-primary me-2"> 
												<b id="malam"></b> Siswa Malam</span>
										</div>
									<?php endif; ?>

									<div class="table-responsive">
										<table class="table table-nomargin table-striped">
											<thead>
												<tr>
													<th>No</th>
													<th>Nama</th>
													<?php if($this->input->get('type') == 'JDURPL'||
														$this->input->get('type') == 'JDUReguler'||
														$this->input->get('type') == 'JDaftarUlang'||
														$this->input->get('type') == 'JDUPagi' || $this->input->get('type') == 'JDUMalam'): ?>
													<th>NPM</th>
													<?php endif; ?>
													<th>Jurusan</th>
													<?php if($this->input->get('type') == 'JDUPagi' || $this->input->get('type') == 'JDUMalam'): ?>
													<th>Kelas</th>
													<?php endif; ?>
													<?php if($this->input->get('type') == 'JDaftarUlang'): ?>
													<th>Kelas</th>
													<?php endif; ?>
													<th>Jenis Kelamin</th>
													<th>Email</th>
													<th>NoTelp</th>
													<th>Alamat</th>
													<th>Asal Sekolah</th>
													<th>Nama Sekolah</th>
													<th>Waktu DA / DU</th>
												</tr>
											</thead>
											<tbody>
												<?php $j = 1; $countPagi = 0; $countMalam = 0;
												foreach ($datauser->result_array() as $key) :
												?>
												<tr>
													<td><?php echo $j; ?></td>
													<td><?php echo $key['fullname']; ?></td>
													<?php if($this->input->get('type') == 'JDURPL'||
														$this->input->get('type') == 'JDUReguler'||
														$this->input->get('type') == 'JDaftarUlang'||
														$this->input->get('type') == 'JDUPagi' || $this->input->get('type') == 'JDUMalam'): ?>
													<td><?php echo $key['npm']; ?></td>
													<?php endif; ?>
													<td><?php echo $key['nama_jurusan']; ?></td>
													<?php if($this->input->get('type') == 'JDUPagi' || $this->input->get('type') == 'JDUMalam') : ?>
													<td><?php echo $key['jadwal_perkuliahan'] != 1 ? 'Pagi' : 'Malam'; ?></td>
													<?php endif; ?>
													<?php if($this->input->get('type') == 'JDaftarUlang'): ?>
													<td><?php echo $key['jadwal_perkuliahan'] == 1 ? 'Pagi' : 'Malam'; ?></td>
													<?php endif; ?>
													<td><?php echo $key['jenis_kelamin']; ?></td>
													<td><?php echo $key['email']; ?></td>
													<td><?php echo $key['telp']; ?></td>
													<td><?php echo $key['alamat']; ?></td>
													<td><?php echo $key['jenis_sekolah']; ?></td>
													<td><?php echo $key['nama_sekolah']; ?></td>
													<td><?php if (!empty($key['waktu'])){
														  echo $key['waktu'];
														} else if (!empty($key['tgl_daftar'])){
														  echo $key['tgl_daftar'];
														} else { echo '-'; }
													  ?></td>
												</tr>
												<?php $j++; $countPagi++; $countMalam++;
												endforeach;
												?>
											</tbody>
										</table>
									</div>
									<input type="hidden" id="count" data-pagi="<?= $countPagi++; ?>" data-malam="<?= $countMalam++; ?>">
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php $this->load->view("login_admin_new/_partials/footer.php"); ?>
	<?php $this->load->view("login_admin_new/_partials/script.php"); ?>
</body>
<script>
	$(document).ready(function(){
		$('#pagi').html($('#count').data('pagi'));
		$('#malam').html($('#count').data('malam'));
	})
</script>

</html>