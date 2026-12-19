<? session_start(); ?>
<!-- unset($_SESSION['etudiants']); -->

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
        "filiere" => $_POST['filiere'],
        "niveau" => $_POST['niveau'],
        "classe" => $_POST['classe']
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

    <button class="bg-red-800 px-4 py-2 rounded-lg hover:bg-red-700 transition mt-8 mx-10">
        <a href="ajoutetudiant.php" class="text-white font-medium">
            + Ajouter un étudiant
        </a>
    </button>
    <div class="mt-8 mx-10">
        <table class="w-full border-collapse">
        <thead>
            <tr class="bg-white text-red-800">
                <th class="border border-red-200 p-4">Nom</th>
                <th class="border border-red-200 p-4">Prénom</th>
                <th class="border border-red-200 p-4">Email</th>
                <th class="border border-red-200 p-4">Filières</th>
                <th class="border border-red-200 p-4">Niveaux</th>
                <th class="border border-red-200 p-4">Classes</th>

            </tr>

        </thead>
        <tbody>

            <?php foreach ($_SESSION['etudiants'] as $etudiant) : ?>
                <tr>
                    <td class="border border-red-200 p-3 text-center"><?php echo $etudiant["nom"] ?></td>
                    <td class="border border-red-200 p-3 text-center"><?php echo $etudiant["prenom"] ?></td>
                    <td class="border border-red-200 p-3 text-center"><?php echo $etudiant["email"] ?></td>
                    <td class="border border-red-200 p-3 text-center"><?php echo $etudiant["filiere"] ?></td>
                    <td class="border border-red-200 p-3 text-center"><?php echo $etudiant["niveau"] ?></td>
                    <td class="border border-red-200 p-3 text-center"><?php echo $etudiant["classe"] ?></td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>



</body>

</html>