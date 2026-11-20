# Sync local repo with remote dev branch.
# Run: powershell -ExecutionPolicy Bypass -File scripts/git-sync.ps1

param(
    [string]$Branch = "dev"
)

$root = Split-Path $PSScriptRoot -Parent
Set-Location $root

if (-not (Test-Path ".git")) {
    Write-Host "Not a git repository."
    exit 1
}

git fetch origin
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

$localBranch = git branch --show-current
if ($localBranch -ne $Branch) {
    git checkout $Branch 2>$null
    if ($LASTEXITCODE -ne 0) {
        git checkout -b $Branch origin/$Branch
    }
}

git pull origin $Branch
Write-Host "Synced with origin/$Branch"
