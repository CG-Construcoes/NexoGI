import subprocess, re
from PIL import Image, ImageOps, ImageFilter

im = Image.open('/root/n15hi-1.png').convert('L')
w, h = im.size
# linha da chave: ~y 14-17% da pagina, x 60-95%
c = im.crop((int(w*.56), int(h*.135), int(w*.98), int(h*.175)))
c = ImageOps.autocontrast(c, cutoff=1)
big = c.resize((c.width*3, c.height*3))
big.save('/root/k1.png')
for psm in ['7', '6', '11']:
    r = subprocess.run(['tesseract', '/root/k1.png', 'stdout',
                        '--psm', psm, '-c',
                        'tessedit_char_whitelist=0123456789 '],
                       capture_output=True, text=True)
    print(f'psm{psm}: {r.stdout.strip()!r}')
# com binarizacao
bw = big.point(lambda p: 255 if p > 140 else 0)
bw.save('/root/k2.png')
for psm in ['7', '6']:
    r = subprocess.run(['tesseract', '/root/k2.png', 'stdout',
                        '--psm', psm, '-c',
                        'tessedit_char_whitelist=0123456789 '],
                       capture_output=True, text=True)
    print(f'bw psm{psm}: {r.stdout.strip()!r}')

# valida DV da leitura humana
k = '23261107820657090144550010000122641123122840'
soma, peso = 0, 2
for ch in reversed(k[:43]):
    soma += int(ch) * peso
    peso = 2 if peso == 9 else peso + 1
dv = 11 - (soma % 11)
dv = 0 if dv >= 10 else dv
print('dv calc:', dv, '| dv na chave:', k[43], '=>', 'OK' if str(dv) == k[43] else 'ERRADO')
