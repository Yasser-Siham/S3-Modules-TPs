@echo off
setlocal DisableDelayedExpansion
title Push Dev Web vers GitHub
set "PHP_FILES=:(top,glob)les TP Dev_Web/**/*.php"

set "STEP=ouverture du dossier Git"
cd /d "C:\Users\Dell 5400\Desktop\S3_TP_GIT" || goto failed
set "STEP=verification de la branche"
set "BRANCH="
for /f "delims=" %%B in ('git symbolic-ref --quiet --short HEAD') do set "BRANCH=%%B"
if "%BRANCH%"=="main" goto stage
echo [ERREUR] Branche actuelle : "%BRANCH%". Passez sur main.
goto failed

:stage
set "STEP=ajout des fichiers PHP"
git add -A -- "%PHP_FILES%" || goto failed

set "STEP=verification des changements"
git diff --cached --quiet -- "%PHP_FILES%"
if errorlevel 2 goto failed
if not errorlevel 1 goto push

set "STEP=creation du commit"
set "COMMIT_MESSAGE="
set /p "COMMIT_MESSAGE=Message du commit (Entree pour le message par defaut) : "
if not defined COMMIT_MESSAGE set "COMMIT_MESSAGE=Mettre a jour les exercices PHP"
powershell.exe -NoProfile -Command "$OutputEncoding = [Text.UTF8Encoding]::new($false); $env:COMMIT_MESSAGE | git commit --only -F - -- $env:PHP_FILES; exit $LASTEXITCODE"
if errorlevel 1 goto failed

:push
set "STEP=envoi vers GitHub"
git push origin main || goto failed
echo [OK] Push termine.
set /p "WAIT=Appuyez sur Entree pour fermer. "
exit /b 0

:failed
echo [ERREUR] Etape : %STEP%.
echo Lisez le message Git affiche ci-dessus.
set /p "WAIT=Appuyez sur Entree pour fermer. "
exit /b 1
