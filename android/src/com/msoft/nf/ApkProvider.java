package com.msoft.nf;

import android.content.ContentProvider;
import android.content.ContentValues;
import android.database.Cursor;
import android.net.Uri;
import android.os.ParcelFileDescriptor;
import java.io.File;
import java.io.FileNotFoundException;

/** ContentProvider minimo: serve arquivos do app p/ terceiros —
 *  .apk p/ o instalador (auto-update) e .jpg p/ a camera (EXTRA_OUTPUT).
 *  Sem androidx. */
public class ApkProvider extends ContentProvider {

    @Override public boolean onCreate() { return true; }

    @Override
    public ParcelFileDescriptor openFile(Uri uri, String mode)
            throws FileNotFoundException {
        String nome = uri.getLastPathSegment();
        if (nome == null) { throw new FileNotFoundException(); }
        File dir;
        if (nome.endsWith(".apk")) {
            dir = getContext().getExternalFilesDir("apk");
        } else if (nome.endsWith(".jpg") || nome.endsWith(".jpeg")
                || nome.endsWith(".png")) {
            dir = getContext().getExternalFilesDir("tmp");
        } else {
            throw new FileNotFoundException("tipo nao permitido");
        }
        File f = new File(dir, nome);
        if (!f.exists()) { throw new FileNotFoundException(nome); }
        // camera grava via EXTRA_OUTPUT (modo escrita); instalador so le
        int modo = mode.contains("w")
            ? ParcelFileDescriptor.MODE_READ_WRITE
            : ParcelFileDescriptor.MODE_READ_ONLY;
        return ParcelFileDescriptor.open(f, modo);
    }

    @Override public Cursor query(Uri u, String[] p, String s,
            String[] a, String o) { return null; }
    @Override public String getType(Uri u) {
        String n = u.getLastPathSegment();
        if (n != null && n.endsWith(".apk")) {
            return "application/vnd.android.package-archive";
        }
        return "image/jpeg";
    }
    @Override public Uri insert(Uri u, ContentValues v) { return null; }
    @Override public int delete(Uri u, String s, String[] a) { return 0; }
    @Override public int update(Uri u, ContentValues v, String s,
            String[] a) { return 0; }
}
