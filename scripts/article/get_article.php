<?php

use App\Article;

try {

    $conso_inst = new Article();
    
    $article = $conso_inst->getAll();
    // testDebug($article);
    if (empty($article)) {
        messageServer("error", "Aucune article trouvé");
    }

    messageServer('success','article trouvé avec succès', $article);

} catch (\Throwable $th) {
    die('Erreur serveur à la recuperation de données'. $th->getMessage());
}