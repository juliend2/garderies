<?php
require_once __DIR__ . '/../models/Garderie.php';
require_once __DIR__ . '/../models/GarderieDetail.php';

$garderie = new Garderie();
$garderies = $garderie->findAll();
$garderieDetailModel = new GarderieDetail();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garderies - Liste</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container container-list">
        <div class="header">
            <h1>Garderies</h1>
            <div>
                <a href="garderie_add.php" class="btn">+ Ajouter une garderie</a>
                <a href="details.php" class="btn btn-secondary" style="margin-left: 10px;">Gérer les champs</a>
            </div>
        </div>

        <?php if (empty($garderies)): ?>
            <div class="empty-state">
                <p>Aucune garderie enregistrée.</p>
                <a href="garderie_add.php" class="btn">Ajouter la première garderie</a>
            </div>
        <?php else: ?>
            <div class="garderies-grid">
                <?php foreach ($garderies as $g): ?>
                    <div class="garderie-card">
                        <div class="garderie-name"><?php echo htmlspecialchars($g['name']); ?></div>
                        <div class="garderie-address">📍 <?php echo htmlspecialchars($g['address']); ?></div>
                        <?php if (!empty($g['description'])): ?>
                            <div class="garderie-description"><?php echo nl2br(htmlspecialchars($g['description'])); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($g['url'])): ?>
                            <div class="garderie-url">
                                <a href="<?php echo htmlspecialchars($g['url']); ?>" target="_blank">Visiter le site web</a>
                            </div>
                        <?php endif; ?>
                        <?php 
                        $dynamicDetails = $garderieDetailModel->getValuesForGarderie($g['id']);
                        if (!empty($dynamicDetails)): 
                        ?>
                            <div class="garderie-dynamic-details">
                                <?php foreach ($dynamicDetails as $dd): ?>
                                    <div class="dynamic-detail-item">
                                        <span class="detail-label"><?php echo htmlspecialchars($dd['value_name']); ?>:</span>
                                        <span class="detail-value">
                                            <?php 
                                            if ($dd['value_type'] === 'yes/no') {
                                                echo $dd['value'] === 'yes' ? 'Oui' : ($dd['value'] === 'no' ? 'Non' : '');
                                            } else {
                                                echo htmlspecialchars($dd['value']);
                                            }
                                            ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <div class="garderie-actions">
                            <a href="garderie_edit.php?id=<?php echo $g['id']; ?>" class="btn-edit">✏️ Modifier</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
