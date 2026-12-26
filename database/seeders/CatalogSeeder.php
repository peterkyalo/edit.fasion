<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Dresses', 'women-dresses', 'women', 'Dresses for every occasion, from everyday slips to standout occasion wear.', 'images/catalog/p011.jpg'],
            ['Tops & Shirts', 'women-tops', 'women', 'Blouses, tees, crop tops and shirts made to layer.', 'images/catalog/p009.jpg'],
            ['Jeans', 'women-jeans', 'women', 'Wide leg, straight, mom and skinny fits in every wash.', 'images/catalog/p017.jpg'],
            ['Trousers', 'women-trousers', 'women', 'Tailored trousers, cargos and relaxed wide-leg styles.', 'images/catalog/p021.jpg'],
            ['Jackets & Coats', 'women-jackets', 'women', 'From tailored blazers to statement faux leather and trench coats.', 'images/catalog/p016.jpg'],
            ['Knitwear', 'women-knitwear', 'women', 'Cosy jumpers, cardigans and going-out knits.', 'images/catalog/p025.jpg'],
            ['Skirts', 'women-skirts', 'women', 'Mini, midi and maxi skirts in fresh prints and classic cuts.', 'images/catalog/p059.jpg'],
            ['Shoes', 'women-shoes', 'women', 'Trainers, boots, loafers and heels for every plan.', 'images/catalog/p040.jpg'],
            ['Bags & Accessories', 'women-accessories', 'women', 'The finishing touches: bags, sunglasses and jewellery.', 'images/catalog/p046.jpg'],
            ['Shirts', 'men-shirts', 'men', 'Oxford, linen and relaxed-fit shirts for smart and casual days.', 'images/catalog/p037.jpg'],
            ['T-Shirts & Hoodies', 'men-tshirts', 'men', 'Heavyweight tees, graphic prints and everyday hoodies.', 'images/catalog/p052.jpg'],
            ['Jeans & Trousers', 'men-jeans', 'men', 'Relaxed denim, chinos and tailored trousers.', 'images/catalog/p018.jpg'],
            ['Jackets & Coats', 'men-jackets', 'men', 'Overshirts, bombers, overcoats and smart blazers.', 'images/catalog/p034.jpg'],
            ['Knitwear', 'men-knitwear', 'men', 'Fine-gauge knits, jumpers and textured cardigans.', 'images/catalog/p025.jpg'],
            ['Suits & Tailoring', 'men-suits', 'men', 'Sharp suiting and separates for big nights and big days.', 'images/catalog/p030.jpg'],
            ['Shoes', 'men-shoes', 'men', 'Trainers, Chelsea boots and smart leather shoes.', 'images/catalog/p041.jpg'],
            ['Accessories', 'men-accessories', 'men', 'Caps, bags, watches and sunglasses to finish the look.', 'images/catalog/p047.jpg'],
        ];

        foreach ($categories as $i => [$name, $slug, $gender, $desc, $image]) {
            Category::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'gender' => $gender, 'description' => $desc,
                'image' => $image, 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        $brands = [
            ['EDIT DESIGN', 'Own-label essentials and trend-led pieces, created by us, styled by you.'],
            ['ARRANGE', 'Occasion wear and considered tailoring with a modern edge.'],
            ['STUDIO 84', 'Minimalist wardrobe staples in elevated fabrics.'],
            ['NOISE MAY', 'Bold, playful trend pieces for everyday fashion.'],

            ['MONDAY CLUB', 'Denim-first fits and washed-to-perfection jeans.'],
            ['URBAN THREAD', 'Streetwear-inspired layers and relaxed silhouettes.'],
            ['NORDIC FORM', 'Textured knitwear and soft, cosy layers.'],
            ['SOLACE', 'Good-quality basics that go with everything.'],
            ['KIN & CO', 'Accessories, bags and finishing touches.'],
            ['RUNWAY EDIT', 'Statement footwear designed to be worn on repeat.'],
        ];

        foreach ($brands as $i => [$name, $desc]) {
            Brand::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'description' => $desc, 'is_active' => true,
            ]);
        }

        $cat = Category::pluck('id', 'slug')->all();
        $brand = Brand::pluck('id', 'slug')->all();

        // [name, category, brand, gender, price, was, colour, hex, images[], sizesKey, new, featured]
        $products = [
            ['Satin Bias-Cut Midi Slip Dress in Champagne', 'women-dresses', 'arrange', 'women', 48.00, 65.00, 'Champagne', '#e8d8bd', ['p011','p054','p006'], 'clothes', true, true],
            ['Floral Tiered Ruffle Midi Dress', 'women-dresses', 'noise-may', 'women', 52.00, null, 'Multi', '#c97d7d', ['p012','p056','p057'], 'clothes', true, false],
            ['Ribbed Bodycon Midi Dress in Black', 'women-dresses', 'edit-design', 'women', 34.00, null, 'Black', '#1c1c1c', ['p054','p011','p058'], 'clothes', false, true],
            ['Square Neck Puff Sleeve Sundress', 'women-dresses', 'noise-may', 'women', 42.00, 55.00, 'Cream', '#efe9dc', ['p058','p057','p012'], 'clothes', true, false],
            ['Slinky Cowl Neck Maxi Dress', 'women-dresses', 'arrange', 'women', 58.00, null, 'Forest', '#2f4a3c', ['p056','p054','p008'], 'clothes', true, true],
            ['Shirred Waist Wrap Mini Dress', 'women-dresses', 'edit-design', 'women', 38.00, 49.00, 'Navy', '#243047', ['p057','p058','p011'], 'clothes', false, false],
            ['Oversized Poplin Button-Down Shirt', 'women-tops', 'studio-84', 'women', 32.00, null, 'White', '#f5f5f3', ['p027','p009','p028'], 'clothes', true, true],
            ['Striped Long Sleeve Oxford Shirt', 'women-tops', 'edit-design', 'women', 29.00, 39.00, 'Blue Stripe', '#8eaac8', ['p028','p027','p009'], 'clothes', false, false],
            ['Cropped Cotton T-Shirt in Washed Grey', 'women-tops', 'noise-may', 'women', 16.00, null, 'Grey', '#a9a9a6', ['p022','p023','p024'], 'clothes', true, false],
            ['Relaxed Boxy Tee in Optic White', 'women-tops', 'solace', 'women', 18.00, null, 'White', '#f7f7f5', ['p023','p022','p024'], 'clothes', false, true],
            ['Graphic Print Cotton Tee', 'women-tops', 'urban-thread', 'women', 22.00, 28.00, 'Black', '#222222', ['p024','p022','p023'], 'clothes', false, false],
            ['Draped Satin Blouse with Tie Neck', 'women-tops', 'arrange', 'women', 36.00, null, 'Stone', '#d8cfc0', ['p009','p027','p026'], 'clothes', true, false],
            ['High Neck Ribbed Long Sleeve Top', 'women-tops', 'edit-design', 'women', 20.00, null, 'Black', '#1a1a1a', ['p026','p025','p023'], 'clothes', false, false],
            ['Wide Leg High Waist Jeans in Mid Blue', 'women-jeans', 'monday-club', 'women', 46.00, null, 'Mid Blue', '#4b6e96', ['p017','p018','p021'], 'clothes', true, true],
            ['Straight Leg Jeans in Vintage Wash', 'women-jeans', 'monday-club', 'women', 48.00, 62.00, 'Vintage Blue', '#6f8dab', ['p018','p017','p021'], 'clothes', false, true],
            ['Relaxed Mom Jeans in Ecru', 'women-jeans', 'edit-design', 'women', 44.00, null, 'Ecru', '#e5dfd2', ['p021','p017','p018'], 'clothes', true, false],
            ['Tailored Wide Leg Trousers in Sand', 'women-trousers', 'studio-84', 'women', 42.00, null, 'Sand', '#d6c5ab', ['p021','p018','p017'], 'clothes', true, true],
            ['Pleated Tapered Smart Trousers', 'women-trousers', 'arrange', 'women', 45.00, 58.00, 'Charcoal', '#4a4a4c', ['p018','p021','p026'], 'clothes', false, false],
            ['Oversized Wool-Mix Tailored Blazer', 'women-jackets', 'arrange', 'women', 78.00, null, 'Stone Check', '#c9bba6', ['p016','p005','p020'], 'clothes', true, true],
            ['Cropped Faux Leather Biker Jacket', 'women-jackets', 'edit-design', 'women', 68.00, 88.00, 'Black', '#191919', ['p019','p016','p020'], 'clothes', false, true],
            ['Longline Belted Trench Coat', 'women-jackets', 'studio-84', 'women', 96.00, null, 'Camel', '#b4916d', ['p020','p016','p004'], 'clothes', true, false],
            ['Washed Denim Oversized Jacket', 'women-jackets', 'monday-club', 'women', 62.00, null, 'Light Blue', '#8da9c4', ['p005','p019','p016'], 'clothes', false, false],
            ['Chunky Rib-Knit Jumper in Oatmeal', 'women-knitwear', 'nordic-form', 'women', 44.00, 56.00, 'Oatmeal', '#dcd3c4', ['p025','p060','p061'], 'clothes', true, true],
            ['Cropped Cardigan with Button Front', 'women-knitwear', 'nordic-form', 'women', 38.00, null, 'Chocolate', '#4a3528', ['p060','p025','p061'], 'clothes', false, false],
            ['Fine-Knit Roll Neck Top', 'women-knitwear', 'edit-design', 'women', 30.00, null, 'Black', '#202020', ['p061','p025','p060'], 'clothes', false, false],
            ['Satin A-Line Midi Skirt', 'women-skirts', 'arrange', 'women', 36.00, 46.00, 'Black', '#212121', ['p059','p008','p058'], 'clothes', true, false],
            ['Denim Split-Hem Mini Skirt', 'women-skirts', 'monday-club', 'women', 32.00, null, 'Mid Blue', '#52749b', ['p008','p059','p017'], 'clothes', false, false],
            ['Pointed Toe Kitten Heel Slingbacks', 'women-shoes', 'runway-edit', 'women', 46.00, 59.00, 'Black', '#1e1e1e', ['p040','p054','p040'], 'shoes', true, true],
            ['Chunky Platform Trainers in White', 'women-shoes', 'runway-edit', 'women', 54.00, null, 'White', '#f4f4f2', ['p042','p044','p045'], 'shoes', true, true],
            ['Square Toe Strappy Sandals', 'women-shoes', 'runway-edit', 'women', 39.00, 49.00, 'Nude', '#d9bda6', ['p043','p040','p042'], 'shoes', false, false],
            ['Retro Court Trainers in Tan', 'women-shoes', 'runway-edit', 'women', 58.00, null, 'Tan', '#b57b4c', ['p045','p042','p043'], 'shoes', false, false],
            ['Structured Leather-Look Tote Bag', 'women-accessories', 'kin-co', 'women', 42.00, null, 'Black', '#1c1c1c', ['p046','p076','p077'], 'onesize', true, true],
            ['Quilted Shoulder Bag with Chain Strap', 'women-accessories', 'kin-co', 'women', 38.00, 48.00, 'Cream', '#ede6d8', ['p076','p046','p077'], 'onesize', false, false],
            ['Oversized Square Frame Sunglasses', 'women-accessories', 'kin-co', 'unisex', 18.00, null, 'Tortoise', '#6b4423', ['p048','p049','p050'], 'onesize', true, false],
            ['Layered Gold-Tone Necklace Set', 'women-accessories', 'kin-co', 'women', 16.00, 22.00, 'Gold', '#d4a94e', ['p050','p051','p048'], 'onesize', false, false],
            ['Mini Crossbody Bag in Chocolate', 'women-accessories', 'kin-co', 'women', 34.00, null, 'Chocolate', '#4d3527', ['p077','p076','p046'], 'onesize', true, false],
            ['Boxy Canvas Backpack', 'women-accessories', 'urban-thread', 'unisex', 36.00, null, 'Black', '#242424', ['p047','p046','p076'], 'onesize', false, false],
            ['Oxford Regular Fit Cotton Shirt', 'men-shirts', 'studio-84', 'men', 34.00, null, 'Light Blue', '#a7c3de', ['p037','p035','p031'], 'clothes', true, true],
            ['Relaxed Linen Blend Shirt in Ecru', 'men-shirts', 'solace', 'men', 36.00, 46.00, 'Ecru', '#e9e2d3', ['p035','p037','p031'], 'clothes', false, false],
            ['Oversized Heavyweight Tee in Washed Black', 'men-tshirts', 'urban-thread', 'men', 24.00, null, 'Washed Black', '#333333', ['p022','p023','p052'], 'clothes', true, true],
            ['Boxy Cotton T-Shirt in White', 'men-tshirts', 'solace', 'men', 20.00, null, 'White', '#f5f5f3', ['p023','p022','p024'], 'clothes', false, false],
            ['Loopback Hoodie in Heather Grey', 'men-tshirts', 'urban-thread', 'men', 48.00, 62.00, 'Grey', '#9e9e9c', ['p052','p025','p022'], 'clothes', true, false],
            ['Relaxed Straight Leg Jeans in Dark Indigo', 'men-jeans', 'monday-club', 'men', 48.00, null, 'Dark Indigo', '#2f4563', ['p018','p017','p021'], 'clothes', true, true],
            ['Tapered Pleated Chinos in Stone', 'men-jeans', 'studio-84', 'men', 44.00, 55.00, 'Stone', '#d2c7b5', ['p021','p018','p017'], 'clothes', false, false],
            ['Wool-Blend Overcoat in Charcoal', 'men-jackets', 'arrange', 'men', 118.00, null, 'Charcoal', '#3d3d40', ['p034','p031','p036'], 'clothes', true, true],
            ['Washed Leather-Look Biker Jacket', 'men-jackets', 'edit-design', 'men', 86.00, 110.00, 'Black', '#1d1d1d', ['p019','p034','p020'], 'clothes', false, false],
            ['Cotton Twill Overshirt in Olive', 'men-jackets', 'urban-thread', 'men', 56.00, null, 'Olive', '#59614b', ['p020','p034','p052'], 'clothes', true, false],
            ['Fine Merino Crew Neck Jumper', 'men-knitwear', 'nordic-form', 'men', 52.00, null, 'Navy', '#28364a', ['p025','p060','p061'], 'clothes', false, true],
            ['Textured Half-Zip Knit in Cream', 'men-knitwear', 'nordic-form', 'men', 54.00, 68.00, 'Cream', '#e6e0d2', ['p060','p025','p061'], 'clothes', true, false],
            ['Slim Fit Two-Piece Suit in Midnight', 'men-suits', 'arrange', 'men', 165.00, 210.00, 'Midnight', '#232c3d', ['p030','p036','p039'], 'clothes', false, true],
            ['Tailored Single Breasted Blazer in Navy', 'men-suits', 'arrange', 'men', 92.00, null, 'Navy', '#25344d', ['p036','p030','p039'], 'clothes', true, false],
            ['Slim Fit Waistcoat in Check', 'men-suits', 'arrange', 'men', 48.00, 60.00, 'Grey Check', '#78787a', ['p039','p036','p030'], 'clothes', false, false],
            ['Leather Derby Shoes in Dark Brown', 'men-shoes', 'runway-edit', 'men', 74.00, null, 'Dark Brown', '#4c3120', ['p041','p042','p045'], 'shoes', false, true],
            ['Minimal White Low-Top Trainers', 'men-shoes', 'runway-edit', 'men', 62.00, null, 'White', '#f3f3f1', ['p044','p042','p041'], 'shoes', true, true],
            ['Suede Chelsea Boots in Sand', 'men-shoes', 'runway-edit', 'men', 78.00, 95.00, 'Sand', '#bda284', ['p045','p041','p080'], 'shoes', false, false],
            ['Minimalist Silver-Tone Watch', 'men-accessories', 'kin-co', 'men', 65.00, null, 'Silver', '#c9c9c9', ['p049','p048','p050'], 'onesize', false, true],
            ['Classic Acetate Sunglasses in Black', 'men-accessories', 'kin-co', 'unisex', 22.00, 28.00, 'Black', '#1a1a1a', ['p048','p049','p047'], 'onesize', true, false],
            ['Nylon Utility Crossbody Bag', 'men-accessories', 'urban-thread', 'men', 32.00, null, 'Black', '#262626', ['p047','p046','p049'], 'onesize', true, false],
        ];

        $sizeSets = [
            'clothes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
            'shoes' => ['36', '37', '38', '39', '40', '41', '42', '43', '44'],
            'onesize' => ['ONE SIZE'],
        ];

        foreach ($products as $idx => $p) {
            [$name, $catSlug, $brandSlug, $gender, $price, $was, $colour, $hex, $imgs, $sizeKey, $isNew, $isFeatured] = $p;

            $product = Product::updateOrCreate(['sku' => 'ED-' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT)], [
                'name' => $name,
                'slug' => Str::slug($name),
                'short_description' => $this->shortDescription($catSlug),
                'description' => $this->description($name, $colour, $catSlug),
                'fabric' => $this->fabric($catSlug),
                'category_id' => $cat[$catSlug],
                'brand_id' => $brand[$brandSlug],
                'gender' => $gender,
                'price' => $this->kes((float) $price),
                'compare_at_price' => $was ? $this->kes((float) $was) : null,
                'cost' => round($price * 0.42, 2),
                'colour' => $colour,
                'colour_hex' => $hex,
                'is_new' => $isNew,
                'is_featured' => $isFeatured,
                'is_active' => true,
                'sort_order' => $idx + 1,
                'views_count' => rand(120, 4800),
            ]);

            // Replace images for idempotent seeding
            $product->images()->delete();
            foreach (array_values(array_unique($imgs)) as $i => $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => "images/catalog/{$img}.jpg",
                    'alt' => $name . ' - view ' . ($i + 1),
                    'sort_order' => $i,
                ]);
            }

            $product->variants()->delete();
            foreach ($sizeSets[$sizeKey] as $s => $size) {
                // Deterministic occasional sold-out size for realistic size availability
                $stock = (($idx + $s) % 11 === 0) ? 0 : rand(4, 35);
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'sku' => $product->sku . '-' . $size,
                    'stock' => $stock,
                    'is_active' => true,
                ]);
            }
        }
    }

    private function kes(float $gbp): float
    {
        return round(($gbp * 175) / 100) * 100;
    }

    private function shortDescription(string $category): string
    {
        return match ($category) {
            'women-dresses' => 'A flattering fit and a standout finish for plans that call for something special.',
            'women-jeans', 'men-jeans' => 'Comfort-first denim with a considered fit you will reach for again and again.',
            'women-shoes', 'men-shoes' => 'Easy to style, built for all-day wear and finished with the details that matter.',
            'women-accessories', 'men-accessories' => 'The small details that pull the whole look together.',
            default => 'An easy-to-wear piece designed to slot straight into your everyday rotation.',
        };
    }

    private function description(string $name, string $colour, string $category): string
    {
        return "Meet the {$name}. Cut in a relaxed, modern silhouette and finished in {$colour}, it brings effortless style to your wardrobe. "
            . "Designed by our in-house team to be worn your way — dress it up with tailored layers or keep it pared back with your favourite basics. "
            . "Model wears a size S / UK 8 and is 175cm tall. Check the size guide for exact measurements across our {$category} range.";
    }

    private function fabric(string $category): string
    {
        return match ($category) {
            'women-shoes', 'men-shoes' => 'Upper: 100% Synthetic / Leather-look. Lining: Textile. Sole: Rubber.',
            'women-accessories', 'men-accessories' => 'Outer: 100% PU / Metal hardware. Wipe clean only.',
            'women-knitwear', 'men-knitwear' => '50% Acrylic, 30% Cotton, 20% Wool. Machine wash cold.',
            'women-jackets', 'men-jackets', 'men-suits' => 'Outer: 65% Polyester, 30% Viscose, 5% Elastane. Lining: 100% Polyester.',
            'women-dresses', 'women-tops' => '100% Recycled Polyester / Viscose blend. Machine washable.',
            default => '98% Cotton, 2% Elastane. Machine wash at 30°C.',
        };
    }
}
