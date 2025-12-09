
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Detail Pegawai</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="./?p=mahasiswa">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Pegawai</li>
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
                                <div class="col-lg-6">
                                    <?php
                                    $idx = $_GET['id'];
                                    require_once "../config.php";
                                    $sql = "select * from pegawai where id='$idx'";
                                    $data = $db->query($sql);
                                    foreach ($data as $d) {
                                        switch ($d['status']) {
                                            case '1':
                                                $status = "Tetap";
                                                break;
                                            case '2':
                                                $status = "Tidak Tetap";
                                                break;
                                            default;
                                                $status = "Tidak Dikenal";
                                                break;
                                        }
                                        echo "<table border=1 class='table table-striped table-hover'>
                                        <tr><td>NRP </td><td>$d[nrp]</td></tr>
                                        <tr><td>NAMA </td><td>$d[nama]</td></tr>
                                        <tr><td>Jenis Kelamin </td><td>$d[gender]</td></tr>
                                        <tr><td>Prodi </td><td>$status</td></tr>
                                        <tr><td>Alamat </td><td>$d[alamat]</td></tr>                                        
                                        </table>";
                                    }
                                    ?>
                                    <a href="./?p=pegawai">Kembali</a>
                                </div>
                                <div class="col-md-6">
                                    <div id="sidebar-color-code" class="w-100"></div>
                                </div>
                            </div>
                        </div>
</main>