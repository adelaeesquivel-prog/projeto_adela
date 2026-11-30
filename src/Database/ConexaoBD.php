<?php
namespace LeoBarbas\Database;

use Exception;
use mysqli;
use mysqli_sql_exception;

final class ConexaoBD
{
    private function __construct() {}

    private static string $servidor = 'localhost';
    private static int $porta = 3306;
    private static string $usuario = 'root';
    private static string $senha = 'senacpenha';
    private static string $banco = 'leo_barbas';
    private static ?mysqli $conexao = null;

    public static function getConexao(): mysqli
    {
        if (self::$conexao === null) {
            if (self::$servidor === '' || self::$usuario === '' || self::$banco === '') {
                throw new Exception('Preencha servidor, usuário e banco na classe ConexaoBD.');
            }

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            try {
                self::$conexao = new mysqli(
                    self::$servidor,
                    self::$usuario,
                    self::$senha,
                    self::$banco,
                    self::$porta
                );
                self::$conexao->set_charset('utf8mb4');
            } catch (mysqli_sql_exception $e) {
                throw new Exception(
                    'Erro ao conectar ao banco de dados. Verifique as configurações.',
                    0,
                    $e
                );
            }
        }

        return self::$conexao;
    }
}
