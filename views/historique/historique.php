<?php
$title = "Abonnés | Gestion des abonnés Snel";
ob_start();
?>
<!-- Page Historique -->
<div x-cloak class="animate-fade-in max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-indigo-50 dark:bg-indigo-900/20">
            <h2 class="text-xl font-bold"><i class="fas fa-history mr-2"></i>Historique des consultations</h2>
        </div>
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            <template x-if="consultationHistory.length === 0">
                <div class="p-8 text-center text-gray-500"><i class="fas fa-inbox text-4xl mb-2"></i><p>Aucune consultation pour le moment.</p></div>
            </template>
            <template x-for="h in consultationHistory" :key="h.id">
                <div class="p-5 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs font-semibold text-indigo-600 bg-indigo-100 px-2 py-0.5 rounded-full" x-text="h.category"></span>
                            <h3 class="font-semibold mt-1" x-text="h.title"></h3>
                            <p class="text-sm text-gray-500 mt-1" x-text="h.articlePreview"></p>
                        </div>
                        <span class="text-xs text-gray-400" x-text="h.date"></span>
                    </div>
                </div>
            </template>
        </div>
        <div x-show="consultationHistory.length > 0" class="p-4 border-t text-right">
            <button @click="clearHistory" class="text-red-600 text-sm hover:underline"><i class="fas fa-trash-alt"></i> Effacer l'historique</button>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/../templete_app/main_templete.php";
?>