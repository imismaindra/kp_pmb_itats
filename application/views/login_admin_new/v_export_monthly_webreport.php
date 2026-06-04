<?php
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=data_monthly_report.xls");
?>

<style>
table, th, td {
  border: 1px solid black !important;
  border-collapse: collapse;
}
</style>

<table class="table table-nomargin dataTable dataTable-reorder">
                                    <thead>
											<tr>
												<th>No</th>
												<th>Bulan - Tahun</th>
												<th>Daftar Awal</th>
                                              	<th>DA - RPL</th>
												<th>Daftar Ulang Belum Bayar</th>
												<th>Daftar Ulang (Fix)</th>
                                                <th>(Fix) Reguler</th>
                                                <th>(Fix) RPL</th>
											</tr>
									</thead>
									<tbody>
											<?php
											$j = 1;
											$d = 0;
											$jdu = 0;
											$bdu = 0;
											$dubb = 0;
                                          	$fr = 0;
                                            $frp = 0;
                                          
											foreach ($daftar_mhs->result_array() as $i) :

											?>
												<tr>
													<td><?php echo $j; ?></td>
													<td><?php echo $i['bulan_tahun']; ?></td>
													<td><?php echo $i['jumlah_maba_daftar']; ?></td>
                                                  	<td><?php echo $i['daftar_awal_rpl']; ?></td>

													<td><label style="color: red;"><b><?php echo $i['daftar_ulang_belum_bayar']; ?></label></b></td>
                                                    <td><label style="color: green;"><b><?php echo $i['daftar_ulang_fix']; ?></b></label></td>
                                                    <td><label style="color: green;"><b><?php echo $i['daftar_ulang_fix_reg']; ?></b></label></td>
                                                    <td><label style="color: green;"><b><?php echo $i['daftar_ulang_fix_rpl']; ?></b></label></td>
												
												</tr>



											<?php
												$d = $d + $i['jumlah_maba_daftar'];
												$jdu = $jdu + $i['daftar_ulang_belum_bayar'];
												$bdu = $bdu + $i['daftar_ulang_fix'];
                                          		$fr = $fr + $i['daftar_ulang_fix_reg'];
                                          		$frp = $frp + $i['daftar_ulang_fix_rpl'];
											
												$j++;
											endforeach;
											?>

											<tr>
												<td></td>
												<td><b>Total</b></td>
												<td style="color: blue;"><b><?php echo $d; ?></b></td>
												<td style="color: blue;"><b><?php echo $jdu; ?></b></td>
												<td style="color: blue;"><b><?php echo $bdu; ?></b></td>
												<td style="color: blue;"><b><?php echo $fr; ?></b></td>
												<td style="color: blue;"><b><?php echo $frp; ?></b></td>
											</tr>
                                    </tbody>
								</table>