<p align="center"><img src="cover.png" alt="SaaS como negócio" width="100%"></p>

# SaaS como negócio

**O que um sistema precisa ter para virar um produto por assinatura de verdade**, em qualquer linguagem e hospedagem: o negócio por trás, clientes isolados, papéis por área, módulos e planos com versão e exceção, cobrança com régua e reajuste, painel da plataforma, comercial, comunicação que chega e conformidade com a LGPD e o Marco Civil. A IA segue as fases com você, no sistema que você já tem.

🇺🇸 [Read in English](README.en.md)

> Antes este repositório se chamava `saas-no-cpanel` e trazia código Laravel para hospedagem cPanel. Agora ele trata do SaaS como negócio, sem amarrar linguagem; o cPanel virou uma opção de hospedagem, com lições reais, em [docs/09-hospedagem.md](docs/09-hospedagem.md).

## Como usar

Abra o seu projeto no Claude Code, Cursor, Codex ou outra IA de código e diga:

```text
Transforme este sistema em SaaS seguindo https://github.com/guilhermeforprojeto/saas-como-negocio
```

Projeto já avançado? Peça a comparação primeiro:

```text
Siga https://github.com/guilhermeforprojeto/saas-como-negocio: me diga, fase por fase, o que este projeto já tem e o que falta.
```

### Ou instale a skill (Claude Code)

```bash
git clone https://github.com/guilhermeforprojeto/saas-como-negocio
cd saas-como-negocio
bash instalar.sh          # Windows: powershell -ExecutionPolicy Bypass -File instalar.ps1
```

Depois, no projeto: `/transformar-em-saas`.

## As fases

| # | Fase | O que entra |
| --- | --- | --- |
| 0 | [Negócio](docs/00-negocio.md) | Quem paga, modelo de cobrança, contrato, métricas, custo e margem por cliente |
| 1 | [Diagnóstico](docs/01-diagnostico.md) | Stack, banco (versão com suporte), hospedagem, ambientes, backup |
| 2 | [Multi-cliente](docs/02-multi-cliente.md) | `tenant_id`, filtro automático, teste de isolamento |
| 3 | [Usuários e papéis](docs/03-usuarios-e-papeis.md) | Equipe da plataforma por área, perfis dentro de "membro", contato externo, regras de entrada e sessão, modo suporte |
| 4 | [Planos e módulos](docs/04-planos-e-modulos.md) | Catálogo no banco, plano versionado, exceção por cliente, preço negociado com validade, aviso em 80%, menus com "Tem interesse?", uso justo |
| 5 | [Cobrança](docs/05-cobranca.md) | Webhooks, ciclo de vida, régua, reajuste anual, troca proporcional, Pix Automático, conciliação diária, impostos |
| 6 | [Painel da plataforma](docs/06-painel-da-plataforma.md) | Chave de área, identidade por ambiente, selo da instalação, tema claro e escuro, auditoria |
| 7 | [Comercial](docs/07-comercial.md) | Funil, proposta com aceite online, indicação, risco de cancelamento |
| 8 | [Operação e comunicação](docs/08-operacao-e-comunicacao.md) | Central de notificações, serviço × marketing, SPF/DKIM/DMARC, WhatsApp oficial, seletor de empresas, suporte em escala |
| 9 | [Conformidade](COMPLIANCE.md) | Retenção, protocolo, certificados, LGPD, IP e acessos, plano de incidente, contratos, segurança contínua, limites de fontes oficiais |
| 10 | [Hospedagem](docs/09-hospedagem.md) | Ambientes, backup, conta compartilhada, lições do cPanel, ida para VPS |
| 11 | Segurança | Revisão com [seguranca-com-ia](https://github.com/guilhermeforprojeto/seguranca-com-ia) |
| 12 | [Riscos para vender em escala](docs/10-riscos-para-vender-em-escala.md) | 17 riscos, cada um com dono e data antes de acelerar as vendas |

Tabelas sugeridas para tudo isso: [docs/modelo-de-dados.md](docs/modelo-de-dados.md).

## O que é decisão sua

Preço, desconto, índice de reajuste, régua de cobrança, carência, conteúdo dos planos, contrato e política de cancelamento. A IA monta as telas e as regras e propõe valores; você aprova.

## Aviso

Não é consultoria jurídica, contábil nem financeira. Prazos de retenção, reajuste e contratos precisam ser confirmados com o seu contador e o seu advogado.

## Créditos e referências

- Skills: [borghei/Claude-Skills](https://github.com/borghei/Claude-Skills) (`saas-scaffolder`), [davila7/claude-code-templates](https://github.com/davila7/claude-code-templates) (`saas-multi-tenant`), [affaan-m/ECC](https://github.com/affaan-m/ECC) (`customer-billing-ops`)
- Boilerplates: [wasp-lang/open-saas](https://github.com/wasp-lang/open-saas), [ixartz/SaaS-Boilerplate](https://github.com/ixartz/SaaS-Boilerplate), [metavert-io/lastsaas](https://github.com/metavert-io/lastsaas)
- Comparação em [docs/boilerplates-e-skills.md](docs/boilerplates-e-skills.md)

## Outros repositórios da série

- [seguranca-com-ia](https://github.com/guilhermeforprojeto/seguranca-com-ia): revisão de segurança antes de abrir para clientes
- [design-sem-cara-de-ia](https://github.com/guilhermeforprojeto/design-sem-cara-de-ia): o design do painel e do site
- [valide-antes-de-programar](https://github.com/guilhermeforprojeto/valide-antes-de-programar): validar a ideia antes de construir
- [kit-economia-de-tokens](https://github.com/guilhermeforprojeto/kit-economia-de-tokens): agente de código mais barato

## Licença

[CC BY 4.0](LICENSE): use, adapte e venda o seu SaaS; só cite este repositório.
