# COMPLIANCE.md: conformidade legal, segurança jurídica e LGPD

Como os requisitos fiscais, civis, trabalhistas, do Marco Civil da Internet e da LGPD entram no produto, no banco multi-cliente e na operação de um SaaS brasileiro, em qualquer linguagem e hospedagem.

> **Leia antes:** os prazos abaixo são o ponto de partida mais comum, não parecer jurídico. Cada atividade (contabilidade, saúde, educação, RH…) tem regras próprias. Confirme com contador e advogado e ajuste a matriz no seu sistema.

Os exemplos citam um SaaS para escritórios contábeis (XMLs fiscais, certificado A1, GED de departamento pessoal) porque é o caso mais exigente. Num SaaS de outro ramo, mantenha as categorias que se aplicam e apague o resto.

---

## 1. Matriz de retenção, parametrizável

Todo arquivo e registro sensível tem uma `categoria_retencao`, sempre com `tenant_id`. Os prazos ficam numa tabela de configuração, nunca espalhados pelo código.

| Categoria | Prazo padrão sugerido | Base | Regra técnica |
| --- | --- | --- | --- |
| `FISCAL_XML` (NF-e, NFS-e, CT-e, eventos, cancelamentos, recibos SPED/EFD-Reinf) | **6 anos** (5 anos contados de 1º de janeiro do ano seguinte, mais o ano corrente) | CTN, arts. 173 e 174 | Guardar o **XML original assinado**, nunca só o PDF/DANFE. Sem exclusão definitiva (*hard delete*) |
| `PROTOCOLO_DIGITAL` (comprovantes de envio, entrega e leitura) | **10 anos** | Código Civil, art. 205 (prescrição geral) | Tabela só de inserção (append-only) + hash SHA-256 (seção 2) |
| `DP_SST` (folha, holerites, PPP, LTCAT, ASO, atestados) | **Indeterminado** por padrão (há documentos com guarda de 20 anos ou mais) | Legislação trabalhista e previdenciária | `expurgo_automatico = false`; acesso só por papel autorizado, com log de cada leitura |
| `GED_GERAL` (contábil, societário, financeiro) | **10 anos**, ajustável por pasta | Código Civil / societário | Exclusão lógica (*soft delete*) só pelo admin do cliente; respeita `legal_hold` |
| `LOGS_ACESSO` (login, sessão, impersonate) | **Mínimo 6 meses**; sugerido **13 meses** pela margem judicial | Marco Civil da Internet, art. 15 | IP, porta lógica de origem (quando disponível), data e hora em UTC, User-Agent. Separados dos logs de debug |

### Porta lógica de origem

Com CGNAT, vários usuários compartilham o mesmo IPv4. O STJ já decidiu que provedores de aplicação devem guardar e fornecer a porta lógica de origem associada ao IP, e o regulamento do Marco Civil foi alterado em 2026 (Decreto 12.975/2026) para prever a guarda da porta quando necessária para identificar o terminal.

**Atrás de proxy ou CDN:** a porta que o servidor vê é a do proxy, não a do usuário. Grave a porta quando o proxy a repassar e registre na sua política que ela é guardada "quando tecnicamente disponível".

---

## 2. Protocolo digital com força probatória

Para comprovar entrega de documentos, guias e obrigações (MP 2.200-2/2001, Lei 14.063/2020 e regras de prova do CPC):

1. **Só inserção:** a tabela `protocolo_eventos` tem *triggers* que impedem `UPDATE` e `DELETE`, inclusive pelo próprio sistema. Campos sugeridos em [docs/modelo-de-dados.md](docs/modelo-de-dados.md).
   - Se o banco ou a hospedagem não permitir gatilhos, a trava fica na aplicação (erro em qualquer tentativa de alterar ou apagar) **e** numa cadeia de hashes (cada linha guarda o hash da anterior), que denuncia qualquer alteração feita direto no banco.
