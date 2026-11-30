<?php
namespace LeoBarbas\Services;

use Exception;
use LeoBarbas\Database\ConexaoBD;
use LeoBarbas\Helpers\Utils;
use LeoBarbas\Models\Cliente;
use mysqli;
use mysqli_sql_exception;

final class ClienteService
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
                "SELECT id, nome, email, telefone FROM cliente ORDER BY nome"
            );
            return $consulta->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao listar clientes");
        }
    }

    public function listarParaAdmin(): array
    {
        try {
            $consulta = $this->conexao->query(
                "SELECT c.id, c.nome, c.email, c.telefone, COUNT(a.id) AS total_agendamentos
                 FROM cliente c
                 LEFT JOIN agendamento a ON a.cliente_id = c.id
                 GROUP BY c.id, c.nome, c.email, c.telefone
                 ORDER BY c.nome"
            );
            return $consulta->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao listar clientes para administração");
        }
    }

    public function inserir(Cliente $cliente): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "INSERT INTO cliente (nome, email, senha, telefone) VALUES (?, ?, ?, ?)"
            );
            $nome = $cliente->getNome();
            $email = $cliente->getEmail();
            $senha = $cliente->getSenha();
            $telefone = $cliente->getTelefone();
            $consulta->bind_param("ssss", $nome, $email, $senha, $telefone);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao inserir cliente");
        }
    }

    public function buscarPorId(int $id): ?array
    {
        try {
            $consulta = $this->conexao->prepare(
                "SELECT id, nome, email, senha, telefone FROM cliente WHERE id = ?"
            );
            $consulta->bind_param("i", $id);
            $consulta->execute();
            return $consulta->get_result()->fetch_assoc() ?: null;
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao buscar cliente por ID.");
        }
    }

    public function atualizar(Cliente $cliente): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "UPDATE cliente SET nome = ?, email = ?, senha = ?, telefone = ? WHERE id = ?"
            );
            $nome = $cliente->getNome();
            $email = $cliente->getEmail();
            $senha = $cliente->getSenha();
            $telefone = $cliente->getTelefone();
            $id = $cliente->getId();
            $consulta->bind_param("ssssi", $nome, $email, $senha, $telefone, $id);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao atualizar cliente");
        }
    }

    public function excluir(int $id): bool
    {
        $transacaoIniciada = false;

        try {
            $this->conexao->begin_transaction();
            $transacaoIniciada = true;

            $excluirAgendamentos = $this->conexao->prepare(
                "DELETE FROM agendamento WHERE cliente_id = ?"
            );
            $excluirAgendamentos->bind_param("i", $id);
            $excluirAgendamentos->execute();

            $excluirCliente = $this->conexao->prepare("DELETE FROM cliente WHERE id = ?");
            $excluirCliente->bind_param("i", $id);
            $excluirCliente->execute();
            if ($excluirCliente->affected_rows !== 1) {
                $this->conexao->rollback();
                return false;
            }

            $this->conexao->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            if ($transacaoIniciada) {
                $this->conexao->rollback();
            }
            Utils::registrarLog($e);
            throw new Exception("Erro ao excluir cliente e agendamentos");
        }
    }

    public function buscarPorEmail(string $email): ?array
    {
        try {
            $consulta = $this->conexao->prepare(
                "SELECT id, nome, email, senha, telefone FROM cliente WHERE email = ?"
            );
            $consulta->bind_param("s", $email);
            $consulta->execute();
            return $consulta->get_result()->fetch_assoc() ?: null;
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao buscar cliente por e-mail");
        }
    }
}
