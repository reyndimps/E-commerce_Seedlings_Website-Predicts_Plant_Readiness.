@echo off
cd /d "%~dp0"
echo ====================================================================
echo Starting Plant Readiness Prediction API
echo ====================================================================
echo.
echo Checking Python installation...
python --version
echo.
echo Starting Flask API...
echo Press Ctrl+C to stop the server
echo.
python flask_api.py
pause

