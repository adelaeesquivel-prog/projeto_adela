# Léo Barbas

Site da barbearia com páginas PHP, cabeçalho e rodapé compartilhados e
agendamentos, clientes e serviços salvos em MySQL.

## Arquivos principais

- `index.php`: menu inicial com os links para Home, Serviços e Agendamento.
- `servicos.php` e `agenda.php`: páginas do site.
- `includes/header.php` e `includes/footer.php`: componentes compartilhados.
- `api.php`: leitura e gravação de serviços, horários e agendamentos.
- `style.css` e `site-pages.css`: estilos do site.

## Requisitos para publicação

- Hospedagem que execute PHP 8.1 ou superior; hospedagem apenas estática não
  executa este projeto.
- Extensões PHP `pdo_mysql` e `mbstring`.
- Um banco MySQL com as tabelas usadas pelo projeto (`administrador`,
  `cliente`, `servico` e `agendamento`).
- As dependências do Composer instaladas (`composer install`).

Configure no painel da hospedagem as variáveis de ambiente:

| Variável | Valor |
| --- | --- |
| `DB_HOST` | Host MySQL informado pela hospedagem |
| `DB_PORT` | Porta MySQL (opcional; padrão `3306`) |
| `DB_NAME` | Nome do banco criado na hospedagem |
| `DB_USER` | Usuário MySQL autorizado a acessar o banco |
| `DB_PASSWORD` | Senha desse usuário |
| `LEO_ADMIN_PASSWORD` | Senha forte para o painel administrativo |

Crie o banco e o usuário pelo painel da hospedagem, conceda ao usuário acesso
ao banco e importe a estrutura/tabelas iniciais do banco antes de aplicar, em
ordem, os arquivos SQL de `database/migrations/`. Não publique credenciais no
código-fonte.

## Executar localmente

No PowerShell, na pasta do projeto, configure os dados do MySQL local e a senha
do painel:

```powershell
$env:DB_HOST = "localhost"
$env:DB_PORT = "3306"
$env:DB_NAME = "leo_barbas"
$env:DB_USER = "seu_usuario"
$env:DB_PASSWORD = "sua_senha"
$env:LEO_ADMIN_PASSWORD = "escolha-uma-senha-forte"
php -S localhost:8000
```

Abra `http://localhost:8000`. As páginas, os arquivos CSS e a API precisam ser
servidos pelo mesmo site PHP. O acesso ao painel administrativo depende de
`LEO_ADMIN_PASSWORD`.
