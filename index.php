<?php

require_once('.Luas_Lingkaran2.php') 

use App\Math\Luaslingkaran;

$lingkaran = new LuasLingkaran(16);
//$lingkaran -> jari = 16;
$lingkaran -> tampil("Roda"); // Memanggil method tampil
LuasLingkaran::testing(); 