<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Client — Gargote</title>
</head>
<body>
	<main>
		<p><a href="/clients">Retour à la liste des clients</a></p>
		<h1><?= $escape($client['nom']) ?></h1>
		<dl>
			<dt>Identifiant</dt>
			<dd><?= (int) $client['id_client'] ?></dd>
			<dt>Téléphone</dt>
			<dd><?= $escape($client['telephone']) ?></dd>
			<dt>Date de création</dt>
			<dd><?= $escape($client['date_creation']) ?></dd>
		</dl>

		<h2>Commandes associées</h2>
		<?php if ($commandes === []): ?>
			<p>Ce client n'a pas encore de commande.</p>
		<?php else: ?>
			<table>
				<thead>
					<tr>
						<th scope="col">N°</th>
						<th scope="col">Mode</th>
						<th scope="col">Statut</th>
						<th scope="col">Table</th>
						<th scope="col">Date</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($commandes as $commande): ?>
						<tr>
							<td><?= (int) $commande['id'] ?></td>
							<td><?= $escape($commande['mode']) ?></td>
							<td><?= $escape($commande['statut']) ?></td>
							<td><?= $commande['numero_table'] === null ? '—' : $escape($commande['numero_table']) ?></td>
							<td><?= $escape($commande['date_commande']) ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</main>
</body>
</html>
