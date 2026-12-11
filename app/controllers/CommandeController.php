<?php 
namespace app\controllers;

use app\repository\CommandeRepository;
use flight\Engine;

class CommandeController
{
    private Engine $app;
    private CommandeRepository $commandeRepository;

    public function __construct(Engine $app)
    {
        $this->app = $app;

        $pdo = require __DIR__ . '/../connexion/db.php';

        $this->commandeRepository = new CommandeRepository($pdo);
    }

   public function index(): void
{
    $commandes = $this->commandeRepository->getAll();

    $this->app->render('commandes/index', [
        'commandes' => $commandes
    ]);
}

public function show(int $id):void{
    $commande = $this->commandeRepository->getById($id);
        if(empty($commande)){
            $this->app->response()->status(404);
            $this->app->render('404');
            return;
    }


    $this->app->render('commandes/show', [
        'commande' => $commande
    ]);

}
public function enAttente(): void
{
    $commandes = $this->commandeRepository->getCommandeEnAttente();

    $this->app->render('commandes/en_attente', [
        'commandes' => $commandes
    ]);
}
public function getByUtilisateur(): void{
     if (!isset($_SESSION['utilisateur']['id'])) {
        $this->app->redirect('/login');
        return;
    }

    $id_utilisateur = (int) $_SESSION['utilisateur']['id'];
    $commandes = $this->commandeRepository->getCommandeByUtilisateur($id_utilisateur);
     $this->app->render('commandes/utilisateur', [
        'commandes' => $commandes
    ]);
}
public function prendre(int $id_commande): void
{
    if (!isset($_SESSION['utilisateur']['id'])) {
        $this->app->redirect('/login');
        return;
    }

    $id_utilisateur = (int) $_SESSION['utilisateur']['id'];

    $id = $this->commandeRepository->prendreCommande(
        $id_commande,
        $id_utilisateur
    );

    if ($id !== null) {
        $_SESSION['success'] = "Commande n° $id prise avec succès.";
    } else {
        $_SESSION['error'] = "Impossible de prendre cette commande. Elle est déjà prise ou indisponible.";
    }

    $this->app->redirect('/commandes/en-attente');
}


public function modifier(int $id_commande): void
{
    if (!isset($_SESSION['utilisateur']['id'])) {
        $this->app->redirect('/login');
        return;
    }

    $id_utilisateur = (int) $_SESSION['utilisateur']['id'];

    $commande = $this->commandeRepository->getCommandeById(
        $id_commande,
        $id_utilisateur
    );

    if ($commande === null) {
        $_SESSION['error'] = "Commande introuvable ou accès refusé.";
        $this->app->redirect('/commandes/utilisateur');
        return;
    }

    $this->app->render('commandes/modifier', [
        'commande' => $commande
    ]);
}

public function update(int $id_commande): void
{
    if (!isset($_SESSION['utilisateur']['id'])) {
        $this->app->redirect('/login');
        return;
    }

    $id_utilisateur = (int) $_SESSION['utilisateur']['id'];

    $numero_table = $_POST['numero_table'] ?? null;
    $mode = $_POST['mode'] ?? '';
    $note = trim($_POST['note'] ?? '');


    if ($mode != 'sur_place' && $mode != 'emporter'
    ) {
        $_SESSION['error'] = "Données invalides.";
        $this->app->redirect("/commandes/$id_commande/modifier");
        return;
    }

    if ($mode === 'sur_place') {
        $numero_table = (int) $numero_table;

        if ($numero_table < 1) {
            $_SESSION['error'] = "Veuillez saisir un numéro de table valide.";
            $this->app->redirect("/commandes/$id_commande/modifier");
            return;
        }
    } else {
        $numero_table = null;
    }


    $commande = $this->commandeRepository->getCommandeById(
        $id_commande,
        $id_utilisateur
    );

    if ($commande === null) {
        $_SESSION['error'] = "Commande introuvable ou accès refusé.";
        $this->app->redirect('/commandes/utilisateur');
        return;
    }

  
    $resultat = $this->commandeRepository->modifierCommande(
        $id_commande,
        $id_utilisateur,
        $numero_table,
        $mode,
        $note !== '' ? $note : null
    );

    if ($resultat === null) {
        $_SESSION['error'] = "Modification des informations générales impossible.";
        $this->app->redirect("/commandes/$id_commande/modifier");
        return;
    }

   
    $lignes = $_POST['lignes'] ?? [];

    
    $resultatDetails = $this->commandeRepository->modifierDetailsCommande(
        $id_commande,
        $lignes
    );

    if ($resultatDetails === null) {
        $_SESSION['error'] = "Modification des détails impossible.";
        $this->app->redirect("/commandes/$id_commande/modifier");
        return;
    }

    $_SESSION['success'] = "Commande modifiée avec succès.";

    $this->app->redirect('/commandes/mes-commandes');
}

public function annuler(int $id_commande): void
{
    if (!isset($_SESSION['utilisateur']['id'])) {
        $this->app->redirect('/login');
        return;
    }

    if (($_SESSION['utilisateur']['role'] ?? '') !== 'gestionnaire') {
        $_SESSION['error'] = "Accès refusé.";
        $this->app->redirect('/');
        return;
    }

    $id = $this->commandeRepository->annulerCommande($id_commande);

    if ($id !== null) {
        $_SESSION['success'] = "Commande annulée avec succès.";
    } else {
        $_SESSION['error'] = "Impossible d'annuler cette commande.";
    }

    $this->app->redirect('/commandes');
}
}
