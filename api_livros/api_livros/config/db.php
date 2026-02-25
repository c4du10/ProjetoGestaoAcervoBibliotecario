<?php
    class DataBase{
        private $host = "localhost";
        private $username = "root";
        private $password = "12345678";
        private $dbname = "Livro_bd";
        private $pdo;

        public function __construct(){
            try{
                $this->pdo = new PDO(
                    "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, //erros como excecao
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, //arrays associativos
                        PDO::ATTR_EMULATE_PREPARES => false //prepared nativos
                    ]
                );
            } catch(PDOException $error){
                http_response_code(500); //msg Internal Server Error
                echo json_encode([
                    "error"=>"Falha na conexao com o Banco de Dados",
                    "detail"=>$error->getMessage()
                ]);
                exit;
            }
        }

        public function getConnection(){
            return $this->pdo;
        }
    }
?>