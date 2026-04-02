# Run this script as Administrator PowerShell
# It will add a hosts entry for 'portfolio' pointing to 127.0.0.1 if not already present.
# Usage: Open PowerShell as Administrator and run: .\add_portfolio_host.ps1

$hostsPath = 'C:\Windows\System32\drivers\etc\hosts'
$entry = '127.0.0.1    portfolio'

Write-Output "Hosts file: $hostsPath"

# Backup hosts file
$backup = "$hostsPath.bak_$(Get-Date -Format 'yyyyMMdd_HHmmss')"
Copy-Item -Path $hostsPath -Destination $backup -ErrorAction Stop
Write-Output "Backup created: $backup"

# Check if entry exists
$exists = Select-String -Path $hostsPath -Pattern '(^|\s)portfolio(\s|$)' -SimpleMatch -Quiet
if ($exists) {
    Write-Output "Hostsda allaqachon 'portfolio' mavjud. Hech narsa qo'shilmadi."
} else {
    Add-Content -Path $hostsPath -Value $entry
    Write-Output "Qo'shildi: $entry"
}

Write-Output "Ish yakunlandi. Iltimos, Open Server-ni stop/start qiling yoki Apache-ni qayta ishga tushiring."