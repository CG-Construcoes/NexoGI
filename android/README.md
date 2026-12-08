# Msoft N.F. — APK Android (WebView)

App nativo minimo que abre apenas **login + /registrar-nf** dentro de um
WebView. Pensado para uso em celular Android na obra (leitura de chave,
captura de fotos, boletos).

## Caracteristicas

- **Login a cada abertura** (v1.2): cookies do WebView sao limpos no
  `onCreate` — a sessao nunca persiste. O e-mail fica salvo no
  SharedPreferences e preenche `#email` automaticamente (senha sempre
  digitada).
- **Acesso restrito**: navega so em `/login`, `/acesso`, `/definir-senha`,
  `/registrar-nf` (e `/ar-transmitir` que redireciona). Login completo cai
  direto no registrar-nf; qualquer outra rota volta para la.
- **Camera liberada** para o leitor de barras/QR e captura de fotos
  (`onPermissionRequest` concede automaticamente).
- **Anexos**: `input type=file` via `onShowFileChooser` — galeria
  (selecao multipla) ou camera direta (`EXTRA_OUTPUT` via `ApkProvider`).
- **Certificado autoassinado**: aceito no WebView e na checagem de update
  (`TrustManager` permissivo) — uso interno na rede `172.16.1.230`.
- **Auto-update**: a cada abertura o app baixa
  `https://172.16.1.230/apk/version.json`; se `versionCode` > instalado,
  baixa o APK e abre o instalador (o usuario toca em "Atualizar" — limite
  do Android, nao existe update 100% silencioso sem Play Store/root).
- Para mudar o servidor, ajuste `BASE`/`HOME` em `MainActivity.java`
  (ex.: `https://sistemacg.com`).

## Publicacao de nova versao

1. Incremente `android:versionCode`/`versionName` no `AndroidManifest.xml`.
2. Rode `build.ps1` (usa o toolchain portatil em `C:\Temp\apk\`: JDK 17 +
   Android SDK 34, ambos baixados pelo script original; a pasta `jdk17` e
   junction para `jdk-17.0.21.1+2` — d8 nao roda em JDK 21).
3. Copie `C:\Temp\apk\msoft-nf.apk` para `public/apk/` (WSL) e suba
   `versionCode`/`versionName` em `public/apk/version.json`.
4. Na proxima abertura, o app oferece a atualizacao.

## Assinatura

Keystore canonico em `android/msoft.keystore` **nesta pasta do Drive**
(senha `msoft123`, alias `msoft`, validade 30 anos). O `build.ps1` aponta
para ele e **falha se nao achar** — NUNCA regerar: chave nova faz o
Android recusar o update por cima nos aparelhos instalados. O arquivo
esta no `.gitignore` (nao vai para o repo); mantenha uma copia extra fora
do Drive se possivel (ex.: pendrive/gerenciador de senhas).

## Instalacao no aparelho

Transfira `public/apk/msoft-nf.apk` (ou baixe pelo Chrome do celular em
`https://172.16.1.230/apk/msoft-nf.apk` — aceite o aviso do certificado),
toque no arquivo, permita "instalar apps de fontes desconhecidas" quando
o Android pedir. Na 1a abertura, autorize a camera.
