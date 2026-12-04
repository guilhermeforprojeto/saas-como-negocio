# 4. Planos, módulos e limites

Plano em arquivo de configuração funciona até o primeiro cliente pedir "o plano básico, mas com aquele módulo a mais e um desconto por 6 meses". Daí em diante, tudo vem do **banco**, com histórico.

## Catálogo de módulos

Cada módulo do produto é um registro:

| Campo | Exemplo |
| --- | --- |
| Código | `captura_nfse` |
| Nome e descrição comercial | "Captura de NFS-e" |
| Situação | `em_desenvolvimento` · `beta` · `liberado` · `descontinuado` |
| À venda | sim / não (um módulo pode estar liberado e não estar à venda, ou estar em beta só para convidados) |
| Limites que ele usa | "empresas atendidas", "documentos por mês" |
| Depende de | outros módulos |

O sistema verifica sempre **o módulo**, nunca o nome do plano: `cliente.tem_modulo("captura_nfse")`, e não `if plano == "pro"`.

## Plano = pacote de módulos + limites + preço

Um plano lista os módulos incluídos, os limites (usuários, empresas, armazenamento, envios) e o preço. Ele é a **regra geral**.

### Exceção por cliente

Para cada cliente e módulo, três estados:

| Estado | Efeito |
| --- | --- |
| Seguir o plano | Vale o que o plano diz (padrão) |
| Liberar | O cliente tem o módulo mesmo que o plano não inclua (cortesia, teste, venda avulsa) |
| Bloquear | O cliente não tem o módulo mesmo que o plano inclua (inadimplência de módulo, pedido do cliente) |

O mesmo vale para limites: o cliente pode ter um limite próprio acima ou abaixo do plano.

### Preço negociado com validade

Desconto ou preço especial é um registro com **valor, início, fim, quem aprovou e motivo**. Ao vencer, volta o preço do plano, e o cliente é avisado antes (régua em [05-cobranca.md](05-cobranca.md)).

## Versões do plano

Mudar o preço ou o conteúdo de um plano cria uma **versão nova**; a antiga não é editada.

- Quem já assina **mantém a versão e o valor até a renovação** (ou até a data que o contrato definir).
- Clientes novos entram na versão nova.
- **Antes de salvar**, a tela mostra o impacto: quantos clientes estão na versão atual, quanto o MRR muda na renovação, quem perde ou ganha módulos.
- Migrar clientes antigos para a versão nova é uma ação separada, em lote, com aviso prévio.

## Uso contra limite

- O sistema mede o uso de cada limite por cliente (de preferência todo dia, guardando o histórico).
- **80%:** aviso ao dono do cliente (e ao comercial, se for oportunidade de upgrade).
- **100%:** a decisão de negócio é uma destas, por limite: bloquear o novo e mostrar "faça upgrade", cobrar excedente, ou tolerar por um período e avisar.
- Nunca um erro seco: a tela explica o limite, o uso e o que fazer.

## Menus que vendem: o que o cliente vê sem ter acesso

Os módulos não precisam de nome comercial para aparecer. **Todos os menus ficam visíveis**; o que muda é a tela ao clicar:

| Situação do módulo para o cliente | A tela mostra |
| --- | --- |
| Liberado no plano ou por exceção | O módulo funcionando |
| Liberado no catálogo, fora do plano dele | "Isso não está no seu plano." + **Tem interesse? Fale com a gente** |
| Em desenvolvimento ou beta fechado | "Em desenvolvimento." + **Tem interesse? Fale com a gente** |

1. O texto e o contato (WhatsApp, e-mail, link de agenda) são **editáveis no painel da plataforma**, por situação, sem deploy.
2. Botão opcional **"Tenho interesse"**: com um clique vira uma oportunidade no funil comercial, com cliente, módulo e data ([07-comercial.md](07-comercial.md)). Interesse em módulo em desenvolvimento também mostra o que priorizar.
3. Nunca mostre dado real nessa tela; nada de "prévia" do módulo com dados do cliente.

## Custo variável e uso justo

Alguns módulos custam a você **por uso**: armazenamento, e-mails e WhatsApp enviados, consultas a APIs pagas, processamento.

1. Meça esse custo **por cliente** ([07-comercial.md](07-comercial.md), "Custo e margem por cliente").
2. Todo plano "ilimitado" tem um **teto de uso justo** escrito no contrato (ex.: até X GB ou X envios por mês), para um cliente grande não dar prejuízo.
3. Acima do teto: conversa comercial (plano maior, pacote extra ou excedente cobrado), nunca corte sem aviso.

## Plano sob medida

Para cliente grande: um plano marcado como **privado** (não aparece na vitrine), criado a partir de um plano base, com módulos, limites e preço próprios, e com proposta e aceite registrados ([07-comercial.md](07-comercial.md)).

Tabelas sugeridas em [modelo-de-dados.md](modelo-de-dados.md).
