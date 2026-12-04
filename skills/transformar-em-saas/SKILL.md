---
name: transformar-em-saas
description: Transforma um sistema em SaaS como negócio, em qualquer linguagem e hospedagem. Use quando pedirem para virar SaaS, multi-cliente, multi-empresa, cobrar assinatura, planos e módulos, painel da plataforma, régua de cobrança, reajuste, comercial ou conformidade (LGPD, Marco Civil). Fases de negócio, isolamento por tenant_id, papéis, planos versionados, cobrança com webhook, painel por área, comunicação e hospedagem.
---

# Transformar em SaaS

Referência completa: https://github.com/guilhermeforprojeto/saas-como-negocio (AGENTS.md, docs/, COMPLIANCE.md). Sem internet, siga este resumo.

## Regras

- Adapte o sistema que existe, na stack dele. Não apague dados; mudanças de banco reversíveis; backup antes de produção.
- Lei, prazo ou regra de fornecedor só com fonte oficial; sem fonte, "confirmar com advogado/contador".
- Cliente da requisição vem da sessão. Filtro automático por `tenant_id` (RLS no PostgreSQL ou filtro global na camada de dados), falha fechada, teste de isolamento antes de cliente real.
- Webhook validado e idempotente; acesso pelo estado no banco.
- Preço, desconto, reajuste, régua, carência e planos são decisões do dono: proponha, ele aprova.
- Conta compartilhada: nada toca domínios, e-mails, DNS ou agendamentos de outros projetos.
- Mostre o resultado e espere "ok" a cada fase; registre em `docs/SAAS-PROGRESSO.md`.

## Fases

0. **Negócio:** cliente, dor, modelo de cobrança (módulo, assento, uso, pacote), contrato, métricas (MRR, churn, inadimplência, custo e margem por cliente).
1. **Diagnóstico:** stack, banco e versão (sem suporte = bloqueio), tabelas de cliente e globais, tarefas, hospedagem, ambientes, backup.
2. **Multi-cliente:** `tenant_id` + backfill + filtro automático + teste de isolamento.
3. **Papéis:** equipe da plataforma por área (operação, financeiro, comercial, marketing, sistema) com 2FA; dono, administrador e membro com perfis (só consulta, opera, analisa e libera); contato externo em portal separado, desligado junto com o módulo; modo suporte com motivo e tempo; regras de entrada configuráveis (2º passo sempre na plataforma, código por e-mail após N dias por navegador, autenticador como opção), travas ligadas só no fim.
4. **Planos e módulos:** catálogo no banco (situação e "à venda"), plano versionado (quem assina mantém o valor até renovar; mostrar impacto antes de salvar), exceção por cliente (seguir, liberar, bloquear), preço negociado com validade, uso contra limite com aviso em 80%, plano sob medida; todos os menus visíveis, sem acesso mostra "não está no seu plano"/"em desenvolvimento" + "Tem interesse?" (vira lead); custo variável e teto de uso justo.
5. **Cobrança:** Asaas (`asaas-access-token`), Mercado Pago (`x-signature`), Stripe (`Stripe-Signature`); ciclo trial → ativa → inadimplente → suspensa → cancelada → quarentena → expurgada; régua automática; reajuste anual por índice (só contratos de 1 ano ou mais) com aviso 30 dias antes; troca de plano proporcional (upgrade na hora, downgrade na renovação); Pix Automático (só PJ com CNPJ ativo; pagador define teto e cancela quando quiser); conciliação diária; chargeback para revisão humana; alerta de falha do webhook; impostos e Reforma Tributária com o contador.
6. **Painel da plataforma:** chave de área perto do Sair; identidade por ambiente (cor, nome, título da aba), selo local/homologação, faixa do modo suporte com tempo restante; tema claro e escuro; auditoria.
7. **Comercial:** funil, proposta com aceite online (hash, IP, data), indicação, alerta de risco de cancelamento, custo e margem por cliente.
8. **Comunicação:** central de notificações com preferências por canal e críticos fixos; serviço separado de marketing; descadastro em um clique; provedor de e-mail com SPF, DKIM e DMARC; WhatsApp só pela API oficial; seletor de empresas (busca, recentes, favoritas, próxima com pendência, empresa no endereço); central de ajuda, chamados com prazo, implantação guiada.
9. **Conformidade:** retenção, protocolo só de inserção, cofre de certificados, LGPD, exportação e expurgo; IP de cabeçalho só via proxy; localização por base local; tela de acessos recentes; incidente: avisar o cliente controlador antes dos 3 dias úteis da ANPD (Res. CD/ANPD 15/2024); autorização do titular junto do certificado; termos, limite de responsabilidade, DPA, SLA, suboperadores e security.txt antes do 1º pagamento; rotação de chaves, pentest, dependências; fontes oficiais por fila central respeitando 429/Retry-After e notas técnicas.
10. **Hospedagem:** três ambientes, backup restaurado, monitoramento, deploy com volta; mudança de ambiente com ensaio e plano de volta.
11. **Segurança:** https://github.com/guilhermeforprojeto/seguranca-com-ia no modo SaaS.
12. **Antes de escalar:** docs/10-riscos-para-vender-em-escala.md, cada risco com dono e data.

Comece pela fase 0.
