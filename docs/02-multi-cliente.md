# 2. Multi-cliente: um sistema, vários clientes, nenhum vazamento

Modelo recomendado: **banco único com coluna `tenant_id`** em toda tabela que guarda dado de cliente. Serve até milhares de clientes e funciona em qualquer hospedagem. Banco separado por cliente só quando o contrato exigir isolamento físico.

## As regras

1. O cliente da requisição vem **da sessão do usuário logado**, nunca de URL, formulário ou cabeçalho.
2. Toda consulta é filtrada por `tenant_id` **automaticamente**, não à mão em cada tela:
   - **PostgreSQL:** Row-Level Security (RLS) com a variável de sessão do cliente. É a camada mais forte.
   - **Outros bancos (MySQL, MariaDB):** filtro global no ORM ou na camada de acesso a dados.
3. **Falha fechada:** sem cliente definido, a consulta não devolve nada.
4. Registro criado recebe o `tenant_id` sozinho; tentar mudar o `tenant_id` de um registro é erro.
5. Índices compostos começando por `tenant_id`.
6. **Teste de isolamento** automatizado antes de entrar o primeiro cliente real: A não lista, não abre, não edita e não baixa nada de B.

## Onde o filtro automático não chega

| Lugar | O que fazer |
| --- | --- |
| SQL escrito à mão, relatórios, exportações | Filtrar por `tenant_id` explicitamente e cobrir com teste |
| Tarefas em segundo plano | A tarefa carrega o `tenant_id` e roda "como" aquele cliente |
| Tarefas agendadas | Percorrer clientes um a um |
| Validação de único (e-mail, código) | Único **por cliente**, não no sistema todo |
| Arquivos | Caminho com o cliente (`tenants/{id}/…`) e download sempre conferindo o dono |
| Cache | Chave com o cliente (`tenant:{id}:…`) |
| Busca e índices externos | Campo `tenant_id` no índice e no filtro |
| Painel da plataforma | Visão de todos os clientes só ali, com registro de auditoria ([06-painel-da-plataforma.md](06-painel-da-plataforma.md)) |

## Converter o sistema que já existe

1. Backup.
2. Criar a tabela `tenants` e um cliente "atual".
3. Adicionar `tenant_id` **opcional** nas tabelas de cliente, preencher com o cliente atual, e só então tornar obrigatório com chave estrangeira e índice.
4. Ligar o filtro automático e o teste de isolamento.
5. Nunca recriar tabela nem apagar dado nesse processo. Toda mudança de banco tem como ser desfeita.

## Teste manual rápido

Duas empresas, um usuário em cada, um registro em cada. Logado como A, troque o identificador na URL para o registro de B: tem de dar "não encontrado". Repita em exportação, busca, download e API.
