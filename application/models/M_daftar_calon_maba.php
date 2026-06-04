<?php

class M_daftar_calon_maba extends CI_Model
{
    public function get_maba_detail_for_voucher($id_maba_daftar)
    {
        return $this->db->query("
            SELECT m.*, a.nama as fullname, a.telp, a.email, a.kode_voucher
            FROM maba_daftar m
            JOIN akun_calon_maba a ON a.id_akun_calon_maba = m.id_akun_calon_maba
            WHERE m.id_maba_daftar = ?
        ", array($id_maba_daftar))->row();
    }

    public function getTahunAktif()
    {
        $this->db->from('pmb_tahun_ajaran');
        $this->db->where('status_aktif', 1);

        return $this->db->get()->result();
    }

    public function getTahunFilterAktif()
    {
        $this->db->from('pmb_tahun_ajaran');
        $this->db->where('kode_npm', date('Y'));

        return $this->db->get()->result();
    }

    public function getTahunAjaran()
    {
        $this->db->from('pmb_tahun_ajaran');

        return $this->db->get()->result();
    }

    public function getTahunAjaranSync()
    {
        $this->db->from('pmb_tahun_ajaran');
        $this->db->where('status_aktif', 1);
        $this->db->order_by('kode_npm', 'DESC');
        $this->db->order_by('id_pmb_periode', 'ASC');

        return $this->db->get()->result();
    }


    public function getTahunAjaranDist()
    {
        $query = $this->db->query('SELECT DISTINCT kode_npm FROM pmb_tahun_ajaran');
        return $query->result();
    }

    public function getTahunAjaranAktifReg()
    {
        $hasil = $this->db->query("SELECT * FROM pmb_tahun_ajaran WHERE status_aktif = 1")->row_array();
        return $hasil;
    }

    public function getTahunAjaranAktifRPL()
    {
        $hasil = $this->db->query("SELECT * FROM pmb_tahun_ajaran WHERE status_aktif = 2")->row_array();
        return $hasil;
    }

    public function getPeriode()
    {
        $hasil = $this->db->query("SELECT * from pmb_periode");
        return $hasil;
    }

    public function getBuktiBayarDaftarUlangOld($akunId)
    {
        return $this->db->query("SELECT file_konfirmasi_pembayaran FROM maba_daftar_ulang WHERE id_akun_calon_maba = ?", array($akunId));
    }

    public function list_calon_maba()
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.status = 0 and f.jalur != 'RPL' and a.tgl_daftar >= '" . $tahunAktif[0]->tanggal_mulai . "' and a.tgl_daftar <= '" . $tahunAktif[0]->tanggal_selesai . "' order by a.tgl_daftar desc");
        return $hasil;
    }

