<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Tambah Pegawai</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Pegawai</li>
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
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div id="sidebar-color-code" class="w-100"></div>
                                </div>
                            </div>
                            <form method="post" action="#">
                                <table>
                                    <tr>
                                        <td>NRP</td>
                                        <td><input type="number" name="nrp" class="form-control" value="<?= $nrp ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Nama Lengkap</td>
                                        <td><input type="text" name="nama" class="form-control" value="<?= $nama ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin</td>
                                        <td>
                                            <input type="radio" name="jk" value="L" id="jkL" <?php if ($jk == "L") echo "cheked"; ?>>
                                            <label for="jkL">Laki-laki</label>
                                            <input type="radio" name="jk" value="P" id="jkP" <?php if ($jk == "P") echo "cheked"; ?>>
                                            <label for="jkP">Perempuan</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td valign="top">Alamat</td>
                                        <td><textarea name="alamat" class="form-control " style="width: 300px"><?= $alamat ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td>
                                            <select class="form-control" name="status">
                                                <option value="1" <?php if ($status == "1") echo "selected"; ?>>Tetap</option>
                                                <option value="2" <?php if ($status == "2") echo "selected"; ?>>Tidak Tetap</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td><input type="submit" name="simpan" value="Simpan" class="btn btn-primary"></td>
                                    </tr>
                                </table>
                            </form>
                            <?php
                            if ($_POST['simpan']) {
                                $nrp = $_POST['nrp'];
                                $nama = $_POST['nama'];
                                $jk = $_POST['jk'];
                                $alamat = $_POST['alamat'];
                                $status = $_POST['status'];

                                require_once "../config.php";
                                $waktu = date("Y-m-d H:i:s");
                                $sql = "insert into pegawai set nrp='$nrp', nama='$nama', gender='$jk', alamat='$alamat', status='$status', waktu='$waktu'";
                                $tes = $db->query($sql);
                                if ($tes) {
                                    // echo "< a href='./?p=add-mhs'>Lihat Data</a>";
                                }
                            }
                            ?>
                            <a href='./?p=pegawai'>Lihat Data</a>
                        </div>
</main>