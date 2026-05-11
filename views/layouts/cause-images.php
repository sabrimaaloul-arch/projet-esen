<?php
/**
 * cause-images.php
 * Returns image data for a cause.
 * Priority: 1) custom uploaded image_url  2) Unsplash keyword match
 *
 * Usage:
 *   $img = getCauseImage($cause['code_cause'], $cause['nom_cause'], $cause['image_url'] ?? null);
 *   // $img['url']     — full image URL
 *   // $img['thumb']   — thumbnail URL
 *   // $img['color']   — hex accent color
 *   // $img['icon']    — Bootstrap Icons class
 *   // $img['alt']     — alt text
 *   // $img['custom']  — true if using uploaded image
 */

function getCauseImage(string $code, string $nom, ?string $image_url = null): array
{
    // ── Priority 1: custom uploaded image ──────────────────────────────────
    if (!empty($image_url)) {
        // Derive accent color from code/name for the icon badge
        $fallback = _getCauseImageByKeyword($code, $nom);
        return [
            'url'    => $image_url,
            'thumb'  => $image_url,
            'color'  => $fallback['color'],
            'icon'   => $fallback['icon'],
            'alt'    => htmlspecialchars($nom),
            'custom' => true,
        ];
    }

    // ── Priority 2: Unsplash keyword match ─────────────────────────────────
    $result = _getCauseImageByKeyword($code, $nom);
    $result['custom'] = false;
    return $result;
}

function _getCauseImageByKeyword(string $code, string $nom): array
{
    $text = strtolower($code . ' ' . $nom);

    // ── Specific cause codes first ──────────────────────────────────────────
    $byCode = [
        'edu'  => 'education',
        'eau'  => 'water',
        'san'  => 'health',
        'env'  => 'environment',
        'ali'  => 'food',
        'ref'  => 'refugee',
        'log'  => 'housing',
        'ani'  => 'animal',
        'fem'  => 'women',
        'enf'  => 'children',
        'han'  => 'disability',
        'age'  => 'elderly',
        'dis'  => 'disaster',
        'cul'  => 'culture',
        'spo'  => 'sport',
    ];
    foreach ($byCode as $prefix => $topic) {
        if (str_starts_with(strtolower($code), $prefix)) {
            return _causeImageData($topic);
        }
    }

    // ── Keyword matching against name ───────────────────────────────────────
    $keywords = [
        'education'    => ['éducation','education','école','scolarité','enfant','school','child','learn'],
        'water'        => ['eau','water','puits','well','potable','irrigation'],
        'health'       => ['santé','health','médecin','médecine','hôpital','hospital','soin','care','médical'],
        'environment'  => ['environnement','environment','arbre','tree','forêt','forest','nature','écologie','ecology','planète','planet'],
        'food'         => ['alimentation','food','faim','hunger','nourriture','repas','meal','nutrition'],
        'refugee'      => ['réfugié','refugee','migrant','déplacé','displaced'],
        'housing'      => ['logement','housing','abri','shelter','maison','home','construction'],
        'animal'       => ['animal','faune','wildlife','vétérinaire','vet'],
        'women'        => ['femme','women','fille','girl','genre','gender'],
        'children'     => ['enfant','children','jeune','youth','orphelin','orphan'],
        'disability'   => ['handicap','disability','handicapé','disabled','inclusion'],
        'elderly'      => ['âgé','elderly','senior','vieux','retraité'],
        'disaster'     => ['catastrophe','disaster','urgence','emergency','séisme','earthquake','inondation','flood'],
        'culture'      => ['culture','art','patrimoine','heritage','musique','music'],
        'sport'        => ['sport','football','basket','athlétisme','jeux'],
    ];

    foreach ($keywords as $topic => $words) {
        foreach ($words as $word) {
            if (str_contains($text, $word)) {
                return _causeImageData($topic);
            }
        }
    }

    // ── Default fallback ────────────────────────────────────────────────────
    return _causeImageData('charity');
}

