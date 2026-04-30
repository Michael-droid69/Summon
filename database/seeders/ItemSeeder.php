<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [

            // BLADES
            ['name' => 'Kampilan of the Black Tide',      'category' => 'Blades',         'description' => 'Recovered from the dredging of the Pasig. The blade perpetually weeps black brackish water and smells heavily of ozone and forgotten sins.'],
            ['name' => 'Kalis of Severed Oaths',          'category' => 'Blades',         'description' => 'A wavy-bladed sword that hums faintly near the dishonest. Forged from bone-steel in the Sulu Archipelago.'],
            ['name' => 'Manananggal Bolo',                'category' => 'Blades',         'description' => 'Forged during a lunar eclipse in the Visayas. Only effective between dusk and the third crow of morning.' ,  'image_path'  => 'mages/items/dual.png',],
            ['name' => 'Binangon of the Hollow Saint',    'category' => 'Blades',         'description' => 'A curved blade once belonging to a diwata who forsook her name. Whispers the names of the recently dead.' ,  'image_path' => 'images/items/binagon.png' ],

            // PROJECTILES
            ['name' => 'Saltwater Bolts (Bundle of 12)',  'category' => 'Projectiles',    'description' => 'Crossbow bolts soaked in Laguna de Bay brine and blessed by a babaylan. Effective against engkantos and low-tier elementals.'],
            ['name' => 'Agimat-Tipped Arrows',            'category' => 'Projectiles',    'description' => 'Arrowheads cast from melted agimat tokens. Each arrow carries a fragment of protective intent turned outward.'],
            ['name' => 'Binhi Grenades (x3)',             'category' => 'Projectiles',    'description' => 'Seeds from a cursed santol tree, charged with displacement energy. Shatters spectral manifestations on contact.'],

            // SCROLLS
            ['name' => 'Oracion of the Unlit Road',       'category' => 'Scrolls',        'description' => 'A prayer-scroll that renders the reader temporarily invisible to entities that hunt by spiritual scent.'],
            ['name' => 'Pasma Ward Transcript',           'category' => 'Scrolls',        'description' => 'A transcribed set of counter-prayers against pasma affliction. Must be read aloud in Tagalog to activate.'],
            ['name' => 'Binding Litany of Sta. Muerte',   'category' => 'Scrolls',        'description' => 'An unsanctioned scroll of unclear origin. Temporarily immobilizes a spirit within a drawn salt circle.'],

            // ARMOR
            ['name' => 'Bark Vest of the Tigbalang',      'category' => 'Armor',          'description' => 'Woven from the bark of a balete tree struck by lightning. Resistant to spiritual clawing and ectoplasmic burns.'],
            ['name' => 'Saluyot Shroud',                  'category' => 'Armor',          'description' => 'A thin cloak treated with saluyot extract and smoked vinegar. Reduces visibility to low-intelligence spirits.'],

            // TRINKETS
            ['name' => 'Anting-Anting of the 7th Son',    'category' => 'Trinkets',       'description' => 'An amulet passed through seven generations of the same bloodline. Pulses warmly when danger approaches from the spirit plane.'],
            ['name' => 'Crocodile Tooth Pendant',         'category' => 'Trinkets',       'description' => 'Carved from the tooth of a buwaya that consumed a manananggal. Grants temporary resistance to shapeshifter mimicry.'],
            ['name' => 'Sigbin Bone Die',                 'category' => 'Trinkets',       'description' => 'A carved die made from sigbin vertebra. Results are never random — it shows what the entity most fears.'],
            ['name' => 'Black Nazarene Splinter',         'category' => 'Trinkets',       'description' => 'A sliver from a replica of the Black Nazarene. Origin contested. Repels entities affiliated with colonial-era spiritual trauma.'],

            // SPIRIT WALKERS
            ['name' => 'Vessel: Lola Caring',             'category' => 'Spirit Walkers', 'description' => 'A contained ancestral spirit willing to assist operatives in exchange for tobacco offerings and prayers at sundown.'],

            // GRAFTS
            ['name' => 'Tikbalang Sinew Wrap',            'category' => 'Grafts',         'description' => 'A strip of tikbalang tendon wound around the forearm. Enhances grip strength and allows brief bursts of supernatural speed.'],
            ['name' => 'Manananggal Membrane Patch',      'category' => 'Grafts',         'description' => 'A small membrane graft from a reformed manananggal. Allows the bearer to sense separation of body from spirit in nearby entities.'],

            // KAKUSA
            ['name' => 'Case File 0-NULL',                'category' => 'Kakusa',         'description' => 'Contents redacted. Handling authorization requires Level 5 clearance. Do not open near mirrors, water, or the recently grieving.'],
        ];

        foreach ($items as $item) {
            Item::create([
                'name'        => $item['name'],
                'category'    => $item['category'],
                'description' => $item['description'],
                'image_path'  => $item['image_path'] ?? null, 
                'status'      => 'available',
            ]);
        }
    }
}