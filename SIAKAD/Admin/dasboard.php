        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Welcome Back Admin!!</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dasborad Admin</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                        </button>
                                        <button type="button" class="btn btn-tool" data-lte-toggle="card-remove"
                                            title="Remove">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        require_once "../config.php";
                                        $dosen_count = $db->query("SELECT COUNT(*) AS total FROM dosen")->fetch_assoc()['total'];
                                        $pegawai_count = $db->query("SELECT COUNT(*) AS total FROM pegawai")->fetch_assoc()['total'];
                                        $mahasiswa_count = $db->query("SELECT COUNT(*) AS total FROM mhs")->fetch_assoc()['total'];
                                        ?>
                                        <div class="col-md-4">
                                            <div class="card text-white bg-primary mb-3">
                                                <div class="card-body">
                                                    <h5 class="card-title">Jumlah Dosen</h5><br>
                                                    <p class="card-text display-4"><?=  $dosen_count ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card text-white bg-warning mb-3">
                                                <div class="card-body">
                                                    <h5 class="card-title">Jumlah Pegawai</h5><br>
                                                    <p class="card-text display-4"><?=  $pegawai_count ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card text-white bg-success mb-3">
                                                <div class="card-body">
                                                    <h5 class="card-title">Jumlah Mahasiswa</h5><br>
                                                    <p class="card-text display-4"><?=  $mahasiswa_count ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div id="sidebar-color-code" class="w-100"></div>
                                            <h2></h2>
                                        </div>
                                    </div>
                                </div>
        </main>