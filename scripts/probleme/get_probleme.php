<?php

use App\Probleme;

try {

    $conso_inst = new Probleme();
    
    $probleme = $conso_inst->getAll();
    // testDebug($probleme);
    if (empty($probleme)) {
        messageServer("error", "Aucune probleme trouvé");
    }

    messageServer('success','probleme trouvé avec succès', $probleme);

} catch (\Throwable $th) {
    die('Erreur serveur à la recuperation de données'. $th->getMessage());
}