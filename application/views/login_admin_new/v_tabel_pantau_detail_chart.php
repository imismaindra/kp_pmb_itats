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
                                      <h3>Chart <?= $jurusan['nama_jurusan'] ?> Tanggal <?= $start . ' sampai '. $end ?></h3>       
                                      <div id="chart"></div>
							</div>
						</div>
					</div>
				</div>
                <div class="row layout-top-spacing">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
                    <div class="statbox widget box box-shadow">
                        <div class="widget-content widget-content-area" style="border-radius: 6px;">
                            <div class="d-flex justify-content-between">
                                <h4>Tabel Mahasiswa</h4>
                            </div>
                            <div class="table-responsive mt-4">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Bulan</th>
                                            <th>Kelas Pagi (Daftar Awal)</th>
                                            <th>Kelas Malam (Daftar Awal)</th>
                                            <th>Kelas Pagi (Daftar Ulang)</th>
                                            <th>Kelas Malam (Daftar Ulang)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $j = 1;

                                        $total_daftar_awal_pagi = 0;
                                        $total_daftar_awal_malam = 0;
                                        $total_daftar_ulang_pagi = 0;
                                        $total_daftar_ulang_malam = 0;
                                        foreach($dataTableDUDA as $data): 
                                            $total_daftar_awal_pagi += $data['daftar_awal_pagi'];
                                            $total_daftar_awal_malam += $data['daftar_awal_malam'];
                                            $total_daftar_ulang_pagi += $data['daftar_ulang_pagi'];
                                            $total_daftar_ulang_malam += $data['daftar_ulang_malam'];
                                        ?>
                                            <tr>
                                                <td><?= $j++; ?></td>
                                                <td><?= $data['bulan'] ?></td>
                                                <td><?= $data['daftar_awal_pagi']; ?></td>
                                                <td><?= $data['daftar_awal_malam']; ?></td>
                                                <td><?= $data['daftar_ulang_pagi']; ?></td>
                                                <td><?= $data['daftar_ulang_malam']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                            <td></td>
                                            <td>TOTAL</td>
                                            <td><?php echo $total_daftar_awal_pagi ?></td>
                                            <td><?php echo $total_daftar_awal_malam ?></td>
                                            <td><?php echo $total_daftar_ulang_pagi ?></td>
                                            <td><?php echo $total_daftar_ulang_malam ?></td>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
			</div>
		</div>
	</div>
	<?php $this->load->view("login_admin_new/_partials/footer.php"); ?>
	<?php $this->load->view("login_admin_new/_partials/script.php"); ?>
    <script type="text/javascript">
        var options = {
            series: [
                {
                    name: 'Total Maba Daftar',
                    data: <?= json_encode($chartDataDaftar) ?>
                },
                {
                    name: 'Total Maba Daftar Ulang',
                    data: <?= json_encode($chartDataUlang) ?>
                }
            ],
            chart: {
                type: 'line',
                height: '300px' // Adjust the height as needed
            },
            xaxis: {
                categories: <?= json_encode($categories) ?>
            },
            yaxis: {
                title: {
                    text: 'Total Maba'
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();

    </script>
</body>

</html>