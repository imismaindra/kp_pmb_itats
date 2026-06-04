<?php
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=data_department_report.xls");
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
												<th>Jurusan</th>
												<th>Daftar</th>
                                              	<th>D-Reguler</th>
                                              	<th>D-RPL</th>
												<th>Daftar Ulang</th>
                                              	<th>DU Reguler</th>
                                              	<th>DU RPL</th>
												<th>Belum Daftar Ulang</th>
												<th>Daftar Ulang (Belum Bayar)</th>
											</tr>
									</thead>
									<tbody>
											<?php
											$j = 1;
											$d = 0;
											$jdu = 0;
											$bdu = 0;
											$dubb = 0;
                                          	$r = 0;
                                          	$rpl = 0;
                                          
                                          	$dr = 0;
                                          	$drpl = 0;
											foreach ($daftar_mhs->result_array() as $i) :

											?>
												<tr>
													<td><?php echo $j; ?></td>
                                                  <td><b><?php echo $i['nama_jurusan']; ?></b></td>
													<td><label style="color: green;"><b><?php echo $i['daftar']; ?></b></label></td>
                                                  	<td><label style="color: blue;"><b><?php echo $i['daftar_reg']; ?></b></label></td>
                                                  	<td><label style="color: blue;"><b><?php echo $i['daftar_rpl']; ?></b></label></td>

													<td><label style="color: green;"><b><?php echo $i['jml_daftar_ulang']; ?></b></label></td>
                                                  	<td><label style="color: blue;"><b><?php echo $i['jml_daftar_ulang_reg']; ?></b></label></td>
                                                  	<td><label style="color: blue;"><b><?php echo $i['jml_daftar_ulang_rpl']; ?></b></label></td>
                                                  <td><label style="color: red;"><b><?php echo $i['belum_daftar_ulang']; ?></b></label></td>
													<td><label style="color: red;"><b><?php echo $i['daftar_ulang_blm_bayar']; ?></b></label></td>
												</tr>



											<?php
												$d = $d + $i['daftar'];
												$jdu = $jdu + $i['jml_daftar_ulang'];
												$bdu = $bdu + $i['belum_daftar_ulang'];
												$dubb = $dubb + $i['daftar_ulang_blm_bayar'];
                                          		$r = $r + $i['jml_daftar_ulang_reg'];
                                          		$rpl = $rpl + $i['jml_daftar_ulang_rpl'];
                                          		$dr = $dr + $i['daftar_reg'];
                                          		$drpl = $drpl + $i['daftar_rpl'];
                                          		
                                          
												$j++;
											endforeach;
											?>

											<tr>
												<td></td>
												<td><b>Total</b></td>
												<td style="color: blue;"><b><?php echo $d; ?></b></td>
												<td style="color: blue;"><b><?php echo $dr; ?></b></td>
                                              	<td style="color: blue;"><b><?php echo $drpl; ?></b></td>
												<td style="color: blue;"><b><?php echo $jdu; ?></b></td>
                                              	<td style="color: blue;"><b><?php echo $r; ?></b></td>
                                              	<td style="color: blue;"><b><?php echo $rpl; ?></b></td>
												<td style="color: blue;"><b><?php echo $bdu; ?></b></td>
												<td style="color: blue;"><b><?php echo $dubb; ?></b></td>
											</tr>

										</tbody>
								</table>