<?php

require_once "../config.php";
$keyword=$_POST['keyword'];
$category=$_POST['category'];
$sql="select * from pegawai";

if($_POST["tombolcari"]) {
    if(!empty($keyword) and !empty($category)) {

        if($category=="status") {
            if($keyword=="TETAP"){
                $status=1;
            }elseif($keyword=="TIDAK TETAP"){
                $status=2;
            }
            $sql="select * from pegawai where $category like '%$status%'";
        }else{
            $sql="select * from pegawai where $category like '%$keyword%'";
        }
    }
}
$data = $db->query($sql);
//var_dump($ddata);
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Pegawai</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="./?p=dasboard">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dasborad Pegawai</li>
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
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="table-responsive">
                                <form method="post" action="#">
                                    <table>
                                        <tr>
                                            <td><a href="./?p=add-pegawai"><button type="button" class="btn btn-info"> + Add </button></a></td>
                                            <td width="10"></td>
                                            <td>
                                                <input type="text" name="keyword" class="form-control" placeholder="Masukkan kata kunci..." style="width: 200px" value="<?= $keyword; ?>">
                                            </td>
                                            <td><select name="category">
                                                    <option value="nrp" <?php if ($category == "nrp") echo "selected"; ?>>NRP</option>
                                                    <option value="nama" <?php if ($category == "nama") echo "selected"; ?>>Nama</option>
                                                    <option value="gender" <?php if ($category == "gender") echo "selected"; ?>>Gender</option>
                                                    <option value="status" <?php if ($category == "status") echo "selected"; ?>>Status</option>
                                                </select>
                                            </td>
                                            <td><input type="submit" class="btn btn-secondary" value="Cari" name="tombolcari"></td>
                                        </tr>
                                    </table>
                                </form>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <table class="table">
                                    <tbody class="table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>NO</th>
                                                <th>Nik</th>
                                                <th>Nama Pegawai</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Status</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $nomor = 1;
                                        foreach ($data as $d) {
                                            if ($d['status'] == 1) {
                                                $status = "TETAP";
                                            } elseif ($d['status'] == 2) {
                                                $status = "TIDAK_TETAP";
                                            } else {
                                                $status = "Tidak Diketahui";
                                            }
                                            echo "<tr><td>$nomor</td><td>$d[nrp]</td><td>$d[nama]</td><td>$d[gender]</td><td>$status</td>
                                                    <td><a href='./?p=detail-pegawai&id=$d[id]' class='btn btn-xs btn-info'>Detail</a>
                                                    <a href='./?p=edit-pegawai&id=$d[id]' class='btn btn-xs btn-warning'>Edit</a>
                                                    <a href='./?p=hapus-pegawai&id=$d[id]' class='btn btn-xs btn-danger'
                                                    onclick=\"return confirm('Apakah data akan dihapus?')\">Hapus</a></td></tr>";
                                            $nomor++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                <div class="col-md-6">
                                    <div id="sidebar-color-code" class="w-100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
</main> 