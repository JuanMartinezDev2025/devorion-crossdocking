<div class="iq-top-navbar bg-white shadow-sm py-2">
    <div class="iq-navbar-custom container-fluid">
        <nav class="navbar navbar-expand-lg navbar-light p-0">

            <div class="iq-navbar-logo d-flex align-items-center justify-content-between">
                <i class="ri-menu-line wrapper-menu h3 mb-0 text-primary"></i>
                <a href="main.php?inicio" class="header-logo d-flex align-items-center">
                    <img src="assets/images/logo.png" class="img-fluid rounded-normal light-logo mr-2" alt="logo" style="height:40px;">
                    
                </a>
            </div>

            <div class="d-flex align-items-center ml-auto">
                <button class="navbar-toggler border-0 bg-transparent" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-label="Toggle navigation">
                    <i class="ri-menu-3-line h4 mb-0 text-primary"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-list align-items-center">
                        <li class="caption-content">
                            <a href="#" class="iq-user-toggle d-flex align-items-center">
                                <img src="assets/images/user/1.jpg" class="img-fluid rounded-circle border border-primary" alt="user" style="height:40px;width:40px;">
                            </a>
                            <div class="iq-user-dropdown">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center mb-0">
                                        <div class="header-title">
                                            <h4 class="card-title mb-0">Perfil</h4>
                                        </div>
                                        <div class="close-data text-right badge badge-primary cursor-pointer"><i class="ri-close-fill"></i></div>
                                    </div>
                                    <div class="data-scrollbar" data-scroll="2">
                                        <div class="card-body">
                                            <div class="profile-header">
                                                <div class="cover-container ">
                                                    <div class="media align-items-center mb-4">
                                                        <img src="assets/images/user/1.jpg" alt="profile-bg" class="rounded img-fluid avatar-80">
                                                        <div class="media-body profile-detail ml-3 rtl-mr-3 rtl-ml-0">
                                                            <h3><?php echo $_SESSION['name_user'] ?></h3>
                                                            <div class="d-flex flex-wrap">
                                                                <p class="mb-1"><?php echo $_SESSION['permisos_acceso'] ?></p>
                                                                <a href="#" onclick="logout()" class=" ml-3 rtl-mr-3 rtl-ml-0">Desconectar</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-6  col-6 pr-0">
                                                        <div class="profile-details text-center">
                                                            <a href="#" class="iq-sub-card bg-primary-light rounded-small p-2">
                                                                <div class="rounded iq-card-icon-small">
                                                                    <i class="ri-file-user-line"></i>
                                                                </div>
                                                                <h6 class="mb-0 ">My Profile</h6>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6  col-md-6 col-6">
                                                        <div class="profile-details text-center">
                                                            <a href="#" class="iq-sub-card bg-danger-light rounded-small p-2">
                                                                <div class="rounded iq-card-icon-small">
                                                                    <i class="ri-profile-line"></i>
                                                                </div>
                                                                <h6 class="mb-0 ">Edit Profile</h6>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6  col-6 pr-0">
                                                        <div class="profile-details text-center">
                                                            <a href="#" class="iq-sub-card bg-success-light rounded-small p-2">
                                                                <div class="rounded iq-card-icon-small">
                                                                    <i class="ri-account-box-line"></i>
                                                                </div>
                                                                <h6 class="mb-0 ">Account</h6>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6  col-6">
                                                        <div class="profile-details text-center">
                                                            <a href="#" class="iq-sub-card bg-info-light rounded-small p-2">
                                                                <div class="rounded iq-card-icon-small">
                                                                    <i class="ri-lock-line"></i>
                                                                </div>
                                                                <h6 class="mb-0 ">Settings</h6>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-3"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</div>