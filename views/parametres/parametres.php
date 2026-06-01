<?php
$title = "Paramètres | Configuration";
ob_start();
?>

<!-- Page Paramètres -->
<div x-cloak class="animate-fade-in max-w-xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold mb-5"><i class="fas fa-sliders-h text-indigo-500"></i> Paramètres</h2>
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium mb-1">Nom complet</label>
                <input type="text" x-model="userName" class="w-full border rounded-lg p-2 dark:bg-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" x-model="userEmail" class="w-full border rounded-lg p-2 dark:bg-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nouveau mot de passe</label>
                <input type="password" placeholder="••••••••" class="w-full border rounded-lg p-2 dark:bg-gray-700">
            </div>
            <!-- Date du jour en lecture seule avec Alpine.js -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    <i class="fas fa-calendar-day mr-1 text-indigo-500"></i>Date du jour
                </label>
                <input type="text" 
                        x-model="currentDateFormatted" 
                        readonly 
                        class="w-full border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 p-2.5 rounded-lg cursor-not-allowed">
                <p class="text-xs text-gray-500 mt-1">Date automatique du système</p>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm font-medium">Thème clair/sombre</span>
                <button @click="darkMode = !darkMode" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg text-sm"><i class="fas fa-adjust"></i> Basculer</button>
            </div>
            <button @click="saveSettings" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition"><i class="fas fa-save"></i> Enregistrer</button>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/../templete_app/main_templete.php";
?>