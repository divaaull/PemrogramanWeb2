<?php
// Solusi 1: definisikan variabel dan cek dengan isset()
$a = 10;
if ($a > 0)
{
    echo "Nilai \$a = $a <br>";
}

if (isset($_GET['test']) && $_GET['test'] == 0)
{
    echo "Parameter GET 'test' bernilai 0.";
}
else
{
    echo "Tambahkan ?test=0 di URL untuk menguji parameter GET.";
}
?>
