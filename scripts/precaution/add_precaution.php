<?php
use App\Precaution;
require_once __DIR__ . '/../function.php';

try {
    
    $contenu = isset($_POST['text']) ? filter_input(INPUT_POST, securisation('text'), FILTER_SANITIZE_SPECIAL_CHARS) : null;
    $code_article = isset($_POST['code_article']) ? filter_input(INPUT_POST, securisation('code_article'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    
    if (!empty($contenu)) :

        $probleme_inst = new Precaution(nl2br($contenu), $code_article);

        if ($probleme_inst->exist()) :
            messageServer('error','Le precaution renseigné existe déjà');
        endif;
        // testDebug($contenu);
        if ($info_probleme = $probleme_inst->add()) :

            messageServer('success','Precaution ajoutée avec succès!');

        endif;

        messageServer('error','Erreur lors de l\'ajout du problème');

    endif;

    messageServer('error','Veuillez renseiger tout le champs obligatoire');

} catch (\Throwable $th) {
    die('Erreur Serveur'. $th->getMessage());
}