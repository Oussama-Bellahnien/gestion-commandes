<?php

namespace App\Support;

/**
 * Generateur d'illustrations produit (SVG).
 *
 * Chaque produit de demonstration recoit un vrai visuel dessine, adapte a sa
 * nature (ordinateur portable, casque, machine a cafe...), compose sur un fond
 * degrade aux couleurs de sa categorie.
 *
 * Les fichiers produits sont de vraies images enregistrees dans
 * storage/app/public/products : l'administrateur peut les remplacer par une
 * photo depuis le formulaire de modification d'un produit.
 *
 * Repere de dessin : canevas 640 x 480, origine deplacee au centre (320, 240).
 * Les formes sont donc dessinees autour de (0, 0), dans une zone utile
 * d'environ 300 x 220.
 */
class ProductIllustration
{
    /**
     * Construit le SVG complet d'un produit.
     *
     * @param  string  $shape     cle de l'illustration (voir artwork())
     * @param  string  $from      couleur de depart du degrade de fond
     * @param  string  $to        couleur d'arrivee du degrade de fond
     * @param  string  $name      nom du produit, affiche en bas du visuel
     * @param  string  $category  nom de la categorie, affiche en surtitre
     * @param  string  $seed      valeur servant a generer un identifiant unique
     */
    public static function make(
        string $shape,
        string $from,
        string $to,
        string $name,
        string $category,
        string $seed
    ): string {
        $gid   = 'g' . substr(md5($seed), 0, 10);
        $label = htmlspecialchars(self::truncate($name, 34), ENT_QUOTES);
        $cat   = htmlspecialchars(mb_strtoupper($category), ENT_QUOTES);
        $art   = self::artwork($shape);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" width="640" height="480" role="img" aria-label="{$label}">
  <defs>
    <linearGradient id="{$gid}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$from}"/>
      <stop offset="100%" stop-color="{$to}"/>
    </linearGradient>
  </defs>

  <rect width="640" height="480" fill="url(#{$gid})"/>
  <circle cx="548" cy="72" r="150" fill="#ffffff" opacity="0.09"/>
  <circle cx="86" cy="430" r="112" fill="#ffffff" opacity="0.07"/>

  <!-- Ombre portee sous l'objet -->
  <ellipse cx="320" cy="372" rx="150" ry="16" fill="#0b1220" opacity="0.13"/>

  <g transform="translate(320 232)" fill="none" stroke="#ffffff"
     stroke-width="7" stroke-linecap="round" stroke-linejoin="round">
{$art}
  </g>

  <text x="320" y="424" font-family="Inter, Segoe UI, Arial, sans-serif" font-size="25" font-weight="700"
        fill="#ffffff" text-anchor="middle">{$label}</text>
  <text x="320" y="452" font-family="Inter, Segoe UI, Arial, sans-serif" font-size="14" font-weight="600"
        letter-spacing="3" fill="#ffffff" opacity="0.72" text-anchor="middle">{$cat}</text>
</svg>
SVG;
    }

