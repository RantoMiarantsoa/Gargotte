<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Clients — Gargote</title>
</head>
<body>
	<main>
		<h1>Clients</h1>
		<?php if ($total === 0): ?>
			<p>Aucun client n'est enregistré pour le moment.</p>
		<?php else: ?>
			<p><?= $total ?> client<?= $total > 1 ? 's' : '' ?></p>
		<table>
    <thead>
        <tr>
            <th scope="col">Nom</th>
            <th scope="col">Téléphone</th>
            <th scope="col">Créé le</th>
            <th scope="col">Détail</th>
            <th scope="col">Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= $escape($client['nom']) ?></td>
                <td><?= $escape($client['telephone']) ?></td>
                <td><?= $escape($client['date_creation']) ?></td>

                <td>
                    <a href="/clients/<?= (int) $client['id_client'] ?>">
                        Voir la fiche
                    </a>
                </td>

                <td>
                    <a href="/clients/<?= (int) $client['id_client'] ?>/modifier">
                        Modifier
                    </a>

                    <form
                        action="/clients/<?= (int) $client['id_client'] ?>/supprimer"
                        method="POST"
                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');"
                    >
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

			<nav aria-label="Pagination des clients">
				<?php if ($page > 1): ?>
					<a href="/clients?page=<?= $page - 1 ?>">Précédent</a>
				<?php endif; ?>
				<span>Page <?= $page ?> sur <?= $pages ?></span>
				<?php if ($page < $pages): ?>
					<a href="/clients?page=<?= $page + 1 ?>">Suivant</a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>
	</main>
</body>
</html>
