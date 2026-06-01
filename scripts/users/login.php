<?php
    
    use App\Utilisateurs;
    use App\Permission;
    
    require_once __DIR__ . '/../function.php';

    try {
        
        $email = strtolower(trim(securisation($_POST['email'] ?? '')));
        $mdp = securisation($_POST['mdp'] ?? '');
        
        if (isset($email) && isset($mdp)) {
            if (!empty($email) && !empty($mdp)) {
                if (preg_match('/(@gmail.com)$/i', $email)) :
                    new Utilisateurs();
                    $permission = new Permission();

                    $loginStatus = Utilisateurs::getLoginAttemptStatus($email, 'backoffice_login');
                    if ($loginStatus['locked']) {
                        $remainingTime = Utilisateurs::formatRemainingLockTime($loginStatus['remaining_seconds']);
                        messageServer('error', 'Compte temporairement bloqué apres plusieurs tentatives. Reessayez dans ' . $remainingTime . '.');
                    }
                    
                    $user_info = Utilisateurs::login($email, $mdp);

                    if (!empty($user_info)) :

                        $role = $user_info['role'] ?? null;

                        if (!($permission->getUser_per($user_info['code']))) :
                            messageServer('error', 'Vous n\'avez pas le droit de vous connecter veillez vous adresser au près de l\'administrateur!!');
                        endif;
                        
                        $userData = [
                            'code' => $user_info['code'],
                            'nom' => $user_info['prenom'] . ' ' . $user_info['nom'],
                            'email' => $user_info['email'] ?? null,
                            'role' => $role,
                        ];
                        $session->login($userData);
                        Utilisateurs::clearLoginAttempt($email, 'backoffice_login');

                        $route = $role === 'admin' ? '/dashboard' : '/consultation';

                        echo json_encode([
                            'status' => 'success',
                            'message' => 'Connexion réussie!!!',
                            'route' => $route
                        ]);
                        exit;
                    endif;

                    $loginStatus = Utilisateurs::recordFailedLoginAttempt($email, 'backoffice_login');

                    if ($loginStatus['locked']) {
                        $remainingTime = Utilisateurs::formatRemainingLockTime($loginStatus['remaining_seconds']);
                        messageServer('error', 'Trop de tentatives de connexion. Reessayez dans ' . $remainingTime . '.');
                    }

                    messageServer('error', 'Information incorrect. Tentatives restantes : ' . $loginStatus['remaining_attempts']);
                
                else :
                    messageServer('error', 'Format email incorrect');
                endif;
            }else{
                messageServer('error', 'Tous les champs sont obligatoires!');
            }
        }else{
            messageServer('error', 'Champs non existants!');

        }
} catch (\Throwable $th) {
    messageServer('error', 'Erreur serveur lors de la connexion: ' . $th->getMessage());
}
