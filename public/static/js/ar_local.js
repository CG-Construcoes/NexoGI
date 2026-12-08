/* AR Digital — fila LOCAL de notas capturadas (IndexedDB).
 * "Concluir" na tela Registrar N.F. guarda aqui; Scanner > Transmitir
 * envia e remove. Fotos/boletos vao como Blob (structured clone). */
window.ARLocal = (function () {
    var DB = 'msoft-ar', LOJA = 'notas';
    function abrir() {
        return new Promise(function (res, rej) {
            var r = indexedDB.open(DB, 1);
            r.onupgradeneeded = function () {
                r.result.createObjectStore(LOJA,
                    {keyPath: 'id', autoIncrement: true});
            };
            r.onsuccess = function () { res(r.result); };
            r.onerror = function () { rej(r.error); };
        });
    }
    function tx(modo, fn) {
        return abrir().then(function (db) {
            return new Promise(function (res, rej) {
                var t = db.transaction(LOJA, modo),
                    s = t.objectStore(LOJA),
                    rq = fn(s);
                t.oncomplete = function () { res(rq && rq.result); };
                t.onerror = function () { rej(t.error); };
            });
        });
    }
    // add devolve o id auto-incremento da nota
    function add(nota) {
        return tx('readwrite', function (s) { return s.add(nota); });
    }
    function listar() {
        return tx('readonly', function (s) { return s.getAll(); });
    }
    function remover(id) {
        return tx('readwrite', function (s) { return s.delete(id); });
    }
    // FormData no MESMO formato que a rota ar-foto-salvar recebe
    function montarFd(n, forcar) {
        var fd = new FormData();
        fd.append('base', n.base);
        fd.append('centro', n.centro);
        fd.append('centroNome', n.centroNome || '');
        fd.append('pedido', String(n.pedido));
        (n.fotos || []).forEach(function (f) {
            fd.append('fotos[]', f, f.name || 'foto.jpg');
        });
        if (n.pdfFile) { fd.append('pdf', n.pdfFile, n.pdfFile.name || 'nota.pdf'); }
        (n.boletos || []).forEach(function (f) {
            fd.append('boletos[]', f, f.name || 'boleto.jpg');
        });
        if (n.bolPdf) { fd.append('bolpdf', n.bolPdf, n.bolPdf.name || 'boletos.pdf'); }
        fd.append('sembol',
            (!(n.boletos || []).length && !n.bolPdf) ? '1' : '0');
        if (n.chaveFile) { fd.append('chaveFoto', n.chaveFile, 'chave.jpg'); }
        if (n.chave) { fd.append('chave', n.chave); }
        if (forcar) { fd.append('forcar', '1'); }
        return fd;
    }
    return {add: add, listar: listar, remover: remover, montarFd: montarFd};
})();
