<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class User extends CI_Model
{
    function __construct()
    {
        $this->userTbl = 'users';
    }

    /*
     * get rows from the users table
     */
    function getRows($params = array())
    {
        $this->db->select('*');
        $this->db->from($this->userTbl);

        //fetch data by conditions
        if (array_key_exists("conditions", $params)) {
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key, $value);
            }
        }

        if (array_key_exists("id", $params)) {
            $this->db->where('id', $params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        } else {
            //set start and limit
            if (array_key_exists("start", $params) && array_key_exists("limit", $params)) {
                $this->db->limit($params['limit'], $params['start']);
            } elseif (!array_key_exists("start", $params) && array_key_exists("limit", $params)) {
                $this->db->limit($params['limit']);
            }

            $query = $this->db->get();
            if (array_key_exists("returnType", $params) && $params['returnType'] == 'count') {
                $result = $query->num_rows();
            } elseif (array_key_exists("returnType", $params) && $params['returnType'] == 'single') {
                $result = ($query->num_rows() > 0) ? $query->row_array() : FALSE;
            } else {
                $result = ($query->num_rows() > 0) ? $query->result_array() : FALSE;
            }
        }

        //return fetched data
        return $result;
    }

    /*
     * Insert user information
     */
    public function insert($data = array())
    {
        //add created and modified data if not included
        if (!array_key_exists("created", $data)) {
            $data['created'] = date("Y-m-d H:i:s");
        }

        if (!array_key_exists("modified", $data)) {
            $data['modified'] = date("Y-m-d H:i:s");
        }

        //insert user data to users table
        $insert = $this->db->insert($this->userTbl, $data);

        //return the status
        if ($insert) {
            return $this->db->insert_id();;
        } else {
            return false;
        }
    }

    public function totalMabaAll()
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("npm != ''");

        return $this->db->get()->result();
    }

    public function totalMaba($start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("npm != ''");
        $this->db->where("waktu BETWEEN '$start' AND '$end'");

        return $this->db->get()->result();
    }

    public function totalMabaDaftar()
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar');

        return $this->db->get()->result();
    }

    public function totalMabaDaftarUlang()
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');

        return $this->db->get()->result();
    }

    public function totalMabaKTMTerbit()
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("status_ktm = 3");

        return $this->db->get()->result();
    }

    public function totalMabaKTMBelumTerbit()
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("status_ktm < 3");

        return $this->db->get()->result();
    }

    public function totalAkun()
    {
        $this->db->select('count(*) as total');
        $this->db->from('akun_calon_maba');

        return $this->db->get()->result();
    }

    public function getTahun()
    {
        $this->db->from('pmb_tahun_ajaran');
        $this->db->where('status_aktif', 1);

        return $this->db->get()->result();
    }

    public function getTahunRPL()
    {
        $this->db->from('pmb_tahun_ajaran');
        $this->db->where('status_aktif', 2);

        return $this->db->get()->result();
    }

    public function getTahunAll()
    {
        $this->db->select('pmb_tahun_ajaran.*, pmb_periode.nama_periode');
        $this->db->from('pmb_tahun_ajaran');
        $this->db->join('pmb_periode', 'pmb_tahun_ajaran.id_pmb_periode = pmb_periode.id_pmb_periode', 'left');
        $this->db->order_by('pmb_tahun_ajaran.id_pmb_periode', 'ASC');
        $this->db->order_by('pmb_tahun_ajaran.id_pmb_tahun_ajaran', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getTahunById($id)
    {
        $this->db->from('pmb_tahun_ajaran');
        $this->db->where('id_pmb_tahun_ajaran', $id);

        return $this->db->get()->result();
    }

    public function getJurusan()
    {
        $this->db->from('pmb_jurusan');
        $this->db->where_not_in('id_jurusan', [10, 11]);

        return $this->db->get()->result();
    }

    public function updatePassword($data)
    {
        $this->db->where('id_akun_calon_maba', $data['id_akun_calon_maba']);
        $this->db->update('akun_calon_maba', $data);
    }

    public function totalMabaDaftarFilter($start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar');
        $this->db->where("tgl_daftar BETWEEN '$start' AND '$end'");

        return $this->db->get()->result();
    }

    public function totalMabaDaftarUlangFilter($start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("waktu BETWEEN '$start' AND '$end'");

        return $this->db->get()->result();
    }

    public function totalMabaKTMTerbitFilter($start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("waktu BETWEEN '$start' AND '$end'")->where("status_ktm = 3");

        return $this->db->get()->result();
    }

    public function totalMabaKTMBelumTerbitFilter($start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("waktu BETWEEN '$start' AND '$end'")->where("status_ktm < 3");

        return $this->db->get()->result();
    }

    public function totalAkunByJurusan($id_jurusan)
    {
        $this->db->select('count(*) as total');
        $this->db->from('akun_calon_maba');
        $this->db->join('maba_daftar_ulang', 'akun_calon_maba.id_akun_calon_maba = maba_daftar_ulang.id_akun_calon_maba');
        $this->db->join('pmb_jurusan', 'pmb_jurusan.id_jurusan = maba_daftar_ulang.jurusan');
        $this->db->where('maba_daftar_ulang.jurusan', $id_jurusan);

        return $this->db->get()->result();
    }

    public function totalMabaFilterByJurusan($jurusan, $start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("npm != ''");
        $this->db->where("jurusan = '$jurusan'");
        $this->db->where("waktu BETWEEN '$start' AND '$end'");

        return $this->db->get()->result();
    }

    public function totalMabaDaftarFilterByJurusan($jurusan, $start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar');
        $this->db->where("jurusan = '$jurusan'");
        $this->db->where("tgl_daftar BETWEEN '$start' AND '$end'");

        return $this->db->get()->result();
    }

    public function totalMabaDaftarUlangFilterByJurusan($jurusan, $start, $end)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("jurusan = '$jurusan'");
        $this->db->where("waktu BETWEEN '$start' AND '$end'");

        return $this->db->get()->result();
    }

    public function totalMabaByJurusan($jurusan)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("npm != ''");
        $this->db->where("jurusan = '$jurusan'");
        return $this->db->get()->result();
    }

    public function totalMabaDaftarByJurusan($jurusan)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar');
        $this->db->where("jurusan = '$jurusan'");
        return $this->db->get()->result();
    }

    public function totalMabaDaftarUlangByJurusan($jurusan)
    {
        $this->db->select('count(*) as total');
        $this->db->from('maba_daftar_ulang');
        $this->db->where("jurusan = '$jurusan'");
        return $this->db->get()->result();
    }

    public function totalMabaPerJalur()
    {
        return $this->db->query("SELECT COUNT(*) AS total_maba, pmb_jurusan.nama_jurusan, akun_calon_maba.jalur FROM akun_calon_maba INNER JOIN maba_daftar_ulang ON akun_calon_maba.id_akun_calon_maba = maba_daftar_ulang.id_akun_calon_maba INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = maba_daftar_ulang.jurusan WHERE npm != '' GROUP BY pmb_jurusan.id_jurusan, akun_calon_maba.jalur ORDER BY pmb_jurusan.id_jurusan")->result_array();
    }

    public function totalMabaPerJalurFiltered($start, $end)
    {
        return $this->db->query("SELECT COUNT(*) AS total_maba, pmb_jurusan.nama_jurusan, akun_calon_maba.jalur FROM akun_calon_maba INNER JOIN maba_daftar_ulang ON akun_calon_maba.id_akun_calon_maba = maba_daftar_ulang.id_akun_calon_maba INNER JOIN pmb_jurusan ON pmb_jurusan.id_jurusan = maba_daftar_ulang.jurusan WHERE npm != '' AND maba_daftar_ulang.waktu BETWEEN ? AND ? GROUP BY pmb_jurusan.id_jurusan, akun_calon_maba.jalur ORDER BY pmb_jurusan.id_jurusan;", [0 => $start, 1 => $end])->result_array();
    }

    public function totalMabaDAByTahunAjaran()
    {
        $query = $this->db->query("SELECT COUNT(*) AS total_maba_da FROM akun_calon_maba
                JOIN maba_daftar ON akun_calon_maba.id_akun_calon_maba = maba_daftar.id_akun_calon_maba
                ORDER BY ");

        return $query->result();
    }

    // public function totalMabaDUByTahunAjaran()
    // {
    //     $query = $this->db->query("SELECT DISTINCT pta.kode_npm, (SELECT COUNT(mdu.npm) FROM maba_daftar_ulang AS mdu WHERE substr(mdu.npm, 4,4) = pta.kode_npm) AS totalDU
    //     FROM pmb_tahun_ajaran AS pta ORDER BY pta.kode_npm ASC");

    //     return $query->result();
    // }

    // public function totalMabaRegByTahunAjaran()
    // {
    //     $query = $this->db->query("SELECT DISTINCT pta.kode_npm, akun_calon_maba.jalur, (SELECT COUNT(mdu.npm) FROM maba_daftar_ulang AS mdu WHERE substr(mdu.npm, 4, 4) = pta.kode_npm) AS totalReg FROM pmb_tahun_ajaran AS pta
    //     JOIN maba_daftar_ulang AS mdu ON substr(mdu.npm, 4, 4) = pta.kode_npm 
    //     JOIN akun_calon_maba ON akun_calon_maba.id_akun_calon_maba = mdu.id_maba_daftar_ulang 
    //     WHERE akun_calon_maba.jalur = '' ORDER BY pta.kode_npm ASC");

    //     return $query->result();
    // }

    // public function totalMabaTransByTahunAjaran()
    // {
    //     $query = $this->db->query("SELECT DISTINCT pta.kode_npm, akun_calon_maba.jalur, (SELECT COUNT(mdu.npm) FROM maba_daftar_ulang AS mdu WHERE substr(mdu.npm, 4, 4) = pta.kode_npm) AS totalReg FROM pmb_tahun_ajaran AS pta
    //     JOIN maba_daftar_ulang AS mdu ON substr(mdu.npm, 4, 4) = pta.kode_npm 
    //     JOIN akun_calon_maba ON akun_calon_maba.id_akun_calon_maba = mdu.id_maba_daftar_ulang 
    //     WHERE akun_calon_maba.jalur = 'T' ORDER BY pta.kode_npm ASC");

    //     return $query->result();
    // }

    public function totalMabaByTahunAjaran()
    {
        $query = $this->db->query("
            SELECT DISTINCT 
                pta.kode_npm, pta.daya_tampung, 
                (SELECT COUNT(mdu.npm) 
                FROM maba_daftar_ulang AS mdu 
                WHERE substr(mdu.npm, 4, 4) = pta.kode_npm) AS totalDU,
                
                (SELECT COUNT(mdu.npm) 
                FROM maba_daftar_ulang AS mdu 
                JOIN akun_calon_maba ON akun_calon_maba.id_akun_calon_maba = mdu.id_maba_daftar_ulang
                WHERE substr(mdu.npm, 4, 4) = pta.kode_npm
                AND akun_calon_maba.jalur = '') AS totalReg,
                
                (SELECT COUNT(mdu.npm) 
                FROM maba_daftar_ulang AS mdu 
                JOIN akun_calon_maba ON akun_calon_maba.id_akun_calon_maba = mdu.id_maba_daftar_ulang
                WHERE substr(mdu.npm, 4, 4) = pta.kode_npm
                AND akun_calon_maba.jalur = 'T') AS totalTrans
            FROM pmb_tahun_ajaran AS pta
            ORDER BY pta.kode_npm ASC
        ");

        return $query->result();
    }
}
