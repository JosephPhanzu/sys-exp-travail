<?php

  use App\Permission;

  $permission = new Permission();
  if (!$session->isConnected() ) {
    $session->logout();
    header('Location: /login');
  }

  $noms = $session->getNom();
  // $prenom = $session->getPrenom();
 $nom = explode(' ', $noms)[0] ?? $noms; // Prend le prénom si disponible, sinon le nom complet
 $prenom = explode(' ', $noms)[1] ?? ''; // Prend le nom de famille si disponible, sinon une chaîne vide
  
  $role = $session->getRole();


  $currentPage = trim($_SERVER['REQUEST_URI'], '/');

    $currentPage = parse_url($currentPage, PHP_URL_PATH);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= $title ?? 'Système Expert - Droit du Travail | Alpine.js' ?></title>
    <!-- Tailwind CSS + Font Awesome + Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- CDN axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#1e3a8a',
                        secondary: '#4f46e5',
                        accent: '#6366f1',
                        danger: '#dc2626',
                        success: '#10b981',
                        warning: '#f59e0b',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.3s ease-out',
                        'slide-up': 'slideUp 0.2s ease-out',
                        'pulse-slow': 'pulse 2s infinite',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        slideUp: { '0%': { transform: 'translateY(10px)', opacity: '0' }, '100%': { transform: 'translateY(0)', opacity: '1' } },
                    }
                }
            }
        }
    </script>
    <style>
        body { 
            transition: background-color 0.3s; 
        }
        .sidebar-mobile { transition: transform 0.2s ease; }
        @media (max-width: 768px) {
            .sidebar-mobile { transform: translateX(-100%); position: fixed; z-index: 50; }
            .sidebar-mobile.open { transform: translateX(0); }
        }
        .problem-card { transition: all 0.2s; }
        .problem-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
        .modal-transition { transition: opacity 0.2s, transform 0.2s; }
        .toast-notification { animation: slideUp 0.3s ease-out; }
        .sidebar-item.active {
            background-color: #4f46e5;
            color: white;
        }
        .dark .sidebar-item.active {
            background-color: #6366f1;
        }
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 10px; }
        .dark ::-webkit-scrollbar-track { background: #1f2937; }
        .dark ::-webkit-scrollbar-thumb { background: #4f46e5; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 font-sans antialiased" x-data="mainApp()" x-init="init()" :class="{ 'dark': darkMode }">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar-mobile w-64 bg-white dark:bg-gray-800 shadow-xl flex-shrink-0 transition-all duration-300 border-r border-gray-200 dark:border-gray-700 flex flex-col h-full overflow-y-auto" :class="{ 'open': mobileMenuOpen }">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex items-center gap-3">
                <i class="fas fa-gavel text-primary text-2xl"></i>
                <span class="font-bold text-xl text-gray-800 dark:text-white">Lex<span class="text-secondary">Expert</span></span>
            </div>
            <nav class="flex-1 py-6 px-4 space-y-1">
                <template x-if="userData.role === 'admin'">
                    <div>
                        <a href="/dashboard" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition" :class="currentSection === 'dashboard' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700'">
                            <i class="fas fa-tachometer-alt w-5"></i> <span>Tableau de bord</span>
                        </a>
                        <a href="/problems" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition" :class="currentSection === 'problems' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700'">
                            <i class="fas fa-gavel w-5"></i> <span>Gestion des problèmes</span>
                        </a>
                        <a href="/regles" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition" :class="currentSection === 'regles' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700'">
                            <i class="fas fa-link w-5"></i> <span>Règles & Liaisons</span>
                        </a>
                    </div>
                </template>
                
                <a href="/consultation" class="flex items-center gap-3 px-4 py-3 rounded-lg transition" :class="currentSection === 'consultation' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700'">
                    <i class="fas fa-gavel w-5"></i> <span>Consultation juridique</span>
                </a>
                <a href="/historique" class="flex items-center gap-3 px-4 py-3 rounded-lg transition" :class="currentSection === 'historique' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700' : 'text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700'">
                    <i class="fas fa-history w-5"></i> <span>Historique</span>
                </a>
                <a href="/parametres" class="flex items-center gap-3 px-4 py-3 rounded-lg transition" :class="currentSection === 'parametres' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700' : 'text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700'">
                    <i class="fas fa-cog w-5"></i> <span>Paramètres</span>
                </a>
                <hr class="my-4 border-gray-200 dark:border-gray-700">
                <a href="#" @click.prevent="logout" class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Déconnexion</span>
                </a>
            </nav>
            <div class="p-4 border-t border-gray-200 dark:border-gray-700 text-xs text-gray-500 text-center">
                <i class="fas fa-shield-alt"></i> Base juridique officielle
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- TOP NAVBAR -->
            <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 py-3 px-6 flex flex-wrap items-center justify-between gap-3">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-gray-600 dark:text-gray-300 text-xl"><i class="fas fa-bars"></i></button>
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" x-model="searchQuery" @input="filterProblems" placeholder="Rechercher un problème juridique..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>
                <div class="flex items-center gap-5">
                    <button @click="darkMode = !darkMode" class="text-gray-600 dark:text-gray-300 text-xl">
                        <i class="fas fa-moon" x-show="!darkMode"></i>
                        <i class="fas fa-sun" x-show="darkMode"></i>
                    </button>
                    <div class="flex items-center gap-2 cursor-pointer group relative">
                        <div class="w-9 h-9 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-700"><i class="fas fa-user"></i></div>
                        <span class="text-sm font-medium hidden sm:inline dark:text-white" x-text="userData.nom+' '+userData.prenom"></span>
                        <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                        <div class="absolute right-0 top-10 w-48 bg-white dark:bg-gray-800 shadow-lg rounded-lg hidden group-hover:block z-20 border">
                            <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">Mon profil</a>
                            <a href="#" @click.prevent="currentPage = 'parametres'" class="block px-4 py-2 text-sm hover:bg-gray-100">Paramètres</a>
                            <hr class="my-1"><a href="#" @click.prevent="logout" class="block px-4 py-2 text-sm text-red-600">Déconnexion</a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- DYNAMIC PAGE CONTENT -->
            <main class="flex-1 overflow-y-auto p-6">
                <?= $content ?? '' ?>
            </main>
        </div>
    </div>

    <!-- Modal pour les problèmes -->
    <div x-show="faitModalOpen" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" >
        <form @submit.prevent="saveData" class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md" @click.outside="faitModalOpen = false">
            <h3 class="text-xl font-bold mb-4" x-text="modalTitre"></h3>
            <!-- <div> -->
                <template x-if="modalType === 'probleme'">
                    <div>
                        <input type="text" x-model="problemForm.categorie" placeholder="Catégorie" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700">
                        <input type="text" x-model="problemForm.titre" placeholder="Titre" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700">
                        <textarea x-model="problemForm.description" placeholder="Description" rows="3" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700"></textarea>
                    </div>
                </template>
                <template x-if="modalType === 'article'">
                    <div>
                        <input type="text" x-model="articleForm.titre" placeholder="Titre de l'article" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700">
                        <textarea x-model="articleForm.contenu" placeholder="Contenu de l'article" rows="4" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700"></textarea>
                    </div>
                </template>
                <template x-if="modalType === 'precaution'">
                    <div>
                        <select x-model="precautionForm.code_article" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700">
                            <option value="">Sélectionner un article</option>
                            <template x-for="a in articlesDB" :key="a.id">
                                <option :value="a.code" x-text="a.titre"></option>
                            </template>
                        </select>
                        <textarea x-model="precautionForm.text" placeholder="Texte de la précaution" rows="4" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700"></textarea>
                    </div>
                </template>
            <!-- </div> -->
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" @click="faitModalOpen = false "class="px-4 py-2 bg-gray-300 rounded-lg">Annuler</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Enregistrer</button>
            </div>

        </form>
    </div>

    <!-- Modal pour les règles -->
    <div x-show="ruleModalOpen" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md" @click.outside="ruleModalOpen = false">
            <h3 class="text-xl font-bold mb-4">Créer une liaison</h3>
            <select x-model="newRule.problemId" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700">
                <option value="">Sélectionner un problème</option>
                <template x-for="p in problemsDB" :key="p.id">
                    <option :value="p.code" x-text="p.titre"></option>
                </template>
            </select>
            <select x-model="newRule.articleId" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700">
                <option value="">Sélectionner un article</option>
                <template x-for="a in articlesDB" :key="a.id">
                    <option :value="a.code" x-text="a.titre"></option>
                </template>
            </select>
            <!-- <select x-model="newRule.precautionId" class="w-full border rounded-lg p-2 mb-3 dark:bg-gray-700">
                <option value="">Sélectionner une précaution</option>
                <template x-for="p in precautionsDB" :key="p.id">
                    <option :value="p.code" x-text="p.precaution.substring(0,50)"></option>
                </template>
            </select> -->
            <div class="flex justify-end gap-2">
                <button @click="ruleModalOpen = false" class="px-4 py-2 bg-gray-300 rounded-lg">Annuler</button>
                <button @click="saveRule" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Enregistrer</button>
            </div>
        </div>
    </div>

    <script>

        function mainApp() {
            return {
                ...adminApp(),
                ...app(),
                init() {
                    this.getProblemsFromServer();
                    this.getArticlesFromServer();
                    this.getPrecautionsFromServer();
                    this.getRulesFromServer();
                }
            };
        }

        function adminApp() {
            return {
                // État
                darkMode: localStorage.getItem('darkModeAdmin') === 'true',
                currentSection: '<?= $currentPage ?>',
                mobileMenuOpen: false,
                
                userData: {
                    nom: '<?= $nom ?>',
                    prenom: '<?= $prenom ?>',
                    role: '<?= $role ?>'
                },


                // Get Datas from server by axios
                getProblemsFromServer() {
                    const res = axios.get('/get_problemes')
                    .then(res => {
                        console.log(res.data.message);
                        if (res.data.status === 'success') {
                            this.problemsDB = res.data.data;
                        } else {
                            console.log(res.data.message);
                        }
                    })
                    .catch(error => {
                        console.error(error);
                    });
                },
                getArticlesFromServer() {
                    const res = axios.get('/get_articles')
                    .then(res => {
                        console.log(res.data.message);
                        if (res.data.status === 'success') {
                            this.articlesDB = res.data.data;
                        } else {
                            console.log(res.data.message);
                        }
                    })
                    .catch(error => {
                        console.error(error);
                    });
                },
                getPrecautionsFromServer() {
                    const res = axios.get('/get_precautions')
                        .then(res => {
                            if (res.data.status === 'success') {
                                this.precautionsDB = res.data.data;
                            } else {
                                console.log(res.data.message);
                            }
                        })
                        .catch(error => {
                            console.error(error);
                        });
                },
                getRulesFromServer() {
                    const res = axios.get('/get_regles')
                        .then(res => {
                            console.log(res.data.message);
                            if (res.data.status === 'success') {
                                this.rulesDB = res.data.data;
                            } else {
                                console.log(res.data.message);
                            }
                        })
                        .catch(error => {
                            console.error(error);
                        });
                },
                
                // Données
                problemsDB: [
                    { id: 1, category: "Licenciement", title: "Licenciement abusif", description: "Licenciement sans cause réelle et sérieuse" },
                    { id: 2, category: "Congés", title: "Refus de congés payés", description: "L'employeur refuse vos congés sans motif" },
                    { id: 3, category: "Salaire", title: "Heures supplémentaires non payées", description: "Non-paiement des heures sup" },
                    { id: 4, category: "Contrat", title: "CDI vs CDD abusif", description: "Requalification possible" }
                ],
                
                articlesDB: [
                    { id: 101, title: "Article L1235-3", content: "Indemnité pour licenciement sans cause réelle et sérieuse : minimum 6 mois de salaire." },
                    { id: 102, title: "Article L3141-3", content: "Droit à congés payés : 2,5 jours ouvrables par mois." },
                    { id: 103, title: "Article L3121-28", content: "Majoration heures supplémentaires : 25% puis 50%." },
                    { id: 104, title: "Article L1242-1", content: "CDD ne peut pourvoir un emploi permanent." }
                ],
                
                precautionsDB: [
                    { id: 201, text: "Rassemblez toutes les preuves écrites (lettre, emails)." },
                    { id: 202, text: "Saisissez le Conseil de Prud'hommes dans les 12 mois." },
                    { id: 203, text: "Conservez un décompte précis des heures effectuées." },
                    { id: 204, text: "Demandez la requalification en CDI devant les prud'hommes." }
                ],
                
                rulesDB: [
                    { problemId: 1, articleId: 101, precautionId: 201 },
                    { problemId: 2, articleId: 102, precautionId: 202 },
                    { problemId: 3, articleId: 103, precautionId: 203 },
                    { problemId: 4, articleId: 104, precautionId: 204 }
                ],
                
                // Modals state
                faitModalOpen: false,
                ruleModalOpen: false,
                editingProblem: null,
                modalType: '', modalTitre: '',

                
                // Formulaires
                problemForm: { categorie: '', titre: '', description: '' },
                articleForm: { titre: '', contenu: '' },
                precautionForm: { text: '', code_article: '' },
                newRule: { problemId: '', articleId: '' },
                
                // Computed
                get pageTitle() {
                    const titles = { dashboard: "Tableau de bord administrateur", problems: "Gestion des problèmes", rules: "Règles & Liaisons" };
                    return titles[this.currentSection] || "Administration";
                },
                
                // Helpers
                getProblemTitle(id) {
                    const p = this.problemsDB.find(p => p.id === id);
                    return p ? p.titre : "?";
                },
                
                getArticleTitle(id) {
                    const a = this.articlesDB.find(a => a.id === id);
                    return a ? a.titre : "?";
                },
                
                getPrecautionText(id) {
                    const p = this.precautionsDB.find(p => p.id === id);
                    return p ? p.precaution : "?";
                },
                
                showToast(message, type = "success") {
                    const toast = document.createElement('div');
                    toast.className = `fixed bottom-6 right-6 z-50 px-5 py-3 rounded-lg shadow-lg text-white ${type === 'success' ? 'bg-green-600' : 'bg-red-600'} toast-notification flex items-center gap-2`;
                    toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i> ${message}`;
                    document.body.appendChild(toast);
                    setTimeout(() => toast.remove(), 3000);
                },
                
                // Dark mode
                toggleDarkMode() {
                    this.darkMode = !this.darkMode;
                    localStorage.setItem('darkModeAdmin', this.darkMode);
                },
                
                // Problem CRUD
                openFaitModal(type, data = null) {
                    this.modalType = type;
                    if(type === 'probleme') {
                        this.modalTitre = data ? "Modifier le problème" : "Ajouter un problème";
                        if (data) {
                            this.editingProblem = data;
                            this.problemForm = { ...data };
                        } else {
                            this.editingProblem = null;
                            this.problemForm = { categorie: '', titre: '', description: '' };
                        }
                    } else if (type === 'article') {
                        this.modalTitre = data ? "Modifier l'article" : "Ajouter un article";
                        this.articleForm = { titre: '', contenu: '' };
                    } else if (type === 'precaution') {
                        this.modalTitre = data ? "Modifier la précaution" : "Ajouter une précaution";
                        this.precautionForm = { text: '', code_article: '' };
                    }
                    // if (fait) {
                    //     this.editingFait = fait;
                    //     this.faitForm = { ...fait };
                    // } else {
                    //     this.editingFait = null;
                    //     this.faitForm = { category: '', title: '', description: '' };
                    // }
                    this.faitModalOpen = true;
                },
                
                editProblem(problem) {
                    this.openFaitModal('probleme', problem);
                },
                
                saveData() {

                    let formData = new FormData();

                    if (this.modalType === 'probleme') {
                        if (!this.problemForm.categorie || !this.problemForm.titre || !this.problemForm.description) {
                            this.showToast("Tous les champs requis", "error");
                            return;
                        }
                        formData.append('categorie', this.problemForm.categorie);
                        formData.append('titre', this.problemForm.titre);
                        formData.append('description', this.problemForm.description);
                        
                        if (this.editingProblem) {
                            const index = this.problemsDB.findIndex(p => p.id === this.editingProblem.id);
                            if (index !== -1) {
                                this.problemsDB[index] = { ...this.problemsDB[index], ...this.problemForm };
                                this.showToast("Problème modifié");
                            }
                        } else {
                            // Ajout d'un nouveau problème dans la "base de données" via axios
                        
                            const res = axios.post('/add_probleme', formData)
                                .then(res => {
                                    if (res.data.status === 'success') {                                    
                                        this.showToast("Problème ajouté avec succès");
                                        this.getProblemsFromServer();
                                        // reinitialiser le formulaire
                                        this.problemForm.categorie = '';
                                        this.problemForm.titre = '';
                                        this.problemForm.description = '';
                                    } else {
                                        this.showToast(res.data.message || "Erreur lors de l'ajout", "error");
                                        console.log(res.data.message);
                                    }
                                })
                                .catch(error => {
                                    console.error(error);
                                    this.showToast("Erreur serveur", "error");
                                });
                        }
                    }else if (this.modalType === 'article') {
                        if (!this.articleForm.titre || !this.articleForm.contenu) {
                            this.showToast("Tous les champs requis", "error");
                            return;
                        }
                        // Logique d'ajout/modification d'article
                        formData.append('titre', this.articleForm.titre);
                        formData.append('contenu', this.articleForm.contenu);

                        if (this.editingArticle) {
                            const index = this.articlesDB.findIndex(a => a.id === this.editingArticle.id);
                            if (index !== -1) {
                                this.articlesDB[index] = { ...this.articlesDB[index], ...this.articleForm };
                                this.showToast("Article modifié");
                            }
                        } else {
                            // Ajout d'un nouveau article dans la "base de données" via axios
                        
                            const res = axios.post('/add_article', formData)
                                .then(res => {
                                    if (res.data.status === 'success') {                                    
                                        this.showToast("Article ajouté avec succès");
                                        this.getArticlesFromServer();
                                        this.articleForm.titre = '';
                                        this.articleForm.contenu = '';
                                    } else {
                                        this.showToast(res.data.message || "Erreur lors de l'ajout", "error");
                                        console.log(res.data.message);
                                    }
                                })
                                .catch(error => {
                                    console.error(error);
                                    this.showToast("Erreur serveur", "error");
                                });
                        }

                    } else if (this.modalType === 'precaution') {
                        if (!this.precautionForm.text) {
                            this.showToast("Le champ texte est requis", "error");
                            return;
                        }
                        // Logique d'ajout/modification de précaution
                        formData.append('text', this.precautionForm.text);
                        formData.append('code_article', this.precautionForm.code_article);

                        if (this.editingPrecaution) {
                            const index = this.precautionsDB.findIndex(p => p.id === this.editingPrecaution.id);
                            if (index !== -1) {
                                this.precautionsDB[index] = { ...this.precautionsDB[index], ...this.precautionForm };
                                this.showToast("Précaution modifiée");
                            }
                        } else {
                            // Ajout d'un nouveau article dans la "base de données" via axios
                        
                            const res = axios.post('/add_precaution', formData)
                                .then(res => {
                                    if (res.data.status === 'success') {                                    
                                        this.showToast("Précaution ajoutée avec succès");
                                        this.getPrecautionsFromServer();
                                        // reinitialiser le formulaire
                                        this.precautionForm.text = '';
                                        this.precautionForm.code_article = '';
                                    } else {
                                        this.showToast(res.data.message || "Erreur lors de l'ajout", "error");
                                        console.log(res.data.message);
                                    }
                                })
                                .catch(error => {
                                    console.error(error);
                                    this.showToast("Erreur serveur", "error");
                                });
                        }
                    }
                
                },
                
                deleteProblem(id) {
                    if (confirm("Supprimer ce problème ?")) {
                        this.problemsDB = this.problemsDB.filter(p => p.id !== id);
                        this.rulesDB = this.rulesDB.filter(r => r.problemId !== id);
                        this.showToast("Problème supprimé");
                    }
                },
                
                // Rule CRUD
                openRuleModal() {
                    this.newRule = { problemId: '', articleId: '' };
                    this.ruleModalOpen = true;
                },
                
                saveRule() {
                    if (!this.newRule.problemId || !this.newRule.articleId) {
                        this.showToast("Veuillez sélectionner tous les champs", "error");
                        return;
                    }
                    
                    let formData = new FormData();
                    formData.append('code_probleme', this.newRule.problemId);
                    formData.append('code_article', this.newRule.articleId);
                    // formData.append('code_precaution', this.newRule.precautionId);

                    const res = axios.post('/add_regle', formData)
                        .then(res => {
                            if (res.data.status === 'success') {                                    
                                this.showToast("Règle ajoutée avec succès");
                                this.getRulesFromServer();
                                // reinitialiser le formulaire
                                this.precautionForm.text = '';
                                this.precautionForm.code_article = '';
                            } else {
                                this.showToast(res.data.message || "Erreur lors de l'ajout", "error");
                                console.log(res.data.message);
                            }
                        })
                        .catch(error => {
                            console.error(error);
                            this.showToast("Erreur serveur", "error");
                        });
                },
                
                deleteRule(problemId) {
                    if (confirm("Supprimer cette liaison ?")) {
                        this.rulesDB = this.rulesDB.filter(r => r.problemId !== problemId);
                        this.showToast("Liaison supprimée");
                    }
                },
                
                // Gestion rapide articles et précautions
                quickAddToRule(article) {
                    this.newRule.articleId = article.id;
                    this.showToast(`Article "${article.title}" sélectionné pour la règle`);
                },
                
                quickAddPrecautionToRule(precaution) {
                    this.newRule.precautionId = precaution.id;
                    this.showToast(`Précaution sélectionnée pour la règle`);
                },
                
                addNewArticle() {
                    const title = prompt("Titre de l'article (ex: Article L1234-1)");
                    const content = prompt("Contenu de l'article");
                    if (title && content) {
                        const newId = Math.max(...this.articlesDB.map(a => a.id), 100) + 1;
                        this.articlesDB.push({ id: newId, title, content });
                        this.showToast("Article ajouté");
                    }
                },
                
                addNewPrecaution() {
                    const text = prompt("Texte de la précaution:");
                    if (text) {
                        const newId = Math.max(...this.precautionsDB.map(p => p.id), 200) + 1;
                        this.precautionsDB.push({ id: newId, text });
                        this.showToast("Précaution ajoutée");
                    }
                },
                selectedCategory: 'all',
                selectedProblem: null,
                // Historique
                consultationHistory: [],
                searchQuery: '',
                selectedCategory: 'all',
                // Date du jour (format français)
                currentDate: new Date(),
                currentDateFormatted: '',
                
                // Avoir un tableau de categories pour les problèmes sans doublons
                categories() {
                    return [...new Set(this.rulesDB.map(p => p.categorie))];
                },

                filteredProblems() {
                    let filtered = this.rulesDB;
                    if (this.selectedCategory !== 'all') {
                        filtered = filtered.filter(p => p.categorie === this.selectedCategory);
                    }
                    if (this.searchQuery.trim()) {
                        const query = this.searchQuery.toLowerCase();
                        filtered = filtered.filter(p => p.probleme_titre.toLowerCase().includes(query) || p.categorie.toLowerCase().includes(query));
                    }
                    return filtered;
                },

                showResult(problem) {
                    this.selectedProblem = problem;
                    // Sauvegarder dans historique dans la bdd via axios

                    // const historyEntry = {
                    //     id: Date.now(),
                    //     titre: problem.probleme_titre,
                    //     category: problem.categorie,
                    //     date: this.currentDateFormatted,
                    //     articlePreview: problem.article_titre.substring(0, 80) + "..."
                    // };
                    // this.consultationHistory.unshift(historyEntry);
                    // if (this.consultationHistory.length > 20) this.consultationHistory.pop();
                    // localStorage.setItem('consultationHistory', JSON.stringify(this.consultationHistory));
                    
                    // Scroll vers le résultat
                    setTimeout(() => {
                        document.querySelector('.result-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                },

                logout() {
                    if (confirm("Êtes-vous sûr de vouloir vous déconnecter ?")) {
                        window.location.href = "/deconnexion";
                    }
                },

                
                // Initialisation
                init() {
                    
                    // Watcher pour persister les données
                    this.$watch('problemsDB', val => localStorage.setItem('problemsDB', JSON.stringify(val)));
                    this.$watch('articlesDB', val => localStorage.setItem('articlesDB', JSON.stringify(val)));
                    this.$watch('precautionsDB', val => localStorage.setItem('precautionsDB', JSON.stringify(val)));
                    this.$watch('rulesDB', val => localStorage.setItem('rulesDB', JSON.stringify(val)));
                }
            };
        }

        function app() {
            return {
                
                updateDate() {
                    const today = new Date();
                    const day = String(today.getDate()).padStart(2, '0');
                    const month = String(today.getMonth() + 1).padStart(2, '0');
                    const year = today.getFullYear();
                    this.currentDateFormatted = `${day}/${month}/${year}`;
                },
                
                clearHistory() {
                    this.consultationHistory = [];
                    localStorage.removeItem('consultationHistory');
                },
                
                saveSettings() {
                    localStorage.setItem('userName', this.userName);
                    localStorage.setItem('userEmail', this.userEmail);
                    alert('Paramètres enregistrés avec succès !');
                },
                
                closeMobileSidebar() {
                    if (window.innerWidth < 1024) this.mobileMenuOpen = false;
                },
                
                filterProblems() {
                    // Déclenché automatiquement par x-model
                }
            }
        }
    </script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>