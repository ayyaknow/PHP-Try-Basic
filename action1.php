<?php
if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $angka1 = $_POST['angka1']; 
    $angka2 = $_POST['angka2'];
    $total1 = $angka1 + $angka2;
    $total2 = $angka1 - $angka2;
    $total3 = $angka1 * $angka2;
    $total4 = $angka1 / $angka2;
    $pesan = $_POST['pesan'];
    
    echo"Nama = $nama";
    echo"<Br> Hasil pertambahan = $total1";
    echo"<Br> Hasil Pengurangan = $total2";
    echo"<Br> Hasil Perkalian = $total3";
    echo"<Br> Hasil Pembagian = $total4";
    echo"<Br> Kesan dan Pesan = $pesan";
    }
?>