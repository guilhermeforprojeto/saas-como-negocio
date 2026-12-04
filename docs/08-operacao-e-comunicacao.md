# 8. Operação e comunicação

## Central de notificações

Um lugar só para tudo o que o sistema avisa: no sino da interface, por e-mail e por WhatsApp.

- Cada tipo de aviso tem uma **categoria**, e cada usuário escolhe, por categoria, em quais **canais** quer receber (sistema, e-mail, WhatsApp).
- **Avisos críticos não podem ser desligados**: segurança (login novo, senha trocada), cobrança e suspensão, prazos legais e fiscais, falha de integração que para o trabalho. O usuário pode escolher o canal extra, mas não silenciar.
- Agrupamento: vários avisos do mesmo tipo viram um resumo, em vez de 30 e-mails.
- Todo envio fica registrado (o que, para quem, por qual canal, entregue ou não).

## Mensagens de serviço e de marketing

| | Serviço (transacional) | Marketing |
| --- | --- | --- |
| Exemplos | Fatura, senha, aviso de limite, documento disponível | Novidade do produto, convite para evento, promoção |
| Quem recebe | Quem precisa daquilo | Só quem não se descadastrou |
| Descadastro | Não se aplica aos críticos | **Um clique**, sem login |
| Remetente | Endereço de serviço | Endereço ou subdomínio separado |

Separar as duas protege a entrega dos avisos importantes: se o marketing tiver muita reclamação de spam, não leva a fatura junto.

## E-mail que chega

- Use um **provedor de e-mail transacional** (Amazon SES, Resend, Brevo, Postmark ou similar). O envio pelo servidor de hospedagem compartilhada (sendmail) costuma cair no spam.
- Configure no DNS do seu domínio: **SPF**, **DKIM** e **DMARC**. O Google exige SPF ou DKIM de todo remetente e os três de quem envia em volume (cerca de 5.000 ou mais mensagens por dia para contas Gmail).
- Em marketing, o **descadastro em um clique** segue a RFC 8058: os cabeçalhos `List-Unsubscribe` e `List-Unsubscribe-Post: List-Unsubscribe=One-Click`, além do link visível no corpo. Mensagens transacionais não precisam. Pedido de descadastro precisa ser atendido em até 2 dias.
- Acompanhe a taxa de reclamação de spam (Postmaster Tools do Google).

## WhatsApp

**Só pela API oficial** (WhatsApp Business Platform, diretamente pela Meta ou por um parceiro oficial). Bibliotecas que automatizam o WhatsApp Web ou o aplicativo violam os termos e podem ter o número banido, levando junto a comunicação com todos os clientes. Mensagens iniciadas pela empresa usam modelos aprovados; respeite o consentimento do contato.

## Campanhas

- Segmentos a partir de dados do sistema (plano, módulos, uso, estado da assinatura).
- Prévia, envio de teste e agendamento.
- Relatório: entregues, abertos, cliques, descadastros, reclamações.
- Campanha nunca vai para descadastrados nem para contatos externos sem consentimento próprio.

## Tarefas em segundo plano

Envios, régua, uso contra limite, reajustes, exportações e expurgos rodam em segundo plano: com processo contínuo (fila) quando a hospedagem permite, ou por agendamento (cron) a cada minuto. Toda tarefa carrega o `tenant_id`, tem limite de tentativas e registra falhas para a área Operação.
