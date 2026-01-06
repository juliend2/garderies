<?php
require_once __DIR__ . '/models/Garderie.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $url = trim($_POST['url'] ?? '');

    if (empty($name) || empty($address)) {
        $error = 'Le nom et l\'adresse sont requis.';
    } else {
        $garderie = new Garderie();
        try {
            $garderie->create($name, $address, $description ?: null, $url ?: null);
            $success = 'Garderie ajoutée avec succès!';
            // Clear form
            $name = $address = $description = $url = '';
        } catch (Exception $e) {
            $error = 'Erreur lors de l\'ajout: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une garderie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container container-form">
        <h1>Ajouter une garderie</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Nom <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Adresse <span class="required">*</span></label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="url">URL (site web)</label>
                <input type="text" id="url" name="url" value="<?php echo htmlspecialchars($url ?? ''); ?>" placeholder="https://...">
            </div>

            <div class="actions">
                <button type="submit" class="btn">Enregistrer</button>
                <a href="index.php" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </form>
    </div>
</body>
</html>

