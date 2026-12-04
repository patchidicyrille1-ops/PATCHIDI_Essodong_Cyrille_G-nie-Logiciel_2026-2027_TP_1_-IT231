<?php
// catalogue.php

// Tableau des livres
$livres = [
    ['id' => 1, 'titre' => 'Les Misérables', 'auteur' => 'Victor Hugo', 'annee' => 1862, 'categorie' => 'Roman', 'prix' => 10168, 'disponible' => true],
    ['id' => 2, 'titre' => 'PHP et MySQL pour les Nuls', 'auteur' => 'Janet Valade', 'annee' => 2020, 'categorie' => 'Programmation', 'prix' => 15743, 'disponible' => true],
    ['id' => 3, 'titre' => 'Le Petit Prince', 'auteur' => 'Antoine de Saint-Exupéry', 'annee' => 1943, 'categorie' => 'Conte', 'prix' => 5838, 'disponible' => false],
    ['id' => 4, 'titre' => 'Clean Code', 'auteur' => 'Robert C. Martin', 'annee' => 2008, 'categorie' => 'Programmation', 'prix' => 22958, 'disponible' => true],
    ['id' => 5, 'titre' => 'L\'Étranger', 'auteur' => 'Albert Camus', 'annee' => 1942, 'categorie' => 'Roman', 'prix' => 6691, 'disponible' => true],
    ['id' => 6, 'titre' => 'Introduction à TCP/IP', 'auteur' => 'Douglas Comer', 'annee' => 2015, 'categorie' => 'Réseaux', 'prix' => 29518, 'disponible' => false],
    ['id' => 7, 'titre' => 'Vingt mille lieues sous les mers', 'auteur' => 'Jules Verne', 'annee' => 1870, 'categorie' => 'Aventure', 'prix' => 7872, 'disponible' => true],
    ['id' => 8, 'titre' => 'Algorithmique : Techniques fondamentales', 'auteur' => 'Christophe Tortuelle', 'annee' => 2018, 'categorie' => 'Informatique', 'prix' => 19613, 'disponible' => true]
];

// 1. Récupération de la catégorie depuis l'URL EN PREMIER
$categorieFiltree = isset($_GET['categorie']) ? trim($_GET['categorie']) : '';

// Inclusion de l'en-tête
include 'includes/header.php';
?>

<h2>Catalogue de la Médiathèque</h2>

<!-- Menu de filtrage par catégorie moderne -->
<div class="filter-container">
    <span class="filter-label">Filtrer par catégorie :</span>
    <div class="filter-pills">
        <a href="catalogue.php" class="pill <?php echo empty($categorieFiltree) ? 'active' : ''; ?>">Tous</a>
        <a href="catalogue.php?categorie=Roman" class="pill <?php echo ($categorieFiltree === 'Roman') ? 'active' : ''; ?>">Roman</a>
        <a href="catalogue.php?categorie=Programmation" class="pill <?php echo ($categorieFiltree === 'Programmation') ? 'active' : ''; ?>">Programmation</a>
        <a href="catalogue.php?categorie=Réseaux" class="pill <?php echo ($categorieFiltree === 'Réseaux') ? 'active' : ''; ?>">Réseaux</a>
        <a href="catalogue.php?categorie=Conte" class="pill <?php echo ($categorieFiltree === 'Conte') ? 'active' : ''; ?>">Conte</a>
        <a href="catalogue.php?categorie=Aventure" class="pill <?php echo ($categorieFiltree === 'Aventure') ? 'active' : ''; ?>">Aventure</a>
        <a href="catalogue.php?categorie=Informatique" class="pill <?php echo ($categorieFiltree === 'Informatique') ? 'active' : ''; ?>">Informatique</a>
    </div>
</div>

<?php
// Filtrage des livres
$livresAffiches = [];
$categoriesDisponibles = array_unique(array_column($livres, 'categorie'));

if ($categorieFiltree !== '') {
    // Vérifier si la catégorie demandée existe
    if (in_array($categorieFiltree, $categoriesDisponibles)) {
        foreach ($livres as $livre) {
            if (strcasecmp($livre['categorie'], $categorieFiltree) === 0) {
                $livresAffiches[] = $livre;
            }
        }
    } else {
        echo "<p style='color: red;'><strong>Erreur :</strong> La catégorie « " . htmlspecialchars($categorieFiltree) . " » n'existe pas dans notre catalogue.</p>";
    }
} else {
    $livresAffiches = $livres;
}
?>

<p><em>Nombre de livres affichés : <?php echo count($livresAffiches); ?></em></p>

<!-- Affichage des livres sous forme de cartes -->
<div class="catalogue-grid">
    <?php if (!empty($livresAffiches)): ?>
        <?php foreach ($livresAffiches as $livre): ?>
            <div class="card">
                <div>
                    <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                    <p><strong>Auteur :</strong> <?php echo htmlspecialchars($livre['auteur']); ?></p>
                    <p><strong>Année :</strong> <?php echo (int)$livre['annee']; ?></p>
                    <p><strong>Catégorie :</strong> <?php echo htmlspecialchars($livre['categorie']); ?></p>
                    <p><strong>Prix :</strong> <?php echo number_format($livre['prix'], 0, ',', ' '); ?> FCFA</p>
                    <p><strong>Statut :</strong> 
                        <?php if ($livre['disponible']): ?>
                            <span class="badge-dispo">Disponible</span>
                        <?php else: ?>
                            <span class="badge-indispo">Indisponible</span>
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <a href="detail.php?id=<?php echo (int)$livre['id']; ?>" class="btn">Voir les détails</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php
// Inclusion du pied de page
include 'includes/footer.php';
?>