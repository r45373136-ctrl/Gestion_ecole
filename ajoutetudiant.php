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
    <form action="index.php" method="POST" class="bg-white rounded-2xl p-6 shadow-lg w-[350px] max-w-[90%] mx-auto mt-12">

        <h2 class="text-2xl font-bold text-red-800 text-center mb-2">
            Nouveau étudiant
        </h2>
        <label class="text-slate-700 font-medium">Nom</label><br>
        <input type="text" name="nom" pattern="[a-zA-ZÀ-ÿ ]+"
            title="Le nom doit contenir uniquement des lettres et des espaces."
            placeholder="Ex : Ndiaye"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Prénom</label><br>
        <input type="text" name="prenom" pattern="[a-zA-ZÀ-ÿ ]+"
            title="Le prénom doit contenir uniquement des lettres et des espaces."
            placeholder="Ex : Rokhaya"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Email</label><br>
        <input type="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
            title="Veuillez saisir une adresse email valide."
            placeholder="Ex : exemple@gmail.com"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Filières</label><br>
        <select name="filiere" class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-6 outline-none focus:border-red-800">
            <?php foreach ($filieres as $filiere) : ?>
                <option value="<?= $filiere['libelle'] ?>">
                    <?= $filiere['libelle'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="text-slate-700 font-medium">Niveaux</label><br>
        <select name="niveau" class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-6 outline-none focus:border-red-800">
            <?php foreach ($niveaux as $niveau) : ?>
                <option value="<?= $niveau['libelle'] ?>">
                    <?= $niveau['libelle'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="text-slate-700 font-medium">Classes</label><br>
        <select name="classe" class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-6 outline-none focus:border-red-800">
            <?php foreach ($classes as $classe) : ?>
                <option value="<?= $classe['nom'] ?>">
                    <?= $classe['nom'] ?>
                </option>
            <?php endforeach; ?>
        </select>



        <button type="submit" name="ajouter"
            class="rounded-full w-full bg-red-800 hover:bg-red-700 text-white font-semibold p-3 transition">
            Envoyer
        </button>

    </form>
</body>

</html>