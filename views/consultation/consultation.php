<?php
$title = "Consultation | Welcome";
ob_start();
?>
<div x-cloak class="animate-fade-in max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-white">Consultation juridique</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">Sélectionnez un problème pour obtenir l'article de loi et les précautions nécessaires</p>
    </div>
    
    <!-- Filtres par catégorie -->
    <div class="mb-6 flex flex-wrap gap-2">
        <button @click="selectedCategory = 'all'" class="px-4 py-2 rounded-full text-sm font-medium transition-all" :class="selectedCategory === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-indigo-100'">Tous</button>
        <template x-for="cat in categories" :key="cat">
            <button @click="selectedCategory = cat" class="px-4 py-2 rounded-full text-sm font-medium transition-all" :class="selectedCategory === cat ? 'bg-indigo-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-indigo-100'" x-text="cat"></button>
        </template>
    </div>
    
    <!-- Liste des problèmes -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        <template x-for="problem in filteredProblems" :key="problem.id">
            <div :class="selectedProblem && selectedProblem.id === problem.id ? 'bg-indigo-100 dark:bg-indigo-900/30 border-indigo-500' : 'bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-600'" class="problem-card rounded-xl shadow-md p-5 cursor-pointer border-l-4 border-indigo-500 hover:shadow-lg transition" @click="showResult(problem)">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/40 px-2 py-1 rounded-full" x-text="problem.categorie"></span>
                        <h3 class="font-bold text-lg mt-2 text-gray-800 dark:text-white" x-text="problem.probleme_titre"></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" x-text="problem.description"></p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 dark:text-gray-600 mt-1"></i>
                </div>
            </div>
        </template>
    </div>
    
    <!-- Résultat affiché -->
    <div x-show="selectedProblem" x-transition.duration.300ms class="mt-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-indigo-100 dark:border-gray-700">
            <div class="bg-indigo-50 dark:bg-indigo-900/30 px-6 py-4 border-b border-indigo-100 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <i class="fas fa-scale-balanced text-indigo-600 dark:text-indigo-400"></i>
                    <h2 class="font-bold text-xl text-gray-800 dark:text-white">Réponse juridique</h2>
                </div>
            </div>
            <div class="p-6 space-y-5">
                <div class="bg-blue-50 dark:bg-blue-900/20 p-5 rounded-xl border-l-4 border-blue-500">
                    <div class="flex items-center gap-2 mb-2"><i class="fas fa-gavel text-blue-600"></i><h3 class="font-semibold text-lg">Article applicable</h3></div>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed" x-text="selectedProblem.article_titre"></p>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed" x-text="selectedProblem.contenu"></p>
                </div>
                <div class="bg-amber-50 dark:bg-amber-900/20 p-5 rounded-xl border-l-4 border-amber-500">
                    <div class="flex items-center gap-2 mb-2"><i class="fas fa-shield-alt text-amber-600"></i><h3 class="font-semibold text-lg">Précautions nécessaires</h3></div>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed" x-text="selectedProblem.precaution"></p>
                </div>
                <div class="text-sm text-gray-400 pt-2 border-t"><i class="fas fa-info-circle"></i> Source : Code du travail - Mise à jour 2025</div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/../templete_app/main_templete.php";
?>