# One-time GitHub login for git push and PR creation.
# Run: powershell -ExecutionPolicy Bypass -File scripts/github-login.ps1

$gh = Get-Command gh -ErrorAction SilentlyContinue
if (-not $gh) {
    Write-Host "GitHub CLI not found. Install with: winget install GitHub.cli"
    exit 1
}

Write-Host "Opening GitHub login in browser..."
Write-Host "Use the GitHub account that has access to spitechws/marsgurukul.com"
Write-Host ""

gh auth login -h github.com -p https -w -s repo
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

gh auth setup-git
Write-Host ""
Write-Host "Login complete. Testing repo access..."
gh repo view spitechws/marsgurukul.com --json name,url 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "Success - you can now fetch, push, and create PRs."
} else {
    Write-Host "Logged in, but repo access failed. Check org permissions."
}
