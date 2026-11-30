<?php
namespace LeoBarbas\Services;

use Exception;
use LeoBarbas\Database\ConexaoBD;
use LeoBarbas\Helpers\Utils;
use LeoBarbas\Models\Servico;
use mysqli;
use mysqli_sql_exception;

final class ServicoService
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
                "SELECT id, nome, descricao, preco, duracao FROM servico ORDER BY nome"
            );
            return $consulta->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao listar serviços");
        }
    }

    public function inserir(Servico $servico): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "INSERT INTO servico (nome, descricao, preco, duracao) VALUES (?, ?, ?, ?)"
            );
            $nome = $servico->getNome();
            $descricao = $servico->getDescricao();
            $preco = $servico->getPreco();
            $duracao = $servico->getDuracao();
            $consulta->bind_param("ssds", $nome, $descricao, $preco, $duracao);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao inserir serviço");
        }
    }

    public function buscarPorId(int $id): ?array
    {
        try {
            $consulta = $this->conexao->prepare(
                "SELECT id, nome, descricao, preco, duracao FROM servico WHERE id = ?"
            );
            $consulta->bind_param("i", $id);
            $consulta->execute();
            return $consulta->get_result()->fetch_assoc() ?: null;
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao buscar serviço por ID.");
        }
    }

    public function atualizar(Servico $servico): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "UPDATE servico SET nome = ?, descricao = ?, preco = ?, duracao = ? WHERE id = ?"
            );
            $nome = $servico->getNome();
            $descricao = $servico->getDescricao();
            $preco = $servico->getPreco();
            $duracao = $servico->getDuracao();
            $id = $servico->getId();
            $consulta->bind_param("ssdsi", $nome, $descricao, $preco, $duracao, $id);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao atualizar serviço");
        }
    }

    public function excluir(int $id): void
    {
        try {
            $consulta = $this->conexao->prepare("DELETE FROM servico WHERE id = ?");
            $consulta->bind_param("i", $id);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao excluir serviço");
        }
    }
}
