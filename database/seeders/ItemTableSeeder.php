<?php
namespace Database\Seeders;

use App\Models\Image\Image;
use App\Models\Image\ImageRelation;
use App\Models\Item\Item;
use Illuminate\Database\Seeder;

class ItemTableSeeder extends Seeder
{
    public const TOTAL_ITEMS = 10;

    public const ITEM_1 = 1;
    public const ITEM_2 = 2;
    public const ITEM_3 = 3;
    public const ITEM_4 = 4;
    public const ITEM_5 = 5;
    public const ITEM_6 = 6;
    public const ITEM_7 = 7;

    public const ITEMS = [
        self::ITEM_1,
        self::ITEM_2,
        self::ITEM_3,
        self::ITEM_4,
        self::ITEM_5,
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $data = [
                //"(`id`, `sku`, `title`, `cost`, `upc`, `image_link`, `double_verify`, `serial_required`, `upc_url`, `exists_on_upc_db`, `model`, `part_number`, `brand`, `asin`, `required_serial_length`, `description`, `color`, `dimension`, `weight`, `price`, `commission`, `box_quantity`, `box_weight`, `status`, `created_at`, `updated_at`)",
                "(305,	'12',	'Amazon Fire HD 8 Tablet 8\" HD Display with Alexa (7th Generation, 2017 Release) - Canary Yellow - 32GB',	5.00000000,	'841667124179',	NULL,	0,	0,	'https://www.upcitemdb.com/upc/841667124179',	1,	'B01J94TSA0',	'',	'Amazon',	'',	NULL,	'Engineered by Amazon Fast and responsive Enjoy your entertainment with a fast 1.3 GHz quad-core processor. Fire HD 8 offers more RAM and faster performance than Fire 7. Vibrant HD display Fire HD 8 features a 1280 x 800 high-definition display with over a million pixels (189 ppi) and a bright, vivid picture. Enjoy movies and games in a crisp, clear HD resolution, with less glare and more brightness thanks to a stunning IPS (in-plane-switching) LCD display. No more worrying about storage space With 2X more internal storage than Fire 7, Fire HD 8 comes standard with 16 GB. Expand your tablet’s storage by up to 256 GB using a microSD card, and keep photos, movies, and compatible games and apps with you. Plus enjoy free unlimited cloud storage for all your Amazon content and photos taken with your Fire tablet. Power when you need it Now with up to 12 hours of mixed-use battery life, Fire HD 8 gives you the flexibility to go where the day takes you. Capture life\'s moments Fire HD 8 features a 2 MP rear-facing c',	'Shoes',	'',	0,	'',	250,	10,	NULL,	1,	1641907237,	1641907238)",
                "(306,	'123',	'Apple 10.5-inch iPad Pro Wi-Fi 64GB Silver',	2.00000000,	'190198471116',	NULL,	0,	0,	'https://www.upcitemdb.com/upc/190198471116',	1,	'MQDT2LL/A',	'',	'Apple',	'',	NULL,	'Key Feature: 10.5-inch Retina display1A10X Fusion chip with 64-bit desktop-class architectureTouch ID fingerprint sensor12MP camera with 4KHD video7MP FaceTime HD camera802.11ac Wi-Fi with MIMOLTE support for 450 Mbps4Up to 10 hours of battery life3Four speaker audio Legal 1Display size is measured diagonally. 2Apple Pencil and the Smart Keyboard sold separately. 3Battery life varies by use and configuration. See www.apple.com/batteries for more information. 4Data plan required. LTE Advanced and LTE are available in select markets and through select carriers. Speeds are based on theoretical throughput and vary based on site conditions. For details on LTE support, contact your carrier and seewww.apple.com/ipad/LTE. Technical specifications Go to www.apple.com/ipad-pro/specs/ for a complete set.',	'Purple',	'',	0,	105,	20,	NULL,	NULL,	1,	1641907290,	1641907290)",
                "(307,	'1234',	'Amazon - Echo Show 5 Smart Display with Alexa - Charcoal',	10.00000000,	'841667138091',	NULL,	0,	0,	'https://www.upcitemdb.com/upc/841667138091',	0,	'B07HZLHPKP',	'12345',	'Amazon',	'',	5,	'Alexa can show you more with this Amazon Echo Show 5. Alexa can show you more with this Amazon Echo Show 5. Watch the product video here. Compact 5.5\" smart display ready to help manage your day, entertain at a glance, and connect you to friends and family Made to fit your life: Cook along to step-by-step recipes. Easily update to-do lists and calendars. Glance at weather and traffic on your way out Big entertainment: Ask Alexa to show you movie trailers or the news, or listen to radio station, podcasts, and audiobooks Control your smart home: Voice control compatible devices or manage them on the easy-to-use display Ask Alexa to show you security cameras, control lights, an adjust thermostats Designed around your privacy: Turn off the microphone and camera with one press of a button Slide the built-in shutter to cover the camera.WHAT\'S INCLUDED Echo Show 5 4.9-ft. power adapter 2.9\"H x 3.4\"W x 5.8\"D Weight: 0.9 lbs. Compatible with Amazon Alexa Operating system: Android, FireOS 6 Connectors: aux out, microU',	'charcoal',	'10 - 10 - 10',	'',	NULL,	'',	400,	5,	1,	1641907347,	1641907388)",
                "(308,	'123456',	'Acer - R 11 CB5-132T-C8ZW 2-in-1 11.6\" Touch-Screen Chromebook - Intel Celeron - 4GB Memory - 16GB eMMC Flash Memory - WhiteLaptop Notebook PC Computer Touchscreen',	4.00000000,	'888863714155',	NULL,	0,	0,	'https://www.upcitemdb.com/upc/888863714155',	1,	'NX.G54AA.012',	'',	'Acer',	'',	NULL,	'White touch screen Chromebook has 4GB memory and 16GB eMMC flash memory360 flip-and-fold design, Intel HD Graphics 400Weighs 2.76 lbs. and measures 0.8\" thinAcer touch screen Chromebook has a fast processorScreen size: 11.6\"Max screen resolution: 1366 x 768Processor: Intel CeleronHard drive: 16 GBOther technical detailsBrand name: AcerSeries: CB5-132T-C8ZWItem model number: CB5-132T-C8ZWItem weight: 2.8 lbsProduct dimensions: 11.6\" x 8\" x 0.8\"Item dimensions L x W x H: 11.6\" x 8\" x 0.8\"Processor brand: IntelProcessor count: 2',	'Burgundy',	'',	0,	'',	350,	1,	NULL,	1,	1641907446,	1641907446)",
                "(309,	'1234567',	'Advil 200 mg Tablets - 50 Packets of 2 Tablets',	8.00000000,	'305730154895',	NULL,	0,	0,	'https://www.upcitemdb.com/upc/305730154895',	0,	'15000',	'',	'Advil-1',	'',	NULL,	'Whether you have occasional muscles aches, backaches, minor arthritis pain, or other aches and pains, nothing is stronger or longer lasting among Otc pain relievers. Millions of people have trusted Advil to safely and effectively relieve their aches and pains for over 30 years. Advil stops pain at the site of inflammation so you can get relief where you need it. The medicine in Advil is what ER doctors use to treat their own aches and pains.????ased on a survey of ER doctors *The pain reliever in Advil',	'Steel Blue',	'',	1,	'',	140,	0,	NULL,	1,	1641907494,	1641907515)",
                "(301,	'1',	'Apple - iPhone 8 256GB - Gold (Verizon)',	2.00000000,	'400060099172',	NULL,	0,	0,	'https://www.upcitemdb.com/upc/400060099172',	1,	'MQ7H2LL/A',	'',	'Apple',	'',	'',	'',	'',	'',	0,	160,	25,	NULL,	NULL,	1,	1641906948,	1641906949)",
            ];
            foreach ($data as $index => $item) {
                $items = array_map('trim', explode(',	', trim($item,'\(\)')));
                Item::create([
                    'id' => $index + 1,
                    'sku' => trim($items[1], "'"),
                    'title' => trim($items[2], "'"),
                    'cost' => (float)trim($items[3], "'"),
                    'upc' => trim($items[4], "'"),
                    'image_link' => trim($items[5], "'"),
                    'double_verify' => (bool)$items[6],
                    'serial_required' => (bool)$items[7],
                    'upc_url' => trim($items[8], "'"),
                    'exists_on_upc_db' => (bool)trim($items[9], "'"),
                    'model' => trim($items[10], "'"),
                    'part_number' => trim($items[11], "'"),
                    'brand' => trim($items[12], "'"),
                    'asin' => trim($items[13], "'"),
                    'required_serial_length' => (float)trim($items[14], "'"),
                    'description' => trim($items[15], "'"),
                    'color' => trim($items[16], "'"),
                    'dimension' => trim($items[17], "'"),
                    'weight' => (int)trim($items[18], "'"),
                    'price' => (float)trim($items[19], "'"),
                    'commission' => (float)trim($items[20], "'"),
                    'box_quantity' => (float)trim($items[21], "'"),
                    'box_weight' => (float)trim($items[22], "'"),
                    'status' => Item::STATUS_ENABLED,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }

            $faker = DatabaseSeeder::createFaker();
            $titles = [
                'iPhone X',
                'iPhone XR',
                'iPhone 11 Max Pro',
                'iPhone 12',
                'iPhone 13 Max',
                'Samsung Galaxy S10',
                'Samsung Galaxy S21',
                'Google Pixel 2',
                'Google Pixel 3',
                'Google Pixel 4',
                'Google Pixel 5',
                'Google Pixel 6',
            ];

            $colors = [
                'White',
                'Black',
                'Red',
                'Gray',
                'Default'
            ];

            for ($i = 7; $i<=self::TOTAL_ITEMS; $i++) {
                $id = $i;
                $color = $colors[array_rand($colors)];
                $title = $titles[array_rand($titles)];
                $fullTitle = $title.' ('.$color.'-'.mt_rand(10, 99999999).')';
                $price = mt_rand(10000, 200000)/100;
                Item::create([
                    'id' => $id,
                    'upc' => mt_rand(100000000000, 999999999999),
                    'title' => $fullTitle,
                    'sku' => str_replace(' ', '-', strtoupper($title).' '.mt_rand(10, 99999999)),
                    'cost' => mt_rand($price, $price+1000)*100,
                    'double_verify' => (bool)mt_rand(0, 1),
                    'serial_required' => (bool)mt_rand(0, 1),
                    'model' => strtoupper($title).'-M'.mt_rand(1, 99999999),
                    'brand' => $title,
                    'asin' => 'A'.mt_rand(1, 99999999),
                    'dimension' => mt_rand(10, 99).'.0 - '.mt_rand(10, 99).'.0 - '.mt_rand(10, 99).'.0',
                    'weight' => mt_rand(1, 2000),
                    'part_number' => 'PN'.mt_rand(1, 999999),
                    'required_serial_length' => mt_rand(2, 40),
                    'description' => $faker->realText,
                    'color' => $color,
                    'price' => mt_rand($price, $price+1000)*100,
                    'commission' => mt_rand($price, $price+1000)*100/5,
                    'box_quantity' => mt_rand(1, 1000),
                    'box_weight' => mt_rand(1, 2000),
                    'status' => Item::STATUS_ENABLED,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }

            $data = [
                //"(`id`, `parent_id`, `url`, `created_at`, `updated_at`)",
                "(1,	NULL,	'items/61e7fd2ed7693',	1642593583,	1642593583)",
                "(2,	1,	'items/61e7fd2e8e9e3.jpg',	1642593583,	1642593583)",
                "(3,	NULL,	'items/61e7fd9117594.jpg',	1642593681,	1642593681)",
                "(4,	3,	'items/61e7fd90d931d.jpg',	1642593681,	1642593681)",
                "(5,	NULL,	'items/61e7fdb689aea.jpg',	1642593718,	1642593718)",
                "(6,	5,	'items/61e7fdb6563a6.jpg',	1642593718,	1642593718)",
                "(7,	NULL,	'items/61e7fde94ada2',	1642593769,	1642593769)",
                "(8,	7,	'items/61e7fde918ac1.jpg',	1642593769,	1642593769)",
                "(9,	NULL,	'items/61e7fe0e6d851.jpg',	1642593807,	1642593807)",
                "(10,	9,	'items/61e7fe0d92ca0.jpg',	1642593807,	1642593807)",
                "(11,	NULL,	'items/61e7fd9117594.jpg',	1642593807,	1642593807)",
                "(12,	11,	'items/61e7fd90d931d.jpg',	1642593807,	1642593807)",
            ];
            foreach ($data as $index => $item) {
                $items = array_map('trim', explode(',	', trim($item,'\(\)')));
                Image::create([
                    'id' => $index + 1,
                    'parent_id' => trim($items[1], "'") == 'NULL' ? null : (int)trim($items[1], "'"),
                    'url' => trim($items[2], "'"),
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }

            $data = [
                //"(`id`, `model`, `model_id`, `image_id`, `created_at`, `updated_at`)",
                "(1,	1,	5,	1,	1642593588,	1642593588)",
                "(2,	1,	3,	3,	1642593684,	1642593684)",
                "(3,	1,	1,	5,	1642593727,	1642593727)",
                "(4,	1,	6,	7,	1642593777,	1642593777)",
                "(5,	1,	2,	9,	1642593811,	1642593811)",
                "(6,	1,	4,	11,	1642593811,	1642593811)",
            ];
            foreach ($data as $index => $item) {
                $items = array_map('trim', explode(',	', trim($item,'\(\)')));
                ImageRelation::create([
                    'id' => $index + 1,
                    'model' => trim($items[1], "'"),
                    'model_id' => trim($items[2], "'"),
                    'image_id' => trim($items[3], "'"),
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }
    }
}
