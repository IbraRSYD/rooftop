$ErrorActionPreference = 'Stop'

$activeConfigs = Get-NetIPConfiguration | Where-Object { $_.IPv4DefaultGateway -and $_.IPv4Address }
$wifiConfig = $activeConfigs | Where-Object { $_.InterfaceAlias -match 'wi-?fi|wlan' } | Select-Object -First 1
if (-not $wifiConfig) { $wifiConfig = $activeConfigs | Select-Object -First 1 }
if (-not $wifiConfig) { throw 'Tidak menemukan koneksi Wi-Fi aktif. Sambungkan komputer ke Wi-Fi lalu coba lagi.' }

$lanIp = $wifiConfig.IPv4Address | Where-Object { $_.IPAddress -notlike '127.*' -and $_.IPAddress -notlike '169.254.*' } | Select-Object -First 1 -ExpandProperty IPAddress
if (-not $lanIp) { throw 'Alamat IPv4 Wi-Fi tidak ditemukan.' }
if (-not (Get-Command php -ErrorAction SilentlyContinue)) { throw 'PHP tidak ditemukan di PATH. Pastikan perintah php dapat dijalankan di terminal.' }

Write-Host ''
Write-Host "Rooftop Cafe di laptop (akses kamera): http://localhost:8000" -ForegroundColor Green
Write-Host "Di perangkat lain pada Wi-Fi yang sama, buka: http://${lanIp}:8000" -ForegroundColor Cyan
Write-Host 'Tekan Ctrl+C untuk menghentikan server.'
Write-Host ''
& php -S 0.0.0.0:8000 router.php
