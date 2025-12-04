# --- CONFIGURACION DEL EXPORTADOR LARAVEL ---
$archivoSalida = "CONTEXTO_LARAVEL.txt"

# 1. LISTA NEGRA DE CARPETAS (No entraremos aquÃ­)
# 'storage' y 'tests' estÃ¡n aquÃ­ porque pediste ignorarlos para limpiar el contexto
$carpetasIgnoradas = @(
    ".git", 
    "vendor", 
    "node_modules", 
    "storage", 
    "tests", 
    ".vscode", 
    "bootstrap/cache"
)

# 2. LISTA NEGRA DE ARCHIVOS (No leeremos su contenido)
# Ignoramos imÃ¡genes, binarios, archivos de bloqueo gigantes y secretos
$archivosIgnorados = @(
    ".png", ".jpg", ".jpeg", ".gif", ".ico", ".svg", ".woff", ".woff2", ".ttf", ".eot", ".pdf", ".zip", ".exe",
    "composer.lock", "package-lock.json", 
    ".env", ".DS_Store", "Thumbs.db", "phpunit.xml",
    $archivoSalida
)

# Configuramos la consola para usar UTF-8 y evitar errores de tildes
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8

Write-Host "--- INICIANDO EXPORTACION DE ESTRUCTURA LARAVEL ---" -ForegroundColor Cyan

# Creame/Limpia el archivo de salida
"" | Out-File $archivoSalida -Encoding utf8

# ==========================================
# PARTE 1: GENERAR EL ARBOL VISUAL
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

    # Obtenemos carpetas y archivos ordenados (Carpetas primero)
    $elementos = Get-ChildItem -Path $Ruta | Sort-Object { -not $_.PSIsContainer }, Name

    $contador = 0
    $total = $elementos.Count

    foreach ($item in $elementos) {
        $contador++
        $esUltimo = ($contador -eq $total)
        
        # Determinar el dibujo de la rama
        if ($esUltimo) { $rama = "`__ " } else { $rama = "|__ " }
        
        # Validar si debemos ignorar este elemento
        if ($item.PSIsContainer -and ($carpetasIgnoradas -contains $item.Name)) { continue }
        if (-not $item.PSIsContainer -and ($archivosIgnorados -contains $item.Name)) { continue }
        if (-not $item.PSIsContainer -and ($archivosIgnorados -contains $item.Extension.ToLower())) { continue }

        # Escribir en el archivo
        "$Prefijo$rama$($item.Name)" | Out-File $archivoSalida -Append -Encoding utf8

        # Si es carpeta, entramos recursivamente (Magia del arbol)
        if ($item.PSIsContainer) {
            $nuevoPrefijo = if ($esUltimo) { "$Prefijo    " } else { "$Prefijo|   " }
            Dibujar-Arbol -Ruta $item.FullName -Prefijo $nuevoPrefijo
        }
    }
}

# Ejecutamos el dibujo del Ã¡rbol desde la raÃ­z actual
Dibujar-Arbol -Ruta $PWD.Path -Prefijo ""


# ==========================================
# PARTE 2: EXPORTAR CODIGO FUENTE
# ==========================================
Write-Host "Estructura lista. Leyendo codigo fuente..." -ForegroundColor Yellow

"`n`n" | Out-File $archivoSalida -Append -Encoding utf8
"==================================================" | Out-File $archivoSalida -Append -Encoding utf8
"                  CODIGO FUENTE                   " | Out-File $archivoSalida -Append -Encoding utf8
"==================================================" | Out-File $archivoSalida -Append -Encoding utf8

# Buscamos todos los archivos recursivamente para leer su contenido
$todosLosArchivos = Get-ChildItem -Path $PWD.Path -Recurse -File

foreach ($archivo in $todosLosArchivos) {
    
    # --- FILTROS DE SEGURIDAD Y LIMPIEZA ---
    
    # 1. Ignorar si estÃ¡ dentro de carpetas prohibidas (vendor, node_modules, etc)
    $ruta = $archivo.FullName
    $ignorar = $false
    foreach ($carpeta in $carpetasIgnoradas) {
        if ($ruta -match "[\\/]$carpeta[\\/]") { $ignorar = $true; break }
    }
    if ($ignorar) { continue }

    # 2. Ignorar archivos especÃ­ficos (imagenes, .env, el propio txt)
    if ($archivosIgnorados -contains $archivo.Name) { continue }
    if ($archivosIgnorados -contains $archivo.Extension.ToLower()) { continue }

    # --- ESCRITURA ---
    
    Write-Host "Procesando: $($archivo.Name)" -ForegroundColor Gray

    # Obtenemos ruta relativa (ej: app\Models\User.php)
    $nombreRelativo = $archivo.FullName.Replace($PWD.Path, "")
    
    # Extension para el bloque de codigo (sin el punto)
    $ext = $archivo.Extension.TrimStart(".")
    if ($ext -eq "") { $ext = "txt" }

    "`n`n--------------------------------------------------" | Out-File $archivoSalida -Append -Encoding utf8
    "ARCHIVO: $nombreRelativo" | Out-File $archivoSalida -Append -Encoding utf8
    "--------------------------------------------------" | Out-File $archivoSalida -Append -Encoding utf8

    # Usamos comillas simples para los backticks de markdown para evitar errores de PowerShell
    '```' + $ext | Out-File $archivoSalida -Append -Encoding utf8
    Get-Content $archivo.FullName | Out-File $archivoSalida -Append -Encoding utf8
    '```' | Out-File $archivoSalida -Append -Encoding utf8
}

Write-Host "`nÂ¡EXITO! Archivo '$archivoSalida' generado correctamente." -ForegroundColor Green