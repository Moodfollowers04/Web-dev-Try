<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil | Mon Campus</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen font-sans">
  <header class="bg-white shadow-lg">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
      <div class="logo">
        <img src="logo.png" alt="Logo Mon Campus" class="h-12 w-auto">
      </div>
      <nav>
        <ul class="flex space-x-6">
          <li><a href="https://studia.universita.corsica/" class="text-gray-700 hover:text-blue-600 transition duration-300 font-medium">Accueil</a></li>
          <li><a href="https://auth.univ-corse.fr/cas/login?id_site=1&locale=fr&service=https://studia.universita.corsica/plugins/auth/auth_cas/auth_cas.php" class="text-gray-700 hover:text-blue-600 transition duration-300 font-medium">Connexion</a></li>
          <li><a href="index.html" class="text-gray-700 hover:text-blue-600 transition duration-300 font-medium">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="flex-grow">
    <section class="welcome bg-white rounded-lg shadow-xl mx-auto mt-12 p-8 max-w-2xl text-center">
      <h2 class="text-4xl font-bold text-gray-800 mb-4">Bienvenue Emmanuel !</h2>
      <p class="text-lg text-gray-600 leading-relaxed">Vous êtes connecté à votre espace personnel. Explorez vos cours, vos ressources et bien plus encore.</p>
      <div class="mt-6">
        <a href="index.html" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-full transition duration-300 shadow-md">Accéder à l'espace personnel</a>
      </div>
    </section>
  </main>

  <footer class="bg-gray-800 text-white py-6 mt-12">
    <div class="container mx-auto px-4 text-center">
      <p>&copy; 2025 Mon Campus. Tous droits réservés.</p>
    </div>
  </footer>
</body>
</html>
