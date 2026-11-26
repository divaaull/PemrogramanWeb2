<?php
// Contoh Notice: variabel $a belum didefinisikan
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($a > 0)
{
    echo "Nilai A lebih besar dari 0";
}
else
{
    echo "Variabel \$a belum didefinisikan.";
}
?>
