param([switch]$Xampp)
$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot

$php = (Get-Command php.exe -ErrorAction SilentlyContinue).Source
if (-not $php) { $php = 'C:\xampp\php\php.exe' }
if (-not (Test-Path -LiteralPath $php)) { throw 'PHP nu a fost gasit.' }

if (-not $env:DB_USER) { $env:DB_USER = 'root' }
while ($true) {
    & $php -r "require 'src/Database.php'; try { App\Database::connection()->query('SELECT id FROM stiri LIMIT 1'); } catch (PDOException `$e) { fwrite(STDERR, `$e->getMessage() . PHP_EOL); exit(`$e->getCode() == 1045 || `$e->getCode() == 28000 ? 2 : 1); }"
    if ($LASTEXITCODE -eq 0) { break }
    if ($LASTEXITCODE -ne 2) { throw 'Verifica serviciul MySQL si schema pixelpulse.' }
    $credential = Get-Credential -UserName $env:DB_USER -Message 'Introdu datele MySQL pentru baza pixelpulse'
    if (-not $credential) { exit 1 }
    $env:DB_USER = $credential.UserName
    $env:DB_PASS = $credential.GetNetworkCredential().Password
}

if ($Xampp) {
    $env:BASE_PATH = '/pixelpulse'
    $env:PHP_FCGI_MAX_REQUESTS = '0'
    & C:\xampp\php\php-cgi.exe -b 127.0.0.1:19081
} else {
    & $php -S localhost:8000 -t public public/index.php
}
