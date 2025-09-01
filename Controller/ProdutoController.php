<?php
require_once "../Model/Produto.php";

class ProdutoController {
    public function index() {
        $produtos = Produto::consultarProdutos();
        include "../View/Consulta.php";
    }

    public function store() {
        try {
            $codigo = $_POST["cx_codigo"];
            $produto = $_POST["cx_produto"];
            $data = $_POST["cx_data"];
            $preco = $_POST["cx_preco"];

            Produto::cadastrarProdutos($codigo, $produto, $data, $preco);
            header("Location: ../View/Menu.php");
            exit();
        } catch(Exception $e) {
            echo "Erro: " . $e->getMessage();
        }
    }
}

$controller = new ProdutoController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store();
} else {
    $controller->index();
}