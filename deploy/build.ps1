$ErrorActionPreference = 'Stop'

$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$parentDirectory = Split-Path -Parent $repoRoot
$zipPath = Join-Path $parentDirectory 'eglise-site-deploy.zip'
$tempRoot = Join-Path ([System.IO.Path]::GetTempPath()) ('eglise-site-build-' + [guid]::NewGuid().ToString('N'))
$stagingPath = Join-Path $tempRoot 'site'

function Assert-Command {
    param(
        [Parameter(Mandatory = $true)]
        [string] $Name,

        [Parameter(Mandatory = $true)]
        [string] $DisplayName
    )

    if (-not (Get-Command $Name -ErrorAction SilentlyContinue)) {
        throw "$DisplayName est introuvable. Installez-le puis relancez le script."
    }
}

try {
    Assert-Command -Name 'php' -DisplayName 'PHP'
    Assert-Command -Name 'composer' -DisplayName 'Composer'
    Assert-Command -Name 'node' -DisplayName 'Node.js'
    Assert-Command -Name 'npm' -DisplayName 'npm'

    New-Item -ItemType Directory -Path $stagingPath -Force | Out-Null

    $excludedDirectories = @(
        '.git'
        'node_modules'
        'tests'
        '.claude'
        'docs'
        'database'
        'deploy'
    ) | ForEach-Object { Join-Path $repoRoot $_ }

    $excludedFiles = @(
        (Join-Path $repoRoot '.env')
        (Join-Path $repoRoot '.env.backup')
        'AGENTS*.md'
        (Join-Path $repoRoot 'boost.json')
        (Join-Path $repoRoot 'phpunit.xml')
        (Join-Path $repoRoot 'README.md')
        (Join-Path $repoRoot 'RECAP.md')
        (Join-Path $repoRoot 'CHECKLIST-RECETTE.md')
        (Join-Path $repoRoot 'DEPLOY.md')
        '*.sqlite'
    )

    Write-Host 'Copie propre du projet dans le dossier temporaire...'
    & robocopy $repoRoot $stagingPath /E /XD $excludedDirectories /XF $excludedFiles
    if ($LASTEXITCODE -ge 8) {
        throw "La copie du projet a échoué avec le code robocopy $LASTEXITCODE."
    }

    $storageFramework = Join-Path $stagingPath 'storage\framework'
    $bootstrapCache = Join-Path $stagingPath 'bootstrap\cache'
    $frameworkDirectories = @(
        (Join-Path $storageFramework 'cache')
        (Join-Path $storageFramework 'sessions')
        (Join-Path $storageFramework 'views')
    )

    foreach ($directory in $frameworkDirectories) {
        New-Item -ItemType Directory -Path $directory -Force | Out-Null
    }
    New-Item -ItemType Directory -Path (Join-Path $storageFramework 'cache\data') -Force | Out-Null
    New-Item -ItemType Directory -Path $bootstrapCache -Force | Out-Null

    Remove-Item -LiteralPath (Join-Path $stagingPath 'storage\logs') -Recurse -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath 'public\hot') -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath '.env') -Force -ErrorAction SilentlyContinue

    $databaseDirectory = Join-Path $stagingPath 'database'
    New-Item -ItemType Directory -Path $databaseDirectory -Force | Out-Null
    $temporaryDatabase = Join-Path $databaseDirectory 'database.sqlite'
    New-Item -ItemType File -Path $temporaryDatabase -Force | Out-Null
    @(
        'APP_ENV=local'
        'APP_DEBUG=false'
        'APP_KEY='
        'DB_CONNECTION=sqlite'
        ('DB_DATABASE=' + $temporaryDatabase)
        'CACHE_STORE=file'
        'SESSION_DRIVER=file'
        'QUEUE_CONNECTION=sync'
        'MAIL_MAILER=log'
    ) | Set-Content -LiteralPath (Join-Path $stagingPath '.env') -Encoding ASCII

    Push-Location $stagingPath
    try {
        Write-Host 'Installation des dépendances Composer de production...'
        & composer install --no-dev --optimize-autoloader
        if ($LASTEXITCODE -ne 0) {
            throw "Composer a échoué avec le code $LASTEXITCODE."
        }

        Write-Host 'Installation exacte des dépendances Node.js...'
        & npm ci
        if ($LASTEXITCODE -ne 0) {
            throw "npm ci a échoué avec le code $LASTEXITCODE."
        }

        Write-Host 'Construction des ressources front-end...'
        & npm run build
        if ($LASTEXITCODE -ne 0) {
            throw "npm run build a échoué avec le code $LASTEXITCODE."
        }
    }
    finally {
        Pop-Location
    }

    Write-Host 'Nettoyage des artefacts temporaires après la construction...'
    Remove-Item -LiteralPath (Join-Path $stagingPath 'node_modules') -Recurse -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath '.git') -Recurse -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath 'tests') -Recurse -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath 'storage\logs') -Recurse -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath 'public\hot') -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath '.env') -Force -ErrorAction SilentlyContinue
    Remove-Item -LiteralPath (Join-Path $stagingPath 'database\database.sqlite') -Force -ErrorAction SilentlyContinue

    foreach ($directory in $frameworkDirectories) {
        if (Test-Path -LiteralPath $directory) {
            Remove-Item -LiteralPath $directory -Recurse -Force
        }
    }

    if (Test-Path -LiteralPath $bootstrapCache) {
        Get-ChildItem -LiteralPath $bootstrapCache -Filter '*.php' -File -Recurse -ErrorAction SilentlyContinue |
            Remove-Item -Force
    }

    foreach ($directory in $frameworkDirectories) {
        New-Item -ItemType Directory -Path $directory -Force | Out-Null
    }
    New-Item -ItemType Directory -Path (Join-Path $storageFramework 'cache\data') -Force | Out-Null
    Set-Content -LiteralPath (Join-Path $storageFramework 'cache\.gitignore') -Value "*`r`n!data/`r`n!.gitignore" -Encoding ASCII
    Set-Content -LiteralPath (Join-Path $storageFramework 'cache\data\.gitignore') -Value "*`r`n!.gitignore" -Encoding ASCII
    Set-Content -LiteralPath (Join-Path $storageFramework 'sessions\.gitignore') -Value "*`r`n!.gitignore" -Encoding ASCII
    Set-Content -LiteralPath (Join-Path $storageFramework 'views\.gitignore') -Value "*`r`n!.gitignore" -Encoding ASCII

    Write-Host 'Vérification des fichiers PHP dépassant 1 Mo...'
    $largePhpFiles = Get-ChildItem -LiteralPath $stagingPath -Recurse -Filter '*.php' -File |
        Where-Object { $_.Length -gt 1MB }

    if ($largePhpFiles) {
        foreach ($file in $largePhpFiles) {
            $relativePath = $file.FullName.Substring($stagingPath.Length).TrimStart('\', '/')
            Write-Warning "Fichier PHP supérieur à 1 Mo: $relativePath ($([Math]::Round($file.Length / 1MB, 2)) Mo)"
        }
    }
    else {
        Write-Host 'Aucun fichier PHP supérieur à 1 Mo détecté.'
    }

    if (Test-Path -LiteralPath $zipPath) {
        Remove-Item -LiteralPath $zipPath -Force
    }

    Write-Host 'Création du fichier ZIP de déploiement...'
    Compress-Archive -Path (Join-Path $stagingPath '*') -DestinationPath $zipPath -Force

    Add-Type -AssemblyName System.IO.Compression.FileSystem
    $zip = [System.IO.Compression.ZipFile]::OpenRead($zipPath)
    try {
        $entries = $zip.Entries | ForEach-Object { $_.FullName.Replace('\', '/') }

        $prohibitedPatterns = @(
            '^\.env($|/)',
            '^\.claude(/|$)',
            '^AGENTS[^/]*\.md$',
            '^boost\.json$',
            '^phpunit\.xml$',
            '^README\.md$',
            '^RECAP\.md$',
            '^CHECKLIST-RECETTE\.md$',
            '^DEPLOY\.md$',
            '^docs(/|$)',
            '^database(/|$)',
            '\.sqlite$',
            '^deploy(/|$)',
            '^node_modules(/|$)',
            '^tests(/|$)',
            '^storage/logs/[^.]',
            '^storage/framework/cache/(?!\.gitignore$).+',
            '^storage/framework/sessions/(?!\.gitignore$).+',
            '^storage/framework/views/(?!\.gitignore$).+',
            '^bootstrap/cache/[^/]+\.php$'
        )

        $violations = foreach ($entry in $entries) {
            if ($entry -match '/\.gitignore$') {
                continue
            }

            foreach ($pattern in $prohibitedPatterns) {
                if ($entry -match $pattern) {
                    $entry
                    break
                }
            }
        }

        if ($violations) {
            throw "Validation impossible : fichiers interdits présents dans l'archive : $($violations -join ', ')"
        }

        $requiredAssets = @(
            'public/css/filament/filament/app.css'
            'public/js/filament/filament/app.js'
        )

        $missingAssets = foreach ($asset in $requiredAssets) {
            if (-not $entries.Contains($asset)) {
                $asset
            }
        }

        if ($missingAssets) {
            throw "Validation impossible : ressources Filament absentes : $($missingAssets -join ', ')"
        }
    }
    finally {
        $zip.Dispose()
    }

    $supportFiles = @(
        @{
            Source = Join-Path $repoRoot 'deploy\check-env.php'
            Name = 'check-env.php'
        }
        @{
            Source = Join-Path $repoRoot 'deploy\htaccess-root.txt'
            Name = 'htaccess-root.txt'
        }
    )

    foreach ($supportFile in $supportFiles) {
        if (-not (Test-Path -LiteralPath $supportFile.Source -PathType Leaf)) {
            throw "Le fichier deploy\$($supportFile.Name) est introuvable."
        }
    }

    $supportPath = Join-Path $parentDirectory 'eglise-site-deploy-support'
    New-Item -ItemType Directory -Path $supportPath -Force | Out-Null

    foreach ($supportFile in $supportFiles) {
        Copy-Item -LiteralPath $supportFile.Source -Destination (Join-Path $supportPath $supportFile.Name) -Force
    }

    $zipInfo = Get-Item -LiteralPath $zipPath
    Write-Host ('Archive créée : ' + $zipPath)
    Write-Host ('Taille : ' + [Math]::Round($zipInfo.Length / 1MB, 2).ToString([System.Globalization.CultureInfo]::InvariantCulture) + ' Mo')
    Write-Host ('Fichiers de support fournis séparément : ' + $supportPath)
}
catch {
    Write-Error ('Échec de la construction : ' + $_.Exception.Message)
    exit 1
}
finally {
    if (Test-Path -LiteralPath $tempRoot) {
        Remove-Item -LiteralPath $tempRoot -Recurse -Force -ErrorAction SilentlyContinue
    }
}
