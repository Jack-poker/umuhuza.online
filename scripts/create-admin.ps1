$ErrorActionPreference = 'Stop'

function Read-RequiredValue([string]$Prompt) {
    do {
        $value = (Read-Host $Prompt).Trim()
        if ($value) {
            return $value
        }
        Write-Host 'This value is required.' -ForegroundColor Yellow
    } while ($true)
}

$fullName = Read-RequiredValue 'Admin display name'
$username = Read-RequiredValue 'Admin username'
$email = Read-RequiredValue 'Admin email'
$phone = Read-RequiredValue 'Admin phone number'

if ($email -notmatch '^[^@\s]+@[^@\s]+\.[^@\s]+$') {
    throw 'Enter a valid email address.'
}

$password = Read-Host 'Choose an admin password (input is hidden)' -AsSecureString
$confirmation = Read-Host 'Confirm the admin password (input is hidden)' -AsSecureString
$passwordPointer = [IntPtr]::Zero
$confirmationPointer = [IntPtr]::Zero
$plainPassword = $null
$confirmedPassword = $null

try {
    $passwordPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($password)
    $confirmationPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($confirmation)
    $plainPassword = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($passwordPointer)
    $confirmedPassword = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($confirmationPointer)

    if ($plainPassword -cne $confirmedPassword) {
        throw 'Passwords do not match.'
    }
    if ($plainPassword.Length -lt 12) {
        throw 'Use an admin password with at least 12 characters.'
    }

    $phpCommand = Get-Command php.exe -CommandType Application -ErrorAction SilentlyContinue
    if ($phpCommand) {
        $phpPath = $phpCommand.Source
    } else {
        $phpPath = Join-Path $env:SystemDrive 'xampp\php\php.exe'
        if (-not (Test-Path -LiteralPath $phpPath)) {
            throw 'PHP CLI was not found. Add PHP to PATH or install XAMPP under the system drive.'
        }
    }

    $env:ADMIN_PROVISION_NAME = $fullName
    $env:ADMIN_PROVISION_USERNAME = $username
    $env:ADMIN_PROVISION_EMAIL = $email
    $env:ADMIN_PROVISION_PHONE = $phone
    $env:ADMIN_PROVISION_PASSWORD = $plainPassword

    & $phpPath (Join-Path $PSScriptRoot 'create-admin.php')
    if ($LASTEXITCODE -ne 0) {
        throw 'Admin account creation failed. Review the error above.'
    }
} finally {
    Remove-Item Env:ADMIN_PROVISION_NAME -ErrorAction SilentlyContinue
    Remove-Item Env:ADMIN_PROVISION_USERNAME -ErrorAction SilentlyContinue
    Remove-Item Env:ADMIN_PROVISION_EMAIL -ErrorAction SilentlyContinue
    Remove-Item Env:ADMIN_PROVISION_PHONE -ErrorAction SilentlyContinue
    Remove-Item Env:ADMIN_PROVISION_PASSWORD -ErrorAction SilentlyContinue
    if ($passwordPointer -ne [IntPtr]::Zero) {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($passwordPointer)
    }
    if ($confirmationPointer -ne [IntPtr]::Zero) {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($confirmationPointer)
    }
    if ($password) {
        $password.Dispose()
    }
    if ($confirmation) {
        $confirmation.Dispose()
    }
    $plainPassword = $null
    $confirmedPassword = $null
}
