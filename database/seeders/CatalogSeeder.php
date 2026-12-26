<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Support\ProductIllustration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Catalogue de demonstration : categories et produits.
 *
 * Chaque produit recoit une vraie image, generee par App\Support\ProductIllustration
 * et enregistree dans storage/app/public/products. Le visuel est dessine selon la
 * nature du produit (ordinateur portable, casque, machine a cafe...) sur un fond
 * aux couleurs de sa categorie. L'administrateur peut remplacer n'importe laquelle
 * de ces images par une photo depuis le formulaire de modification d'un produit.
 */
class CatalogSeeder extends Seeder
{
    /**
     * Degrade de fond associe a chaque categorie.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const PALETTES = [
        'Informatique'            => ['#4338ca', '#6366f1'],
        'Smartphones & tablettes' => ['#0369a1', '#0ea5e9'],
        'Audio & son'             => ['#be185d', '#ec4899'],
        'Electromenager'          => ['#047857', '#10b981'],
        'Accessoires'             => ['#b45309', '#f59e0b'],
        'Gaming'                  => ['#6d28d9', '#8b5cf6'],
    ];

    public function run(): void
    {
        foreach ($this->catalog() as $categoryName => $definition) {

            $category = Category::updateOrCreate(
                ['name' => $categoryName],
                ['description' => $definition['description']]
            );

            foreach ($definition['products'] as $data) {
                $slug = Str::slug($data['name']);

                Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name'        => $data['name'],
                        'description' => $data['description'],
                        'price'       => $data['price'],
                        'quantity'    => $data['quantity'],
                        'is_active'   => $data['is_active'] ?? true,
                        'image'       => $this->makeImage($data, $categoryName, $slug),
                    ]
                );
            }
        }
    }

    /**
     * Genere l'illustration du produit et retourne son chemin relatif
     * sur le disque "public".
     *
     * @param  array<string, mixed>  $data
     */
    private function makeImage(array $data, string $categoryName, string $slug): string
    {
        [$from, $to] = self::PALETTES[$categoryName] ?? ['#334155', '#64748b'];

        $path = 'products/' . $slug . '.svg';

        Storage::disk('public')->put($path, ProductIllustration::make(
            shape:    $data['shape'],
            from:     $from,
            to:       $to,
            name:     $data['name'],
            category: $categoryName,
            seed:     $slug,
        ));

        return $path;
    }

