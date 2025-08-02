<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Post</title>
    <link rel="stylesheet" href="ajout.css">
    <style>
    .upload-form {
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    max-width: 500px;
    margin: 20px auto;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.upload-form input, .upload-form textarea, .upload-form button {
    padding: 8px;
    font-size: 16px;
}
button{
    background-color:#fff;
    color:#051885;
    border-color:#000;
    border-style:solid;
    border-color:#051885;
}
button:hover{
    background-color:#051885;
    border:none;
    color:#fff;
}
    </style>
</head>
<body>
    <h1>Ajouter une activité du  partis</h1>

    <form action="execute_ajout.php" method="POST" enctype="multipart/form-data" class="upload-form">
        <label>Titre de l'activité :</label><br>
        <input type="text" name="user" required><br><br>

        <label>Description de l'activité :</label><br>
        <textarea name="caption" rows="3" required></textarea><br><br>

        <label>Image de l'activité :</label><br>
        <input type="file" name="images[]" multiple required accept=""><br><br>

        <button type="submit">Publier</button>
    </form>

    <p><a href="index.php">← Retour au fil</a></p>
</body>
</html>
