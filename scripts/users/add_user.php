<?php
use App\Utilisateurs;
require_once __DIR__ . '/../function.php';

try {


    $nom = isset($_POST['nom']) ? filter_input(INPUT_POST, securisation('nom'), FILTER_SANITIZE_SPECIAL_CHARS) : null;
    // testDebug($nom);
    $prenom = isset($_POST['prenom']) ? filter_input(INPUT_POST, securisation('prenom'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    $email = isset($_POST['email']) ? filter_input(INPUT_POST, securisation('email'), FILTER_SANITIZE_SPECIAL_CHARS) : null;
    $mdp1 = isset($_POST['mdp1']) ? filter_input(INPUT_POST, securisation('mdp1'), FILTER_SANITIZE_SPECIAL_CHARS) : null;
    $mdp2 = isset($_POST['mdp2']) ? filter_input(INPUT_POST, securisation('mdp2'), FILTER_SANITIZE_SPECIAL_CHARS) : null;
    $role = isset($_POST['role']) ? filter_input(INPUT_POST, securisation('role'), FILTER_SANITIZE_SPECIAL_CHARS) : null;

    if (!empty($mdp1) && !empty($mdp2) && $mdp1 !== $mdp2) {
        messageServer('error', 'Les mots de passe ne correspondent pas');
        exit;
    }

    // testDebug($info);
    if (!empty($email) && !empty($prenom) && !empty($nom)) :

        new Utilisateurs($nom, $prenom, $email, $mdp1, $role);
        
        if (Utilisateurs::exist()) :
            // testDebug($email);
            messageServer('error','L\'E-mail est déjà utilisé par un autre utilisateur');
        endif;
        
        if (Utilisateurs::add()) :

            messageServer('success','utilisateur ajouté avec succès!');

        endif;

        messageServer('error','Erreur lors de l\'ajout du utilisateur');

    endif;

    messageServer('error','Veuillez renseiger tout le champs obligatoire');

} catch (\Throwable $th) {
    die('Erreur Serveur'. $th->getMessage());
}