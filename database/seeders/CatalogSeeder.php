<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Catalogue de demonstration : categories et produits.
 *
 * Chaque produit recoit une vraie image generee (fichier SVG ecrit dans
 * storage/app/public/products) : les fiches produits ne dependent donc
 * d'aucune image externe tout en restant de vrais fichiers televerses.
 */
class CatalogSeeder extends Seeder
{
    /**
     * Palettes utilisees pour generer les visuels des produits.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const PALETTES = [
        'Informatique'            => ['#4f46e5', '#818cf8'],
        'Smartphones & tablettes' => ['#0ea5e9', '#38bdf8'],
        'Audio & son'             => ['#db2777', '#f472b6'],
        'Electromenager'          => ['#059669', '#34d399'],
        'Accessoires'             => ['#d97706', '#fbbf24'],
        'Gaming'                  => ['#7c3aed', '#a78bfa'],
    ];

    public function run(): void
    {
        $catalog = $this->catalog();

        foreach ($catalog as $categoryName => $definition) {
            $category = Category::updateOrCreate(
                ['name' => $categoryName],
                ['description' => $definition['description']]
            );

            foreach ($definition['products'] as $data) {
                $slug = Str::slug($data['name']);

                $product = Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name'        => $data['name'],
                        'description' => $data['description'],
                        'price'       => $data['price'],
                        'quantity'    => $data['quantity'],
                        'is_active'   => $data['is_active'] ?? true,
                        'image'       => $this->makeImage($data['name'], $categoryName, $slug),
                    ]
                );

                $this->command?->getOutput()?->write('');
                unset($product);
            }
        }
    }

    /**
     * Ecrit un visuel SVG pour le produit et retourne son chemin relatif.
     */
    private function makeImage(string $name, string $categoryName, string $slug): string
    {
        [$from, $to] = self::PALETTES[$categoryName] ?? ['#334155', '#64748b'];

        $path = 'products/' . $slug . '.svg';

        $initials = Str::of($name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');

        $label    = htmlspecialchars(Str::limit($name, 28), ENT_QUOTES);
        $category = htmlspecialchars(Str::upper($categoryName), ENT_QUOTES);
        $gradient = 'g' . substr(md5($slug), 0, 8);

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" width="640" height="480" role="img" aria-label="{$label}">
          <defs>
            <linearGradient id="{$gradient}" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="{$from}"/>
              <stop offset="100%" stop-color="{$to}"/>
            </linearGradient>
          </defs>
          <rect width="640" height="480" fill="url(#{$gradient})"/>
          <circle cx="520" cy="80" r="150" fill="#ffffff" opacity="0.10"/>
          <circle cx="90" cy="420" r="110" fill="#ffffff" opacity="0.08"/>
          <text x="320" y="230" font-family="Segoe UI, Arial, sans-serif" font-size="150" font-weight="700"
                fill="#ffffff" opacity="0.95" text-anchor="middle">{$initials}</text>
          <text x="320" y="300" font-family="Segoe UI, Arial, sans-serif" font-size="30" font-weight="600"
                fill="#ffffff" opacity="0.95" text-anchor="middle">{$label}</text>
          <text x="320" y="345" font-family="Segoe UI, Arial, sans-serif" font-size="17" letter-spacing="3"
                fill="#ffffff" opacity="0.70" text-anchor="middle">{$category}</text>
        </svg>
        SVG;

        Storage::disk('public')->put($path, $svg);

        return $path;
    }

    /**
     * Donnees du catalogue de demonstration.
     *
     * @return array<string, array{description: string, products: array<int, array<string, mixed>>}>
     */
    private function catalog(): array
    {
        return [
            'Informatique' => [
                'description' => 'Ordinateurs portables, fixes et peripheriques professionnels.',
                'products' => [
                    ['name' => 'Ordinateur portable Lenis Pro 14', 'description' => "Ultraportable 14 pouces, processeur 12 coeurs, 16 Go de RAM et SSD NVMe de 512 Go. Chassis aluminium et autonomie annoncee de 12 heures.", 'price' => 10900.00, 'quantity' => 14],
                    ['name' => 'Ordinateur de bureau Atlas Tower', 'description' => "Tour bureautique complete livree avec clavier et souris. 16 Go de RAM extensibles, SSD 1 To et carte graphique dediee.", 'price' => 8450.00, 'quantity' => 7],
                    ['name' => 'Ecran incurve Vision 27', 'description' => "Moniteur 27 pouces QHD incurve, 165 Hz, temps de reponse 1 ms, pied reglable en hauteur et double entree HDMI.", 'price' => 2790.00, 'quantity' => 22],
                    ['name' => 'Clavier mecanique Nord K80', 'description' => "Clavier mecanique AZERTY retroeclaire, switches tactiles et repose-poignets magnetique amovible.", 'price' => 690.00, 'quantity' => 40],
                    ['name' => 'Imprimante laser OfficeJet L200', 'description' => "Imprimante laser monochrome recto-verso automatique, 30 pages par minute, reseau Wi-Fi et Ethernet.", 'price' => 1890.00, 'quantity' => 4],
                ],
            ],

            'Smartphones & tablettes' => [
                'description' => 'Telephones mobiles, tablettes tactiles et objets connectes.',
                'products' => [
                    ['name' => 'Smartphone Zentra X5', 'description' => "Ecran AMOLED 6,7 pouces 120 Hz, triple capteur photo 108 Mpx, batterie 5000 mAh et charge rapide 67 W.", 'price' => 5490.00, 'quantity' => 18],
                    ['name' => 'Smartphone Zentra Lite', 'description' => "Modele d'entree de gamme avec ecran 6,5 pouces, 128 Go de stockage et double SIM.", 'price' => 1890.00, 'quantity' => 35],
                    ['name' => 'Tablette Slate 11 Wi-Fi', 'description' => "Tablette 11 pouces 2K compatible stylet, 8 Go de RAM, 256 Go de stockage et haut-parleurs stereo.", 'price' => 3990.00, 'quantity' => 9],
                    ['name' => 'Montre connectee PulseFit 3', 'description' => "Suivi cardiaque continu, GPS integre, etancheite 5 ATM et autonomie de 10 jours.", 'price' => 1290.00, 'quantity' => 0],
                ],
            ],

            'Audio & son' => [
                'description' => 'Casques, ecouteurs et enceintes pour la maison et le bureau.',
                'products' => [
                    ['name' => 'Casque sans fil AuraSound H9', 'description' => "Casque circum-auriculaire a reduction de bruit active, Bluetooth 5.3 et 40 heures d'autonomie.", 'price' => 1790.00, 'quantity' => 26],
                    ['name' => 'Ecouteurs AuraBuds Air', 'description' => "Ecouteurs intra-auriculaires avec boitier de charge, mode transparence et commandes tactiles.", 'price' => 690.00, 'quantity' => 48],
                    ['name' => 'Enceinte portable BoomBox Mini', 'description' => "Enceinte Bluetooth etanche IPX7, 20 W, 15 heures d'autonomie et appairage stereo.", 'price' => 850.00, 'quantity' => 3],
                    ['name' => 'Barre de son CineBar 2.1', 'description' => "Barre de son 2.1 avec caisson de basses sans fil, HDMI ARC et modes cinema et musique.", 'price' => 2450.00, 'quantity' => 11],
                ],
            ],

            'Electromenager' => [
                'description' => 'Petit et gros electromenager pour la cuisine et la maison.',
                'products' => [
                    ['name' => 'Machine a cafe Barista Expert', 'description' => "Machine expresso 15 bars avec broyeur a grains integre et buse vapeur pour cappuccino.", 'price' => 3190.00, 'quantity' => 6],
                    ['name' => 'Robot multifonction ChefMix 5L', 'description' => "Robot patissier 1200 W, bol inox 5 litres, 8 vitesses et trois accessoires fournis.", 'price' => 1990.00, 'quantity' => 13],
                    ['name' => 'Aspirateur sans fil CycloneGo', 'description' => "Aspirateur balai sans fil 150 W, filtration HEPA et autonomie de 45 minutes.", 'price' => 1590.00, 'quantity' => 2],
                    ['name' => 'Friteuse sans huile AirFry 4L', 'description' => "Friteuse a air chaud de 4 litres, 8 programmes automatiques et panier anti-adhesif lavable.", 'price' => 890.00, 'quantity' => 21],
                ],
            ],

            'Accessoires' => [
                'description' => 'Sacs, cables, chargeurs et accessoires du quotidien.',
                'products' => [
                    ['name' => 'Sac a dos Urban Tech 20L', 'description' => "Sac a dos matelasse pour ordinateur 15,6 pouces, port USB externe et dos aere.", 'price' => 450.00, 'quantity' => 55],
                    ['name' => 'Chargeur rapide GaN 65W', 'description' => "Chargeur compact deux ports USB-C et un port USB-A, compatible ordinateurs portables.", 'price' => 390.00, 'quantity' => 60],
                    ['name' => 'Batterie externe PowerCell 20000', 'description' => "Batterie externe 20000 mAh, charge rapide 22,5 W et affichage numerique du niveau.", 'price' => 520.00, 'quantity' => 33],
                    ['name' => 'Support ergonomique DeskRise', 'description' => "Support d'ordinateur portable en aluminium, hauteur reglable sur six niveaux.", 'price' => 310.00, 'quantity' => 0],
                    ['name' => 'Housse de protection Classic 13', 'description' => "Housse rembourree 13 pouces, interieur microfibre et fermeture resistante.", 'price' => 180.00, 'quantity' => 44, 'is_active' => false],
                ],
            ],

            'Gaming' => [
                'description' => 'Consoles, manettes et peripheriques dedies au jeu video.',
                'products' => [
                    ['name' => 'Console NexGen Station', 'description' => "Console de salon 4K, SSD 1 To, manette sans fil a retour haptique incluse.", 'price' => 6490.00, 'quantity' => 5],
                    ['name' => 'Manette ProPlay Wireless', 'description' => "Manette sans fil avec palettes arriere programmables et gachettes a course reglable.", 'price' => 740.00, 'quantity' => 29],
                    ['name' => 'Souris gaming RaptorX 8K', 'description' => "Souris 26000 DPI, 8 boutons programmables, 59 grammes et capteur optique haute precision.", 'price' => 620.00, 'quantity' => 17],
                    ['name' => 'Fauteuil gamer ThroneSeat', 'description' => "Siege ergonomique inclinable a 165 degres, coussins lombaires et accoudoirs 3D.", 'price' => 2390.00, 'quantity' => 8],
                ],
            ],
        ];
    }
}
