<?php
echo "<h2>Variabel</h2>";

$string = "Pemrograman Berbasis Web";
$integer = 3;
$float = 5.14;
$boolean = true;
$array = ["Basis Data", "Algoritma & Pemrograman", "Jaringan Komputer", "Pemrograman Web"];

echo "Mata Kuliah: $string <br>";
echo "SKS: $integer <br>";
echo "Nilai: $float <br>";

echo "Status: " . ($boolean ? "Lulus" : "Tidak Lulus") . "<br>";

echo "Daftar Mata Kuliah Lainnya:<pre>";
print_r($array);
echo "</pre>";

echo "<h2>Operator</h2>";
$panjang = 10;
$lebar = 5;     
$luas = $panjang * $lebar;
echo "Luas Persegi Panjang = $panjang x $lebar = $luas <br>";

$nilai1 = 15;
$nilai2 = 20;
echo "nilai1 = $nilai1, nilai2 = $nilai2 <br>";
echo "nilai1 < nilai2 : ";
echo ($nilai1 < $nilai2) ? "Benar<br>" : "Salah<br>";

$a = true;
$b = false;

echo "Logika AND (a AND b): " . (($a && $b) ? "true" : "false") . "<br>";
echo "Logika OR (a OR b): " . (($a || $b) ? "true" : "false") . "<br>";
echo "Logika NOT (!a): " . ((!$a) ? "true" : "false") . "<br><br>";

echo "<h2>struktur kontrol</h2>";

$nilai_ujian = 85; 
echo "Nilai Ujian: $nilai_ujian <br>";

echo "<b>Kategori (if-else): </b>";
if ($nilai_ujian >= 85) {
    echo "A <br>";
} elseif ($nilai_ujian >= 70) {
    echo "B <br>";
} elseif ($nilai_ujian >= 55) {
    echo "C <br>";
} elseif ($nilai_ujian >= 40) {
    echo "D <br>";
} else {
    echo "E <br>";
}

echo "<b>Kategori (switch-case): </b>";
switch (true) {
    case ($nilai_ujian >= 85):
        echo "A <br>";
        break;
    case ($nilai_ujian >= 70):
        echo "B <br>";
        break;
    case ($nilai_ujian >= 55):
        echo "C <br>";
        break;
    case ($nilai_ujian >= 40):
        echo "D <br>";
        break;
    default:
        echo "E <br>";
        break;
}

echo "<h3>Loop dari 1 sampai 10 (For):</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo "$i ";
}

echo "<br><h3>Loop dari 1 sampai 10 (While):</h3>";
$x = 1;
while ($x <= 10) {
    echo "$x ";
    $x++;
}

?>