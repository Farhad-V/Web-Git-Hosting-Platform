param([string]$PhpBinary = 'php')

$ErrorActionPreference = 'Stop'
$phpPath = (Get-Command $PhpBinary -ErrorAction Stop).Source
$previous = $env:GITFORGE_PHP_BINARY
try {
    $env:GITFORGE_PHP_BINARY = $phpPath
    & node (Join-Path $PSScriptRoot 'dev-supervisor.mjs') --worker-only
    if ($LASTEXITCODE -ne 0) { throw 'Actions worker supervisor failed. Review the terminal output.' }
} finally {
    $env:GITFORGE_PHP_BINARY = $previous
}
