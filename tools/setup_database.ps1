<#
.SYNOPSIS
    Prepares the Student Learning Hub MySQL database and local secrets.

.DESCRIPTION
    Creates the application database, the least-privilege `slh_app` account,
    imports schema.sql and seed.sql, and writes the gitignored config/local.php.
    It never edits MySQL service configuration, ports or phpMyAdmin settings.
    The MySQL administrator password is read interactively and passed to the
    client through a temporary process environment variable, never as an
    argument on the command line.

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File tools/setup_database.ps1

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File tools/setup_database.ps1 -RootHost localhost -Force
#>
[CmdletBinding()]
param(
    [string]$Root = '',
    [string]$MysqlClient = 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe',
    [string]$DbHost = '127.0.0.1',
    [string]$RootHost = '',
    [int]$Port = 3305,
    [string]$Database = 'student_learning_hub',
    [string]$AppUser = 'slh_app',
    [string]$RootUser = 'root',
    [switch]$Force
)

$ErrorActionPreference = 'Stop'

if ([string]::IsNullOrWhiteSpace($Root)) {
    $Root = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
}

function Fail {
    param([string]$Message)
    Write-Host ''
    Write-Host "ERROR: $Message" -ForegroundColor Red
    exit 1
}

function New-HexSecret {
    param([int]$ByteCount)
    $bytes = New-Object byte[] $ByteCount
    $generator = [System.Security.Cryptography.RandomNumberGenerator]::Create()
    try {
        $generator.GetBytes($bytes)
    } finally {
        $generator.Dispose()
    }
    return (($bytes | ForEach-Object { $_.ToString('x2') }) -join '')
}

function Write-Utf8NoBom {
    param(
        [string]$Path,
        [string]$Content
    )
    $encoding = New-Object System.Text.UTF8Encoding($false)
    [System.IO.File]::WriteAllText($Path, $Content, $encoding)
}

function Invoke-MysqlFile {
    param(
        [string]$User,
        [string]$Password,
        [string]$HostName,
        [string]$SqlPath
    )

    if (-not (Test-Path -LiteralPath $SqlPath)) {
        throw "SQL file not found: $SqlPath"
    }

    $previousPassword = $env:MYSQL_PWD
    $env:MYSQL_PWD = $Password
    try {
        Get-Content -LiteralPath $SqlPath -Raw -Encoding UTF8 |
            & $MysqlClient --host=$HostName --port=$Port --user=$User --default-character-set=utf8mb4 --batch
        if ($LASTEXITCODE -ne 0) {
            throw "MySQL exited with code $LASTEXITCODE while importing $SqlPath"
        }
    } finally {
        if ($null -eq $previousPassword) {
            Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
        } else {
            $env:MYSQL_PWD = $previousPassword
        }
    }
}

function Invoke-MysqlQuery {
    param(
        [string]$User,
        [string]$Password,
        [string]$HostName,
        [string]$Query
    )

    $previousPassword = $env:MYSQL_PWD
    $env:MYSQL_PWD = $Password
    try {
        $output = & $MysqlClient --host=$HostName --port=$Port --user=$User --default-character-set=utf8mb4 --batch --skip-column-names --execute $Query
        if ($LASTEXITCODE -ne 0) {
            throw "MySQL exited with code $LASTEXITCODE while running a verification query."
        }
        return $output
    } finally {
        if ($null -eq $previousPassword) {
            Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
        } else {
            $env:MYSQL_PWD = $previousPassword
        }
    }
}

if ($RootHost -eq '') {
    $RootHost = $DbHost
}

$root = (Resolve-Path -LiteralPath $Root).Path
$schemaPath = Join-Path $root 'database\schema.sql'
$seedPath = Join-Path $root 'database\seed.sql'
$configDir = Join-Path $root 'config'
$localPath = Join-Path $configDir 'local.php'

if (-not (Test-Path -LiteralPath $MysqlClient)) {
    Fail "MySQL client not found at '$MysqlClient'. Pass -MysqlClient with the correct path."
}
if (-not (Test-Path -LiteralPath $schemaPath)) { Fail "Missing database/schema.sql under $root" }
if (-not (Test-Path -LiteralPath $seedPath)) { Fail "Missing database/seed.sql under $root" }
if ($Database -notmatch '^[A-Za-z0-9_]+$') { Fail 'The database name may contain only letters, numbers and underscores.' }
if ($AppUser -notmatch '^[A-Za-z0-9_]+$') { Fail 'The application user name may contain only letters, numbers and underscores.' }

