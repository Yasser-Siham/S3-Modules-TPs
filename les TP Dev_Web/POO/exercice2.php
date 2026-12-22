<?php
    class Vehicule {
        public string $marque;
        public int $vitesseMax;
        
        public function __construct(string $marque , int $vitesseMax){
            this->marque = $marque;
            this->vitesseMax =$vitesseMax:
        }
        public function Afficher(): void{
            echo "marque : " . $this->marque ;
            echo "Vitessae Maximale : " .  $this->vitesseMax ;
        }
    }
    
    class Voiture extends Vehicule{
        public string $marque;
        public int $vitesseMax;
        public int $nombrePortes:
        
    }

?>