    public function list_calon_maba_filter($start, $end)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.status = 0 and f.jalur != 'RPL' and a.tgl_daftar >= '" . $start . "' and a.tgl_daftar <= '" . $end . "' order by a.tgl_daftar desc");
        return $hasil;
    }

    public function list_daftar_ulang_keuangan_filter($start, $end, $type = null)
    {
        $query = "
            SELECT 
                a.id_maba_daftar, a.tgl_daftar, a.fullname, 
                b.id_jurusan, b.nama_jurusan, 
                d.jenis_kuliah, 
                e.jenis_sekolah, 
                f.nama_sekolah,
                a.id_akun_calon_maba, 
                g.status, g.jalur, 
                f.npm, 
                s.spp_awal, s.spp_akhir, 
                k.tipe_rpl, 
                f.selesai_konversi, f.setuju_konversi, 
                f.waktu
            FROM maba_daftar_ulang AS f
            JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
            JOIN pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
            JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
            JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
            JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN kategori_rpl AS k ON k.id_kategori_rpl = a.id_kategori_rpl
            LEFT JOIN pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba
            WHERE f.npm IS NOT NULL
            AND f.npm <> ''
            AND f.waktu >= '$start'
            AND f.waktu <=  '$end'
            ORDER BY waktu DESC;
        ";

        return $this->db->query($query);
    }


    public function list_calon_maba_jurusan($id_jurusan)
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jurusan = '" . $id_jurusan . "' AND a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.status = 0 and f.jalur != 'RPL' and a.tgl_daftar >= '" . $tahunAktif[0]->tanggal_mulai . "' and a.tgl_daftar <= '" . $tahunAktif[0]->tanggal_selesai . "' order by a.tgl_daftar desc");
        return $hasil;
    }

    public function list_calon_maba_filter_jurusan($start, $end, $id_jurusan)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, f.jalur, a.status_daftar FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jurusan = '" . $id_jurusan . "' AND a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.status = 0 and f.jalur != 'RPL' and a.tgl_daftar >= '" . $start . "' and a.tgl_daftar <= '" . $end . "' order by a.tgl_daftar desc");
        return $hasil;
    }

    public function upload()
    {
        $fullname = $this->input->post('fullname');

        $config['upload_path'] = './dokumen/';
        $config['allowed_types'] = 'jpg|png|jpeg|pdf';
        $config['max_size'] = '10000';
        $config['remove_space'] = TRUE;
        $fn = preg_replace('/[^A-Za-z0-9]/', '', $fullname);
        $config['file_name'] = $fn;

        $this->load->library('upload', $config); // Load konfigurasi uploadnya
        if ($this->upload->do_upload('dtr')) { // Lakukan upload dan Cek jika proses upload berhasil
            // Jika berhasil :
            $return = array('result' => 'success', 'file' => $this->upload->data(), 'error' => '');
            return $return;
        } else {
            // Jika gagal :
            $return = array('result' => 'failed', 'file' => '', 'error' => $this->upload->display_errors());
            return $return;
        }
    }

    public function list_calon_maba_all($tgl1, $tgl2)
    {
        $hasil = $this->db->query(
            "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname,
            b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, 
            a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, f.jalur 
            FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f 
            where a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan 
            and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba 
            and date(a.tgl_daftar) between '$tgl1' and '$tgl2' 
            order by tgl_daftar desc;"
        );
        return $hasil;
    }

    public function list_daftar_ulang_all($tgl1, $tgl2)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, 
        a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, 
        f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.npm, f.dusun, f.kelurahan, 
        f.kecamatan, f.kota, f.provinsi, f.jurusan_sekolah, f.kota_sekolah, 
        f.nama_ayah, f.pekerjaan_ayah, f.nama_ibu, f.pekerjaan_ibu, g.jalur, s.spp_awal, s.spp_akhir
        FROM maba_daftar_ulang as f
        INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
        INNER JOIN pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
        INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
        INNER JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
        INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
        LEFT JOIN pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba 
        WHERE date(f.waktu) between '$tgl1' and '$tgl2'
        order by f.waktu");

        return $hasil;
    }

    public function list_daftar_ulang_all_table_pantau($tgl1, $tgl2, $npmaktif)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, 
        a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, 
        f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.npm, f.waktu, f.dusun, f.kelurahan, 
        f.kecamatan, f.kota, f.provinsi, f.jurusan_sekolah, f.kota_sekolah, 
        f.nama_ayah, f.pekerjaan_ayah, f.nama_ibu, f.pekerjaan_ibu, g.jalur, s.spp_awal, s.spp_akhir
        FROM maba_daftar_ulang as f
        INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
        INNER JOIN pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
        INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
        INNER JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
        INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
        LEFT JOIN pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba 
        WHERE date(f.waktu) between '$tgl1' and '$tgl2' 
        AND substr(f.npm,4,4) = '$npmaktif'
        order by f.waktu");

        return $hasil;
    }


    public function list_daftar_ulang_saja_table_pantau($tgl1, $tgl2, $npmaktif)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, 
        a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, 
        f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.npm, f.waktu, f.dusun, f.kelurahan, 
        f.kecamatan, f.kota, f.provinsi, f.jurusan_sekolah, f.kota_sekolah, 
        f.nama_ayah, f.pekerjaan_ayah, f.nama_ibu, f.pekerjaan_ibu, g.jalur, s.spp_awal, s.spp_akhir
        FROM maba_daftar_ulang as f
        INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
        inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
        INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
        inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
        INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
        left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba 
        where date(f.waktu) between '$tgl1' and '$tgl2'
        order by f.waktu");

        return $hasil;
    }

    public function list_month_table_pantau_old($tgl1, $tgl2, $npmaktif)
    {
        $hasil = $this->db->query("SELECT DATE_FORMAT(mb.tgl_daftar, '%m-%Y') AS bulan_tahun, count(mb.id_maba_daftar) as jumlah_maba_daftar,
		(select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
		and npm = '' and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m')) as daftar_ulang_belum_bayar,
		(select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
        and substr(npm,4,4) = '$npmaktif' and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m')) as daftar_ulang_fix,
        (select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
        and substr(npm,4,4) = '$npmaktif' and (substr(npm,11,1) = '0' or substr(npm,11,1) = '1') and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m')) as daftar_ulang_fix_reg,
        (select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
        and substr(npm,4,4) = '$npmaktif' and (substr(npm,11,1) = '8' or substr(npm,11,1) = '9') and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m')) as daftar_ulang_fix_rpl
		from maba_daftar as mb WHERE date(mb.tgl_daftar) between '$tgl1' and '$tgl2' and approve_status = 1
		group by month(mb.tgl_daftar), year(mb.tgl_daftar);");

        return $hasil;
    }

    public function list_month_table_pantau($tgl1, $tgl2, $npmaktif)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "(substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "(substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                //$addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }

        $hasil = $this->db->query("SELECT DATE_FORMAT(mb.tgl_daftar, '%m-%Y') AS bulan_tahun, count(mb.id_maba_daftar) as jumlah_maba_daftar,
		(select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
		and npm = '' and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m')) as daftar_ulang_belum_bayar,
        (select count(md.id_maba_daftar) from maba_daftar as md, akun_calon_maba as acm where md.tgl_daftar between '$tgl1' and '$tgl2' 
		and month(md.tgl_daftar) =  DATE_FORMAT(mb.tgl_daftar, '%m') and md.id_akun_calon_maba = acm.id_akun_calon_maba and 
        (acm.jalur = 'T' or acm.jalur = 'RPL') and md.approve_status = 1) as daftar_awal_rpl,
        (select count(md.id_maba_daftar) from maba_daftar as md, akun_calon_maba as acm where md.tgl_daftar between '$tgl1' and '$tgl2' 
		and month(md.tgl_daftar) =  DATE_FORMAT(mb.tgl_daftar, '%m') and md.id_akun_calon_maba = acm.id_akun_calon_maba and 
        (acm.jalur = '' or acm.jalur = 'P' or acm.jalur = 'U' or acm.jalur = 'C') and md.approve_status = 1) as daftar_awal_umum,
		(select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
        and $addquery and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m') and npm != '') as daftar_ulang_fix,
        (select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
        and $addquery and (substr(npm,11,1) = '0' or substr(npm,11,1) = '1') and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m')) as daftar_ulang_fix_reg,
        (select count(id_maba_daftar_ulang) from maba_daftar_ulang where waktu between '$tgl1' and '$tgl2' 
        and $addquery and (substr(npm,11,1) = '8' or substr(npm,11,1) = '9') and month(waktu) =  DATE_FORMAT(mb.tgl_daftar, '%m')) as daftar_ulang_fix_rpl
		FROM  maba_daftar as mb 
        WHERE date(mb.tgl_daftar) between '$tgl1' and '$tgl2' and approve_status = 1
		group by month(mb.tgl_daftar), year(mb.tgl_daftar), mb.tgl_daftar;");

        return $hasil;
    }
 
    public function akun_calon_maba()
    {
        $hasil = $this->db->query("SELECT * from akun_calon_maba limit 10");
        return $hasil;
    }

    public function list_tahun_ajaran()
    {
        $hasil = $this->db->query("SELECT * from pmb_tahun_ajaran");
        return $hasil;
    }

    public function list_tabel_pantau()
    {
        $hasil = $this->db->query("SELECT a.nama_jurusan, (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and b.npm != '') as jml_daftar_ulang, (SELECT count(*) from maba_daftar as c where c.jurusan = a.id_jurusan and c.id_akun_calon_maba not in (select d.id_akun_calon_maba from maba_daftar_ulang as d)) as belum_daftar_ulang, (SELECT COUNT(*) from maba_daftar as e where e.jurusan = a.id_jurusan) as daftar, (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and b.npm = '') as daftar_ulang_blm_bayar from pmb_jurusan as a order by jml_daftar_ulang desc");
        return $hasil;
    }

    public function list_tabel_pantau_filter($start, $end, $npmaktif)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {

            $addquery = "AND (substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND (substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                //$addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }
        $hasil = $this->db->query("
			SELECT a.id_jurusan, a.nama_jurusan, 
			(SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan $addquery
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as jml_daftar_ulang,

            (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and (substr(b.npm,11,1) = '1' or substr(b.npm,11,1) = '0') $addquery
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as jml_daftar_ulang_reg,
            (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and (substr(b.npm,11,1) = '9' or substr(b.npm,11,1) = '8') $addquery
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as jml_daftar_ulang_rpl,

            (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan $addquery
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "' AND b.jadwal_perkuliahan = 1) as jml_daftar_ulang_pagi,
            (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan $addquery
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "' AND b.jadwal_perkuliahan = 2) as jml_daftar_ulang_malam,
            
			(SELECT count(c.id_maba_daftar) from maba_daftar as c where c.jurusan = a.id_jurusan and c.status_daftar = 1
            AND c.id_akun_calon_maba not in (select d.id_akun_calon_maba from maba_daftar_ulang as d)
			AND DATE(c.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as belum_daftar_ulang, 
            
			(SELECT COUNT(*) from maba_daftar as e where e.jurusan = a.id_jurusan AND e.approve_status = 1 AND e.status_daftar = 1
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar,
            
            (SELECT COUNT(*) from maba_daftar as e inner join akun_calon_maba as acm on acm.id_akun_calon_maba = e.id_akun_calon_maba where e.jurusan = a.id_jurusan
            AND e.approve_status = 1
            and e.status_daftar = 1 and (acm.jalur = '' or acm.jalur = 'U' or acm.jalur = 'P' or acm.jalur = 'C') and e.jurusan not in (19, 20)
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar_reg,

            (SELECT COUNT(*) from maba_daftar as e inner join akun_calon_maba as acm on acm.id_akun_calon_maba = e.id_akun_calon_maba where e.jurusan = a.id_jurusan
            AND e.approve_status = 1
            and (acm.jalur = 'T' or acm.jalur = 'RPL' or e.jurusan in (19, 20)) and e.status_daftar = 1
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar_rpl,
            
			(SELECT count(*) from maba_daftar_ulang as b, maba_daftar as md where a.id_jurusan = b.jurusan and (b.npm = '' or b.npm is null) 
            and b.id_akun_calon_maba = md.id_akun_calon_maba
			AND DATE(md.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar_ulang_blm_bayar,

            (SELECT count(*) from maba_daftar as e where e.jurusan = a.id_jurusan 
            AND e.approve_status != 1
            AND DATE(e.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar_awal_blm_bayar
			
            from pmb_jurusan as a order by a.urutan ASC
			");

        return $hasil;
    }
    public function list_table_pantau_detail($start, $end, $npmaktif, $jurusan)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {

            $addquery = "AND (substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND (substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                //$addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }
        $hasil = $this->db->query("
			SELECT a.id_jurusan, a.nama_jurusan, 
			(SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan $jurusan
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as jml_daftar_ulang,
            (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and (substr(b.npm,11,1) = '1' or substr(b.npm,11,1) = '0') $addquery
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as jml_daftar_ulang_reg,
            (SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and (substr(b.npm,11,1) = '9' or substr(b.npm,11,1) = '8') $addquery
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as jml_daftar_ulang_rpl,
			(SELECT count(*) from maba_daftar as c where c.jurusan = a.id_jurusan and c.approve_status = 1
            AND c.id_akun_calon_maba not in (select d.id_akun_calon_maba from maba_daftar_ulang as d)
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as belum_daftar_ulang, 
			(SELECT COUNT(*) from maba_daftar as e where e.jurusan = a.id_jurusan and e.approve_status = 1
            AND e.status_daftar = 1 AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar,
            (SELECT COUNT(*) from maba_daftar as e inner join akun_calon_maba as acm on acm.id_akun_calon_maba = e.id_akun_calon_maba where e.jurusan = a.id_jurusan
            and e.approve_status = 1 AND e.status_daftar = 1  and (acm.jalur = '' or acm.jalur = 'U' or acm.jalur = 'P' or acm.jalur = 'C' or acm.jalur = '12345')
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar_reg,
            (SELECT COUNT(*) from maba_daftar as e inner join akun_calon_maba as acm on acm.id_akun_calon_maba = e.id_akun_calon_maba where e.jurusan = a.id_jurusan
            and (acm.jalur = 'T' or acm.jalur = 'RPL') and e.approve_status = 1 AND e.status_daftar = 1
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar_rpl,
			(SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and (b.npm IS NULL OR b.npm = '')
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as daftar_ulang_blm_bayar 
			from pmb_jurusan as a order by jml_daftar_ulang desc
			");

        return $hasil;
    }

    public function list_maba_by_jenis_sekolah($start, $end, $periode, $npmaktif)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "AND substr(du.npm,4,4) = '$npmaktif[0]'";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND (substr(du.npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery .= " OR substr(du.npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery .= " OR substr(du.npm,4,4) = '$npmaktif[$i]'";
                }
            }
        }

        $hasil = $this->db->query("
            SELECT 
                js.jenis_sekolah,
                SUM(CASE WHEN m.tgl_daftar IS NOT NULL THEN 1 ELSE 0 END) AS daftar_awal,
                SUM(CASE WHEN du.waktu IS NOT NULL $addquery THEN 1 ELSE 0 END) AS daftar_ulang
            FROM 
                pmb_jenis_sekolah as js
            LEFT JOIN 
                maba_daftar as m ON js.id_jenis_sekolah = m.asal_sekolah 
                AND m.approve_status = 1 
                AND DATE(m.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'
            LEFT JOIN 
                maba_daftar_ulang as du ON m.id_akun_calon_maba = du.id_akun_calon_maba 
                AND DATE(du.waktu) BETWEEN '" . $start . "' AND '" . $end . "'
            GROUP BY 
                js.jenis_sekolah
        ");

        return $hasil;
    }

    public function list_tabel_pantau_filter_chart($start, $end)
    {
        $hasil = $this->db->query("
			SELECT  a.id_jurusan, a.nama_jurusan, 
			(SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and b.npm != ''
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "') as jml_daftar_ulang,
			(SELECT count(*) from maba_daftar as c 
			where c.jurusan = a.id_jurusan and c.id_akun_calon_maba not in (select d.id_akun_calon_maba from maba_daftar_ulang as d)
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "')
			as belum_daftar_ulang, 
			(SELECT COUNT(*) from maba_daftar as e where e.jurusan = a.id_jurusan
			AND DATE(tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "') as daftar, 
			(SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and b.npm = ''
			AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "')
			as daftar_ulang_blm_bayar 
			from pmb_jurusan as a where a.id_jurusan not in (10,11) order by a.id_jurusan asc
			");
        return $hasil;
    }

    //query detail daftar awal
    public function detail_Daftar_tablePantau($jurusan, $start, $end, $monthly = false)
    {
        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname,a.kota_sekolah, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar, acm.jalur
              FROM maba_daftar as a
              INNER JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
              LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              INNER JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
              WHERE a.jurusan = " . $jurusan . " 
              AND a.approve_status = 1 AND a.status_daftar = 1 AND 
              DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, a.kota_sekolah, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar, acm.jalur
              FROM maba_daftar as a
              INNER JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
              LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              INNER JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
              AND a.approve_status = 1 AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        }
        return $hasil;
    }

    //query detail daftar reguler
    public function detail_DReguler_tablePantau($jurusan, $start, $end, $monthly = false)
    {
        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname,a.kota_sekolah, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar
              FROM maba_daftar as a
              INNER JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
               LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              INNER JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
              WHERE a.jurusan = " . $jurusan . "
              AND a.approve_status = 1 
              AND a.status_daftar = 1 
              AND (acm.jalur = '' or acm.jalur = 'U' OR acm.jalur = 'P' OR acm.jalur = 'C' or acm.jalur = '12345') 
              AND a.jurusan not in (19, 20)
              AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname,a.kota_sekolah, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar
              FROM maba_daftar as a
              INNER JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
               LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              INNER JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
              AND a.approve_status = 1 AND (acm.jalur = '' or acm.jalur = 'U' OR acm.jalur = 'P' OR acm.jalur = 'C' or acm.jalur = '12345') and a.jurusan not in (19, 20)
              AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        }
        return $hasil;
    }

    //query detail daftar RPL
    public function detail_DRPL_tablePantau($jurusan, $start, $end, $monthly = false)
    {
        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname, a.kota_sekolah, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah,a.nama_sekolah, a.tgl_daftar
              FROM maba_daftar as a
              INNER JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
              LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              INNER JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
              WHERE a.jurusan = " . $jurusan . "
              AND (acm.jalur = 'T' or acm.jalur = 'RPL' or a.jurusan in (19, 20)) and a.approve_status = 1 AND a.status_daftar = 1
              AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, a.kota_sekolah, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar
              FROM maba_daftar as a
              INNER JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
              LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              INNER JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
              WHERE (acm.jalur = 'T' or acm.jalur = 'RPL' or a.jurusan in (19, 20)) and a.approve_status = 1
              AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        }
        return $hasil;
    }

    //query detail daftar ulang    
    public function detail_DaftarUlang_tablePantau($jurusan, $start, $end, $npmaktif, $monthly = false)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "(substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "(substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                //$addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }

        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname, a.jadwal_perkuliahan, b.kota_sekolah, b.npm, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu, b.provinsi, b.status_sekolah, b.kewarganegaraan
            
        	FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
			WHERE b.jurusan = " . $jurusan . " and b.npm != '' AND $addquery
			AND DATE(b.waktu) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, a.jadwal_perkuliahan, b.kota_sekolah, b.npm, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu, b.provinsi, b.status_sekolah, b.kewarganegaraan
            FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
            WHERE b.npm != '' AND $addquery
			AND date(b.waktu) between '$start' and '$end'");
        }
        return $hasil;
    }

    public function detail_DaftarUlang_tablePantau_chart($jurusan, $start, $end, $npmaktif, $monthly = false)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "(substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "(substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                //$addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }

        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu
        	FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
            WHERE b.jurusan = " . $jurusan . " and b.npm != '' AND $addquery
			AND DATE(b.waktu) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu          
            FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
            WHERE b.npm != '' AND $addquery
			AND date(b.waktu) between '$start' and '$end'");
        }
        return $hasil;
    }

    public function detail_table_chart_by_jadwal_kuliah($jurusan, $start, $end, $npmaktif, $monthly = false)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "AND substr(npm,4,4) = '$npmaktif[0]'";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND (substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery .= " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery .= " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
            }
        }

        $query = "
        SELECT 
            bulan,
            SUM(daftar_awal_pagi) AS daftar_awal_pagi,
            SUM(daftar_awal_malam) AS daftar_awal_malam,
            SUM(daftar_ulang_pagi) AS daftar_ulang_pagi,
            SUM(daftar_ulang_malam) AS daftar_ulang_malam
        FROM (
            SELECT 
                DATE_FORMAT(md.tgl_daftar, '%m-%Y') AS bulan, 
                COUNT(CASE 
                        WHEN jadwal_perkuliahan = 1 
                        AND DATE(md.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "' 
                        AND approve_status = 1 
                        AND jurusan = '" . $jurusan . "' 
                        THEN id_maba_daftar 
                     END) AS daftar_awal_pagi,
                COUNT(CASE 
                        WHEN jadwal_perkuliahan = 2 
                        AND DATE(md.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "' 
                        AND approve_status = 1 
                        AND jurusan = '" . $jurusan . "' 
                        THEN id_maba_daftar 
                     END) AS daftar_awal_malam,
                0 AS daftar_ulang_pagi,
                0 AS daftar_ulang_malam
            FROM 
                maba_daftar md
            WHERE 
                DATE(md.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'
            GROUP BY 
                bulan

            UNION ALL
    
            SELECT 
                DATE_FORMAT(mu.waktu, '%m-%Y') AS bulan, 
                0 AS daftar_awal_pagi,
                0 AS daftar_awal_malam,
                COUNT(CASE 
                        WHEN jadwal_perkuliahan = 1 
                        AND DATE(mu.waktu) BETWEEN '" . $start . "' AND '" . $end . "' 
                        AND jurusan = '" . $jurusan . "' 
                        " . $addquery . " 
                        THEN id_maba_daftar_ulang 
                     END) AS daftar_ulang_pagi,
                COUNT(CASE 
                        WHEN jadwal_perkuliahan = 2 
                        AND DATE(mu.waktu) BETWEEN '" . $start . "' AND '" . $end . "' 
                        AND jurusan = '" . $jurusan . "' 
                        " . $addquery . " 
                        THEN id_maba_daftar_ulang 
                     END) AS daftar_ulang_malam
            FROM 
                maba_daftar_ulang mu
            WHERE 
                DATE(mu.waktu) BETWEEN '" . $start . "' AND '" . $end . "'
            GROUP BY 
                bulan
        ) AS combined
        GROUP BY 
            bulan
        ORDER BY 
            STR_TO_DATE(bulan, '%m-%Y') ASC
    ";

        return $this->db->query($query)->result_array();
    }


    public function detail_DaftarUlangJenisKul_tablePantau($start, $end, $npmaktif, $jenis)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "AND (substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND (substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
            }
        }

        if ($jenis == 'PAGI') {
            $hasil = $this->db->query("SELECT a.fullname, b.npm, b.kewarganegaraan, c.nama_jurusan, b.jadwal_perkuliahan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu
        	FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
            WHERE b.jadwal_perkuliahan = 1 AND b.npm != '' $addquery
			AND DATE(b.waktu) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, b.npm, b.kewarganegaraan, c.nama_jurusan, b.jadwal_perkuliahan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu
            FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
            WHERE b.jadwal_perkuliahan = 2 AND b.npm != '' $addquery
			AND DATE(b.waktu) BETWEEN '$start' and '$end'");
        }
        return $hasil;
    }

    //query detail daftar ulang reguler
    public function detail_DaftarUlangReguler_tablePantau($jurusan, $start, $end, $npmaktif, $monthly = false)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "AND(substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND(substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                // $addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }
        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname, b.kota_sekolah, a.jadwal_perkuliahan, b.npm, b.kewarganegaraan, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu
              FROM maba_daftar as a
              LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
              JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
              JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
              WHERE b.jurusan = " . $jurusan . " and b.npm != ''
              AND (substr(b.npm,11,1) = '1' or substr(b.npm,11,1) = '0') $addquery
              AND DATE(b.waktu) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, b.npm, b.kota_sekolah, b.kewarganegaraan, a.jadwal_perkuliahan, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu
                FROM maba_daftar as a
                LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
                JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
                JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
                JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba 
                WHERE b.npm != '' AND (substr(b.npm,11,1) = '0' OR substr(b.npm,11,1) = '1') $addquery  
                AND DATE(b.waktu) between '$start' AND '$end'");
        }
        return $hasil;
    }

    //query detail daftar ulang RPL
    public function detail_DaftarUlangRPL_tablePantau($jurusan, $start, $end, $npmaktif, $monthly = false)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "(substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "(substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                //$addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }
        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname,b.npm, b.kota_sekolah, b.kewarganegaraan, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu
              FROM maba_daftar as a
              LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
              JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
              JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
              JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
              WHERE b.jurusan = " . $jurusan . " and b.npm != ''
              AND (substr(b.npm,11,1) = '9' or substr(b.npm,11,1) = '8') AND $addquery
              AND DATE(waktu) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("
                SELECT 
                    a.fullname,
                    b.npm,
                    b.kota_sekolah,
                    b.kewarganegaraan,
                    c.nama_jurusan,
                    acm.jenis_kelamin,
                    a.alamat,
                    acm.email,
                    acm.telp,
                    k.jenis_sekolah,
                    b.nama_sekolah,
                    b.waktu,
                    krpl.jenis_rpl
                FROM 
                    maba_daftar_ulang AS b
                JOIN 
                    maba_daftar AS a ON a.id_akun_calon_maba = b.id_akun_calon_maba
                LEFT JOIN 
                    pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
                JOIN 
                    akun_calon_maba AS acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
                JOIN 
                    pmb_jurusan AS c ON b.jurusan = c.id_jurusan
                LEFT JOIN 
                    kategori_rpl AS krpl ON krpl.id_kategori_rpl = a.id_kategori_rpl
                WHERE 
                    b.npm != '' 
                    AND (SUBSTR(b.npm, 11, 1) = '8' OR SUBSTR(b.npm, 11, 1) = '9') 
                    AND $addquery 
                    AND DATE(b.waktu) BETWEEN '$start' AND '$end'
            ");
        }
        return $hasil;
    }

    //query detail belum daftar ulang
    public function detail_BelumDaftarUlang_tablePantau($jurusan, $start, $end, $monthly = false)
    {
        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar, acm.jalur
        	FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE a.jurusan = " . $jurusan . "
            AND a.approve_status = 1
            AND a.id_akun_calon_maba not in (select d.id_akun_calon_maba from maba_daftar_ulang as d)
			AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar, acm.jalur
        	FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN pmb_jurusan as c ON c.id_jurusan = a.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE a.approve_status = 1
            AND a.id_akun_calon_maba not in (select d.id_akun_calon_maba from maba_daftar_ulang as d)
			AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'");
        }
        return $hasil;
    }

    //query detail daftar awal belum bayar
    public function detail_DaftaAwalBelumBayar_tablePantau($jurusan, $start, $end, $monthly = false)
    {
        $sql = "SELECT a.fullname, c.nama_jurusan, acm.jenis_kelamin, a.alamat, acm.email, acm.telp, k.jenis_sekolah, a.nama_sekolah, a.tgl_daftar
                FROM maba_daftar as a
                JOIN pmb_jurusan as c ON a.jurusan = c.id_jurusan
                LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
                JOIN akun_calon_maba as acm ON a.id_akun_calon_maba = acm.id_akun_calon_maba
                WHERE a.approve_status != 1
                AND DATE(a.tgl_daftar) BETWEEN '" . $start . "' AND '" . $end . "'";

        // Tambahkan filter jurusan jika tidak null
        if (!is_null($jurusan)) {
            $sql .= " AND a.jurusan = " . intval($jurusan);
        }

        $hasil = $this->db->query($sql);
        return $hasil;
    }


    //query detail daftar ulang belum bayar
    public function detail_DaftaUlangBelumBayar_tablePantau($jurusan, $start, $end, $monthly = false)
    {
        if ($monthly != true) {
            $hasil = $this->db->query("SELECT a.fullname, c.nama_jurusan, acm.jenis_kelamin, b.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu, acm.jalur
			FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE b.jurusan = " . $jurusan . " 
            AND b.npm = '' 
            AND DATE(b.waktu) BETWEEN '" . $start . "' AND '" . $end . "'");
        } else {
            $hasil = $this->db->query("SELECT a.fullname, c.nama_jurusan, acm.jenis_kelamin, b.alamat, acm.email, acm.telp, k.jenis_sekolah, b.nama_sekolah, b.waktu, acm.jalur
			FROM maba_daftar as a
            LEFT JOIN pmb_jenis_sekolah as k ON k.id_jenis_sekolah = a.asal_sekolah
            JOIN maba_daftar_ulang as b ON a.id_akun_calon_maba = b.id_akun_calon_maba
            JOIN pmb_jurusan as c ON c.id_jurusan = b.jurusan
            JOIN akun_calon_maba as acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE b.npm = '' 
            AND DATE(b.waktu) BETWEEN '" . $start . "' AND '" . $end . "'");
        }

        return $hasil;
    }

    public function list_tabel_pantau_filter_chart_all()
    {
        $hasil = $this->db->query("
			SELECT a.nama_jurusan, 
			(SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and b.npm != '') as jml_daftar_ulang,
			(SELECT count(*) from maba_daftar as c 
			where c.jurusan = a.id_jurusan and c.id_akun_calon_maba not in (select d.id_akun_calon_maba from maba_daftar_ulang as d))
			as belum_daftar_ulang, 
			(SELECT COUNT(*) from maba_daftar as e where e.jurusan = a.id_jurusan) as daftar, 
			(SELECT count(*) from maba_daftar_ulang as b where a.id_jurusan = b.jurusan and b.npm = '')
			as daftar_ulang_blm_bayar 
			from pmb_jurusan as a 
            where a.id_jurusan not in (10,11) order by a.id_jurusan asc
			");
        return $hasil;
    }


    public function list_belum_daftar_ulang()
    {
        $hasil = $this->db->query("
            SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, 
            a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, 
            a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, f.email, f.telp 
            FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f 
            WHERE a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah 
            and a.id_akun_calon_maba = f.id_akun_calon_maba 
            and a.id_akun_calon_maba not in (select id_akun_calon_maba from maba_daftar_ulang)");

        return $hasil;
    }

    public function list_belum_daftar_ulang_filter($start, $end)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, 
        e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, f.email, f.telp 
        FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f 
        where a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah 
        and (a.tgl_daftar BETWEEN '" . $start . "' AND '" . $end . "')
        and a.id_akun_calon_maba = f.id_akun_calon_maba and a.id_akun_calon_maba not in (select id_akun_calon_maba from maba_daftar_ulang);");
        return $hasil;
    }

    public function list_belum_daftar_ulang_jurusan($jurusan)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, 
        e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, f.email, f.telp 
        FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jurusan = '" . $jurusan . "' 
        and a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba 
        and a.id_akun_calon_maba not in (select id_akun_calon_maba from maba_daftar_ulang)");
        return $hasil;
    }

    public function list_belum_daftar_ulang_jurusan_filter($jurusan, $start, $end)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, 
        e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, f.email, f.telp 
        FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jurusan = '" . $jurusan . "' 
        and a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah 
        and (a.tgl_daftar BETWEEN '" . $start . "' AND '" . $end . "')
        and a.id_akun_calon_maba = f.id_akun_calon_maba and a.id_akun_calon_maba not in (select id_akun_calon_maba from maba_daftar_ulang)");
        return $hasil;
    }

    public function list_calon_maba_online()
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar,a.status_pembayaran_daftar,a.status_pembayaran_daftar_ulang,a.tanggal_approve_daftar, a.tanggal_approve_daftar_ulang, a.status_verifikasi_pembayaran_daftar_awal, a.status_verifikasi_pembayaran_daftar_ulang, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, a.url_dokumen3, f.jalur, f.kode_voucher, a.status_daftar, mdu.id_maba_daftar_ulang, admin_daftar.username as username_admin_daftar,admin_daftar_ulang.username as username_admin_daftar_ulang, mdu.file_konfirmasi_pembayaran as file_konfirmasi_pembayaran_ulang
            FROM maba_daftar a
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN admin admin_daftar ON admin_daftar.id_admin = a.id_admin
            LEFT JOIN admin admin_daftar_ulang ON admin_daftar_ulang.id_admin = a.admin_approve_ulang_id
            WHERE f.status = 1 
            AND (f.jalur = '' OR f.jalur = 'U')
            and a.tgl_daftar >= '$tahunAktif[0]->tanggal_mulai' 
            and a.tgl_daftar <= '$tahunAktif[0]->tanggal_selesai' 
            ORDER BY a.tgl_daftar DESC");
        return $hasil;
    }

    public function list_pembayaran_daftar_awal_online()
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.status_verifikasi_pembayaran_daftar_awal, a.status_verifikasi_pembayaran_daftar_ulang, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, admin.username, au.username_daftar_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, a.url_dokumen3, f.jalur, a.status_daftar, mdu.id_maba_daftar_ulang, mdu.file_konfirmasi_pembayaran as file_konfirmasi_pembayaran_ulang
            FROM maba_daftar a
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN admin ON admin.id_admin = a.id_admin 
            LEFT JOIN admin au ON admin.id_admin = a.admin_approve_ulang_id 
            WHERE f.status = 1 
            AND f.jalur = ''
            AND CAST(a.tgl_daftar as DATE) >= '$tahunAktif[0]->tanggal_mulai' 
            AND CAST(a.tgl_daftar as DATE) <= '$tahunAktif[0]->tanggal_selesai' 
            ORDER BY a.tgl_daftar DESC");
        return $hasil;
    }
    public function list_pembayaran_daftar_ulang_online()
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.status_verifikasi_pembayaran_daftar_awal, a.status_verifikasi_pembayaran_daftar_ulang, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, admin.username, au.username_daftar_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, a.url_dokumen3, f.jalur, a.status_daftar, mdu.id_maba_daftar_ulang, mdu.file_konfirmasi_pembayaran as file_konfirmasi_pembayaran_ulang
            FROM maba_daftar a
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN admin ON admin.id_admin = a.id_admin 
            LEFT JOIN admin au ON admin.id_admin = a.admin_approve_ulang_id 
            WHERE f.status = 1 
            AND f.jalur = ''
            AND CAST(a.tgl_daftar as DATE) >= '$tahunAktif[0]->tanggal_mulai' 
            AND CAST(a.tgl_daftar as DATE) <= '$tahunAktif[0]->tanggal_selesai' 
            ORDER BY a.tgl_daftar DESC");
        return $hasil;
    }

    public function detail_maba($id_maba_daftar)
    {
        $this->db->select('a.*, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.email, f.jalur, f.kode_voucher, f.status');
        $this->db->from('maba_daftar a');
        $this->db->join('pmb_jurusan b', 'a.jurusan = b.id_jurusan');
        $this->db->join('pmb_jenis_kuliah d', 'a.jadwal_perkuliahan = d.id_jenis_kuliah');
        $this->db->join('pmb_jenis_sekolah e', 'a.asal_sekolah = e.id_jenis_sekolah');
        $this->db->join('akun_calon_maba f', 'a.id_akun_calon_maba = f.id_akun_calon_maba');
        $this->db->where('a.id_maba_daftar', $id_maba_daftar);
        return $this->db->get();
    }


    public function list_calon_maba_online_filter($start, $end, $filter = null)
    {
        $sql = "
        SELECT 
            a.id_maba_daftar,
            a.status_pembayaran_daftar,
            a.status_pembayaran_daftar_ulang,
            a.tanggal_approve_daftar,
            a.tanggal_approve_daftar_ulang,
            a.status_verifikasi_pembayaran_daftar_awal,
            a.status_verifikasi_pembayaran_daftar_ulang,
            a.ktp,
            a.telp,
            f.email,
            a.alamat,
            a.tempat_lahir,
            a.tgl_lahir,
            a.tgl_daftar,
            a.fullname,
            b.nama_jurusan,
            d.jenis_kuliah,
            e.jenis_sekolah,
            a.nama_sekolah,
            a.file_konfirmasi_pembayaran,
            a.approve_status,
            a.approve_status_ulang,
            a.id_akun_calon_maba,
            f.status,
            a.nominal,
            a.url_dokumen,
            a.url_dokumen2,
            a.url_dokumen3,
            f.jalur,
            f.kode_voucher,
            a.status_daftar,
            ANY_VALUE(mdu.id_maba_daftar_ulang) AS id_maba_daftar_ulang,
            ANY_VALUE(admin_daftar.username) AS username_admin_daftar,
            ANY_VALUE(admin_daftar_ulang.username) AS username_admin_daftar_ulang,
            ANY_VALUE(mdu.file_konfirmasi_pembayaran) AS file_konfirmasi_pembayaran_ulang
        FROM maba_daftar a
        INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
        INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
        INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
        INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
        LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
        LEFT JOIN admin admin_daftar ON admin_daftar.id_admin = a.id_admin
        LEFT JOIN admin admin_daftar_ulang ON admin_daftar_ulang.id_admin = a.admin_approve_ulang_id
    ";

        if ($filter == 'sda') {
            $sql .= "
            JOIN file_pembayaran_maba_daftar fmda ON a.id_maba_daftar = fmda.maba_daftar_id
        ";
        } elseif ($filter == 'sdu') {
            $sql .= "
            JOIN file_pembayaran_maba_daftar_ulang fmdu ON a.id_maba_daftar = fmdu.maba_daftar_id
        ";
        }

        $sql .= "
        WHERE f.status = 1
        AND (f.jalur = '' OR f.jalur = 'U')
        AND a.tgl_daftar >= '$start'
        AND a.tgl_daftar <= '$end'
        ";

        if ($filter == 'sda') {
            $sql .= " AND (a.approve_status = 0 OR a.approve_status IS NULL)";
        } elseif ($filter == 'sdu') {
            $sql .= " AND (a.approve_status_ulang = 0 OR a.approve_status_ulang IS NULL)";
        } elseif ($filter == 'sdubp') {
            $sql .= " AND a.approve_status_ulang = 1 AND mdu.id_maba_daftar_ulang IS NULL";
        }

        $sql .= " GROUP BY a.id_maba_daftar";

        // Urutan
        $sql .= " ORDER BY a.tgl_daftar DESC";

        return $this->db->query($sql);
    }



    public function list_pembayaran_daftar_awal_online_filter($start, $end)
    {
        $query = "
            SELECT
                a.id_maba_daftar,
                a.status_verifikasi_pembayaran_daftar_awal,
                a.status_verifikasi_pembayaran_daftar_ulang,
                a.fullname,
                a.nominal,
                mdu.id_maba_daftar_ulang,
                mdu.file_konfirmasi_pembayaran,
                pd_da.nama_pengirim,
                pd_da.tanggal_bayar
            FROM
                maba_daftar a
            INNER JOIN (
                SELECT id_maba_daftar, MAX(tgl_daftar) AS max_tgl
                FROM maba_daftar
                GROUP BY id_maba_daftar
            ) latest ON a.id_maba_daftar = latest.id_maba_daftar AND a.tgl_daftar = latest.max_tgl
            INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN admin ON admin.id_admin = a.id_admin
            LEFT JOIN pembayaran_daftar pd_da ON pd_da.maba_daftar_id = a.id_maba_daftar AND pd_da.jenis_bayar = 'da'

            WHERE
                f.status = 1
                AND (f.jalur = '' OR f.jalur = 'U')
                AND a.tgl_daftar >= '$start'
                AND a.tgl_daftar <= '$end'
                AND (
                    EXISTS (
                        SELECT 1 FROM file_pembayaran_maba_daftar fm
                        WHERE fm.maba_daftar_id = a.id_maba_daftar
                    )
                    OR a.file_konfirmasi_pembayaran != ''
                )
            ORDER BY
                a.tgl_daftar DESC;
        ";

        return $this->db->query($query);
    }


    public function list_pembayaran_daftar_awal_between($date)
    {
        $sql = "SELECT
                a.id_maba_daftar,
                a.status_verifikasi_pembayaran_daftar_awal,
                a.status_verifikasi_pembayaran_daftar_ulang,
                a.fullname,
                acm.email AS email,
                acm.telp AS tel,
                a.nominal,
                mdu.id_maba_daftar_ulang,
                mdu.file_konfirmasi_pembayaran,
                pd_da.nama_pengirim,
                pd_da.tanggal_bayar
            FROM
                maba_daftar a
            INNER JOIN akun_calon_maba acm ON a.id_akun_calon_maba = acm.id_akun_calon_maba
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN admin ON admin.id_admin = a.id_admin
            LEFT JOIN pembayaran_daftar pd_da ON pd_da.maba_daftar_id = a.id_maba_daftar AND pd_da.jenis_bayar = 'da'

            WHERE
                acm.status = 1
                AND (acm.jalur = '' OR acm.jalur = 'U')
                AND DATE(a.tgl_daftar) = '" . $date . "'
                AND (
                    EXISTS (
                        SELECT 1 FROM file_pembayaran_maba_daftar fm
                        WHERE fm.maba_daftar_id = a.id_maba_daftar
                    )
                    OR a.file_konfirmasi_pembayaran != ''
                ) 
            ORDER BY
                a.tgl_daftar DESC";

        return $this->db->query($sql);
    }

    public function list_pembayaran_daftar_awal_by_file_or_tanggal($date)
    {
        $sql = "SELECT
                a.id_maba_daftar,
                a.status_verifikasi_pembayaran_daftar_awal,
                a.status_verifikasi_pembayaran_daftar_ulang,
                a.fullname,
                acm.email AS email,
                acm.telp AS tel,
                a.nominal,
                mdu.id_maba_daftar_ulang,
                mdu.file_konfirmasi_pembayaran,
                pd_da.nama_pengirim,
                pd_da.tanggal_bayar,
                fp.nama_file_pembayaran_maba_daftar,
                fp.created_at AS file_created_at,
                a.tanggal_pembayaran
            FROM
                maba_daftar a
            INNER JOIN akun_calon_maba acm ON a.id_akun_calon_maba = acm.id_akun_calon_maba
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN pembayaran_daftar pd_da ON pd_da.maba_daftar_id = a.id_maba_daftar AND pd_da.jenis_bayar = 'da'
            LEFT JOIN file_pembayaran_maba_daftar fp ON fp.maba_daftar_id = a.id_maba_daftar
            WHERE
                acm.status = 1
                AND fp.nama_file_pembayaran_maba_daftar IS NOT NULL
                AND (
                    (a.tanggal_pembayaran IS NOT NULL AND DATE(a.tanggal_pembayaran) = ?)
                    OR (fp.created_at IS NOT NULL AND DATE(fp.created_at) = ?)
                )
            ORDER BY
                COALESCE(fp.created_at, a.tanggal_pembayaran, a.tgl_daftar) DESC";

        return $this->db->query($sql, array($date, $date));
    }

    public function list_daftar_ulang_paid_by_file_or_waktu($tgl1, $tgl2, $npmaktif)
    {
        $sql = "SELECT
                a.id_maba_daftar,
                a.ktp,
                a.telp,
                a.alamat,
                a.tempat_lahir,
                a.tgl_daftar,
                a.fullname,
                b.nama_jurusan,
                d.jenis_kuliah,
                e.jenis_sekolah,
                a.nama_sekolah,
                a.file_konfirmasi_pembayaran,
                a.approve_status,
                a.approve_status_ulang,
                a.id_akun_calon_maba,
                f.npm,
                f.waktu,
                fpdu.created_at AS file_created_at,
                f.dusun, f.kelurahan, f.kecamatan, f.kota, f.provinsi,
                f.jurusan_sekolah, f.kota_sekolah,
                f.nama_ayah, f.pekerjaan_ayah, f.nama_ibu, f.pekerjaan_ibu,
                g.jalur, s.spp_awal, s.spp_akhir
            FROM maba_daftar_ulang as f
            INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
            INNER JOIN pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
            INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
            INNER JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
            INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN file_pembayaran_maba_daftar_ulang fpdu ON fpdu.maba_daftar_id = a.id_maba_daftar
            WHERE (
                (f.tanggal_pembayaran IS NOT NULL AND DATE(f.tanggal_pembayaran) BETWEEN ? AND ?)
                OR (fpdu.created_at IS NOT NULL AND DATE(fpdu.created_at) BETWEEN ? AND ?)
            )
            AND f.npm IS NOT NULL AND f.npm != ''
            AND fpdu.nama_file_pembayaran_maba_daftar_ulang IS NOT NULL
            ORDER BY COALESCE(fpdu.created_at, f.tanggal_pembayaran, f.waktu) DESC";

        return $this->db->query($sql, array($tgl1, $tgl2, $tgl1, $tgl2));
    }

    public function list_daftar_ulang_paid_by_file_or_waktu_new($tgl1, $tgl2, $npmaktif)
    {
        $sql = "SELECT
                a.id_maba_daftar,
                a.ktp,
                a.telp,
                a.alamat,
                a.tempat_lahir,
                a.tgl_daftar,
                a.fullname,
                b.nama_jurusan,
                d.jenis_kuliah,
                e.jenis_sekolah,
                a.nama_sekolah,
                a.file_konfirmasi_pembayaran,
                a.approve_status,
                a.approve_status_ulang,
                a.id_akun_calon_maba,
                f.npm,
                f.waktu,
                fpdu.created_at AS file_created_at,
                f.dusun, f.kelurahan, f.kecamatan, f.kota, f.provinsi,
                f.jurusan_sekolah, f.kota_sekolah,
                f.nama_ayah, f.pekerjaan_ayah, f.nama_ibu, f.pekerjaan_ibu,
                g.jalur, 
                
                (SELECT MIN(dp.bulan_awal) FROM pembayaran_maba pm
                JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
                JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
                WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_awal,
                
                (SELECT MAX(dp.bulan_akhir) FROM pembayaran_maba pm
                JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
                JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
                WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_akhir

            FROM maba_daftar_ulang as f
            INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
            INNER JOIN pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
            INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
            INNER JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
            INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN file_pembayaran_maba_daftar_ulang fpdu ON fpdu.maba_daftar_id = a.id_maba_daftar
            WHERE (
                (f.tanggal_pembayaran IS NOT NULL AND DATE(f.tanggal_pembayaran) BETWEEN ? AND ?)
                OR (fpdu.created_at IS NOT NULL AND DATE(fpdu.created_at) BETWEEN ? AND ?)
            )
            AND f.npm IS NOT NULL AND f.npm != ''
            AND fpdu.nama_file_pembayaran_maba_daftar_ulang IS NOT NULL
            ORDER BY COALESCE(fpdu.created_at, f.tanggal_pembayaran, f.waktu) DESC";

        return $this->db->query($sql, array($tgl1, $tgl2, $tgl1, $tgl2));
    }

    public function rekap_daftar_awal_by_approve_date($start, $end)
    {
        $sql = "SELECT 
                a.id_maba_daftar, 
                a.fullname, 
                j.nama_jurusan AS nama_jurusan, 
                a.tanggal_approve_daftar,
                a.status_pembayaran_daftar,
                a.nama_sekolah,
                COALESCE(f.kota_sekolah, a.kota_sekolah) as kota_sekolah,
                DATE(a.tanggal_approve_daftar) as tanggal_approve_daftar,
                acm.jalur as jalur
            FROM maba_daftar a
            LEFT JOIN akun_calon_maba acm ON a.id_akun_calon_maba = acm.id_akun_calon_maba
            LEFT JOIN pmb_jurusan j ON a.jurusan = j.id_jurusan
            LEFT JOIN maba_daftar_ulang f ON f.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE a.approve_status = 1
            AND DATE(a.tanggal_approve_daftar) BETWEEN ? AND ?
            ORDER BY a.tanggal_approve_daftar DESC";

        return $this->db->query($sql, array($start, $end));
    }

    public function rekap_daftar_ulang_by_approve_date($start, $end)
    {
        $sql = "SELECT a.id_maba_daftar, a.fullname, j.nama_jurusan, a.tanggal_approve_daftar_ulang,
            a.status_pembayaran_daftar_ulang,
            DATE(a.tanggal_approve_daftar_ulang) as tanggal_approve_daftar_ulang,
            f.npm as npm,
            f.nama_sekolah,
            f.kota_sekolah,
            acm.jalur as jalur
            FROM maba_daftar a
            LEFT JOIN pmb_jurusan j ON a.jurusan = j.id_jurusan
            LEFT JOIN maba_daftar_ulang f ON f.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN akun_calon_maba acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE a.approve_status_ulang = 1
            AND DATE(a.tanggal_approve_daftar_ulang) BETWEEN ? AND ?
            AND (f.npm IS NULL OR f.npm = '' OR DATE(f.npm_created_at) != DATE(a.tanggal_approve_daftar_ulang))
            ORDER BY a.tanggal_approve_daftar_ulang DESC";

        return $this->db->query($sql, array($start, $end));
    }

    public function rekap_npm_by_npm_created_at($start, $end)
    {
        $sql = "SELECT f.id_maba_daftar_ulang, COALESCE(a.fullname, '') AS fullname, j.nama_jurusan, f.npm, f.npm_created_at, a.status_pembayaran_daftar_ulang,
            f.nama_sekolah,f.kota_sekolah,acm.jalur as jalur,
            f.npm_created_at
            FROM maba_daftar_ulang f
            LEFT JOIN maba_daftar a ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN pmb_jurusan j ON f.jurusan = j.id_jurusan
            LEFT JOIN akun_calon_maba acm ON acm.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE f.npm IS NOT NULL AND f.npm != ''
            AND DATE(f.npm_created_at) BETWEEN ? AND ?
            ORDER BY f.npm_created_at DESC";

        return $this->db->query($sql, array($start, $end));
    }

    
    public function list_daftar_ulang_paid_all($tgl1, $tgl2)
    {
        $sql = "SELECT
                a.id_maba_daftar,
                a.ktp,
                a.telp,
                a.alamat,
                a.tempat_lahir,
                a.tgl_daftar,
                a.fullname,
                b.nama_jurusan,
                d.jenis_kuliah,
                e.jenis_sekolah,
                a.nama_sekolah,
                a.file_konfirmasi_pembayaran,
                a.approve_status,
                a.approve_status_ulang,
                a.approve_status_ulang,
                a.id_akun_calon_maba,
                f.npm,
                f.waktu,
                fpdu.created_at AS file_created_at,
                f.dusun, f.kelurahan, f.kecamatan, f.kota, f.provinsi,
                f.jurusan_sekolah, f.kota_sekolah,
                f.nama_ayah, f.pekerjaan_ayah, f.nama_ibu, f.pekerjaan_ibu,
                g.jalur, s.spp_awal, s.spp_akhir
            FROM maba_daftar_ulang as f
            INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
            INNER JOIN pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
            INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
            INNER JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
            INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN file_pembayaran_maba_daftar_ulang fpdu ON fpdu.maba_daftar_id = a.id_maba_daftar
            WHERE (
                (f.tanggal_pembayaran IS NOT NULL AND DATE(f.tanggal_pembayaran) BETWEEN ? AND ?)
                OR (fpdu.created_at IS NOT NULL AND DATE(fpdu.created_at) BETWEEN ? AND ?)
            )
            AND fpdu.nama_file_pembayaran_maba_daftar_ulang IS NOT NULL
            ORDER BY COALESCE(fpdu.created_at, f.tanggal_pembayaran, f.waktu) DESC";

        return $this->db->query($sql, array($tgl1, $tgl2, $tgl1, $tgl2));
    }


    public function list_pembayaran_daftar_ulang_online_filter($start, $end)
    {
        $query = "
            SELECT 
                a.id_maba_daftar,
                a.status_verifikasi_pembayaran_daftar_awal,
                a.status_verifikasi_pembayaran_daftar_ulang,
                a.ktp,
                a.telp,
                f.email,
                a.alamat,
                a.tempat_lahir,
                a.tgl_lahir,
                a.tgl_daftar,
                a.fullname,
                b.nama_jurusan,
                d.jenis_kuliah,
                e.jenis_sekolah,
                a.nama_sekolah,
                a.file_konfirmasi_pembayaran,
                a.approve_status,
                a.approve_status_ulang,
                a.id_akun_calon_maba,
                f.status,
                a.nominal,
                a.url_dokumen,
                a.url_dokumen2,
                a.url_dokumen3,
                f.jalur,
                a.status_daftar,
                mdu.id_maba_daftar_ulang,
                admin.username,
                mdu.file_konfirmasi_pembayaran AS file_konfirmasi_pembayaran_ulang
            FROM maba_daftar a
            INNER JOIN (
                SELECT id_maba_daftar, MAX(tgl_daftar) AS max_tgl
                FROM maba_daftar
                GROUP BY id_maba_daftar
            ) latest ON a.id_maba_daftar = latest.id_maba_daftar AND a.tgl_daftar = latest.max_tgl
            INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            LEFT JOIN admin ON admin.id_admin = a.id_admin
            WHERE f.status = 1
            AND (f.jalur = '' OR f.jalur = 'U')
            AND a.tgl_daftar >= '$start'
            AND a.tgl_daftar <= '$end'
            AND (
                EXISTS (
                    SELECT 1 FROM file_pembayaran_maba_daftar_ulang fm 
                    WHERE fm.maba_daftar_id = a.id_maba_daftar
                )
                OR a.file_konfirmasi_pembayaran != ''
            )
            ORDER BY a.tgl_daftar DESC
        ";

        return $this->db->query($query);
    }




    public function list_calon_maba_online_jurusan($id_jurusan)
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, a.url_dokumen3, f.jalur, a.status_daftar, mdu.id_maba_daftar_ulang, mdu.file_konfirmasi_pembayaran as file_konfirmasi_pembayaran_ulang
            FROM maba_daftar a
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE f.status = 1 
            AND f.jalur = ''
            AND a.jurusan = '$id_jurusan'
            and CAST(a.tgl_daftar as DATE) >= '$tahunAktif[0]->tanggal_mulai' 
            and CAST(a.tgl_daftar as DATE) <= '$tahunAktif[0]->tanggal_selesai' 
            ORDER BY a.tgl_daftar DESC");

        return $hasil;
    }

    public function list_calon_maba_online_filter_jurusan($start, $end, $id_jurusan)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, a.url_dokumen3, f.jalur, a.status_daftar, mdu.id_maba_daftar_ulang, mdu.file_konfirmasi_pembayaran as file_konfirmasi_pembayaran_ulang
            FROM maba_daftar a
            INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
            INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
            INNER JOIN akun_calon_maba f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
            WHERE f.status = 1 
            AND f.jalur = ''
            AND a.jurusan = '$id_jurusan'
            and CAST(a.tgl_daftar as DATE) >= '$start' 
            and CAST(a.tgl_daftar as DATE) <= '$end' 
            ORDER BY a.tgl_daftar DESC");

        return $hasil;
    }

    //GetAll Maba Rekognisi Pembelajaran Lanjut
    public function list_calon_maba_rpl()
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, f.kode_voucher, c.tipe_rpl, a.status_daftar,
        (SELECT COUNT(*) FROM file_camaba_rpl WHERE id_akun_camaba = a.id_akun_calon_maba) as count_file, 
        (SELECT COUNT(*) FROM file_camaba_rpl JOIN file_master_rpl on  file_master_rpl.id_file_master_rpl = file_camaba_rpl.id_file_master WHERE is_wajib = 1 AND id_akun_camaba = a.id_akun_calon_maba) as count_file_wajib_maba, 
        (SELECT COUNT(*) FROM file_master_rpl WHERE is_wajib = 1) as count_file_wajib, 
        (SELECT COUNT(*) FROM file_camaba_rpl WHERE approve_status = 1 AND id_akun_camaba = a.id_akun_calon_maba) as file_approved
        FROM maba_daftar as a, pmb_jurusan as b, kategori_rpl as c, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan 
        and c.id_kategori_rpl = a.id_kategori_rpl
        and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.jalur = 'RPL' and CAST(a.tgl_daftar as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(a.tgl_daftar as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' order by a.tgl_daftar desc limit 1500");

        return $hasil;
    }
    public function list_calon_maba_rpl_jurusan($id_jurusan)
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, c.tipe_rpl, a.status_daftar, 
        (SELECT COUNT(*) FROM file_master_rpl WHERE (id_jurusan IS NULL AND tipe_file != 3) OR (tipe_file = 3 AND id_jurusan = a.jurusan)) as count_file, 
        (SELECT COUNT(*) FROM file_camaba_rpl JOIN file_master_rpl on  file_master_rpl.id_file_master_rpl = file_camaba_rpl.id_file_master WHERE is_wajib = 1 AND id_akun_camaba = a.id_akun_calon_maba) as count_file_wajib_maba, 
        (SELECT COUNT(*) FROM file_master_rpl WHERE is_wajib = 1) as count_file_wajib, 
        (SELECT COUNT(*) FROM file_camaba_rpl WHERE approve_status = 1 AND id_akun_camaba = a.id_akun_calon_maba) as file_approved 
        FROM maba_daftar as a, pmb_jurusan as b, kategori_rpl as c, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f 
        WHERE a.jurusan = '" . $id_jurusan . "' 
        and a.jadwal_perkuliahan = d.id_jenis_kuliah 
        and a.jurusan = b.id_jurusan 
        and c.id_kategori_rpl = a.id_kategori_rpl
        and e.id_jenis_sekolah = a.asal_sekolah 
        and a.id_akun_calon_maba = f.id_akun_calon_maba 
        and f.jalur = 'RPL' 
        and CAST(a.tgl_daftar as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(a.tgl_daftar as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' 
        order by a.tgl_daftar desc limit 1500");

        return $hasil;
    }
    //Filter Maba Rekognisi Pembelajaran Lanjut 
    public function list_calon_maba_rpl_filter($start, $end)
    {
        $sql = "SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, 
                a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, 
                a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, 
                c.tipe_rpl, a.status_daftar,         
                (SELECT COUNT(*) FROM file_camaba_rpl WHERE id_akun_camaba = a.id_akun_calon_maba) as count_file, 
                (SELECT COUNT(*) FROM file_camaba_rpl JOIN file_master_rpl on  file_master_rpl.id_file_master_rpl = file_camaba_rpl.id_file_master WHERE is_wajib = 1 AND id_akun_camaba = a.id_akun_calon_maba) as count_file_wajib_maba, 
                (SELECT COUNT(*) FROM file_master_rpl WHERE is_wajib = 1) as count_file_wajib, 
                (SELECT COUNT(*) FROM file_camaba_rpl WHERE approve_status = 1 AND id_akun_camaba = a.id_akun_calon_maba) as file_approved
                FROM maba_daftar as a
                JOIN pmb_jurusan as b ON a.jurusan = b.id_jurusan 
                JOIN kategori_rpl as c ON c.id_kategori_rpl = a.id_kategori_rpl
                JOIN pmb_jenis_kuliah as d ON a.jadwal_perkuliahan = d.id_jenis_kuliah 
                JOIN pmb_jenis_sekolah as e ON e.id_jenis_sekolah = a.asal_sekolah 
                JOIN akun_calon_maba as f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
                WHERE f.jalur = 'RPL' 
                AND CAST(a.tgl_daftar as DATE) >= ? 
                AND CAST(a.tgl_daftar as DATE) <= ? 
                ORDER BY a.tgl_daftar DESC LIMIT 1500";

        return $this->db->query($sql, array($start, $end));
    }


    public function list_calon_maba_rpl_filter_jurusan($start, $end, $id_jurusan)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, c.tipe_rpl, a.status_daftar,
        (SELECT COUNT(*) FROM file_camaba_rpl WHERE id_akun_camaba = a.id_akun_calon_maba) as count_file, 
        (SELECT COUNT(*) FROM file_camaba_rpl JOIN file_master_rpl on  file_master_rpl.id_file_master_rpl = file_camaba_rpl.id_file_master WHERE is_wajib = 1 AND id_akun_camaba = a.id_akun_calon_maba) as count_file_wajib_maba, 
        (SELECT COUNT(*) FROM file_master_rpl WHERE is_wajib = 1) as count_file_wajib, 
        (SELECT COUNT(*) FROM file_camaba_rpl WHERE approve_status = 1 AND id_akun_camaba = a.id_akun_calon_maba) as file_approved
        FROM maba_daftar as a, pmb_jurusan as b, kategori_rpl as c, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jurusan = '" . $id_jurusan . "' and a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan 
        and c.id_kategori_rpl = a.id_kategori_rpl
        and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.jalur = 'RPL' and CAST(a.tgl_daftar as DATE) >= '" . $start . "' and CAST(a.tgl_daftar as DATE) <= '" . $end . "' order by a.tgl_daftar desc limit 1500");
        return $hasil;
    }

    public function list_calon_maba_pasca_filter($start, $end)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.jalur = 'C' and CAST(a.tgl_daftar as DATE) >= '$start' and CAST(a.tgl_daftar as DATE) <= '" . $end . "' order by a.tgl_daftar desc limit 1500");

        return $hasil;
    }
    public function list_calon_maba_pasca_rpl_filter($start, $end)
    {
        $sql = "SELECT 
                a.id_maba_daftar,
                a.ktp,
                a.telp,
                f.email,
                a.alamat,
                a.tempat_lahir,
                a.tgl_lahir,
                a.tgl_daftar,
                a.fullname,
                b.nama_jurusan,
                d.jenis_kuliah,
                e.jenis_sekolah,
                a.nama_sekolah,
                a.file_konfirmasi_pembayaran,
                a.approve_status,
                a.approve_status_ulang,
                a.id_akun_calon_maba,
                f.status,
                a.nominal,
                a.url_dokumen,
                a.url_dokumen2,
                f.jalur,
                a.status_daftar,
                a.id_kategori_rpl,
                k.tipe_rpl as kategori_rpl
            FROM maba_daftar AS a
            LEFT JOIN akun_calon_maba AS f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN pmb_jurusan AS b ON a.jurusan = b.id_jurusan
            LEFT JOIN pmb_jenis_kuliah AS d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            LEFT JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
            LEFT JOIN kategori_rpl AS k ON a.id_kategori_rpl = k.id_kategori_rpl
            WHERE f.jalur = 'CRPL'
            AND CAST(a.tgl_daftar as DATE) >= '" . $start . "' 
            AND CAST(a.tgl_daftar as DATE) <= '" . $end . "'
            ORDER BY a.tgl_daftar DESC
            LIMIT 1500";

        return $this->db->query($sql);
    }
    public function list_calon_maba_pasca_filter_jurusan($start, $end, $id_jurusan)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, akun_calon_maba as f where b.jurid = '" . $id_jurusan . "' and a.jadwal_perkuliahan = d.id_jenis_kuliah and a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.jalur = 'C' and CAST(a.tgl_daftar as DATE) >= '" . $start . "' and CAST(a.tgl_daftar as DATE) <= '" . $end . "' order by a.tgl_daftar desc limit 1500");
        return $hasil;
    }
    public function list_calon_maba_pasca_rpl_filter_jurusan($start, $end, $id_jurusan)
    {
        $sql = "SELECT 
                a.id_maba_daftar,
                a.ktp,
                a.telp,
                f.email,
                a.alamat,
                a.tempat_lahir,
                a.tgl_lahir,
                a.tgl_daftar,
                a.fullname,
                b.nama_jurusan,
                d.jenis_kuliah,
                e.jenis_sekolah,
                a.nama_sekolah,
                a.file_konfirmasi_pembayaran,
                a.approve_status,
                a.approve_status_ulang,
                a.id_akun_calon_maba,
                f.status,
                a.nominal,
                a.url_dokumen,
                a.url_dokumen2,
                f.jalur,
                a.status_daftar,
                a.id_kategori_rpl,
                k.tipe_rpl as kategori_rpl
            FROM maba_daftar AS a
            LEFT JOIN akun_calon_maba AS f ON a.id_akun_calon_maba = f.id_akun_calon_maba
            LEFT JOIN pmb_jurusan AS b ON a.jurusan = b.id_jurusan
            LEFT JOIN pmb_jenis_kuliah AS d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
            LEFT JOIN pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
            LEFT JOIN kategori_rpl AS k ON a.id_kategori_rpl = k.id_kategori_rpl
            WHERE b.jurid = '" . $id_jurusan . "'
            AND f.jalur = 'CRPL'
            AND CAST(a.tgl_daftar as DATE) >= '" . $start . "'
            AND CAST(a.tgl_daftar as DATE) <= '" . $end . "'
            ORDER BY a.tgl_daftar DESC
            LIMIT 1500";

        return $this->db->query($sql);
    }

    public function list_calon_maba_pasca()
    {
        $tahunAktif = $this->getTahunAktif();

        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, a.url_dokumen3, f.jalur, a.jurusan FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_sekolah as e, akun_calon_maba as f where a.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.status = 1 and a.tgl_daftar >= '" . $tahunAktif[0]->tanggal_mulai . "' and a.tgl_daftar <= '" . $tahunAktif[0]->tanggal_selesai . "' and jalur = 'C' order by a.tgl_daftar desc");
        return $hasil;
    }

    public function list_daftar_ulang($type = null)
    {
        $tahunAktif = $this->getTahunAktif();

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, g.status, g.jalur, f.npm, s.spp_awal, s.spp_akhir, f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, '0' as id_bayar_du_check FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
		  left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba 
          WHERE ";

        if ($type === 'rpl') {
            $query .= "(g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "g.jalur != 'RPL' ";
        }

        $query .= "AND CAST(f.waktu as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(f.waktu as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' 
        
        order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_new($type = null)
    {
        $tahunAktif = $this->getTahunAktif();

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, g.status, g.jalur, f.npm, 
        
        (SELECT MIN(dp.bulan_awal) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_awal,
        
        (SELECT MAX(dp.bulan_akhir) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_akhir,
        
        f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
          WHERE ";

        if ($type === 'rpl') {
            $query .= "(g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "g.jalur != 'RPL' ";
        }

        $query .= "AND CAST(f.waktu as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(f.waktu as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_filter($start, $end, $type = null)
    {

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, g.status, g.jalur, f.npm, s.spp_awal, s.spp_akhir, f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu
        FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
		  left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba WHERE ";

        if ($type === 'rpl') {
            $query .= "(g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "g.jalur != 'RPL' AND g.jalur != 'C' AND g.jalur != 'CRPL' ";
        }

        $query .= "AND CAST(f.waktu as DATE) >= '" . $start . "' and CAST(f.waktu as DATE) <= '" . $end . "' 
        
        order by waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_filter_new($start, $end, $type = null)
    {

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, g.status, g.jalur, f.npm, 
        
        (SELECT MIN(dp.bulan_awal) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_awal,
        
        (SELECT MAX(dp.bulan_akhir) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_akhir,
        
        f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu
        FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
          WHERE ";

        if ($type === 'rpl') {
            $query .= "(g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "g.jalur != 'RPL' AND g.jalur != 'C' AND g.jalur != 'CRPL' ";
        }

        $query .= "AND CAST(f.waktu as DATE) >= '" . $start . "' and CAST(f.waktu as DATE) <= '" . $end . "' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_filter_pasca($start, $end, $type = null, $jurusan = null)
    {

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, g.status, g.jalur, f.npm, s.spp_awal, s.spp_akhir, f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu
        FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
		  left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba WHERE ";

        if ($type === 'rpl') {
            $query .= "(g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "g.jalur != 'RPL' ";
        }

        if ($jurusan != null) {
            $query .= " AND b.jurid = '" . $jurusan . "' ";
        }

        $query .= " AND CAST(f.waktu as DATE) >= '" . $start . "' and CAST(f.waktu as DATE) <= '" . $end . "' AND g.jalur = 'C' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_filter_pasca_rpl($start, $end, $type = null, $jurusan = null)
    {

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, g.status, g.jalur, f.npm, s.spp_awal, s.spp_akhir, f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu
        FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
		  left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba WHERE ";

        if ($type === 'rpl') {
            $query .= "(g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "g.jalur != 'RPL' ";
        }

        if ($jurusan != null) {
            $query .= " AND b.jurid = '" . $jurusan . "' ";
        }

        $query .= " AND CAST(f.waktu as DATE) >= '" . $start . "' and CAST(f.waktu as DATE) <= '" . $end . "' AND g.jalur = 'CRPL' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_jurusan($id_jurusan, $type = null)
    {
        $tahunAktif = $this->getTahunAktif();

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, g.status, g.jalur, f.npm, s.spp_awal, s.spp_akhir, f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
		  left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba where f.jurusan = '" . $id_jurusan . "' and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and a.id_akun_calon_maba = g.id_akun_calon_maba ";

        if ($type === 'rpl') {
            $query .= "AND (g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "AND g.jalur != 'RPL' ";
        }

        $query .= "and CAST(f.waktu as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(f.waktu as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' AND g.jalur != 'C' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_jurusan_new($id_jurusan, $type = null)
    {
        $tahunAktif = $this->getTahunAktif();

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, g.status, g.jalur, f.npm, 
        
        (SELECT MIN(dp.bulan_awal) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_awal,
        
        (SELECT MAX(dp.bulan_akhir) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_akhir,
        
        f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
          where f.jurusan = '" . $id_jurusan . "' and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and a.id_akun_calon_maba = g.id_akun_calon_maba ";

        if ($type === 'rpl') {
            $query .= "AND (g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "AND g.jalur != 'RPL' ";
        }

        $query .= "and CAST(f.waktu as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(f.waktu as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' AND g.jalur != 'C' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_jurusan_pasca($id_jurusan, $type = null)
    {
        $tahunAktif = $this->getTahunAktif();

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, g.status, g.jalur, f.npm, s.spp_awal, s.spp_akhir, f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
		  left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba where f.jurusan = '" . $id_jurusan . "' and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and a.id_akun_calon_maba = g.id_akun_calon_maba ";

        if ($type === 'rpl') {
            $query .= "AND (g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "AND g.jalur != 'RPL' ";
        }

        $query .= "and CAST(f.waktu as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(f.waktu as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' AND g.jalur = 'C' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_filter_jurusan($start, $end, $id_jurusan, $type = null)
    {

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, g.status, g.jalur, f.npm, s.spp_awal, s.spp_akhir, f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
		  left join pembayaran_spp_pmb AS s ON s.id_akun_calon_maba = f.id_akun_calon_maba where f.jurusan = '" . $id_jurusan . "' and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and a.id_akun_calon_maba = g.id_akun_calon_maba ";

        if ($type === 'rpl') {
            $query .= "AND (g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "AND g.jalur != 'RPL' ";
        }

        $query .= "AND CAST(f.waktu as DATE) >= '" . $start . "' and CAST(f.waktu as DATE) <= '" . $end . "' AND g.jalur != 'C' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function list_daftar_ulang_filter_jurusan_new($start, $end, $id_jurusan, $type = null)
    {

        $query = "SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.id_jurusan, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, g.status, g.jalur, f.npm, 
        
        (SELECT MIN(dp.bulan_awal) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_awal,
        
        (SELECT MAX(dp.bulan_akhir) FROM pembayaran_maba pm
        JOIN detail_pembayaran dp ON dp.id_pembayaran_maba = pm.id_pembayaran_maba
        JOIN item_pembayaran ip ON ip.id_item_pembayaran = dp.id_item_pembayaran
        WHERE pm.id_akun_calon_maba = f.id_akun_calon_maba AND ip.nama_item LIKE '%SPP%' AND pm.status = 1) as spp_akhir,
        
        f.issinkron, k.tipe_rpl, f.selesai_konversi, f.setuju_konversi, f.waktu FROM maba_daftar_ulang as f
		  INNER JOIN pmb_jurusan AS b ON b.id_jurusan = f.jurusan
		  inner join pmb_jenis_kuliah AS d ON d.id_jenis_kuliah = f.jadwal_perkuliahan
		  INNER JOIN maba_daftar AS a ON a.id_akun_calon_maba = f.id_akun_calon_maba
		  inner join pmb_jenis_sekolah AS e ON e.id_jenis_sekolah = a.asal_sekolah
		  INNER JOIN akun_calon_maba AS g ON g.id_akun_calon_maba = f.id_akun_calon_maba
          LEFT JOIN kategori_rpl as k on k.id_kategori_rpl = a.id_kategori_rpl
          where f.jurusan = '" . $id_jurusan . "' and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and a.id_akun_calon_maba = g.id_akun_calon_maba ";

        if ($type === 'rpl') {
            $query .= "AND (g.jalur = 'RPL' OR g.jalur = 'T') ";
        } else {
            $query .= "AND g.jalur != 'RPL' ";
        }

        $query .= "AND CAST(f.waktu as DATE) >= '" . $start . "' and CAST(f.waktu as DATE) <= '" . $end . "' AND g.jalur != 'C' order by f.waktu DESC";

        return $this->db->query($query);
    }

    public function daftar_sinkron()
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, f.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.npm FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, maba_daftar_ulang as f where f.jadwal_perkuliahan = d.id_jenis_kuliah and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba order by f.waktu");
        return $hasil;
    }

    public function list_sudah_daftar_ulang()
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.npm FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, maba_daftar_ulang as f where f.jadwal_perkuliahan = d.id_jenis_kuliah and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba and f.npm != '' order by f.npm");
        return $hasil;
    }

    public function list_pengumuman()
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, f.file_konfirmasi_pembayaran, a.approve_status, a.id_akun_calon_maba, f.npm, f.nama_sekolah, f.npm FROM maba_daftar as a, pmb_jurusan as b, pmb_jenis_kuliah as d, pmb_jenis_sekolah as e, maba_daftar_ulang as f where a.jadwal_perkuliahan = d.id_jenis_kuliah and f.jurusan = b.id_jurusan and e.id_jenis_sekolah = a.asal_sekolah and a.id_akun_calon_maba = f.id_akun_calon_maba order by b.nama_jurusan, f.waktu");
        return $hasil;
    }

    public function akun($idcm)
    {
        $hasil = $this->db->query("select * from akun_calon_maba where id_akun_calon_maba = '$idcm'");
        return $hasil;
    }

    public function del_akun($idcm)
    {
        $hasil = $this->db->query("delete from akun_calon_maba where id_akun_calon_maba = '$idcm'");
        return $hasil;
    }

    public function del_daftar($idcm)
    {
        $hasil = $this->db->query("delete from maba_daftar where id_akun_calon_maba = '$idcm'");
        return $hasil;
    }

    public function del_daftar_ulang($idcm)
    {
        $hasil = $this->db->query("delete from maba_daftar_ulang where id_akun_calon_maba = '$idcm'");
        return $hasil;
    }

    public function update_approve($idm, $id_admin, $metode_pembayaran)
    {
        date_default_timezone_set('Asia/Jakarta');
        $data = array(
            'approve_status' => 1,
            'id_admin' => $id_admin,
            'status_pembayaran_daftar' => (int) $metode_pembayaran,
            'tanggal_approve_daftar' => date('Y-m-d H:i:s')
        );

        $where = array(
            'id_maba_daftar' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    public function update_verifikasi_daftar_awal($idm)
    {
        $data = array(
            'status_verifikasi_pembayaran_daftar_awal' => 1,
        );

        $where = array(
            'id_maba_daftar' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    public function update_verifikasi_daftar_ulang($idm)
    {
        $data = array(
            'status_verifikasi_pembayaran_daftar_ulang' => 1,
        );

        $where = array(
            'id_maba_daftar' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    public function update_approve_ulang($idm, $id_admin, $metode_pembayaran)
    {
        date_default_timezone_set('Asia/Jakarta');
        $data = array(
            'approve_status_ulang' => 1,
            'admin_approve_ulang_id' => $id_admin,
            'status_pembayaran_daftar_ulang' => (int) $metode_pembayaran,
            'tanggal_approve_daftar_ulang' => date('Y-m-d H:i:s')
        );

        $where = array(
            'id_maba_daftar' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    public function pilih_jurusan($id)
    {
        $hasil = $this->db->query("select * from pmb_jurusan where id_jurusan = '$id'");
        return $hasil;
    }

    public function update_approve_pasca($idm)
    {
        $npm = $this->input->post('npm');
        $note = $this->input->post('note');
        $jur = $this->input->post('jur');

        $jr = $this->pilih_jurusan($jur)->row_array();
        $biaya = $jr['dana_pembangunan'];

        $data = array(
            'approve_status' => 1,
            'npm_s2' => $npm,
            'catatan' => $note,
            'biaya_total' => $biaya
        );

        $where = array(
            'id_maba_daftar' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    public function update_approve_rpl($idm, $id_admin, $metode_pembayaran = 0)
    {
        date_default_timezone_set('Asia/Jakarta');
        $upl = $this->upload();

        $sks = $this->input->post('jsks');

        $data = array(
            'approve_status' => 1,
            'sks_disetujui' => $sks ? $sks : null,
            'id_admin' => $id_admin,
            'tanggal_approve_daftar' => date('Y-m-d H:i:s'),
            'status_pembayaran_daftar' => $metode_pembayaran,
        );

        if ($upl && $upl['result'] == 'success' && !empty($upl['file']['file_name'])) {
            $data['url_dhs'] = $upl['file']['file_name'];
        }

        $where = array(
            'id_maba_daftar' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    public function update_approve_transfer($idm, $id_admin)
    {
        $upl = $this->upload();

        $sks = $this->input->post('jsks');

        $data = array(
            'approve_status' => 1,
            'sks_disetujui' => $sks,
            'id_admin' => $id_admin,
        );

        if ($upl && $upl['result'] == 'success' && !empty($upl['file']['file_name'])) {
            $data['url_dhs'] = $upl['file']['file_name'];
        }

        $where = array(
            'id_maba_daftar' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    public function update_pass($idm)
    {
        $npass = md5($this->input->post('npass'));
        $data = array(
            'password' => $npass
        );

        $where = array(
            'id_akun_calon_maba' => $idm
        );

        $this->db->where($where);
        $this->db->update('akun_calon_maba', $data);
    }

    public function update_administrasi($idm)
    {
        $data = array(
            'status_daftar' => 1,
        );

        $where = array(
            'id_akun_calon_maba' => $idm
        );

        $this->db->where($where);
        $this->db->update('maba_daftar', $data);
    }

    // DATATABLE SERVERSIDE
    var $table = 'akun_calon_maba';
    var $column_order = array(null, 'nama', 'email', 'jenis_kelamin', 'telp', 'alamat', 'nomor_brosur', 'nomor_sumber_rekomendasi'); //set column field database for datatable orderable
    var $column_search = array('nama', 'email', 'jenis_kelamin', 'alamat', 'telp', 'alamat'); //set column field database for datatable searchable 
    var $order = array('id_akun_calon_maba' => 'ASC'); // default order 

    private function _get_query()
    {

        $this->db->from($this->table);
        $this->db->join('sumber_pendaftaran', 'sumber_pendaftaran.id = akun_calon_maba.id_sumber_pendaftaran', 'left');

        $i = 0;
        foreach ($this->column_search as $emp) // loop column 
        {
            if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
                $_POST['search']['value'] = $_POST['search']['value'];
            } else {
                $_POST['search']['value'] = '';
            }

            if ($_POST['search']['value']) // if datatable send POST for search
            {
                if ($i === 0) // first loop
                {
                    $this->db->group_start();
                    $this->db->like($emp, $_POST['search']['value']);
                } else {
                    $this->db->or_like($emp, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            if (isset($_POST['order']['0']['dir'])) {
                $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
            } else {
                $this->db->order_by($this->column_order[$_POST['order']['0']['column']]);
            }
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_akun_maba()
    {
        $this->_get_query();
        if (isset($_POST['length']) && isset($_POST['start'])) {
            if ($_POST['length'] <= 1) {
                $_POST['length'] = '10';
            } else {
                $_POST['length'] = $_POST['length'];
            }
            if ($_POST['start'] >= 1) {
                $_POST['start'] = $_POST['start'];
            }
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        //print_r($_POST);die;
        $query = $this->db->get();
        return $query->result();
    }

    function get_akun_maba_perubahan_rekomendasi()
    {
        if (isset($_POST['length']) && isset($_POST['start'])) {
            if ($_POST['length'] <= 1) {
                $_POST['length'] = '10';
            } else {
                $_POST['length'] = $_POST['length'];
            }
            if ($_POST['start'] >= 1) {
                $_POST['start'] = $_POST['start'];
            }
        }

        $i = 0;
        $search = '';
        $order = '';
        foreach ($this->column_search as $emp) // loop column 
        {
            if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
                $_POST['search']['value'] = $_POST['search']['value'];
            } else {
                $_POST['search']['value'] = '';
            }

            if ($_POST['search']['value']) // if datatable send POST for search
            {
                if ($i === 0) // first loop
                {
                    $search .= 'WHERE ';
                    $search .= '(';
                    $search .= "a." . $emp . " LIKE '%" . $_POST['search']['value'] . "%' ";
                } else {
                    $search .= "OR a." . $emp . " LIKE '%" . $_POST['search']['value'] . "%' ";
                }

                if (count($this->column_search) - 1 == $i) //last loop
                    $search .= ')'; //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            if (isset($_POST['order']['0']['dir'])) {
                if (!empty($this->column_order[$_POST['order']['0']['column']])) {
                    $order = 'ORDER BY ' . $this->column_order[$_POST['order']['0']['column']] . ',' . $_POST['order']['0']['dir'];
                }
            } else {
                if (!empty($this->column_order[$_POST['order']['0']['column']])) {
                    $order = 'ORDER BY ' . $this->column_order[$_POST['order']['0']['column']];
                }
            }
        } else if (isset($this->order)) {
            $order = 'ORDER BY ' . $this->order;
        }

        return $this->db->query("
            SELECT a.*, s.*, pr.id_perubahan_rekomendasi, pr.file_perubahan_rekomendasi, pr.sumber_pendaftaran_id, pr.nomor_brosur as nomor_brosur_update,
            pr.nomor_sumber_rekomendasi as nomor_sumber_rekomendasi_update, pr.tanggal_konfirmasi, pr.admin_id, su.id as id_update, su.nama_sumber_pendaftaran as nama_sumber_pendaftaran_update,
            su.status as status_update, su.tombol as tombol_update , md.nama_sekolah
            from akun_calon_maba a 
            join sumber_pendaftaran s on s.id = a.id_sumber_pendaftaran 
            left join maba_daftar md on md.id_akun_calon_maba = a.id_akun_calon_maba
            left join perubahan_rekomendasi pr on pr.akun_calon_maba_id = a.id_akun_calon_maba
            left join sumber_pendaftaran su on su.id = pr.sumber_pendaftaran_id " . $search . ' ' . $order . " limit " . $_POST['length'] . " offset " . $_POST['start'] . "
        ")->result();
    }

    // public function list_pembayaran_daftar_awal_between($date)
    // {
    //     $sql = "SELECT
    //             a.id_maba_daftar,
    //             a.status_verifikasi_pembayaran_daftar_awal,
    //             a.status_verifikasi_pembayaran_daftar_ulang,
    //             a.fullname,
    //             acm.email AS email,
    //             acm.telp AS tel,
    //             a.nominal,
    //             mdu.id_maba_daftar_ulang,
    //             mdu.file_konfirmasi_pembayaran,
    //             pd_da.nama_pengirim,
    //             pd_da.tanggal_bayar
    //         FROM
    //             maba_daftar a
    //         INNER JOIN akun_calon_maba acm ON a.id_akun_calon_maba = acm.id_akun_calon_maba
    //         INNER JOIN pmb_jurusan b ON a.jurusan = b.id_jurusan
    //         INNER JOIN pmb_jenis_kuliah d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
    //         INNER JOIN pmb_jenis_sekolah e ON a.asal_sekolah = e.id_jenis_sekolah
    //         LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = a.id_akun_calon_maba
    //         LEFT JOIN admin ON admin.id_admin = a.id_admin
    //         LEFT JOIN pembayaran_daftar pd_da ON pd_da.maba_daftar_id = a.id_maba_daftar AND pd_da.jenis_bayar = 'da'

    //         WHERE
    //             acm.status = 1
    //             AND (acm.jalur = '' OR acm.jalur = 'U')
    //             AND DATE(a.tgl_daftar) = '" . $date . "'
    //             AND (
    //                 EXISTS (
    //                     SELECT 1 FROM file_pembayaran_maba_daftar fm
    //                     WHERE fm.maba_daftar_id = a.id_maba_daftar
    //                 )
    //                 OR a.file_konfirmasi_pembayaran != ''
    //             ) 
    //         ORDER BY
    //             a.tgl_daftar DESC";

    //     return $this->db->query($sql);
    // }

    function get_akun_maba_perubahan_rekomendasi_verif()
    {
        if (isset($_POST['length']) && isset($_POST['start'])) {
            if ($_POST['length'] <= 1) {
                $_POST['length'] = '10';
            } else {
                $_POST['length'] = $_POST['length'];
            }
            if ($_POST['start'] >= 1) {
                $_POST['start'] = $_POST['start'];
            }
        }

        $i = 0;
        $search = '';
        $order = '';
        foreach ($this->column_search as $emp) // loop column 
        {
            if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
                $_POST['search']['value'] = $_POST['search']['value'];
            } else {
                $_POST['search']['value'] = '';
            }

            if ($_POST['search']['value']) // if datatable send POST for search
            {
                if ($i === 0) // first loop
                {
                    $search .= 'AND ';
                    $search .= '(';
                    $search .= "a." . $emp . " LIKE '%" . $_POST['search']['value'] . "%' ";
                } else {
                    $search .= "OR a." . $emp . " LIKE '%" . $_POST['search']['value'] . "%' ";
                }

                if (count($this->column_search) - 1 == $i) //last loop
                    $search .= ')'; //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            if (isset($_POST['order']['0']['dir'])) {
                if (!empty($this->column_order[$_POST['order']['0']['column']])) {
                    $order = 'ORDER BY ' . $this->column_order[$_POST['order']['0']['column']] . ',' . $_POST['order']['0']['dir'];
                }
            } else {
                if (!empty($this->column_order[$_POST['order']['0']['column']])) {
                    $order = 'ORDER BY ' . $this->column_order[$_POST['order']['0']['column']];
                }
            }
        } else if (isset($this->order)) {
            $order = 'ORDER BY ' . $this->order;
        }

        return $this->db->query("
            SELECT a.*, s.id, s.nama_sumber_pendaftaran, pr.id_perubahan_rekomendasi, pr.file_perubahan_rekomendasi, pr.sumber_pendaftaran_id, pr.nomor_brosur as nomor_brosur_update,
            pr.status, pr.catatan, pr.nomor_sumber_rekomendasi as nomor_sumber_rekomendasi_update, pr.tanggal_konfirmasi, pr.admin_id, su.id as id_update, 
            su.nama_sumber_pendaftaran as nama_sumber_pendaftaran_update
            from akun_calon_maba a 
            join perubahan_rekomendasi pr on pr.akun_calon_maba_id = a.id_akun_calon_maba
            join sumber_pendaftaran s on s.id = pr.sumber_pendaftaran_id 
            join sumber_pendaftaran su on su.id = pr.sumber_pendaftaran_id
            " . $search . " 
            ORDER BY pr.id_perubahan_rekomendasi DESC 
            LIMIT " . $_POST['length'] . " OFFSET " . $_POST['start'] . "
        ")->result();
    }

    function get_data_perubahan($idAkunCalonMaba)
    {
        $this->db->from('perubahan_rekomendasi');
        $this->db->where('akun_calon_maba_id', $idAkunCalonMaba);
        return $this->db->get()->row();
    }

    function count_filtered()
    {
        $this->_get_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    public function get_sumber_pendaftaran($jurusan = null)
    {
        if (!empty($jurusan)) {
            $result = $this->db->query("SELECT a.*, 
            (SELECT COUNT(id_akun_calon_maba) FROM akun_calon_maba WHERE id_sumber_pendaftaran = a.id) AS jumlah_register,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba AND md.jurusan = '" . $jurusan . "'
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_awal,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar_ulang AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba AND md.jurusan = '" . $jurusan . "'
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_ulang
            FROM sumber_pendaftaran AS a WHERE a.id NOT IN (19)");
        } else {
            $result = $this->db->query('SELECT a.*, 
            (SELECT COUNT(id_akun_calon_maba) FROM akun_calon_maba WHERE id_sumber_pendaftaran = a.id) AS jumlah_register,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba 
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_awal,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar_ulang AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba 
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_ulang
            FROM sumber_pendaftaran AS a WHERE a.id NOT IN (19)');
        }
        return $result->result_array();
    }

    public function filter_sumber_pendaftaran($start, $end, $jurusan = null)
    {
        if (!empty($jurusan)) {
            $result = $this->db->query("SELECT a.*, 
            (SELECT COUNT(id_akun_calon_maba) FROM akun_calon_maba WHERE id_sumber_pendaftaran = a.id AND (DATE(created_at) BETWEEN '" . $start . "' AND '" . $end . "')) AS jumlah_register,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba AND md.jurusan = '" . $jurusan . "' AND (md.tgl_daftar BETWEEN '" . $start . "' AND '" . $end . "') 
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_awal,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar_ulang AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba AND md.jurusan = '" . $jurusan . "' AND (md.waktu BETWEEN '" . $start . "' AND '" . $end . "')
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_ulang
            FROM sumber_pendaftaran AS a WHERE a.id NOT IN (19)");
        } else {
            $result = $this->db->query("SELECT a.*, 
            (SELECT COUNT(id_akun_calon_maba) FROM akun_calon_maba WHERE id_sumber_pendaftaran = a.id AND (DATE(created_at) BETWEEN '" . $start . "' AND '" . $end . "')) AS jumlah_register,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba AND (md.tgl_daftar BETWEEN '" . $start . "' AND '" . $end . "') 
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_awal,
            (SELECT COUNT(md.id_akun_calon_maba) FROM maba_daftar_ulang AS md, akun_calon_maba AS acm WHERE md.id_akun_calon_maba = acm.id_akun_calon_maba AND (md.waktu BETWEEN '" . $start . "' AND '" . $end . "')
            AND acm.id_sumber_pendaftaran = a.id) AS jumlah_daftar_ulang
            FROM sumber_pendaftaran AS a WHERE a.id NOT IN (19)");
        }
        return $result->result_array();
    }

    public function filter_sumber_pendaftaran_DU($sumber, $start, $end, $jurusan = null)
    {
        if (!empty($jurusan)) {
            $result = $this->db->query("SELECT acm.*,m.fullname, md.npm, md.jurusan, sbp.nama_sumber_pendaftaran
                FROM akun_calon_maba AS acm
                JOIN sumber_pendaftaran AS sbp ON sbp.id = acm.id_sumber_pendaftaran
                JOIN maba_daftar AS m ON m.id_akun_calon_maba = acm.id_akun_calon_maba
                JOIN maba_daftar_ulang AS md ON  md.id_akun_calon_maba = acm.id_akun_calon_maba
                WHERE md.jurusan = '$jurusan'
                AND sbp.id = '$sumber' AND sbp.id NOT IN (19)
                AND md.waktu BETWEEN '$start' AND '$end'");
        } else {
            $result = $this->db->query("SELECT acm.*, m.fullname, md.npm, md.jurusan, sbp.nama_sumber_pendaftaran
                FROM akun_calon_maba AS acm
                JOIN sumber_pendaftaran AS sbp ON sbp.id = acm.id_sumber_pendaftaran
                JOIN maba_daftar AS m ON m.id_akun_calon_maba = acm.id_akun_calon_maba
                JOIN maba_daftar_ulang AS md ON  md.id_akun_calon_maba = acm.id_akun_calon_maba
                WHERE sbp.id = '$sumber' AND sbp.id NOT IN (19)
                AND md.waktu BETWEEN '$start' AND '$end'");
        }
        return $result->result_array();
    }

    public function get_register_akun_filter($start, $end, $startMonth, $endMonth)
    {
        $result = $this->db->query("select COUNT(a.id_akun_calon_maba) as jumlah_register_periode, (SELECT COUNT(id_akun_calon_maba) FROM akun_calon_maba WHERE created_at BETWEEN '" . $startMonth . "' AND '" . $endMonth . "') as jumlah_register from akun_calon_maba as a WHERE a.created_at BETWEEN '" . $start . "' AND '" . $end . "'");
        return $result->result_array();
    }

    public function get_pemantauan_jurusan($start, $end, $npmaktif, $jurusan)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "(substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "(substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
            }
        }
        return $this->db->query("SELECT da.fullname, du.npm, du.kota, du.nama_sekolah from maba_daftar_ulang as du
        	JOIN maba_daftar as da on da.id_akun_calon_maba = du.id_akun_calon_maba
            WHERE " . $addquery . " and du.jurusan = '" . $jurusan . "' and DATE(du.waktu) Between '" . $start . "' and '" . $end . "';");
    }

    public function get_pemantauan_da_jurusan($start, $end, $jurusan)
    {
        return $this->db->query("SELECT da.fullname, da.nama_sekolah from maba_daftar as da
        	JOIN akun_calon_maba as a on a.id_akun_calon_maba = da.id_akun_calon_maba
            WHERE da.jurusan = '" . $jurusan . "' and DATE(da.tgl_daftar) Between '" . $start . "' and '" . $end . "';");
    }

    public function list_calon_maba_no_yet_blast()
    {
        $tahunAktif = $this->getTahunAktif();
        $tanggalSetup = $this->M_daftar_calon_maba->getTahunAktif()[0]->tanggal_selesai;
        $date = new DateTime($tanggalSetup);
        // $newTanggalNext = $date->modify('+4 months')->format('Y-m-d');
        $sumberPIDNotifStr = implode(',', array(12, 13, 17, 18));

        $hasil = $this->db->query("SELECT a.id_akun_calon_maba, b.npm, a.fullname, a.telp, a.alamat, b.dpp_terbayar, 
                                        f.nomor_brosur, f.nomor_sumber_rekomendasi, su.nama_sumber_pendaftaran, 
                                        b.isnotif, b.admin_approval_blast, ad.username, b.waktu,
                                        rps.status as reward_status, rps.id_reward
                                FROM maba_daftar AS a
                                JOIN akun_calon_maba AS f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
                                JOIN maba_daftar_ulang AS b ON a.id_akun_calon_maba = b.id_akun_calon_maba
                                LEFT JOIN sumber_pendaftaran AS su ON f.id_sumber_pendaftaran = su.id
                                LEFT JOIN admin AS ad ON ad.id_admin = b.admin_approval_blast
                                LEFT JOIN reward_pengajuan_status AS rps ON rps.id_akun_calon_maba = a.id_akun_calon_maba
                                WHERE b.npm != ''
                                AND f.id_sumber_pendaftaran IN ($sumberPIDNotifStr)
                                AND (b.isnotif IS NULL OR b.isnotif != 1)
                                AND b.waktu >= '$tanggalSetup'
                                ORDER BY b.waktu DESC");
        // AND b.waktu <= '$newTanggalNext'

        return $hasil;
    }

    public function list_calon_maba_done_blast()
    {
        $tahunAktif = $this->getTahunAktif();
        $tanggalSetup = $this->M_daftar_calon_maba->getTahunAktif()[0]->tanggal_selesai;
        $date = new DateTime($tanggalSetup);
        // $newTanggalNext = $date->modify('+4 months')->format('Y-m-d');
        $sumberPIDNotifStr = implode(',', array(12, 13, 17, 18));

        $hasil = $this->db->query("SELECT a.id_akun_calon_maba, b.npm, a.fullname, a.telp, a.alamat, b.dpp_terbayar, 
                                      f.nomor_brosur, f.nomor_sumber_rekomendasi, su.nama_sumber_pendaftaran, 
                                      b.isnotif, b.admin_approval_blast, ad.username, b.waktu, b.file_bukti_reward,
                                      rps.status as reward_status, rps.id_reward, rps.updated_at as reward_updated_at
                               FROM maba_daftar AS a
                               JOIN akun_calon_maba AS f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
                               JOIN maba_daftar_ulang AS b ON a.id_akun_calon_maba = b.id_akun_calon_maba
                               LEFT JOIN sumber_pendaftaran AS su ON f.id_sumber_pendaftaran = su.id
                               LEFT JOIN admin AS ad ON ad.id_admin = b.admin_approval_blast
                               LEFT JOIN reward_pengajuan_status AS rps ON rps.id_akun_calon_maba = a.id_akun_calon_maba
                               WHERE b.npm != ''
                               AND f.id_sumber_pendaftaran IN ($sumberPIDNotifStr)
                               AND b.isnotif = 1
                               AND b.waktu >= '$tanggalSetup' 
                               ORDER BY b.waktu DESC");
        // AND b.waktu <= '$newTanggalNext'

        return $hasil;
    }

    public function list_calon_maba_no_yet_blast_filter($start, $end, $sumber, $status_reward = null)
    {
        $sql = "SELECT a.id_akun_calon_maba, b.npm, a.fullname, a.telp, a.alamat, b.dpp_terbayar, 
                    f.nomor_brosur, f.nomor_sumber_rekomendasi, su.nama_sumber_pendaftaran, 
                    b.isnotif, b.admin_approval_blast, ad.username, b.waktu, f.id_sumber_pendaftaran, b.file_bukti_reward,
                    rps.status as reward_status, rps.id_reward, rps.updated_at as reward_updated_at
                FROM maba_daftar AS a
                JOIN akun_calon_maba AS f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
                JOIN maba_daftar_ulang AS b ON a.id_akun_calon_maba = b.id_akun_calon_maba
                LEFT JOIN sumber_pendaftaran AS su ON f.id_sumber_pendaftaran = su.id
                LEFT JOIN admin AS ad ON ad.id_admin = b.admin_approval_blast
                LEFT JOIN reward_pengajuan_status AS rps ON rps.id_akun_calon_maba = a.id_akun_calon_maba
                WHERE b.npm != ''
                AND f.jalur != 'C'
                AND f.jalur != 'CRPL'
                AND su.id != 1
                AND su.id != 22
                -- AND b.isnotif = 0
                AND b.waktu >= '$start'
                AND b.waktu <= '$end'
                AND b.admin_approval_blast IS NULL
                AND b.isnotif IS NULL
                ";

        if (!empty($sumber)) {
            $sql .= " AND su.id = '$sumber'";
        }

        if (!empty($status_reward)) {
            if ($status_reward == 'BELUM_DIAJUKAN') {
                $sql .= " AND (rps.status IS NULL OR rps.status = 'BELUM_DIAJUKAN')";
            } else {
                $sql .= " AND rps.status = '$status_reward'";
            }
        }

        $sql .= " ORDER BY b.waktu DESC";

        return $this->db->query($sql);
    }

    public function list_calon_maba_yet_blast_filter($start, $end, $sumber, $status, $status_reward = null)
    {
        $sql = "SELECT a.id_akun_calon_maba, b.npm, a.fullname, a.telp, a.alamat, b.dpp_terbayar, 
                    f.nomor_brosur, f.nomor_sumber_rekomendasi, su.nama_sumber_pendaftaran, 
                    b.isnotif, b.admin_approval_blast, ad.username, at.username as username_transfer, b.waktu, f.id_sumber_pendaftaran, 
                    b.file_bukti_reward, b.tanggal_isnotif, b.status_kirim, b.admin_transfer_id, b.tgl_transfer, b.nama_sekolah,
                    rps.status as reward_status, rps.id_reward, rps.updated_at as reward_updated_at
                FROM maba_daftar AS a
                JOIN akun_calon_maba AS f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
                JOIN maba_daftar_ulang AS b ON a.id_akun_calon_maba = b.id_akun_calon_maba
                LEFT JOIN sumber_pendaftaran AS su ON f.id_sumber_pendaftaran = su.id
                LEFT JOIN admin AS ad ON ad.id_admin = b.admin_approval_blast
                LEFT JOIN admin AS at ON at.id_admin = b.admin_transfer_id
                LEFT JOIN reward_pengajuan_status AS rps ON rps.id_akun_calon_maba = a.id_akun_calon_maba
                WHERE b.npm != ''
                -- AND su.id != 1
                -- AND su.id != 22
                -- AND b.isnotif = 0
                AND b.waktu >= '$start'
                AND b.waktu <= '$end'
                AND b.tanggal_isnotif BETWEEN '$start' AND '$end'
                AND b.admin_approval_blast IS NOT NULL
                AND b.isnotif IS NOT NULL
                ";

        if (!empty($sumber)) {
            $sql .= " AND su.id = '$sumber'";
        }

        if (!empty($status_reward)) {
            if ($status_reward == 'BELUM_DIAJUKAN') {
                $sql .= " AND (rps.status IS NULL OR rps.status = 'BELUM_DIAJUKAN')";
            } else {
                $sql .= " AND rps.status = '$status_reward'";
            }
        }

        if (!empty($status)) {
            $sql .= " AND b.status_kirim = '$status'";
        } else {
            $sql .= " AND b.status_kirim IS NULL";
        }

        $sql .= " ORDER BY b.tanggal_isnotif DESC";

        return $this->db->query($sql);
    }

    public function get_reward_stats($start, $end, $sumber)
    {
        $base_where = "b.npm != '' 
                       AND f.jalur != 'C' 
                       AND f.jalur != 'CRPL' 
                       AND su.id != 1 
                       AND su.id != 22 
                       AND b.waktu >= '$start' 
                       AND b.waktu <= '$end' 
                       AND b.admin_approval_blast IS NULL 
                       AND b.isnotif IS NULL";
        
        if (!empty($sumber)) {
            $base_where .= " AND su.id = '$sumber'";
        }

        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN rps.status IS NULL OR rps.status = 'BELUM_DIAJUKAN' THEN 1 ELSE 0 END) as belum_diajukan,
                    SUM(CASE WHEN rps.status = 'DIAJUKAN' THEN 1 ELSE 0 END) as diajukan,
                    SUM(CASE WHEN rps.status = 'DITERIMA' THEN 1 ELSE 0 END) as diterima,
                    SUM(CASE WHEN rps.status = 'DITOLAK' THEN 1 ELSE 0 END) as ditolak
                FROM maba_daftar AS a
                JOIN akun_calon_maba AS f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
                JOIN maba_daftar_ulang AS b ON a.id_akun_calon_maba = b.id_akun_calon_maba
                LEFT JOIN sumber_pendaftaran AS su ON f.id_sumber_pendaftaran = su.id
                LEFT JOIN reward_pengajuan_status AS rps ON rps.id_akun_calon_maba = a.id_akun_calon_maba
                WHERE $base_where";

        return $this->db->query($sql)->row_array();
    }

    public function count_akun_maba_da($tgl_awal, $tgl_akhir)
    {
        $this->db->select('COUNT(md.id_akun_calon_maba) as total, j.nama_jurusan');
        $this->db->from('pmb_jurusan j');
        $this->db->join('maba_daftar md', 'md.jurusan = j.id_jurusan', 'left');
        $this->db->join('akun_calon_maba akun_camaba', 'md.id_akun_calon_maba = akun_camaba.id_akun_calon_maba', 'left');

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('md.tgl_daftar >=', $tgl_awal);
            $this->db->where('md.tgl_daftar <=', $tgl_akhir);
        }
        $this->db->where('md.approve_status =', 1);

        $this->db->group_by('j.nama_jurusan');
        return $this->db->get()->result();
    }

    public function get_avg_passing_grade($tgl_awal, $tgl_akhir)
    {
        $where_tgl = "";
        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $tgl_awal_esc = $this->db->escape($tgl_awal);
            $tgl_akhir_esc = $this->db->escape($tgl_akhir);
            $where_tgl = "AND tgl_daftar >= $tgl_awal_esc AND tgl_daftar <= $tgl_akhir_esc";
        }
        $sql = "SELECT AVG(GREATEST(IFNULL(nilai_rata2_ijazah,0), IFNULL(nilai_rata2_uas,0))) as avg_grade FROM maba_daftar WHERE GREATEST(IFNULL(nilai_rata2_ijazah,0), IFNULL(nilai_rata2_uas,0)) > 0 $where_tgl";
        return $this->db->query($sql)->row()->avg_grade;
    }

    public function count_akun_maba_da_monthly($tgl_awal, $tgl_akhir)
    {
        $this->db->select("DATE_FORMAT(md.tgl_daftar, '%M %Y') as bulan_tahun, j.nama_jurusan, COUNT(md.id_akun_calon_maba) as total");
        $this->db->from('maba_daftar md');
        $this->db->join('pmb_jurusan j', 'md.jurusan = j.id_jurusan', 'left');
        $this->db->join('akun_calon_maba akun_camaba', 'md.id_akun_calon_maba = akun_camaba.id_akun_calon_maba', 'left');

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('md.tgl_daftar >=', $tgl_awal);
            $this->db->where('md.tgl_daftar <=', $tgl_akhir);
        }

        $this->db->where('md.approve_status', 1);
        $this->db->group_by(['bulan_tahun', 'j.nama_jurusan']);
        $this->db->order_by("bulan_tahun", 'DESC');
        $this->db->order_by("j.nama_jurusan", 'DESC');

        return $this->db->get()->result();
    }


    public function count_akun_maba_du($tgl_awal, $tgl_akhir, $periode, $npmaktif)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "(substr(npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "(substr(npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm,4,4) = '$npmaktif[$i]'";
                }
                //$addquery = $i == 0 ? "(substr(npm,4,4) = '$npmaktif[$i]'" : $addquery." OR substr(npm,4,4) = '$npmaktif[$i]')";
            }
        }

        $this->db->select('COUNT(mu.id_akun_calon_maba) as total, j.nama_jurusan');
        $this->db->from('pmb_jurusan j');
        $this->db->join('maba_daftar_ulang mu', 'mu.jurusan = j.id_jurusan', 'left');
        $this->db->join('akun_calon_maba akun_camaba', 'mu.id_akun_calon_maba = akun_camaba.id_akun_calon_maba', 'left');
        $this->db->join('pmb_tahun_ajaran pta', 'mu.id_tahun_ajaran = pta.id_pmb_tahun_ajaran', 'left');
        $this->db->join('pmb_periode pp', 'mu.id_pmb_periode = pp.id_pmb_periode', 'left');


        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('mu.waktu >=', $tgl_awal);
            $this->db->where('mu.waktu <=', $tgl_akhir);
        }

        if (!empty($periode)) {
            $this->db->where('pp.id_pmb_periode', $periode);
        }
        if ($addquery != '') {
            $this->db->where("$addquery");
        }

        $this->db->group_by('j.nama_jurusan');
        return $this->db->get()->result();
    }

    public function count_akun_maba_du_monthly($tgl_awal, $tgl_akhir, $periode, $npmaktif)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "(substr(npm, 4, 4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "(substr(npm, 4, 4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(npm, 4, 4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(npm, 4, 4) = '$npmaktif[$i]'";
                }
            }
        }

        $this->db->select("
            COUNT(mu.id_akun_calon_maba) as total, 
            j.nama_jurusan, 
            DATE_FORMAT(mu.waktu, '%M %Y') as bulan_tahun
        ");

        $this->db->from('pmb_jurusan j');
        $this->db->join('maba_daftar_ulang mu', 'mu.jurusan = j.id_jurusan', 'left');
        $this->db->join('akun_calon_maba akun_camaba', 'mu.id_akun_calon_maba = akun_camaba.id_akun_calon_maba', 'left');
        $this->db->join('pmb_tahun_ajaran pta', 'mu.id_tahun_ajaran = pta.id_pmb_tahun_ajaran', 'left');
        $this->db->join('pmb_periode pp', 'mu.id_pmb_periode = pp.id_pmb_periode', 'left');

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('mu.waktu >=', $tgl_awal);
            $this->db->where('mu.waktu <=', $tgl_akhir);
        }

        if (!empty($periode)) {
            $this->db->where('pp.id_pmb_periode', $periode);
        }

        if ($addquery != '') {
            $this->db->where($addquery);
        }

        $this->db->group_by(['bulan_tahun', 'j.nama_jurusan']);

        $this->db->order_by('bulan_tahun', 'ASC');
        $this->db->order_by('j.nama_jurusan', 'ASC');

        return $this->db->get()->result();
    }



    public function get_monthly_stats($start, $end, $npmaktif)
    {
        // Calculate range to include previous year for Growth comparison
        $start_dt = new DateTime($start);
        $start_dt->modify('-1 year');
        $start_wide = $start_dt->format('Y-m-d');
        
        $addquery = '';
        if (!empty($npmaktif)) {
            $npm_list = implode("','", array_map([$this->db, 'escape_str'], $npmaktif));
            $addquery = "AND substr(npm,4,4) IN ('$npm_list')";
        }

        // Subquery for Daftar Awal (DA) grouped by month
        // Removed NPM filter because maba_daftar table does not have an npm column
        $sql_da = "
            SELECT 
                j.id_jurusan,
                j.nama_jurusan,
                MONTH(md.tgl_daftar) as bulan,
                YEAR(md.tgl_daftar) as tahun,
                COUNT(*) as total_daftar,
                0 as total_daftar_ulang
            FROM pmb_jurusan j
            JOIN maba_daftar md ON j.id_jurusan = md.jurusan
            WHERE md.approve_status = 1 AND md.status_daftar = 1
            AND md.tgl_daftar >= '$start_wide 00:00:00' AND md.tgl_daftar <= '$end 23:59:59'
            GROUP BY j.id_jurusan, bulan, tahun
        ";

        // Subquery for Daftar Ulang (DU) grouped by month
        $sql_du = "
            SELECT 
                j.id_jurusan,
                j.nama_jurusan,
                MONTH(du.waktu) as bulan,
                YEAR(du.waktu) as tahun,
                0 as total_daftar,
                COUNT(*) as total_daftar_ulang
            FROM pmb_jurusan j
            JOIN maba_daftar_ulang du ON j.id_jurusan = du.jurusan
            WHERE du.waktu >= '$start_wide 00:00:00' AND du.waktu <= '$end 23:59:59'
            $addquery
            GROUP BY j.id_jurusan, bulan, tahun
        ";

        $final_query = "
            SELECT 
                nama_jurusan,
                bulan,
                tahun,
                SUM(total_daftar) as daftar,
                SUM(total_daftar_ulang) as daftar_ulang
            FROM (
                ($sql_da) UNION ALL ($sql_du)
            ) as combined
            GROUP BY nama_jurusan, tahun, bulan
            ORDER BY tahun ASC, bulan ASC, nama_jurusan ASC
        ";

        return $this->db->query($final_query)->result_array();
    }

    public function countAkumulasiDPP($tanggalAwal, $tanggalAkhir, $jurusan, $npmaktif)
    {
        // var_dump($tanggalAwal, $tanggalAkhir);die;

        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "AND (substr(b.npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND (substr(b.npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(b.npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(b.npm,4,4) = '$npmaktif[$i]'";
                }
            }
        }
        $jurusanSub = (isset($jurusan) && $jurusan != 0) ? 'AND a.id_jurusan = ' . $jurusan : '';
        $jurusan = (isset($jurusan) && $jurusan != 0) ? 'WHERE a.id_jurusan = ' . $jurusan : '';

        $query = "SELECT a.id_jurusan, a.nama_jurusan, 
            (SELECT SUM(b.dpp_terbayar) FROM maba_daftar_ulang AS b 
            WHERE a.id_jurusan = b.jurusan $addquery $jurusanSub
            AND DATE(waktu) BETWEEN '$tanggalAwal' AND '$tanggalAkhir') AS dpp_terbayar,
            (SELECT SUM(b.dpp_terbayar) FROM maba_daftar_ulang AS b 
            WHERE a.id_jurusan = b.jurusan $addquery $jurusanSub
            AND DATE(waktu) BETWEEN '$tanggalAwal' AND '$tanggalAkhir') AS dpp_belum_terbayar
            FROM pmb_jurusan AS a $jurusan ORDER BY dpp_terbayar DESC";
        // var_dump($query);die;
        return $this->db->query($query)->result();
    }

    public function countAkumulasiSPP($tanggalAwal, $tanggalAkhir, $jurusan, $npmaktif)
    {
        $addquery = '';
        if (count($npmaktif) == 1) {
            $addquery = "AND (substr(b.npm,4,4) = '$npmaktif[0]')";
        } else {
            for ($i = 0; $i < count($npmaktif); $i++) {
                if ($i == 0) {
                    $addquery = "AND (substr(b.npm,4,4) = '$npmaktif[$i]'";
                } else if ($i == count($npmaktif) - 1) {
                    $addquery = $addquery . " OR substr(b.npm,4,4) = '$npmaktif[$i]')";
                } else {
                    $addquery = $addquery . " OR substr(b.npm,4,4) = '$npmaktif[$i]'";
                }
            }
        }

        $jurusanSub = (isset($jurusan) && $jurusan != 0) ? 'AND a.id_jurusan = ' . $jurusan : '';
        $jurusan = (isset($jurusan) && $jurusan != 0) ? 'WHERE a.id_jurusan = ' . $jurusan : '';

        $query = "SELECT a.id_jurusan, a.nama_jurusan, 
            (SELECT SUM(b.biaya_pendaftaran_terbayar) FROM maba_daftar_ulang AS b 
            WHERE a.id_jurusan = b.jurusan $addquery $jurusanSub
            AND DATE(waktu) BETWEEN '$tanggalAwal' AND '$tanggalAkhir') AS biaya_pendaftaran_terbayar,
            (SELECT SUM(b.sisa_biaya_pendaftaran) FROM maba_daftar_ulang AS b 
            WHERE a.id_jurusan = b.jurusan $addquery $jurusanSub
            AND DATE(waktu) BETWEEN '$tanggalAwal' AND '$tanggalAkhir') AS sisa_biaya_pendaftaran
            FROM pmb_jurusan AS a $jurusan ORDER BY biaya_pendaftaran_terbayar DESC";

        return $this->db->query($query)->result();
    }

    public function kota()
    {
        $dbdb = $this->load->database('db2', TRUE);

        $hasil = $dbdb->query("SELECT kota.kota FROM kota ORDER BY kota.kota ASC");

        return $hasil->result();
    }

    public function cek_sinkronasi_pembayaran_mhs($npm)
    {
        $dbdb = $this->load->database('db2', TRUE);
        $hasil = $dbdb->query("SELECT * from mhs WHERE mhsid in ?", [$npm])->result();
        return $hasil;
    }

    public function cek_sinkronasi_pembayaran_byr($npm)
    {
        $dbdb = $this->load->database('db2', TRUE);
        $hasil = $dbdb->query("SELECT byr.* from byr JOIN byrd on byr.byrno = byrd.byrno WHERE mhsid in ? AND byrd.itemid LIKE '%SPP%' group by byr.byrno", [$npm])->result();
        return $hasil;
    }

    public function cek_sinkronasi_pembayaran_satu($npm)
    {
        $dbdb = $this->load->database('db2', TRUE);
        $hasil = $dbdb->query("SELECT * from mhs WHERE mhsid = ? and ugsaldo is not null and spplunas is not null", [$npm])->result();
        return $hasil;
    }

    public function cek_sinkronasi_pembayaran_dua($npm)
    {
        $dbdb = $this->load->database('db2', TRUE);
        $hasil = $dbdb->query("SELECT byr.* from byr JOIN byrd on byr.byrno = byrd.byrno WHERE mhsid = ? AND byrd.itemid LIKE '%SPP%' group by byr.byrno", [$npm])->result();
        return $hasil;
    }

    public function cek_sinkronasi_konversi($npm)
    {
        $dbdb = $this->load->database('db2', TRUE);
        $hasil = $dbdb->query("SELECT mhsid from nil_transfer WHERE mhsid = ?", [$npm])->num_rows();
        return $hasil;
    }

    public function delete_konversi_mhs($npm)
    {
        $dbdb = $this->load->database('db2', TRUE);
        $hasil = $dbdb->query("DELETE from nil_transfer WHERE mhsid = ?", [$npm]);
        return $hasil;
    }

    public function export_pembayaran($tanggal_awal, $tanggal_akhir)
    {
        // Memberikan alias 'md' untuk maba_daftar
        $this->db->select('md.fullname, GROUP_CONCAT(fpmd.nama_file_pembayaran_maba_daftar SEPARATOR \'|\') AS all_image_files'); // Menggunakan GROUP_CONCAT
        $this->db->from('maba_daftar md');

        // Ini mungkin tidak diperlukan lagi jika Anda hanya ingin data gambar dari maba_daftar
        // $this->db->join('pembayaran_daftar pd', 'md.id_maba_daftar = pd.maba_daftar_id', 'left');

        // Menggunakan INNER JOIN jika Anda hanya ingin mahasiswa yang memiliki file pembayaran
        // Atau LEFT JOIN jika Anda ingin semua mahasiswa, bahkan yang tidak memiliki gambar
        $this->db->join('file_pembayaran_maba_daftar fpmd', 'md.id_maba_daftar = fpmd.maba_daftar_id', 'left');

        $this->db->where('md.tgl_daftar >=', $tanggal_awal);
        $this->db->where('md.tgl_daftar <=', $tanggal_akhir);

        $this->db->group_by('md.id_maba_daftar'); // Penting: Group berdasarkan ID mahasiswa
        // Karena Anda menggunakan GROUP_CONCAT
        $this->db->order_by('md.fullname', 'ASC'); // Opsional: urutkan hasil

        $query = $this->db->get();
        return $query;
    }

    public function get_file_konfimasi_awal_mhs($user)
    {
        $this->db->select('nama_file_pembayaran_maba_daftar');
        $this->db->from('file_pembayaran_maba_daftar f');
        $this->db->where('f.maba_daftar_id', $user);
        return $this->db->get();
    }
    public function get_file_kolom_daftar_awal($user)
    {
        $this->db->select('file_konfirmasi_pembayaran');
        $this->db->from('maba_daftar');
        $this->db->where('maba_daftar.id_maba_daftar', $user);
        return $this->db->get();
    }
    public function get_file_konfimasi_ulang_mhs($user)
    {
        $this->db->select('fpmdu.nama_file_pembayaran_maba_daftar_ulang');
        $this->db->from('file_pembayaran_maba_daftar_ulang fpmdu');
        $this->db->where('fpmdu.maba_daftar_id', $user);
        return $this->db->get();
    }

    public function upload_bukti($filename)
    {
        $config['upload_path'] = './dokumen/file_bukti_reward/';
        $config['allowed_types'] = 'jpg|png|jpeg|pdf';
        $config['max_size'] = '10000';
        $config['remove_space'] = TRUE;
        $fn = preg_replace('/[^A-Za-z0-9]/', '', $filename);
        $config['file_name'] = $fn;

        $this->load->library('upload', $config);
        if ($this->upload->do_upload('filename')) {
            $return = array('result' => 'success', 'file' => $this->upload->data(), 'error' => '');
            return $return;
        } else {
            $return = array('result' => 'failed', 'file' => '', 'error' => $this->upload->display_errors());
            return $return;
        }
    }

   
    public function get_reward_status($id_akun)
    {
        return $this->db->get_where('reward_pengajuan_status', ['id_akun_calon_maba' => $id_akun])->row_array();
    }

    public function insert_reward_status($data)
    {
        $this->db->insert('reward_pengajuan_status', $data);
        return $this->db->insert_id();
    }

    public function update_reward_status($id_reward, $data)
    {
        $this->db->where('id_reward', $id_reward);
        $this->db->update('reward_pengajuan_status', $data);
    }

    public function insert_reward_histori($data)
    {
        $this->db->insert('reward_pengajuan_histori', $data);
    }

    public function get_mahasiswa_statistics()
    {
        $query = $this->db->query("
            SELECT 
                (SELECT COUNT(*) FROM akun_calon_maba) as total_akun,
                (SELECT COUNT(*) FROM maba_daftar) as total_daftar_awal,
                (SELECT COUNT(*) FROM maba_daftar_ulang) as total_daftar_ulang,
                (SELECT COUNT(*) FROM maba_daftar_ulang WHERE npm != '' AND npm IS NOT NULL) as total_sudah_disinkron
        ");
        
        return $query->row_array();
    }
    
    public function get_all_mahasiswa_unified($filters = array())
    {
        $search = isset($filters['search']) ? $filters['search'] : '';
        $status_pendaftaran = isset($filters['status_pendaftaran']) ? $filters['status_pendaftaran'] : '';
        $jalur = isset($filters['jalur']) ? $filters['jalur'] : '';
        $tanggal_awal = isset($filters['tanggal_awal']) ? $filters['tanggal_awal'] : '';
        $tanggal_akhir = isset($filters['tanggal_akhir']) ? $filters['tanggal_akhir'] : '';
        $start = isset($filters['start']) ? intval($filters['start']) : 0;
        $length = isset($filters['length']) ? intval($filters['length']) : 10;
        
        if ($length > 100) $length = 100;
        if ($length < 1) $length = 10;
        
        $sql = "SELECT 
                    acm.id_akun_calon_maba,
                    acm.nama,
                    acm.jalur,
                    acm.status,
                    acm.created_at,
                    md.id_maba_daftar,
                    md.fullname,
                    md.tgl_daftar,
                    md.approve_status,
                    md.approve_status_ulang,
                    md.file_konfirmasi_pembayaran as file_pembayaran_awal,
                    md.jurusan as jurusan_da,
                    md.status_pembayaran_daftar,
                    md.status_pembayaran_daftar_ulang,
                    pjs.jenis_sekolah,
                    md.nama_sekolah,
                    mdu.npm,
                    mdu.id_maba_daftar_ulang,
                    mdu.waktu as waktu_daftar_ulang,
                    mdu.file_konfirmasi_pembayaran as file_pembayaran_ulang,
                    mdu.jurusan as jurusan_du,
                    acm.telp,
                    fpdu.id_file_pembayaran_maba_daftar_ulang as fpdu_id
                FROM akun_calon_maba acm
                LEFT JOIN maba_daftar md ON md.id_akun_calon_maba = acm.id_akun_calon_maba
                LEFT JOIN pmb_jenis_sekolah pjs ON pjs.id_jenis_sekolah = md.asal_sekolah
                LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = acm.id_akun_calon_maba AND (mdu.nisn != '' AND mdu.nisn IS NOT NULL)
                LEFT JOIN file_pembayaran_maba_daftar_ulang fpdu ON fpdu.maba_daftar_id = md.id_maba_daftar
                WHERE 1=1";
        
        if (!empty($status_pendaftaran)) {
            switch ($status_pendaftaran) {
                case 'akun':
                    $sql .= " AND md.id_maba_daftar IS NULL AND mdu.id_maba_daftar_ulang IS NULL";
                    break;
                case 'daftar_awal':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL";
                    break;
                case 'daftar_awal_sudah_bayar':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL AND md.approve_status = 1 AND fpdu.id_file_pembayaran_maba_daftar_ulang IS NULL";
                    break;
                case 'daftar_awal_menunggu_verifikasi':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL 
                              AND (md.approve_status IS NULL OR md.approve_status != 1)
                              AND (md.file_konfirmasi_pembayaran IS NOT NULL AND md.file_konfirmasi_pembayaran != '')";
                    break;
                case 'daftar_awal_belum_bayar':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL 
                              AND (md.approve_status IS NULL OR md.approve_status != 1) 
                              AND (md.file_konfirmasi_pembayaran IS NULL OR md.file_konfirmasi_pembayaran = '')";
                    break;
                case 'daftar_ulang':
                    $sql .= " AND mdu.id_maba_daftar_ulang IS NOT NULL";
                    break;
                case 'daftar_ulang_sudah_bayar':
                    $sql .= " AND mdu.id_maba_daftar_ulang IS NOT NULL AND md.approve_status_ulang = 1";
                    break;
                case 'daftar_ulang_menunggu_verifikasi':
                    $sql .= " AND ((mdu.id_maba_daftar_ulang IS NOT NULL 
                              AND (md.approve_status_ulang IS NULL OR md.approve_status_ulang != 1)
                              AND (fpdu.id_file_pembayaran_maba_daftar_ulang IS NOT NULL 
                                   OR (mdu.file_konfirmasi_pembayaran IS NOT NULL AND mdu.file_konfirmasi_pembayaran != '')))
                               OR (mdu.id_maba_daftar_ulang IS NULL AND fpdu.id_file_pembayaran_maba_daftar_ulang IS NOT NULL))";
                    break;
                case 'daftar_ulang_belum_bayar':
                    $sql .= " AND mdu.id_maba_daftar_ulang IS NOT NULL 
                              AND (md.approve_status_ulang IS NULL OR md.approve_status_ulang != 1)
                              AND fpdu.id_file_pembayaran_maba_daftar_ulang IS NULL 
                              AND (mdu.file_konfirmasi_pembayaran IS NULL OR mdu.file_konfirmasi_pembayaran = '')";
                    break;
                case 'sudah_disinkron':
                    $sql .= " AND mdu.npm IS NOT NULL AND mdu.npm != ''";
                    break;
            }
        }
        

        if (!empty($jalur)) {
            if ($jalur === 'REGULER') {
                $sql .= " AND (acm.jalur IS NULL OR acm.jalur = '')";
            } else {
                $sql .= " AND acm.jalur = '" . $this->db->escape_str($jalur) . "'";
            }
        }
        
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $tanggal_awal_escaped = $this->db->escape_str($tanggal_awal);
            $tanggal_akhir_escaped = $this->db->escape_str($tanggal_akhir) . ' 23:59:59';
            $sql .= " AND acm.created_at BETWEEN '$tanggal_awal_escaped' AND '$tanggal_akhir_escaped'";
        }
        
        if (!empty($search)) {
            $escaped = $this->db->escape_like_str($search);
            $sql .= " AND (acm.nama LIKE '%$escaped%' OR acm.email LIKE '%$escaped%' OR mdu.npm LIKE '%$escaped%')";
        }
        
        $sql .= " ORDER BY acm.created_at DESC";
        
        $sql .= " LIMIT $length OFFSET $start";
        
        $query = $this->db->query($sql);
        $result = $query ? $query->result() : array();
        
        if (!empty($result)) {
            $jurusan_ids = array();
            foreach ($result as $row) {
                if (!empty($row->jurusan_du)) $jurusan_ids[] = $row->jurusan_du;
                elseif (!empty($row->jurusan_da)) $jurusan_ids[] = $row->jurusan_da;
            }
            
            $jurusan_map = array();
            if (!empty($jurusan_ids)) {
                $jurusan_ids = array_unique($jurusan_ids);
                $this->db->where_in('id_jurusan', $jurusan_ids);
                $jurusans = $this->db->get('pmb_jurusan')->result();
                foreach ($jurusans as $j) {
                    $jurusan_map[$j->id_jurusan] = $j->nama_jurusan;
                }
            }
            
            foreach ($result as &$row) {
                $jid = !empty($row->jurusan_du) ? $row->jurusan_du : $row->jurusan_da;
                $row->nama_jurusan = isset($jurusan_map[$jid]) ? $jurusan_map[$jid] : '-';
                
                $row->has_daftar_awal = !empty($row->id_maba_daftar) ? 1 : 0;
                $row->has_daftar_ulang = (!empty($row->id_maba_daftar_ulang) || !empty($row->fpdu_id)) ? 1 : 0;
                $row->has_file_awal = !empty($row->file_pembayaran_awal) ? 1 : 0;
                $row->is_approved_awal = ($row->approve_status == 1) ? 1 : 0;
                $row->has_file_ulang = (!empty($row->fpdu_id) || !empty($row->file_pembayaran_ulang)) ? 1 : 0;
                $row->is_approved_ulang = ($row->approve_status_ulang == 1) ? 1 : 0;

                if (!empty($row->id_maba_daftar_ulang) && $row->approve_status_ulang == 1) {
                    $status_code = $row->status_pembayaran_daftar_ulang;
                } elseif (!empty($row->id_maba_daftar) && $row->approve_status == 1) {
                    $status_code = $row->status_pembayaran_daftar;
                } else {
                    $status_code = null;
                }
                
                if ($status_code == 1) {
                    $row->status_daftar_display = 'Offline';
                } elseif ($status_code === 0 || $status_code === '0') {
                    $row->status_daftar_display = 'Online';
                } else {
                    if ($row->has_file_awal || $row->has_file_ulang) {
                        $row->status_daftar_display = 'Belum Approve';
                    } else {
                        $row->status_daftar_display = '-';
                    }
                }
            }
        }
        
        return $result;
    }
    
    public function count_all_mahasiswa()
    {
        return $this->db->count_all('akun_calon_maba');
    }
    
    public function count_filtered_mahasiswa($filters = array())
    {
        $search = isset($filters['search']) ? $filters['search'] : '';
        $status_pendaftaran = isset($filters['status_pendaftaran']) ? $filters['status_pendaftaran'] : '';
        $jalur = isset($filters['jalur']) ? $filters['jalur'] : '';
        $tanggal_awal = isset($filters['tanggal_awal']) ? $filters['tanggal_awal'] : '';
        $tanggal_akhir = isset($filters['tanggal_akhir']) ? $filters['tanggal_akhir'] : '';
        
        $sql = "SELECT COUNT(*) as total
                FROM akun_calon_maba acm
                LEFT JOIN maba_daftar md ON md.id_akun_calon_maba = acm.id_akun_calon_maba
                LEFT JOIN maba_daftar_ulang mdu ON mdu.id_akun_calon_maba = acm.id_akun_calon_maba AND (mdu.nisn != '' AND mdu.nisn IS NOT NULL)
                LEFT JOIN file_pembayaran_maba_daftar_ulang fpdu ON fpdu.maba_daftar_id = md.id_maba_daftar
                WHERE 1=1";
        
        if (!empty($status_pendaftaran)) {
            switch ($status_pendaftaran) {
                case 'akun':
                    $sql .= " AND md.id_maba_daftar IS NULL AND mdu.id_maba_daftar_ulang IS NULL";
                    break;
                case 'daftar_awal':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL";
                    break;
                case 'daftar_awal_sudah_bayar':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL AND md.approve_status = 1 AND fpdu.id_file_pembayaran_maba_daftar_ulang IS NULL";
                    break;
                case 'daftar_awal_menunggu_verifikasi':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL 
                              AND (md.approve_status IS NULL OR md.approve_status != 1)
                              AND (md.file_konfirmasi_pembayaran IS NOT NULL AND md.file_konfirmasi_pembayaran != '')";
                    break;
                case 'daftar_awal_belum_bayar':
                    $sql .= " AND md.id_maba_daftar IS NOT NULL AND mdu.id_maba_daftar_ulang IS NULL 
                              AND (md.approve_status IS NULL OR md.approve_status != 1) 
                              AND (md.file_konfirmasi_pembayaran IS NULL OR md.file_konfirmasi_pembayaran = '')";
                    break;
                case 'daftar_ulang':
                    $sql .= " AND mdu.id_maba_daftar_ulang IS NOT NULL";
                    break;
                case 'daftar_ulang_sudah_bayar':
                    $sql .= " AND mdu.id_maba_daftar_ulang IS NOT NULL AND md.approve_status_ulang = 1";
                    break;
                case 'daftar_ulang_menunggu_verifikasi':
                    $sql .= " AND ((mdu.id_maba_daftar_ulang IS NOT NULL 
                              AND (md.approve_status_ulang IS NULL OR md.approve_status_ulang != 1)
                              AND (fpdu.id_file_pembayaran_maba_daftar_ulang IS NOT NULL 
                                   OR (mdu.file_konfirmasi_pembayaran IS NOT NULL AND mdu.file_konfirmasi_pembayaran != '')))
                               OR (mdu.id_maba_daftar_ulang IS NULL AND fpdu.id_file_pembayaran_maba_daftar_ulang IS NOT NULL))";
                    break;
                case 'daftar_ulang_belum_bayar':
                    $sql .= " AND mdu.id_maba_daftar_ulang IS NOT NULL 
                              AND (md.approve_status_ulang IS NULL OR md.approve_status_ulang != 1)
                              AND fpdu.id_file_pembayaran_maba_daftar_ulang IS NULL 
                              AND (mdu.file_konfirmasi_pembayaran IS NULL OR mdu.file_konfirmasi_pembayaran = '')";
                    break;
                case 'sudah_disinkron':
                    $sql .= " AND mdu.npm IS NOT NULL AND mdu.npm != ''";
                    break;
            }
        }
        
        if (!empty($jalur)) {
            if ($jalur === 'REGULER') {
                $sql .= " AND (acm.jalur IS NULL OR acm.jalur = '')";
            } else {
                $sql .= " AND acm.jalur = '" . $this->db->escape_str($jalur) . "'";
            }
        }
        
        if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
            $tanggal_awal_escaped = $this->db->escape_str($tanggal_awal);
            $tanggal_akhir_escaped = $this->db->escape_str($tanggal_akhir) . ' 23:59:59';
            $sql .= " AND acm.created_at BETWEEN '$tanggal_awal_escaped' AND '$tanggal_akhir_escaped'";
        }
        
        if (!empty($search)) {
            $escaped = $this->db->escape_like_str($search);
            $sql .= " AND (acm.nama LIKE '%$escaped%' OR acm.email LIKE '%$escaped%' OR mdu.npm LIKE '%$escaped%')";
        }
        
        $query = $this->db->query($sql);
        $result = $query ? $query->row() : null;
        return ($result && isset($result->total)) ? intval($result->total) : 0;
    }

    public function list_calon_maba_pindahan()
    {
        $tahunAktif = $this->getTahunAktif();
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar, f.npm_lama
        FROM maba_daftar as a
        JOIN pmb_jurusan as b ON a.jurusan = b.id_jurusan
        JOIN pmb_jenis_kuliah as d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
        LEFT JOIN pmb_jenis_sekolah as e ON e.id_jenis_sekolah = a.asal_sekolah
        JOIN akun_calon_maba as f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
        WHERE f.jalur = 'PI' 
        and CAST(a.tgl_daftar as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(a.tgl_daftar as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' 
        order by a.tgl_daftar desc limit 1500");
        return $hasil;
    }

    public function list_calon_maba_pindahan_jurusan($id_jurusan)
    {
        $tahunAktif = $this->getTahunAktif();
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar, f.npm_lama
        FROM maba_daftar as a
        JOIN pmb_jurusan as b ON a.jurusan = b.id_jurusan
        JOIN pmb_jenis_kuliah as d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
        LEFT JOIN pmb_jenis_sekolah as e ON e.id_jenis_sekolah = a.asal_sekolah
        JOIN akun_calon_maba as f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
        WHERE a.jurusan = '" . $id_jurusan . "' and f.jalur = 'PI' 
        and CAST(a.tgl_daftar as DATE) >= '" . $tahunAktif[0]->tanggal_mulai . "' and CAST(a.tgl_daftar as DATE) <= '" . $tahunAktif[0]->tanggal_selesai . "' 
        order by a.tgl_daftar desc limit 1500");
        return $hasil;
    }

    public function list_calon_maba_pindahan_filter($start, $end)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar, f.npm_lama 
        FROM maba_daftar as a
        JOIN pmb_jurusan as b ON a.jurusan = b.id_jurusan
        JOIN pmb_jenis_kuliah as d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
        LEFT JOIN pmb_jenis_sekolah as e ON e.id_jenis_sekolah = a.asal_sekolah
        JOIN akun_calon_maba as f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
        WHERE f.jalur = 'PI' 
        and CAST(a.tgl_daftar as DATE) >= '$start' and CAST(a.tgl_daftar as DATE) <= '$end' 
        order by a.tgl_daftar desc limit 1500");
        return $hasil;
    }

    public function list_calon_maba_pindahan_filter_jurusan($start, $end, $id_jurusan)
    {
        $hasil = $this->db->query("SELECT a.id_maba_daftar, a.ktp, a.telp, f.email, a.alamat, a.tempat_lahir, a.tgl_lahir, a.tgl_daftar, a.fullname, b.nama_jurusan, d.jenis_kuliah, e.jenis_sekolah, a.nama_sekolah, a.file_konfirmasi_pembayaran, a.approve_status, a.approve_status_ulang, a.id_akun_calon_maba, f.status, a.nominal, a.url_dokumen, a.url_dokumen2, f.jalur, a.status_daftar, f.npm_lama 
        FROM maba_daftar as a
        JOIN pmb_jurusan as b ON a.jurusan = b.id_jurusan
        JOIN pmb_jenis_kuliah as d ON a.jadwal_perkuliahan = d.id_jenis_kuliah
        LEFT JOIN pmb_jenis_sekolah as e ON e.id_jenis_sekolah = a.asal_sekolah
        JOIN akun_calon_maba as f ON a.id_akun_calon_maba = f.id_akun_calon_maba 
        WHERE a.jurusan = '" . $id_jurusan . "' and f.jalur = 'PI' 
        and CAST(a.tgl_daftar as DATE) >= '$start' and CAST(a.tgl_daftar as DATE) <= '$end' 
        order by a.tgl_daftar desc limit 1500");
        return $hasil;
    }

    public function get_total_capacity($npmaktif)
    {
        if (empty($npmaktif)) return 0;

        $this->db->select_sum('daya_tampung');
        $this->db->from('pmb_tahun_ajaran');
        $this->db->where_in('kode_npm', $npmaktif);
        $query = $this->db->get();
        $result = $query->row();

        return $result ? (int) $result->daya_tampung : 0;
    }

    public function get_total_maba_da_count($tgl_awal, $tgl_akhir)
    {
        $this->db->where('approve_status', 1);
        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('tgl_daftar >=', $tgl_awal);
            $this->db->where('tgl_daftar <=', $tgl_akhir);
        }
        return $this->db->count_all_results('maba_daftar');
    }

    public function get_total_maba_du_count($tgl_awal, $tgl_akhir, $npmaktif)
    {
        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('waktu >=', $tgl_awal);
            $this->db->where('waktu <=', $tgl_akhir);
        }
        
        if (!empty($npmaktif)) {
            $npm_list = array_map(function($npm) {
                return "substr(npm,4,4) = " . $this->db->escape($npm);
            }, $npmaktif);
            $this->db->where("(" . implode(" OR ", $npm_list) . ")", NULL, FALSE);
        }
        
        return $this->db->count_all_results('maba_daftar_ulang');
    }
}

