<?php 
 	$conn = new mysqli("localhost", "root", "", "sistem_produksi");

	if(mysqli_connect_errno()) {
		echo("gagal koneksi, pesan kesalahan:" . mysqli_connect_error());
		exit();
	}
?>