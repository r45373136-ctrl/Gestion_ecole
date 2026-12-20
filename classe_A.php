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

    <form action="classe.php" method="POST" class="bg-white rounded-2xl p-6 shadow-lg w-[350px] max-w-[90%] mx-auto mt-12">

        <h2 class="text-2xl font-bold text-red-800 text-center mb-2">
            Nouvelle classe
        </h2>
        <label class="text-slate-700 font-medium">Code</label><br>
        <input type=" text" name="code" pattern="[A-Z0-9]+"
            title="Le code doit contenir uniquement des majuscules et des chiffres."
            placeholder="Ex : CL221"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Nom classe</label><br>
        <input type="text" name="nom" pattern="[a-zA-ZÀ-ÿ0-9 ]+"
            title="Le nom de la classe doit contenir uniquement des lettres, des chiffres et des espaces."
            placeholder="Ex : L1 Génie Logiciel"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Capacité</label><br>
        <input type="text" name="capacite" pattern="[0-9]+"
            title="La capacité doit contenir uniquement des chiffres."
            placeholder="Ex : 40"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Filière</label><br>
        <input type="text" name="filiere" pattern="[a-zA-ZÀ-ÿ ]+"
            title="La filière doit contenir uniquement des lettres."
            placeholder="Ex : Génie Logiciel"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Niveau</label><br>
        <input type="text" name="niveau" pattern="[a-zA-Z0-9]+"
            title="Le niveau doit contenir uniquement des lettres et des chiffres."
            placeholder="Ex : L1"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>


        <button type="submit" name="ajouter"
            class="rounded-full w-full bg-red-800 hover:bg-red-700 text-white font-semibold p-3 transition">
            Envoyer
        </button>

    </form>
</body>

</html>