# Build do APK Msoft N.F. via linha de comando (sem Android Studio)
$ErrorActionPreference = 'Stop'
$JDK  = 'C:\Temp\apk\jdk17'
$SDK  = 'C:\Temp\apk\sdk'
$BT   = "$SDK\build-tools\34.0.0"
$AJAR = "$SDK\platforms\android-34\android.jar"
$PROJ = 'C:\Temp\apk\proj'
$OUT  = 'C:\Temp\apk\out'
$env:JAVA_HOME = $JDK
$env:PATH = "$JDK\bin;$BT;$env:PATH"

Remove-Item $OUT -Recurse -Force -ErrorAction SilentlyContinue
New-Item -ItemType Directory -Force "$OUT\res-comp" | Out-Null
New-Item -ItemType Directory -Force "$OUT\classes"  | Out-Null
New-Item -ItemType Directory -Force "$OUT\gen"      | Out-Null
New-Item -ItemType Directory -Force "$OUT\dex"      | Out-Null

# 1) compila recursos
& "$BT\aapt2.exe" compile --dir "$PROJ\res" -o "$OUT\res.zip"
if ($LASTEXITCODE) { throw "aapt2 compile falhou" }

# 2) linka manifest+recursos -> apk base + R.java
& "$BT\aapt2.exe" link -o "$OUT\base.apk" -I $AJAR `
    --manifest "$PROJ\AndroidManifest.xml" `
    --java "$OUT\gen" --auto-add-overlay `
    "$OUT\res.zip"
if ($LASTEXITCODE) { throw "aapt2 link falhou" }

# 3) compila o java
& "$JDK\bin\javac.exe" -encoding UTF-8 -source 8 -target 8 `
    -classpath $AJAR -d "$OUT\classes" `
    "$OUT\gen\com\msoft\nf\R.java" `
    "$PROJ\src\com\msoft\nf\MainActivity.java" `
    "$PROJ\src\com\msoft\nf\ApkProvider.java"
if ($LASTEXITCODE) { throw "javac falhou" }

# 4) dex (empacota classes num jar p/ o d8)
& "$JDK\bin\jar.exe" cf "$OUT\classes.jar" -C "$OUT\classes" .
& "$BT\d8.bat" --lib $AJAR --output "$OUT\dex" "$OUT\classes.jar"
if ($LASTEXITCODE) { throw "d8 falhou" }

# 5) junta dex no apk
Copy-Item "$OUT\base.apk" "$OUT\nouvellesobra-unsigned.apk"
& "$JDK\bin\jar.exe" uf "$OUT\nouvellesobra-unsigned.apk" -C "$OUT\dex" classes.dex
if ($LASTEXITCODE) { throw "jar dex falhou" }

# 6) zipalign
& "$BT\zipalign.exe" -f 4 "$OUT\nouvellesobra-unsigned.apk" "$OUT\nouvellesobra-aligned.apk"
if ($LASTEXITCODE) { throw "zipalign falhou" }

# 7) keystore de assinatura (canonica: Drive; NUNCA regerar automatico -
#    chave nova = update recusado nos aparelhos ja instalados)
$KS = 'H:\Meu Drive\Msoft-PHP\android\msoft.keystore'
if (!(Test-Path $KS)) {
    throw "Keystore NAO encontrado em $KS - recupere o backup do Drive " +
          "(gerar uma chave nova invalida o auto-update dos aparelhos)."
}

# 8) assina
& "$BT\apksigner.bat" sign --ks $KS --ks-pass pass:msoft123 `
    --key-pass pass:msoft123 --out "C:\Temp\apk\nouvellesobra.apk" `
    "$OUT\nouvellesobra-aligned.apk"
if ($LASTEXITCODE) { throw "apksigner falhou" }

& "$BT\apksigner.bat" verify --print-certs "C:\Temp\apk\nouvellesobra.apk" | Select-Object -First 3
Write-Output ""
Write-Output "APK: C:\Temp\apk\nouvellesobra.apk"
Get-Item "C:\Temp\apk\nouvellesobra.apk" | Select-Object Name, Length
