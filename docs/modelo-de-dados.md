# Modelo de dados de referência

Tabelas sugeridas, sem amarrar linguagem nem banco. Nomes e tipos são ponto de partida; adapte ao que já existe. Toda tabela com dado de cliente tem `tenant_id`.

## Clientes e pessoas

```
tenants              id, nome, documento, situacao, trial_ate, carencia_ate, legal_hold, criado_em
usuarios             id, tenant_id (nulo para equipe da plataforma), nome, email, senha_hash, ativo, 2fa
areas_plataforma     usuario_id, area            -- operacao | financeiro | comercial | marketing | sistema
papeis_cliente       usuario_id, tenant_id, papel  -- dono | administrador | membro
perfis               id, tenant_id, nome         -- "Só consulta", "Analisa e libera"
perfil_permissoes    perfil_id, modulo_codigo, permissao   -- ver | criar | editar | liberar | exportar
usuario_perfis       usuario_id, perfil_id
contatos_externos    id, tenant_id, nome, email, ativo, convite_expira_em
contato_modulos      contato_id, modulo_codigo   -- desligado junto com o módulo
```

## Produto, planos e preço

```
modulos              codigo, nome, descricao, situacao, a_venda, depende_de
planos               id, nome, privado
plano_versoes        id, plano_id, versao, preco, periodicidade, vigente_desde, vigente_ate
plano_modulos        plano_versao_id, modulo_codigo
plano_limites        plano_versao_id, limite, valor        -- usuarios, empresas, armazenamento_gb…
assinaturas          id, tenant_id, plano_versao_id, situacao, ciclo_inicio, ciclo_fim,
                     provedor, provedor_assinatura_id, renovacao_em
excecoes_modulo      tenant_id, modulo_codigo, estado, motivo, criado_por, criado_em
                     -- estado: seguir_plano | liberar | bloquear
excecoes_limite      tenant_id, limite, valor, motivo, valido_ate
precos_negociados    tenant_id, valor, inicio, fim, motivo, aprovado_por
uso_diario           tenant_id, limite, data, valor
reajustes            tenant_id, data_base, indice, percentual, valor_antes, valor_depois,
                     avisado_em, aplicado_em, situacao
```

## Cobrança e comunicação

```
faturas              id, tenant_id, valor, vencimento, situacao, provedor_cobranca_id
webhook_eventos      provedor, evento_id (único com provedor), tipo, payload, recebido_em, processado_em
regua_envios         fatura_id, etapa, canal, enviado_em, resultado
notificacoes         id, tenant_id, usuario_id, categoria, critica, titulo, corpo, lida_em
preferencias_canal   usuario_id, categoria, canal, ligado   -- críticas ignoram "ligado = falso"
campanhas            id, tipo (servico | marketing), segmento, agendada_para, enviada_em
descadastros         email, tipo, origem, criado_em
```

## Comercial

```
oportunidades        id, nome, origem, etapa, valor_estimado, proxima_acao_em, responsavel_id
propostas            id, oportunidade_id, versao, conteudo, hash_sha256, valida_ate,
                     aceita_por_nome, aceita_por_email, aceite_ip, aceite_em_utc
indicacoes           tenant_indicador_id, codigo, oportunidade_id, recompensa_aplicada_em
custos_cliente       tenant_id, mes, infraestrutura, envios, pagamento, suporte, integracoes
risco_cancelamento   tenant_id, data, pontuacao, motivos
```

## Auditoria e conformidade

```
auditoria            id, tenant_id, usuario_id, area, acao, antes, depois, motivo, ip, porta, em_utc
sessoes_suporte      id, usuario_plataforma_id, tenant_id, motivo, inicio, expira_em, fim
acessos              id, usuario_id, ip, porta, cidade_aproximada, pais, dispositivo, em_utc, resultado
aceites_termos       usuario_id, documento, versao, hash_sha256, ip, porta, em_utc
protocolo_eventos    só INSERT; ver COMPLIANCE.md
certificados_expurgo tenant_id, escopo, hash_lote, em_utc
```

O `protocolo_eventos` só aceita inserção. No PostgreSQL e no MySQL isso se faz com gatilhos (*triggers*) que recusam `UPDATE` e `DELETE`; se o banco ou a hospedagem não permitir gatilhos, a trava fica na aplicação **e** numa cadeia de hashes (cada linha guarda o hash da anterior), que denuncia alteração feita direto no banco.
