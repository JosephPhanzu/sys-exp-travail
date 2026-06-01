<?php
    
    namespace App;    

    class Regle extends Database{

        protected $table = "regle";
        			
        private $code_probleme, $code_article;

        private static $config;

        public function __construct($code_probleme = null, $code_article = null) {

            $this->code_probleme = $code_probleme;
            $this->code_article = $code_article;

            self::$config = (ConfigDB::getInstance())->getConfig();
            parent::__construct(self::$config);
        }

        public function getAll() {
            try {
                $stmt = self::$db->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC");
                $stmt->execute();
                return $stmt->fetchAll(\PDO::FETCH_ASSOC);
            } catch (\Throwable $th) {
                throw $th;
            }
        }

        public function exist() {
        try {
            return self::findByParams($this->table, 'code_probleme = :code_probleme AND code_article = :code_article', ['code_probleme' => $this->code_probleme, 'code_article' => $this->code_article]);
        } catch (\Throwable $th) {
            die('Erreur lors de existSymptome'. $th->getMessage());
        }
    }

        public function findOne($code) {
            try {
                return self::find($this->table, $code);
            } catch (\Throwable $th) {
                throw $th;
            }
        }

        public function getById ($id) {
            try {
                return self::findByParams($this->table, 'id = :id', ['id' => $id]);
            } catch (\Throwable $th) {
                throw $th;
            }
        }

        public function add(){

            try {

                self::insert($this->table, [
                    'code_article' => $this->code_article,
                    'code_probleme' => $this->code_probleme,
                    'code' => bin2hex(random_bytes(16)),
                ]);
        
                $id = self::$db->lastInsertId();
                return self::findByParams($this->table, 'id = :id', ['id'=> $id]);

            } catch (\Exception $e) {
                throw new \Exception("Erreur lors de la création de la facture : " . $e->getMessage());
            }
        }

        public function getByCode($date_facturecie) {
            return self::findAllByParams($this->table, 'date_facturecie = :code', ['code' => $date_facturecie]);
        }

        public function getJoinAll() {
            $query = "SELECT r.*, p.titre AS probleme_titre, p.categorie, a.titre AS article_titre, a.contenu, pr.precaution AS precaution
                    FROM {$this->table} r 
                    JOIN probleme p ON r.code_probleme = p.code 
                    JOIN article a ON r.code_article = a.code 
                    JOIN precaution pr ON pr.code_article = a.code
                    ORDER BY r.created_at DESC";

            $stmt = self::$db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        
        public function getPaiementsWithDetails() {
            $query = "SELECT p.*, f.code_conso, f.code_precaution, c.mois, c.annee, a.nom
                    FROM {$this->table} p 
                    JOIN facture f ON p.code_probleme = f.code 
                    JOIN consommation c ON f.code_conso = c.code 
                    JOIN abonne a ON c.code_abonne = a.code
                    ORDER BY p.date_paiement DESC";
            
            $stmt = self::$db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        public function getPaimentJoinFacPayeJoinByabonne($code) {
            $stmt = self::$db->prepare("SELECT p.*, f.code_conso, f.code_precaution, c.mois, c.annee, a.nom
                    FROM {$this->table} p 
                    JOIN facture f ON p.code_probleme = f.code 
                    JOIN consommation c ON f.code_conso = c.code 
                    JOIN abonne a ON c.code_abonne = a.code
                    WHERE a.code = :code");
            $stmt->bindValue('code', $code, \PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }


    }
