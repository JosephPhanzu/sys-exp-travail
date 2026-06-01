<?php

// use App\Facture;
// use App\Facture_conv;
$title = "Problèmes | Welcome";

// $role = $session->getRole();

ob_start();
?>
<!-- Page Problèmes -->
 <!-- Problems Management Section -->
<div x-cloak class="animate-fade-in">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white"><i class="fas fa-gavel mr-2"></i>Problèmes juridiques</h2>
        <button @click="openFaitModal('probleme')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700"><i class="fas fa-plus"></i> Nouveau problème</button>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="problem in problemsDB" :key="problem.id">
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="px-6 py-4"><span class="px-2 py-1 bg-indigo-100 dark:bg-indigo-900/50 rounded-full text-xs" x-text="problem.categorie"></span></td>
                        <td class="px-6 py-4 font-medium" x-text="problem.titre"></td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400" x-text="problem.description"></td>
                        <td class="px-6 py-4 text-right">
                            <button @click="editProblem(problem)" class="text-blue-600 mr-2"><i class="fas fa-edit"></i></button>
                            <button @click="deleteProblem(problem.id)" class="text-red-600"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . "/../templete_app/main_templete.php";
