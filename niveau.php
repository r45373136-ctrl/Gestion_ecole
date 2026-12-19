<? session_start(); ?>
<!-- unset($_SESSION['etudiants']); -->

<?php include('dates.php') ?>
<?php include('menu.php') ?>


<? if (!isset($_SESSION['niveaux'])) {
    $_SESSION['niveaux'] = $niveaux;
} ?>

<?php
if (isset($_POST['ajouter'])) {
    $nouveauniveau = [
        "code" => $_POST['code'],
        "libelle" => $_POST['libelle']
    ];
    $_SESSION['niveaux'][] = $nouveauniveau;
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
        <a href="niveau_A.php" class="text-white font-medium">
            + Ajouter un niveau
        </a>
    </button>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8 mx-10">

            <?php foreach ($_SESSION['niveaux'] as $niveau) : ?>

                <div class="bg-white rounded-xl shadow-md p-6 border border-slate-100">

                    <div class="w-12 h-12 bg-red-100 text-red-800 rounded-lg flex items-center justify-center font-bold text-lg mb-4">
                        <?= $niveau['code'] ?>
                    </div>

                    <h2 class="text-xl font-bold text-slate-800 mb-3">
                        <?= $niveau['libelle'] ?>
                    </h2>

                </div>

            <?php endforeach; ?>

        </div>


</body>

</html>