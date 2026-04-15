# =============================================================================
# SIG-CEEAC — Installation et démarrage de GeoServer 2.25.x (standalone)
# Port : 8090 (8080 est occupé par ManageEngine ServiceDesk Plus)
# =============================================================================
# Usage :  powershell -ExecutionPolicy Bypass -File setup-geoserver.ps1
# =============================================================================

param(
    [string]$GeoServerVersion = "2.25.2",
    [string]$InstallDir       = "C:\geoserver",
    [int]   $Port             = 8090
)

$ErrorActionPreference = "Stop"

# ── Java ─────────────────────────────────────────────────────────────────────
# Utilise le JRE de ManageEngine s'il n'y en a pas d'autre
$javaExe = $null
$candidates = @(
    "C:\Program Files\Java\jdk-17\bin\java.exe",
    "C:\Program Files\Eclipse Adoptium\jdk-17*\bin\java.exe",
    "C:\Program Files\Microsoft\jdk-17*\bin\java.exe",
    "C:\Program Files\ManageEngine\ServiceDesk\jre\bin\java.exe"
)
foreach ($c in $candidates) {
    $found = Get-Item $c -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($found) { $javaExe = $found.FullName; break }
}
if (-not $javaExe) {
    Write-Error "Java introuvable. Installez Java 11+ (https://adoptium.net/) et relancez."
    exit 1
}
Write-Host "Java : $javaExe" -ForegroundColor Cyan

# ── Téléchargement ───────────────────────────────────────────────────────────
$zipName = "geoserver-$GeoServerVersion-bin.zip"
$zipUrl  = "https://sourceforge.net/projects/geoserver/files/GeoServer/$GeoServerVersion/$zipName/download"
$zipPath = "$env:TEMP\$zipName"

if (-not (Test-Path "$InstallDir\start.jar")) {
    Write-Host "Téléchargement de GeoServer $GeoServerVersion..." -ForegroundColor Yellow

    if (-not (Test-Path $zipPath)) {
        Invoke-WebRequest -Uri $zipUrl -OutFile $zipPath -UseBasicParsing
    }

    Write-Host "Extraction vers $InstallDir ..." -ForegroundColor Yellow
    New-Item -ItemType Directory -Force -Path $InstallDir | Out-Null
    Expand-Archive -Path $zipPath -DestinationPath $env:TEMP\gs_extract -Force

    # Le zip contient un sous-dossier geoserver-X.Y.Z
    $inner = Get-ChildItem "$env:TEMP\gs_extract" -Directory | Select-Object -First 1
    Copy-Item "$($inner.FullName)\*" -Destination $InstallDir -Recurse -Force
    Remove-Item "$env:TEMP\gs_extract" -Recurse -Force
    Remove-Item $zipPath -Force
}

# ── Port ─────────────────────────────────────────────────────────────────────
$jettyXml = "$InstallDir\etc\jetty.xml"
if (Test-Path $jettyXml) {
    (Get-Content $jettyXml) `
        -replace '<Set name="port"><Property name="jetty.http.port" deprecated="jetty.port" default="8080"/></Set>',
                 "<Set name=""port""><Property name=""jetty.http.port"" deprecated=""jetty.port"" default=""$Port""/></Set>" |
        Set-Content $jettyXml
}
$httpIni = "$InstallDir\start.d\http.ini"
if (Test-Path $httpIni) {
    (Get-Content $httpIni) -replace '^#?\s*jetty\.http\.port=.*', "jetty.http.port=$Port" |
        Set-Content $httpIni
}

# ── Démarrage ────────────────────────────────────────────────────────────────
Write-Host ""
Write-Host "Démarrage de GeoServer sur http://localhost:$Port/geoserver ..." -ForegroundColor Green
Write-Host "  Identifiants par défaut : admin / geoserver" -ForegroundColor Green
Write-Host "  Appuyez sur Ctrl+C pour arrêter." -ForegroundColor Gray
Write-Host ""

Set-Location $InstallDir
& $javaExe -DGEOSERVER_DATA_DIR="$InstallDir\data_dir" `
           -Djetty.http.port=$Port `
           -jar "$InstallDir\start.jar"
