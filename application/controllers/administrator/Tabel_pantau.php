<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tabel_pantau extends CI_Controller
{

    function __construct()
    {

        parent::__construct();

        if ($this->session->userdata('status_admin') != "login") {
            redirect(base_url("index.php/administrator/login_admin"));
        }

        $this->load->model('User');
        $this->load->model('M_jurusan');
        $this->load->model('M_daftar_calon_maba');
    }

    private function normalize_live_prodi_name($name)
    {
        $cleanName = trim(preg_replace('/\s+/', ' ', (string) $name));

        if (preg_match('/^\[\s*RPL\s*\]\s*Magister\s+Teknik\s+Lingkungan$/i', $cleanName)) {
            return 'Magister Teknik Lingkungan';
        }

        if (preg_match('/^\[\s*RPL\s*\]\s*Magister\s+Teknik\s+Industri$/i', $cleanName)) {
            return 'Magister Teknik Industri';
        }

        return $cleanName;
    }

    private function is_live_excluded_prodi($name)
    {
        return (bool) preg_match('/^Desain\s+Produk$/i', (string) $name);
    }

    /**
     * Baca file JSON data tahun lalu (pelengkap DB).
     * Mengembalikan array [ 'Nama Prodi' => ['da'=>X, 'du'=>Y], ... ]
     */
    private function load_prev_year_json()
    {
        $jsonPath = APPPATH . 'data/pmb_prev_year.json';

        if (!file_exists($jsonPath)) {
            return array();
        }

        $raw = file_get_contents($jsonPath);
        if ($raw === false) {
            return array();
        }

        $items = json_decode($raw, true);
        if (!is_array($items)) {
            return array();
        }

        $result = array();

        foreach ($items as $item) {
            $prodiRaw = isset($item['prodi']) ? trim((string) $item['prodi']) : '';
            $prodi    = $this->normalize_live_prodi_name($prodiRaw);

            if ($this->is_live_excluded_prodi($prodi) || $prodi === '') {
                continue;
            }

            if (!isset($result[$prodi])) {
                $result[$prodi] = array('da' => 0, 'du' => 0);
            }

            // Setiap item bisa punya sub-array 'data' (format data maba 1.json)
            if (isset($item['data']) && is_array($item['data'])) {
                foreach ($item['data'] as $bulan) {
                    $result[$prodi]['da'] += (int)(isset($bulan['total_daftar'])        ? $bulan['total_daftar']        : 0);
                    $result[$prodi]['du'] += (int)(isset($bulan['total_daftar_ulang']) ? $bulan['total_daftar_ulang'] : 0);
                }
            } else {
                // Format flat (jaga-jaga)
                $result[$prodi]['da'] += (int)(isset($item['total_daftar'])        ? $item['total_daftar']        : 0);
                $result[$prodi]['du'] += (int)(isset($item['total_daftar_ulang']) ? $item['total_daftar_ulang'] : 0);
            }
        }

        return $result;
    }

    private function aggregate_live_rows($rows)
    {
        $aggregated = array();

        foreach ($rows as $row) {
            $name = $this->normalize_live_prodi_name(isset($row['nama_jurusan']) ? $row['nama_jurusan'] : '');
            if ($this->is_live_excluded_prodi($name)) {
                continue;
            }

            if (!isset($aggregated[$name])) { 
                $aggregated[$name] = array(
                    'name' => $name,
                    'da' => 0,
                    'du' => 0,
                );
            }

            $aggregated[$name]['da'] += (int) (isset($row['daftar']) ? $row['daftar'] : 0);
            $aggregated[$name]['du'] += (int) (isset($row['jml_daftar_ulang']) ? $row['jml_daftar_ulang'] : 0);
        }

        return $aggregated;
    }

    private function build_live_mode_confirmed_du($startDate, $endDate, $npmaktif, $limit = 10)
    {
        $rows = $this->M_daftar_calon_maba
            ->detail_DaftarUlang_tablePantau(0, $startDate, $endDate, $npmaktif, true)
            ->result_array();

        usort($rows, function ($a, $b) {
            return strcmp((string) ($b['waktu'] ?? ''), (string) ($a['waktu'] ?? ''));
        });

        $items = array();
        foreach ($rows as $row) {
            $name = trim((string) (isset($row['fullname']) ? $row['fullname'] : ''));
            $prodi = $this->normalize_live_prodi_name(isset($row['nama_jurusan']) ? $row['nama_jurusan'] : '');
            if ($name === '' || $this->is_live_excluded_prodi($prodi)) {
                continue;
            }

            $items[] = array(
                'name' => $name,
                'prodi' => $prodi ?: '-',
                'npm' => isset($row['npm']) ? (string) $row['npm'] : '-',
                'confirmed_at' => isset($row['waktu']) ? (string) $row['waktu'] : '-',
            );

            if (count($items) >= (int) $limit) {
                break;
            }
        }

        return $items;
    }

    private function build_live_mode_payload($startDate, $endDate, $npmaktif, $topLimit = 13)
    {
        $currentRows    = $this->M_daftar_calon_maba->list_tabel_pantau_filter($startDate, $endDate, $npmaktif)->result_array();
        $confirmedDuRecent = $this->build_live_mode_confirmed_du($startDate, $endDate, $npmaktif, 10);

        // ── Data tahun lalu: ambil dari JSON (ringan, tidak query DB) ──
        $previousMap = $this->load_prev_year_json();

        // ── Data tahun ini: dari DB ──
        $currentMap = $this->aggregate_live_rows($currentRows);

        $allNames = array_unique(array_merge(array_keys($currentMap), array_keys($previousMap)));

        $combined = array();
        foreach ($allNames as $name) {
            $currentDa = isset($currentMap[$name]) ? (int) $currentMap[$name]['da'] : 0;
            $currentDu = isset($currentMap[$name]) ? (int) $currentMap[$name]['du'] : 0;
            $prevDa    = isset($previousMap[$name]) ? (int) $previousMap[$name]['da'] : 0;
            $prevDu    = isset($previousMap[$name]) ? (int) $previousMap[$name]['du'] : 0;

            $deltaDa = $currentDa - $prevDa;
            $deltaDu = $currentDu - $prevDu;

            $yoyDa = 0;
            if ($prevDa > 0) {
                $yoyDa = round(($deltaDa / $prevDa) * 100, 2);
            } elseif ($currentDa > 0) {
                $yoyDa = 100;
            }

            $yoyDu = 0;
            if ($prevDu > 0) {
                $yoyDu = round(($deltaDu / $prevDu) * 100, 2);
            } elseif ($currentDu > 0) {
                $yoyDu = 100;
            }

            $combined[] = array(
                'name' => $name,
                'current_da' => $currentDa,
                'current_du' => $currentDu,
                'previous_da' => $prevDa,
                'previous_du' => $prevDu,
                'delta_da' => $deltaDa,
                'delta_du' => $deltaDu,
                'yoy_da' => $yoyDa,
                'yoy_du' => $yoyDu,
            );
        }

        $rankDaCurrent = $combined;
        usort($rankDaCurrent, function ($a, $b) {
            if ($a['current_da'] === $b['current_da']) {
                return strcmp($a['name'], $b['name']);
            }
            return $b['current_da'] <=> $a['current_da'];
        });

        $rankDaPrevious = $combined;
        usort($rankDaPrevious, function ($a, $b) {
            if ($a['previous_da'] === $b['previous_da']) {
                return strcmp($a['name'], $b['name']);
            }
            return $b['previous_da'] <=> $a['previous_da'];
        });

        $rankDuCurrent = $combined;
        usort($rankDuCurrent, function ($a, $b) {
            if ($a['current_du'] === $b['current_du']) {
                return strcmp($a['name'], $b['name']);
            }
            return $b['current_du'] <=> $a['current_du'];
        });

        $rankDuPrevious = $combined;
        usort($rankDuPrevious, function ($a, $b) {
            if ($a['previous_du'] === $b['previous_du']) {
                return strcmp($a['name'], $b['name']);
            }
            return $b['previous_du'] <=> $a['previous_du'];
        });

        $prevDaRanks = array();
        foreach ($rankDaPrevious as $i => $row) {
            $prevDaRanks[$row['name']] = $i + 1;
        }

        $prevDuRanks = array();
        foreach ($rankDuPrevious as $i => $row) {
            $prevDuRanks[$row['name']] = $i + 1;
        }

        foreach ($rankDaCurrent as $i => &$row) {
            $currentRank = $i + 1;
            $previousRank = isset($prevDaRanks[$row['name']]) ? $prevDaRanks[$row['name']] : null;
            $row['rank'] = $currentRank;
            $row['rank_change'] = $previousRank ? ($previousRank - $currentRank) : null;
        }
        unset($row);

        foreach ($rankDuCurrent as $i => &$row) {
            $currentRank = $i + 1;
            $previousRank = isset($prevDuRanks[$row['name']]) ? $prevDuRanks[$row['name']] : null;
            $row['rank'] = $currentRank;
            $row['rank_change'] = $previousRank ? ($previousRank - $currentRank) : null;
            $row['conversion_rate'] = $row['current_da'] > 0 ? round(($row['current_du'] / $row['current_da']) * 100, 2) : 0;
        }
        unset($row);

        $topDa = array_slice($rankDaCurrent, 0, (int) $topLimit);
        $topDu = array_slice($rankDuCurrent, 0, (int) $topLimit);

        $daConfirmed = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM maba_daftar WHERE DATE(tgl_daftar) BETWEEN ? AND ? AND approve_status = 1 AND status_daftar = 1",
            array($startDate, $endDate)
        )->row()->total;

        $daPending = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM maba_daftar WHERE DATE(tgl_daftar) BETWEEN ? AND ? AND (approve_status = 0 OR approve_status IS NULL)",
            array($startDate, $endDate)
        )->row()->total;

        $duConfirmed = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM maba_daftar_ulang WHERE DATE(waktu) BETWEEN ? AND ? AND npm IS NOT NULL AND npm <> ''",
            array($startDate, $endDate)
        )->row()->total;

        $duPending = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM maba_daftar_ulang WHERE DATE(waktu) BETWEEN ? AND ? AND (npm IS NULL OR npm = '')",
            array($startDate, $endDate)
        )->row()->total;

        $significant = array_values(array_filter($combined, function ($row) {
            return abs($row['yoy_da']) >= 10
                || abs($row['yoy_du']) >= 10
                || abs($row['delta_da']) >= 5
                || abs($row['delta_du']) >= 5;
        }));

        usort($significant, function ($a, $b) {
            $scoreA = max(abs($a['yoy_da']), abs($a['yoy_du']), abs($a['delta_da']), abs($a['delta_du']));
            $scoreB = max(abs($b['yoy_da']), abs($b['yoy_du']), abs($b['delta_da']), abs($b['delta_du']));
            if ($scoreA === $scoreB) {
                return strcmp($a['name'], $b['name']);
            }
            return $scoreB <=> $scoreA;
        });

        if (empty($significant)) {
            $significant = $combined;
            usort($significant, function ($a, $b) {
                $scoreA = max(abs($a['delta_da']), abs($a['delta_du']));
                $scoreB = max(abs($b['delta_da']), abs($b['delta_du']));
                if ($scoreA === $scoreB) {
                    return strcmp($a['name'], $b['name']);
                }
                return $scoreB <=> $scoreA;
            });
        }

        $significant = array_slice($significant, 0, 12);

        return array(
            'generated_at' => date('Y-m-d H:i:s'),
            'period' => array(
                'start'      => $startDate,
                'end'        => $endDate,
                'prev_source'=> 'json', // data tahun lalu dari file JSON
            ),
            'top_da' => $topDa,
            'top_du' => $topDu,
            'significant_movers' => $significant,
            'confirmed_du_recent' => $confirmedDuRecent,
            'side_data' => array(
                'da_confirmed' => $daConfirmed,
                'da_pending' => $daPending,
                'du_confirmed' => $duConfirmed,
                'du_pending' => $duPending,
            ),
        );
    }

    public function index()
    {
        $tahun = $this->User->getTahun();
        $data['totalMaba'] = $this->User->totalMaba($tahun[0]->tanggal_mulai, $tahun[0]->tanggal_selesai);

        $data['totalMabaDaftar'] = $this->User->totalMabaDaftar();
        $data['totalMabaDaftarUlang'] = $this->User->totalMabaDaftarUlang();
        $data['totalAkun'] = $this->User->totalAkun();
        $data['tahun_ajaran'] = $this->M_daftar_calon_maba->list_tahun_ajaran();
        $data['periode'] = $this->M_daftar_calon_maba->getPeriode();
        $data['jurusan'] = $this->User->getJurusan();

        $data['title'] = 'Tabel Pemantauan';
        $data['menu'] = 'Tabel Pemantauan';
        $data['submenu'] = 'Tabel Pemantauan';
        $data['jenis_luaran'] = "";

        $tgl1 = $this->input->post('tgl_mulai');
        $tgl2 = $this->input->post('tgl_selesai');
        $jl = $this->input->post('jl') ?? 1;
        $luaran = $this->input->post('luaran') ?? 1;
        $npmaktif = $this->input->post('npmaktif');
        $periode = $this->input->post('periodeaktif') ?? 0;

        if (empty($npmaktif)) {
            $npmaktif = array();
            foreach ($data['tahun_ajaran']->result_array() as $ta) {
                if ($ta['status_aktif'] == 1) {
                    $npmaktif[] = $ta['kode_npm'];
                }
            }
        }

        if (empty($tgl1)) {
            $tgl1 = $tahun[0]->tanggal_mulai;
        }
        if (empty($tgl2)) {
            $tgl2 = $tahun[0]->tanggal_selesai;
        }

        $data['start'] = $tgl1;
        $data['end'] = $tgl2;
        $data['jl_select'] = $jl;
        $data['luaran_select'] = $luaran;
        $data['periode_select'] = $periode;
        $data['npmaktif_select'] = $npmaktif;
        $data['tahunnpm'] = !empty($npmaktif) ? implode("-", $npmaktif) : '';
        if (!empty($luaran)) {
            if ($luaran == 1) {
                $data['jenis_luaran'] = 1;
                $data['total_maba_da'] = $this->M_daftar_calon_maba->get_total_maba_da_count($tgl1, $tgl2);
                $data['total_maba_du'] = $this->M_daftar_calon_maba->get_total_maba_du_count($tgl1, $tgl2, $npmaktif);
                $data_db = $this->M_daftar_calon_maba->list_tabel_pantau_filter($tgl1, $tgl2, $npmaktif);

                $data['asal_sekolah'] = $this->M_daftar_calon_maba->list_maba_by_jenis_sekolah($tgl1, $tgl2, $periode, $npmaktif)->result_array();
                $data['passing_grade'] = $this->M_daftar_calon_maba->get_avg_passing_grade($tgl1, $tgl2);
                $data['monthly_stats'] = $this->M_daftar_calon_maba->get_monthly_stats($tgl1, $tgl2, $npmaktif);

                // Hitung Tingkat Persaingan
                $total_capacity = $this->M_daftar_calon_maba->get_total_capacity($npmaktif);
                $data['total_capacity'] = $total_capacity;
                $data['tingkat_persaingan'] = ($total_capacity > 0) ? ($data['total_maba_da'] / $total_capacity) * 100 : 0;

                // Data buat Chart
                $char_da = array();
                $char_du = array();
                $char_index = array();
                foreach ($data_db->result_array() as $row) {
                    array_push($char_da, (int) $row['daftar']);
                    array_push($char_du, (int) $row['jml_daftar_ulang']);
                    array_push($char_index, $row['nama_jurusan']);
                }
                $data['char_da'] = $char_da;
                $data['char_du'] = $char_du;
                $data['char_index'] = $char_index;

                $data['url_exreport'] = base_url() . 'index.php/administrator/tabel_pantau/export_department_report?tgl1=' . $tgl1 . '&tgl2=' . $tgl2 . '&tahun=' . implode("-", $npmaktif) . '';

                $data['daftar_mhs'] = $data_db;
                $this->load->view('login_admin_new/v_tabel_pantau', $data);
            } elseif ($luaran == 2) {
                if ($jl == 1) {
                    $data['daftar_mhs'] = $this->M_daftar_calon_maba->list_calon_maba_all($tgl1, $tgl2);
                    $this->load->view('login_admin_new/v_export_daftar_awal', $data);
                } elseif ($jl == 2) {
                    $data['daftar_mhs'] = $this->M_daftar_calon_maba->list_daftar_ulang_all_table_pantau($tgl1, $tgl2, $npmaktif[0]);
                    $this->load->view('login_admin_new/v_export_daftar_ulang', $data);
                } elseif ($jl == 3) {
                    $data['daftar_mhs'] = $this->M_daftar_calon_maba->list_daftar_ulang_saja_table_pantau($tgl1, $tgl2, $npmaktif[0]);
                    $this->load->view('login_admin_new/v_export_daftar_ulang', $data);
                }
            } elseif ($luaran == 3) {
                $data['jenis_luaran'] = 3;
                $data_db = $this->M_daftar_calon_maba->list_month_table_pantau($tgl1, $tgl2, $npmaktif);
                // $data_da_monthly = $this->M_daftar_calon_maba->count_akun_maba_da_monthly($tgl1, $tgl2);
                // $data_du_monthly = $this->M_daftar_calon_maba->count_akun_maba_du_monthly($tgl1, $tgl2, $periode, $npmaktif);

                $char_da = array();
                $char_du = array();
                $char_index = array();
                foreach ($data_db->result_array() as $row) {
                    array_push($char_da, (int) $row['jumlah_maba_daftar']);
                    array_push($char_du, (int) $row['daftar_ulang_fix']);
                    array_push($char_index, $row['bulan_tahun']);
                }
                $data['char_da'] = $char_da;
                $data['char_du'] = $char_du;
                $data['char_index'] = $char_index;
                $data['url_exreport'] = base_url() . 'index.php/administrator/tabel_pantau/export_monthly_report?tgl1=' . $tgl1 . '&tgl2=' . $tgl2 . '&tahun=' . implode("-", $npmaktif) . '';
                $data['daftar_mhs'] = $data_db;
                $this->load->view('login_admin_new/v_tabel_pantau', $data);
            } elseif ($luaran == 4) {
                $start = $data['start'];
                $end = $data['end'];
                $data['daftar_mhs'] = $this->M_daftar_calon_maba->list_maba_by_jenis_sekolah($start, $end, $periode, $npmaktif)->result_array();


                $data['jenis_luaran'] = $luaran;

                $this->load->view('login_admin_new/v_tabel_pantau', $data);
            } elseif ($luaran == 5) {
                $data['jenis_luaran'] = 5;
                $data['daftar_mhs'] = $this->M_daftar_calon_maba->list_tabel_pantau_filter($tgl1, $tgl2, $npmaktif);
                $data['url_exreport'] = base_url() . 'index.php/administrator/tabel_pantau/export_department_report?tgl1=' . $tgl1 . '&tgl2=' . $tgl2 . '&tahun=' . implode("-", $npmaktif) . '';
                $this->load->view('login_admin_new/v_tabel_pantau', $data);
            }
        } else {
            $this->load->view('login_admin_new/v_tabel_pantau', $data);
        }
    }

    public function export_department_report()
    {

        $npmaktif = explode("-", $this->input->get('tahun'));
        $tgl1 = $this->input->get('tgl1');
        $tgl2 = $this->input->get('tgl2');
        $data['daftar_mhs'] = $this->M_daftar_calon_maba->list_tabel_pantau_filter($tgl1, $tgl2, $npmaktif);
        $this->load->view('login_admin_new/v_export_department_webreport', $data);
    }

    public function export_monthly_report()
    {
        $npmaktif = explode("-", $this->input->get('tahun'));
        $tgl1 = $this->input->get('tgl1');
        $tgl2 = $this->input->get('tgl2');
        $data['daftar_mhs'] = $this->M_daftar_calon_maba->list_month_table_pantau($tgl1, $tgl2, $npmaktif);
        $this->load->view('login_admin_new/v_export_monthly_webreport', $data);
    }

    public function export_detail_report()
    {
        $type = $this->input->get('type');
        $jurusan = $this->input->get('jurusan');
        $start = $this->input->get('start');
        $end = $this->input->get('end');

        if ($type == 'Daftar') {
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_Daftar_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_Daftar_tablePantau(null, $start, $end, true);
        } else if ($type == 'DReguler') {
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DReguler_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DReguler_tablePantau(null, $start, $end, true);
        } else if ($type == 'DRPL') {
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DRPL_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DRPL_tablePantau(null, $start, $end, true);
        } else if ($type == 'JDUPagi') {
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['jeniskul'] = true;
            $data['duis'] = true;
            $data['datauser'] = $this->M_daftar_calon_maba->detail_DaftarUlangJenisKul_tablePantau($start, $end, $npmaktif, 'PAGI');
        } else if ($type == 'JDUMalam') {
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['jeniskul'] = true;
            $data['duis'] = true;
            $data['datauser'] = $this->M_daftar_calon_maba->detail_DaftarUlangJenisKul_tablePantau($start, $end, $npmaktif, 'MALAM');
        } else if ($type == 'JDaftarUlang') {
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['duis'] = true;
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftarUlang_tablePantau($jurusan, $start, $end, $npmaktif)
                : $this->M_daftar_calon_maba->detail_DaftarUlang_tablePantau(null, $start, $end, $npmaktif, true);
        } else if ($type == 'JDUReguler') {
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['duis'] = true;
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftarUlangReguler_tablePantau($jurusan, $start, $end, $npmaktif)
                : $this->M_daftar_calon_maba->detail_DaftarUlangReguler_tablePantau(null, $start, $end, $npmaktif, true);
        } else if ($type == 'JDURPL') {
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['duis'] = true;
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftarUlangRPL_tablePantau($jurusan, $start, $end, $npmaktif)
                : $this->M_daftar_calon_maba->detail_DaftarUlangRPL_tablePantau(null, $start, $end, $npmaktif, true);
        } else if ($type == 'BDU') {
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_BelumDaftarUlang_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_BelumDaftarUlang_tablePantau(null, $start, $end, true);
        } else if ($type == 'DABelumBayar') {
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftaAwalBelumBayar_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DaftaAwalBelumBayar_tablePantau(null, $start, $end, true);
        } else if ($type == 'DUBelumBayar') {
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftaUlangBelumBayar_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DaftaUlangBelumBayar_tablePantau(null, $start, $end, true);
        }
        $this->load->view('login_admin_new/v_export_detail_department_table_pantau', $data);
    }

    public function detail()
    {
        $type = $this->input->get('type');
        $jurusan = $this->input->get('jurusan');
        $start = $this->input->get('start');
        $end = $this->input->get('end');

        if ($type == 'Daftar') {
            $data['title'] = 'Rincian Pemantauan Daftar';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_Daftar_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_Daftar_tablePantau(null, $start, $end, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=Daftar&start=' . $start . '&end=' . $end . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=Daftar&start=' . $start . '&end=' . $end . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'DReguler') {
            $data['title'] = 'Rincian Pemantauan Daftar Reguler';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DReguler_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DReguler_tablePantau(null, $start, $end, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=DReguler&start=' . $start . '&end=' . $end . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=DReguler&start=' . $start . '&end=' . $end . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'DRPL') {
            $data['title'] = 'Rincian Pemantauan Daftar RPL';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DRPL_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DRPL_tablePantau(null, $start, $end, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=DRPL&start=' . $start . '&end=' . $end . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=DRPL&start=' . $start . '&end=' . $end . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'JDaftarUlang') {
            $data['title'] = 'Rincian Pemantauan Daftar Ulang';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftarUlang_tablePantau($jurusan, $start, $end, $npmaktif)
                : $this->M_daftar_calon_maba->detail_DaftarUlang_tablePantau(null, $start, $end, $npmaktif, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=JDaftarUlang&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=JDaftarUlang&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'JDUPagi') {
            $data['title'] = 'Rincian Pemantauan Pagi';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['datauser'] = $this->M_daftar_calon_maba->detail_DaftarUlangJenisKul_tablePantau($start, $end, $npmaktif, 'PAGI');
            $data['urlexport'] = base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=JDUMalam&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'JDUMalam') {
            $data['title'] = 'Rincian Pemantauan Malam';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['datauser'] = $this->M_daftar_calon_maba->detail_DaftarUlangJenisKul_tablePantau($start, $end, $npmaktif, 'MALAM');
            $data['urlexport'] = base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=JDUMalam&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'JDUReguler') {
            $data['title'] = 'Rincian Pemantauan Daftar Ulang Reguler';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftarUlangReguler_tablePantau($jurusan, $start, $end, $npmaktif)
                : $this->M_daftar_calon_maba->detail_DaftarUlangReguler_tablePantau(null, $start, $end, $npmaktif, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=JDUReguler&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=JDUReguler&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'JDURPL') {
            $data['title'] = 'Rincian Pemantauan Daftar Ulang RPL';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $npmaktif = explode("-", $this->input->get('tahun'));
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftarUlangRPL_tablePantau($jurusan, $start, $end, $npmaktif)
                : $this->M_daftar_calon_maba->detail_DaftarUlangRPL_tablePantau(null, $start, $end, $npmaktif, true);

            // var_dump($data['datauser']->result());die;
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=JDURPL&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=JDURPL&start=' . $start . '&end=' . $end . '&tahun=' . implode("-", $npmaktif) . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'BDU') {
            $data['title'] = 'Rincian Pemantauan Belum Daftar Ulang';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_BelumDaftarUlang_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_BelumDaftarUlang_tablePantau(null, $start, $end, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=BDU&start=' . $start . '&end=' . $end . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=BDU&start=' . $start . '&end=' . $end . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'DABelumBayar') {
            $data['title'] = 'Rincian Pemantauan Daftar Awal Belum Bayar';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftaAwalBelumBayar_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DaftaAwalBelumBayar_tablePantau(null, $start, $end, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=DABelumBayar&start=' . $start . '&end=' . $end . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=DABelumBayar&start=' . $start . '&end=' . $end . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'DUBelumBayar') {
            $data['title'] = 'Rincian Pemantauan Daftar Ulang Belum Bayar';
            $data['menu'] = 'Tabel Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $data['datauser'] = !empty($jurusan) ? $this->M_daftar_calon_maba->detail_DaftaUlangBelumBayar_tablePantau($jurusan, $start, $end)
                : $this->M_daftar_calon_maba->detail_DaftaUlangBelumBayar_tablePantau(null, $start, $end, true);
            $data['urlexport'] = !empty($jurusan) ? base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?jurusan=' . $jurusan . '&type=DUBelumBayar&start=' . $start . '&end=' . $end . ''
                : base_url() . 'index.php/administrator/tabel_pantau/export_detail_report?type=DUBelumBayar&start=' . $start . '&end=' . $end . '';
            $this->load->view('login_admin_new/v_tabel_pantau_detail', $data);
        } else if ($type == 'Chart') {
            $npmaktif = explode("-", $this->input->get('tahun'));
            $dataResultUlang = $this->M_daftar_calon_maba->detail_DaftarUlang_tablePantau_chart($jurusan, $start, $end, $npmaktif);
            $dataTableDUDA = $this->M_daftar_calon_maba->detail_table_chart_by_jadwal_kuliah($jurusan, $start, $end, $npmaktif);
            $dataResultDaftar = $this->M_daftar_calon_maba->detail_Daftar_tablePantau($jurusan, $start, $end);

            $chartDataUlang = [];
            $chartDataDaftar = [];

            foreach ($dataResultUlang->result() as $row) {
                $month = date('Y-m', strtotime($row->waktu));
                if (!isset($chartDataUlang[$month])) {
                    $chartDataUlang[$month] = 0;
                }
                $chartDataUlang[$month]++;
            }

            foreach ($dataResultDaftar->result() as $row) {
                $month = date('Y-m', strtotime($row->tgl_daftar));
                if (!isset($chartDataDaftar[$month])) {
                    $chartDataDaftar[$month] = 0;
                }
                $chartDataDaftar[$month]++;
            }

            $startDate = new DateTime($start);
            $endDate = new DateTime($end);
            $categories = [];
            $chartDataFormattedUlang = [];
            $chartDataFormattedDaftar = [];

            while ($startDate <= $endDate) {
                $month = $startDate->format('Y-m');
                $categories[] = $startDate->format('M');

                $chartDataFormattedUlang[] = [
                    'x' => $startDate->format('M'),
                    'y' => isset($chartDataUlang[$month]) ? $chartDataUlang[$month] : 0
                ];

                $chartDataFormattedDaftar[] = [
                    'x' => $startDate->format('M'),
                    'y' => isset($chartDataDaftar[$month]) ? $chartDataDaftar[$month] : 0
                ];

                $startDate->modify('+1 month');
            }

            // Passing data to the view
            $data['chartDataUlang'] = $chartDataFormattedUlang;
            $data['chartDataDaftar'] = $chartDataFormattedDaftar;
            $data['dataTableDUDA'] = $dataTableDUDA;
            $data['categories'] = $categories;
            $data['title'] = 'Rincian Pemantauan Chart';
            $data['menu'] = 'Chart Pemantauan';
            $data['submenu'] = 'Rincian Pemantauan';
            $data['jurusan'] = $this->M_jurusan->get_jurusan($jurusan);
            $data['start'] = $start;
            $data['end'] = $end;

            $this->load->view('login_admin_new/v_tabel_pantau_detail_chart', $data);
        }
    }

    public function live_mode()
    {
        $tahun = $this->User->getTahun();
        $tahunAjaran = $this->M_daftar_calon_maba->list_tahun_ajaran();

        $start = !empty($tahun) && isset($tahun[0]->tanggal_mulai) ? $tahun[0]->tanggal_mulai : date('Y-m-01');
        $end = !empty($tahun) && isset($tahun[0]->tanggal_selesai) ? $tahun[0]->tanggal_selesai : date('Y-m-t');

        $npmaktif = array();
        foreach ($tahunAjaran->result_array() as $ta) {
            if ((int) $ta['status_aktif'] === 1) {
                $npmaktif[] = $ta['kode_npm'];
            }
        }

        $data['title'] = 'Live Mode PMB';
        $data['live_data_url'] = base_url('index.php/administrator/tabel_pantau/live_mode_data');
        $data['initial_payload'] = $this->build_live_mode_payload($start, $end, $npmaktif, 13);
        $data['side_data'] = isset($data['initial_payload']['side_data']) ? $data['initial_payload']['side_data'] : array(
            'da_confirmed' => 0,
            'da_pending' => 0,
            'du_confirmed' => 0,
            'du_pending' => 0,
        );

        $this->load->view('login_admin_new/v_tabel_pantau_live', $data);
    }

    public function live_mode_data()
    {
        $tahun = $this->User->getTahun();
        $tahunAjaran = $this->M_daftar_calon_maba->list_tahun_ajaran();

        $start = !empty($tahun) && isset($tahun[0]->tanggal_mulai) ? $tahun[0]->tanggal_mulai : date('Y-m-01');
        $end = !empty($tahun) && isset($tahun[0]->tanggal_selesai) ? $tahun[0]->tanggal_selesai : date('Y-m-t');

        $npmaktif = array();
        foreach ($tahunAjaran->result_array() as $ta) {
            if ((int) $ta['status_aktif'] === 1) {
                $npmaktif[] = $ta['kode_npm'];
            }
        }

        $payload = $this->build_live_mode_payload($start, $end, $npmaktif, 13);

        $response = array(
            'status' => true,
            'data' => $payload,
        );

        $this->output
            ->set_content_type('application/json')
            ->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0')
            ->set_header('Pragma: no-cache')
            ->set_output(json_encode($response));
    }
}
