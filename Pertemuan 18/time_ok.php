<?php
// Solusi: tambah max_execution_time (di php.ini: max_execution_time = 9999) & perbaiki algoritma
ini_set('max_execution_time', 9999);

echo "max_execution_time saat ini: " . ini_get('max_execution_time') . " detik.<br>";

$total = 0;
for ($i = 1; $i <= 1000; $i++) {
    $total += $i;
}
echo "Selesai. Total 1 s/d 1000 = $total";
?>
