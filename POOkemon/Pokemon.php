<?php

class Pokemon
{
    private string $nom;
    private int $puissanceAttaque;
    private string $type;
    private int $pointsDeVie;
    private int $pvMax;

    public function __construct(string $nom, int $puissanceAttaque, string $type, int $pointsDeVie)
    {
        $this->nom = $nom;
        $this->puissanceAttaque = $puissanceAttaque;
        $this->type = $type;
        $this->pointsDeVie = $pointsDeVie;
        $this->pvMax = $pointsDeVie;
    }

    // Fonction pokedex qui affiche les informations du pokémon
    public function pokedex(): void
    {
        echo "POKEDEX<br>";
        echo "Nom: {$this->nom}<br>";
        echo "Type: {$this->type}<br>";
        echo "Puissance d'attaque: {$this->puissanceAttaque}<br>";
        echo "Points de vie: {$this->pointsDeVie}/{$this->pvMax}<br>";
        echo "Statut: " . ($this->estKO() ? "KO" : "En forme") . "<br>";
        echo "<br><br>";
    }

    // Faire en sorte que le pokemon puisse frapper une cible
    public function attaquer(Pokemon $cible): void
    {
        if ($this->estKO()) {
            echo "{$this->nom} est KO et ne peut pas attaquer!<br><br>";
            return;
        }

        $variationAttaque = rand(-5, 5);
        $degats = $this->puissanceAttaque + $variationAttaque;

        // Chance de coup critique (10% de chance)
        $coupCritique = rand(1, 100) <= 10;
        if ($coupCritique) {
            $degats = (int) ($degats * 2);
            echo "COUP CRITIQUE! ";
        }

        // Vérifier l'avantage élémentaire
        $multiplicateur = $this->calculerAvantageElementaire($cible);
        $degats = (int) ($degats * $multiplicateur);

        if ($multiplicateur > 1) {
            echo "C'est super efficace! ";
        } elseif ($multiplicateur < 1) {
            echo "Ce n'est pas tres efficace... ";
        }

        echo "{$this->nom} attaque {$cible->getNom()} et inflige {$degats} degats!<br>";
        $cible->recevoirDegats($degats);
    }

    // Recevoir des dégâts
    public function recevoirDegats(int $degats): void
    {
        $this->pointsDeVie -= $degats;

        if ($this->pointsDeVie < 0) {
            $this->pointsDeVie = 0;
        }

        echo "{$this->nom} a maintenant {$this->pointsDeVie} PV<br>";

        if ($this->estKO()) {
            echo "{$this->nom} est KO!<br>";
        }
        echo "<br>";
    }

    // Vérifier si le pokemon est KO (PV à 0)
    public function estKO(): bool
    {
        return $this->pointsDeVie <= 0;
    }

    // Calculer l'avantage élémentaire: eau > feu > plante > eau
    private function calculerAvantageElementaire(Pokemon $cible): float
    {
        $typeAttaquant = strtolower($this->type);
        $typeCible = strtolower($cible->getType());

        if ($typeAttaquant === "eau" && $typeCible === "feu") {
            return 1.5;
        }
        if ($typeAttaquant === "feu" && $typeCible === "plante") {
            return 1.5; 
        }
        if ($typeAttaquant === "plante" && $typeCible === "eau") {
            return 1.5;
        }

        if ($typeAttaquant === "feu" && $typeCible === "eau") {
            return 0.7; 
        }
        if ($typeAttaquant === "plante" && $typeCible === "feu") {
            return 0.7; 
        }
        if ($typeAttaquant === "eau" && $typeCible === "plante") {
            return 0.7; 
        }

        return 1.0; 
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getPV(): int
    {
        return $this->pointsDeVie;
    }
}
