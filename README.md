# Léo Barbas

Site da barbearia com páginas PHP, cabeçalho e rodapé compartilhados e
agendamentos, clientes e serviços salvos em MySQL.

## Arquivos principais

- `index.php`: menu inicial com os links para Home, Serviços e Agendamento.
- `servicos.php` e `agenda.php`: páginas do site.
- `includes/header.php` e `includes/footer.php`: componentes compartilhados.
- `api.php`: leitura e gravação de serviços, horários e agendamentos.
- `assets/style.css`: estilos do site.

## Requisitos para publicação

- Hospedagem que execute PHP 8.1 ou superior; hospedagem apenas estática não
  executa este projeto.
- Extensões PHP `mysqli` e `mbstring`.
- Um banco MySQL com as tabelas usadas pelo projeto (`administrador`,
  `cliente`, `servico` e `agendamento`).
- As dependências do Composer instaladas (`composer install`).

Preencha servidor/host, porta, usuário, senha e nome do banco nos campos no
início de `src/Database/ConexaoBD.php`. A porta padrão é `3306`. Não compartilhe
nem publique a senha do banco no repositório.

Crie o banco e o usuário pelo painel da hospedagem, conceda ao usuário acesso
ao banco e importe a estrutura/tabelas iniciais do banco antes de aplicar, em
ordem, os arquivos SQL de `database/migrations/`. Não publique credenciais no
código-fonte.

## Executar localmente

Preencha os campos de conexão em `src/Database/ConexaoBD.php`. No PowerShell,
na pasta do projeto, configure a senha do painel e inicie o servidor:

```powershell
$env:LEO_ADMIN_PASSWORD = "escolha-uma-senha-forte"
php -S localhost:8000
```

Abra `http://localhost:8000`. As páginas, os arquivos CSS e a API precisam ser
servidos pelo mesmo site PHP. O acesso ao painel administrativo depende de
`LEO_ADMIN_PASSWORD`.
