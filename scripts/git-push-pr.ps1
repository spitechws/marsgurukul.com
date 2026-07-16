# Commit all changes, push branch, and open PR creation.
# Usage: powershell -ExecutionPolicy Bypass -File scripts/git-push-pr.ps1 -Message "Fix contact form" -Base dev

param(
    [Parameter(Mandatory = $true)]
    [string]$Message,
    [string]$Base = "dev"
)

$root = Split-Path $PSScriptRoot -Parent
Set-Location $root

$branch = git branch --show-current
if (-not $branch -or $branch -eq "dev" -or $branch -eq "master") {
    Write-Host "Create a feature branch first: scripts/git-feature.ps1 -Name your-change"
    exit 1
}

git add -A
git status --short
git commit -m $Message
if ($LASTEXITCODE -ne 0) {
    Write-Host "Nothing to commit or commit failed."
    exit $LASTEXITCODE
}

git push -u origin $branch
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

$gh = Get-Command gh -ErrorAction SilentlyContinue
if ($gh) {
    gh pr create --base $Base --head $branch --title $Message --body $Message
} else {
    Write-Host ""
    Write-Host "Push done. Open PR manually:"
    Write-Host "https://github.com/spitechws/marsgurukul.com/compare/$Base...$branch"
}
