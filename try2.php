<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>try 2</title>
</head>
<body>
    <form action="try2.php" method="post">
    <p style="text-align:center"> Masukan Angka 10 - 100 : <input type="number" name="angka">
    <input type="submit" value="Submit" name="submit"></p>
    </form>

<?php
    //wajib make if(isset($_POST['submit'])) kalo mau nerima data
    if(isset($_POST['submit'])){
        $angka = $_POST['angka'];
    //prioritas urutan dari yang paling besar ke kecil, >= lebih dari atau sama dengan {agar lebih optimal}
        if ($angka > 100) {
            echo "Maaf angka yg di masukkan lebih dari ketentuan";
        }
        elseif($angka >= 80 ) {
            echo"Nilai $angka sangat bagus";
        }
        elseif($angka >= 50) {
            echo"Nilai $angka termasuk bagus";
        }
        else{
            echo "Nilai $angka sangat jelek";
        }
    }
?>
</body>
</html>