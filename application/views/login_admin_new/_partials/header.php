<header class="header navbar navbar-expand-sm justify-content-between">
    <a href="javascript:void(0);" class="sidebarCollapse" data-placement="bottom"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg></a>
    <div class="nav-logo align-self-center">
        <a href="#"><img alt="logo" style="height: 40px;" src="<?php echo base_url() ?>new_assets/pmb_assets/img/Logo-PMB-2.png"> <span class="navbar-brand-name"></span></a>
    </div>
    <ul class="navbar-item flex-row nav-dropdowns ml-auto">
        <li class="nav-item order-lg-0 order-1" style="margin-right: 12px;">
            <style>
                /* Professional, subtle Live Mode button */
                .btn-livemode{display:inline-flex;align-items:center;gap:10px;padding:7px 14px;border-radius:10px;background:#fff;color:#0f172a;font-weight:600;border:1px solid rgba(15,23,42,0.06);box-shadow:0 4px 10px rgba(15,23,42,0.06);transition:transform .12s ease,box-shadow .12s ease}
                .btn-livemode:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(15,23,42,0.08)}
                .btn-livemode:active{transform:translateY(0);box-shadow:0 4px 12px rgba(15,23,42,0.06)}
                .btn-livemode .icon{width:18px;height:18px;display:inline-flex;align-items:center;justify-content:center;color:#2563eb}
                .btn-livemode .live-dot{width:8px;height:8px;border-radius:50%;background:#16a34a;box-shadow:0 0 0 6px rgba(22,163,74,0.06);display:inline-block}
                .btn-livemode .label{display:inline-block}
                @media (max-width:576px){.btn-livemode{padding:6px 10px;border-radius:8px;font-size:14px}}
            </style>
            <a href="<?php echo base_url('index.php/administrator/tabel_pantau/live_mode'); ?>" target="_blank" class="btn-livemode" title="Open Live Mode in new tab" aria-label="Open Live Mode in new tab">
                <span class="icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v3"></path>
                        <path d="M12 18v3"></path>
                        <path d="M5 7.5l2 1.15"></path>
                        <path d="M17 15.35l2 1.15"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </span>
                <span class="live-dot" aria-hidden="true"></span>
                <span class="label">Live Mode</span>
            </a>
        </li>
        <li class="nav-item dropdown user-profile-dropdown order-lg-0 order-1">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle user" id="user-profile-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="media">
                    <img src="<?php echo base_url(); ?>assets/pmb_assets/img/demo/user-avatar.jpg" alt="">
                    <div class="media-body align-self-center">
                        <h6><?php echo $this->session->userdata("nama_user"); ?></h6>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </a>
            <div class="dropdown-menu animated fadeInUp" aria-labelledby="user-profile-dropdown">
                <div class="">
                    <div class="dropdown-item">
                        <a class="" href="<?= base_url('index.php/account_setting') ?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg> Accont Settings</a>
                    </div>
                    <div class="dropdown-item">
                        <a class="" href="<?php echo base_url(); ?>index.php/administrator/login_admin/logout"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg> Sign Out</a>
                    </div>
                </div>
            </div>
        </li>
    </ul>
</header>