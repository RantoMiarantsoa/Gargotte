<?php


namespace app\controllers;

use app\repository\UtilisateurRepository;
use flight\Engine;

class UserController
{
    private Engine $app;
    private UtilisateurRepository $utilisateurs;

    public function __construct(Engine $app)
    {
        $this->app = $app;

        $pdo = require __DIR__ . '/../connexion/db.php';

        $this->utilisateurs = new UtilisateurRepository($pdo);
    }

    
    public function inscription(): void
    {
        $this->app->render('utilisateurs/create', [
            'errors' => [],
            'old' => [
                'nom' => '',
                'email' => ''
            ]
        ]);
    }
    public function store(): void
{
    $data = $this->app->request()->data;

    $nom = $data->nom ?? '';
    $email = $data->email ?? '';
    $motDePasse = $data->mot_de_passe ?? '';

    if (is_string($nom)) {
        $nom = trim($nom);
    } else {
        $nom = '';
    }

    if (is_string($email)) {
        $email = trim($email);
    } else {
        $email = '';
    }

    $errors = [];

    if ($nom === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    }

    if ($email === '') {
        $errors['email'] = "L'adresse email est obligatoire.";
    } elseif ($this->utilisateurs->getByEmail($email) !== null) {
        $errors['email'] = 'Cette adresse email est déjà utilisée.';
    }

    if (!is_string($motDePasse) || $motDePasse === '') {
        $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
    }

    if (!empty($errors)) {
        $this->app->response()->status(422);

        $this->app->render('utilisateurs/create', [
            'errors' => $errors,
            'old' => [
                'nom' => $nom,
                'email' => $email
            ]
        ]);

        return;
    }

    $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);

    $this->utilisateurs->create($nom, $email, $motDePasseHash);

    $this->app->redirect('/utilisateurs/inscription');
}
public function login(): void
{
    $this->app->render('utilisateurs/login', [
        'errors' => [],
        'old' => [
            'email' => ''
        ]
    ]);
}
public function storeLogin(): void
{
    $data = $this->app->request()->data;

    $email = $data->email ?? '';
    $motDePasse = $data->mot_de_passe ?? '';

    if (is_string($email)) {
        $email = trim($email);
    } else {
        $email = '';
    }

    if (!is_string($motDePasse)) {
        $motDePasse = '';
    }

    $errors = [];

    
    if ($email === '') {
        $errors['email'] = "L'adresse email est obligatoire.";
    }

    if ($motDePasse === '') {
        $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
    }

    if (!empty($errors)) {
        $this->app->response()->status(422);

        $this->app->render('utilisateurs/login', [
            'errors' => $errors,
            'old' => [
                'email' => $email
            ]
        ]);

        return;
    }

   
    $utilisateur = $this->utilisateurs->getByEmail($email);

    if ($utilisateur === null) {
        $errors['email'] = 'Email ou mot de passe incorrect.';
    } elseif (!password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
        $errors['email'] = 'Email ou mot de passe incorrect.';
    } elseif ((int) $utilisateur['actif'] !== 1) {
        $errors['email'] = 'Ce compte est désactivé.';
    }

    if (!empty($errors)) {
        $this->app->response()->status(422);

        $this->app->render('utilisateurs/login', [
            'errors' => $errors,
            'old' => [
                'email' => $email
            ]
        ]);

        return;
    }

    // Création de la session
    session_regenerate_id(true);

    $_SESSION['utilisateur'] = [
        'id' => $utilisateur['id'],
        'nom' => $utilisateur['nom'],
        'email' => $utilisateur['email'],
        'role' => $utilisateur['role']
    ];

    // Redirection après connexion
    $this->app->redirect('/');
}
public function logout(): void
{
    $_SESSION = [];

    session_destroy();

    $this->app->redirect('/utilisateurs/login');
}
}