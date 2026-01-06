<?php
require_once __DIR__ . '/../models/Detail.php';

$detail = new Detail();
$details = $detail->findAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Champs dynamiques</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container container-list">
        <div class="header">
            <h1>Champs dynamiques</h1>
            <div>
                <a href="detail_add.php" class="btn">+ Ajouter un champ</a>
                <a href="garderie_index.php" class="btn btn-secondary" style="margin-left: 10px;">Retour aux garderies</a>
            </div>
        </div>

        <?php if (empty($details)): ?>
            <div class="empty-state">
                <p>Aucun champ dynamique défini.</p>
                <a href="detail_add.php" class="btn">Ajouter le premier champ</a>
            </div>
        <?php else: ?>
            <div class="details-list">
                <?php foreach ($details as $d): ?>
                    <div class="detail-card">
                        <div class="detail-header">
                            <div class="detail-name"><?php echo htmlspecialchars($d['value_name']); ?></div>
                            <div class="detail-type-badge type-<?php echo htmlspecialchars($d['value_type']); ?>">
                                <?php 
                                $typeLabels = [
                                    'yes/no' => 'Oui/Non',
                                    'text' => 'Texte',
                                    'date' => 'Date'
                                ];
                                echo $typeLabels[$d['value_type']] ?? $d['value_type'];
                                ?>
                            </div>
                        </div>
                        <?php if (!empty($d['value_description'])): ?>
                            <div class="detail-description"><?php echo nl2br(htmlspecialchars($d['value_description'])); ?></div>
                        <?php endif; ?>
                        <div class="detail-actions">
                            <a href="detail_edit.php?id=<?php echo $d['id']; ?>" class="btn-edit">✏️ Modifier</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
