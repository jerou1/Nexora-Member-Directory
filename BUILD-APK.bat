@echo off
cd /d "%~dp0nexora-mobile"
call npx --yes eas-cli@latest login || goto end
call npx --yes eas-cli@latest build --platform android --profile preview
:end
pause
