<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CardHolder;

class CardHolderSeeder extends Seeder
{
    public function run(): void
    {
        if (CardHolder::count() > 0) {
            return;
        }

        $items = [
            // MASTER FACTORY COLLECTION (8 models)
            [
                'title'        => 'Wave Noir Steel & Leather',
                'category'     => 'steel',
                'badge'        => '🌊 S-Curve Notch',
                'image'        => 'assets/Card Hoder Desgin/cardholder_wave_black_steel.png',
                'description'  => 'Ergonomic brushed stainless steel shell with S-curve thumb notch & velvet interior.',
                'specs'        => 'Brushed Steel Shell, S-Curve Thumb Slide, 15-20 Cards',
                'retail_price' => '₹249',
                'bulk_price'   => 'Bulk: ₹159',
                'inquiry_text' => 'Ergonomic S-curve brushed stainless steel shell combined with textured midnight black leatherette sleeve and soft velvet inner bed. Easy-slide thumb extraction.',
                'sort_order'   => 1,
            ],
            [
                'title'        => 'Obsidian Steel Clasp Case',
                'category'     => 'steel',
                'badge'        => '✨ Steel Clasp Plate',
                'image'        => 'assets/Card Hoder Desgin/cardholder_classic_black_steel_clasp.png',
                'description'  => 'Fine-grain black vegan leather with side-mounted brushed stainless steel magnetic lock strip.',
                'specs'        => 'Fine-Grain Black Leather, Steel Engraving Strip, 25 Cards',
                'retail_price' => '₹229',
                'bulk_price'   => 'Bulk: ₹149',
                'inquiry_text' => 'Rich fine-grain black vegan leather case with side-mounted brushed stainless steel magnetic lock strip, designed for high-definition corporate logo & name etching.',
                'sort_order'   => 2,
            ],
            [
                'title'        => 'Pearl Grey Steel Clasp',
                'category'     => 'steel',
                'badge'        => '⚪ Pearl Grey Matte',
                'image'        => 'assets/Card Hoder Desgin/cardholder_pearl_grey_steel_clasp.png',
                'description'  => 'Scandinavian pearl grey matte leatherette with brushed stainless steel magnetic clasp.',
                'specs'        => 'Pearl Grey Matte, Brushed Steel Plate, Microfiber Bed',
                'retail_price' => '₹229',
                'bulk_price'   => 'Bulk: ₹149',
                'inquiry_text' => 'Modern Scandinavian pearl grey matte leatherette exterior featuring a brushed stainless steel magnetic clasp and personalization plate.',
                'sort_order'   => 3,
            ],
            [
                'title'        => 'Cognac Tan Geometric Case',
                'category'     => 'cutout',
                'badge'        => '📐 Geometric Cutout',
                'image'        => 'assets/Card Hoder Desgin/cardholder_tan_geometric_steel_frame.png',
                'description'  => 'Warm cognac tan vegan leather with architectural open steel framework & central plaque.',
                'specs'        => 'Cognac Tan Leather, Architectural Steel Frame, Center Laser Plaque',
                'retail_price' => '₹269',
                'bulk_price'   => 'Bulk: ₹179',
                'inquiry_text' => 'Warm cognac tan vegan leather with an architectural open geometric stainless steel framework and centered laser engraving plaque.',
                'sort_order'   => 4,
            ],
            [
                'title'        => 'Carbon Geometric Case',
                'category'     => 'cutout',
                'badge'        => '📐 Geometric Cutout',
                'image'        => 'assets/Card Hoder Desgin/cardholder_black_geometric_steel_frame.png',
                'description'  => 'Stealth carbon black vegan leather encased in geometric cutout steel exoskeleton.',
                'specs'        => 'Stealth Carbon Leather, Steel Exoskeleton, Velvet Bed',
                'retail_price' => '₹269',
                'bulk_price'   => 'Bulk: ₹179',
                'inquiry_text' => 'Stealth matte carbon black vegan leather encased in an architectural geometric cutout stainless steel frame with centered engraving plate.',
                'sort_order'   => 5,
            ],
            [
                'title'        => 'Obsidian Gold Clasp Case',
                'category'     => 'arched',
                'badge'        => '✨ Gold Clasp Strip',
                'image'        => 'assets/Card Hoder Desgin/cardholder_curved_black_gold_clasp.png',
                'description'  => 'Arched ergonomic flap with brushed gold metallic magnetic clasp strip for laser engraving.',
                'specs'        => 'Obsidian Black Leather, Gold Clasp Strip, Arched Flap',
                'retail_price' => '₹259',
                'bulk_price'   => 'Bulk: ₹169',
                'inquiry_text' => 'Sleek obsidian black vegan leather featuring an arched ergonomic flap and brushed gold metallic magnetic clasp strip for precision laser engraving.',
                'sort_order'   => 6,
            ],
            [
                'title'        => 'Pearl Grey Arched Case',
                'category'     => 'arched',
                'badge'        => '⚪ Arched Pearl Grey',
                'image'        => 'assets/Card Hoder Desgin/cardholder_curved_pearl_grey_steel_clasp.png',
                'description'  => 'Scandinavian pearl grey matte leather with arched contour and brushed steel lock strip.',
                'specs'        => 'Pearl Grey Matte, Stainless Clasp Strip, 25 Cards',
                'retail_price' => '₹239',
                'bulk_price'   => 'Bulk: ₹155',
                'inquiry_text' => 'Contemporary pearl grey matte vegan leather card case with arched contour flap and brushed stainless steel magnetic lock strip.',
                'sort_order'   => 7,
            ],
            [
                'title'        => 'Saddle Tan Arched Case',
                'category'     => 'arched',
                'badge'        => '🍂 Saddle Tan Arched',
                'image'        => 'assets/Card Hoder Desgin/cardholder_curved_saddle_tan_steel_clasp.png',
                'description'  => 'Warm saddle tan vegan leather with arched flap contour and brushed steel magnetic strip.',
                'specs'        => 'Saddle Tan Leather, Stainless Clasp Strip, Hidden Magnetic Seal',
                'retail_price' => '₹249',
                'bulk_price'   => 'Bulk: ₹159',
                'inquiry_text' => 'Rich saddle tan vegan leather featuring arched flap silhouette and horizontal brushed stainless steel magnetic clasp strip.',
                'sort_order'   => 8,
            ],

            // RFID POP-UP & SLIM WALLETS (4 models)
            [
                'title'        => 'Pop-Up RFID Card Case',
                'category'     => 'rfid',
                'badge'        => '⚡ Automatic Pop-Up',
                'image'        => 'assets/Card Hoder Desgin/Automatic_Pop-Up_RFID_Aluminum_Card_Case.png',
                'description'  => 'Smart aluminum card holder with bottom trigger mechanism that ejects 6 cards in a tiered cascade. Full RFID anti-theft blocking protection.',
                'specs'        => 'Tiered Cascade Eject, RFID Blocking, Anodized Aluminum',
                'retail_price' => '₹249',
                'bulk_price'   => 'Bulk: ₹159',
                'inquiry_text' => 'Smart aluminum card holder with bottom trigger mechanism that ejects 6 cards in a tiered cascade. Full RFID anti-theft blocking protection.',
                'sort_order'   => 9,
            ],
            [
                'title'        => 'Carbon Fiber Slim Wallet',
                'category'     => 'rfid',
                'badge'        => '🛡️ Carbon Fiber Shield',
                'image'        => 'assets/Card Hoder Desgin/Carbon_Fiber_Slim_Shield_Card_Wallet.png',
                'description'  => 'Aerospace-grade real carbon fiber card protector with integrated cash money clip and flexible elastic webbing bands.',
                'specs'        => 'Real Carbon Fiber, Money Clip, Slim Minimalist',
                'retail_price' => '₹399',
                'bulk_price'   => 'Bulk: ₹249',
                'inquiry_text' => 'Aerospace-grade real carbon fiber card protector with integrated cash money clip and flexible elastic webbing bands.',
                'sort_order'   => 10,
            ],
            [
                'title'        => 'Tan Leather Slim Wallet',
                'category'     => 'rfid',
                'badge'        => '🌿 Full-Grain Tan Leather',
                'image'        => 'assets/Card Hoder Desgin/Full-Grain_Tan_Leather_Dual-Slot_Card_Wallet.png',
                'description'  => 'Handcrafted genuine vegetable-tanned leather slim wallet featuring dual quick-access card slots and embossed personalization.',
                'specs'        => 'Vegetable Tanned, Dual Slot, Embossed Logo',
                'retail_price' => '₹349',
                'bulk_price'   => 'Bulk: ₹219',
                'inquiry_text' => 'Handcrafted genuine vegetable-tanned leather slim wallet featuring dual quick-access card slots and embossed personalization.',
                'sort_order'   => 11,
            ],
            [
                'title'        => 'Bi-Fold ID & Card Folder',
                'category'     => 'rfid',
                'badge'        => '📇 Executive Bi-Fold',
                'image'        => 'assets/Card Hoder Desgin/Bi-Fold_ID_Badge_& Visiting_Card_Folder.png',
                'description'  => 'Compact bi-fold executive card holder with transparent ID photo window, 4 card slots, and expandable business card pocket.',
                'specs'        => 'Transparent ID Window, 4 Card Slots, Expandable Pocket',
                'retail_price' => '₹270',
                'bulk_price'   => 'Bulk: ₹175',
                'inquiry_text' => 'Compact bi-fold executive card holder with transparent ID photo window, 4 card slots, and expandable business card pocket.',
                'sort_order'   => 12,
            ],
        ];

        foreach ($items as $item) {
            CardHolder::create($item);
        }
    }
}
