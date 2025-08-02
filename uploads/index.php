<?php 
include 'db.php';
$stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC LIMIT 3");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Webpage Design</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <div class="main">
        <div class="navbar">
            <div class="icon">
                <h2 class="logo">PraRoz</h2>
            </div>

            <div class="menu">
                <ul>
                    <li><a href="#">Acceuil</a></li>
                    <li><a href="#">Membres</a></li>
                    <li><a href="home.php">Activité</a></li>
                    <li><a href="#">A propos</a></li>
                    <li><a href="#">Cotisation</a></li>
                </ul>
            </div>



        </div> 
        <div class="content">
            <h1>Web Design & <br><span>Development</span> <br>Course</h1>
            <p class="par">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt neque 
                 expedita atque eveniet <br> quis nesciunt. Quos nulla vero consequuntur, fugit nemo ad delectus 
                <br> a quae totam ipsa illum minus laudantium?</p>

                <button class="cn"><a href="#">Devenir membres</a></button>

               
                    </div>
                </div>
        </div>
    </div>
    <div class="entete">
        <h2>Nos activités recente</h2>
        <a href="home.php">Voir tous les activités</a>
    </div>
    <div class="dernier_post">
        <?php foreach ($posts as $post): ?>
          <?php   $imgStmt = $pdo->prepare("SELECT image_path FROM images WHERE post_id = ? ORDER BY id DESC LIMIT 1");
            $imgStmt->execute([$post['id']]);
            $images = $imgStmt->fetchAll(PDO::FETCH_ASSOC);?>
            <div>
            <?php foreach ($images as $img): ?>
                    <img src="<?= htmlspecialchars($img["image_path"])   ?>" alt="Image">
                <?php endforeach; ?>
                <h3 class="titre"><?= htmlspecialchars($post["titre"]) ?></h2>
            </div>
        <?php endforeach; ?>
    </div>
    <footer>
    <p>&copy; 2025 Parti Politique</p>
  </footer>
</body>
</html>
