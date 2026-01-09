<?php

class Voiture
{
    public $couleur;
    public $nbPortes;
    public $marque;
    public $essence;
    public $essenceMax;
    public $pharesAllumes;
    public $consommation;

    public function __construct($couleur, $nbPortes, $marque)
    {
        $this->couleur = $couleur;
        $this->nbPortes = $nbPortes;
        $this->marque = $marque;
        $this->essence = 50;
        $this->essenceMax = 50;
        $this->pharesAllumes = false;
        $this->consommation = 0.05; // 0.05 litres par km
    }

    public function rouler($km = 0)
    {
        if ($km > 0) {
            $essenceNecessaire = $km * $this->consommation;

            if ($this->essence >= $essenceNecessaire) {
                $this->essence -= $essenceNecessaire;
                return "Roulé " . $km . " km. Essence : " . round($this->essence, 2) . "L";
            }
            return "Pas assez d'essence !";
        }
        return "La voiture roule.";
    }

    public function faireLePlein()
    {
        $this->essence = $this->essenceMax;
        return "Plein fait.";
    }

    public function allumerPhares()
    {
        $this->pharesAllumes = true;
        return "Phares allumés.";
    }

    public function eteindrPhares()
    {
        $this->pharesAllumes = false;
        return "Phares éteints.";
    }

    public function afficherTableauDeBord()
    {
        $statusPhares = $this->pharesAllumes ? "ON" : "OFF";

        echo "<div style='border: 1px solid black; padding: 10px;'>";
        echo "<h2>Tableau de Bord</h2>";
        echo "<p>Marque : " . $this->marque . "</p>";
        echo "<p>Essence : " . round($this->essence, 2) . "L</p>";
        echo "<p>Phares : " . $statusPhares . "</p>";
        echo "</div>";
    }
}