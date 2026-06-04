<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=data_department_report.xls");
?>

<style>
  table,
  th,
  td {
    border: 1px solid black !important;
    border-collapse: collapse;
  }
</style>

<table class="table table-nomargin dataTable dataTable-reorder">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <?php if (isset($duis)): ?>
        <th>NPM</th>
      <?php endif; ?>
      <th>Jurusan</th>
      <?php if (isset($jeniskul)): ?>
        <th>Kelas</th>
      <?php endif; ?>
      <th>Jenis Kelamin</th>
      <th>WNA</th>
      <th>Email</th>
      <th>NoTelp</th>
      <th>Alamat</th>
      <th>Provinsi</th>
      <th>Asal Sekolah</th>
      <th>Status Sekolah</th>
      <th>Nama Sekolah</th>
      <th>Kota Sekolah</th>
      <th>Waktu DA / DU</th>
      <th>Kategori Rpl</th>
      <th>Jalur</th>
      <th>Kelas</th>
    </tr>
  </thead>
  <tbody>
    <?php $j = 1;
    foreach ($datauser->result_array() as $key):
      ?>
      <tr>
        <td><?php echo $j; ?></td>
        <td><?php echo $key['fullname']; ?></td>
        <?php if (isset($duis)): ?>
          <td><?php echo $key['npm']; ?></td>
        <?php endif; ?>
        <td><?php echo $key['nama_jurusan']; ?></td>
        <?php if (isset($jeniskul)): ?>
          <td><?php echo $key['jadwal_perkuliahan'] != 1 ? 'Pagi' : 'Malam'; ?></td>
        <?php endif; ?>
        <td><?php echo $key['jenis_kelamin']; ?></td>
        <td>
          <?php
          if (empty($key['kewarganegaraan'])) {
            echo '-';
          } else if ($key['kewarganegaraan'] == 1) {
            echo 'WNI';
          } else if ($key['kewarganegaraan'] == 2) {
            echo 'WNA';
          } else if ($key['kewarganegaraan'] == 3) {
            echo 'WNI Keturunan';
          } else {
            echo '-';
          }
          ?>
        </td>
        <td><?php echo $key['email']; ?></td>
        <td><?php
        $phoneNumber = $key['telp'];
        if (substr($key['telp'], 0, 1) === '0') {
          $internationalNumber = "'" . '+62' . substr($phoneNumber, 1);
          echo $internationalNumber;
        } else {
          echo "'" . $phoneNumber;
        }
        ?></td>
        <td><?php echo $key['alamat'] ?? "-"; ?></td>
        <td><?php echo $key['provinsi'] ?? "-"; ?></td>
        <td><?php echo $key['nama_sekolah'] ?? "-"; ?></td>
        <td><?php echo $key['jenis_sekolah']; ?></td>
        <td>
          <?php
          if (empty($key['status_sekolah'])) {
            echo '-';
          } else if ($key['status_sekolah'] == 1) {
            echo 'Negeri';
          } else if ($key['status_sekolah'] == 2) {
            echo 'Swasta';
          } else {
            echo '-';
          }
          ?>
        </td>

        <td><?php echo $key['kota_sekolah'] ?? '-'; ?></td>
        <td><?php if (!empty($key['waktu'])) {
          echo $key['waktu'];
        } else if (!empty($key['tgl_daftar'])) {
          echo $key['tgl_daftar'];
        } else {
          echo '-';
        }
        ?></td>
        <td><?php echo $key['jenis_rpl'] ?? '-'; ?></td>
        <td>
          <?php echo !empty($key['jalur']) ? $key['jalur'] : 'reguler'; ?>
        </td>
        <?php if (isset($key['jadwal_perkuliahan'])): ?>

          <td><?php echo $key['jadwal_perkuliahan'] == 1 ? 'Pagi' : 'Malam'; ?></td>
        <?php endif; ?>

      </tr>
      <?php $j++;
    endforeach;
    ?>
  </tbody>
</table>