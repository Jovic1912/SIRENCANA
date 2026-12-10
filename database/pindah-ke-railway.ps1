param(
    [Parameter(Mandatory = $true, HelpMessage = 'MYSQL_PUBLIC_URL dari Railway, contoh: mysql://root:xxx@xxx.proxy.rlwy.net:12345/railway')]
    [string]$RailwayUrl
)
$ErrorActionPreference = 'Stop'

$bin  = Get-ChildItem 'C:\wamp64\bin\mysql\*\bin' -Directory | Select-Object -Last 1 -ExpandProperty FullName
$root = Split-Path $PSScriptRoot -Parent
$dump = Join-Path $PSScriptRoot 'db_sirencana_export.sql'

$envFile = Join-Path $root '.env'
$localPw = ((Get-Content $envFile | Where-Object { $_ -match '^\s*database\.default\.password\s*=' }) -replace '^[^=]*=\s*', '').Trim().Trim("'").Trim('"')

Write-Host '1/2 Mengekspor database lokal db_sirencana...'
$env:MYSQL_PWD = $localPw
& "$bin\mysqldump.exe" -h 127.0.0.1 -P 3306 -u root --single-transaction --routines --no-tablespaces `
    --set-gtid-purged=OFF --default-character-set=utf8mb4 --result-file=$dump db_sirencana
if ($LASTEXITCODE -ne 0) { throw 'Ekspor gagal. Pastikan WAMP/MySQL lokal sedang berjalan.' }

$u = [Uri]$RailwayUrl
$user, $pass = [Uri]::UnescapeDataString($u.UserInfo) -split ':', 2
$db = $u.AbsolutePath.TrimStart('/')

Write-Host "2/2 Mengimpor ke Railway ($($u.Host):$($u.Port)/$db)..."
$env:MYSQL_PWD = $pass
& "$bin\mysql.exe" -h $u.Host -P $u.Port -u $user --default-character-set=utf8mb4 $db -e "source $($dump -replace '\\','/')"
if ($LASTEXITCODE -ne 0) { throw 'Impor ke Railway gagal.' }
Remove-Item Env:MYSQL_PWD

Write-Host 'Selesai. Database lokal sudah dipindahkan ke Railway.' -ForegroundColor Green
