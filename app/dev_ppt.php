<?php
declare(strict_types=1);

/*
 * Gerador da apresentacao de desenvolvimento (.pptx) — mesmo modelo do
 * deck de diretoria (PhpOffice\PhpPresentation, unidades em px 96dpi,
 * slide 16:9 = 1280x720). Fonte de dados: msoft.Dev_* (devk_para_ppt).
 */

use PhpOffice\PhpPresentation\PhpPresentation;
use PhpOffice\PhpPresentation\IOFactory;
use PhpOffice\PhpPresentation\Style\Color;
use PhpOffice\PhpPresentation\Style\Alignment;
use PhpOffice\PhpPresentation\Style\Fill;
use PhpOffice\PhpPresentation\DocumentLayout;
use PhpOffice\PhpPresentation\Shape\Drawing\Base64 as ImgBase64;

const PPT_W = 1280;
const PPT_H = 720;
const PPT_NAVY  = 'FF0F2942';
const PPT_BLUE  = 'FF2563EB';
const PPT_LIGHT = 'FFEEF2F7';
const PPT_GRAY  = 'FF5D7185';
const PPT_GREEN = 'FF15803D';
const PPT_AMBER = 'FFB45309';
const PPT_WHITE = 'FFFFFFFF';
const PPT_DARK  = 'FF172B45';
const PPT_LBLUE = 'FFBFDBFE';
const PPT_BORDA = 'FFA3B3C4';

/** Retangulo colorido (RichText vazio com fill). */
function ppt_rect($slide, int $x, int $y, int $w, int $h, string $cor): void
{
    $s = $slide->createRichTextShape();
    $s->setWidth($w)->setHeight($h)->setOffsetX($x)->setOffsetY($y);
    $s->getFill()->setFillType(Fill::FILL_SOLID)->setStartColor(new Color($cor));
}

/**
 * Caixa de texto. $linhas = string | array de [texto, opt]
 * opt: tam, bold, cor, gap (espaco antes via paragrafo extra nao — ignorado)
 */
function ppt_txt($slide, int $x, int $y, int $w, int $h, $linhas,
                 int $tam = 15, string $cor = PPT_DARK, bool $bold = false,
                 string $hAlign = Alignment::HORIZONTAL_LEFT): void
{
    $s = $slide->createRichTextShape();
    $s->setWidth($w)->setHeight($h)->setOffsetX($x)->setOffsetY($y);
    if (is_string($linhas)) {
        $linhas = [[$linhas, []]];
    }
    $first = true;
    foreach ($linhas as $lin) {
        [$texto, $opt] = is_array($lin) ? $lin : [$lin, []];
        $p = $first ? $s->getActiveParagraph() : $s->createParagraph();
        $first = false;
        $p->setAlignment(new Alignment($hAlign, Alignment::VERTICAL_TOP));
        $r = $p->createTextRun((string) $texto);
        $f = $r->getFont();
        $f->setSize($opt['tam'] ?? $tam);
        $f->setBold($opt['bold'] ?? $bold);
        $f->setName('Segoe UI');
        $f->setColor(new Color($opt['cor'] ?? $cor));
    }
}

/** Lista com marcador ▸ (itens string ou [texto, opt]). */
function ppt_bullets($slide, int $x, int $y, int $w, int $h, array $itens,
                     int $tam = 13): void
{
    $s = $slide->createRichTextShape();
    $s->setWidth($w)->setHeight($h)->setOffsetX($x)->setOffsetY($y);
    $first = true;
    foreach ($itens as $it) {
        [$texto, $opt] = is_array($it) ? $it : [$it, []];
        $p = $first ? $s->getActiveParagraph() : $s->createParagraph();
        $first = false;
        $p->setAlignment(new Alignment(Alignment::HORIZONTAL_LEFT, Alignment::VERTICAL_TOP));
        $r1 = $p->createTextRun('▸ ');
        $r1->getFont()->setSize($opt['tam'] ?? $tam)->setBold(true)
            ->setName('Segoe UI')->setColor(new Color(PPT_BLUE));
        $r2 = $p->createTextRun((string) $texto);
        $r2->getFont()->setSize($opt['tam'] ?? $tam)
            ->setBold($opt['bold'] ?? false)->setName('Segoe UI')
            ->setColor(new Color($opt['cor'] ?? PPT_DARK));
    }
}

/** Cabecalho de slide: faixa colorida + titulo + subtitulo. */
function ppt_cab($slide, string $titulo, string $sub = '', string $cor = PPT_NAVY): void
{
    ppt_rect($slide, 0, 0, PPT_W, 100, $cor);
    ppt_txt($slide, 50, 12, 1100, 60, $titulo, 26, PPT_WHITE, true);
    if ($sub !== '') {
        ppt_txt($slide, 50, 62, 1180, 32, $sub, 12, PPT_LBLUE);
    }
}

