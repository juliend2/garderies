<?php
require_once __DIR__ . '/../models/Detail.php';

$error = '';
$success = '';
$detailModel = new Detail();

// Get detail ID from URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: details.php');
    exit;
}

// Fetch the detail
$detail = $detailModel->findById($id);

if (!$detail) {
    header('Location: details.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valueName = trim($_POST['value_name'] ?? '');
    $valueDescription = trim($_POST['value_description'] ?? '');
    $valueType = $_POST['value_type'] ?? '';

    if (empty($valueName) || empty($valueType)) {
        $error = 'Le nom et le type sont requis.';
    } elseif (!in_array($valueType, ['yes/no', 'text', 'date'])) {
        $error = 'Type invalide.';
    } else {
        try {
            $detailModel->update($id, $valueName, $valueDescription ?: null, $valueType);
            $success = 'Champ modifié avec succès!';
            // Refresh detail data
            $detail = $detailModel->findById($id);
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
    <title>Modifier un champ dynamique</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container container-form">
        <h1>Modifier un champ dynamique</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="value_name">Nom du champ <span class="required">*</span></label>
                <input type="text" id="value_name" name="value_name" value="<?php echo htmlspecialchars($detail['value_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="value_description">Description</label>
                <textarea id="value_description" name="value_description"><?php echo htmlspecialchars($detail['value_description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="value_type">Type <span class="required">*</span></label>
                <select id="value_type" name="value_type" required>
                    <option value="text" <?php echo ($detail['value_type'] === 'text') ? 'selected' : ''; ?>>Texte</option>
                    <option value="yes/no" <?php echo ($detail['value_type'] === 'yes/no') ? 'selected' : ''; ?>>Oui/Non</option>
                    <option value="date" <?php echo ($detail['value_type'] === 'date') ? 'selected' : ''; ?>>Date</option>
                </select>
            </div>

            <div class="actions">
                <button type="submit" class="btn">Enregistrer les modifications</button>
                <a href="details.php" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </form>
    </div>
</body>
</html>
