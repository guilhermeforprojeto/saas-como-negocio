# COMPLIANCE.md — Conformidade legal, segurança jurídica e LGPD

Como os requisitos fiscais, civis, trabalhistas, do Marco Civil da Internet e da LGPD entram no código, no banco multi-cliente e na hospedagem de um SaaS brasileiro rodando em **cPanel**.

> **Leia antes:** os prazos abaixo são o ponto de partida mais comum, não parecer jurídico. Cada atividade (contabilidade, saúde, educação, RH…) tem regras próprias. Confirme com contador e advogado e ajuste a matriz no `config` do seu sistema.

Os exemplos citam um SaaS para escritórios contábeis (XMLs fiscais, certificado A1, GED de departamento pessoal) porque é o caso mais exigente. Num SaaS de outro ramo, mantenha as categorias que se aplicam e apague o resto.

---

## 1. Matriz de retenção, parametrizável

Todo arquivo e registro sensível tem uma `categoria_retencao`, sempre com `tenant_id`. Os prazos ficam numa tabela ou num `config/retencao.php`, nunca espalhados pelo código.

| Categoria | Prazo padrão sugerido | Base | Regra técnica |
| --- | --- | --- | --- |
| `FISCAL_XML` (NF-e, NFS-e, CT-e, eventos, cancelamentos, recibos SPED/EFD-Reinf) | **6 anos** (5 anos contados de 1º de janeiro do ano seguinte, mais o ano corrente) | CTN, arts. 173 e 174 | Guardar o **XML original assinado**, nunca só o PDF/DANFE. Sem exclusão definitiva (*hard delete*) |
| `PROTOCOLO_DIGITAL` (comprovantes de envio, entrega e leitura) | **10 anos** | Código Civil, art. 205 (prescrição geral) | Tabela só de inserção (append-only) + hash SHA-256 (seção 2) |
| `DP_SST` (folha, holerites, PPP, LTCAT, ASO, atestados) | **Indeterminado** por padrão (há documentos com guarda de 20 anos ou mais) | Legislação trabalhista e previdenciária | `expurgo_automatico = false`; acesso só por papel autorizado, com log de cada leitura |
| `GED_GERAL` (contábil, societário, financeiro) | **10 anos**, ajustável por pasta | Código Civil / societário | Exclusão lógica (*soft delete*) só pelo admin do cliente; respeita `legal_hold` |
| `LOGS_ACESSO` (login, sessão, impersonate) | **Mínimo 6 meses**; sugerido **13 meses** pela margem judicial | Marco Civil da Internet, art. 15 | IP, porta lógica de origem (quando disponível), data e hora em UTC, User-Agent. Separados dos logs de debug |

### Porta lógica de origem

Com CGNAT, vários usuários compartilham o mesmo IPv4. O STJ já decidiu que provedores de aplicação devem guardar e fornecer a porta lógica de origem associada ao IP, e o regulamento do Marco Civil foi alterado em 2026 (Decreto 12.975/2026) para prever a guarda da porta quando necessária para identificar o terminal.

**No cPanel:** a porta só chega ao PHP se o servidor ou o proxy a repassar (`$_SERVER['REMOTE_PORT']` atrás de proxy é a porta do proxy, não do usuário). Grave quando houver; com Cloudflare na frente, avalie com a hospedagem como obter. Registre na sua política que a porta é guardada "quando tecnicamente disponível".

---

## 2. Protocolo digital com força probatória

Para comprovar entrega de documentos, guias e obrigações (MP 2.200-2/2001, Lei 14.063/2020 e regras de prova do CPC):

1. **Só inserção:** a tabela `protocolo_eventos` tem *triggers* que impedem `UPDATE` e `DELETE`, inclusive pelo próprio sistema. SQL pronto em [`exemplos/laravel/database/sql/protocolo_append_only.sql`](exemplos/laravel/database/sql/protocolo_append_only.sql).
   - **cPanel:** criar trigger exige o privilégio `TRIGGER` e, com log binário ligado, o MySQL pode exigir mais. Se a hospedagem recusar, a trava fica no app (model que lança exceção em update/delete) **e** numa cadeia de hashes (cada linha guarda o hash da anterior), que denuncia qualquer alteração feita direto no banco.
