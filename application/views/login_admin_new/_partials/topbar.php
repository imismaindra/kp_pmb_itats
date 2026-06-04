<div class="topbar-nav header navbar" role="banner">
    <nav id="topbar">
        <ul class="navbar-nav theme-brand flex-row  text-center">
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
                <ul class="collapse submenu list-unstyled" id="pendaftaran" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/user_admin'; ?>">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/akun_maba'; ?>">Maba Account</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/rekap'; ?>">Rekap</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/tabel_pantau'; ?>">Tabel Pemantuan</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/cetak_brosur'; ?>">Cetak Brosur</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/sumber_pendaftaran_camaba'; ?>">Sumber Pendaftaran Maba</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/sumber_pendaftaran_camaba/jumlah_register'; ?>">Jumlah Registrasi Akun</a>
                    </li>
                    <?php
                    $id_user = $this->session->userdata('id_user');
                    $role = $this->session->userdata('role');
                    ?>
                        <li>
                            <a href="<?php echo base_url() . 'index.php/administrator/agen_promosi'; ?>">Agen Marketing</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() . 'index.php/administrator/voucher'; ?>">Voucher</a>
                        </li>

                    <?php if ($role == 1 || in_array($id_user, [1, 21])): ?>
                        <li>
                            <a href="<?php echo base_url() . 'index.php/administrator/approval_promosi'; ?>">Approval Promosi</a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/daftar_reward'; ?>">Daftar Rewards</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/akumulasi_pembayaran/dpp'; ?>">Akumulasi Pendapatan DPP</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/akumulasi_pembayaran/spp'; ?>">Akumulasi Pendapatan SPP</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/daftar_reward/hasil'; ?>">Hasil Rewards</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/tahun_ajaran'; ?>">Tahun Ajaran</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/rekapitulasi'; ?>">Rekapitulasi</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/user_admin/admin_management'; ?>">
                            <span>Manajemen User Admin</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/list_atribut_mahasiswa'; ?>">Atribut mahasiswa</a>
                    </li>
                    <?php if ($this->session->userdata('id_user') == '23'): ?>
                        <li>
                            <a href="<?php echo base_url() . 'index.php/administrator/perubahan_rekomendasi'; ?>">Perubahan Rekomendasi</a>
                        </li>
                    <?php elseif ($this->session->userdata('id_user') == '21'): ?>
                        <li>
                            <a style="white-space: normal !important;" href="<?php echo base_url() . 'index.php/administrator/perubahan_rekomendasi/verifikasi'; ?>">Konfirmasi Perubahan Rekomendasi</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </li>

            <li class="menu single-menu">
                <a href="#pendaftaran" data-toggle="collapse" aria-expanded="true" class="dropdown-toggle">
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
                <ul class="collapse submenu list-unstyled" id="pendaftaran" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/mahasiswa'; ?>"><strong>Mahasiswa (Semua)</strong></a>
                    </li>
                    <!-- <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba'; ?>">Sarjana Offline</a>
                    </li> -->
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_online'; ?>">Sarjana Online</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_rpl'; ?>">Sarjana RPL</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_pindahan'; ?>">Pindahan</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_pasca'; ?>">Magister</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/calon_maba_pasca_rpl'; ?>">Magister RPL</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/maba_daftar_ulang?v=reguler'; ?>">Daftar Ulang Online</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/maba_daftar_ulang?v=rpl'; ?>">Daftar Ulang RPL</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/pasca_daftar_ulang'; ?>">Daftar Ulang Pasca</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/pasca_rpl_daftar_ulang'; ?>">Daftar Ulang Pasca RPL</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/belum_daftar_ulang'; ?>">Belum Daftar</a>
                    </li>
                    
                </ul>
            </li>
            <li class="menu single-menu">
                <a href="#jurusan" data-toggle="collapse" aria-expanded="true" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-slack">
                            <path d="M14.5 10c-.83 0-1.5-.67-1.5-1.5v-5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5z"></path>
                            <path d="M20.5 10H19V8.5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"></path>
                            <path d="M9.5 14c.83 0 1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5S8 21.33 8 20.5v-5c0-.83.67-1.5 1.5-1.5z"></path>
                            <path d="M3.5 14H5v1.5c0 .83-.67 1.5-1.5 1.5S2 16.33 2 15.5 2.67 14 3.5 14z"></path>
                            <path d="M14 14.5c0-.83.67-1.5 1.5-1.5h5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-5c-.83 0-1.5-.67-1.5-1.5z"></path>
                            <path d="M15.5 19H14v1.5c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5z"></path>
                            <path d="M10 9.5C10 8.67 9.33 8 8.5 8h-5C2.67 8 2 8.67 2 9.5S2.67 11 3.5 11h5c.83 0 1.5-.67 1.5-1.5z"></path>
                            <path d="M8.5 5H10V3.5C10 2.67 9.33 2 8.5 2S7 2.67 7 3.5 7.67 5 8.5 5z"></path>
                        </svg>
                        <span>Jurusan</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <ul class="collapse submenu list-unstyled" id="pendaftaran" data-parent="#jurusan">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/Jurusan'; ?>">Contact & Biaya</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/Spp'; ?>">Biaya Spp</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/grup_jurusan'; ?>">Group Jurusan</a>
                    </li>
                    <!-- <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/Konversi_mk_rpl'; ?>">Konversi Nilai Maba RPL</a>
                    </li> -->
                </ul>
            </li>
            <li class="menu single-menu">
                <a href="#pembayaran" data-toggle="collapse" aria-expanded="true" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                        </svg>
                        <span>Pembayaran</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <ul class="collapse submenu list-unstyled" id="pembayaran" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/pembayaran'; ?>">Daftar Pembayaran</a>
                    </li>
                    <?php if ($this->session->userdata('id_user') == '1'): ?>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/Pembayaran/sinkronasi_pembayaran'; ?>">Sinkronasi Pembayaran</a>
                    </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/item_pembayaran'; ?>">Item Pembayaran</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/Kategori_Pembayaran'; ?>">Kategori Pembayaran</a>
                    </li>
                </ul>
            </li>

            <li class="menu single-menu">
                <a href="#more" data-toggle="collapse" aria-expanded="true" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus-circle">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="16"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                        <span>More</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <ul class="collapse submenu list-unstyled" id="pendaftaran" data-parent="#topAccordion">
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/sync_mhs'; ?>">Sync Mhs</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/pengajuan_ktm'; ?>">List Pengajuan KTM</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/file_persyaratan_rpl'; ?>">File Persyaratan Rekognisi</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/master_pertanyaan'; ?>">Soal Test Camaba</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/program_promo'; ?>">Program Promo</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/atribut_mahasiswa'; ?>">Atribut Mahasiswa</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/properti_mahasiswa'; ?>">Properti Mahasiswa</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() . 'index.php/administrator/atribut_properti_mahasiswa'; ?>">Atribut Properti Mahasiswa</a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</div>