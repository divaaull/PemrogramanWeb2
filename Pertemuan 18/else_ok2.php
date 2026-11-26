<?php
// Solusi 2: Menggunakan kurung kurawal { }
$a = 5;

if ($a > 0)
{
    $status = "A lebih besar dari 0";
    echo "Nilai \$a = $a <br>";
    echo "Status: $status";
}
else if ($a < 0)
{
    $status = "A lebih kecil dari 0";
    echo "Nilai \$a = $a <br>";
    echo "Status: $status";
}
else
{
    $status = "A sama dengan 0";
    echo "Nilai \$a = $a <br>";
    echo "Status: $status";
}
?>
