# Run this from the portfolio folder in PowerShell (no admin required)
# It will scan D:\OSPanel\domains for lab folders lab1topshiriq..lab15topshiriq
# and create files.json inside each lab folder listing PDF/HTML files.

$base = 'D:\OSPanel\domains'
1..15 | ForEach-Object {
    $lab = "lab${_}topshiriq"
    $path = Join-Path $base $lab
    if (Test-Path $path) {
        $files = Get-ChildItem -Path $path -File | Where-Object { $_.Extension -in '.pdf','.html','.htm' } | Select-Object -ExpandProperty Name
        $jsonPath = Join-Path $path 'files.json'
        $files | ConvertTo-Json -Depth 1 | Out-File -FilePath $jsonPath -Encoding UTF8
        Write-Output "Wrote $jsonPath (count: $($files.Count))"
    } else {
        Write-Output "Not found: $path"
    }
}

Write-Output "Barchasi bajarildi."