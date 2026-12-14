<?php 

declare(strict_types=1);

namespace app\controllers;

use app\repository\CommandeRepository;
use flight\Engine;
use InvalidArgumentException;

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
    $request = $this->app->request();

    $tri = $request->query['tri'] ?? 'date_commande';
    $ordre = $request->query['ordre'] ?? 'DESC';

    $tri = is_string($tri) ? $tri : 'date_commande';
    $ordre = is_string($ordre) ? strtoupper($ordre) : 'DESC';

    if (!in_array($ordre, ['ASC', 'DESC'], true)) {
        $ordre = 'DESC';
    }

    $commandes = $this->commandeRepository->getAll($tri, $ordre);

    $this->app->render('commandes/index', [
        'commandes' => $commandes,
        'tri' => $tri,
        'ordre' => $ordre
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
        'commande' => $commande,
        'plats' => $this->commandeRepository->getPlatsForCreation(),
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

public function create(): void
{
    $this->renderCreationForm([], [
        'client_id' => '',
        'mode' => 'sur_place',
        'numero_table' => '',
        'note' => '',
        'quantites' => [],
    ]);
}

public function store(): void
{
    $data = $this->app->request()->data;
    $clientInput = $data->client_id ?? '';
    $modeInput = $data->mode ?? '';
    $tableInput = $data->numero_table ?? '';
    $noteInput = $data->note ?? '';
    $quantitiesInput = $data->quantites ?? [];

    $clientId = is_scalar($clientInput) ? filter_var($clientInput, FILTER_VALIDATE_INT) : false;
    $mode = is_string($modeInput) ? $modeInput : '';
    $table = is_scalar($tableInput) ? trim((string) $tableInput) : '';
    $note = is_string($noteInput) ? trim($noteInput) : '';
    $quantities = is_array($quantitiesInput) ? $quantitiesInput : [];
    $errors = [];
    $lines = [];

    if ($clientId === false || $clientId < 1) {
        $errors['client_id'] = 'Sélectionnez un client valide.';
    }

    if (!in_array($mode, ['sur_place', 'emporter'], true)) {
        $errors['mode'] = 'Sélectionnez un mode de commande valide.';
    }

    $tableNumber = null;
    if ($mode === 'sur_place') {
        $tableNumber = filter_var($table, FILTER_VALIDATE_INT);
        if ($tableNumber === false || $tableNumber < 1) {
            $errors['numero_table'] = 'Indiquez un numéro de table valide.';
        }
    }

    foreach ($quantities as $platIdInput => $quantityInput) {
        $platId = filter_var((string) $platIdInput, FILTER_VALIDATE_INT);
        $quantity = is_scalar($quantityInput)
            ? filter_var((string) $quantityInput, FILTER_VALIDATE_INT)
            : false;

        if ($platId === false || $platId < 1 || $quantity === false || $quantity < 0) {
            $errors['quantites'] = 'Les quantités doivent être des nombres entiers positifs ou nuls.';
            continue;
        }

        if ($quantity > 0) {
            $lines[] = ['id_plat' => $platId, 'quantite' => $quantity];
        }
    }

    if ($lines === []) {
        $errors['quantites'] = 'Ajoutez au moins un plat à la commande.';
    }

    $old = [
        'client_id' => $clientInput,
        'mode' => $mode,
        'numero_table' => $table,
        'note' => $note,
        'quantites' => $quantities,
    ];

    if ($errors !== []) {
        $this->app->response()->status(422);
        $this->renderCreationForm($errors, $old);
        return;
    }

    $sessionUser = $_SESSION['utilisateur'] ?? [];
    $userId = is_array($sessionUser) && isset($sessionUser['id'])
        ? filter_var($sessionUser['id'], FILTER_VALIDATE_INT)
        : false;

    if ($userId === false || $userId < 1) {
        $this->app->halt(401, 'Authentification requise.');
        return;
    }

    try {
        $commandeId = $this->commandeRepository->createWithLines(
            (int) $clientId,
            $userId,
            $mode,
            $tableNumber === null ? null : (int) $tableNumber,
            $note === '' ? null : $note,
            $lines
        );
    } catch (InvalidArgumentException $exception) {
        $this->app->response()->status(422);
        $this->renderCreationForm(['commande' => $exception->getMessage()], $old);
        return;
    }

    $this->app->redirect('/commandes/' . $commandeId);
}

private function renderCreationForm(array $errors, array $old): void
{
    $this->app->render('commandes/create', [
        'clients' => $this->commandeRepository->getClientsForCreation(),
        'plats' => $this->commandeRepository->getPlatsForCreation(),
        'errors' => $errors,
        'old' => $old,
    ]);
}

public function addLine(int $id): void
{
    $this->authorizeOrderModification($id);
    $data = $this->app->request()->data;
    $platId = isset($data->plat_id) && is_scalar($data->plat_id)
        ? filter_var($data->plat_id, FILTER_VALIDATE_INT)
        : false;
    $quantity = isset($data->quantite) && is_scalar($data->quantite)
        ? filter_var($data->quantite, FILTER_VALIDATE_INT)
        : false;

    if ($platId === false || $platId < 1 || $quantity === false || $quantity < 1) {
        $this->app->halt(422, 'Choisissez un plat et une quantité entière supérieure à zéro.');
        return;
    }

    try {
        $this->commandeRepository->addLine($id, $platId, $quantity);
    } catch (InvalidArgumentException $exception) {
        $this->app->halt(422, $exception->getMessage());
        return;
    }

    $this->app->redirect('/commandes/' . $id);
}

public function updateLine(int $id, int $lineId): void
{
    $this->authorizeOrderModification($id);
    $data = $this->app->request()->data;
    $quantity = isset($data->quantite) && is_scalar($data->quantite)
        ? filter_var($data->quantite, FILTER_VALIDATE_INT)
        : false;

    if ($quantity === false || $quantity < 1) {
        $this->app->halt(422, 'La quantité doit être un nombre entier supérieur à zéro.');
        return;
    }

    if (!$this->commandeRepository->updateLineQuantity($id, $lineId, $quantity)) {
        $this->app->halt(404, 'Ligne de commande introuvable.');
        return;
    }

    $this->app->redirect('/commandes/' . $id);
}

public function deleteLine(int $id, int $lineId): void
{
    $this->authorizeOrderModification($id);

    if (!$this->commandeRepository->deleteLine($id, $lineId)) {
        $this->app->halt(404, 'Ligne de commande introuvable.');
        return;
    }

    $this->app->redirect('/commandes/' . $id);
}

private function authorizeOrderModification(int $orderId): void
{
    $user = $_SESSION['utilisateur'] ?? [];
    $userId = is_array($user) && isset($user['id'])
        ? filter_var($user['id'], FILTER_VALIDATE_INT)
        : false;

    if ($userId === false || $userId < 1) {
        $this->app->halt(401, 'Authentification requise.');
        return;
    }

    if (!$this->commandeRepository->orderExists($orderId)) {
        $this->app->halt(404, 'Commande introuvable.');
        return;
    }

    $role = is_array($user) && isset($user['role']) && is_string($user['role'])
        ? $user['role']
        : '';
    if (!$this->commandeRepository->canUserModifyOrder($orderId, $userId, $role)) {
        $this->app->halt(403, 'Vous ne pouvez pas modifier cette commande.');
    }
}
}
