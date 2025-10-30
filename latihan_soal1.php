<!-- Soal 1 (Implementasi Array 1 Dimensi)
Perintah
Tampilkan daftar 5 nama buah menggunakan perulangan for.

Output:
Daftar buah:
1. Apel
2. Jeruk
3. Mangga 
4. Pisang
5. Anggur
-->

<?php

$buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Anggur"]; 

echo "Daftar buah: <br>";
for($i=0; $i<5; $i++){
    echo ($i + 1). ". " .$buah[$i]. "<br>";
}

?>