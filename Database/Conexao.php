<?php
class Conexao {
    public static function getConexao() {
        try {
            return new PDO(
                "mysql:host=127.0.0.1;port=3306;dbname=empresa", 
                "root", 
                "", 
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }
}
