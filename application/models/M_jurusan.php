<?php

class M_jurusan extends CI_Model
{
    function get_jurusan($id)
    {
        return $this->db->get_where('pmb_jurusan', ['id_jurusan' => $id])->row_array();
    }

    function get_all_jurusan()
    {
        $this->db->where('status_aktif', 1);
        $this->db->order_by('nama_jurusan', 'ASC');
        return $this->db->get('pmb_jurusan')->result_array();
    }

    function get_jurusan_maba($idm)
    {
        return $this->db->query("SELECT pmb_jurusan.* FROM pmb_jurusan INNER JOIN maba_daftar ON pmb_jurusan.id_jurusan = maba_daftar.jurusan WHERE maba_daftar.id_akun_calon_maba = ?", ['id_akun_calon_maba' => $idm])->row_array();
    }

    function get_jurusan_pendaftar()
    {
        return $this->db->query("SELECT pmb_jurusan.nama_jurusan, MAX(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar` group by `jurusan`) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan GROUP BY pmb_jurusan.nama_jurusan ORDER BY total_pendaftar_jurusan DESC LIMIT 3;")->result_array();
    }

    function get_jurusan_daftar_ulang()
    {
        return $this->db->query("SELECT pmb_jurusan.nama_jurusan, MAX(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar_ulang` group by `jurusan`) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan GROUP BY pmb_jurusan.nama_jurusan ORDER BY total_pendaftar_jurusan DESC LIMIT 3;")->result_array();
    }

    function total_pendaftar()
    {
        return $this->db->query("SELECT SUM(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar` group by `jurusan` ORDER BY total_pendaftar_setiap_jurusan DESC LIMIT 3) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan;")->row_array();
    }

    function total_daftar_ulang()
    {
        return $this->db->query("SELECT SUM(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar_ulang` group by `jurusan` ORDER BY total_pendaftar_setiap_jurusan DESC LIMIT 3) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan;")->row_array();
    }

    function get_jurusan_pendaftar_thn($start, $end)
    {
        return $this->db->query("SELECT pmb_jurusan.nama_jurusan, MAX(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar` WHERE tgl_daftar BETWEEN ? AND ? group by `jurusan`) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan GROUP BY pmb_jurusan.nama_jurusan ORDER BY total_pendaftar_jurusan DESC LIMIT 3;", [0 => $start, 1 => $end])->result_array();
    }

    function get_jurusan_daftar_ulang_thn($start, $end)
    {
        return $this->db->query("SELECT pmb_jurusan.nama_jurusan, MAX(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar_ulang` WHERE waktu BETWEEN ? AND ? group by `jurusan`) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan GROUP BY pmb_jurusan.nama_jurusan ORDER BY total_pendaftar_jurusan DESC LIMIT 3;", [0 => $start, 1 => $end])->result_array();
    }

    function total_pendaftar_thn($start, $end)
    {
        return $this->db->query("SELECT SUM(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar` WHERE tgl_daftar BETWEEN ? AND ? group by `jurusan` ORDER BY total_pendaftar_setiap_jurusan DESC LIMIT 3) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan;", [0 => $start, 1 => $end])->row_array();
    }

    function total_daftar_ulang_thn($start, $end)
    {
        return $this->db->query("SELECT SUM(total_pendaftar.total_pendaftar_setiap_jurusan) AS total_pendaftar_jurusan FROM (select `jurusan`, count(`jurusan`) AS `total_pendaftar_setiap_jurusan` from `maba_daftar_ulang` WHERE waktu BETWEEN ? AND ? group by `jurusan` ORDER BY total_pendaftar_setiap_jurusan DESC LIMIT 3) as total_pendaftar INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = total_pendaftar.jurusan;", [0 => $start, 1 => $end])->row_array();
    }
  
  	function create_jurusan($data)
    {
      	$this->db->insert("pmb_jurusan", $data);
    }
  
  	function update_jurusan($data, $id_jurusan)
    {
      	$this->db->where("id_jurusan", $id_jurusan);
      	$this->db->update("pmb_jurusan", $data);
    }
  
  	function delete_jurusan($id_jurusan)
    {
      	$this->db->delete("pmb_jurusan", ["id_jurusan", $id_jurusan]);
    }
}