function _causeImageData(string $topic): array
{
    // Curated Unsplash photo IDs — stable, free, no API key needed
    // Format: https://images.unsplash.com/photo-{ID}?w=800&h=500&fit=crop&auto=format&q=80
    $map = [
        'education'   => [
            'id'    => '1503676260728-1c00570f9326',
            'color' => '#3b82f6',
            'icon'  => 'bi-book-fill',
            'alt'   => 'Éducation des enfants',
        ],
        'water'       => [
            'id'    => '1541544537156-7627a7a4aa1c',
            'color' => '#06b6d4',
            'icon'  => 'bi-droplet-fill',
            'alt'   => 'Accès à l\'eau potable',
        ],
        'health'      => [
            'id'    => '1584820927498-cad076eecebe',
            'color' => '#e94560',
            'icon'  => 'bi-heart-pulse-fill',
            'alt'   => 'Santé et médecine',
        ],
        'environment' => [
            'id'    => '1441974231531-c6227db76b6e',
            'color' => '#10b981',
            'icon'  => 'bi-tree-fill',
            'alt'   => 'Protection de l\'environnement',
        ],
        'food'        => [
            'id'    => '1488459716781-31db52582fe9',
            'color' => '#f59e0b',
            'icon'  => 'bi-basket-fill',
            'alt'   => 'Alimentation et nutrition',
        ],
        'refugee'     => [
            'id'    => '1469571486292-0ba58a3f068b',
            'color' => '#8b5cf6',
            'icon'  => 'bi-people-fill',
            'alt'   => 'Aide aux réfugiés',
        ],
        'housing'     => [
            'id'    => '1560518883-ce09059eeffa',
            'color' => '#f97316',
            'icon'  => 'bi-house-fill',
            'alt'   => 'Logement et abri',
        ],
        'animal'      => [
            'id'    => '1474511320723-9a56873867b5',
            'color' => '#84cc16',
            'icon'  => 'bi-bug-fill',
            'alt'   => 'Protection des animaux',
        ],
        'women'       => [
            'id'    => '1573496359142-b8d87734a5a2',
            'color' => '#ec4899',
            'icon'  => 'bi-gender-female',
            'alt'   => 'Autonomisation des femmes',
        ],
        'children'    => [
            'id'    => '1488521787991-ed7bbaae773c',
            'color' => '#f59e0b',
            'icon'  => 'bi-emoji-smile-fill',
            'alt'   => 'Protection de l\'enfance',
        ],
        'disability'  => [
            'id'    => '1532629345422-7515f3d16bb6',
            'color' => '#6366f1',
            'icon'  => 'bi-universal-access',
            'alt'   => 'Inclusion et handicap',
        ],
        'elderly'     => [
            'id'    => '1516307365426-bea591f05011',
            'color' => '#94a3b8',
            'icon'  => 'bi-person-fill',
            'alt'   => 'Aide aux personnes âgées',
        ],
        'disaster'    => [
            'id'    => '1547683905-f686c993aae5',
            'color' => '#ef4444',
            'icon'  => 'bi-exclamation-triangle-fill',
            'alt'   => 'Aide d\'urgence',
        ],
        'culture'     => [
            'id'    => '1513364776144-60967b0f800f',
            'color' => '#a855f7',
            'icon'  => 'bi-palette-fill',
            'alt'   => 'Culture et patrimoine',
        ],
        'sport'       => [
            'id'    => '1461896836934-ffe607ba8211',
            'color' => '#0ea5e9',
            'icon'  => 'bi-trophy-fill',
            'alt'   => 'Sport et jeunesse',
        ],
        'charity'     => [
            'id'    => '1469571486292-0ba58a3f068b',
            'color' => '#e94560',
            'icon'  => 'bi-heart-fill',
            'alt'   => 'Cause caritative',
        ],
    ];

    $d = $map[$topic] ?? $map['charity'];
    $base = 'https://images.unsplash.com/photo-' . $d['id'];

    return [
        'url'   => $base . '?w=800&h=500&fit=crop&auto=format&q=80',
        'thumb' => $base . '?w=400&h=250&fit=crop&auto=format&q=75',
        'color' => $d['color'],
        'icon'  => $d['icon'],
        'alt'   => $d['alt'],
    ];
}
