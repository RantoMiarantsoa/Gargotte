
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un client - Gargotte</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f4;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #265C4B;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 11px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #265C4B;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Ajouter un client</h1>

    <?php if (!empty($erreurs)): ?>
        <div class="error">
            <?php foreach ($erreurs as $erreur): ?>
                <p><?= htmlspecialchars($erreur) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/clients" method="POST">

        <label for="nom">Nom du client</label>
        <input
            type="text"
            id="nom"
            name="nom"
            value="<?= htmlspecialchars($ancien['nom'] ?? '') ?>"
            required
        >

        <label for="telephone">Téléphone</label>
        <input
            type="tel"
            id="telephone"
            name="telephone"
            value="<?= htmlspecialchars($ancien['telephone'] ?? '') ?>"
        >

        <button type="submit">Enregistrer</button>

    </form>

</div>

</body>
</html>
