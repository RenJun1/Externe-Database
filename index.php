<?php
require_once 'includes/ApiService.php';
require_once 'includes/GameCrud.php';

$api = new ApiService();
$crud = new GameCrud();
$games = [];
$zoek = $_GET['zoek'] ?? '';

if (isset($_GET['zoek']) && $zoek !== '') {
    $games = $api->getData('games?title=' . urlencode($zoek));
}

if (isset($_POST['opslaan'])) {
    $crud->create([
        'gameID' => $_POST['gameID'],
        'external' => $_POST['titel'],
        'cheapest' => $_POST['prijs'],
        'thumb' => $_POST['afbeelding']
    ]);
}

if (isset($_POST['wijzigen'])) {
    $crud->update((int) $_POST['id'], $_POST['titel']);
}

if (isset($_POST['verwijderen'])) {
    $crud->delete((int) $_POST['id']);
}

$opgeslagenGames = $crud->readAll();
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Games zoeken en opslaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1>Games zoeken en opslaan</h1>
    <p class="text-muted">Zoek games via de API en sla ze op in MySQL.</p>

    <form method="get" class="input-group mb-4">
        <input type="text" name="zoek" class="form-control" placeholder="Zoek een game, bijvoorbeeld Mario" value="<?= htmlspecialchars($zoek) ?>">
        <button class="btn btn-primary">Zoeken</button>
    </form>

    <h2 class="h4">Resultaten uit de API</h2>
    <div class="row g-3 mb-5">
        <?php foreach ($games as $game): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h6"><?= htmlspecialchars($game['external']) ?></h3>
                        <p>Prijs: $<?= htmlspecialchars($game['cheapest']) ?></p>
                        <td><img src="<?= $game['thumb'] ?>" width="100"></td>
                        <form method="post">
                            <input type="hidden" name="gameID" value="<?= htmlspecialchars($game['gameID']) ?>">
                            <input type="hidden" name="titel" value="<?= htmlspecialchars($game['external']) ?>">
                            <input type="hidden" name="prijs" value="<?= htmlspecialchars($game['cheapest']) ?>">
                            <input type="hidden" name="afbeelding" value="<?= htmlspecialchars($game['thumb']) ?>">
                            <button type="submit" name="opslaan" class="btn btn-success">Opslaan in MySQL</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h2 class="h4">Games in mijn database</h2>
    <table class="table table-striped align-middle">
        <thead><tr><th>Thumbnail</th><th>Game</th><th>Prijs</th><th>Acties</th></tr></thead>
        <tbody>
        <?php foreach ($opgeslagenGames as $game): ?>
            <tr>
                <td>
                    <img src="<?=$game['afbeelding'] ?>" style="width:50px;">
                </td>
                
                <td>
                    <form method="post" id="wijzig<?= $game['id'] ?>" class="d-flex gap-2">
                        <input type="hidden" name="id" value="<?= $game['id'] ?>">
                        <input class="form-control" name="titel" value="<?= htmlspecialchars($game['titel']) ?>">
                    </form>
                </td>
                <td>$<?= htmlspecialchars((string) $game['goedkoopste_prijs']) ?></td>
                <td>
                    <div class="d-flex gap-2">
                        <button type="submit" name="wijzigen" form="wijzig<?= $game['id'] ?>" class="btn btn-primary btn-sm">Wijzigen</button>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $game['id'] ?>">
                            <button type="submit" name="verwijderen" class="btn btn-danger btn-sm">Verwijderen</button>
                        </form>
                    </div>
                </td>
            </tr>
            
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
