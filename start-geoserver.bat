@echo off
:: ============================================================
:: SIG-CEEAC — Démarrer GeoServer (port 8090)
:: ============================================================
:: Si GeoServer est déjà installé dans C:\geoserver, lance-le.
:: Sinon exécute d'abord :
::   powershell -ExecutionPolicy Bypass -File setup-geoserver.ps1
:: ============================================================

set GEOSERVER_HOME=C:\geoserver
set JAVA_EXE="C:\Program Files\ManageEngine\ServiceDesk\jre\bin\java.exe"
set PORT=8090

if not exist "%GEOSERVER_HOME%\start.jar" (
    echo GeoServer non installe dans %GEOSERVER_HOME%.
    echo Lancez d abord : powershell -ExecutionPolicy Bypass -File setup-geoserver.ps1
    pause
    exit /b 1
)

echo Demarrage de GeoServer sur http://localhost:%PORT%/geoserver ...
echo Identifiants : admin / geoserver
echo.

cd /d "%GEOSERVER_HOME%"
%JAVA_EXE% -DGEOSERVER_DATA_DIR="%GEOSERVER_HOME%\data_dir" ^
            -Djetty.http.port=%PORT% ^
            -jar "%GEOSERVER_HOME%\start.jar"
