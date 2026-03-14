<?php

interface Pembayaran {
    public function prosesPembayaran();
}

class TransferBank implements Pembayaran {
    public function prosesPembayaran () {
        echo "Pembayaran melalui transfer bank" ;
    }
}

class EWallet implements Pembayaran {
    public function prosesPembayaran() {
        echo "Pembayaran melalui E-Wallet";
    }
}

class KartuKredit implements Pembayaran {
    public function prosesPembayaran(){
        echo "Pembayaran melaui kartu kredit";
    }
}

$p1 = new TransferBank();
$p2 = new EWallet();
$p3 = new KartuKredit();

$p1->prosesPembayaran();
echo "<br><br>";
$p2->prosesPembayaran();
echo "<br><br>";
$p3->prosesPembayaran();
echo "<br><br>";

?>