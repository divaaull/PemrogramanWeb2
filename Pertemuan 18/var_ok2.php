<?php
// Solusi 2: nonaktifkan E_NOTICE (di php.ini: error_reporting = E_ALL & ~E_NOTICE)
error_reporting(E_ALL & ~E_NOTICE);

if (@$a > 0)
{
    echo "Nilai A lebih besar dari 0";
}
else
{
    echo "error_reporting = E_ALL & ~E_NOTICE aktif.";
}
?>
