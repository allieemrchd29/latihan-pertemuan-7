<!-- Soal 2 (Implementasi Array 2 Dimensi) 
Perintah
Buatlah array dan beri nama $mahasiswa, seperti pada gambar berikut.
$mahasiswa = [
    ["Jaka", "22001", "Informatika"],
    ["Sinta", "22002", "Sistem Informasi"],
    ["Budi", "22003", "Teknik Komputer"]
];
Output: (gunakan tabel dengan border = 1, cellpadding = 5, cellspacing = 0) 
-->

<?php

$mahasiswa = [
    ["Jaka", "22001", "Informatika"],
    ["Sinta", "22002", "Sistem Informasi"],
    ["Budi", "22003", "Teknik Komputer"]
];

echo "<h3>Data Mahasiswa</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>";

$no = 1;
foreach ($mahasiswa as $mhs) {
    echo "<tr>";
    echo "<td>$no</td>";
    echo "<td>$mhs[0]</td>";
    echo "<td>$mhs[1]</td>";
    echo "<td>$mhs[2]</td>";
    echo "</tr>";
    $no++;
}
echo "</table>";

?>