<?php
require_once __DIR__ . '/../models/Detail.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valueName = trim($_POST['value_name'] ?? '');
    $valueDescription = trim($_POST['value_description'] ?? '');
    $valueType = $_POST['value_type'] ?? '';

    if (empty($valueName) || empty($valueType)) {
        $error = 'Le nom et le type sont requis.';
    } elseif (!in_array($valueType, ['yes/no', 'text', 'date'])) {
        $error = 'Type invalide.';
    } else {
        $detail = new Detail();
        try {
            $detail->create($valueName, $valueDescription ?: null, $valueType);
            $success = 'Champ ajouté avec succès!';
            // Clear form
            $valueName = $valueDescription = '';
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
    <title>Ajouter un champ dynamique</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container container-form">
        <h1>Ajouter un champ dynamique</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="value_name">Nom du champ <span class="required">*</span></label>
                <input type="text" id="value_name" name="value_name" value="<?php echo htmlspecialchars($valueName ?? ''); ?>" required placeholder="Ex: Capacité maximale">
            </div>

            <div class="form-group">
                <label for="value_description">Description</label>
                <textarea id="value_description" name="value_description"><?php echo htmlspecialchars($valueDescription ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="value_type">Type <span class="required">*</span></label>
                <select id="value_type" name="value_type" required>
                    <option value="">Sélectionner un type</option>
                    <option value="text" <?php echo (($valueType ?? '') === 'text') ? 'selected' : ''; ?>>Texte</option>
                    <option value="yes/no" <?php echo (($valueType ?? '') === 'yes/no') ? 'selected' : ''; ?>>Oui/Non</option>
                    <option value="date" <?php echo (($valueType ?? '') === 'date') ? 'selected' : ''; ?>>Date</option>
                </select>
            </div>

            <div class="actions">
                <button type="submit" class="btn">Enregistrer</button>
                <a href="details.php" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </form>
    </div>
</body>
</html>
