<? session_start(); ?>
<!-- unset($_SESSION['etudiants']); -->

<?php include('dates.php') ?>
<?php include('menu.php') ?>


<? if (!isset($_SESSION['filieres'])) {
    $_SESSION['filieres'] = $filieres;
} ?>

<?php
if (isset($_POST['ajouter'])) {
    $nouveaufiliere = [
        "code" => $_POST['code'],
        "libelle" => $_POST['libelle'],
        "responsable" => $_POST['responsable']
    ];
    $_SESSION['filieres'][] = $nouveaufiliere;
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
        <a href="filiere_A.php" class="text-white font-medium">
            + Ajouter une filière
        </a>
    </button>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8 mx-10">

            <?php foreach ($_SESSION['filieres'] as $filiere) : ?>

                <div class="bg-white rounded-xl shadow-md p-6 border border-slate-100">

                    <div class="w-12 h-12 bg-red-100 text-red-800 rounded-lg flex items-center justify-center font-bold text-lg mb-4">
                        <?= $filiere['code'] ?>
                    </div>

                    <h2 class="text-xl font-bold text-slate-800 mb-3">
                        <?= $filiere['libelle'] ?>
                    </h2>

                    <p class="text-slate-500 text-sm mb-5">
                        Responsable : <?= $filiere['responsable'] ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>


</body>

</html>