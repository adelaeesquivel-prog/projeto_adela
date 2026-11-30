<?php
namespace LeoBarbas\Services;

use Exception;
use LeoBarbas\Database\ConexaoBD;
use LeoBarbas\Helpers\Utils;
use LeoBarbas\Models\Agendamento;
use mysqli;
use mysqli_sql_exception;

final class AgendamentoService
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
                "SELECT a.id, a.data, a.horario, a.observacao, a.status, a.justificativa_falta,
                        a.data_criacao, a.cliente_id, a.admin_id, a.servico_id,
                        c.nome AS cliente_nome, s.nome AS servico_nome
                 FROM agendamento a
                 LEFT JOIN cliente c ON c.id = a.cliente_id
                 LEFT JOIN servico s ON s.id = a.servico_id
                 ORDER BY a.data DESC, a.horario DESC"
            );
            return $consulta->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao listar agendamentos");
        }
    }

    public function listarPorCliente(int $clienteId): array
    {
        try {
            $consulta = $this->conexao->prepare(
                "SELECT a.id, a.data, a.horario, a.status, a.justificativa_falta,
                        a.servico_id, s.nome AS servico_nome
                 FROM agendamento a
                 LEFT JOIN servico s ON s.id = a.servico_id
                 WHERE a.cliente_id = ?
                 ORDER BY a.data DESC, a.horario DESC"
            );
            $consulta->bind_param("i", $clienteId);
            $consulta->execute();
            return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao listar histórico de agendamentos");
        }
    }

    public function inserir(Agendamento $agendamento): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "INSERT INTO agendamento
                    (data, horario, observacao, status, justificativa_falta, cliente_id, admin_id, servico_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $data = $agendamento->getData();
            $horario = $agendamento->getHorario();
            $observacao = $agendamento->getObservacao();
            $status = $agendamento->getStatus();
            $justificativa = $agendamento->getJustificativaFalta();
            $clienteId = $agendamento->getClienteId();
            $adminId = $agendamento->getAdminId();
            $servicoId = $agendamento->getServicoId();
            $consulta->bind_param(
                "sssssiii",
                $data,
                $horario,
                $observacao,
                $status,
                $justificativa,
                $clienteId,
                $adminId,
                $servicoId
            );
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao inserir agendamento");
        }
    }

    public function buscarPorId(int $id): ?array
    {
        try {
            $consulta = $this->conexao->prepare(
                "SELECT id, data, horario, observacao, status, justificativa_falta,
                        data_criacao, cliente_id, admin_id, servico_id
                 FROM agendamento
                 WHERE id = ?"
            );
            $consulta->bind_param("i", $id);
            $consulta->execute();
            return $consulta->get_result()->fetch_assoc() ?: null;
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao buscar agendamento por ID.");
        }
    }

    public function atualizar(Agendamento $agendamento): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "UPDATE agendamento
                 SET data = ?, horario = ?, observacao = ?, status = ?,
                     justificativa_falta = ?, cliente_id = ?, admin_id = ?, servico_id = ?
                 WHERE id = ?"
            );
            $data = $agendamento->getData();
            $horario = $agendamento->getHorario();
            $observacao = $agendamento->getObservacao();
            $status = $agendamento->getStatus();
            $justificativa = $agendamento->getJustificativaFalta();
            $clienteId = $agendamento->getClienteId();
            $adminId = $agendamento->getAdminId();
            $servicoId = $agendamento->getServicoId();
            $id = $agendamento->getId();
            $consulta->bind_param(
                "sssssiiii",
                $data,
                $horario,
                $observacao,
                $status,
                $justificativa,
                $clienteId,
                $adminId,
                $servicoId,
                $id
            );
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao atualizar agendamento");
        }
    }

    public function atualizarStatus(int $id, string $status, ?string $justificativaFalta): void
    {
        try {
            $consulta = $this->conexao->prepare(
                "UPDATE agendamento SET status = ?, justificativa_falta = ? WHERE id = ?"
            );
            $consulta->bind_param("ssi", $status, $justificativaFalta, $id);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao atualizar status do agendamento");
        }
    }

    public function excluir(int $id): void
    {
        try {
            $consulta = $this->conexao->prepare("DELETE FROM agendamento WHERE id = ?");
            $consulta->bind_param("i", $id);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            Utils::registrarLog($e);
            throw new Exception("Erro ao excluir agendamento");
        }
    }
}
