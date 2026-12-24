<?php
/* Desenhos dos produtos, usados enquanto não há foto real. */
function desenho(string $tipo): string {
    $s = '<svg class="desenho" viewBox="0 0 400 260" aria-hidden="true" focusable="false">';
    $s .= '<ellipse cx="200" cy="246" rx="170" ry="8" fill="#0b1f18" opacity=".13"/>';
    if ($tipo === 'tanque') {
        $s .= '<path d="M52 112h296l-18 118H70z" fill="#e4ecea"/><path d="M236 112h112l-18 118h-94z" fill="#cbd8d5"/>'
            . '<path d="M40 92h320v24H40z" fill="#fff"/><path d="M40 110h320v6H40z" fill="#b3c4c0"/>'
            . '<path d="M58 78h284l12 16H46z" fill="#79b9c9"/>'
            . '<g fill="#f3cf7c"><path d="M86 66h52v22H86zM162 60h52v28h-52zM238 66h52v22h-52z"/></g><g fill="#dda63f"><path d="M86 80h52v8H86zM162 78h52v10h-52zM238 80h52v8h-52z"/></g>'
            . '<path d="M76 230h22v16H76zM302 230h22v16h-22z" fill="#7f918d"/><path d="M196 196h28v16h-28z" fill="#7f918d"/><circle cx="210" cy="204" r="13" fill="#5f726e"/>';
    } elseif ($tipo === 'ete') {
        foreach ([[52, 60, 106], [178, 34, 106]] as [$x, $y, $w]) {
            $h = 244 - $y;
            $s .= "<path d='M$x " . ($y + 14) . "q" . ($w / 2) . " -34 $w 0v" . ($h - 14) . "h-{$w}z' fill='#edf3f1'/>"
                . "<path d='M" . ($x + $w * .62) . " " . ($y - 1) . "q24 4 " . ($w * .38) . " 15v" . ($h - 14) . "h-" . ($w * .38) . "z' fill='#c4d3cf'/>"
                . "<path d='M$x " . ($y + 46) . "h{$w}v5h-{$w}zM$x 196h{$w}v5h-{$w}z' fill='#a9bbb6'/>";
        }
        $s .= '<path d="M158 92h20M284 120h40v110h36" fill="none" stroke="#2f7f94" stroke-width="12"/><path d="M308 146h32v14h-32z" fill="#1f5b6b"/>'
            . '<path d="M208 74v170M226 74v170' . implode('', array_map(fn($y) => "M208 {$y}h18", range(90, 230, 20))) . '" stroke="#5f726e" stroke-width="4"/>'
            . '<path d="M330 232h50v12h-50z" fill="#79b9c9"/>';
    } elseif ($tipo === 'elevatoria') {
        $s = '<svg class="desenho" viewBox="0 0 400 260" aria-hidden="true" focusable="false"><path d="M20 92h360v158H20z" fill="#b99b72"/><path d="M20 84h360v12H20z" fill="#5d8f55"/>'
            . '<path d="M132 70h136v168H132z" fill="#edf3f1"/><path d="M222 70h46v168h-46z" fill="#c4d3cf"/><path d="M120 58h160v14H120z" fill="#5f726e"/><path d="M176 48h48v10h-48z" fill="#5f726e"/>'
            . '<path d="M142 170h116v58H142z" fill="#79b9c9"/><path d="M20 128h122v16H20z" fill="#7f918d"/><path d="M142 144q12 6 12 26h-8z" fill="#79b9c9"/>'
            . '<path d="M208 206V112h172" fill="none" stroke="#2f7f94" stroke-width="12"/><path d="M188 192h40v34h-40z" fill="#1f5b6b"/><path d="M194 182h28v10h-28z" fill="#17323b"/><path d="M322 100l22 12l-22 12z" fill="#fff"/>';
    } elseif ($tipo === 'banheiro') {
        $s .= '<path d="M126 48h148v196H126z" fill="#2f7f94"/><path d="M236 48h38v196h-38z" fill="#1f5b6b"/><path d="M114 38q86 -30 172 0v14H114z" fill="#edf3f1"/><path d="M114 46h172v6H114z" fill="#b3c4c0"/>'
            . '<path d="M144 66h84v178h-84z" fill="#edf3f1"/><path d="M156 80h60v7h-60zM156 93h60v7h-60zM156 106h60v7h-60z" fill="#a9bbb6"/>'
            . '<circle cx="214" cy="160" r="6" fill="#5f726e"/><path d="M248 10h10v30h-10z" fill="#5f726e"/><path d="M118 238h164v8H118z" fill="#5f726e"/>';
    } else {
        $s .= '<path d="M46 22h9v222h-9zM345 22h9v222h-9z" fill="#8a9c97"/>';
        foreach ([84, 156, 228] as $y) {
            foreach ([64, 135, 206, 277] as $x) {
                if ($tipo === 'bola') {
                    $s .= "<circle cx='" . ($x + 30) . "' cy='" . ($y - 24) . "' r='24' fill='#c8402b'/><path d='M" . ($x + 34) . " " . ($y - 47) . "a24 24 0 0 1 0 46a34 34 0 0 0 0 -46' fill='#9c2c1b'/><circle cx='" . ($x + 21) . "' cy='" . ($y - 33) . "' r='5' fill='#e88672'/>";
                } elseif ($tipo === 'roda') {
                    $s .= "<path d='M$x " . ($y - 30) . "h60v24q-30 12 -60 0z' fill='#e0a63c'/><path d='M" . ($x + 40) . " " . ($y - 30) . "h20v24q-9 5 -20 6z' fill='#c4862a'/><ellipse cx='" . ($x + 30) . "' cy='" . ($y - 30) . "' rx='30' ry='8' fill='#f5d58a'/>";
                } elseif ($tipo === 'massa') {
                    if ($x === 64 || $x === 206) $s .= "<path d='M$x " . ($y - 8) . "q4 -24 34 -22q30 -10 60 0q30 0 34 22v8H{$x}z' fill='#f3e2b0'/><path d='M" . ($x + 90) . " " . ($y - 31) . "q34 0 38 23v8h-34z' fill='#dcc583'/>";
                } else {
                    $s .= "<path d='M$x " . ($y - 34) . "h60v34h-60z' fill='#f1c766'/><path d='M" . ($x + 46) . " " . ($y - 34) . "h14v34h-14z' fill='#d69f38'/><path d='M$x " . ($y - 34) . "h60v7h-60z' fill='#fbe3a4'/>";
                }
            }
            $s .= "<path d='M36 {$y}h328v11H36z' fill='#fff'/><path d='M36 " . ($y + 8) . "h328v5H36z' fill='#b3c4c0'/>";
        }
    }
    return $s . '</svg>';
}
