<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Keychain;

class KeychainSeeder extends Seeder
{
    public function run(): void
    {
        if (Keychain::count() > 0) {
            return;
        }

        $keychains = [
            // LEATHER (4 items)
            [
                'title'       => 'Leather Loop Key Ring',
                'category'    => 'leather',
                'badge'       => 'Full-Grain Leather',
                'image'       => 'assets/Leather_Loop_Key Ring.png',
                'price'       => 'From ₹99',
                'link'        => '/curated?subcat=Leather%20Keychains',
                'description' => 'Classic full-grain leather loop keychain with heavy-duty metal split ring.',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Engraved Leather Tab',
                'category'    => 'leather',
                'badge'       => 'Laser Engraved',
                'image'       => 'assets/Engraved_Leather_Tab_Keychain.png',
                'price'       => 'From ₹89',
                'link'        => '/curated?subcat=Leather%20Keychains',
                'description' => 'Custom engraved leather tab keychain ideal for corporate branding and names.',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Braided Leather Strap',
                'category'    => 'leather',
                'badge'       => 'Handwoven',
                'image'       => 'assets/Braided_Leather_Key_Strap.png',
                'price'       => 'From ₹119',
                'link'        => '/curated?subcat=Leather%20Keychains',
                'description' => 'Hand-braided premium leather strap with zinc alloy snap connector.',
                'sort_order'  => 3,
            ],
            [
                'title'       => 'Embossed Leather Fob',
                'category'    => 'leather',
                'badge'       => 'Hot Foil Deboss',
                'image'       => 'assets/Custom_Embossed_Leather_Fob.png',
                'price'       => 'From ₹109',
                'link'        => '/curated?subcat=Leather%20Keychains',
                'description' => 'Custom teardrop embossed leather key fob with precision stitching.',
                'sort_order'  => 4,
            ],

            // METAL & ALLOY (4 items)
            [
                'title'       => 'Polished Chrome Keychain',
                'category'    => 'metal',
                'badge'       => 'Mirror Chrome',
                'image'       => 'assets/Metal keyChains Images/Polished_Chrome_Keychain.png',
                'price'       => 'From ₹79',
                'link'        => '/curated?subcat=Metal%20Keychains',
                'description' => 'Mirror-polished solid chrome metal keychain with laser engraving.',
                'sort_order'  => 5,
            ],
            [
                'title'       => 'Heavy Duty Carabiner',
                'category'    => 'metal',
                'badge'       => 'Tactical Alloy',
                'image'       => 'assets/Metal keyChains Images/Heavy_Duty_Carabiner.png',
                'price'       => 'From ₹99',
                'link'        => '/curated?subcat=Metal%20Keychains',
                'description' => 'Tactical spring-loaded heavy duty alloy carabiner with key rings.',
                'sort_order'  => 6,
            ],
            [
                'title'       => 'Rotating Logo Keychain',
                'category'    => 'metal',
                'badge'       => '360° Spinner',
                'image'       => 'assets/Metal keyChains Images/Rotating_Logo_Keychain.png',
                'price'       => 'From ₹129',
                'link'        => '/curated?subcat=Metal%20Keychains',
                'description' => 'Double-sided 360° rotating medallion center for dual company logos.',
                'sort_order'  => 7,
            ],
            [
                'title'       => 'Gold-plated Key Ring',
                'category'    => 'metal',
                'badge'       => '24K Gold Plated',
                'image'       => 'assets/Metal keyChains Images/Gold-plated_Key_Ring.png',
                'price'       => 'From ₹149',
                'link'        => '/curated?subcat=Metal%20Keychains',
                'description' => 'Luxury 24K gold-plated executive brass keyring with high-gloss finish.',
                'sort_order'  => 8,
            ],

            // ACRYLIC & EPOXY (4 items)
            [
                'title'       => 'Acrylic Logo Charm',
                'category'    => 'acrylic',
                'badge'       => 'Double-Sided',
                'image'       => 'assets/Metal keyChains Images/Acrylic_Logo_Charm.png',
                'price'       => 'From ₹49',
                'link'        => '/curated?subcat=Acrylic%20Keychains',
                'description' => 'Crystal clear double-sided laser-cut acrylic charm with vibrant print.',
                'sort_order'  => 9,
            ],
            [
                'title'       => 'Clear Photo Keychain',
                'category'    => 'acrylic',
                'badge'       => 'Photo Insert',
                'image'       => 'assets/Metal keyChains Images/Clear_Photo_Keychain.png',
                'price'       => 'From ₹59',
                'link'        => '/curated?subcat=Acrylic%20Keychains',
                'description' => 'Transparent clear acrylic snap-in photo casing with sturdy ring.',
                'sort_order'  => 10,
            ],
            [
                'title'       => 'Custom Shape Acrylic',
                'category'    => 'acrylic',
                'badge'       => 'CNC Contour Cut',
                'image'       => 'assets/Metal keyChains Images/Custom_Shape_Acrylic.png',
                'price'       => 'From ₹65',
                'link'        => '/curated?subcat=Acrylic%20Keychains',
                'description' => 'Custom contour CNC cut acrylic keychain shaped to any brand mascot or symbol.',
                'sort_order'  => 11,
            ],
            [
                'title'       => 'Glitter Epoxy Keychain',
                'category'    => 'acrylic',
                'badge'       => 'Liquid Glitter',
                'image'       => 'assets/Metal keyChains Images/Glitter_Epoxy_Keychain.png',
                'price'       => 'From ₹79',
                'link'        => '/curated?subcat=Acrylic%20Keychains',
                'description' => 'Liquid holographic glitter dome filled epoxy keychain with dome gloss.',
                'sort_order'  => 12,
            ],

            // WOODEN & ECO-FRIENDLY (4 items)
            [
                'title'       => 'Laser Cut Bamboo Tag',
                'category'    => 'wooden',
                'badge'       => 'Eco Bamboo',
                'image'       => 'assets/Metal keyChains Images/Laser_Cut_Bamboo.png',
                'price'       => 'From ₹59',
                'link'        => '/curated?subcat=Wooden%20Keychains',
                'description' => 'Sustainable natural bamboo wood tag with precision laser dark engraving.',
                'sort_order'  => 13,
            ],
            [
                'title'       => 'Engraved Rosewood Tag',
                'category'    => 'wooden',
                'badge'       => 'Natural Rosewood',
                'image'       => 'assets/Metal keyChains Images/Engraved_Rosewood.png',
                'price'       => 'From ₹79',
                'link'        => '/curated?subcat=Wooden%20Keychains',
                'description' => 'Rich deep-grain Indian rosewood (Sheesham) keychain with beveled edges.',
                'sort_order'  => 14,
            ],
            [
                'title'       => 'Reclaimed Wood Round',
                'category'    => 'wooden',
                'badge'       => 'Eco Friendly',
                'image'       => 'assets/Metal keyChains Images/Reclaimed_Wood_Round.png',
                'price'       => 'From ₹69',
                'link'        => '/curated?subcat=Wooden%20Keychains',
                'description' => 'Circular reclaimed hardwood medallion keychain with natural bark trim.',
                'sort_order'  => 15,
            ],
            [
                'title'       => 'Maple Wood Tag',
                'category'    => 'wooden',
                'badge'       => 'Blonde Maple',
                'image'       => 'assets/Metal keyChains Images/Maple_Wood_Tag.png',
                'price'       => 'From ₹69',
                'link'        => '/curated?subcat=Wooden%20Keychains',
                'description' => 'Smooth light-blonde Canadian maple wood tag with high-contrast burn mark.',
                'sort_order'  => 16,
            ],

            // MULTI-UTILITY (4 items)
            [
                'title'       => 'Bottle Opener Keychain',
                'category'    => 'utility',
                'badge'       => '2-in-1 Tool',
                'image'       => 'assets/Bottle_Opener_Keychain.png',
                'price'       => 'From ₹89',
                'link'        => '/curated?subcat=Utility%20Keychains',
                'description' => 'Heavy-gauge anodized aluminum bottle opener tool keychain with laser branding.',
                'sort_order'  => 17,
            ],
            [
                'title'       => 'LED Torch Keychain',
                'category'    => 'utility',
                'badge'       => 'Super Bright LED',
                'image'       => 'assets/LED_Torch_Keychain.png',
                'price'       => 'From ₹99',
                'link'        => '/curated?subcat=Utility%20Keychains',
                'description' => 'Compact pocket mini LED torch flashlight keychain with push-button.',
                'sort_order'  => 18,
            ],
            [
                'title'       => 'Keychain Gift Set',
                'category'    => 'utility',
                'badge'       => 'Presentation Box',
                'image'       => 'assets/Premium_Gift_Box_Keychain_Set.png',
                'price'       => 'From ₹249',
                'link'        => '/curated?subcat=Utility%20Keychains',
                'description' => 'Luxury corporate presentation gift box containing a personalized leather keychain and card holder.',
                'sort_order'  => 19,
            ],
            [
                'title'       => 'Custom Bulk Keychain',
                'category'    => 'utility',
                'badge'       => 'Factory Bulk Slab',
                'image'       => 'assets/Custom_Logo_Corporate_Bulk_Keychain.png',
                'price'       => 'From ₹45',
                'link'        => '/curated?subcat=Utility%20Keychains',
                'description' => 'Heavy zinc chrome metal keychain customized with high quality embossed logo.',
                'sort_order'  => 20,
            ],
        ];

        foreach ($keychains as $item) {
            Keychain::create($item);
        }
    }
}
