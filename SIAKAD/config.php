<?php
$db = new mysqli("localhost", "root", "", "siakaddb");
if ($db) {
	echo '';
} else {
	echo 'koneksi gagal!';
}
?>