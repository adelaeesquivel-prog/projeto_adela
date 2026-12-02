# Léo Barbas

Sistema web da barbearia Léo Barbas desenvolvido com PHP, JavaScript e
MySQLi. O projeto reúne o site público, o cadastro de clientes, o login,
agendamentos, serviços e o painel administrativo.

## Mapa da estrutura

```text
projeto_adela/
├── index.php                 Página inicial
├── servicos.php              Lista pública de serviços
├── agenda.php                Agendamento e área administrativa
├── barbearia.php             Página complementar da barbearia
├── api.php                   Endpoints HTTP em JSON
├── account.js                Interface e ações de conta/login
├── agenda.js                 Interface e ações de agendamento
├── servicos.js               Interações da página de serviços
├── assets/style.css          Estilos do sistema
├── includes/
│   ├── header.php            Cabeçalho compartilhado
│   └── footer.php            Rodapé compartilhado
├── admin/
│   └── *.php                 CRUD e proteção das áreas administrativas
├── src/
│   ├── Auth/Auth.php         Sessão e permissões
│   ├── Database/ConexaoBD.php Conexão MySQL
│   ├── Models/               Objetos de domínio
│   ├── Services/             Consultas e regras com MySQLi
│   └── Helpers/              Utilitários e validações
└── database/migrations/      Estrutura incremental do banco
```

## Fluxo de login

### Arquivos envolvidos

- `includes/header.php`: contém o botão `#loginIcon`.
- `account.js`: abre o modal, envia os formulários e atualiza a conta mostrada.
- `api.php`: recebe as ações `login`, `logout`, `registrar` e `conta`.
- `src/Auth/Auth.php`: inicia ou encerra a sessão PHP e verifica o perfil.
- `src/Database/ConexaoBD.php`: fornece a conexão compartilhada com o MySQL.
- `src/Services/AdministradorService.php`: consulta administradores.
- `src/Services/ClienteService.php`: consulta e cria clientes.
- `src/Models/Administrador.php`: representa um administrador.
- `src/Models/Cliente.php`: representa um cliente.

### Login de cliente

```text
header.php -> account.js -> POST api.php
  -> ClienteService::buscarPorEmail()
  -> tabela cliente
  -> password_verify()
  -> Auth::login(id, nome, "cliente")
  -> $_SESSION["tipo"] = "cliente"
  -> account.js atualiza o cabeçalho
```

### Login de administrador

```text
account.js -> POST api.php (tipo "admin")
  -> AdministradorService::buscarPorEmail()
  -> tabela administrador
  -> password_verify()
  -> Auth::login(id, nome, "admin")
  -> $_SESSION["tipo"] = "admin"
```

Após o login, `api.php` consulta `$_SESSION` para listar conta, histórico,
agendamentos e operações administrativas. A senha é armazenada como hash gerado
por `password_hash()` e conferida por `password_verify()`.

## Proteção administrativa

Páginas em `admin/*.php` usam `Auth::exigirAdmin()`. O método exige uma sessão
com `id` e verifica se `$_SESSION["tipo"]` corresponde a `admin`. Usuários não
autorizados são redirecionados.

Na API, `exigirAdminApi()` protege operações administrativas como listagem de
agendamentos, alteração de dados e processamento de pedidos de troca de senha.

## Cadastro e recuperação de senha

- `account.js` envia o cadastro para a ação `registrar`.
- `api.php` valida nome, e-mail, telefone e senha.
- `ClienteService::inserir()` grava o cliente no banco.
- `SolicitacaoTrocaSenhaService` grava pedidos pendentes de troca de senha.
- O cliente solicita a troca informando telefone e, opcionalmente, e-mail.
- O administrador pode aprovar ou recusar o pedido em `agenda.php`.
- Ao aprovar, o hash da nova senha substitui a senha atual do cliente.

O pedido guarda a nova senha em formato hash. A migração correspondente está em
`database/migrations/20261126_solicitacao_troca_senha.sql`.

## Banco de dados

Configure a conexão em `src/Database/ConexaoBD.php`:

```php
private static string $servidor = 'localhost';
private static int $porta = 3306;
private static string $usuario = 'root';
private static string $senha = 'sua-senha';
private static string $banco = 'leo_barbas';
```

Tabelas utilizadas:

- `administrador`: conta administrativa e hash da senha.
- `cliente`: conta de cliente e dados de contato.
- `servico`: serviços disponíveis.
- `agendamento`: reservas dos clientes.
- `solicitacao_troca_senha`: pedidos pendentes ou resolvidos.

Não coloque senhas reais, ambientes de produção ou arquivos de credenciais
dentro do repositório. Use variáveis de ambiente ou configuração segura da
hospedagem.

## Requisitos para publicação

- Hospedagem que execute PHP 8.1 ou superior; hospedagem apenas estática não
  executa este projeto.
- Extensões PHP `mysqli` e `mbstring`.
- Sessões PHP habilitadas.
- Um banco MySQL com as tabelas usadas pelo projeto.
- As dependências do Composer instaladas (`composer install`).

Crie o banco e o usuário pelo painel da hospedagem, conceda ao usuário acesso
ao banco e importe a estrutura/tabelas iniciais do banco antes de aplicar, em
ordem, os arquivos SQL de `database/migrations/`. Não publique credenciais no
código-fonte.

## Executar localmente

Preencha os campos de conexão em `src/Database/ConexaoBD.php` e instale as
dependências:

```powershell
composer install
php -S localhost:8000
```

Abra `http://localhost:8000`. As páginas, os arquivos CSS e a API precisam ser
servidos pelo mesmo site PHP.

O administrador não é autenticado por variável de ambiente. O login compara o
e-mail e a senha armazenados na tabela `administrador`.

## Histórico relevante de desenvolvimento

- Migração da conexão de banco para MySQLi.
- Consolidação dos estilos e ajuste da conexão ao banco.
- Separação do código em modelos, serviços e classes de banco.
- Implementação de login para administrador e cliente.
- Implementação de cadastro de clientes e histórico de agendamentos.
- Implementação de pedidos de troca de senha com aprovação administrativa.
- Proteção das páginas administrativas por sessão.
- Consolidação da classe `Auth` no arquivo carregado pelo Composer.
