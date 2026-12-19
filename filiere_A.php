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

    <form action="filiere.php" method="POST">
        <label class="text-slate-700 font-medium">Code</label><br>
        <input type="text" name="code"><br><br>

        <label class="text-slate-700 font-medium">Nom filière</label><br>
        <input type="text" name="libelle"><br><br>

        <label class="text-slate-700 font-medium">Responsable filière</label><br>
        <input type="text" name="responsable"><br><br>


        <button type="submit" name="ajouter"
            class="rounded-full w-full bg-sky-500 hover:bg-sky-500 text-sky-900 font-semibold p-3 transition">
            Envoyer
        </button>

    </form>
</body>

</html>