    /**
     * Donnees du catalogue de demonstration.
     *
     * La cle "shape" designe l'illustration dessinee pour le produit.
     *
     * @return array<string, array{description: string, products: array<int, array<string, mixed>>}>
     */
    private function catalog(): array
    {
        return [
            'Informatique' => [
                'description' => 'Ordinateurs portables, fixes et peripheriques professionnels.',
                'products' => [
                    ['shape' => 'laptop',  'name' => 'Ordinateur portable Lenis Pro 14', 'description' => "Ultraportable 14 pouces, processeur 12 coeurs, 16 Go de RAM et SSD NVMe de 512 Go. Chassis aluminium et autonomie annoncee de 12 heures.", 'price' => 10900.00, 'quantity' => 14],
                    ['shape' => 'desktop', 'name' => 'Ordinateur de bureau Atlas Tower', 'description' => "Tour bureautique complete livree avec clavier et souris. 16 Go de RAM extensibles, SSD 1 To et carte graphique dediee.", 'price' => 8450.00, 'quantity' => 7],
                    ['shape' => 'monitor', 'name' => 'Ecran incurve Vision 27', 'description' => "Moniteur 27 pouces QHD incurve, 165 Hz, temps de reponse 1 ms, pied reglable en hauteur et double entree HDMI.", 'price' => 2790.00, 'quantity' => 22],
                    ['shape' => 'keyboard','name' => 'Clavier mecanique Nord K80', 'description' => "Clavier mecanique AZERTY retroeclaire, switches tactiles et repose-poignets magnetique amovible.", 'price' => 690.00, 'quantity' => 40],
                    ['shape' => 'printer', 'name' => 'Imprimante laser OfficeJet L200', 'description' => "Imprimante laser monochrome recto-verso automatique, 30 pages par minute, reseau Wi-Fi et Ethernet.", 'price' => 1890.00, 'quantity' => 4],
                ],
            ],

            'Smartphones & tablettes' => [
                'description' => 'Telephones mobiles, tablettes tactiles et objets connectes.',
                'products' => [
                    ['shape' => 'phone',      'name' => 'Smartphone Zentra X5', 'description' => "Ecran AMOLED 6,7 pouces 120 Hz, triple capteur photo 108 Mpx, batterie 5000 mAh et charge rapide 67 W.", 'price' => 5490.00, 'quantity' => 18],
                    ['shape' => 'phone-lite', 'name' => 'Smartphone Zentra Lite', 'description' => "Modele d'entree de gamme avec ecran 6,5 pouces, 128 Go de stockage et double SIM.", 'price' => 1890.00, 'quantity' => 35],
                    ['shape' => 'tablet',     'name' => 'Tablette Slate 11 Wi-Fi', 'description' => "Tablette 11 pouces 2K compatible stylet, 8 Go de RAM, 256 Go de stockage et haut-parleurs stereo.", 'price' => 3990.00, 'quantity' => 9],
                    ['shape' => 'watch',      'name' => 'Montre connectee PulseFit 3', 'description' => "Suivi cardiaque continu, GPS integre, etancheite 5 ATM et autonomie de 10 jours.", 'price' => 1290.00, 'quantity' => 0],
                ],
            ],

            'Audio & son' => [
                'description' => 'Casques, ecouteurs et enceintes pour la maison et le bureau.',
                'products' => [
                    ['shape' => 'headphones','name' => 'Casque sans fil AuraSound H9', 'description' => "Casque circum-auriculaire a reduction de bruit active, Bluetooth 5.3 et 40 heures d'autonomie.", 'price' => 1790.00, 'quantity' => 26],
                    ['shape' => 'earbuds',   'name' => 'Ecouteurs AuraBuds Air', 'description' => "Ecouteurs intra-auriculaires avec boitier de charge, mode transparence et commandes tactiles.", 'price' => 690.00, 'quantity' => 48],
                    ['shape' => 'speaker',   'name' => 'Enceinte portable BoomBox Mini', 'description' => "Enceinte Bluetooth etanche IPX7, 20 W, 15 heures d'autonomie et appairage stereo.", 'price' => 850.00, 'quantity' => 3],
                    ['shape' => 'soundbar',  'name' => 'Barre de son CineBar 2.1', 'description' => "Barre de son 2.1 avec caisson de basses sans fil, HDMI ARC et modes cinema et musique.", 'price' => 2450.00, 'quantity' => 11],
                ],
            ],

            'Electromenager' => [
                'description' => 'Petit et gros electromenager pour la cuisine et la maison.',
                'products' => [
                    ['shape' => 'coffee',   'name' => 'Machine a cafe Barista Expert', 'description' => "Machine expresso 15 bars avec broyeur a grains integre et buse vapeur pour cappuccino.", 'price' => 3190.00, 'quantity' => 6],
                    ['shape' => 'mixer',    'name' => 'Robot multifonction ChefMix 5L', 'description' => "Robot patissier 1200 W, bol inox 5 litres, 8 vitesses et trois accessoires fournis.", 'price' => 1990.00, 'quantity' => 13],
                    ['shape' => 'vacuum',   'name' => 'Aspirateur sans fil CycloneGo', 'description' => "Aspirateur balai sans fil 150 W, filtration HEPA et autonomie de 45 minutes.", 'price' => 1590.00, 'quantity' => 2],
                    ['shape' => 'airfryer', 'name' => 'Friteuse sans huile AirFry 4L', 'description' => "Friteuse a air chaud de 4 litres, 8 programmes automatiques et panier anti-adhesif lavable.", 'price' => 890.00, 'quantity' => 21],
                ],
            ],

            'Accessoires' => [
                'description' => 'Sacs, cables, chargeurs et accessoires du quotidien.',
                'products' => [
                    ['shape' => 'backpack',     'name' => 'Sac a dos Urban Tech 20L', 'description' => "Sac a dos matelasse pour ordinateur 15,6 pouces, port USB externe et dos aere.", 'price' => 450.00, 'quantity' => 55],
                    ['shape' => 'charger',      'name' => 'Chargeur rapide GaN 65W', 'description' => "Chargeur compact deux ports USB-C et un port USB-A, compatible ordinateurs portables.", 'price' => 390.00, 'quantity' => 60],
                    ['shape' => 'powerbank',    'name' => 'Batterie externe PowerCell 20000', 'description' => "Batterie externe 20000 mAh, charge rapide 22,5 W et affichage numerique du niveau.", 'price' => 520.00, 'quantity' => 33],
                    ['shape' => 'laptop-stand', 'name' => 'Support ergonomique DeskRise', 'description' => "Support d'ordinateur portable en aluminium, hauteur reglable sur six niveaux.", 'price' => 310.00, 'quantity' => 0],
                    ['shape' => 'sleeve',       'name' => 'Housse de protection Classic 13', 'description' => "Housse rembourree 13 pouces, interieur microfibre et fermeture resistante.", 'price' => 180.00, 'quantity' => 44, 'is_active' => false],
                ],
            ],

            'Gaming' => [
                'description' => 'Consoles, manettes et peripheriques dedies au jeu video.',
                'products' => [
                    ['shape' => 'console', 'name' => 'Console NexGen Station', 'description' => "Console de salon 4K, SSD 1 To, manette sans fil a retour haptique incluse.", 'price' => 6490.00, 'quantity' => 5],
                    ['shape' => 'gamepad', 'name' => 'Manette ProPlay Wireless', 'description' => "Manette sans fil avec palettes arriere programmables et gachettes a course reglable.", 'price' => 740.00, 'quantity' => 29],
                    ['shape' => 'mouse',   'name' => 'Souris gaming RaptorX 8K', 'description' => "Souris 26000 DPI, 8 boutons programmables, 59 grammes et capteur optique haute precision.", 'price' => 620.00, 'quantity' => 17],
                    ['shape' => 'chair',   'name' => 'Fauteuil gamer ThroneSeat', 'description' => "Siege ergonomique inclinable a 165 degres, coussins lombaires et accoudoirs 3D.", 'price' => 2390.00, 'quantity' => 8],
                ],
            ],
        ];
    }
}
