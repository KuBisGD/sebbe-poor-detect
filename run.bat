@ECHO OFF
set dir=%~dp0
title sebbe-poor-detect
cd %dir%
php src/main.php
npm start
pause