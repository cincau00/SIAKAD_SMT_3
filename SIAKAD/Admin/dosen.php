<?php

require_once "../config.php";
$keyword=$_POST['keyword'];
$category=$_POST['category'];
$sql="select * from dosen";

if($_POST["tombolcari"]) {
    if(!empty($keyword) and !empty($category)) {

        if($category=="fakultas") {
            if($keyword=="FDS"){
                $fakultas=1;
            }elseif($keyword=="FEBI"){
                $fakultas=2;
            }elseif($keyword=="FTIK"){
                $fakultas=3;
            }elseif($keyword=="FASYA"){
                $fakultas=4;
            }elseif($keyword=="FUAH"){
                $fakultas=5;
            }
            $sql="select * from dosen where $category like '%$fakultas%'";
        }else{
            $sql="select * from dosen where $category like '%$keyword%'";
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
                    <h3 class="mb-0">Data Dosen</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="./?p=dasboard">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dasborad Dosen</li>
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
                                    <i data-lte-icon="collapse" class="bi bi-daFEBI-lg"></i>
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
                                            <td><a href="./?p=add-dosen"><button type="button" class="btn btn-info"> + Add </button></a></td>
                                            <td width="10"></td>
                                            <td>
                                                <input type="text" name="keyword" class="form-control" placeholder="Masukkan kata kunci..." style="width: 200px" value="<?= $keyword; ?>">
                                            </td>
                                            <td><select name="category">
                                                    <option value="nidn" <?php if ($category == "nidn") echo "selected"; ?>>NIDN</option>
                                                    <option value="nama" <?php if ($category == "nama") echo "selected"; ?>>Nama</option>
                                                    <option value="gender" <?php if ($category == "gender") echo "selected"; ?>>Gender</option>
                                                    <option value="fakultas" <?php if ($category == "fakultas") echo "selected"; ?>>Fakultas</option>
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
                                                <th>NIDN</th>
                                                <th>Nama Dosen</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Fakultas</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $nomor = 1;
                                        foreach ($data as $d) {
                                            if ($d['fakultas'] == 1) {
                                                $fakultas = "FDS";
                                            } elseif ($d['fakultass'] == 2) {
                                                $fakultas = "FEBI";
                                            } elseif ($d['fakultas'] == 3) {
                                                $fakultas = "FTIK";
                                            } elseif ($d['fakultas'] == 4) {
                                                $fakultas = "FASYA";
                                            } elseif ($d['fakultas'] == 5) {
                                                $fakultas = "FUAH";
                                            }
                                            echo "<tr><td>$nomor</td><td>$d[nidn]</td><td>$d[nama]</td><td>$d[gender]</td><td>$fakultas</td>
                                                    <td><a href='./?p=detail-dosen&id=$d[id]' class='btn btn-xs btn-info'>Detail</a>
                                                    <a href='./?p=edit-dosen&id=$d[id]' class='btn btn-xs btn-warning'>Edit</a>
                                                    <a href='./?p=hapus-dosen&id=$d[id]' class='btn btn-xs btn-danger'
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