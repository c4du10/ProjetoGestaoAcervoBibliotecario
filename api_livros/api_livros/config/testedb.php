<?php
    // Importa o arquivo de configuração
    require_once 'db.php';

    header('Content-Type: application/json; charset=utf-8');

    try {
    // Instancia a classe Database
        $database = new Database();

    // Tenta pegar a conexão
        $db = $database->getConnection();
        if ($db) {
            // Consulta os livros
            $r = $db->query("SELECT id_livros, titulo, autor FROM livros");
            $livros = $r->fetchAll(PDO::FETCH_ASSOC);

            // Retorna JSON de sucesso com os dados
            echo json_encode([
                "status" => "sucesso",
                "mensagem" => "Conexao bem-sucedida com o Banco de Dados!",
                "livros" => $livros
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Falha na conexao ao banco de dados",
            "detail" => $e->getMessage()
        ]);
    }
?>