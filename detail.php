<?php
// detail.php

// Tableau des livres
$livres = [
    ['id' => 1, 'titre' => 'Les Misérables', 'auteur' => 'Victor Hugo', 'annee' => 1862, 'categorie' => 'Roman', 'prix' => 15.50, 'disponible' => true],
    ['id' => 2, 'titre' => 'PHP et MySQL pour les Nuls', 'auteur' => 'Janet Valade', 'annee' => 2020, 'categorie' => 'Programmation', 'prix' => 24.00, 'disponible' => true],
    ['id' => 3, 'titre' => 'Le Petit Prince', 'auteur' => 'Antoine de Saint-Exupéry', 'annee' => 1943, 'categorie' => 'Conte', 'prix' => 8.90, 'disponible' => false],
    ['id' => 4, 'titre' => 'Clean Code', 'auteur' => 'Robert C. Martin', 'annee' => 2008, 'categorie' => 'Programmation', 'prix' => 35.00, 'disponible' => true],
    ['id' => 5, 'titre' => 'L\'Étranger', 'auteur' => 'Albert Camus', 'annee' => 1942, 'categorie' => 'Roman', 'prix' => 10.20, 'disponible' => true],
    ['id' => 6, 'titre' => 'Introduction à TCP/IP', 'auteur' => 'Douglas Comer', 'annee' => 2015, 'categorie' => 'Réseaux', 'prix' => 45.00, 'disponible' => false],
    ['id' => 7, 'titre' => 'Vingt mille lieues sous les mers', 'auteur' => 'Jules Verne', 'annee' => 1870, 'categorie' => 'Aventure', 'prix' => 12.00, 'disponible' => true],
    ['id' => 8, 'titre' => 'Algorithmique : Techniques fondamentales', 'auteur' => 'Christophe Tortuelle', 'annee' => 2018, 'categorie' => 'Informatique', 'prix' => 29.90, 'disponible' => true]
];

// Inclusion de l'en-tête
include 'includes/header.php';

// Récupération sécurisée de l'ID dans l'URL
$idLivre = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$livreTrouve = null;

// Recherche du livre correspondant à l'ID
foreach ($livres as $livre) {
    if ($livre['id'] === $idLivre) {
        $livreTrouve = $livre;
        break;
    }
}
?>

<h2>Détails de l'ouvrage</h2>

<?php if ($livreTrouve): ?>
    <!-- Si le livre existe, on affiche ses informations en détail -->
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; background: #fff; max-width: 500px; margin-top: 20px;">
        <h3><?php echo htmlspecialchars($livreTrouve['titre']); ?></h3>
        <p><strong>Auteur :</strong> <?php echo htmlspecialchars($livreTrouve['auteur']); ?></p>
        <p><strong>Année de parution :</strong> <?php echo (int)$livreTrouve['annee']; ?></p>
        <p><strong>Catégorie :</strong> <?php echo htmlspecialchars($livreTrouve['categorie']); ?></p>
        <p><strong>Prix :</strong> <?php echo number_format($livre['prix'], 0, ',', ' '); ?> FCFA</p>
        <p><strong>Statut :</strong> 
            <?php if ($livreTrouve['disponible']): ?>
                <span style="color: green; font-weight: bold;">Disponible</span>
            <?php else: ?>
                <span style="color: red; font-weight: bold;">Indisponible</span>
            <?php endif; ?>
        </p>
        <br>
        <p>
            <a href="catalogue.php" style="padding: 8px 12px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 4px;">
                &larr; Retour au catalogue
            </a>
        </p>
    </div>
<?php else: ?>
    <!-- Si l'ID est absent, invalide ou introuvable -->
    <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; margin-top: 20px;">
        <p><strong>Erreur :</strong> Désolé, l'identifiant du livre est invalide ou l'ouvrage demandé est introuvable[cite: 2].</p>
        <p>
            <a href="catalogue.php" style="color: #721c24; font-weight: bold; text-decoration: underline;">
                Retourner au catalogue
            </a>
        </p>
    </div>
<?php endif; ?>

<?php
// Inclusion du pied de page
include 'includes/footer.php';
?>