<?php

use App\Regle;

try {

    $regle_inst = new Regle();
    
    $regle = $regle_inst->getJoinAll();
    // testDebug($probleme);
    if (empty($regle)) {
        messageServer("error", "Aucune règle trouvée");
    }

    messageServer('success','Règle trouvée avec succès', $regle);

} catch (\Throwable $th) {
    die('Erreur serveur à la recuperation de données'. $th->getMessage());
}