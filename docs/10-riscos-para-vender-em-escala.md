# Riscos para vender em escala

Com 5 clientes, quase tudo se resolve no braço. Com 100, cada risco abaixo vira um incidente, um prejuízo ou um cliente perdido. Use a lista antes de acelerar as vendas: para cada item, escreva o que você já tem e o que falta.

| # | Risco | O que acontece | Como se proteger |
| --- | --- | --- | --- |
| 1 | **Vazamento de segredos e certificados** | Chaves de pagamento ou certificados de clientes expostos | Cofre, chave mestra fora do servidor, nada no Git, rotação ensaiada ([COMPLIANCE.md](../COMPLIANCE.md), seções 3 e 10) |
| 2 | **Erro de cálculo com responsabilidade** | Um número errado (imposto, folha, cobrança) gera multa para o cliente, e ele cobra de você | Limite de responsabilidade no contrato; conferência humana antes do envio; registro de **qual regra e qual versão** gerou cada número |
| 3 | **Bloqueio por fontes oficiais** | Consultas demais e o órgão bloqueia o CNPJ do cliente | Fila central com ritmo, respeito às notas técnicas ([COMPLIANCE.md](../COMPLIANCE.md), seção 11) |
| 4 | **Backup que não restaura** | Perda de dados de todos os clientes de uma vez | Backup externo cifrado, restauração testada todo mês, RPO e RTO escritos ([09-hospedagem.md](09-hospedagem.md)) |
| 5 | **Mudança de lei e de leiaute** | Reforma Tributária, nota técnica nova, regra nova: o sistema para de funcionar ou calcula errado | Alguém responsável por acompanhar; regras versionadas por data de vigência; homologação antes da data |
| 6 | **Arquitetura de um servidor só** | Um servidor cai e todos os clientes param | Monitoramento externo, plano de volta; ao crescer, separar banco, arquivos e aplicação |
| 7 | **Migração em muitos bancos** | Com um banco por cliente, cada mudança roda N vezes e uma falha deixa clientes em versões diferentes | Migrações reversíveis, rodadas em lote com relatório; ou banco único com `tenant_id` ([02-multi-cliente.md](02-multi-cliente.md)) |
| 8 | **Armazenamento crescente** | Arquivos fiscais guardados por anos enchem o disco e o custo sobe | Armazenamento de objetos, custo por cliente medido, uso justo no contrato ([04-planos-e-modulos.md](04-planos-e-modulos.md)) |
| 9 | **Sem monitoramento externo** | O sistema cai de madrugada e você descobre pelo cliente | Monitor externo do site, das tarefas agendadas, da fila e dos webhooks, avisando a Operação |
| 10 | **Publicação com parada** | Cada atualização derruba o sistema ou quebra algo em produção | Homologação igual à produção, publicação sem parada, volta rápida para a versão anterior |
| 11 | **Custo variável sem controle** | Cliente grande usa muito envio, armazenamento ou API paga e dá prejuízo | Custo e margem por cliente, teto de uso justo, preço por uso onde fizer sentido |
| 12 | **Integrações com outros sistemas** | O cliente precisa falar com o ERP, o banco ou o sistema de folha dele; cada integração é um projeto | Catálogo de integrações oficiais, API pública, cobrança de integração sob medida |
| 13 | **Importação de concorrentes** | O cliente quer trocar, mas trazer os dados do sistema antigo é trabalho manual | Importadores para os formatos mais comuns (planilha, exportação dos concorrentes), implantação guiada |
| 14 | **Suporte que não escala** | O dono atende todo mundo pelo WhatsApp e para de vender e desenvolver | Central de ajuda, chamados com prazo, implantação guiada ([08-operacao-e-comunicacao.md](08-operacao-e-comunicacao.md)) |
| 15 | **API** | Clientes pedem acesso por API; sem regras, um script derruba o sistema | Chaves por cliente, limite de requisições, documentação, versão da API |
| 16 | **Abuso do teste grátis** | A mesma pessoa cria contas novas para nunca pagar, ou usa o teste para gastar recursos | Teste com limites, verificação de e-mail ou documento, sinal de contas repetidas |
| 17 | **Dependência de uma pessoa só** | Só o dono sabe publicar, restaurar backup ou mexer na cobrança | Roteiros escritos para as operações críticas, segunda pessoa treinada, acessos guardados num cofre da empresa |

Nenhum desses itens precisa estar resolvido no primeiro cliente. Todos precisam ter **dono e data** antes de investir em vender para muitos.
