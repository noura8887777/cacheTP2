<?php
$file='cache.json';
$cache = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>affichage du tp cache</title>
</head>
<body>
 <h4>list de cache :</h4>
<table class="table table-hover">
    <thead>
        <tr>
            <th>cache key</th>
            <th>value</th>
            <th>ttl</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($cache as $key => $data): ?>
        <tr>
            <td><?= $key ?></td>
            <td><?= $data['value'] ?></td>
            <td><?= date('Y-m-d H:i:s', $data['ttl']) ?></td>
            <td>
                <form action="./cache.php" method="post">
                    <input type="hidden" name="method_delete">
                    <input type="hidden" name="parametre_key" value=<?= $key ?>>
                    <button type="submit"  class="btn btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h4>Formulaire d'ajout :</h4>
<form action="./cache.php" method="post" class="p-3 border rounded" style="max-width:500px;">
    <div class="mb-3">
        <label for="key" class="form-label">Clé du cache :</label>
        <input type="text" name="key" id="key" class="form-control">
    </div>
    <div class="mb-3">
        <label for="value" class="form-label">Valeur du cache :</label>
        <input type="text" name="value" id="value" class="form-control">
    </div>
    <div class="mb-3">
        <label for="ttl" class="form-label">Temps d'expiration (en secondes) :</label>
        <input type="text" name="ttl" id="ttl" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
   <!-- <button type="button" class="btn btn-outline-warning" value="method_update">modifier</button> -->
</form>
</body>
</html>