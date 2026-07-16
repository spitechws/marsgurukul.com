# Create a new feature branch from dev.
# Usage: powershell -ExecutionPolicy Bypass -File scripts/git-feature.ps1 -Name "my-change"

param(
    [Parameter(Mandatory = $true)]
    [string]$Name
)

$root = Split-Path $PSScriptRoot -Parent
Set-Location $root

& "$PSScriptRoot\git-sync.ps1" -Branch dev
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

$branch = if ($Name -like "feature/*") { $Name } else { "feature/$Name" }
git checkout -b $branch
Write-Host "Created and switched to branch: $branch"
