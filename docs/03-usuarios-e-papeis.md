# 3. Usuários e papéis

Um SaaS tem **três populações** de pessoas, e misturá-las é a origem dos piores vazamentos.

| População | Quem é | Onde entra |
| --- | --- | --- |
| **Equipe da plataforma** | Você e quem trabalha no SaaS | Painel da plataforma |
| **Equipe do cliente** | Quem assina e os funcionários dele | Área do cliente |
| **Contato externo** | O cliente do seu cliente (ex.: a empresa atendida pelo escritório) | Portal |

## Equipe da plataforma, por área

Um simples `super_admin` sim/não não basta quando a equipe cresce. Cada pessoa da plataforma tem uma ou mais **áreas**:

| Área | Pode | Não pode |
| --- | --- | --- |
| Operação / Suporte | Ver clientes, abrir modo suporte, reenviar e-mails, ver erros | Mudar preço, dar desconto, apagar cliente |
| Financeiro | Faturas, cobranças, reembolso (com aprovação), inadimplência, reajuste | Entrar como cliente, mexer em módulos |
| Comercial | Funil, propostas, preço negociado dentro da alçada, indicações | Ver dados operacionais dos clientes |
| Marketing | Campanhas, segmentos, descadastros | Ver faturas individuais, entrar como cliente |
| Sistema | Catálogo de módulos, versões de plano, configurações, chaves | — (poucas pessoas, com 2FA) |

Regras: 2FA obrigatório para toda a equipe da plataforma; toda ação gera auditoria; conta da plataforma nunca é criada por cadastro público.

## Equipe do cliente

| Papel | Pode |
| --- | --- |
| Dono | Tudo do cliente, inclusive assinatura, cancelamento e exportação |
| Administrador | Usuários, configurações e módulos contratados; não cancela |
| Membro | Usa os módulos, conforme o **perfil** |

### Perfis dentro de "membro"

Papéis grandes demais obrigam a dar acesso de mais. Dentro de "membro", perfis por módulo:

| Perfil | Exemplo |
| --- | --- |
| Só consulta | Vê e baixa; não cria nem altera |
| Opera | Cria e edita; não aprova |
| Analisa e libera | Revisa o trabalho de quem opera e libera (envio ao cliente, pagamento, fechamento) |

Perfis são dados (tabela), não código: o cliente monta os dele a partir de permissões por módulo.

## Contato externo

O cliente do seu cliente acessa um **portal** separado, com login próprio:

- Não é usuário da equipe do cliente; não aparece na lista de usuários nem conta como assento.
- Vê só o que é dele (documentos, solicitações, protocolos), filtrado pelo cliente **e** pelo contato.
- Está ligado ao **módulo** que usa: se o módulo for desligado (pelo plano, por exceção ou por cancelamento), os acessos externos daquele módulo são desligados junto, sem apagar o histórico.
- Convite por e-mail com link de uso único e validade curta.

## Regras de entrada e sessão

Ficam numa **tela de configuração**, por população, e não espalhadas pelo código. Ponto de partida:

| Quem | Segundo passo | Sessão |
| --- | --- | --- |
| Equipe da plataforma | **Sempre**, a cada entrada | No máximo X horas (ex.: 8); depois entra de novo |
| Equipe do cliente | Código por e-mail quando o navegador ficar **N dias sem entrar** (ex.: 30), contado **por navegador** | Entrada diária |
| Contato externo | Link de uso único ou código por e-mail | Curta |

1. Código **só por e-mail** no admin concentra o risco na conta de e-mail: quem invadir o e-mail entra no painel. Mantenha o **aplicativo autenticador** como opção, e de preferência obrigatório para a equipe da plataforma.
2. Navegador "conhecido" é um registro com data da última entrada, não um cookie eterno. O usuário vê e apaga os dele na tela de acessos ([COMPLIANCE.md](../COMPLIANCE.md), seção 6).
3. **Ligue as travas no fim do desenvolvimento.** Com segundo passo e sessão curta desde o primeiro dia, cada teste vira uma espera por código. Deixe tudo pronto e desligado em local e homologação; ligue antes do primeiro cliente real e teste uma vez com as travas ligadas.

## Modo suporte (entrar como cliente)

- Só a área Operação, com **motivo escrito** e **tempo limite** (ex.: 30 minutos).
- Faixa fixa na tela com o tempo restante ([06-painel-da-plataforma.md](06-painel-da-plataforma.md)).
- Início, fim e cada ação registrados na auditoria. Nunca dá acesso a cofre de certificados nem a senhas.
