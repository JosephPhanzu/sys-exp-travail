<?php
$title = "Abonnés | Gestion des abonnés Snel";
ob_start();
?>
<!-- Rules Management Section -->
<div x-cloak class="animate-fade-in">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold"><i class="fas fa-link mr-2"></i>Règles de liaison (Problème → Article + Précaution)</h2>
        <button @click="openRuleModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg"><i class="fas fa-plus"></i> Nouvelle règle</button>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden mb-8">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left">Problème</th>
                    <th class="px-6 py-3 text-left">Article associé</th>
                    <th class="px-6 py-3 text-left">Précaution associée</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="rule in rulesDB" :key="rule.id">
                    <tr class="border-b">
                        <td class="px-6 py-4 font-medium" x-text="rule.probleme_titre"></td>
                        <td class="px-6 py-4" x-text="rule.article_titre"></td>
                        <td class="px-6 py-4 text-sm" x-text="rule.precaution"></td>
                        <td class="px-6 py-4 text-right">
                            <button @click="deleteRule(rule.problemId)" class="text-red-600"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <!-- Gestion des articles et précautions -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4"><i class="fas fa-database"></i> Gestion des articles et précautions</h3>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold mb-2">Articles de loi</h4>
                <div class="space-y-2 max-h-60 overflow-y-auto">
                    <template x-for="article in articlesDB" :key="article.id">
                        <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-700 rounded">
                            <span><b x-text="article.titre"></b><br><span class="text-xs" x-text="article.contenu.substring(0,60)"></span></span>
                            <button @click="quickAddToRule(article)" class="text-green-600"><i class="fas fa-plus-circle"></i></button>
                        </div>
                    </template>
                </div>
                <button @click="openFaitModal('article')" class="mt-3 text-indigo-600 text-sm"><i class="fas fa-plus-circle"></i> Ajouter un article</button>
            </div>
            <div>
                <h4 class="font-semibold mb-2">Précautions légales</h4>
                <div class="space-y-2 max-h-60 overflow-y-auto">
                    <template x-for="prec in precautionsDB" :key="prec.id">
                        <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-700 rounded">
                            <span>⚠️ <span x-text="prec.precaution.substring(0,70)+'...'"></span></span>
                            <button @click="quickAddPrecautionToRule(prec)" class="text-blue-600"><i class="fas fa-plus-circle"></i></button>
                        </div>
                    </template>
                </div>
                <button @click="openFaitModal('precaution')" class="mt-3 text-indigo-600 text-sm"><i class="fas fa-plus-circle"></i> Ajouter une précaution</button>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . "/../templete_app/main_templete.php";
?>