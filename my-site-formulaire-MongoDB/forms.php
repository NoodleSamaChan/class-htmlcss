<?php
//Je me connecte à MySQL avec l'utilisateur que j'avais créé avant 
$con = new mysqli("127.0.0.1", "okami", "okamimdp", "livredor");
//On crée une liste vide d'erreurs pour le test de vérification que l'on va faire plus bas
$erreurs = []; 
// Nous collectons ici les informations écrites dans le formulaire (si elles y sont, le "??" gère la première visite où rien n'est écrit)
//Nous les collectons spécifiquement si la méthode utilisée est 'post' comme nous pouvons le voir avec ($_SERVER['REQUEST_METHOD'] === 'POST')
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');        
    $email   = trim($_POST['email'] ?? '');        
    $date    = $_POST['date'] ?? '';                 
    $aimeChoix = (array) ($_POST['aime'] ?? []);   
    $aime      = implode(',', $aimeChoix);  
    $retours = trim($_POST['retours'] ?? '');     
    $revenir = $_POST['revenir'] ?? '';          

    //  Nous vérifions ici chaque valeur du formulaire
    //Ici, nous vérifions que le champ du nom n'est pas vide, ni au-dessus des 50 caractères (la limite de notre tableau est VARCHAR(50))
    if ($nom === '' || mb_strlen($nom) > 50)   $erreurs['nom'] = "Merci d'indiquer votre nom (50 caractères max).";
    //Nous utilisons le filtre très pratique existant en PHP "FILTER_VALIDATE_EMAIL", cela nous permet de vérifier que l'email fourni, s'il n'existe pas, est au moins un email probable au bon format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = "Adresse e-mail invalide.";
    //Nous vérifions que la date est au bon format et possible (nous vérifions par exemple que quelqu'un ne puisse pas choisir le 31 février, que PHP convertirait tout seul en 2 mars)
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date)  $erreurs['date'] = "Date invalide.";
    //Nous vérifions ici que l'option choisie pour le champ revenir soit cohérente
    if (!in_array($revenir, ['oui', 'bien', 'plaisir'], true)) $erreurs['revenir'] = "Merci de dire si vous reviendrez.";
    //Nous vérifions ici que chaque valeur fait partie des options proposées. Le choix n'est pas obligatoire, nous ne vérifions que si quelque chose a été choisi
    if (array_diff($aimeChoix, ['okami', 'akita', 'chiens', 'chats'])) $erreurs['aime'] = "Merci de partager vos préférences.";
    //Nous regardons également que le champ où les utilisateurs peuvent laisser leur message général n'est pas vide (il s'agit d'un champ obligatoire pour le tableau)
    if ($retours === '')                        $erreurs['retours'] = "Votre message est vide.";

    //Si nous constatons que la liste d'erreurs que nous avons créée plus tôt est vide : 
    //nous allons tout d'abord insérer les valeurs du formulaire dans notre tableau. J'utilise $con que j'ai préparé plus haut et je crée mon code SQL pour envoyer les informations au tableau
    //bind_param donne l'ordre des valeurs, nous avons ici 6 strings (d'où les 6 's'), qui correspondent à l'ordre "$nom, $email, $date, $aime, $retours, $revenir"
    //Nous devons faire attention à ce que l'ordre corresponde à l'ordre mentionné dans la commande SQL, sinon la valeur peut être sauvegardée dans une mauvaise colonne
    if (!$erreurs) {
        $insertion = $con->prepare(
            "INSERT INTO livre (nom, email, calendrier, aime, retours, revenir)
             VALUES (?, ?, ?, ?, ?, ?)");
        $insertion->bind_param("ssssss", $nom, $email, $date, $aime, $retours, $revenir);
        $insertion->execute();
        //Ici, une fois l'insertion faite, nous disons à PHP de nous ramener sur la page du formulaire, mais sans renvoyer les informations du formulaire.
        //En effet, rafraîchir une page avec 'post' peut générer un renvoi d'informations, ce que nous ne voulons pas pour ne pas avoir de doublons dans le tableau
        header("Location: forms.php");
        exit;
    }
} 
?>

<!--
  ***************************************************
  Nom ......... : forms.php
  Rôle ........ : page de formulaire HTML de l'exercice 5.1
  Auteur ...... : Luna Ferraraccio
  Version ..... : V0.3 du 18/12/2026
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
        <li><a href="http://localhost:8888/my-site/forms_mongo.php">Livre d'or (MongoDB)</a></li>
    </ul>
    </div>
    <p>Ceci est le livre d'Or du site d'Okami ! N'hésitez pas à nous dire ce que vous en avez pensé.</p>
    <!-- Avec method="post", nous indiquons que nous voulons utiliser la méthode POST pour le formulaire. Avec action="forms.php", nous lui indiquons que nous souhaitons que le formulaire soit renvoyé sur forms.php, c'est-à-dire cette page -->
    <form method="post"
          action="forms.php"
          class="formulaire">
      <!-- Nous utilisons htmlspecialchars afin d'éviter que les utilisateurs puissent utiliser notre formulaire et le PHP pour envoyer des bouts de code.
      Si un utilisateur nous envoyait un script dans notre formulaire, alors les bouts de code seraient retranscrits comme du texte simple grâce à htmlspecialchars.
      Une fois de plus, le ?? existe pour le premier chargement de la page, quand aucune valeur n'est inscrite dans la case correspondante.-->
      <p>Nom : <input type="text" name="nom" maxlength="50" value="<?= htmlspecialchars($nom ?? '') ?>" required/>
        <?php
        // Après chaque champ, j'inscris le message d'erreur pour qu'il puisse être affiché si l'utilisateur a mal rempli ce champ en particulier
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
    // On affiche tous les messages, du plus récent au plus ancien, nous récupérons les informations dans notre tableau MySQL
    $res = $con->query("SELECT nom, calendrier, aime, retours, revenir
                        FROM livre ORDER BY clef DESC");
    while ($m = $res->fetch_assoc()) {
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