/** Imagem de anexo (base64) com moldura. */
function ppt_img($slide, string $bin, string $nome, int $x, int $y,
                 int $maxW, int $maxH): void
{
    $mime = str_ends_with(strtolower($nome), '.png') ? 'image/png' : 'image/jpeg';
    $img = new ImgBase64();
    $img->setData('data:' . $mime . ';base64,' . base64_encode($bin));
    // dimensao real para manter proporcao
    $sz = @getimagesizefromstring($bin);
    if ($sz) {
        [$iw, $ih] = $sz;
        $k = min($maxW / $iw, $maxH / $ih);
        $img->setWidth((int) ($iw * $k))->setHeight((int) ($ih * $k));
    } else {
        $img->setWidth($maxW)->setHeight($maxH);
    }
    $img->setOffsetX($x)->setOffsetY($y);
    $slide->addShape($img);
}

/** Baixa o binario de um anexo. */
function devk_anexo_bin(int $anexoId): ?array
{
    $r = query('SELECT Nome, Conteudo FROM msoft.Dev_CardAnexo WHERE Anexo_Id = ?',
        [$anexoId]);
    return $r[0] ?? null;
}

/**
 * Monta o pptx do periodo e faz stream para download.
 * $titulo / $de / $ate = Y-m-d.
 */
