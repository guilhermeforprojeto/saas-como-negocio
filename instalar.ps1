# Instala a skill /transformar-em-saas no Claude Code (para todos os projetos).
# Uso: powershell -ExecutionPolicy Bypass -File instalar.ps1            -> %USERPROFILE%\.claude\skills\transformar-em-saas
#      powershell -ExecutionPolicy Bypass -File instalar.ps1 -Projeto   -> .\.claude\skills\transformar-em-saas
param([switch]$Projeto)
$ErrorActionPreference = "Stop"

$origem = Join-Path $PSScriptRoot "skills\transformar-em-saas\SKILL.md"
if (-not (Test-Path $origem)) { Write-Host "Nao achei skills\transformar-em-saas\SKILL.md. Rode a partir do repositorio clonado."; exit 1 }

if ($Projeto) { $destino = Join-Path (Get-Location) ".claude\skills\transformar-em-saas" }
else { $destino = Join-Path $env:USERPROFILE ".claude\skills\transformar-em-saas" }

New-Item -ItemType Directory -Force -Path $destino | Out-Null
Copy-Item $origem (Join-Path $destino "SKILL.md") -Force
Write-Host "Skill instalada em $destino"
Write-Host "Abra o Claude Code no seu projeto e digite: /transformar-em-saas"
