<?php

$p=$_GET['p'];

switch ($p) {
    case 'dosen': require_once"dosen.php";break;
    case 'dashboard': require_once"dashboard.php";break;

    case 'ringkasan-mengajar': require_once"ringkasan-mengajar.php";break;
    case 'jadwal-mengajar': require_once"jadwal-mengajar.php";break;
    case 'statistik-kinerja': require_once"statistik-kinerja.php";break;
    case 'jadwal-kuliah': require_once"jadwal-kuliah.php";break;
    case 'daftar-mahasiswa': require_once"daftar-mahasiswa.php";break;
    case 'absensi': require_once"absensi.php";break;

    case 'input-nilai': require_once"input-nilai.php";break;
    case 'daftar-nilai-mahasiswa': require_once"daftar-nilai-mahasiswa.php";break;
    case 'rekap-nilai': require_once"rekap-nilai.php";break;
    case 'transkip': require_once"transkip.php";break;

    case 'proposal-riset': require_once"proposal-riset.php";break;
    case 'bimbingan': require_once"bimbingan.php";break;
    case 'publikasi': require_once"publikasi.php";break;
    case 'seminar': require_once"seminar.php";break;

    case 'pengabdian-masyarakat': require_once"pengabdian-masyarakat.php";break;
    case 'dworkshop-pelatihan': require_once"dworkshop-pelatihan.php";break;

    case 'IT': require_once"layanan-IT.php";break;
    case 'peminjaman-alat': require_once"peminjaman-alat.php";break;
    case 'administrasi': require_once"administrasi.php";break;

    case 'gantipwd': require_once"gantipassword.php";break;


    default:
        require_once "dasboard.php";
        break;
}