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

    <form action="filiere.php" method="POST" class="bg-white rounded-2xl p-6 shadow-lg w-[350px] max-w-[90%] mx-auto mt-12">

        <h2 class="text-2xl font-bold text-red-800 text-center mb-2">
            Nouvelle filière
        </h2>
        <label class="text-slate-700 font-medium">Code</label><br>
        <input type="text" name="code" pattern="[A-Z0-9]+"
            title="Le code doit contenir uniquement des lettres majuscules et des chiffres."
            placeholder="Ex : GL221"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Nom filière</label><br>
        <input type="text" name="libelle" pattern="[a-zA-ZÀ-ÿ ]+"
            title="Le nom de la filière doit contenir uniquement des lettres et des espaces."
            placeholder="Ex : Génie Logiciel"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <label class="text-slate-700 font-medium">Responsable filière</label><br>
        <input type="text" name="responsable" pattern="[a-zA-ZÀ-ÿ ]+"
            title="Le nom du responsable doit contenir uniquement des lettres et des espaces."
            placeholder="Ex : Mamadou Diop"
            class="border border-red-800 rounded-lg w-full p-2 mt-1 mb-4 outline-none focus:border-red-800"><br><br>

        <button type="submit" name="ajouter"
            class="rounded-full w-full bg-red-800 hover:bg-red-700 text-white font-semibold p-3 transition">
            Envoyer
        </button>

    </form>
</body>

</html>