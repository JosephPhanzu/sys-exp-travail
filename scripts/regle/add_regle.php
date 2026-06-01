<?php
use App\Regle;
require_once __DIR__ . '/../function.php';

try {


    $code_probleme = isset($_POST['code_probleme']) ? filter_input(INPUT_POST, securisation('code_probleme'), FILTER_SANITIZE_SPECIAL_CHARS) : null;
    // testDebug($categorie);
    $code_article = isset($_POST['code_article']) ? filter_input(INPUT_POST, securisation('code_article'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    // $code_precaution = isset($_POST['code_precaution']) ? filter_input(INPUT_POST, securisation('code_precaution'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    // testDebug($info);
    if (!empty($code_article) && !empty($code_probleme)) :

        $regle_inst = new Regle($code_probleme, $code_article);
        
        if ($regle_inst->exist()) :
            // testDebug($code_precaution);
            messageServer('error','La règle renseignée existe déjà');
        endif;
        
        if ($info_regle = $regle_inst->add()) :

            messageServer('success','Règle ajoutée avec succès!');

        endif;

        messageServer('error','Erreur lors de l\'ajout de la règle');

    endif;

    messageServer('error','Veuillez renseiger tout le champs obligatoire');

} catch (\Throwable $th) {
    die('Erreur Serveur'. $th->getMessage());
}