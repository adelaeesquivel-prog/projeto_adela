<?php
namespace LeoBarbas\Database;

use PDO;
use PDOException;
use Exception;

final class ConexaoBD
{
    private function __construct() {}

    private static PDO $conexao;

    public static function getConexao(): PDO
    {
        if (!isset(self::$conexao)) {
            try {
                $servidor = self::lerVariavelObrigatoria("DB_HOST");
                $banco = self::lerVariavelObrigatoria("DB_NAME");
                $usuario = self::lerVariavelObrigatoria("DB_USER");
                $senha = self::lerVariavelObrigatoria("DB_PASSWORD", true);
                $porta = getenv("DB_PORT");
                $porta = $porta === false || $porta === "" ? "3306" : $porta;

                self::$conexao = new PDO(
                    "mysql:host={$servidor};port={$porta};dbname={$banco};charset=utf8mb4",
                    $usuario,
                    $senha
                );

                self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                throw new Exception(
                    "Erro ao conectar ao banco de dados. Contate o suporte.",
                    0,
                    $e
                );
            }
        }

        return self::$conexao;
    }

    private static function lerVariavelObrigatoria(string $nome, bool $aceitarVazia = false): string
    {
        $valor = getenv($nome);
        if ($valor === false || (!$aceitarVazia && $valor === "")) {
            throw new Exception("Configure a variável de ambiente {$nome} para conectar ao banco.");
        }

        return $valor;
    }
}