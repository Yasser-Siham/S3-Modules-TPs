<?php 
    class Compte{
        public int $numero;
        public float $sold;
        public float $entree;
        public float $sortie;

        public function __construct(int $numero, float $sold){
            $this->numero = $numero;
            $this->sold = $sold;
            $this->entree = 0;
            $this->sortie = 0;
        }
        public function Afficher(): void{
            echo "Numero : " . $this->numero . "<br>";
            echo "Solde : " .  $this->sold. " DH<br>";
            echo "Entree : " . $this->entree . " DH<br>";
            echo "Sortie : " . $this->sortie . " DH<br>";
        }
        public function Verser(float $montant): void{
            $this->sold += $montant;
            $this->entree += $montant;
        }
        public function Retirer(float $montant): void{
            $this->sold -= $montant;
            $this->sortie += $montant;
        } 
    }
$Compte = new Compte(1234,1000);
$Compte->Verser(1500);
$Compte->Retirer(700);
$Compte->Afficher();

?>