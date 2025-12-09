<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Dosen</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Dosen</li>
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
                            <div class="col-lg-6">
                                <form method="post" action="#">
                                    <?php
                                    require_once "../config.php";
                                    $idx = $_GET['id'];

                                    if ($_POST['simpanEdit']) {
                                        $nidn = $_POST['nidn'];
                                        $nama = $_POST['nama'];
                                        $jk = $_POST['jk'];
                                        $fakultas = $_POST['fakultas'];
                                        $alamat = $_POST['alamat'];

                                        $sql = "update dosen set nidn='$nidn',nama='$nama', alamat='$alamat', fakultas='$fakultas', gender='$jk' where id='$idx'";
                                        $hasil = $db->query($sql);
                                        if ($hasil) {
                                            echo "<script>
                                            window.location.href='./?p=dosen';
                                            </script>";
                                        }
                                    }
                                    $sql = "select * from dosen where id='$idx'";
                                    $data = $db->query($sql);
                                    foreach ($data as $d) {
                                        switch ($d['fakultas']) {
                                            case '1':
                                                $fakultas = "FDS";
                                                $ksi = "selected";
                                                break;
                                            case '2':
                                                $fakultas = "FEBI";
                                                $sh = "selected";
                                                break;
                                            case '3':
                                                $fakultas = "FTIK";
                                                $uf = "selected";
                                                break;
                                            case '4':
                                                $fakultas = "FASYA";
                                                $uf = "selected";
                                                break;
                                            case '5':
                                                $fakultas = "FUAH";
                                                $tk = "selected";
                                                break;
                                            default:
                                                $fakultas = "Tidak Dikenal";
                                                break;
                                        }

                                        if ($d['gender'] == 'L') {
                                            $l = "checked";
                                            $p = "";
                                        } else {
                                            $l = "";
                                            $p = "checked";
                                        }
                                        echo "<table border=1 class=table table-striped table-hover'>
                                        <tr><td>NIDN</td><td><input type='number' name='nidn' value='$d[nidn]'></td></tr>
                                        <tr><td>NAMA</td><td><input type='text' name='nama' value='$d[nama]'></td></tr>
                                        <tr><td>Jenis Kelamin</td><td>
                                        <input type='radio' name='jk' value='L' $l> Laki-laki
                                        <input type='radio' name='jk' value='P' $p> Perempuan</td></tr>
                                        <tr><td>Fakultas</td><td>
                                        <select name='fakultas'>
                                        <option></option>
                                        <option value='1' $ksi>FDS</option>
                                        <option value='2' $sh>FEBI</option>
                                        <option value='3' $ufk>FTIK</option>
                                        <option value='4' $ds>FASYA</option>
                                        <option value='5' $tk>FUAH</option>
                                        </select>
                                        </td></tr>
                                        <tr><td>Alamat</td><td>
                                        <textarea name='alamat'>$d[alamat]</textarea></td></tr>
                                        <tr><td></td><td>
                                        <input type= 'submit' value='Simpan Perubahan' name='simpanEdit'
                                        class='btn btn-primary'>
                                        </td></tr>
                                        </table>";
                                    }
                                    ?>
                                    <a href="./?p=dosen">Kembali</a>
                                </form>
                            </div>
                        </div>
</main>