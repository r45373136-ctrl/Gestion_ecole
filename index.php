<? session_start(); ?>


<?php include('dates.php') ?>
<?php include('menu.php') ?>


<? if (!isset($_SESSION['etudiants'])) {
    $_SESSION['etudiants'] = $etudiants;
} ?>

<?php
if (isset($_POST['ajouter'])) {
    $nouveauetudiant = [
        "nom" => $_POST['nom'],
        "prenom" => $_POST['prenom'],
        "email" => $_POST['email'],
    ];
    $_SESSION['etudiants'][] = $nouveauetudiant;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-white">
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-yellow-100 text-sky-900">
                <th class="border border-pink-200 p-4">Nom</th>
                <th class="border border-pink-200 p-4">Prénom</th>
                <th class="border border-pink-200 p-4">Email</th>
                <th class="border border-pink-200 p-4">Filières</th>
                <th class="border border-pink-200 p-4">Niveaux</th>
                <th class="border border-pink-200 p-4">Classes</th>

            </tr>

        </thead>
        <tbody>

            <?php foreach ($_SESSION['etudiants'] as $etudiant) : ?>
                <tr>
                    <td class="border border-sky-100 p-3 text-center"><?php echo $etudiant["nom"] ?></td>
                    <td class="border border-sky-100 p-3 text-center"><?php echo $etudiant["prenom"] ?></td>
                    <td class="border border-sky-100 p-3 text-center"><?php echo $etudiant["email"] ?></td>
                    <?php endforeach; ?>

            <?php foreach ($filieres as $filiere) : ?>  
                    <td class="border border-sky-100 p-3 text-center"><?php echo $filiere["libelle"] ?></td>      
            <?php endforeach; ?>
            
            <?php foreach ($niveaux as $niveau) : ?>  
                    <td class="border border-sky-100 p-3 text-center"><?php echo $niveau["libelle"] ?></td>      
            <?php endforeach; ?>

            <?php foreach ($classes as $classe) : ?>  
                    <td class="border border-sky-100 p-3 text-center"><?php echo $classe["nom"] ?></td>      
            <?php endforeach; ?>
            
                </tr>
        </tbody>
    </table>



</body>

</html>