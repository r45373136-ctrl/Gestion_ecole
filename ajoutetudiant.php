<? session_start(); ?>

<?php include('dates.php') ?>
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
    <form action="index.php" method="POST">
        <label class="text-slate-700 font-medium">Nom</label><br>
        <input type="text" name="nom"><br><br>

        <label class="text-slate-700 font-medium">Prénom</label><br>
        <input type="text" name="prenom"><br><br>

        <label class="text-slate-700 font-medium">Email</label><br>
        <input type="email" name="email"><br><br>

        <label class="text-slate-700 font-medium">Filières</label><br>
        <select name="id_categorie" class="border border-sky-200 rounded-lg w-full p-2 mt-1 mb-6 outline-none focus:border-sky-400">
            <?php foreach ($filieres as $filiere) : ?>
                <option value="<?= $filiere['code'] ?>">
                    <?= $filiere['libelle'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="text-slate-700 font-medium">Niveaux</label><br>
        <select name="id_categorie" class="border border-sky-200 rounded-lg w-full p-2 mt-1 mb-6 outline-none focus:border-sky-400">
            <?php foreach ($niveaux as $niveau) : ?>
                <option value="<?= $niveau['code'] ?>">
                    <?= $niveau['libelle'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="text-slate-700 font-medium">Classes</label><br>
        <select name="id_categorie" class="border border-sky-200 rounded-lg w-full p-2 mt-1 mb-6 outline-none focus:border-sky-400">
            <?php foreach ($classes as $classe) : ?>
                <option value="<?= $classe['code'] ?>">
                    <?= $classe['nom'] ?>
                </option>
            <?php endforeach; ?>
        </select>



        <button type="submit" name="ajouter"
            class="rounded-full w-full bg-sky-500 hover:bg-sky-500 text-sky-900 font-semibold p-3 transition">
            Envoyer
        </button>

    </form>
</body>

</html>