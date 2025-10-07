<?php

namespace App\util; // Adapte o namespace à sua estrutura

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $conn;

    private $host;
    private $port;
    private $db_name;
    private $username;
    private $password;

    private function __construct() {
        // Carrega as credenciais do banco de dados a partir das variáveis de ambiente
        $this->host = $_ENV['DB_HOST'];
        $this->port = $_ENV['DB_PORT'];
        $this->db_name = $_ENV['DB_DATABASE'];
        $this->username = $_ENV['DB_USERNAME'];
        $this->password = $_ENV['DB_PASSWORD'];

        // DSN (Data Source Name) para PostgreSQL
        $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->db_name}";

        try {
            // Cria a instância do PDO
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Configura o PDO para lançar exceções em caso de erro
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Garante que os dados venham em UTF-8
            $this->conn->exec("SET NAMES 'UTF8'");

        } catch(PDOException $e) {
            // Em produção, você deveria logar o erro em vez de exibi-lo
            die('Erro de conexão com o banco de dados: ' . $e->getMessage());
        }
    }

    /**
     * Padrão Singleton para garantir uma única instância da conexão.
     */
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Retorna o objeto de conexão PDO.
     */
    public function getConnection() {
        return $this->conn;
    }
}