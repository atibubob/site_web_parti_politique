<?php
include 'db.php';

/*
ar_dump($_FILES);v
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Contenu de \$_POST :</h2>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h2>Contenu de \$_FILES :</h2>";
echo "<pre>";
print_r($_FILES);
echo "</pre>";
var_dump($_FILES);
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'];
    $caption = $_POST['caption'];
    $images = $_FILES['images'];

    if (!empty($user) && !empty($caption) && count($images['name']) > 0) {
        // Enregistrer le post
        $stmt = $pdo->prepare("INSERT INTO posts (titre, contexte) VALUES (?, ?)");
        $stmt->execute([$user, $caption]);
        $post_id = $pdo->lastInsertId();

        // Créer dossier si nécessaire
        if (!is_dir("uploads")) {
            mkdir("uploads");
        }
 
        // Sauvegarder les images
        foreach ($images['tmp_name'] as $key => $tmpName) {
            if ($images['error'][$key] === 0 && is_uploaded_file($tmpName)) {
                $name = uniqid() . "_" . basename($images['name'][$key]);
                $path = "uploads/" . $name;

                if (move_uploaded_file($tmpName, $path)) {
                    $imgStmt = $pdo->prepare("INSERT INTO images (post_id, image_path) VALUES (?, ?)");
                    $imgStmt->execute([$post_id, $path]);
                }
            }
        }

        header("Location: home.php");
        exit;
    } else {
        echo "Erreur : données incomplètes.";
    }
}
?>
________________________________________