    /**
     * Dessin propre a chaque type de produit.
     *
     * Convention : traits blancs, aplats blancs en faible opacite pour les
     * volumes, le tout centre sur l'origine.
     */
    private static function artwork(string $shape): string
    {
        return match ($shape) {

            /* ---------------- Informatique ---------------- */

            'laptop' => <<<'S'
    <rect x="-108" y="-96" width="216" height="140" rx="10" fill="#ffffff" opacity="0.16"/>
    <rect x="-108" y="-96" width="216" height="140" rx="10"/>
    <rect x="-92" y="-80" width="184" height="108" rx="5" fill="#ffffff" opacity="0.22" stroke="none"/>
    <path d="M-150 44h300l16 26a8 8 0 0 1-7 12H-159a8 8 0 0 1-7-12Z" fill="#ffffff" opacity="0.26"/>
    <path d="M-150 44h300l16 26a8 8 0 0 1-7 12H-159a8 8 0 0 1-7-12Z"/>
    <path d="M-34 62h68" stroke-width="6"/>
S,

            'desktop' => <<<'S'
    <rect x="-128" y="-98" width="112" height="196" rx="12" fill="#ffffff" opacity="0.16"/>
    <rect x="-128" y="-98" width="112" height="196" rx="12"/>
    <circle cx="-72" cy="-62" r="15"/>
    <path d="M-104 -16h64M-104 6h64M-104 28h40" stroke-width="6"/>
    <rect x="6" y="-78" width="138" height="104" rx="9" fill="#ffffff" opacity="0.16"/>
    <rect x="6" y="-78" width="138" height="104" rx="9"/>
    <path d="M75 26v26M44 52h62" stroke-width="6"/>
    <rect x="16" y="68" width="118" height="30" rx="7" fill="#ffffff" opacity="0.2"/>
    <rect x="16" y="68" width="118" height="30" rx="7"/>
S,

            'monitor' => <<<'S'
    <path d="M-158 -104h316a14 14 0 0 1 14 14v124a14 14 0 0 1-14 14h-316a14 14 0 0 1-14-14v-124a14 14 0 0 1 14-14Z" fill="#ffffff" opacity="0.16"/>
    <path d="M-158 -104h316a14 14 0 0 1 14 14v124a14 14 0 0 1-14 14h-316a14 14 0 0 1-14-14v-124a14 14 0 0 1 14-14Z"/>
    <path d="M-148 -92h296v106h-296Z" fill="#ffffff" opacity="0.2" stroke="none"/>
    <path d="M0 48v36"/>
    <path d="M-66 92h132" stroke-width="9"/>
S,

            'keyboard' => <<<'S'
    <rect x="-166" y="-56" width="332" height="118" rx="16" fill="#ffffff" opacity="0.16"/>
    <rect x="-166" y="-56" width="332" height="118" rx="16"/>
    <g stroke-width="0" fill="#ffffff" opacity="0.3">
      <rect x="-144" y="-36" width="26" height="22" rx="5"/><rect x="-110" y="-36" width="26" height="22" rx="5"/>
      <rect x="-76" y="-36" width="26" height="22" rx="5"/><rect x="-42" y="-36" width="26" height="22" rx="5"/>
      <rect x="-8" y="-36" width="26" height="22" rx="5"/><rect x="26" y="-36" width="26" height="22" rx="5"/>
      <rect x="60" y="-36" width="26" height="22" rx="5"/><rect x="94" y="-36" width="26" height="22" rx="5"/>
      <rect x="-144" y="-4" width="26" height="22" rx="5"/><rect x="-110" y="-4" width="26" height="22" rx="5"/>
      <rect x="-76" y="-4" width="26" height="22" rx="5"/><rect x="-42" y="-4" width="26" height="22" rx="5"/>
      <rect x="-8" y="-4" width="26" height="22" rx="5"/><rect x="26" y="-4" width="26" height="22" rx="5"/>
      <rect x="60" y="-4" width="26" height="22" rx="5"/><rect x="94" y="-4" width="26" height="22" rx="5"/>
      <rect x="128" y="-36" width="16" height="54" rx="5"/>
    </g>
    <rect x="-70" y="28" width="140" height="22" rx="7" fill="#ffffff" opacity="0.3" stroke="none"/>
S,

            'printer' => <<<'S'
    <rect x="-96" y="-110" width="192" height="62" rx="8" fill="#ffffff" opacity="0.2"/>
    <rect x="-96" y="-110" width="192" height="62" rx="8"/>
    <rect x="-140" y="-48" width="280" height="110" rx="14" fill="#ffffff" opacity="0.16"/>
    <rect x="-140" y="-48" width="280" height="110" rx="14"/>
    <circle cx="-96" cy="-16" r="11"/>
    <path d="M-60 -16h84" stroke-width="6"/>
    <rect x="-96" y="62" width="192" height="52" rx="8" fill="#ffffff" opacity="0.24"/>
    <rect x="-96" y="62" width="192" height="52" rx="8"/>
    <path d="M-52 20h104" stroke-width="6"/>
S,

            /* ---------------- Telephonie ---------------- */

            'phone' => <<<'S'
    <rect x="-74" y="-132" width="148" height="268" rx="26" fill="#ffffff" opacity="0.16"/>
    <rect x="-74" y="-132" width="148" height="268" rx="26"/>
    <rect x="-60" y="-116" width="120" height="226" rx="16" fill="#ffffff" opacity="0.22" stroke="none"/>
    <path d="M-20 -122h40" stroke-width="7"/>
    <rect x="12" y="-106" width="50" height="72" rx="14" fill="#ffffff" opacity="0.28" stroke="none"/>
    <circle cx="26" cy="-90" r="8" fill="#ffffff" stroke="none" opacity="0.85"/>
    <circle cx="48" cy="-90" r="8" fill="#ffffff" stroke="none" opacity="0.85"/>
    <circle cx="26" cy="-56" r="8" fill="#ffffff" stroke="none" opacity="0.85"/>
    <path d="M-24 118h48" stroke-width="7"/>
S,

            'phone-lite' => <<<'S'
    <rect x="-68" y="-124" width="136" height="252" rx="22" fill="#ffffff" opacity="0.16"/>
    <rect x="-68" y="-124" width="136" height="252" rx="22"/>
    <rect x="-55" y="-100" width="110" height="196" rx="12" fill="#ffffff" opacity="0.22" stroke="none"/>
    <circle cx="0" cy="-110" r="7" fill="#ffffff" stroke="none" opacity="0.8"/>
    <circle cx="-30" cy="-78" r="9"/>
    <circle cx="-30" cy="-48" r="9"/>
    <path d="M-26 110h52" stroke-width="7"/>
S,

            'tablet' => <<<'S'
    <rect x="-118" y="-150" width="236" height="300" rx="22" fill="#ffffff" opacity="0.16"/>
    <rect x="-118" y="-150" width="236" height="300" rx="22"/>
    <rect x="-100" y="-130" width="200" height="246" rx="10" fill="#ffffff" opacity="0.22" stroke="none"/>
    <circle cx="0" cy="132" r="11"/>
    <circle cx="0" cy="-140" r="5" fill="#ffffff" stroke="none" opacity="0.8"/>
    <path d="M134 -80v70" stroke-width="9"/>
S,

            'watch' => <<<'S'
    <path d="M-44 -148h88l-10 58h-68Z" fill="#ffffff" opacity="0.24"/>
    <path d="M-44 -148h88l-10 58h-68Z"/>
    <path d="M-34 90h68l10 58h-88Z" fill="#ffffff" opacity="0.24"/>
    <path d="M-34 90h68l10 58h-88Z"/>
    <rect x="-78" y="-92" width="156" height="184" rx="36" fill="#ffffff" opacity="0.18"/>
    <rect x="-78" y="-92" width="156" height="184" rx="36"/>
    <rect x="-60" y="-74" width="120" height="148" rx="26" fill="#ffffff" opacity="0.22" stroke="none"/>
    <path d="M0 -34v34l24 16" stroke-width="7"/>
    <path d="M84 -26v34" stroke-width="9"/>
S,

            /* ---------------- Audio ---------------- */

            'headphones' => <<<'S'
    <path d="M-124 34v-28a124 124 0 0 1 248 0v28"/>
    <path d="M-170 46a30 30 0 0 1 30-30h10a8 8 0 0 1 8 8v86a8 8 0 0 1-8 8h-10a30 30 0 0 1-30-30Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-170 46a30 30 0 0 1 30-30h10a8 8 0 0 1 8 8v86a8 8 0 0 1-8 8h-10a30 30 0 0 1-30-30Z"/>
    <path d="M170 46a30 30 0 0 0-30-30h-10a8 8 0 0 0-8 8v86a8 8 0 0 0 8 8h10a30 30 0 0 0 30-30Z" fill="#ffffff" opacity="0.2"/>
    <path d="M170 46a30 30 0 0 0-30-30h-10a8 8 0 0 0-8 8v86a8 8 0 0 0 8 8h10a30 30 0 0 0 30-30Z"/>
S,

            'earbuds' => <<<'S'
    <path d="M-120 -56a40 40 0 0 1 80 0v16a26 26 0 0 1-26 26h-28a26 26 0 0 1-26-26Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-120 -56a40 40 0 0 1 80 0v16a26 26 0 0 1-26 26h-28a26 26 0 0 1-26-26Z"/>
    <path d="M-96 -14v76a16 16 0 0 0 32 0v-76" />
    <rect x="22" y="-46" width="140" height="124" rx="26" fill="#ffffff" opacity="0.18"/>
    <rect x="22" y="-46" width="140" height="124" rx="26"/>
    <path d="M22 4h140" stroke-width="5"/>
    <circle cx="92" cy="46" r="9" fill="#ffffff" stroke="none" opacity="0.85"/>
S,

            'speaker' => <<<'S'
    <rect x="-96" y="-134" width="192" height="268" rx="30" fill="#ffffff" opacity="0.16"/>
    <rect x="-96" y="-134" width="192" height="268" rx="30"/>
    <circle cx="0" cy="-44" r="52" fill="#ffffff" opacity="0.2"/>
    <circle cx="0" cy="-44" r="52"/>
    <circle cx="0" cy="-44" r="20"/>
    <circle cx="0" cy="68" r="34"/>
    <path d="M-56 -118h112" stroke-width="5"/>
S,

            'soundbar' => <<<'S'
    <rect x="-184" y="-54" width="368" height="86" rx="28" fill="#ffffff" opacity="0.16"/>
    <rect x="-184" y="-54" width="368" height="86" rx="28"/>
    <circle cx="-118" cy="-11" r="22"/>
    <circle cx="118" cy="-11" r="22"/>
    <g stroke-width="0" fill="#ffffff" opacity="0.4">
      <circle cx="-46" cy="-11" r="5"/><circle cx="-23" cy="-11" r="5"/>
      <circle cx="0" cy="-11" r="5"/><circle cx="23" cy="-11" r="5"/><circle cx="46" cy="-11" r="5"/>
    </g>
    <rect x="-56" y="56" width="112" height="78" rx="14" fill="#ffffff" opacity="0.2"/>
    <rect x="-56" y="56" width="112" height="78" rx="14"/>
    <circle cx="0" cy="95" r="22"/>
S,

            /* ---------------- Electromenager ---------------- */

            'coffee' => <<<'S'
    <path d="M-112 -140h224v72h-224Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-112 -140h224a14 14 0 0 1 14 14v58h-252v-58a14 14 0 0 1 14-14Z"/>
    <path d="M-112 -68h224v34a14 14 0 0 1-14 14h-196a14 14 0 0 1-14-14Z"/>
    <path d="M-16 -20v26M16 -20v26" stroke-width="8"/>
    <path d="M-54 128h108a10 10 0 0 0 10-10V92h-128v26a10 10 0 0 0 10 10Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-54 128h108a10 10 0 0 0 10-10V92h-128v26a10 10 0 0 0 10 10Z"/>
    <path d="M-60 36h120a14 14 0 0 1 14 14v42h-148V50a14 14 0 0 1 14-14Z" fill="#ffffff" opacity="0.14"/>
    <path d="M-60 36h120a14 14 0 0 1 14 14v42h-148V50a14 14 0 0 1 14-14Z"/>
    <circle cx="80" cy="-108" r="14"/>
S,

            'mixer' => <<<'S'
    <path d="M-140 132h128a12 12 0 0 0 12-12V98h-152v22a12 12 0 0 0 12 12Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-140 132h128a12 12 0 0 0 12-12V98h-152v22a12 12 0 0 0 12 12Z"/>
    <path d="M-152 98h152V46a24 24 0 0 0-24-24h-104a24 24 0 0 0-24 24Z" fill="#ffffff" opacity="0.14"/>
    <path d="M-152 98h152V46a24 24 0 0 0-24-24h-104a24 24 0 0 0-24 24Z"/>
    <path d="M-124 22V-96a26 26 0 0 1 26-26h108a26 26 0 0 1 26 26v26a22 22 0 0 1-22 22H-10" fill="#ffffff" opacity="0.14"/>
    <path d="M-124 22V-96a26 26 0 0 1 26-26h108a26 26 0 0 1 26 26v26a22 22 0 0 1-22 22H-10"/>
    <path d="M-46 -48v42" stroke-width="8"/>
    <path d="M-72 -6h52l-10 66a16 16 0 0 1-32 0Z" fill="#ffffff" opacity="0.22"/>
    <path d="M-72 -6h52l-10 66a16 16 0 0 1-32 0Z"/>
    <circle cx="-96" cy="-82" r="14"/>
S,

            'vacuum' => <<<'S'
    <path d="M6 -170h40a26 26 0 0 1 0 52H24" stroke-width="9"/>
    <rect x="-32" y="-122" width="78" height="88" rx="22" fill="#ffffff" opacity="0.18"/>
    <rect x="-32" y="-122" width="78" height="88" rx="22"/>
    <circle cx="7" cy="-78" r="19"/>
    <path d="M7 -34v114" stroke-width="10"/>
    <path d="M-104 80h222a14 14 0 0 1 14 14v26a14 14 0 0 1-14 14h-222a14 14 0 0 1-14-14V94a14 14 0 0 1 14-14Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-104 80h222a14 14 0 0 1 14 14v26a14 14 0 0 1-14 14h-222a14 14 0 0 1-14-14V94a14 14 0 0 1 14-14Z"/>
S,

            'airfryer' => <<<'S'
    <path d="M-104 -124h208a20 20 0 0 1 20 20v192a28 28 0 0 1-28 28h-192a28 28 0 0 1-28-28v-192a20 20 0 0 1 20-20Z" fill="#ffffff" opacity="0.16"/>
    <path d="M-104 -124h208a20 20 0 0 1 20 20v192a28 28 0 0 1-28 28h-192a28 28 0 0 1-28-28v-192a20 20 0 0 1 20-20Z"/>
    <circle cx="66" cy="-70" r="24"/>
    <path d="M66 -84v14l10 8" stroke-width="5"/>
    <path d="M-80 -72h74" stroke-width="6"/>
    <path d="M-80 -42h52" stroke-width="6"/>
    <path d="M-110 20h220" />
    <path d="M-44 76h88" stroke-width="10"/>
S,

            /* ---------------- Accessoires ---------------- */

            'backpack' => <<<'S'
    <path d="M-96 -70a96 96 0 0 1 192 0v172a26 26 0 0 1-26 26h-140a26 26 0 0 1-26-26Z" fill="#ffffff" opacity="0.16"/>
    <path d="M-96 -70a96 96 0 0 1 192 0v172a26 26 0 0 1-26 26h-140a26 26 0 0 1-26-26Z"/>
    <path d="M-44 -78a44 44 0 0 1 88 0v22h-88Z"/>
    <path d="M-62 28h124a14 14 0 0 1 14 14v56h-152V42a14 14 0 0 1 14-14Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-62 28h124a14 14 0 0 1 14 14v56h-152V42a14 14 0 0 1 14-14Z"/>
    <path d="M-30 62h60" stroke-width="6"/>
    <path d="M-120 -40c-22 24-22 92 0 120M120 -40c22 24 22 92 0 120" stroke-width="9"/>
S,

            'charger' => <<<'S'
    <rect x="-78" y="-86" width="156" height="142" rx="26" fill="#ffffff" opacity="0.18"/>
    <rect x="-78" y="-86" width="156" height="142" rx="26"/>
    <path d="M-30 -116v30M30 -116v30" stroke-width="12"/>
    <rect x="-42" y="-30" width="28" height="38" rx="7" fill="#ffffff" opacity="0.4" stroke="none"/>
    <rect x="14" y="-30" width="28" height="38" rx="7" fill="#ffffff" opacity="0.4" stroke="none"/>
    <path d="M0 56v24c0 22-42 22-42 42" stroke-width="7"/>
    <rect x="-58" y="120" width="32" height="18" rx="6" fill="#ffffff" opacity="0.3"/>
    <rect x="-58" y="120" width="32" height="18" rx="6" stroke-width="6"/>
S,

            'powerbank' => <<<'S'
    <rect x="-150" y="-70" width="300" height="140" rx="26" fill="#ffffff" opacity="0.16"/>
    <rect x="-150" y="-70" width="300" height="140" rx="26"/>
    <rect x="-118" y="-26" width="150" height="52" rx="10"/>
    <g stroke-width="0" fill="#ffffff" opacity="0.5">
      <rect x="-108" y="-16" width="30" height="32" rx="4"/>
      <rect x="-70" y="-16" width="30" height="32" rx="4"/>
      <rect x="-32" y="-16" width="30" height="32" rx="4"/>
    </g>
    <path d="M62 -40l-26 44h28l-22 40" stroke-width="8"/>
    <path d="M118 -24v48" stroke-width="7"/>
S,

            'laptop-stand' => <<<'S'
    <path d="M-110 -36L-76 -142h152l34 106Z" fill="#ffffff" opacity="0.18"/>
    <path d="M-110 -36L-76 -142h152l34 106Z"/>
    <path d="M-62 -112h124" stroke-width="7"/>
    <path d="M-146 -22h292a12 12 0 0 1 12 12v18a12 12 0 0 1-12 12h-292a12 12 0 0 1-12-12v-18a12 12 0 0 1 12-12Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-146 -22h292a12 12 0 0 1 12 12v18a12 12 0 0 1-12 12h-292a12 12 0 0 1-12-12v-18a12 12 0 0 1 12-12Z"/>
    <path d="M-100 20v84h-58M100 20v84h58" stroke-width="9"/>
    <path d="M-176 104h352" stroke-width="9"/>
S,

            'sleeve' => <<<'S'
    <rect x="-168" y="-110" width="336" height="220" rx="26" fill="#ffffff" opacity="0.16"/>
    <rect x="-168" y="-110" width="336" height="220" rx="26"/>
    <path d="M-168 -56h336" stroke-width="6"/>
    <g stroke-width="0" fill="#ffffff" opacity="0.45">
      <rect x="-150" y="-66" width="10" height="20" rx="3"/><rect x="-126" y="-66" width="10" height="20" rx="3"/>
      <rect x="-102" y="-66" width="10" height="20" rx="3"/><rect x="-78" y="-66" width="10" height="20" rx="3"/>
      <rect x="-54" y="-66" width="10" height="20" rx="3"/><rect x="-30" y="-66" width="10" height="20" rx="3"/>
      <rect x="-6" y="-66" width="10" height="20" rx="3"/><rect x="18" y="-66" width="10" height="20" rx="3"/>
      <rect x="42" y="-66" width="10" height="20" rx="3"/><rect x="66" y="-66" width="10" height="20" rx="3"/>
      <rect x="90" y="-66" width="10" height="20" rx="3"/><rect x="114" y="-66" width="10" height="20" rx="3"/>
    </g>
    <circle cx="140" cy="-56" r="14"/>
    <path d="M-120 54h100" stroke-width="6"/>
S,

            /* ---------------- Gaming ---------------- */

            'console' => <<<'S'
    <path d="M-176 10h352a16 16 0 0 1 16 16v44a16 16 0 0 1-16 16h-352a16 16 0 0 1-16-16V26a16 16 0 0 1 16-16Z" fill="#ffffff" opacity="0.18"/>
    <path d="M-176 10h352a16 16 0 0 1 16 16v44a16 16 0 0 1-16 16h-352a16 16 0 0 1-16-16V26a16 16 0 0 1 16-16Z"/>
    <path d="M-150 -92h300a14 14 0 0 1 14 14v88h-328v-88a14 14 0 0 1 14-14Z" fill="#ffffff" opacity="0.12"/>
    <path d="M-150 -92h300a14 14 0 0 1 14 14v88h-328v-88a14 14 0 0 1 14-14Z"/>
    <path d="M-120 42h150" stroke-width="8"/>
    <circle cx="128" cy="48" r="11"/>
    <path d="M-80 -46h160" stroke-width="6"/>
S,

            'gamepad' => <<<'S'
    <path d="M-72 -46h144a92 92 0 0 1 86 124l-18 48a34 34 0 0 1-62 4l-20-42H-58l-20 42a34 34 0 0 1-62-4l-18-48a92 92 0 0 1 86-124Z" fill="#ffffff" opacity="0.16"/>
    <path d="M-72 -46h144a92 92 0 0 1 86 124l-18 48a34 34 0 0 1-62 4l-20-42H-58l-20 42a34 34 0 0 1-62-4l-18-48a92 92 0 0 1 86-124Z"/>
    <path d="M-96 18h52M-70 -8v52" stroke-width="10"/>
    <circle cx="76" cy="-4" r="13"/>
    <circle cx="112" cy="28" r="13"/>
    <circle cx="40" cy="28" r="13"/>
    <circle cx="76" cy="60" r="13"/>
S,

            'mouse' => <<<'S'
    <path d="M0 -150a96 96 0 0 1 96 96v108a96 96 0 0 1-192 0V-54A96 96 0 0 1 0-150Z" fill="#ffffff" opacity="0.16"/>
    <path d="M0 -150a96 96 0 0 1 96 96v108a96 96 0 0 1-192 0V-54A96 96 0 0 1 0-150Z"/>
    <path d="M0 -150v76"/>
    <path d="M-96 -74h192" stroke-width="6"/>
    <rect x="-12" y="-128" width="24" height="46" rx="12" fill="#ffffff" opacity="0.4"/>
    <rect x="-12" y="-128" width="24" height="46" rx="12"/>
    <path d="M-56 -16h-4M60 -16h4" stroke-width="8"/>
S,

            'chair' => <<<'S'
    <path d="M-86 -160h172a26 26 0 0 1 26 26v128a26 26 0 0 1-26 26H-86a26 26 0 0 1-26-26v-128a26 26 0 0 1 26-26Z" fill="#ffffff" opacity="0.16"/>
    <path d="M-86 -160h172a26 26 0 0 1 26 26v128a26 26 0 0 1-26 26H-86a26 26 0 0 1-26-26v-128a26 26 0 0 1 26-26Z"/>
    <path d="M-66 -120h132M-66 -82h132M-66 -44h132" stroke-width="5"/>
    <path d="M-124 20h248a22 22 0 0 1 22 22v18a22 22 0 0 1-22 22h-248a22 22 0 0 1-22-22V42a22 22 0 0 1 22-22Z" fill="#ffffff" opacity="0.2"/>
    <path d="M-124 20h248a22 22 0 0 1 22 22v18a22 22 0 0 1-22 22h-248a22 22 0 0 1-22-22V42a22 22 0 0 1 22-22Z"/>
    <path d="M0 82v44"/>
    <path d="M-92 150L0 126l92 24" stroke-width="8"/>
S,

            /* ---------------- Visuel par defaut ---------------- */

            default => <<<'S'
    <path d="M0 -130l124 62v140L0 134l-124-62V-68Z" fill="#ffffff" opacity="0.16"/>
    <path d="M0 -130l124 62v140L0 134l-124-62V-68Z"/>
    <path d="M-124 -68L0 -6l124-62M0 -6v140"/>
S,
        };
    }

    /** Coupe proprement un libelle trop long. */
    private static function truncate(string $value, int $limit): string
    {
        return mb_strlen($value) > $limit
            ? rtrim(mb_substr($value, 0, $limit - 1)) . '…'
            : $value;
    }
}
