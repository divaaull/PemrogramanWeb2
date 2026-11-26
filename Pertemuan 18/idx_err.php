<?php
// Contoh Notice: index $_GET['test'] belum terdefinisi
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_GET['test'] == 0)
{
    echo "Parameter GET test bernilai 0";
}
?>
