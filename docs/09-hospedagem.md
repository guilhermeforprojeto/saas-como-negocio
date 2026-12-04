# 9. Hospedagem

O roteiro não depende de onde o SaaS roda. A hospedagem muda **como** rodam as tarefas em segundo plano, onde ficam os arquivos e quanto controle você tem.

## Opções

| Onde | Bom para | Limites |
| --- | --- | --- |
| **Hospedagem compartilhada (cPanel)** | Começar barato com o que você já tem | Processo contínuo limitado, versões de banco e linguagem que você não controla, conta dividida com outros sites |
| **VPS** | Controle total, processos contínuos, banco na versão que você escolher | Você cuida de atualização, backup, firewall e monitoramento |
| **Plataforma gerenciada (PaaS)** | Deploy simples, escala sem administrar servidor | Custo cresce com o uso; dependência do fornecedor |

## O mínimo em qualquer uma

- **Três ambientes:** local, homologação e produção, com bancos separados e chaves de **sandbox** nos dois primeiros. Selo visível fora da produção ([06-painel-da-plataforma.md](06-painel-da-plataforma.md)).
- **Segredos** só em variáveis de ambiente ou cofre, fora da pasta pública e do Git.
- **Banco em versão com suporte do fabricante.**
- **Backup externo automático** (banco + arquivos) e **restauração testada** todo mês na homologação.
- **Arquivos fiscais e protocolos** em armazenamento com bloqueio contra alteração, quando a lei pedir ([COMPLIANCE.md](../COMPLIANCE.md)).
- **Monitoramento:** o site no ar, as tarefas agendadas rodando, a fila andando, o disco com espaço.
- **Deploy com volta:** toda publicação tem como voltar para a versão anterior.

## Conta compartilhada com outros sites em produção

Se a mesma conta (cPanel ou servidor) hospeda outros projetos que já estão no ar:

> **Nada do SaaS toca domínios, e-mails, DNS ou cron de outros projetos.**

- O SaaS usa o próprio subdomínio, o próprio banco e usuário de banco, a própria pasta e as próprias variáveis.
- Antes de mexer em agendamento, DNS ou e-mail da conta, **copie o estado atual** e compare depois.
- A IA não executa nada fora da pasta do SaaS sem o dono pedir explicitamente.

## Lições reais do cPanel

Coisas que aconteceram de verdade e que a documentação não avisa:

| O que aconteceu | Como se proteger |
| --- | --- |
| A tela **Cron** reescreve a agenda da conta inteira e acrescentou `SHELL="/bin/bash"` antes das tarefas de outros projetos | Antes de salvar, copie a agenda atual (`crontab -l > crontab-backup-AAAAMMDD.txt` no Terminal). Depois, compare com a cópia e confira se as tarefas dos outros projetos continuam iguais |
| O cPanel **não aceita banco e usuário com o mesmo nome** | Use nomes diferentes (ex.: `conta_saas` e `conta_saasapp`) e anote os dois |
| No app Node, **o processo antigo só sai encerrando-o pela pasta** | Depois de cada deploy, confira se não ficou o processo antigo rodando com o código anterior |
| O **PostgreSQL da conta era o 10**, sem suporte | Confira a versão antes de escolher o banco. O PostgreSQL 10 parou de receber correções em 10/11/2022; cada versão tem 5 anos de suporte |

Somam-se a isso os limites de sempre da hospedagem compartilhada: processo contínuo restrito (tarefas por cron), disco sem bloqueio contra alteração e logs do servidor que giram em dias (guarde os logs de acesso exigidos por lei numa tabela própria).

## Saindo para uma VPS

Mudança de hospedagem é como mudança de casa: se der errado, você precisa poder voltar no mesmo dia.

1. **Inventário:** domínios, subdomínios, DNS, e-mails, tarefas agendadas, variáveis, versões de linguagem e banco, webhooks cadastrados nos provedores.
2. **Montar a VPS em paralelo**, sem desligar nada do lugar atual.
3. **Ensaio completo:** restaurar o backup de produção na VPS, apontar a homologação para ela e rodar os testes, o teste de isolamento e um fluxo de cobrança no sandbox.
4. **Plano de volta escrito:** como reverter o DNS, quanto tempo leva e quem decide voltar.
5. **Janela de mudança:** reduzir o TTL do DNS dias antes, congelar deploys, último backup, migrar, trocar o DNS, atualizar as URLs de webhook nos provedores.
6. **Backup e restauração com metas:** backup externo **cifrado**, restauração testada, e duas metas escritas: **RPO** (quanto de dado você aceita perder, ex.: 24 horas) e **RTO** (em quanto tempo volta ao ar, ex.: 4 horas).
7. **Observação:** manter o ambiente antigo intacto por alguns dias; só desligar quando tudo estiver estável.

O mesmo roteiro (inventário, paralelo, ensaio, plano de volta) vale para qualquer mudança grande de ambiente, inclusive na máquina de desenvolvimento.
