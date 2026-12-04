# Copia o projeto PHP do Ubuntu (WSL) para o Google Drive.
# Uso no Windows (PowerShell):
#   powershell -ExecutionPolicy Bypass -File "\\wsl.localhost\Ubuntu-26.04\var\www\msoft\scripts\backup_para_drive.ps1"
# ATENCAO: NAO e espelho (sem /MIR ou /PURGE) — nunca apaga nada no destino.
# O Drive guarda material so dele (traces/, tutoriais/, CHANGELOG.md); um
# espelho apagaria tudo isso a cada execucao (aconteceu em 03/12/2026).
$origem  = '\\wsl.localhost\Ubuntu-26.04\var\www\msoft'
$destino = 'H:\Meu Drive\Msoft-PHP'

if (-not (Test-Path $origem)) {
    Write-Host "Projeto nao encontrado em $origem. O Ubuntu (WSL) esta instalado?" -ForegroundColor Red
    exit 1
}
if (-not (Test-Path 'H:\')) {
    Write-Host 'Disco H: (Google Drive) nao encontrado.' -ForegroundColor Red
    exit 1
}

robocopy $origem $destino /E /R:2 /W:2 /NFL /NDL /NP /XD .git certs | Out-Host
if ($LASTEXITCODE -ge 8) {
    Write-Host "Backup FALHOU (codigo $LASTEXITCODE)." -ForegroundColor Red
    exit 1
}
Write-Host "Backup concluido em $destino ($(Get-Date -Format 'dd/MM/yyyy HH:mm:ss'))." -ForegroundColor Green
