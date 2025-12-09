<?php

$p=$_GET['p'];

switch ($p) {
    case 'mahasiswa': require_once".php";break;

    case 'jadwal-kuliah-today': require_once"jadwal-kuliah-today.php";break;
    case 'pengumuman-penting': require_once"pengumuman-penting.php";break;
    case 'deadline-tugas': require_once"deadline-tugas.php";break;

    case 'krs-kus': require_once"krs-kus.php";break;
    case 'jadwal-kuliah': require_once"jadwal-kuliah.php";break;
    case 'materi-kuliah': require_once"materi-kuliah.php";break;
    case 'tugas-quiz': require_once"tugas-quiz.php";break;

    case 'nilai-matkul': require_once"nilai-matkul.php";break;
    case 'transkip-nilai': require_once"transkip-nilai.php";break;
    case 'ipk-ips': require_once"ipk-ips.php";break;

    case 'tagihan-spp': require_once"tagihan-spp.php";break;
    case 'riwayat-pembayaran': require_once"riwayat-pembayaran.php";break;
    case 'beasiswa': require_once"beasiswa.php";break;

    case 'ormawa': require_once"ormawa.php";break;
    case 'event-kampus': require_once"event-kampus.php";break;
    case 'magang-pkl': require_once"magang-pkl.php";break;

    case 'perpustakaan': require_once"perpustakaan.php";break;
    case 'IT': require_once"IT.php";break;
    case 'suket': require_once"suket.php";break;
    
    case 'gantipwd': require_once"gantipassword.php";break;



    default:
        require_once "dasboard.php";
        break;
}