Write-Host ''
Write-Host 'Student Learning Hub — database setup' -ForegroundColor Cyan
Write-Host '-------------------------------------'
Write-Host "MySQL client : $MysqlClient"
Write-Host "Server       : ${RootHost}:$Port"
Write-Host "Database     : $Database"
Write-Host "App account  : $AppUser"
Write-Host ''
Write-Host 'The MySQL administrator password is used only for this setup run.' -ForegroundColor Yellow
$secureRootPassword = Read-Host "MySQL administrator password for '$RootUser'" -AsSecureString
$bstr = [System.Runtime.InteropServices.Marshal]::SecureStringToBSTR($secureRootPassword)
try {
    $rootPassword = [System.Runtime.InteropServices.Marshal]::PtrToStringBSTR($bstr)
} finally {
    [System.Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr)
}

if (Test-Path -LiteralPath $localPath) {
    if (-not $Force) {
        Fail "config/local.php already exists. Back it up, then re-run with -Force to replace it."
    }
    $backupName = 'local.php.backup-' + (Get-Date -Format 'yyyyMMdd-HHmmss')
    Copy-Item -LiteralPath $localPath -Destination (Join-Path $configDir $backupName)
    Write-Host "Existing local.php backed up as config/$backupName" -ForegroundColor Yellow
}

$appPassword = New-HexSecret -ByteCount 32
$ipPepper = New-HexSecret -ByteCount 32

$temporarySql = Join-Path ([System.IO.Path]::GetTempPath()) ('slh-users-' + [Guid]::NewGuid().ToString('N') + '.sql')
$userSql = @"
CREATE USER IF NOT EXISTS '$AppUser'@'localhost' IDENTIFIED WITH caching_sha2_password BY '$appPassword';
ALTER USER '$AppUser'@'localhost' IDENTIFIED WITH caching_sha2_password BY '$appPassword';
CREATE USER IF NOT EXISTS '$AppUser'@'127.0.0.1' IDENTIFIED WITH caching_sha2_password BY '$appPassword';
ALTER USER '$AppUser'@'127.0.0.1' IDENTIFIED WITH caching_sha2_password BY '$appPassword';
GRANT SELECT, INSERT, UPDATE, DELETE ON $Database.* TO '$AppUser'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON $Database.* TO '$AppUser'@'127.0.0.1';
FLUSH PRIVILEGES;
"@

try {
    Write-Host 'Importing schema...' -ForegroundColor Cyan
    Invoke-MysqlFile -User $RootUser -Password $rootPassword -HostName $RootHost -SqlPath $schemaPath

    Write-Host 'Creating least-privilege application account...' -ForegroundColor Cyan
    Write-Utf8NoBom -Path $temporarySql -Content $userSql
    Invoke-MysqlFile -User $RootUser -Password $rootPassword -HostName $RootHost -SqlPath $temporarySql

    Write-Host 'Importing bilingual seed content...' -ForegroundColor Cyan
    Invoke-MysqlFile -User $RootUser -Password $rootPassword -HostName $RootHost -SqlPath $seedPath

    Write-Host 'Verifying the application account...' -ForegroundColor Cyan
    $postCount = Invoke-MysqlQuery -User $AppUser -Password $appPassword -HostName $DbHost -Query "SELECT COUNT(*) FROM $Database.posts;"
    Write-Host "Application account can read $postCount seeded post(s)." -ForegroundColor Green

    $localConfig = @"
<?php

declare(strict_types=1);

/*
 * Generated by tools/setup_database.ps1. This file is ignored by Git and
 * must never be placed inside the public web root or committed.
 */
return [
    'database' => [
        'host' => '$DbHost',
        'port' => $Port,
        'database' => '$Database',
        'user' => '$AppUser',
        'password' => '$appPassword',
    ],
    'security' => [
        'ip_pepper' => '$ipPepper',
    ],
];
"@
    Write-Utf8NoBom -Path $localPath -Content $localConfig

    Write-Host ''
    Write-Host 'Setup complete.' -ForegroundColor Green
    Write-Host "Local configuration written to: $localPath"
    Write-Host 'Sign in with admin@slh.local / Admin@2026!SLH and change the password immediately.' -ForegroundColor Yellow
    Write-Host 'Never commit config/local.php. It is already listed in .gitignore.'
} catch {
    Fail $_.Exception.Message
} finally {
    if (Test-Path -LiteralPath $temporarySql) {
        Remove-Item -LiteralPath $temporarySql -Force -ErrorAction SilentlyContinue
    }
}
