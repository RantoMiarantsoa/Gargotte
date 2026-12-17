<?php

use app\model\CommandeModel;

require_once __DIR__ . '/../Response.php';

class CommandeControllerV1
{
    private CommandeModel $commandeModel;

    public function __construct()
    {
        $pdo = require __DIR__ . '/../../connexion/db.php';
        $this->commandeModel = new CommandeModel($pdo);
    }

  
    public function lister(): void
    {
        $liste = $this->commandeModel->lister();

        Reponse::ok($liste);
    }


    public function lire(int $id): void
    {
        $commande = $this->commandeModel->trouver($id);

        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        Reponse::ok($commande);
    }

    public function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);

        if (!is_array($data) || empty($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
$erreurs = CommandeModel::valider($data);

if (!empty($erreurs)) {
    Reponse::erreurValidation($erreurs);
    return;
}
     
        $id = $this->commandeModel->creer($data);

        Flight::response()->header('Location', "/api/v1/commandes/$id");

        Reponse::ok(['id' => $id], 201);
    }


    public function modifier(int $id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);

        if (!is_array($data) || empty($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
$erreurs = CommandeModel::valider($data);

if (!empty($erreurs)) {
    Reponse::erreurValidation($erreurs);
    return;
}
        $commande = $this->commandeModel->trouver($id);

        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        $this->commandeModel->modifier($id, $data);

        Reponse::ok(['message' => 'Commande modifiée']);
    }

 
    public function supprimer(int $id): void
    {
        $commande = $this->commandeModel->trouver($id);

        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        $this->commandeModel->supprimer($id);

        Flight::response()->status(204);
    }
}