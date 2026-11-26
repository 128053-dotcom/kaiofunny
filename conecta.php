<?php
// Dados de conexão com o banco MySQL
$host = "sql104.infinityfree.com";
$banco = "if0_43543762_kaiofunny";
$usuario = "if0_43543762";
$senha = "Oq1mply7FL";

try {
    // Conectando ao banco usando PDO
    $conexao = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8",
        $usuario,
        $senha
    );

    // Configurando o modo de erros
    $conexao->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "Conexão com o banco de dados realizada com sucesso!";

} catch (PDOException $e) {
    echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
}
?>