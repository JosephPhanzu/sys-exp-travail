<?php
use App\Article;
require_once __DIR__ . '/../function.php';

try {
    
    $titre = isset($_POST['titre']) ? filter_input(INPUT_POST, securisation('titre'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    $contenu = isset($_POST['contenu']) ? filter_input(INPUT_POST, securisation('contenu'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    
    if (!empty($contenu) && !empty($titre)) :

        $article_inst = new Article($titre,nl2br($contenu));
        
        if ($article_inst->exist()) :
            messageServer('error','L\'article renseigné existe déjà');
        endif;
        
        if ($info_article = $article_inst->add()) :
            messageServer('success','Article ajouté avec succès!');

        endif;

        messageServer('error','Erreur lors de l\'ajout de l\'article');

    endif;

    messageServer('error','Veuillez renseiger tout le champs obligatoire');

} catch (\Throwable $th) {
    die('Erreur Serveur'. $th->getMessage());
}