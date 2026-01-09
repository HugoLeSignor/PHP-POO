<?php

require_once 'Pokemon.php';

// Fonction arène pokemon qui fait combattre deux pokémons
function arene(Pokemon $pokemon1, Pokemon $pokemon2): void
{
    echo "{$pokemon1->getNom()} VS {$pokemon2->getNom()}<br><br>";

    $tour = 1;

    // Combat jusqu'à ce qu'un pokemon soit KO
    while (!$pokemon1->estKO() && !$pokemon2->estKO()) {
        echo "--- TOUR {$tour} ---<br>";

        // Initiative aléatoire pour déterminer qui attaque en premier
        $initiativePokemon1 = rand(1, 20);
        $initiativePokemon2 = rand(1, 20);

        if ($initiativePokemon1 >= $initiativePokemon2) {
            // Pokemon 1 attaque en premier
            $pokemon1->attaquer($pokemon2);

            // Pokemon 2 contre-attaque s'il n'est pas KO
            if (!$pokemon2->estKO()) {
                $pokemon2->attaquer($pokemon1);
            }
        } else {
            // Pokemon 2 attaque en premier
            $pokemon2->attaquer($pokemon1);

            // Pokemon 1 contre-attaque s'il n'est pas KO
            if (!$pokemon1->estKO()) {
                $pokemon1->attaquer($pokemon2);
            }
        }

        $tour++;

        echo "-------------------------------------<br><br>";
    }

    // Annonce du vainqueur
    echo "FIN DU COMBAT<br>";

    if ($pokemon1->estKO()) {
        echo "{$pokemon2->getNom()} remporte le combat!<br>";
    } else {
        echo "{$pokemon1->getNom()} remporte le combat!<br>";
    }

    echo "<br>";
}

echo "Creation des pokemons...<br><br>";

$salameche = new Pokemon("Salameche", 28, "Feu", 95);
$carapuce = new Pokemon("Carapuce", 22, "Eau", 110);
$bulbizarre = new Pokemon("Bulbizarre", 20, "Plante", 115);
$tortank = new Pokemon("Tortank", 30, "Eau", 120);

// Affichage des informations de quelques pokémons
$salameche->pokedex();
$carapuce->pokedex();
$bulbizarre->pokedex();

// ========================================
// COMBATS DANS L'ARENE
// ========================================

arene($salameche, $carapuce);
