<?php
    
    namespace App;    

    class Precaution extends Database{

        protected $table = "precaution";
        			
        private $contenu, $code_article;

        private static $config;

        public function __construct($contenu = null, $code_article = null) {

            $this->contenu = $contenu;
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
                return self::findByParams($this->table, 'code_article = :code_article', ['code_article' => $this->code_article]);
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
                    'precaution' => $this->contenu,
                    'code_article' => $this->code_article,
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
        
        public function getPaiementsWithDetails() {
            $query = "SELECT p.*, f.code_conso, f.contenu, c.mois, c.annee, a.nom
                    FROM {$this->table} p 
                    JOIN facture f ON p.categorie = f.code 
                    JOIN consommation c ON f.code_conso = c.code 
                    JOIN abonne a ON c.code_abonne = a.code
                    ORDER BY p.date_paiement DESC";
            
            $stmt = self::$db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        public function getPaimentJoinFacPayeJoinByabonne($code) {
            $stmt = self::$db->prepare("SELECT p.*, f.code_conso, f.contenu, c.mois, c.annee, a.nom
                    FROM {$this->table} p 
                    JOIN facture f ON p.categorie = f.code 
                    JOIN consommation c ON f.code_conso = c.code 
                    JOIN abonne a ON c.code_abonne = a.code
                    WHERE a.code = :code");
            $stmt->bindValue('code', $code, \PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }


    }
