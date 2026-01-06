<?php
require_once __DIR__ . '/models/Garderie.php';

$error = '';
$success = '';
$garderieModel = new Garderie();

// Get garderie ID from URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Fetch the garderie
$garderie = $garderieModel->findById($id);

if (!$garderie) {
    header('Location: index.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $url = trim($_POST['url'] ?? '');

    if (empty($name) || empty($address)) {
        $error = 'Le nom et l\'adresse sont requis.';
    } else {
        try {
            $garderieModel->update($id, $name, $address, $description ?: null, $url ?: null);
            $success = 'Garderie modifiée avec succès!';
            // Refresh garderie data
            $garderie = $garderieModel->findById($id);
        } catch (Exception $e) {
            $error = 'Erreur lors de la modification: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une garderie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container container-form">
        <h1>Modifier une garderie</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Nom <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($garderie['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Adresse <span class="required">*</span></label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($garderie['address']); ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($garderie['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="url">URL (site web)</label>
                <input type="text" id="url" name="url" value="<?php echo htmlspecialchars($garderie['url'] ?? ''); ?>" placeholder="https://...">
            </div>

            <div class="actions">
                <button type="submit" class="btn">Enregistrer les modifications</button>
                <a href="index.php" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </form>
    </div>
</body>
</html>
