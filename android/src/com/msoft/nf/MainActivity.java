package com.msoft.nf;

import android.app.Activity;
import android.content.Intent;
import android.content.pm.PackageManager;
import android.net.Uri;
import android.net.http.SslError;
import android.os.Bundle;
import android.provider.MediaStore;
import android.webkit.CookieManager;
import android.webkit.JavascriptInterface;
import android.webkit.PermissionRequest;
import android.webkit.SslErrorHandler;
import android.webkit.ValueCallback;
import android.webkit.WebChromeClient;
import android.webkit.WebResourceRequest;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import java.io.File;
import java.io.FileOutputStream;
import java.io.InputStream;
import java.io.BufferedReader;
import java.io.InputStreamReader;
import java.util.ArrayList;
import javax.net.ssl.HttpsURLConnection;
import javax.net.ssl.SSLContext;
import javax.net.ssl.TrustManager;
import javax.net.ssl.X509TrustManager;
import javax.net.ssl.HostnameVerifier;
import javax.net.ssl.SSLSession;
import java.security.cert.X509Certificate;
import java.net.URL;

/** WebView do Msoft: so a tela de login + Registrar N.F.
 *  Certificado interno (autoassinado) aceito — uso em rede local.
 *  Anexos: input type=file via onShowFileChooser (galeria multipla
 *  ou camera). Auto-update: confere /apk/version.json a cada abertura. */
public class MainActivity extends Activity {

    private static final String BASE = "https://172.16.1.230";
    private static final String HOME = BASE + "/registrar-nf";
    private static final int REQ_FILE = 10;
    private WebView wv;
    private ValueCallback<Uri[]> fileCb;
    private Uri cameraUri;

    @Override
    protected void onCreate(Bundle b) {
        super.onCreate(b);
        if (checkSelfPermission("android.permission.CAMERA")
                != PackageManager.PERMISSION_GRANTED) {
            requestPermissions(new String[]{"android.permission.CAMERA"}, 1);
        }
        // sessao nunca persiste: cada abertura pede login de novo
        // (e-mail fica salvo p/ autosugestao; senha sempre digitada)
        CookieManager.getInstance().removeAllCookies(null);
        CookieManager.getInstance().flush();

        wv = new WebView(this);
        setContentView(wv, new android.view.ViewGroup.LayoutParams(-1, -1));
        wv.addJavascriptInterface(new Object() {
            @JavascriptInterface
            public void salvarEmail(String email) {
                getSharedPreferences("msoft", 0).edit()
                    .putString("email", email).apply();
            }
        }, "MsoftApp");
        WebSettings s = wv.getSettings();
        s.setJavaScriptEnabled(true);
        s.setDomStorageEnabled(true);
        s.setMediaPlaybackRequiresUserGesture(false);
        s.setCacheMode(WebSettings.LOAD_DEFAULT);

        wv.setWebChromeClient(new WebChromeClient() {
            @Override public void onPermissionRequest(PermissionRequest r) {
                r.grant(r.getResources()); // camera p/ leitura de barras/foto
            }
            // input type=file dentro do WebView: galeria (multipla) + camera
            @Override public boolean onShowFileChooser(WebView v,
                    ValueCallback<Uri[]> cb, FileChooserParams p) {
                if (fileCb != null) { fileCb.onReceiveValue(null); }
                fileCb = cb;
                Intent gal = new Intent(Intent.ACTION_GET_CONTENT);
                gal.addCategory(Intent.CATEGORY_OPENABLE);
                gal.setType(p != null && p.getAcceptTypes().length > 0
                            ? p.getAcceptTypes()[0] : "image/*");
                gal.putExtra(Intent.EXTRA_ALLOW_MULTIPLE,
                             p != null && p.getMode()
                                 == FileChooserParams.MODE_OPEN_MULTIPLE);
                Intent cam = new Intent(MediaStore.ACTION_IMAGE_CAPTURE);
                try {
                    File dir = getExternalFilesDir("tmp");
                    dir.mkdirs();
                    File f = File.createTempFile("cap", ".jpg", dir);
                    cameraUri = Uri.parse(
                        "content://com.msoft.nf.apkprovider/" + f.getName());
                    cam.putExtra(MediaStore.EXTRA_OUTPUT, cameraUri);
                    cam.addFlags(Intent.FLAG_GRANT_WRITE_URI_PERMISSION
                               | Intent.FLAG_GRANT_READ_URI_PERMISSION);
                } catch (Exception e) { cam = null; }
                Intent cho = Intent.createChooser(gal, "Anexar");
                if (cam != null) {
                    cho.putExtra(Intent.EXTRA_INITIAL_INTENTS,
                                 new Intent[]{cam});
                }
                startActivityForResult(cho, REQ_FILE);
                return true;
            }
        });
        wv.setWebViewClient(new WebViewClient() {
            @Override
            public void onReceivedSslError(WebView v, SslErrorHandler h,
                                           SslError e) {
                h.proceed(); // certificado interno autoassinado
            }
            // na tela de login: preenche e-mail salvo e guarda o
            // e-mail digitado ao enviar o form (senha nunca e salva)
            @Override
            public void onPageFinished(WebView v, String url) {
                Uri u = Uri.parse(url);
                String p = u.getPath() == null ? "/" : u.getPath();
                if (!(p.equals("/") || p.equals("/login"))) { return; }
                String salvo = getSharedPreferences("msoft", 0)
                        .getString("email", "");
                String js = "(function(){"
                    + "var e=document.getElementById('email');"
                    + "if(!e)return;"
                    + "e.value=" + org.json.JSONObject.quote(salvo) + ";"
                    + "var f=e.form;"
                    + "if(f&&!f._msoft){f._msoft=1;"
                    + "f.addEventListener('submit',function(){"
                    + "if(window.MsoftApp&&e.value)"
                    + "MsoftApp.salvarEmail(e.value);});}"
                    + "var s=document.getElementById('senha');"
                    + "if(s&&e.value)s.focus();"
                    + "})()";
                v.evaluateJavascript(js, null);
            }
            @Override
            public boolean shouldOverrideUrlLoading(WebView v,
                                                    WebResourceRequest r) {
                Uri u = r.getUrl();
                if (u.getHost() != null && u.getHost().equals("172.16.1.230")) {
                    String p = u.getPath() == null ? "/" : u.getPath();
                    // login completo -> vai direto p/ o registrar-nf
                    if (p.equals("/") || p.equals("/menu")) {
                        v.loadUrl(HOME);
                        return true;
                    }
                    // telas permitidas neste app
                    if (p.startsWith("/login") || p.startsWith("/acesso")
                            || p.startsWith("/definir-senha")
                            || p.startsWith("/logout")
                            || p.startsWith("/registrar-nf")
                            || p.startsWith("/ar-transmitir")) {
                        return false; // navega dentro do WebView
                    }
                    v.loadUrl(HOME); // qualquer outra -> volta p/ o registrar
                    return true;
                }
                startActivity(new Intent(Intent.ACTION_VIEW, u));
                return true;
            }
        });
        wv.loadUrl(BASE + "/login");
        checarUpdate();
    }

