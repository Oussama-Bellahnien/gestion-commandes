<?php

namespace App\Support;

/**
 * Generation de l'avatar par defaut d'un utilisateur.
 *
 * Tant qu'aucune photo n'a ete televersee, l'application affiche une image
 * SVG construite a la volee : les initiales de l'utilisateur sur un disque
 * degrade. La couleur est deduite d'une empreinte de l'adresse e-mail, donc
 * elle est stable dans le temps et differente d'un utilisateur a l'autre.
 *
 * Aucune donnee statique : le rendu depend uniquement des champs name et
 * email enregistres en base.
 */
class AvatarImage
{
    /**
     * Couleurs disponibles, en paires (debut et fin du degrade).
     *
     * @var array<int, array{0: string, 1: string}>
     */
    private const PALETTES = [
        ['#4338ca', '#6366f1'], // indigo
        ['#0369a1', '#0ea5e9'], // bleu
        ['#0f766e', '#14b8a6'], // teal
        ['#047857', '#10b981'], // vert
        ['#b45309', '#f59e0b'], // ambre
        ['#be185d', '#ec4899'], // rose
        ['#6d28d9', '#8b5cf6'], // violet
        ['#b91c1c', '#ef4444'], // rouge
    ];

    /**
     * Construit le SVG de l'avatar.
     *
     * @param  string  $name  Nom affiche, dont on extrait les initiales.
     * @param  string  $seed  Valeur stable (l'e-mail) qui fixe la couleur.
     */
    public static function make(string $name, string $seed): string
    {
        [$from, $to] = self::PALETTES[abs(crc32($seed)) % count(self::PALETTES)];

        $initials = self::initials($name);
        $gradient = 'av' . substr(md5($seed), 0, 10);

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128" width="128" height="128" role="img" aria-label="{$initials}">
          <defs>
            <linearGradient id="{$gradient}" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="{$from}"/>
              <stop offset="1" stop-color="{$to}"/>
            </linearGradient>
          </defs>
          <circle cx="64" cy="64" r="64" fill="url(#{$gradient})"/>
          <circle cx="96" cy="26" r="34" fill="#ffffff" opacity="0.10"/>
          <text x="64" y="64" fill="#ffffff" font-family="Segoe UI, Helvetica, Arial, sans-serif"
                font-size="48" font-weight="700" letter-spacing="1"
                text-anchor="middle" dominant-baseline="central">{$initials}</text>
        </svg>
        SVG;
    }

    /**
     * Le meme SVG, encode en URI de donnees, directement utilisable dans un
     * attribut src. Cela evite d'ecrire un fichier sur le disque pour les
     * utilisateurs qui n'ont pas televerse de photo.
     */
    public static function dataUri(string $name, string $seed): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode(self::make($name, $seed));
    }

    /**
     * Une ou deux initiales, en majuscules, echappees pour le XML.
     */
    private static function initials(string $name): string
    {
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $letters = mb_substr($parts[0] ?? '?', 0, 1)
            . mb_substr($parts[1] ?? '', 0, 1);

        return htmlspecialchars(mb_strtoupper($letters), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
