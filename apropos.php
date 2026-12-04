<?php
// apropos.php

// Inclusion de l'en-tête
include 'includes/header.php';
?>

<h2>À propos de la Médiathèque IPNET</h2>

<div class="apropos-box">
    <p>Bienvenue à la <strong>Médiathèque IPNET</strong>, un espace moderne dédié à la recherche, à l'apprentissage et à la découverte culturelle et technique pour les étudiants de l'institut.</p>
    
    <p>Ce site web a été développé dans le cadre du module <strong>IT 231 - Développement Web I</strong> (Semestre 3), sous la supervision de notre chargé de cours, M. EDOU Dodji.</p>
    
    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
    
    <h3>Informations système</h3>
    <p>
        <strong>Date du jour :</strong> 
        <?php 
            // Configuration de la locale en français pour la date
            setlocale(LC_TIME, 'fr_FR.UTF-8', 'fra');
            echo date('d / m / Y'); 
        ?>
    </p>
    <p><strong>Environnement :</strong> PHP 8+ (Sans framework, architecture modulaire)</p>
</div>

<?php
// Inclusion du pied de page
include 'includes/footer.php';
?>