<?php
use App\Probleme;
require_once __DIR__ . '/../function.php';

try {


    $categorie = isset($_POST['categorie']) ? filter_input(INPUT_POST, securisation('categorie'), FILTER_SANITIZE_SPECIAL_CHARS) : null;
    // testDebug($categorie);
    $titre = isset($_POST['titre']) ? filter_input(INPUT_POST, securisation('titre'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    $description = isset($_POST['description']) ? filter_input(INPUT_POST, securisation('description'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    // testDebug($info);
    if (!empty($description) && !empty($titre) && !empty($categorie)) :

        $probleme_inst = new Probleme($categorie, $titre, nl2br($description));
        
        if ($probleme_inst->exist()) :
            testDebug($description);
            messageServer('error','Le problème renseigné existe déjà');
        endif;
        
        if ($info_probleme = $probleme_inst->add()) :

            messageServer('success','Problème ajouté avec succès!');

        endif;

        messageServer('error','Erreur lors de l\'ajout du problème');

    endif;

    messageServer('error','Veuillez renseiger tout le champs obligatoire');

} catch (\Throwable $th) {
    die('Erreur Serveur'. $th->getMessage());
}