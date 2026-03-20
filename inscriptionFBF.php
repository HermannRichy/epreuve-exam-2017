<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription FBF</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-black text-white min-h-screen flex items-center justify-center p-4">
    <form action="#" method="post" class="w-full max-w-sm mx-auto border border-purple-700 rounded-2xl p-8 space-y-4">
        <h1 class="font-bold text-2xl text-purple-700">Inscription annuelle pour le championnat</h1>

        <div class="flex flex-col gap-2">
            <label for="categorie">Catégorie</label>
            <select class="border border-purple-700 p-2 rounded-lg" name="categorie" id="categorie" required>
                <option value="Senior">Senior</option>
                <option value="Junior">Junior</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label for="club">Club</label>
            <select class="border border-purple-700 p-2 rounded-lg" name="club" id="club" required>
                <option value="ASPAC FC">ASPAC FC</option>
                <option value="MOGAS FC">MOGAS FC</option>
                <option value="DRAGON FC">DRAGON FC</option>
                <option value="REQUINS FC">REQUINS FC</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label for="annee">Année en cours</label>
            <input class="border border-purple-700 p-2 rounded-lg" type="text" name="annee" id="annee" placeholder="2017-2018" required>
        </div>
        <div class="flex flex-col gap-2">
            <label for="nom">Nom</label>
            <select class="border border-purple-700 p-2 rounded-lg" name="nom" id="nom" required>
                <option value="ADIMI">ADIMI</option>
                <option value="SOGLO">SOGLO</option>
                <option value="DOSSOU">ADIMI</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label for="prenom">Prénom</label>
            <input class="border border-purple-700 p-2 rounded-lg" type="text" name="prenom" id="prenom" required>
        </div>
        <div class="flex flex-col gap-2">
            <label for="datnaissance">Date de naissance</label>
            <input class="border border-purple-700 p-2 rounded-lg" type="date" name="datnaissance" id="datnaissance" required>
        </div>
        <div class="flex flex-col gap-2">
            <label for="ville">Ville</label>
            <input class="border border-purple-700 p-2 rounded-lg" type="text" name="ville" id="ville" required>
        </div>
        <div class="flex flex-col gap-2">
            <label for="sexe">Sexe</label>
            <input class="border border-purple-700 p-2 rounded-lg" type="text" name="sexe" id="sexe" required>
        </div>
        <div class="flex items-center gap-4">
            <button type="reset" class="px-8 py-2 bg-red-700 text-white rounded-xl">Effacer</button>
            <button type="submit" class="px-8 py-2 bg-purple-700 text-white rounded-xl">Enregistrer</button>
        </div>
    </form>
</body>
</html>