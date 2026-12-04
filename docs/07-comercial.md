# 7. Comercial e retenção

A área Comercial do painel da plataforma. Serve para vender, mas também para **não perder** quem já é cliente.

## Funil

Etapas configuráveis, por exemplo: **Contato → Conversa → Demonstração → Proposta → Aceite → Implantação → Cliente**. Cada oportunidade tem origem (indicação, site, evento, campanha), valor estimado, próxima ação com data e responsável. Oportunidade parada além do prazo da etapa aparece em destaque.

## Proposta com aceite online

1. O comercial monta a proposta a partir de um plano (ou plano sob medida), módulos, limites, preço e **validade da proposta**.
2. O cliente recebe um link, vê a proposta e aceita (ou pede ajuste) sem precisar de conta.
3. O aceite grava: versão da proposta, hash SHA-256 do conteúdo, nome e e-mail de quem aceitou, IP, data e hora (UTC). Mesmo cuidado do aceite de termos em [COMPLIANCE.md](../COMPLIANCE.md).
4. Aceite cria o cliente, a assinatura e o preço negociado com as datas da proposta. Nada é redigitado.

Proposta vencida não pode ser aceita; o comercial renova.

## Indicação

- Cada cliente tem um link ou código de indicação.
- A indicação entra no funil com a origem marcada.
- A recompensa (desconto, mês grátis, comissão) é regra do dono, aplicada só quando o indicado paga a primeira fatura (ou passa do período que o dono definir), registrada como preço negociado ou crédito com validade.

## Alerta de risco de cancelamento

Sinais que o sistema já tem, combinados num indicador por cliente:

| Sinal | Exemplo |
| --- | --- |
| Uso caindo | Logins ou ações-chave 40% abaixo da média das últimas semanas |
| Módulo contratado sem uso | 30 dias sem usar um módulo pago |
| Inadimplência ou cartão recusado | Régua em andamento |
| Suporte | Muitos chamados, ou chamado com nota ruim |
| Usuário-chave saiu | O dono ou o administrador foi desativado |
| Renovação ou reajuste perto | 30 dias antes |

O alerta cria uma tarefa para o Comercial com o motivo. Os pesos e limites são do dono; comece simples e ajuste com o histórico de quem cancelou de verdade.

## Custo e margem por cliente

Para cada cliente, por mês:

| Custo | De onde vem |
| --- | --- |
| Infraestrutura | Armazenamento e processamento proporcionais ao uso |
| Envios | E-mails, WhatsApp e SMS enviados |
| Pagamento | Taxas do provedor sobre as faturas dele |
| Suporte | Horas de chamados × custo da hora |
| Integrações pagas | APIs cobradas por consulta |

**Margem = (receita − custo) ÷ receita.** Cliente com margem negativa é conversa de reprecificação, não de corte de atendimento.