2. **Integridade:** SHA-256 do arquivo exato no envio e conferência de novo no download.
3. **Identificação:** IP, porta lógica (quando disponível) e User-Agent de cada evento.
4. **Tempo:** gravar sempre em UTC, com precisão de microssegundos quando o banco permitir, e guardar o fuso do evento. Servidor sincronizado por NTP é responsabilidade da hospedagem; confirme com ela.
5. **Rastreio do envio:** guardar o corpo bruto dos webhooks do provedor de e-mail ou WhatsApp (`ENVIADO`, `ENTREGUE`, `LIDO`, `BAIXADO`, `FALHOU`).
6. **Certidão de protocolo:** exportação em PDF e JSON com dados do documento, hash, cadeia de eventos e um código de verificação.

---

## 3. Cofre de certificados digitais A1 (`.pfx` / `.p12`)

- **Criptografia autenticada:** certificado e senha cifrados com **AES-256-GCM** (IV de 96 bits único por arquivo, tag de 128 bits) antes de gravar. Use a biblioteca criptográfica padrão da sua linguagem; nunca implemente o algoritmo à mão.
- **Chave mestra fora do alcance:** a chave fica numa variável de ambiente ou cofre, **fora** da pasta pública e **fora** do repositório. Um ponto único no código busca a chave (um "provedor de chaves"), para trocar depois por um cofre externo (AWS KMS, HashiCorp Vault) sem mexer no resto.
  - Em hospedagem compartilhada, chave e dados ficam no mesmo servidor. Para certificados de muitos clientes, use um cofre externo (KMS, Vault) desde o início.
- **Só em memória e pelo tempo mínimo:** o certificado decifrado existe só durante a assinatura ou o handshake mTLS (Portal Nacional NFS-e, prefeituras, EFD-Reinf). Descarte a cópia em memória no fim da operação, inclusive quando der erro.
- **Sem extração:** não existe rota nem botão, nem para a equipe da plataforma, que devolva o `.pfx` ou a senha. Permitido: enviar ou substituir, ler dados públicos (CNPJ titular, emissor, validade) e revogar ou excluir, com log.

---

## 4. LGPD multi-cliente e papéis

- **Isolamento:** toda consulta filtra por `tenant_id` automaticamente ([docs/02-multi-cliente.md](docs/02-multi-cliente.md)), com Row-Level Security no PostgreSQL ou filtro global na camada de dados. Os **testes de isolamento** rodam antes de cada deploy.
- **Quem é quem na LGPD:**
  - **Seu cliente** (a empresa assinante) é **controlador** dos dados que ele coloca no sistema (clientes dele, colaboradores, sócios).
  - **Você** (o SaaS) é **operador** desses dados e **controlador** só dos dados cadastrais e de cobrança do próprio assinante.
  - Isso vai escrito no contrato e no DPA (acordo de tratamento de dados).
- **Dados sensíveis por papel:** pastas ou módulos marcados como sensíveis (ex.: `DP_SST`) não aparecem em lista, busca ou download para papéis sem permissão explícita, e cada visualização gera registro em `acessos_dados_sensiveis`.
- **Aceite versionado:** Termos de Uso, Política de Privacidade e DPA com versão. Quando há versão nova obrigatória, o login para na tela de aceite e grava hash SHA-256 do documento, IP, porta (quando disponível) e data.
- **IA e terceiros:** proibido enviar XMLs, CPFs, folhas ou documentos dos clientes para APIs externas (inclusive de IA) sem contrato de confidencialidade e política de não retenção e não treinamento.

---

## 5. Cancelamento, portabilidade e expurgo

1. **Cancelamento → `quarentena` (padrão 60 dias):**
   - Para importações automáticas, novos envios e disparos.
   - Mantém leitura e libera o botão **Exportar tudo** para o dono do cliente e para a área Operação da plataforma.
2. **Pacote de portabilidade** (tarefa em segundo plano, tabela `exportacoes_tenant`):
   - Arquivo compactado organizado por tipo (ex.: `/xmls/{cnpj}/{ano-mes}/`, `/documentos/{empresa}/{departamento}/`, `/protocolos/certidoes/`, `/cadastros/` em JSON/CSV) com manifesto `checksums.sha256`.
   - Log de quem gerou e quem baixou.
   - Pacotes grandes: gere em partes e guarde em armazenamento externo com link temporário.
3. **Expurgo definitivo (`expurgada`):**
   - Só depois do fim da quarentena **e** com `legal_hold = false`.
   - Apaga arquivos e registros do `tenant_id`, preservando o que **você** é obrigado a guardar sobre o próprio assinante (notas fiscais que você emitiu, faturas, contratos, logs legais).
   - Grava um registro imutável em `certificados_expurgo` com data, escopo e hash do lote apagado.