    @Override
    protected void onActivityResult(int req, int res, Intent data) {
        if (req == REQ_FILE && fileCb != null) {
            Uri[] uris = null;
            if (res == RESULT_OK) {
                ArrayList<Uri> lista = new ArrayList<Uri>();
                if (data != null && data.getClipData() != null) {
                    for (int i = 0; i < data.getClipData().getItemCount(); i++) {
                        lista.add(data.getClipData().getItemAt(i).getUri());
                    }
                } else if (data != null && data.getData() != null) {
                    lista.add(data.getData());
                } else if (cameraUri != null) {
                    lista.add(cameraUri); // foto da camera
                }
                uris = lista.toArray(new Uri[0]);
            }
            fileCb.onReceiveValue(uris);
            fileCb = null; cameraUri = null;
            return;
        }
        super.onActivityResult(req, res, data);
    }

    @Override
    public void onBackPressed() {
        if (wv != null && wv.canGoBack()) { wv.goBack(); return; }
        super.onBackPressed();
    }

    // ---------- auto-update ----------
    private void checarUpdate() {
        new Thread(new Runnable() { public void run() {
            try {
                String txt = httpGet(BASE + "/apk/version.json");
                org.json.JSONObject j = new org.json.JSONObject(txt);
                int novo = j.optInt("versionCode", 0);
                String url = j.optString("url", "");
                if (url.length() == 0) { return; }
                int atual = getPackageManager()
                        .getPackageInfo(getPackageName(), 0).versionCode;
                if (novo > atual) { baixarEInstalar(url); }
            } catch (Exception e) { /* sem update — segue normal */ }
        }}).start();
    }

    private void baixarEInstalar(String url) throws Exception {
        File dir = getExternalFilesDir("apk");
        if (dir == null) { return; }
        dir.mkdirs();
        final File apk = new File(dir, "nouvellesobra.apk");
        InputStream in = conn(url).getInputStream();
        FileOutputStream out = new FileOutputStream(apk);
        byte[] buf = new byte[65536]; int n;
        while ((n = in.read(buf)) > 0) { out.write(buf, 0, n); }
        out.close(); in.close();
        Intent i = new Intent(Intent.ACTION_VIEW);
        i.setDataAndType(
            Uri.parse("content://com.msoft.nf.apkprovider/" + apk.getName()),
            "application/vnd.android.package-archive");
        i.addFlags(Intent.FLAG_GRANT_READ_URI_PERMISSION
                 | Intent.FLAG_ACTIVITY_NEW_TASK);
        startActivity(i); // usuario confirma a atualizacao (limite do Android)
    }

    // ---------- HTTPS interno (self-signed) ----------
    private java.net.HttpURLConnection conn(String url) throws Exception {
        URL u = new URL(url);
        HttpsURLConnection c = (HttpsURLConnection) u.openConnection();
        TrustManager[] tudo = new TrustManager[]{ new X509TrustManager() {
            public void checkClientTrusted(X509Certificate[] c2, String a) {}
            public void checkServerTrusted(X509Certificate[] c2, String a) {}
            public X509Certificate[] getAcceptedIssuers() {
                return new X509Certificate[0];
            }
        }};
        SSLContext ctx = SSLContext.getInstance("TLS");
        ctx.init(null, tudo, new java.security.SecureRandom());
        c.setSSLSocketFactory(ctx.getSocketFactory());
        c.setHostnameVerifier(new HostnameVerifier() {
            public boolean verify(String h, SSLSession s2) { return true; }
        });
        c.setConnectTimeout(8000); c.setReadTimeout(30000);
        return c;
    }

    private String httpGet(String url) throws Exception {
        BufferedReader br = new BufferedReader(
            new InputStreamReader(conn(url).getInputStream(), "UTF-8"));
        StringBuilder sb = new StringBuilder();
        String l;
        while ((l = br.readLine()) != null) { sb.append(l); }
        br.close();
        return sb.toString();
    }
}
