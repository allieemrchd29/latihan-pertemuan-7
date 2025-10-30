<!-- Soal 3. Implementasi Array 2 Dimensi + Associative Array
Perintah:
Buatlah array dan beri nama $nilai, di mana di dalam array $nilai terdapat 3 array seperti berikut
$nilai = [
    ["Nama" => "Jaka", Tugas => 80, "uts => 75", "uas => 85"],
    ["Nama" => "Sinta", Tugas => 90, "uts => 88", "uas => 92"],
    ["Nama" => "Budi", Tugas => 70, "uts => 65", "uas => 78"]
];
-->

<?php

$nilai = [
    ["Nama" => "Jaka", "Tugas" => 80, "uts" => 75, "uas" => 85],
    ["Nama" => "Sinta", "Tugas" => 90, "uts" => 88, "uas" => 92],
    ["Nama" => "Budi", "Tugas" => 70, "uts" => 65, "uas" => 78]
];
foreach ($nilai as $data) {
    echo "Nama: " . $data["Nama"] . "<br>";
    echo "Nilai Tugas: " . $data["Tugas"] . "<br>";
    echo "Nilai UTS: " . $data["uts"] . "<br>";
    echo "Nilai UAS: " . $data["uas"] . "<br>";
    echo "--------------------------<br>";
}
?>