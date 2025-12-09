<?php

$p=$_GET['p'];

switch ($p) {
    case 'pegawai': require_once"pegawai.php";break;

    case 'kalender-kerja': require_once"kalender-kerja.php";break;
    case 'kendaraan-dinas': require_once"kendaraan-dinas.php";break;
    case 'reservasi-ruangan': require_once"reservasi-ruangan.php";break;

    case 'reimbursement': require_once"reimbursement.php";break;
    case 'laporan-keuangan': require_once"laporan-keuangan.php";break;
    case 'pengajuan-dana': require_once"pengajuan-dana.php";break;

    case 'maintenance': require_once"maintenance.php";break;
    case 'peminjaman-alat': require_once"peminjaman-alat.php";break;
    case 'daftar-aset': require_once"daftar-aset.php";break;

    case 'pengajuan-barang': require_once"pengajuan-barang.php";break;
    case 'arsip-dokumen': require_once"arsip-dokumen.php";break;
    case 'absensi-kehadiran': require_once"absensi-kehadiran.php";break;

    case 'pengajuan-barang': require_once"pengajuan-barang.php";break;
    case 'arsip-dokumen': require_once"arsip-dokumen.php";break;
    case 'surat': require_once"surat.php";break;

    case 'pengumuman-internal': require_once"pengumuman-internal.php";break;
    case 'kalender-kerja': require_once"kalender-kerja.php";break;
    case 'ringkasan-pekerjaan': require_once"ringkasan-pekerjaan.php";break;
    
    case 'gantipwd': require_once"gantipassword.php";break;



    default:
        require_once "dasboard.php";
        break;
}