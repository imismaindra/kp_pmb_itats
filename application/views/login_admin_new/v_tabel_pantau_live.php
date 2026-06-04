<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title : 'Live Mode PMB'; ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('new_assets/pmb_assets/img/Logo-PMB-2.png'); ?>">
    <link rel="shortcut icon" href="<?= base_url('new_assets/pmb_assets/img/Logo-PMB-2.png'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= base_url('new_assets/pmb_assets/css/live_mode.css?v=' . time()); ?>">
</head>

<body>
    <div class="ambient" aria-hidden="true">
        <div class="orb o1"></div>
        <div class="orb o2"></div>
    </div>

    <main class="live-shell">
        <!-- NAVBAR -->
        <header class="live-header">
            <div class="brand-block">
                <img src="<?= base_url('new_assets/pmb_assets/img/Logo-PMB-2.png'); ?>" alt="Logo PMB"
                    class="brand-logo">
                <div>
                    <h1 class="main-title">PMB ITATS Live Board</h1>
                    <p class="sub-title" id="period-text">Memuat periode data...</p>
                </div>
            </div>
            <div class="nav-right">
                <div class="live-badge" role="status" aria-label="Data langsung">
                    <span class="live-dot"></span>LIVE
                </div>
                <div class="meta-group">
                    <div class="meta-block">
                        <span class="meta-label">Update Data</span>
                        <strong id="updated-at">—</strong>
                    </div>
                    <div class="meta-block">
                        <span class="meta-label">Waktu Lokal</span>
                        <strong id="clock-now">—</strong>
                    </div>
                </div>
            </div>
        </header>

        <!-- TABS -->
        <div class="tabs-wrapper">
            <div class="tabs-bar" role="tablist">
                <button class="tab-btn active" data-tab="daftar-ulang" role="tab" aria-selected="true">
                    <i class="fa-solid fa-rotate" style="font-size:11px;" aria-hidden="true"></i>Daftar Ulang
                    <span class="tab-count" id="count-du">0</span>
                </button>
                <button class="tab-btn" data-tab="daftar-awal" role="tab" aria-selected="false">
                    <i class="fa-solid fa-pen-to-square" style="font-size:11px;" aria-hidden="true"></i>Daftar Awal
                    <span class="tab-count" id="count-da">0</span>
                </button>
                <button class="tab-btn" data-tab="perubahan" role="tab" aria-selected="false">
                    <i class="fa-solid fa-bolt" style="font-size:11px;" aria-hidden="true"></i>Perubahan Signifikan
                    <span class="tab-count" id="count-sig">0</span>
                </button>
                <div class="tab-indicator" id="tab-indicator" aria-hidden="true"></div>
            </div>
            <div class="tab-progress" id="tab-progress"></div>
        </div>

        <!-- STATS STRIP -->
        <div class="stats-strip" aria-label="Ringkasan statistik">
            <div class="stat-item">
                <div class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></div>
                <div class="stat-info">
                    <div class="stat-label" id="s-label-1">Total</div>
                    <div class="stat-value" id="s-val-1">0</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i></div>
                <div class="stat-info">
                    <div class="stat-label" id="s-label-2">Naik</div>
                    <div class="stat-value" id="s-val-2">0</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fa-solid fa-arrow-trend-down" aria-hidden="true"></i></div>
                <div class="stat-info">
                    <div class="stat-label" id="s-label-3">Turun</div>
                    <div class="stat-value" id="s-val-3">0</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></div>
                <div class="stat-info">
                    <div class="stat-label" id="s-label-4">Prodi</div>
                    <div class="stat-value" id="s-val-4">0</div>
                </div>
            </div>
        </div>

        <!-- CONTENT: side panel + table -->
        <div class="content-area">
            <!-- SIDE PANEL -->
            <aside class="side-panel" aria-label="Status DA dan DU">
                <div class="side-card card-da">
                    <div class="card-abbr">DA</div>
                    <div class="card-confirmed">
                        <div class="card-lbl-top"><i class="fa-solid fa-circle-check"
                                aria-hidden="true"></i>Terkonfirmasi</div>
                        <div class="card-num-top" id="da-confirmed">0</div>
                        <div class="card-glow-green"></div>
                    </div>
                    <div class="card-line"></div>
                    <div class="card-pending">
                        <div class="card-lbl-bot"><i class="fa-regular fa-clock" aria-hidden="true"></i>Menunggu</div>
                        <div class="card-num-bot" id="da-pending">0</div>
                        <div class="card-glow-amber"></div>
                    </div>
                    <div class="card-status"><i class="fa-solid fa-circle" style="color:var(--s1-color);"
                            aria-hidden="true"></i>Daftar Awal</div>
                </div>
                <div class="side-card card-du">
                    <div class="card-abbr">DU</div>
                    <div class="card-confirmed">
                        <div class="card-lbl-top"><i class="fa-solid fa-circle-check"
                                aria-hidden="true"></i>Terkonfirmasi</div>
                        <div class="card-num-top" id="du-confirmed">0</div>
                        <div class="card-glow-green"></div>
                    </div>
                    <div class="card-line"></div>
                    <div class="card-pending">
                        <div class="card-lbl-bot"><i class="fa-regular fa-clock" aria-hidden="true"></i>Menunggu</div>
                        <div class="card-num-bot" id="du-pending">0</div>
                        <div class="card-glow-amber"></div>
                    </div>
                    <div class="card-status"><i class="fa-solid fa-circle" style="color:var(--accent);"
                            aria-hidden="true"></i>Daftar Ulang</div>
                </div>
            </aside>

            <!-- TABLE -->
            <section class="table-section">
                <div class="table-thead layout-default" id="table-thead" aria-hidden="true">
                    <div class="th">#</div>
                    <div class="th">Program Studi</div>
                    <div class="th th-center" id="th-prev-year">Tahun Lalu</div>
                    <div class="th th-center" id="th-curr-year">Tahun Ini</div>
                    <div class="th th-center">Perubahan</div>
                </div>
                <div class="table-scroll-wrap no-fade" id="table-scroll-wrap">
                    <div id="table-tbody"></div>
                </div>
                <div class="table-footer">
                    <span><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span id="footer-note">Persentase
                            dari total seluruh program studi</span></span>
                    <span>Auto-refresh setiap 30 detik</span>
                </div>
            </section>
        </div>

        <!-- BOTTOM TICKER -->
        <div class="ticker-bar" role="marquee" aria-label="Perubahan signifikan">
            <div class="ticker-label"><i class="fa-solid fa-bolt" aria-hidden="true"></i>Signifikan</div>
            <div class="ticker-track">
                <div class="ticker-content" id="ticker-content"></div>
            </div>
        </div>
    </main>

    <script>
        window.liveModeConfig = {
            dataUrl: <?= json_encode(isset($live_data_url) ? $live_data_url : ''); ?>,
            initialPayload: <?= json_encode(isset($initial_payload) ? $initial_payload : array()); ?>,
            rotateMs: 25000,
            pollingMs: 15000,
            testAnimation: false,
            sideData: <?= json_encode(isset($side_data) ? $side_data : array(
                            'da_confirmed' => 0,
                            'da_pending' => 0,
                            'du_confirmed' => 0,
                            'du_pending' => 0,
                        )); ?>
        };
    </script>
    <script src="<?= base_url('new_assets/pmb_assets/js/live_mode.js?v=' . time()); ?>"></script>
</body>

</html>