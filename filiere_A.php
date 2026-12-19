<? session_start(); ?>

<?php include('dates.php') ?>

<?
$erreurs = [];

$code = "";
$libelle = "";
$responsable = "";

if (isset($_POST['ajouter'])) {

    $code = trim($_POST['code']);
    $libelle = trim($_POST['libelle']);
    $responsable = trim($_POST['responsable']);

    // Vérification des champs vides avec empty()
    if (empty($code)) {
        $erreurs['code'] = "Le code est obligatoire.";
    }

    if (empty($libelle)) {
        $erreurs['libelle'] = "Le nom de la filière est obligatoire.";
    }

    if (empty($responsable)) {
        $erreurs['responsable'] = "Le responsable est obligatoire.";
    }

    if (empty($erreurs)) {

        if (!isset($_SESSION['filieres'])) {
            $_SESSION['filieres'] = $filieres;
        }

        $nouveaufiliere = [
            "code" => $code,
            "libelle" => $libelle,
            "responsable" => $responsable
        ];

        $_SESSION['filieres'][] = $nouveaufiliere;

        
    }
}

?>
<?php include('menu.php') ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-pink-50">

    <form action="filiere.php" method="POST" class="bg-white rounded-2xl p-6 shadow-lg w-[350px] max-w-[90%] mx-auto mt-12">

        <h2 class="text-2xl font-bold text-red-800 text-center mb-2">
            Nouvelle filière
        </h2>

        <?php if (isset($erreurs['formulaire'])) : ?>
            <p class="text-red-600 text-sm text-center mb-4">
                <?= $erreurs['formulaire'] ?>
            </p>
        <?php endif; ?>

        <label class="text-slate-700 font-medium">Code</label><br>
        <input type="text" name="code" value="<?= htmlspecialchars($code) ?>"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br>
        <?php if (isset($erreurs['code'])) : ?>
            <p class="text-red-600 text-sm">
                <?= $erreurs['code'] ?>
            </p>
        <?php endif; ?>
        <br>

        <label class="text-slate-700 font-medium">Nom filière</label><br>
        <input type="text" name="libelle" value="<?= htmlspecialchars($libelle) ?>"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br>

        <?php if (isset($erreurs['libelle'])) : ?>
            <p class="text-red-600 text-sm">
                <?= $erreurs['libelle'] ?>
            </p>
        <?php endif; ?>

        <br>

        <label class="text-slate-700 font-medium">Responsable filière</label><br>
        <input type="text" name="responsable" value="<?= htmlspecialchars($responsable) ?>"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br>

        <?php if (isset($erreurs['responsable'])) : ?>
            <p class="text-red-600 text-sm">
                <?= $erreurs['responsable'] ?>
            </p>
        <?php endif; ?>

        <br>


        <button type="submit" name="ajouter"
            class="rounded-full w-full bg-red-800 hover:bg-red-700 text-white font-semibold p-3 transition">
            Envoyer
        </button>

    </form>
</body>

</html>