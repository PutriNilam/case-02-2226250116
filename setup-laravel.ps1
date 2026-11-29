$ErrorActionPreference = 'Stop'

if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    throw 'PHP tidak ditemukan. Jalankan skrip ini dari terminal Laragon setelah PHP aktif.'
}

if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    throw 'Composer tidak ditemukan. Pastikan Composer tersedia di terminal Laragon.'
}

$projectPath = Join-Path $PSScriptRoot 'laravel-app'
if (Test-Path $projectPath) {
    throw "Folder tujuan sudah ada: $projectPath. Pindahkan atau ganti nama folder tersebut sebelum menjalankan skrip."
}

Write-Host 'Membuat project Laravel di folder laravel-app...'
& composer create-project laravel/laravel $projectPath
if ($LASTEXITCODE -ne 0) {
    throw "composer create-project gagal dengan exit code $LASTEXITCODE."
}

Push-Location $projectPath
try {
    & php artisan key:generate
    if ($LASTEXITCODE -ne 0) {
        throw "php artisan key:generate gagal dengan exit code $LASTEXITCODE."
    }
}
finally {
    Pop-Location
}

Write-Host 'Project Laravel berhasil dibuat di folder laravel-app.'
Write-Host 'Ikuti bagian Instalasi di README.md untuk mengatur database dan menjalankan aplikasi.'
