<?php

interface Paiement {
    public function payer(float $montant): void;
}

class CarteBancaire implements Paiement {

    public function payer(float $montant): void {
        echo "Paiement de $montant DH avec Carte Bancaire <br>";
    }
}

class PayPal implements Paiement {

    public function payer(float $montant): void {
        echo "Paiement de $montant DH avec PayPal <br>";
    }
}

class Virement implements Paiement {

    public function payer(float $montant): void {
        echo "Paiement de $montant DH avec Virement <br>";
    }
}

$p1 = new CarteBancaire();
$p2 = new PayPal();
$p3 = new Virement();

$paiements = [$p1, $p2, $p3];

foreach ($paiements as $p) {
    $p->payer(500);
}

?>