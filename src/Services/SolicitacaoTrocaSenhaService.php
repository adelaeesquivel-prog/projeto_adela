<?php
namespace LeoBarbas\Services;

use Exception;
use LeoBarbas\Database\ConexaoBD;
use LeoBarbas\Helpers\Utils;
use mysqli;
use mysqli_sql_exception;

final class SolicitacaoTrocaSenhaService
{
    private mysqli $conexao;

    public function __construct()
    {
        $this->conexao = ConexaoBD::getConexao();
    }

    public function criar(int $clienteId, string $senhaNovaHash): bool
    {
        $transacaoIniciada = false;

        try {
            $this->conexao->begin_transaction();
            $transacaoIniciada = true;

            $cliente = $this->conexao->prepare(
                "SELECT id FROM cliente WHERE id = ? FOR UPDATE"
            );
            $cliente->bind_param("i", $clienteId);
            $cliente->execute();
            if (!$cliente->get_result()->fetch_assoc()) {
                $this->conexao->rollback();
                return false;
            }

            $pendente = $this->conexao->prepare(
                "SELECT id FROM solicitacao_troca_senha
                 WHERE cliente_id = ? AND status = 'pendente'
                 LIMIT 1"
            );
            $pendente->bind_param("i", $clienteId);
            $pendente->execute();
            if ($pendente->get_result()->fetch_assoc()) {
                $this->conexao->rollback();
                return false;
            }

            $inserir = $this->conexao->prepare(
                "INSERT INTO solicitacao_troca_senha (cliente_id, senha_nova_hash) VALUES (?, ?)"
            );
            $inserir->bind_param("is", $clienteId, $senhaNovaHash);
            $inserir->execute();
            $this->conexao->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            if ($transacaoIniciada) {
                $this->conexao->rollback();
            }
            Utils::registrarLog($e);
            throw new Exception("Não foi possível registrar o pedido de troca de senha.");
        }
    }

    public function listarPendentes(): array
    {
        try {
            $consulta = $this->conexao->query(
                "SELECT s.id, s.criado_em, c.nome, c.email, c.telefone
                 FROM solicitacao_troca_senha s
                 INNER JOIN cliente c ON c.id = s.cliente_id
                 WHERE s.status = 'pendente'
                 ORDER BY s.criado_em ASC"
            );
            return $consulta->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Não foi possível carregar os pedidos de troca de senha.");
        }
    }

    public function resolver(int $solicitacaoId, int $administradorId, bool $aprovar): bool
    {
        $transacaoIniciada = false;

        try {
            $this->conexao->begin_transaction();
            $transacaoIniciada = true;

            $consulta = $this->conexao->prepare(
                "SELECT cliente_id, senha_nova_hash
                 FROM solicitacao_troca_senha
                 WHERE id = ? AND status = 'pendente'
                 FOR UPDATE"
            );
            $consulta->bind_param("i", $solicitacaoId);
            $consulta->execute();
            $solicitacao = $consulta->get_result()->fetch_assoc();
            if (!$solicitacao) {
                $this->conexao->rollback();
                return false;
            }

            if ($aprovar) {
                $atualizarSenha = $this->conexao->prepare(
                    "UPDATE cliente SET senha = ? WHERE id = ?"
                );
                $senha = (string) $solicitacao["senha_nova_hash"];
                $clienteId = (int) $solicitacao["cliente_id"];
                $atualizarSenha->bind_param("si", $senha, $clienteId);
                $atualizarSenha->execute();
            }

            $status = $aprovar ? "aprovada" : "recusada";
            $resolver = $this->conexao->prepare(
                "UPDATE solicitacao_troca_senha
                 SET status = ?, senha_nova_hash = NULL, administrador_id = ?,
                     resolvido_em = CURRENT_TIMESTAMP
                 WHERE id = ? AND status = 'pendente'"
            );
            $resolver->bind_param("sii", $status, $administradorId, $solicitacaoId);
            $resolver->execute();

            $this->conexao->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            if ($transacaoIniciada) {
                $this->conexao->rollback();
            }
            Utils::registrarLog($e);
            throw new Exception("Não foi possível processar o pedido de troca de senha.");
        }
    }
}
