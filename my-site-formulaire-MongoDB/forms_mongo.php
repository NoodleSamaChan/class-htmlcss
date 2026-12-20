<?php
//Cette ligne permet à PHP d'utiliser les commandes de MongoDB, elle dit à PHP où trouver les commandes et comment les interpréter
require __DIR__ . '/vendor/autoload.php';
//Je me connecte à MongoDB avec l'utilisateur que j'avais créé avant 
$client = new MongoDB\Client("mongodb://okami:okami@127.0.0.1:27017/livredor");
// Nous choisissons ici la collection à utiliser
$livre  = $client->livredor->livre;
$erreurs = []; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');        
    $email   = trim($_POST['email'] ?? '');        
    $date    = $_POST['date'] ?? '';                 
    $aimeChoix = (array) ($_POST['aime'] ?? []);    
    $retours = trim($_POST['retours'] ?? '');     
    $revenir = $_POST['revenir'] ?? '';          

    if ($nom === '' || mb_strlen($nom) > 50)   $erreurs['nom'] = "Merci d'indiquer votre nom (50 caractères max).";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = "Adresse e-mail invalide.";
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date)  $erreurs['date'] = "Date invalide.";
    if (!in_array($revenir, ['oui', 'bien', 'plaisir'], true)) $erreurs['revenir'] = "Merci de dire si vous reviendrez.";
    if (array_diff($aimeChoix, ['okami', 'akita', 'chiens', 'chats'])) $erreurs['aime'] = "Merci de partager vos préférences.";
    if ($retours === '')                        $erreurs['retours'] = "Votre message est vide.";

    if (!$erreurs) {
      // Ce code est plus simple que dans forms.php, il nous permet tout simplement d'alimenter notre collection avec les bonnes variables
        $livre->insertOne([
        'nom' => $nom, 'email' => $email, 'calendrier' => $date,
        'aime' => $aimeChoix, 'retours' => $retours, 'revenir' => $revenir,
        ]);
        //Nous indiquons ici à PHP où revenir après avoir envoyé le formulaire à la base de données
        header("Location: forms_mongo.php");
        exit;
    }
} 
?>

<!--
  ***************************************************
  Nom ......... : forms_mongo.php
  Rôle ........ : page de formulaire HTML de l'exercice 5.2
  Auteur ...... : Luna Ferraraccio
  Version ..... : V0.1 du 20/12/2026
  Licence ..... : réalisé dans le cadre du cours HTML & CSS
  Usage ....... : ouvrir dans un navigateur ainsi que dans un éditeur de texte
  ***************************************************
-->

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>Livre d'Or</title>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="feuille_style.css">
  </head>
  <body>
    <div class="navigation">  
    <ul>
        <li><a href="http://localhost:8888/my-site/index.html">Page d'accueil non stylisée</a></li>
        <li><a href="http://localhost:8888/my-site/index_duplique.html">Page d'accueil stylisée</a></li>
        <li><a href="http://localhost:8888/my-site/tailwindcss/src/index_tailwind.html">Page d'accueil stylisée avec Tailwind</a></li>
        <li><a href="http://localhost:8888/my-site/forms.php">Livre d'or</a></li>
    </ul>
    </div>
    <p>Ceci est le livre d'Or du site d'Okami ! N'hésitez pas à nous dire ce que vous en avez pensé.</p>
    <form method="post"
          action="forms_mongo.php"
          class="formulaire">
      <p>Nom : <input type="text" name="nom" maxlength="50" value="<?= htmlspecialchars($nom ?? '') ?>" required/>
        <?php
        if (isset($erreurs['nom'])): ?>
        <span class="erreur"><?= htmlspecialchars($erreurs['nom']) ?></span>
        <?php endif; ?>
      </p>
      <p>E-mail : <input type="email" name="email" maxlength="150" value="<?= htmlspecialchars($email ?? '') ?>" required/>
        <?php if (isset($erreurs['email'])): ?>
        <span class="erreur"><?= htmlspecialchars($erreurs['email']) ?></span>
        <?php endif; ?>
      </p>
        
      <p> Date : <input type="date" id="date" name="date" value="<?= htmlspecialchars($date ?? '') ?>">
        <?php if (isset($erreurs['date'])): ?>
        <span class="erreur"><?= htmlspecialchars($erreurs['date']) ?></span>
        <?php endif; ?>
      </p>

      <p>Vous aimez
        <input type="checkbox" name="aime[]" value="okami"> Okami
        <input type="checkbox" name="aime[]" value="chiens"> Les chiens
        <input type="checkbox" name="aime[]" value="akita"> Les Akita Inu
        <input type="checkbox" name="aime[]" value="chats"> Moi j'aime les chats ! (Okami est très mignon quand même !)
        <?php if (isset($erreurs['aime'])): ?>
        <span class="erreur"><?= htmlspecialchars($erreurs['aime']) ?></span>
        <?php endif; ?>
      </p>
        
      <p>Vos retours : <textarea placeholder="Dites-nous ce que vous avez pensé du site ou d'Okami ! (attention, tous vos commentaires lui seront lus !)" name="retours" rows="7" cols="70" required><?= htmlspecialchars($retours ?? '') ?></textarea>
        <?php if (isset($erreurs['retours'])): ?>
        <span class="erreur"><?= htmlspecialchars($erreurs['retours']) ?></span>
        <?php endif; ?>
      </p>
      <p>Reviendrez-vous nous visiter ?
        <input type="radio" name="revenir" value="oui" /> Oui 
        <input type="radio" name="revenir" value="bien" /> Bien entendu !
        <input type="radio" name="revenir" value="plaisir" /> Avec grand plaisir 
        <?php if (isset($erreurs['revenir'])): ?>
        <span class="erreur"><?= htmlspecialchars($erreurs['revenir']) ?></span>
        <?php endif; ?>
      </p>

      <p><input type="submit"></p>
    </form>
    <?php
    //C'est la même logique que pour forms.php où nous affichons le contenu de la collection en affichant d'abord les messages les plus récents
    //find est l'équivalent de SELECT
    //[] signifie "tous les documents"
    //['sort' => ['_id' => -1]] indique justement qu'on veut commencer par le message le plus récent (ordre décroissant)
    //foreach(...as $m) nous permet de parcourir tous les documents de la collection
      foreach ($livre->find([], ['sort' => ['_id' => -1]]) as $m) {
        echo "<div class='message'>";
        echo "<h3>" . htmlspecialchars($m['nom']) . "</h3>";
        echo "<p class='date'>" . htmlspecialchars($m['calendrier']) . "</p>";
        echo "<p>" . nl2br(htmlspecialchars($m['retours'])) . "</p>";
        echo "</div>";
      }
    ?>
    <p>Merci d'être passé !</p>
  </body>
</html>