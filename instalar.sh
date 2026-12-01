#!/usr/bin/env bash
# Instala a skill /transformar-em-saas no Claude Code (para todos os projetos).
# Uso: bash instalar.sh            -> ~/.claude/skills/transformar-em-saas
#      bash instalar.sh --projeto  -> ./.claude/skills/transformar-em-saas (só este projeto)
set -euo pipefail

ORIGEM="$(cd "$(dirname "$0")" && pwd)/skills/transformar-em-saas"
if [[ "${1:-}" == "--projeto" ]]; then
  DESTINO="./.claude/skills/transformar-em-saas"
else
  DESTINO="$HOME/.claude/skills/transformar-em-saas"
fi

[[ -f "$ORIGEM/SKILL.md" ]] || { echo "❌ Não achei skills/transformar-em-saas/SKILL.md. Rode a partir do repositório clonado."; exit 1; }

mkdir -p "$DESTINO"
cp "$ORIGEM/SKILL.md" "$DESTINO/SKILL.md"
echo "✅ Skill instalada em $DESTINO"
echo "   Abra o Claude Code no seu projeto e digite: /transformar-em-saas"
