<?php
// testDebug('Keep on');
use App\Precaution;

try {

    $conso_inst = new Precaution();
    
    $precaution = $conso_inst->getAll();
    
    if (empty($precaution)) {
        messageServer("error", "Aucune precaution trouvé");
    }

    messageServer('success','precaution trouvé avec succès', $precaution);

} catch (\Throwable $th) {
    die('Erreur serveur à la recuperation de données'. $th->getMessage());
}