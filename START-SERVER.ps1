$ErrorActionPreference = 'Stop'
Write-Host 'AOZORA SKY BLUE PORTABLE' -ForegroundColor Cyan
Set-Location -LiteralPath $PSScriptRoot
$php = Join-Path $PSScriptRoot 'php\php.exe'
if (!(Test-Path -LiteralPath $php)) { Write-Host 'PHP belum tersedia. Ekstrak PHP 8.3 x64 NTS ke folder php.'; exit 1 }
$bind = '127.0.0.1'
$port = $null
foreach ($candidate in (@(8095, 8081, 8888, 3000, 8000) + @(18080..18100))) {
    $listener = $null
    try {
        $listener = New-Object System.Net.Sockets.TcpListener -ArgumentList ([System.Net.IPAddress]::Loopback), $candidate
        $listener.Start()
        $port = $candidate
        break
    } catch {
        Write-Host "Port $candidate tidak tersedia; mencoba port berikutnya."
    } finally {
        if ($null -ne $listener) { $listener.Stop() }
    }
}
if ($null -eq $port) { Write-Host 'Tidak ada port tersedia.'; exit 1 }
Write-Host "IP: $bind | Port: $port (otomatis)"
New-Item -ItemType Directory -Force -Path 'database\sessions' | Out-Null
$env:CI_ENV = 'production'
$ext = Join-Path $PSScriptRoot 'php\ext'
$opts = @('-n','-d',"extension_dir=$ext",'-d','extension=sqlite3','-d','extension=mbstring','-d','extension=curl','-d','extension=openssl','-d','extension=fileinfo','-d','extension=gd')
if ($env:AOZORA_DATABASE_URL) { $opts += @('-d','extension=pgsql') }
& $php @opts server-check.php
if ($LASTEXITCODE -ne 0) { Write-Host 'Pemeriksaan PHP/database gagal.'; exit 1 }
$browse = if ($bind -eq '0.0.0.0') { '127.0.0.1' } else { $bind }
Write-Host "Website: http://${browse}:${port}/" -ForegroundColor Cyan
Write-Host "Admin: http://${browse}:${port}/admin/auth/login"
if ($bind -eq '0.0.0.0') { Write-Host "Untuk perangkat lain, gunakan IP LAN komputer (ipconfig) dan port $port." }
Write-Host 'Ctrl+C untuk menghentikan server.'
& $php @opts -d display_errors=0 -d log_errors=1 -d "error_log=$PSScriptRoot\database\php-error.log" -d upload_max_filesize=20M -d post_max_size=24M -S "${bind}:${port}" -t $PSScriptRoot router.php
exit $LASTEXITCODE
