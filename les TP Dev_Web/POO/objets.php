<?php
class Personne
{
    private string $cin;
    private string $nom;
    private string $prenom;
    public function __construct(string $cin, string $nom, string $prenom)
    {
        $this->cin = $cin;
        $this->nom = $nom;
        $this->prenom = $prenom;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function getCin(): string
    {
        return $this->cin;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }
    public function setCin(string $cin): void
    {
        $this->cin = $cin;
    }
}
$p = new Personne("12345678", "Doe", "John");
echo $p->getCin() . " " . $p->getNom() . " " . $p->getPrenom();
?>