---

## 6. IP, localização e acessos

### De onde vem o IP do usuário

- **Confie no cabeçalho de IP só quando a requisição vem pelo seu proxy.** Cabeçalhos como `X-Forwarded-For` ou `CF-Connecting-IP` podem ser inventados por qualquer um. Use-os apenas se a conexão chegou do endereço do seu proxy ou CDN (lista de faixas publicada pelo fornecedor); caso contrário, use o IP da própria conexão.
- No `X-Forwarded-For`, o IP do usuário é o último endereço que **não** é de um proxy seu, lendo da direita para a esquerda; nunca simplesmente o primeiro da lista.
- Teste: uma requisição direta ao servidor, com `X-Forwarded-For` falso, tem de ser registrada com o IP real da conexão.

### Localização aproximada sem enviar o IP a terceiros

- Use uma **base de IP instalada no próprio servidor** e consulte localmente. Nada de API externa recebendo o IP de cada login.
- Opção gratuita: **DB-IP Lite** (país e cidade), em MMDB ou CSV, atualizada todo mês, licença CC BY 4.0, que **exige atribuição** ("IP Geolocation by DB-IP", com link) na política de privacidade ou na tela que mostra a localização. O GeoLite2 da MaxMind é alternativa, com conta e licença próprias.
- Atualize a base todo mês por uma tarefa agendada.
- A localização é **aproximada** (cidade, às vezes só o país) e serve para o usuário reconhecer o acesso, não como prova.

### Tela "seus acessos recentes"

Para cada usuário, na área dele:
- Data e hora (no fuso do usuário), cidade aproximada e país, dispositivo e navegador, e se deu certo ou não.
- Sessões ativas, com botão para encerrar cada uma.
- Botão **"Não fui eu"**: encerra todas as sessões, pede troca de senha e gera notificação crítica.
- Login de país ou dispositivo novo dispara aviso crítico ([docs/08-operacao-e-comunicacao.md](docs/08-operacao-e-comunicacao.md)).

Os mesmos registros alimentam os logs de acesso exigidos pelo Marco Civil (seção 1).

---

## 7. Plano de incidente de segurança