function devk_ppt_gerar(string $titulo, string $de, string $ate,
                        ?array $d = null): void
{
    $d ??= devk_para_ppt($de, $ate);
    $deBr = date('d/m/Y', strtotime($de));
    $ateBr = date('d/m/Y', strtotime($ate));

    $ppt = new PhpPresentation();
    $ppt->getLayout()->setDocumentLayout(DocumentLayout::LAYOUT_SCREEN_16X9);
    $ppt->getDocumentProperties()->setCreator('NexoGI')
        ->setTitle($titulo)->setSubject('Desenvolvimento e Planejamento')
        ->setCompany('CG Construções');

    /* ---- capa ---- */
    $s = $ppt->getActiveSlide();
    ppt_rect($s, 0, 0, PPT_W, PPT_H, PPT_NAVY);
    ppt_rect($s, 0, 440, PPT_W, 3, PPT_BLUE);
    ppt_txt($s, 85, 190, 1100, 110, $titulo, 40, PPT_WHITE, true);
    ppt_txt($s, 85, 300, 1100, 60,
        'Telas e melhorias do sistema — período ' . $deBr . ' a ' . $ateBr,
        16, PPT_LBLUE);
    ppt_txt($s, 85, 480, 1100, 60, [[
        'CG Construções · ' . date('d/m/Y'), ['tam' => 13, 'cor' => PPT_GRAY]]]);

    /* ---- concluidas, agrupadas por area ---- */
    $porArea = [];
    foreach ($d['concluidos'] as $c) {
        $porArea[$c['Area'] ?: 'Geral'][] = $c;
    }
    $s = $ppt->createSlide();
    ppt_cab($s, 'Concluídas e testadas no período',
        'Cards que entraram em Concluído entre ' . $deBr . ' e ' . $ateBr, PPT_GREEN);
    if (!$porArea) {
        ppt_txt($s, 50, 140, 1180, 60, 'Nenhum card concluído no período.', 14, PPT_GRAY);
    }
    $colX = [50, 655];
    $i = 0;
    foreach ($porArea as $area => $cards) {
        $x = $colX[$i % 2];
        $yBase = 130 + intdiv($i, 2) * 290;
        ppt_rect($s, $x, $yBase, 575, 44, PPT_LIGHT);
        ppt_txt($s, $x + 12, $yBase + 8, 550, 32, $area . ' (' . count($cards) . ')',
            13, PPT_NAVY, true);
        $linhas = [];
        foreach (array_slice($cards, 0, 8) as $c) {
            $linhas[] = [$c['Titulo'], []];
            if (trim((string) $c['Ganho']) !== '') {
                $linhas[] = ['     → ' . $c['Ganho'], ['tam' => 11, 'cor' => PPT_GREEN]];
            }
        }
        if (count($cards) > 8) {
            $linhas[] = ['… + ' . (count($cards) - 8) . ' itens', ['cor' => PPT_GRAY]];
        }
        ppt_bullets($s, $x + 4, $yBase + 52, 565, 225, $linhas, 12);
        $i++;
        if ($i >= 4) {
            break;
        }
    }

    /* ---- slides de screenshot: 1 card com anexo por slide ---- */
    $comImg = array_filter($d['concluidos'], fn($c) => !empty($d['anexos'][$c['Card_Id']]));
    foreach (array_slice(array_values($comImg), 0, 4) as $c) {
        $s = $ppt->createSlide();
        ppt_cab($s, $c['Titulo'], ($c['Area'] ?: 'Concluído')
            . ' · concluído em ' . date('d/m/Y', strtotime((string) $c['ConcluidoEm'])));
        $ans = array_slice($d['anexos'][$c['Card_Id']], 0, 2);
        $imgW = count($ans) > 1 ? 590 : 880;
        $x = 40;
        foreach ($ans as $a) {
            $b = devk_anexo_bin((int) $a['Anexo_Id']);
            if ($b) {
                ppt_img($s, (string) $b['Conteudo'], (string) $b['Nome'],
                    $x, 125, $imgW, 470);
                $x += $imgW + 40;
            }
        }
        if (count($ans) === 1 && trim((string) $c['Ganho']) !== '') {
            ppt_txt($s, 940, 140, 300, 200,
                [['Ganho', ['tam' => 14, 'bold' => true, 'cor' => PPT_GREEN]],
                 [$c['Ganho'], ['tam' => 12]]]);
        }
        if (trim((string) $c['Descricao']) !== '') {
            ppt_txt($s, 40, 620, 1200, 80, mb_substr($c['Descricao'], 0, 220),
                11, PPT_GRAY);
        }
    }

    /* ---- em teste ---- */
    $s = $ppt->createSlide();
    ppt_cab($s, 'Em desenvolvimento e teste',
        'Cards na coluna Em Teste agora', PPT_AMBER);
    $linhas = [];
    foreach (array_slice($d['emTeste'], 0, 14) as $c) {
        $linhas[] = [$c['Titulo'], ['bold' => true]];
        $linhas[] = ['   ' . trim(($c['Area'] ?: '') . ' — ' . ($c['Ganho'] ?: $c['Tipo']), ' —'),
            ['tam' => 11, 'cor' => PPT_GRAY]];
    }
    if (!$linhas) {
        $linhas = [['Nenhum card em teste no momento.', ['cor' => PPT_GRAY]]];
    }
    ppt_bullets($s, 50, 135, 1180, 540, $linhas, 13);

    /* ---- pipeline / a iniciar ---- */
    $s = $ppt->createSlide();
    ppt_cab($s, 'A iniciar — fila de desenvolvimento',
        'Backlog priorizado, A Fazer e Em Andamento', PPT_NAVY);
    $y = 130;
    foreach (array_slice($d['pipeline'], 0, 5) as $c) {
        ppt_rect($s, 50, $y, 330, 88, PPT_NAVY);
        ppt_txt($s, 64, $y + 8, 305, 74, [
            [$c['Coluna'], ['tam' => 9, 'cor' => PPT_LBLUE, 'bold' => true]],
            [mb_substr($c['Titulo'], 0, 70), ['tam' => 12, 'bold' => true]],
        ], 12, PPT_WHITE);
        ppt_txt($s, 405, $y + 6, 500, 78,
            mb_substr((string) $c['Descricao'], 0, 160), 11, PPT_DARK);
        $tb = $s->createRichTextShape();
        $tb->setWidth(330)->setHeight(78)->setOffsetX(915)->setOffsetY($y + 6);
        $p = $tb->getActiveParagraph();
        $r1 = $p->createTextRun('Ganho: ');
        $r1->getFont()->setSize(11)->setBold(true)
            ->setName('Segoe UI')->setColor(new Color(PPT_GREEN));
        $r2 = $p->createTextRun(mb_substr((string) $c['Ganho'], 0, 110));
        $r2->getFont()->setSize(11)->setName('Segoe UI')
            ->setColor(new Color(PPT_GRAY));
        $y += 108;
    }

    /* ---- encerramento ---- */
    $s = $ppt->createSlide();
    ppt_rect($s, 0, 0, PPT_W, PPT_H, PPT_NAVY);
    ppt_rect($s, 0, 480, PPT_W, 3, PPT_BLUE);
    ppt_txt($s, 85, 210, 1100, 90, 'Resumo do período', 36, PPT_WHITE, true);
    ppt_txt($s, 85, 310, 1100, 130, [
        [count($d['concluidos']) . ' entrega(s) concluída(s) entre ' . $deBr . ' e ' . $ateBr,
            ['tam' => 18, 'cor' => PPT_WHITE]],
        [count($d['emTeste']) . ' em teste · ' . count($d['pipeline']) . ' na fila',
            ['tam' => 18, 'cor' => PPT_WHITE]],
    ], 18);
    ppt_txt($s, 85, 610, 1100, 50,
        'NexoGI · CG Construções · gerado em ' . date('d/m/Y H:i'),
        12, PPT_GRAY);

    $nome = 'NexoGI_Dev_' . $de . '_a_' . $ate . '.pptx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation');
    header('Content-Disposition: attachment; filename="' . $nome . '"');
    IOFactory::createWriter($ppt)->save('php://output');
}
