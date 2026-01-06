<?php
require_once __DIR__ . '/../models/Garderie.php';
require_once __DIR__ . '/../models/Detail.php';
require_once __DIR__ . '/../models/GarderieDetail.php';

$error = '';
$success = '';
$garderieModel = new Garderie();

// Get garderie ID from URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: garderie_index.php');
    exit;
}

// Fetch the garderie
$garderie = $garderieModel->findById($id);

if (!$garderie) {
    header('Location: garderie_index.php');
    exit;
}

// Load details and their values
$detailModel = new Detail();
$details = $detailModel->findAll();
$garderieDetailModel = new GarderieDetail();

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
            
            // Save dynamic details
            foreach ($details as $detail) {
                $fieldName = 'detail_' . $detail['id'];
                if (isset($_POST[$fieldName])) {
                    $value = trim($_POST[$fieldName]);
                    if ($value !== '') {
                        $garderieDetailModel->setValue($detail['id'], $id, $value);
                    } else {
                        // Delete if empty
                        $garderieDetailModel->deleteValue($detail['id'], $id);
                    }
                }
            }
            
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

            <?php if (!empty($details)): ?>
                <div class="dynamic-details-section">
                    <h2>Détails supplémentaires</h2>
                    <?php foreach ($details as $detail): 
                        $currentValue = $garderieDetailModel->getValue($detail['id'], $id);
                    ?>
                        <div class="form-group">
                            <label for="detail_<?php echo $detail['id']; ?>">
                                <?php echo htmlspecialchars($detail['value_name']); ?>
                                <?php if (!empty($detail['value_description'])): ?>
                                    <span class="field-hint">(<?php echo htmlspecialchars($detail['value_description']); ?>)</span>
                                <?php endif; ?>
                            </label>
                            <?php if ($detail['value_type'] === 'yes/no'): ?>
                                <select id="detail_<?php echo $detail['id']; ?>" name="detail_<?php echo $detail['id']; ?>">
                                    <option value="">--</option>
                                    <option value="yes" <?php echo ($currentValue === 'yes') ? 'selected' : ''; ?>>Oui</option>
                                    <option value="no" <?php echo ($currentValue === 'no') ? 'selected' : ''; ?>>Non</option>
                                </select>
                            <?php elseif ($detail['value_type'] === 'date'): ?>
                                <input type="date" id="detail_<?php echo $detail['id']; ?>" name="detail_<?php echo $detail['id']; ?>" value="<?php echo htmlspecialchars($currentValue ?? ''); ?>">
                            <?php else: ?>
                                <input type="text" id="detail_<?php echo $detail['id']; ?>" name="detail_<?php echo $detail['id']; ?>" value="<?php echo htmlspecialchars($currentValue ?? ''); ?>">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="actions">
                <button type="submit" class="btn">Enregistrer les modifications</button>
                <a href="garderie_index.php" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </form>
    </div>
</body>
</html>
