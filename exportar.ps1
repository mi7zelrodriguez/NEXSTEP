# --- CONFIGURACION DEL EXPORTADOR LARAVEL (MODO ARQUITECTO) ---
$archivoSalida = "CONTEXTO_LARAVEL.txt"

# 1. CARPETAS A IGNORAR (Ruido y archivos generados)
$carpetasIgnoradas = @(
    ".git", 
    "vendor",           # Dependencias PHP
    "node_modules",     # Dependencias JS
    "storage",          # Logs y cachés
    "tests",            # Tests (opcional, lo quitamos por espacio)
    ".vscode",          # Configuración de editor
    "bootstrap/cache",  # Caché de arranque
    "public/build",     # <--- IMPORTANTE: Ignorar JS/CSS compilado por Vite
    "public/storage"    # Enlace simbólico
)

# 2. ARCHIVOS A IGNORAR (Binarios, Locks y Secretos)
$archivosIgnorados = @(
    # Imágenes y Fuentes (No se pueden leer)
    ".png", ".jpg", ".jpeg", ".gif", ".ico", ".svg", ".woff", ".woff2", ".ttf", ".eot", 
    # Binarios y Comprimidos
    ".pdf", ".zip", ".exe", ".dll",
    # Archivos de Bloqueo (GIGANTES y sin valor lógico)
    "composer.lock", 
    "package-lock.json", 
    # Sistema
    ".env",             # Secretos (NUNCA SUBIR)
    ".DS_Store", 
    "Thumbs.db", 
    "phpunit.xml",
    "favicon.ico",
    $archivoSalida
)

# Configuramos la consola para usar UTF-8
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8

Write-Host "--- INICIANDO EXPORTACION DE ARQUITECTURA NEXSTEP ---" -ForegroundColor Cyan

# Limpia el archivo de salida
"" | Out-File $archivoSalida -Encoding utf8

# ==========================================
# PARTE 1: ARBOL DE DIRECTORIOS
# ==========================================
"==================================================" | Out-File $archivoSalida -Append -Encoding utf8
"          ESTRUCTURA DEL PROYECTO (NEXSTEP)       " | Out-File $archivoSalida -Append -Encoding utf8
"==================================================" | Out-File $archivoSalida -Append -Encoding utf8
"RAIZ" | Out-File $archivoSalida -Append -Encoding utf8

function Dibujar-Arbol {
    param (
        [string]$Ruta,
        [string]$Prefijo
    )

    $elementos = Get-ChildItem -Path $Ruta | Sort-Object { -not $_.PSIsContainer }, Name
    $contador = 0
    $total = $elementos.Count

    foreach ($item in $elementos) {
        $contador++
        $esUltimo = ($contador -eq $total)
        if ($esUltimo) { $rama = "`__ " } else { $rama = "|__ " }
        
        # Filtros
        if ($item.PSIsContainer -and ($carpetasIgnoradas -contains $item.Name)) { continue }
        if (-not $item.PSIsContainer -and ($archivosIgnorados -contains $item.Name)) { continue }
        if (-not $item.PSIsContainer -and ($archivosIgnorados -contains $item.Extension.ToLower())) { continue }

        "$Prefijo$rama$($item.Name)" | Out-File $archivoSalida -Append -Encoding utf8

        if ($item.PSIsContainer) {
            $nuevoPrefijo = if ($esUltimo) { "$Prefijo    " } else { "$Prefijo|   " }
            Dibujar-Arbol -Ruta $item.FullName -Prefijo $nuevoPrefijo
        }
    }
}

Dibujar-Arbol -Ruta $PWD.Path -Prefijo ""

# ==========================================
# PARTE 2: CODIGO FUENTE
# ==========================================
Write-Host "Estructura lista. Leyendo codigo fuente..." -ForegroundColor Yellow

"`n`n" | Out-File $archivoSalida -Append -Encoding utf8
"==================================================" | Out-File $archivoSalida -Append -Encoding utf8
"                  CODIGO FUENTE                   " | Out-File $archivoSalida -Append -Encoding utf8
"==================================================" | Out-File $archivoSalida -Append -Encoding utf8

$todosLosArchivos = Get-ChildItem -Path $PWD.Path -Recurse -File

foreach ($archivo in $todosLosArchivos) {
    
    # 1. Filtro de Carpetas (Ruta completa)
    $ruta = $archivo.FullName
    $ignorar = $false
    foreach ($carpeta in $carpetasIgnoradas) {
        # Regex ajustado para Windows/Linux
        if ($ruta -match "[\\/]$carpeta[\\/]") { $ignorar = $true; break }
    }
    if ($ignorar) { continue }

    # 2. Filtro de Archivos
    if ($archivosIgnorados -contains $archivo.Name) { continue }
    if ($archivosIgnorados -contains $archivo.Extension.ToLower()) { continue }

    Write-Host "Procesando: $($archivo.Name)" -ForegroundColor Gray

    $nombreRelativo = $archivo.FullName.Replace($PWD.Path, "")
    $ext = $archivo.Extension.TrimStart(".")
    if ($ext -eq "") { $ext = "txt" }

    "`n`n--------------------------------------------------" | Out-File $archivoSalida -Append -Encoding utf8
    "ARCHIVO: $nombreRelativo" | Out-File $archivoSalida -Append -Encoding utf8
    "--------------------------------------------------" | Out-File $archivoSalida -Append -Encoding utf8

    '```' + $ext | Out-File $archivoSalida -Append -Encoding utf8
    Get-Content $archivo.FullName | Out-File $archivoSalida -Append -Encoding utf8
    '```' | Out-File $archivoSalida -Append -Encoding utf8
}

Write-Host "`nEXITO! Contexto exportado en: $archivoSalida" -ForegroundColor Green