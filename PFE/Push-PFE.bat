@echo off
setlocal DisableDelayedExpansion
title Push PFE vers GitHub
set "PFE_PATH=PFE/"
set "EXCLUDE_PUSH=:(exclude,top,literal)PFE/Push-PFE.bat"
set "EXCLUDE_LAUNCHER=:(exclude,top,literal)PFE/run_Notebook2-code.bat"
set "EXCLUDE_CHECKPOINTS=:(exclude,top,glob)PFE/**/.ipynb_checkpoints/**"

set "STEP=ouverture du dossier Git"
cd /d "C:\Users\Dell 5400\Desktop\S3_TP_GIT" || goto failed
set "STEP=verification de la branche"
set "BRANCH="
for /f "delims=" %%B in ('git symbolic-ref --quiet --short HEAD') do set "BRANCH=%%B"
if "%BRANCH%"=="main" goto stage
echo [ERREUR] Branche actuelle : "%BRANCH%". Passez sur main.
goto failed

:stage
set "STEP=ajout des fichiers PFE"
git add -A -- "%PFE_PATH%" "%EXCLUDE_PUSH%" "%EXCLUDE_LAUNCHER%" "%EXCLUDE_CHECKPOINTS%" || goto failed

set "STEP=verification des changements"
git diff --cached --quiet -- "%PFE_PATH%" "%EXCLUDE_PUSH%" "%EXCLUDE_LAUNCHER%" "%EXCLUDE_CHECKPOINTS%"
if errorlevel 2 goto failed
if not errorlevel 1 goto push

set "STEP=creation du commit"
set "COMMIT_MESSAGE="
set /p "COMMIT_MESSAGE=Message du commit (Entree pour le message par defaut) : "
if not defined COMMIT_MESSAGE set "COMMIT_MESSAGE=Mettre a jour le PFE"
powershell.exe -NoProfile -Command "$OutputEncoding = [Text.UTF8Encoding]::new($false); $env:COMMIT_MESSAGE | git commit --only -F - -- $env:PFE_PATH $env:EXCLUDE_PUSH $env:EXCLUDE_LAUNCHER $env:EXCLUDE_CHECKPOINTS; exit $LASTEXITCODE"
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
