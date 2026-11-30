<?php
namespace LeoBarbas\Services;

use Exception;
use LeoBarbas\Database\ConexaoBD;
use LeoBarbas\Helpers\Utils;
use LeoBarbas\Models\Administrador;
use mysqli;
use mysqli_sql_exception;

final class AdministradorService
{
    private mysqli $conexao;

    public function __construct()
    {
        $this->conexao = ConexaoBD::getConexao();
    }

    public function listarTodos(): array
    {
        try {
            $consulta = $this->conexao->query(
                "SELECT id, nome, email FROM administrador ORDER BY nome"
            );
            return $consulta->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao listar administradores");
        }
    }

    public function inserir(Administrador $administrador): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "INSERT INTO administrador (nome, email, senha) VALUES (?, ?, ?)"
            );
            $nome = $administrador->getNome();
            $email = $administrador->getEmail();
            $senha = $administrador->getSenha();
            $consulta->bind_param("sss", $nome, $email, $senha);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao inserir administrador");
        }
    }

    public function buscarPorId(int $id): ?array
    {
        try {
            $consulta = $this->conexao->prepare(
                "SELECT id, nome, email, senha FROM administrador WHERE id = ?"
            );
            $consulta->bind_param("i", $id);
            $consulta->execute();
            return $consulta->get_result()->fetch_assoc() ?: null;
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao buscar administrador por ID.");
        }
    }

    public function atualizar(Administrador $administrador): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "UPDATE administrador SET nome = ?, email = ?, senha = ? WHERE id = ?"
            );
            $nome = $administrador->getNome();
            $email = $administrador->getEmail();
            $senha = $administrador->getSenha();
            $id = $administrador->getId();
            $consulta->bind_param("sssi", $nome, $email, $senha, $id);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao atualizar administrador");
        }
    }

    public function alterarSenha(int $id, string $senhaHash): bool
    {
        try {
            $consulta = $this->conexao->prepare(
                "UPDATE administrador SET senha = ? WHERE id = ?"
            );
            $consulta->bind_param("si", $senhaHash, $id);
            $consulta->execute();
            return $consulta->affected_rows === 1;
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao alterar senha do administrador");
        }
    }

    public function excluir(int $id): void
    {
        try {
            $consulta = $this->conexao->prepare("DELETE FROM administrador WHERE id = ?");
            $consulta->bind_param("i", $id);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao excluir administrador");
        }
    }

    public function buscarPorEmail(string $email): ?array
    {
        try {
            $consulta = $this->conexao->prepare(
                "SELECT id, nome, email, senha FROM administrador WHERE email = ?"
            );
            $consulta->bind_param("s", $email);
            $consulta->execute();
            return $consulta->get_result()->fetch_assoc() ?: null;
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao buscar administrador por e-mail");
        }
    }
}
