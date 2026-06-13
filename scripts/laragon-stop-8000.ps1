$connections = Get-NetTCPConnection -LocalPort 8000 -State Listen -ErrorAction SilentlyContinue

foreach ($connection in $connections) {
  Write-Output "Stopping process $($connection.OwningProcess) on port 8000"
  Stop-Process -Id $connection.OwningProcess -Force
}

if (-not $connections) {
  Write-Output "No process is listening on port 8000."
}