Pela LGPD (art. 48) e pela [Resolução CD/ANPD nº 15/2024](https://www.in.gov.br/en/web/dou/-/resolucao-cd/anpd-n-15-de-24-de-abril-de-2024-556243024), quem comunica o incidente à ANPD e aos titulares é o **controlador**, em até **3 dias úteis** da ciência de que o incidente atingiu dados pessoais, quando ele puder causar risco ou dano relevante. A comunicação pode ser completada em até 20 dias úteis.

No SaaS, para os dados que o cliente coloca no sistema, **o controlador é o seu cliente** (seção 4). Então:

1. O contrato e o DPA dizem em quanto tempo **você avisa o cliente**, sempre antes do prazo dele (ex.: 24 horas da ciência), para ele conseguir cumprir os 3 dias úteis.
2. **Lista de ativos sensíveis por cliente**: quais dados, módulos, certificados e integrações cada cliente tem. No incidente, ela mostra quem avisar e o que foi afetado.
3. **Modelo de comunicado** pronto: o que aconteceu, quais dados, quando, o que foi feito, o que o cliente deve fazer, contato.
4. Registro de todo incidente, mesmo os que não precisam ser comunicados.
5. Confirmar com advogado o prazo vigente e se você se enquadra como agente de pequeno porte.

---

## 8. Certificado digital de terceiros

Quando o SaaS usa o certificado da empresa atendida (do cliente do seu cliente) para **consultar** dados em órgãos públicos ou, se o escopo exigir, **assinar e enviar** obrigações:

1. Guarde a **autorização do titular** (procuração, termo de autorização ou contrato) **junto do certificado** no cofre, com escopo e validade.
2. Certificado sem autorização válida não é usado; autorização vencida bloqueia o uso e avisa o cliente.
3. O formato e o alcance da autorização: **confirmar com advogado**.

---

## 9. Contratos antes do primeiro pagamento

Antes de o primeiro cliente pagar, tenha publicados e aceitos (aceite versionado, seção 4):

| Documento | O que diz |
| --- | --- |
| Termos de uso | Regras de uso, pagamento, cancelamento, foro |
| **Limite de responsabilidade** | Até quanto você responde por falha (ex.: valor pago nos últimos 12 meses); revisar com advogado |
| DPA | Controlador × operador, incidente (seção 7), suboperadores, fim do contrato |
| SLA simples | Disponibilidade prometida, prazo de resposta do suporte, o que acontece se falhar |
| Lista de suboperadores | Hospedagem, e-mail, pagamento, WhatsApp, IA: quem são e onde ficam os dados |
| Canal de segurança | Arquivo `/.well-known/security.txt` com e-mail para relatar falhas ([RFC 9116](https://www.rfc-editor.org/rfc/rfc9116)) |

---

## 10. Segurança contínua

1. **Chave mestra fora do servidor** da aplicação (cofre externo) quando houver certificados de muitos clientes (seção 3).
2. **Rotação de chaves ensaiada**: saber trocar a chave mestra e os segredos de provedores sem parar o sistema, testado em homologação.
3. **Teste de invasão externo** antes de vender em escala e depois de mudanças grandes.
4. **Seguro cibernético**: avaliar com corretor quando a base de clientes crescer.
5. **Dependências auditadas**: verificação automática de bibliotecas com falha conhecida a cada publicação.

---

## 11. Consultas a fontes oficiais com limite

Quando o SaaS consulta serviços públicos com regra de uso (ex.: distribuição de documentos fiscais da NF-e), quebrar a regra **bloqueia o CNPJ do cliente**.

1. **Fila central** com ritmo por certificado e por documento; nenhuma tela consulta direto.
2. Respeite as respostas de limite: HTTP `429` com `Retry-After`, e as regras do próprio órgão. Exemplo: na NF-e, a [Nota Técnica 2014.002](https://www.nfe.fazenda.gov.br/portal/listaConteudo.aspx?tipoConteudo=04BIflQt1aY=) manda aguardar **1 hora** quando não há mais documentos (`cStat 137`), e consulta fora da regra recebe `cStat 656` (consumo indevido) e bloqueio de 1 hora.
3. **Vários sistemas consultando o mesmo CNPJ dividem o limite.** Se o cliente usa outro programa para a mesma consulta, um bloqueia o outro: pergunte na implantação.
4. Leia a nota técnica vigente antes de implementar; elas mudam de versão.

---

## 12. Checklist

- [ ] Matriz de retenção configurada e revisada por contador/advogado.
- [ ] XML fiscal original guardado; sem exclusão definitiva.
- [ ] `protocolo_eventos` só aceita inserção (trigger ou trava no app + cadeia de hashes).
- [ ] Logs de acesso com IP, porta (quando disponível), UTC e User-Agent, guardados por pelo menos 6 meses.
- [ ] Certificados A1 cifrados com AES-256-GCM; nenhuma rota devolve o `.pfx` ou a senha.
- [ ] Contrato e DPA definindo controlador e operador.
- [ ] Aceite versionado de termos com hash.
- [ ] Papéis para dados sensíveis, com log de leitura.
- [ ] Nada de dado de cliente em IA de terceiros sem contrato.
- [ ] Fluxo de cancelamento → quarentena → exportação → expurgo com `legal_hold`.
- [ ] IP vindo de cabeçalho só quando a conexão chega pelo proxy.
- [ ] Localização aproximada por base local, com a atribuição exigida pela licença.
- [ ] Tela "seus acessos recentes" com encerrar sessões e "Não fui eu".
- [ ] Plano de incidente: prazo de aviso ao cliente no DPA, lista de ativos sensíveis por cliente, modelo de comunicado.
- [ ] Autorização do titular guardada junto de cada certificado de terceiro.
- [ ] Termos, limite de responsabilidade, DPA, SLA, suboperadores e `security.txt` publicados antes do primeiro pagamento.
- [ ] Rotação de chaves ensaiada, teste de invasão externo, dependências auditadas.
- [ ] Consultas a fontes oficiais por fila central, respeitando limites e notas técnicas.
- [ ] Backup externo diário testado com restauração.
