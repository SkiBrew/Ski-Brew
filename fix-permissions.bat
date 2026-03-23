@echo off
echo ================================================
echo  Ski Brew POS - Fix Image Upload Permissions
echo  Run this as Administrator
echo ================================================
echo.

set FOLDER=C:\inetpub\wwwroot\skibrew-pos\public\images\products

echo Setting permissions on: %FOLDER%
echo.

REM Grant full control to IIS_IUSRS (covers all app pools)
icacls "%FOLDER%" /grant "IIS_IUSRS:(OI)(CI)F" /T /Q

REM Grant full control to IUSR (anonymous user)
icacls "%FOLDER%" /grant "IUSR:(OI)(CI)F" /T /Q

REM Grant full control to the specific app pool (change name if different)
icacls "%FOLDER%" /grant "IIS AppPool\Ski-Brew POS:(OI)(CI)F" /T /Q

echo.
echo Done! Permissions set with inheritance.
echo New uploaded images will now be readable automatically.
echo.
pause
