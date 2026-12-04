<?php
// index.php

// Tableau des livres
$livres = [
    [
        'id' => 1,
        'titre' => 'Les Misérables',
        'auteur' => 'Victor Hugo',
        'annee' => 1862,
        'categorie' => 'Roman',
        'prix' => 15.50,
        'disponible' => true
    ],
    [
        'id' => 2,
        'titre' => 'PHP et MySQL pour les Nuls',
        'auteur' => 'Janet Valade',
        'annee' => 2020,
        'categorie' => 'Programmation',
        'prix' => 24.00,
        'disponible' => true
    ],
    [
        'id' => 3,
        'titre' => 'Le Petit Prince',
        'auteur' => 'Antoine de Saint-Exupéry',
        'annee' => 1943,
        'categorie' => 'Conte',
        'prix' => 8.90,
        'disponible' => false
    ],
    [
        'id' => 4,
        'titre' => 'Clean Code',
        'auteur' => 'Robert C. Martin',
        'annee' => 2008,
        'categorie' => 'Programmation',
        'prix' => 35.00,
        'disponible' => true
    ],
    [
        'id' => 5,
        'titre' => 'L\'Étranger',
        'auteur' => 'Albert Camus',
        'annee' => 1942,
        'categorie' => 'Roman',
        'prix' => 10.20,
        'disponible' => true
    ],
    [
        'id' => 6,
        'titre' => 'Introduction à TCP/IP',
        'auteur' => 'Douglas Comer',
        'annee' => 2015,
        'categorie' => 'Réseaux',
        'prix' => 45.00,
        'disponible' => false
    ],
    [
        'id' => 7,
        'titre' => 'Vingt mille lieues sous les mers',
        'auteur' => 'Jules Verne',
        'annee' => 1870,
        'categorie' => 'Aventure',
        'prix' => 12.00,
        'disponible' => true
    ],
    [
        'id' => 8,
        'titre' => 'Algorithmique : Techniques fondamentales',
        'auteur' => 'Christophe Tortuelle',
        'annee' => 2018,
        'categorie' => 'Informatique',
        'prix' => 29.90,
        'disponible' => true
    ]
];

// Fonction pour compter les livres disponibles
function compterLivresDisponibles(array $livres): int {
    $compteur = 0;
    foreach ($livres as $livre) {
        if (!empty($livre['disponible'])) {
            $compteur++;
        }
    }
    return $compteur;
}

// Calcul du nombre de livres
$totalDisponibles = compterLivresDisponibles($livres);

// Inclusion de l'en-tête
include 'includes/header.php';
?>

<div class="home-container">
    <h2>Bienvenue à la Médiathèque IPNET</h2>
    <p>Bienvenue sur notre plateforme de gestion de catalogue en ligne. Consultez dès maintenant notre collection d'ouvrages.</p>

    <div class="info-box">
        <p><strong>Livres actuellement disponibles :</strong> <?php echo $totalDisponibles; ?> / <?php echo count($livres); ?></p>
    </div>

    <p>
        <a href="catalogue.php" class="btn">Accéder au catalogue complet</a>
    </p>
</div>

<?php
// Inclusion du pied de page
include 'includes/footer.php';
?>