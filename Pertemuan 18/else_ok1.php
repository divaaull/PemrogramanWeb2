<?php
// Solusi 1: Struktur IF ... ELSE IF ... ELSE dengan titik koma (;)
$a = 5;
if ($a > 0) $status = "A lebih besar dari 0";
else if ($a < 0) $status = "A lebih kecil dari 0";
else $status = "A sama dengan 0";

echo "Nilai \$a = $a <br>";
echo "Status: $status";
?>
