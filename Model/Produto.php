<?php
require_once "../Database/Conexao.php";

class Produto {
    public static function consultarProdutos() {
        $pdo = Conexao::getConexao();
        $dados = $pdo->query("SELECT * FROM produtos");
        return $dados->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function cadastrarProdutos($codigo, $produto, $data, $preco) {
        if(empty($codigo) || empty($produto) || empty($data) || empty($preco)) {
            throw new Exception("Todos os campos devem ser preenchidos.");
        }

        $pdo = Conexao::getConexao();
        $sql = "INSERT INTO produtos(codigo, produto, data_validade, preco) 
                VALUES (:codigo, :produto, :data, :preco)";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":codigo", $codigo);
        $stmt->bindParam(":produto", $produto);
        $stmt->bindParam(":data", $data);
        $stmt->bindParam(":preco", $preco);

        return $stmt->execute();
    }
}
