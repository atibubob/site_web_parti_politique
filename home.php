<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini Instagram DB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>DYNAMIQUE ROLAND KIKUNDA KIKI</h2>
    <img src="images/DRKK.jpg" alt="Manifestation pacifique">
    <p>L'UNITE C'EST NOTRE VICTOIRE</p>
  </header>

  <nav>
    <a href="index.php">Le Parti</a>
    <a href="#activities">Activités</a>
    <a href="membre.html">Membres</a>
    <a href="profil.html">Mon profil</a>
  </nav>
<a href="ajout_activite.php">ajout</a>
  
    <div class="feed">
        <?php
        
 function getMimeType($filePath) {
    if (!file_exists($filePath)) return false;
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $filePath);
    finfo_close($finfo);
    return $mime;
}
        $stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC");
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as $index => $post):
            $imgStmt = $pdo->prepare("SELECT image_path FROM images WHERE post_id = ?");
            $imgStmt->execute([$post['id']]);
            $images = $imgStmt->fetchAll(PDO::FETCH_COLUMN);
        ?>
            <div class="post">
                <h3><?= htmlspecialchars($post["titre"]) ?></h2>
                <div class="slider" id="slider-<?= $index ?>">
                    <?php foreach ($images as $img): ?>
                        <div>
                        <?php 
                         $chemin = $img;
                         $mime = getMimeType($chemin);
                         ?>
                        <?php if(str_starts_with($mime, 'image/')): ?>
                          <img src="<?= htmlspecialchars($chemin) ?>" width='100%'  alt="Image">
                        <?php elseif (str_starts_with($mime, 'video/')): ?>
                            <video controls width='100%' height='400px' >
                                <source src= <?= htmlspecialchars($chemin) ?> type=<?= htmlspecialchars($mime) ?>>
                            </video>
                        <?php else: ?>
                            <p>video non prise en charge</p>
                        <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                 <?php $taille = count($images); ?>
                  <?php if($taille > 1): ?>
                    <button class="prev" onclick="changeSlide(<?= $index ?>, -1)">&#10094;</button>
                    <button class="next" onclick="changeSlide(<?= $index ?>, 1)">&#10095;</button>
                  <?php endif;  ?>
                </div>
                <p><?= htmlspecialchars($post["contexte"]) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <script src="script.js"></script>
</body>
</html>
