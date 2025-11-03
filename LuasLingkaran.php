<?php

class LuasLingkaran {
    public const phi = 3.14;
    public int $jari;

    public function tampil($nama = "Roda"){
        $rumus = LuasLingkaran::phi * $this->jari * $this->jari;

        echo "Lingkaran {$nama} Hasilnya Adalah:{$rumus}";
    }
    public static function testing(){
        echo " Ini dari static";
    }
}

$lingkaran = new LuasLingkaran();
$lingkaran -> jari = 16;
$lingkaran -> tampil("Roda"); // Memanggil method tampil
LuasLingkaran::testing(); 