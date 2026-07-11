@echo off
setlocal enabledelayedexpansion

:: Configuration - modify these values before running
set "oldString=Ultimate "
set "newString=PS "
set "fileExtensions=*.php *.html *.js *.css"  :: Space-separated list
set "excludeFolders=vendor node_modules"      :: Space-separated list

:: Create temporary PowerShell script
echo $oldString = '%oldString%' > temp_replace.ps1
echo $newString = '%newString%' >> temp_replace.ps1
echo $rootPath = '.' >> temp_replace.ps1
echo $filePatterns = @('%fileExtensions:'= %'.replace(' ',',''')') >> temp_replace.ps1
echo $excludeDirs = @('%excludeFolders:'= %'.replace(' ',',''')') >> temp_replace.ps1
echo Get-ChildItem -Path $rootPath -Include $filePatterns -Recurse -Exclude $excludeDirs ^| >> temp_replace.ps1
echo ForEach-Object { >> temp_replace.ps1
echo    $content = Get-Content $_.FullName -Raw >> temp_replace.ps1
echo    if ($content -match [regex]::Escape($oldString)) { >> temp_replace.ps1
echo        $newContent = $content -replace [regex]::Escape($oldString), $newString >> temp_replace.ps1
echo        Set-Content -Path $_.FullName -Value $newContent -NoNewline -Force >> temp_replace.ps1
echo        Write-Host 'Updated: ' $_.FullName >> temp_replace.ps1
echo    } >> temp_replace.ps1
echo } >> temp_replace.ps1
echo Write-Host 'Replacement complete!' >> temp_replace.ps1

:: Execute the PowerShell script
powershell -ExecutionPolicy Bypass -File temp_replace.ps1

:: Cleanup
del temp_replace.ps1
pause