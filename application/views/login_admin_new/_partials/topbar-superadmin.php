<div class="topbar-nav header navbar" role="banner">
    <nav id="topbar">
        <ul class="navbar-nav theme-brand flex-row  text-center">
            <li class="nav-item theme-logo">
                <a href="index.html">
                    <img src="<?php echo base_url() ?>new_assets/pmb_assets/img/Logo-PMB-1.png" class="navbar-logo" style="width: auto !important;" alt="logo">
                </a>
            </li>
        </ul>

        <ul class="list-unstyled menu-categories" id="topAccordion">

            <li class="menu single-menu active">
                <a href="#dashboard" data-toggle="collapse" aria-expanded="true" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Dashboard</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <ul class="collapse submenu list-unstyled show" id="pendaftaran" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/user_admin'; ?>">
                            <span>Dashboard Utama</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/akun_maba'; ?>">Maba Account</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/tabel_pantau'; ?>">Tabel Pemantuan</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/tahun_ajaran'; ?>">Tahun Ajaran</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/user_admin/admin_management'; ?>">
                            <span>Manajemen User Admin</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="menu single-menu">
                <a href="#pendaftaran-link" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        <span>Pendaftaran</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <ul class="collapse submenu list-unstyled" id="pendaftaran-submenu" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba'; ?>">Sarjana Offline</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_online'; ?>">Sarjana Online</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_rpl'; ?>">Sarjana RPL</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_pasca'; ?>">Magister</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/maba_daftar_ulang?v=reguler'; ?>">Daftar Ulang Online</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/maba_daftar_ulang?v=rpl'; ?>">Daftar Ulang RPL</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/belum_daftar_ulang'; ?>">Belum Daftar</a>
                    </li>
                </ul>
            </li>

            <li class="menu single-menu">
                <a href="#jurusan-link" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus-circle">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="16"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                        <span>Jurusan</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <ul class="collapse submenu list-unstyled" id="jurusan-submenu" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/pengajuan_ktm'; ?>">List Pengajuan KTM</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/file_persyaratan_rpl'; ?>">File Persyaratan Rekognisi</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/master_pertanyaan'; ?>">Soal Test Camaba</a>
                    </li>
                </ul>
            </li>

            <li class="menu single-menu">
                <a href="#more-link" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                            <circle cx="12" cy="12" r="1"></circle>
                            <circle cx="19" cy="12" r="1"></circle>
                            <circle cx="5" cy="12" r="1"></circle>
                        </svg>
                        <span>More</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <ul class="collapse submenu list-unstyled" id="more-submenu" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/pengajuan_ktm'; ?>">List Pengajuan KTM</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/file_persyaratan_rpl'; ?>">File Persyaratan Rekognisi</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/master_pertanyaan'; ?>">Soal Test Camaba</a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</div>