2. **Integridade:** SHA-256 do arquivo exato no envio e conferência de novo no download.
3. **Identificação:** IP, porta lógica (quando disponível) e User-Agent de cada evento.
4. **Tempo:** gravar sempre em UTC (`DATETIME(6)` em UTC no MySQL) e guardar o fuso do evento. Servidor sincronizado por NTP é responsabilidade da hospedagem; confirme com ela.
5. **Rastreio do envio:** guardar o corpo bruto dos webhooks do provedor de e-mail ou WhatsApp (`ENVIADO`, `ENTREGUE`, `LIDO`, `BAIXADO`, `FALHOU`).
6. **Certidão de protocolo:** exportação em PDF e JSON com dados do documento, hash, cadeia de eventos e um código de verificação.

---

## 3. Cofre de certificados digitais A1 (`.pfx` / `.p12`)

- **Criptografia autenticada:** certificado e senha cifrados com **AES-256-GCM** (IV de 96 bits único por arquivo, tag de 128 bits) antes de gravar. Em PHP: `openssl_encrypt($dados, 'aes-256-gcm', $chave, OPENSSL_RAW_DATA, $iv, $tag)`.
- **Chave mestra fora do alcance:** `CERT_VAULT_MASTER_KEY` no `.env`, que fica **fora** da pasta pública e **fora** do repositório. Interface `ProvedorDeChaves` no código, para trocar depois por um cofre externo (AWS KMS, HashiCorp Vault) sem mexer no resto.
  - **cPanel:** a chave e os dados ficam no mesmo servidor; é o limite da hospedagem compartilhada. Para certificados de muitos clientes, considere um cofre externo desde o início.
- **Só em memória e pelo tempo mínimo:** o certificado decifrado existe só durante a assinatura ou o handshake mTLS (Portal Nacional NFS-e, prefeituras, EFD-Reinf). Em PHP, descarte a variável (`sodium_memzero()` quando possível) no `finally`.
- **Sem extração:** não existe rota nem botão, nem para o Super Admin, que devolva o `.pfx` ou a senha. Permitido: enviar ou substituir, ler dados públicos (CNPJ titular, emissor, validade) e revogar ou excluir, com log.

---

## 4. LGPD multi-cliente e papéis

- **Isolamento:** toda consulta filtra por `tenant_id` pelo *global scope* ([`docs/03-multi-tenant.md`](docs/03-multi-tenant.md)). O MySQL não tem Row-Level Security; por isso os **testes de isolamento** são obrigatórios antes de cada deploy.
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
   - Mantém leitura e libera o botão **Exportar tudo** para o admin do cliente e para o Super Admin.
2. **Pacote de portabilidade** (job agendado pelo cron, tabela `exportacoes_tenant`):
   - Arquivo compactado organizado por tipo (ex.: `/xmls/{cnpj}/{ano-mes}/`, `/documentos/{empresa}/{departamento}/`, `/protocolos/certidoes/`, `/cadastros/` em JSON/CSV) com manifesto `checksums.sha256`.
   - Log de quem gerou e quem baixou.
   - **cPanel:** pacotes grandes estouram tempo de execução e espaço; gere em partes pelo cron e guarde o pacote em storage externo com link temporário.
3. **Expurgo definitivo (`expurgada`):**
   - Só depois do fim da quarentena **e** com `legal_hold = false`.
   - Apaga arquivos e registros do `tenant_id`, preservando o que **você** é obrigado a guardar sobre o próprio assinante (notas fiscais que você emitiu, faturas, contratos, logs legais).
   - Grava um registro imutável em `certificados_expurgo` com data, escopo e hash do lote apagado.

---

## 6. O que muda por ser cPanel

| Requisito | Em infraestrutura própria | No cPanel |
| --- | --- | --- |
| Arquivos imutáveis (WORM / Object Lock) | Storage com Object Lock | O disco do cPanel não tem. Envie arquivos fiscais para storage externo com bloqueio (S3, Cloudflare R2, Backblaze B2) ou mantenha bloqueio lógico + backup externo diário |
| Isolamento no banco | Postgres com RLS | MySQL sem RLS: *global scope* + testes obrigatórios |
| Worker de exportação/expurgo | Processo contínuo | Cron por minuto + `schedule:run` + fila `database` |
| Cofre de chaves | KMS / Vault | `.env` fora da pasta pública; interface pronta para cofre externo |
| Relógio | NTP próprio | NTP da hospedagem: confirme com o suporte |
| Logs de acesso por 13 meses | Storage de logs | Tabela própria (os logs do servidor no cPanel giram em dias) |

---

## 7. Checklist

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
- [ ] Backup externo diário testado com restauração.
