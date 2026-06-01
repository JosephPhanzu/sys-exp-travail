<?php
$title = "Tableau de bord | MediFlow";
ob_start();
?>

    <!-- Dashboard Section -->
    <div x-cloak class="animate-fade-in">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 card-hover">
                <div class="flex justify-between">
                    <div><p class="text-gray-500 text-sm">Problèmes</p><p class="text-3xl font-bold" x-text="problemsDB.length"></p></div>
                    <i class="fas fa-gavel text-indigo-400 text-3xl"></i>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 card-hover">
                <div><p class="text-gray-500 text-sm">Articles de loi</p><p class="text-3xl font-bold" x-text="articlesDB.length"></p></div>
                <i class="fas fa-book text-blue-500 text-3xl"></i>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 card-hover">
                <div><p class="text-gray-500 text-sm">Précautions</p><p class="text-3xl font-bold" x-text="precautionsDB.length"></p></div>
                <i class="fas fa-shield-alt text-green-500 text-3xl"></i>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 card-hover">
                <div><p class="text-gray-500 text-sm">Règles actives</p><p class="text-3xl font-bold" x-text="rulesDB.length"></p></div>
                <i class="fas fa-link text-purple-500 text-3xl"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-3">📊 Aperçu du système expert</h3>
            <p class="text-gray-600 dark:text-gray-300">Bienvenue dans l'interface d'administration. Gérez les problèmes juridiques, les articles, les précautions et établissez des règles de correspondance.</p>
            <div class="mt-4 flex gap-3">
                <button @click="window.location.href = '/problems'" class="bg-indigo-600 text-white px-4 py-2 rounded-lg"><i class="fas fa-plus"></i> Gérer les problèmes</button>
                <button @click="window.location.href = '/regles'" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg"><i class="fas fa-link"></i> Configurer les règles</button>
            </div>
        </div>
    </div>

<?php
$content = ob_get_clean();
require __DIR__ . "/../templete_app/main_templete.php";
?>