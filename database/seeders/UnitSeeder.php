<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Theme;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            // ===== Unit umum (lintas tema) =====
            [
                'code' => 'DEK-001', 'name' => 'Balon Foil Angka (Set Ulang Tahun)',
                'price' => 50000,
                'description' => 'Satu set balon foil berbentuk angka 0–9, bisa dikombinasikan untuk usia berapapun. Terbuat dari foil metalik mengkilap ukuran 40 cm, tersedia warna emas, perak, merah muda, dan biru. Cocok sebagai centerpiece meja kue atau digantung sebagai dekorasi dinding. Set sudah termasuk sedotan pompa dan pita gantung.',
                'categories' => ['Balon'], 'themes' => [],
            ],
            [
                'code' => 'DEK-002', 'name' => 'Balon Foil Angka (Set Dewasa)',
                'price' => 50000,
                'description' => 'Satu set balon foil angka berukuran besar 60 cm dengan finishing metalik premium, cocok untuk dekorasi ulang tahun remaja dan dewasa. Tersedia dua pilihan warna kombinasi: hitam-emas dan putih-perak. Dapat diisi helium (tidak termasuk) atau ditiup biasa. Dilengkapi dudukan stik akrilik agar bisa berdiri sendiri di atas meja.',
                'categories' => ['Balon'], 'themes' => [],
            ],
            [
                'code' => 'DEK-003', 'name' => 'Backdrop Bunga Pastel',
                'price' => 150000,
                'description' => 'Backdrop berukuran 2,5 m × 2 m dengan rangkaian bunga artifisial warna pastel — kombinasi lavender, peach, putih krem, dan mint. Terdiri dari papan MDF ringan yang dilapisi bunga busa dan satin pilihan. Bagian tengah dapat dipasang papan nama atau huruf balon. Termasuk kaki penyangga besi lipat, sangat cocok untuk spot foto dan latar meja kue.',
                'categories' => ['Backdrop'], 'themes' => ['Rainbow & Cloud', 'Picnic & Garden Gathering', 'Boho Chic / Festival Vibe'],
            ],
            [
                'code' => 'DEK-004', 'name' => 'Photobooth Set Lucu',
                'price' => 100000,
                'description' => 'Paket photobooth lengkap berisi: satu frame kayu persegi berukuran 1,5 m × 1,5 m dengan cat warna-warni, 20 pcs prop tangan (kumis, mahkota, kacamata besar, balon kecil, tanda bintang), dua buah papan bertulisan "Happy Birthday!" dan "SMILE", serta 1 backdrop mini polos putih. Semua prop terbuat dari bahan kertas tebal glossy anti-sobek.',
                'categories' => ['Photobooth', 'Lighting'], 'themes' => ['Cocomelon / Baby Shark'],
            ],
            [
                'code' => 'DEK-005', 'name' => 'Lampu Tumblr Hias',
                'price' => 40000,
                'description' => 'Satu set lampu tumblr LED dengan 100 titik cahaya warm white, panjang 5 meter, dilengkapi baterai dan adaptor USB. Kabel transparan dengan bola lampu mini berdiameter 1 cm memberikan efek "bintang beterbangan". Bisa ditempel di dinding, digantung di plafon, atau dibentuk melingkar di sekitar meja. Termasuk klip kawat dan pita perekat dua sisi.',
                'categories' => ['Lighting'], 'themes' => ['Rooftop City View', 'Boho Chic / Festival Vibe', 'Cozy Sleepover / Pajama Party'],
            ],
            [
                'code' => 'DEK-006', 'name' => 'Meja & Kursi Anak',
                'price' => 75000,
                'description' => 'Set furniture anak terdiri dari 1 meja bundar diameter 80 cm warna putih dan 4 kursi plastik warna-warni (merah, kuning, hijau, biru) dengan ukuran sesuai anak usia 3–8 tahun (tinggi dudukan 30 cm). Material plastik ABS anti-pecah, mudah dibersihkan. Sangat cocok untuk meja aktifitas prakarya, kelas memasak mini, atau meja makan di pojok dekorasi bertema anak.',
                'categories' => ['Furniture'], 'themes' => ['Cooking / Baking Class Party', 'Art & Craft / Paint Party'],
            ],
            [
                'code' => 'DEK-007', 'name' => 'Karpet Merah Event',
                'price' => 60000,
                'description' => 'Karpet merah prestige berukuran 1 m × 5 m dengan bahan bludru tebal anti-slip. Memberikan nuansa red carpet Hollywood di pintu masuk area pesta. Termasuk dua buah tiang antrian stainless finish chrome dengan tali velvet merah, dan papan "VIP Entrance" berukuran kecil. Mudah digulung dan dibawa, tidak menimbulkan bau apek.',
                'categories' => ['Karpet'], 'themes' => ['Hollywood Red Carpet'],
            ],
            [
                'code' => 'DEK-008', 'name' => 'Dekorasi Tema Dinosaurus',
                'price' => 200000,
                'description' => 'Paket dekorasi lengkap bertema Jurassic yang terdiri dari: backdrop hutan dinosaurus berukuran 2 m × 2,5 m, 10 pcs balon hijau dan khaki berbentuk kaki dino, 5 buah figur dinosaurus plastik untuk meja (T-Rex, Brachiosaurus, Triceratops, dll.), 1 kue table cloth bermotif jejak dino, dan 1 papan tulisan "Dino Birthday Party!" dari kertas karton tebal. Cocok untuk anak laki-laki usia 3–8 tahun.',
                'categories' => ['Tema Karakter', 'Backdrop'], 'themes' => ['Dinosaur Exploration / Jurassic World'],
            ],

            // ===== Balita =====
            [
                'code' => 'DEK-009', 'name' => 'Backdrop Safari Hutan',
                'price' => 180000,
                'description' => 'Backdrop cetak digital full-color 2 m × 2,5 m bergambar hutan Afrika dengan pohon akasia, singa, jerapah, dan gajah dalam gaya kartun warna-warni. Bahan canvas tebal ringan, jahitan tepi rapih, dilengkapi lubang gantung dan tali. Bagian depan termasuk dekorasi daun-daun 3D dari bahan eva foam yang ditempel di tepi backdrop untuk kesan hutan nyata. Sempurna sebagai latar foto bayi/balita.',
                'categories' => ['Backdrop', 'Tema Karakter'], 'themes' => ['Safari / Jungle Adventure'],
            ],
            [
                'code' => 'DEK-010', 'name' => 'Photobooth Prop Binatang Safari',
                'price' => 90000,
                'description' => 'Set 25 pcs prop photobooth bertema safari: topeng binatang (singa, zebra, gajah, jerapah, kera), tanda "Adventure Begins!", ranting dan daun artifisial, topi explorer, dan balon cokelat & hijau. Semua prop dicetak di kertas tebal 400 gsm laminasi glossy, dipasang stik bambu. Termasuk instruksi penggunaan dan tas penyimpanan.',
                'categories' => ['Photobooth', 'Costume & Props'], 'themes' => ['Safari / Jungle Adventure'],
            ],
            [
                'code' => 'DEK-011', 'name' => 'Backdrop Under the Sea',
                'price' => 170000,
                'description' => 'Backdrop 2 m × 2,5 m berlatar pemandangan bawah laut dengan warna gradasi biru toska ke biru tua. Bergambar ikan badut (nemo), gurita, kuda laut, terumbu karang, bintang laut, dan gelembung raksasa. Tersedia dalam versi cetak digital resolusi tinggi. Dilengkapi 3D ornamen bintang laut dari bahan beludru tempel di tepi backdrop, dan rafia biru untuk hiasan gantung. Sempurna untuk ulang tahun 1–3 tahun.',
                'categories' => ['Backdrop'], 'themes' => ['Under the Sea'],
            ],
            [
                'code' => 'DEK-012', 'name' => 'Balon Ikan & Gelembung',
                'price' => 70000,
                'description' => 'Set balon bertema laut terdiri dari: 5 balon foil berbentuk ikan badut (clownfish), 5 balon foil bulat biru dan hijau toska, 10 balon latex transparan berisi confetti biru (balon gelembung), dan 3 balon foil bintang laut berwarna oranye. Ukuran balon foil ikan 45 cm, cocok untuk gantungan langit-langit atau spot dekorasi pojok. Termasuk tali dan pompa.',
                'categories' => ['Balon'], 'themes' => ['Under the Sea'],
            ],
            [
                'code' => 'DEK-013', 'name' => 'Backdrop Farmyard Barn',
                'price' => 160000,
                'description' => 'Backdrop 2 m × 2,5 m bergambar kandang pertanian pedesaan yang ceria: lumbung merah, ladang hijau, matahari senyum, dan hewan-hewan lucu (sapi, babi, bebek, ayam). Cetak digital full-color gaya cat air yang ramah anak. Dilengkapi ornamen 3D jerami dari bahan raffia kuning di bagian bawah backdrop, menciptakan kedalaman visual. Termasuk kaki dudukan ringan.',
                'categories' => ['Backdrop'], 'themes' => ['Farmyard / Barnyard'],
            ],
            [
                'code' => 'DEK-014', 'name' => 'Boneka Hewan Ternak Mini',
                'price' => 60000,
                'description' => 'Set 8 boneka hewan ternak berbahan kain plush lembut berukuran 15–20 cm: sapi, babi merah muda, ayam kuning, bebek, kambing, kuda cokelat, anjing, dan kucing. Setiap boneka berdiri sendiri dengan bantalan alas busa. Dapat digunakan sebagai dekorasi meja, hadiah kecil untuk tamu anak, atau prop photobooth. Aman untuk anak di atas 1 tahun, tanpa bagian kecil yang bisa tertelan.',
                'categories' => ['Costume & Props'], 'themes' => ['Farmyard / Barnyard'],
            ],
            [
                'code' => 'DEK-015', 'name' => 'Backdrop Cocomelon',
                'price' => 190000,
                'description' => 'Backdrop resmi bertema Cocomelon 2 m × 2,5 m dengan gambar JJ, Tom Tom, TomTom, Yoyo, dan karakter lainnya dalam suasana taman bermain ceria. Cetak beresolusi tinggi dengan warna vivid. Termasuk 3 balon foil karakter Cocomelon (kepala JJ), 1 banner "Happy Birthday JJ!", dan 2 pcs balon foil semangka (watermelon) khas logo Cocomelon. Set ini selalu menjadi favorit ulang tahun anak 1–4 tahun.',
                'categories' => ['Backdrop', 'Tema Karakter'], 'themes' => ['Cocomelon / Baby Shark'],
            ],
            [
                'code' => 'DEK-016', 'name' => 'Cake Table Baby Shark',
                'price' => 120000,
                'description' => 'Meja kue khusus bertema Baby Shark: meja putih berukuran 60 cm × 60 cm × 80 cm dilengkapi table skirt bermotif gelombang laut biru, banner "Baby Shark Doo Doo Doo!", 5 balon foil sirip hiu biru, dan papan foto berbingkai foto bergambar keluarga Baby Shark. Semua dapat dipasang dalam 15 menit tanpa alat khusus. Sangat Instagrammable dan cocok untuk bayi usia 1–2 tahun.',
                'categories' => ['Signage & Cake Table'], 'themes' => ['Cocomelon / Baby Shark'],
            ],
            [
                'code' => 'DEK-017', 'name' => 'Backdrop Winnie the Pooh',
                'price' => 180000,
                'description' => 'Backdrop 2 m × 2,5 m bertemakan Pooh Corner yang hangat dan manis: gambar Winnie the Pooh, Piglet, Tigger, dan Eeyore di bawah pohon madu Hundred Acre Wood. Palet warna kuning hangat, hijau muda, dan coklat pastel yang nyaman di mata. Termasuk 3 balon foil wajah Pooh, 1 banner bertulisan nama anak (kustomisasi ditulis tangan), dan 5 ornamen lebah madu 3D dari foam. Cocok untuk 1–4 tahun.',
                'categories' => ['Backdrop', 'Tema Karakter'], 'themes' => ['Winnie the Pooh / Mickey & Minnie Mouse'],
            ],
            [
                'code' => 'DEK-018', 'name' => 'Balon Pastel Rainbow Arch',
                'price' => 130000,
                'description' => 'Rangkaian balon organik berbentuk lengkungan (arch) pelangi pastel berukuran lebar 2 m dan tinggi 1,5 m. Terdiri dari 80–100 balon latex warna-warni: pink muda, lavender, biru baby, kuning mentega, mint, dan putih, disusun dengan teknik balon organik (tanpa rangka kawat). Termasuk papan dasar MDF untuk berdiri sendiri dan beberapa balon foil bintang & bulan di bagian puncak. Cocok untuk segala usia.',
                'categories' => ['Balon'], 'themes' => ['Rainbow & Cloud'],
            ],
            [
                'code' => 'DEK-019', 'name' => 'Dekor Awan Gantung',
                'price' => 90000,
                'description' => 'Set dekorasi awan 3D gantung dari kapas sintetis (dacron) dengan bentuk awan bulky berbagai ukuran: 2 awan besar (60 cm), 4 awan sedang (40 cm), dan 6 awan kecil (20 cm). Masing-masing awan dilengkapi lampu LED warm white di dalamnya untuk efek cahaya lembut. Tali gantung nylon transparan panjang 1–2 m. Menciptakan suasana langit biru yang dreamy, sempurna untuk tema rainbow & cloud.',
                'categories' => ['Lighting'], 'themes' => ['Rainbow & Cloud'],
            ],
            [
                'code' => 'DEK-020', 'name' => 'Mobil Konstruksi Mini Set',
                'price' => 70000,
                'description' => 'Set 6 pcs replika kendaraan konstruksi berskala 1:50 dari die-cast metal: dump truck kuning, excavator oranye, concrete mixer biru, bulldozer kuning, crane merah, dan road roller hijau. Setiap kendaraan panjang 10–15 cm, detail realistis dengan ban karet. Digunakan sebagai dekorasi meja, penghias cake table, atau prop photobooth. Disimpan dalam kotak kayu mini bertulisan "Construction Zone".',
                'categories' => ['Costume & Props'], 'themes' => ['Little Construction / Transportation'],
            ],
            [
                'code' => 'DEK-021', 'name' => 'Backdrop Transportasi',
                'price' => 150000,
                'description' => 'Backdrop 2 m × 2 m bergambar kota miniatur dengan berbagai alat transportasi: pesawat, kereta api, bus, ambulans, truk pemadam kebakaran, mobil, kapal, dan helikopter — semuanya bergaya kartun ceria dengan warna vivid. Bagian bawah terdapat jalan-jalanan bergaya isometrik. Termasuk 5 balon foil berbentuk kendaraan (mobil & pesawat), sangat cocok untuk anak laki-laki yang suka transportasi.',
                'categories' => ['Backdrop'], 'themes' => ['Little Construction / Transportation'],
            ],

            // ===== Anak-anak =====
            [
                'code' => 'DEK-022', 'name' => 'Backdrop Superhero City',
                'price' => 200000,
                'description' => 'Backdrop panoramik 3 m × 2 m bergambar kota metropolitan malam hari dengan gedung-gedung tinggi dan siluet para superhero (Spider-Man, Iron Man, Captain America, Thor, Hulk, Black Panther). Cetak digital resolusi 4K di atas bahan fleece. Efek cahaya lampu kota yang dramatis membuat foto sangat memukau. Termasuk 3 balon foil logo Avengers, 1 banner "Super Birthday!", dan 4 pcs cape mini untuk anak-anak.',
                'categories' => ['Backdrop', 'Tema Karakter'], 'themes' => ['Superhero / Avengers / Spider-Man'],
            ],
            [
                'code' => 'DEK-023', 'name' => 'Kostum Cape Superhero Anak',
                'price' => 80000,
                'description' => 'Set 4 buah cape superhero anak dari bahan satin premium: Spider-Man (merah-biru), Iron Man (merah-emas), Captain America (biru-merah), dan Hulk (hijau). Ukuran panjang 70 cm, cocok untuk anak usia 3–10 tahun. Setiap cape dilengkapi velcro di bagian leher dan logo karakter yang dibordir/disablon. Tersedia juga 4 buah topeng karakter yang bisa dipakai saat foto. Cocok untuk birthday dress-up party.',
                'categories' => ['Costume & Props'], 'themes' => ['Superhero / Avengers / Spider-Man'],
            ],
            [
                'code' => 'DEK-024', 'name' => 'Backdrop Castle Princess',
                'price' => 200000,
                'description' => 'Backdrop mewah 2,5 m × 2,5 m bergambar kastil putih bermenara dengan latar senja berwarna ungu dan merah muda, bunga-bunga bermekaran, dan butiran bintang berkilau. Bergaya Disney Princess dengan sentuhan Cinderella dan Elsa Frozen. Termasuk curtain tulle ungu muda yang diikat di kedua sisi backdrop untuk kesan teatrikal, serta 5 balon foil bintang warna silver dan pink. Latar foto terbaik untuk "princess party".',
                'categories' => ['Backdrop', 'Tema Karakter'], 'themes' => ['Princess & Castle / Frozen / Disney Princess'],
            ],
            [
                'code' => 'DEK-025', 'name' => 'Mahkota & Tongkat Princess',
                'price' => 65000,
                'description' => 'Set aksesori princess untuk 5 anak: 5 mahkota tiara plastik berlapis glitter emas/perak dengan hiasan batu kristal akrilik warna-warni, 5 tongkat peri (wand) berbintang dengan pita dan lonceng kecil, dan 5 gelang permata plastik. Ukuran mahkota adjustable untuk kepala anak 3–12 tahun. Semua aksesori dikemas dalam kantong organza putih individual, bisa menjadi souvenir sekaligus props dekorasi.',
                'categories' => ['Costume & Props'], 'themes' => ['Princess & Castle / Frozen / Disney Princess'],
            ],
            [
                'code' => 'DEK-026', 'name' => 'Backdrop Galaxy Space',
                'price' => 190000,
                'description' => 'Backdrop 2 m × 2,5 m dengan desain luar angkasa yang memukau: latar hitam pekat penuh bintang bersinar, planet-planet berwarna cerah (Saturnus, Jupiter, Mars), galaksi spiral ungu-biru, dan astronot kartun lucu yang sedang melayang. Bahan fleece bertekstur halus dengan finishing glitter di bagian bintang untuk efek berkilau. Termasuk 4 balon foil planet (Saturnus & bintang), sangat disukai anak laki-laki 5–10 tahun.',
                'categories' => ['Backdrop'], 'themes' => ['Space & Astronaut'],
            ],
            [
                'code' => 'DEK-027', 'name' => 'Balon Planet & Roket',
                'price' => 95000,
                'description' => 'Set 12 balon foil bertema luar angkasa: 3 balon foil Saturnus (cincin oranye-kuning, ukuran 45 cm), 2 balon foil roket (merah-putih, ukuran 60 cm), 3 balon foil bintang 5-sudut warna silver, 2 balon foil UFO hijau, dan 2 balon foil astronot. Termasuk 20 balon latex warna galaxy (hitam, ungu, biru dongker, silver). Cocok untuk gantungan langit-langit dan kolom balon bertema space party.',
                'categories' => ['Balon'], 'themes' => ['Space & Astronaut'],
            ],
            [
                'code' => 'DEK-028', 'name' => 'Dekor Lego Building Bricks',
                'price' => 140000,
                'description' => 'Set dekorasi bertema LEGO Building Bricks: backdrop berukuran 2 m × 1,5 m bergambar miniatur kota LEGO, 6 batu bata LEGO raksasa (replika foam berwarna merah, biru, kuning, hijau) berukuran 40 cm × 20 cm untuk hiasan meja dan foto, 1 papan "LEGO-fied Name" kustomisasi huruf bertekstur bata, dan 10 balon latex merah-kuning-biru. Sempurna untuk anak kreatif pencinta LEGO usia 5–12 tahun.',
                'categories' => ['Signage & Cake Table'], 'themes' => ['Building Bricks / Lego'],
            ],
            [
                'code' => 'DEK-029', 'name' => 'Backdrop Gaming Zone Neon',
                'price' => 210000,
                'description' => 'Backdrop 2,5 m × 2,5 m bergaya arena gaming neon dengan elemen Minecraft, Roblox, dan gaming controller. Latar hitam dengan efek cahaya neon hijau, merah, biru, dan kuning yang bercahaya. Termasuk lampu neon LED sign bertulisan "GAME ON" (dapat dipasang di tembok), 10 balon latex hitam & neon hijau, papan skor "Leaderboard Birthday" untuk nama tamu, dan 3 pixel art standee karakter (Creeper, Among Us, dll). Jadi favorit gamer muda!',
                'categories' => ['Backdrop', 'Lighting'], 'themes' => ['Gaming Zone (Minecraft, Roblox, dll)'],
            ],
            [
                'code' => 'DEK-030', 'name' => 'Photobooth Prop Dinosaurus',
                'price' => 90000,
                'description' => 'Set 20 pcs prop photobooth dinosaurus: topeng kepala T-Rex dari foam busa (bisa dipakai), topeng Triceratops, 5 pcs tanda "ROAR!", "Dino Birthday!", "Grrr!", simbol jejak dino, dan telur dino. Ditambah 4 ekor dinosaurus panjang (bisa dikenakan di punggung). Semua prop dicetak warna-warni di papan karton 5mm dan dilaminasi glossy. Termasuk kotak penyimpanan bergambar hutan jurassic.',
                'categories' => ['Photobooth', 'Costume & Props'], 'themes' => ['Dinosaur Exploration / Jurassic World'],
            ],
            [
                'code' => 'DEK-031', 'name' => 'Meja Cooking Class Anak',
                'price' => 110000,
                'description' => 'Meja kayu MDF berwarna putih bersih berukuran 120 cm × 60 cm dengan tinggi 70 cm, dilengkapi apron mini anak ukuran S dan M sebanyak 4 buah (warna merah gingham dan putih), 4 topi koki putih anak, dan 1 papan tulis kecil bertulisan "Little Chef in the Making". Permukaan meja mudah dibersihkan. Cocok untuk aktivitas memasak/membuat kue mini di birthday party bertema dapur.',
                'categories' => ['Furniture', 'Tableware & Bar'], 'themes' => ['Cooking / Baking Class Party'],
            ],
            [
                'code' => 'DEK-032', 'name' => 'Meja Lukis Art & Craft',
                'price' => 100000,
                'description' => 'Meja aktivitas seni berukuran 100 cm × 60 cm tinggi 65 cm dilapis kertas butcher putih yang bisa diganti-ganti. Termasuk 4 kursi anak warna-warni, 1 set cat poster 12 warna dalam mangkuk plastik (tidak permanen, mudah dicuci), 20 pcs kuas berbagai ukuran, 10 lembar kertas kanvas A3, dan celemek plastik anak sebanyak 4 buah. Setup sudah termasuk plastik alas lantai untuk melindungi lantai dari tumpahan cat.',
                'categories' => ['Furniture'], 'themes' => ['Art & Craft / Paint Party'],
            ],

            // ===== Remaja =====
            [
                'code' => 'DEK-033', 'name' => 'Backdrop Royal Gala Castle',
                'price' => 250000,
                'description' => 'Backdrop premium 3 m × 2,5 m bergaya istana kerajaan Eropa abad pertengahan dengan kolom marmer putih, tirai emas, bunga mawar merah, dan lampu gantung kristal. Material beludru dengan cetak sublimasi full-color. Dua sisi backdrop dapat dipasang panel bunga dari rangkaian bunga silk premium. Termasuk backdrop side curtain kain organza emas dan lampu sorot kecil untuk efek dramatis. Cocok untuk sweet seventeen mewah.',
                'categories' => ['Backdrop'], 'themes' => ['Royal Gala / Fairytale Princess'],
            ],
            [
                'code' => 'DEK-034', 'name' => 'Kursi Tiffany Gold',
                'price' => 35000,
                'description' => 'Kursi Tiffany (Chiavari chair) klasik dengan rangka besi finishing powder coat gold mengkilap dan dudukan busa berlapis kain satin putih krem. Tinggi dudukan 45 cm, nyaman untuk remaja dan dewasa. Bisa dikombinasikan dengan sash (selempang) organza emas atau putih. Tersedia per unit, disarankan disewa minimal 4–6 kursi untuk keseragaman tampilan. Menjadi elemen favorit dekorasi pesta elegant.',
                'categories' => ['Furniture'], 'themes' => ['Royal Gala / Fairytale Princess', 'Black-Tie / All-White Party', 'Great Gatsby / 1920s Retro'],
            ],
            [
                'code' => 'DEK-035', 'name' => 'Lampu UV Neon Set',
                'price' => 150000,
                'description' => 'Set perlengkapan pesta glow-in-the-dark: 2 buah lampu UV (blacklight) berdaya 36 watt yang membuat semua warna neon menyala terang, 10 meter garis lampu LED neon warna-warni (merah, hijau, biru, kuning), dan 4 papan tanda neon sign bertulisan "GLOW!", "PARTY!", hati, dan bintang — semuanya reaktif UV. Sistem kabel tersembunyi dengan adaptor. Luas jangkauan cahaya UV sekitar 20–25 m². Cocok untuk area tertutup.',
                'categories' => ['Lighting'], 'themes' => ['Glow in the Dark / Neon Party'],
            ],
            [
                'code' => 'DEK-036', 'name' => 'Glow Stick & Aksesori Menyala',
                'price' => 60000,
                'description' => 'Paket 50 pcs aksesori glow in the dark siap pakai: 20 glow stick panjang 20 cm (berbagai warna), 10 gelang glow, 8 kacamata bingkai neon, 6 mahkota neon LED, dan 4 kalung neon bercahaya. Setelah diaktifkan (ditekuk untuk glow stick / baterai untuk LED) dapat menyala 4–8 jam penuh. Dikemas dalam tas transparan dan bisa menjadi goodie bag yang keren untuk tamu.',
                'categories' => ['Costume & Props'], 'themes' => ['Glow in the Dark / Neon Party'],
            ],
            [
                'code' => 'DEK-037', 'name' => 'Karpet Merah Hollywood Deluxe',
                'price' => 130000,
                'description' => 'Karpet merah premium 1,2 m × 8 m bahan bludru tebal anti-slip dengan tepi finishing rapi, memberikan kesan bintang kelas A di pintu masuk venue. Termasuk 4 tiang penyekat antrian besi chrome dengan tali velvet merah, papan nama "CELEBRITY ENTRANCE", 2 buah standee bintang Hollywood 5 sudut, dan spot lampu follow-spotlight kecil yang bisa diarahkan ke tamu saat berjalan di karpet. Efek dramatis total!',
                'categories' => ['Karpet'], 'themes' => ['Hollywood Red Carpet'],
            ],
            [
                'code' => 'DEK-038', 'name' => 'Piala Photobooth Selebriti',
                'price' => 85000,
                'description' => 'Area photobooth bertema selebriti lengkap: frame cermin antik 2 m × 1 m berukir emas dengan lampu bohlam kuning di sekelilingnya (Hollywood Vanity Mirror style), 15 pcs prop selebriti (papan "Best Dressed", mikrofon fake, kacamata glam, mahkota Miss Birthday, bintang walk of fame, piala Oscar replika), dan papan tulisan "PAPARAZZI-FREE ZONE". Cocok untuk sweet seventeen atau pesta ulang tahun dewasa.',
                'categories' => ['Photobooth', 'Signage & Cake Table'], 'themes' => ['Hollywood Red Carpet'],
            ],
            [
                'code' => 'DEK-039', 'name' => 'Backdrop Y2K Metallic',
                'price' => 180000,
                'description' => 'Backdrop 2,5 m × 2 m bergaya estetika Y2K tahun 2000-an: latar silver metalik holografik dengan motif grid komputer, gambar CD player, ponsel flip, bintang hologram, dan font jadul era 2000-an. Bahan metalik mylar yang memantulkan cahaya untuk efek futuristis. Dilengkapi curtain strip metalik silver yang menggantung di bagian depan, dan 10 balon foil holografis berbagai bentuk. Viral di media sosial!',
                'categories' => ['Backdrop'], 'themes' => ['Y2K / 2000s Aesthetic'],
            ],
            [
                'code' => 'DEK-040', 'name' => 'Kacamata Retro Y2K Set',
                'price' => 50000,
                'description' => 'Set 10 pcs kacamata berbagai model khas era Y2K: oversized square frame warna pink transparan, butterfly frame hologram, visor bening, kacamata hati warna neon, dan model futuristis. Semua bingkai dari akrilik ringan, lensa bening (bukan lensa optik). Dilengkapi 5 pcs bando motif Y2K (bunga mini plastik, butterfly clip), 5 pcs bandana motif tahun 2000-an. Jadikan foto makin aesthetic!',
                'categories' => ['Costume & Props'], 'themes' => ['Y2K / 2000s Aesthetic'],
            ],
            [
                'code' => 'DEK-041', 'name' => 'Dekor Makrame Boho',
                'price' => 140000,
                'description' => 'Hiasan dinding makrame handmade dari tali katun alami, berukuran 80 cm lebar dan 1,2 m panjang — cocok dijadikan centerpiece atau backdrop samping. Termasuk 3 buah wall hanging makrame berukuran berbeda (S/M/L), rangkaian ranting pampas grass kering natural, 5 buah dream catcher kecil dengan bulu ayam dan manik-manik, dan lampu tumblr 3 meter untuk melapisi dekorasi. Aesthetic boho yang hangat dan instagrammable.',
                'categories' => ['Backdrop'], 'themes' => ['Boho Chic / Festival Vibe'],
            ],
            [
                'code' => 'DEK-042', 'name' => 'Lampu Gantung Festival',
                'price' => 100000,
                'description' => 'Set lampu gantung outdoor/indoor style festival terdiri dari: 2 rangkaian Edison bulb string light masing-masing 10 meter (bohlam Edison ST64 kuning warm), 3 buah paper lantern bulat warna-warni ukuran 30 cm, 20 pcs tassel warna earth tone (nude, oranye burnt, kuning mustard, hijau sage), dan 2 guirlande bendera segitiga motif batik/bohemian. Menciptakan suasana festival outdoor yang hangat dan cozy.',
                'categories' => ['Lighting'], 'themes' => ['Boho Chic / Festival Vibe'],
            ],
            [
                'code' => 'DEK-043', 'name' => 'Set Bantal & Selimut Sleepover',
                'price' => 90000,
                'description' => 'Paket glamping indoor untuk 4 orang: 4 sleeping bag berbentuk teepee (kantong tidur berbentuk tenda mini) berukuran 70 cm × 150 cm dari bahan fleece lembut warna pastel, 8 bantal dekoratif berbentuk bintang & bulan, 4 selimut rajut warna-warni, 1 tikar piknik bintang 2 m × 2 m, dan dekorasi payung kertas warna-warni gantung di atas area tidur. Termasuk lampu tumblr dan 4 eye mask tidur lucu.',
                'categories' => ['Furniture', 'Costume & Props'], 'themes' => ['Cozy Sleepover / Pajama Party'],
            ],

            // ===== Dewasa =====
            [
                'code' => 'DEK-044', 'name' => 'Backdrop All-White Elegant',
                'price' => 220000,
                'description' => 'Backdrop minimalis elegan 3 m × 2,5 m dalam nuansa serba putih bersih: draperi kain organza putih berlapis tiga, rangkaian bunga silk putih (mawar, peony, baby breath) di bagian atas dan sudut, serta lampu LED cool white yang menerangi dari belakang untuk efek glowing. Termasuk 2 kolom balon putih dan silver, papan nama akrilik transparan kustomisasi nama, dan 4 kursi Tiffany untuk foto couple/keluarga.',
                'categories' => ['Backdrop'], 'themes' => ['Black-Tie / All-White Party'],
            ],
            [
                'code' => 'DEK-045', 'name' => 'Dekor Gatsby Gold-Black',
                'price' => 230000,
                'description' => 'Set dekorasi mewah bertema The Great Gatsby era 1920s: backdrop berwarna hitam bertahta motif Art Deco emas, 1 buah marquee sign LED besar bertulisan "GATSBY" (1 m × 30 cm), 4 vase kristal dengan bunga gold artificial, 3 set table runner berwarna hitam-emas, confetti emas bertaburan, dan prop foto bergaya era Jazz Age (topi fedora, kalung mutiara, sarung tangan panjang, bulu boa). Sangat glamor untuk ulang tahun dewasa.',
                'categories' => ['Backdrop', 'Signage & Cake Table'], 'themes' => ['Great Gatsby / 1920s Retro'],
            ],
            [
                'code' => 'DEK-046', 'name' => 'Meja Poker & Roulette Mini',
                'price' => 180000,
                'description' => 'Paket permainan kasino interaktif untuk pesta: 1 meja poker lipat berukuran 120 cm × 60 cm dengan permukaan felt hijau dan tempat chip di sisi meja, 1 set roulette mini diameter 50 cm dengan bola dan tanda taruhan plastik, 200 chip kasino warna-warni (merah, hitam, biru, putih), 2 set kartu remi premium, dan 1 papan "Casino Night — No Real Money" sebagai properti dekor. Dekorasi sekaligus aktivitas seru untuk tamu dewasa.',
                'categories' => ['Furniture'], 'themes' => ['Casino Night / Vegas Style'],
            ],
            [
                'code' => 'DEK-047', 'name' => 'Chip Casino & Kartu Dekorasi',
                'price' => 70000,
                'description' => 'Set properti dekorasi bertema Las Vegas: 500 pcs chip kasino plastik warna-warni dalam kotak kayu mini, 5 deck kartu remi bergambar Vegas, 20 pcs balon foil berbentuk kartu As (Spade & Heart) warna merah dan hitam, papan dadu raksasa busa berukuran 15 cm (6 pcs), dan neon sign kecil "LUCKY" serta simbol dolar ($). Semua elemen bisa dijadikan dekorasi meja, prop foto, atau bahkan dibawa pulang sebagai souvenir.',
                'categories' => ['Costume & Props'], 'themes' => ['Casino Night / Vegas Style'],
            ],
            [
                'code' => 'DEK-048', 'name' => 'Set Panggangan BBQ Portable',
                'price' => 160000,
                'description' => 'Paket BBQ party outdoor yang lengkap: 1 grill portable berbahan stainless steel berukuran 60 cm × 40 cm dengan kaki lipat dan alas angin, 4 buah jepit dan spatula stainless anti-panas, 8 tusuk sate besi panjang, alas plastik tahan panas untuk meja, dan 1 papan kayu bertulisan "GRILL MASTER ZONE". Tidak termasuk arang atau bahan bakar. Cocok untuk outdoor birthday party di halaman atau rooftop.',
                'categories' => ['Furniture'], 'themes' => ['BBQ & Backyard Lounge'],
            ],
            [
                'code' => 'DEK-049', 'name' => 'Lampu Gantung Backyard',
                'price' => 90000,
                'description' => 'Set lampu pesta outdoor backyard: 3 x 10 meter string light Edison bulb dengan tiang penyangga lipat 2,5 m (dapat membuat kanopi cahaya di atas area pesta), 10 pcs paper lantern warna earth tone, 5 buah torchlight lilin LED model bambu tancap, dan 20 pcs mason jar dengan lilin LED di dalamnya sebagai dekorasi meja. Semua menggunakan tenaga baterai atau adaptor — tidak perlu instalasi listrik permanen.',
                'categories' => ['Lighting'], 'themes' => ['BBQ & Backyard Lounge'],
            ],
            [
                'code' => 'DEK-050', 'name' => 'Meja Bar & Cocktail Set',
                'price' => 170000,
                'description' => 'Meja bar minimalis berukuran 100 cm × 40 cm × 110 cm (tinggi bar) dari kayu MDF hitam dengan rak bawah untuk menyimpan botol, termasuk 2 bangku bar dengan besi chrome finish hitam. Set aksesori bar: 1 cocktail shaker stainless, 1 jigger, 1 muddler, 1 bar spoon, 4 pcs tray serving, dan 10 pcs cocktail pick hias. Backdrop mini "Home Bar" dari papan kayu reclaimed. Cocok untuk pesta cocktail/mocktail birthday dewasa.',
                'categories' => ['Tableware & Bar'], 'themes' => ['Cocktail & Mocktail Party'],
            ],
            [
                'code' => 'DEK-051', 'name' => 'Gelas & Dekor Mocktail',
                'price' => 60000,
                'description' => 'Set peralatan sajian mocktail yang instagrammable: 10 pcs gelas highball transparan berbentuk geometric, 10 pcs gelas coupe bermotif bunga, 20 pcs sedotan metal silver berbagai ukuran, 20 pcs kertas sedotan warna pastel, 10 pcs cocktail umbrella mini warna-warni, 1 toples confetti warna-warni untuk dekorasi meja, dan papan menu "Signature Mocktail of the Night". Dilengkapi tray kayu untuk display gelas.',
                'categories' => ['Tableware & Bar'], 'themes' => ['Cocktail & Mocktail Party'],
            ],
            [
                'code' => 'DEK-052', 'name' => 'Sound System Karaoke Set',
                'price' => 250000,
                'description' => 'Paket karaoke lengkap untuk pesta rumahan: 1 speaker aktif Bluetooth 15 inci dengan daya 150W RMS (merk lokal berkualitas), 2 buah mikrofon wireless UHF dengan receiver, 1 mixing panel kecil dengan efek reverb dan echo, layar LED 32 inci portable beserta dudukan untuk menampilkan lirik, kabel-kabel lengkap, dan katalog lagu digital 10.000+ lagu (Indonesia & internasional). Jangkauan area hingga 50 m². Sudah termasuk teknisi setup.',
                'categories' => ['Sound System'], 'themes' => ['Karaoke / Music Night'],
            ],
            [
                'code' => 'DEK-053', 'name' => 'Lampu Disko Panggung Mini',
                'price' => 120000,
                'description' => 'Set pencahayaan panggung disko mini: 1 lampu disco ball cermin diameter 30 cm + motor putar otomatis, 2 lampu par LED RGB berubah warna otomatis, 1 lampu strobo LED, 1 lampu laser dot hijau-merah, dan 1 smoke/fog machine kecil 400W (termasuk 1 botol liquid fog). Semua lampu dapat dipasang di dudukan kaki atau digantung. Menghidupkan suasana dance floor dalam sekejap.',
                'categories' => ['Lighting'], 'themes' => ['Karaoke / Music Night'],
            ],
            [
                'code' => 'DEK-054', 'name' => 'Tikar Piknik & Cushion',
                'price' => 80000,
                'description' => 'Set piknik outdoor aesthetic: 1 tikar piknik waterproof berukuran 2 m × 2 m bermotif gingham merah-putih (bahan fleece anti-lembab di bagian bawah), 6 bantal duduk bulat diameter 40 cm bermotif floral, 1 keranjang rotan piknik dengan tutup, 2 set piring dan gelas picnic plastik bermotif bunga, dan 1 botol minum mason jar set. Termasuk dekorasi meja mini dengan bunga wild flower kering dalam vase mini.',
                'categories' => ['Karpet', 'Furniture'], 'themes' => ['Picnic & Garden Gathering'],
            ],
            [
                'code' => 'DEK-055', 'name' => 'Meja Kayu Rendah Piknik',
                'price' => 70000,
                'description' => 'Meja kayu solid pinus rendah berukuran 80 cm × 50 cm × 35 cm dengan finishing natural clear varnish, cocok untuk piknik atau sitting dinner outdoor bergaya Japanese floor dining. Dilengkapi 4 bantal lantai bermotif ethnik, table runner linen warna krem, set cutlery kayu (sendok, garpu), dan 2 vas rotan kecil berisi bunga kering. Termasuk lilin LED tealight dalam toples kaca untuk suasana malam yang romantis.',
                'categories' => ['Furniture'], 'themes' => ['Picnic & Garden Gathering'],
            ],
            [
                'code' => 'DEK-056', 'name' => 'Lampu String Rooftop City',
                'price' => 100000,
                'description' => 'Set pencahayaan rooftop premium: 4 x 10 meter string light globe G40 warm white dengan tiang penyangga portable, 6 buah lampu LED standing torch model modern minimalis (warna hitam, tinggi 1,5 m), 2 set lampu LED strip tersembunyi untuk garis batas area, dan backdrop city skyline mini dari triplex hitam berukuran 1,5 m × 1 m. Menciptakan suasana malam kota yang glamor di rooftop atau teras.',
                'categories' => ['Lighting'], 'themes' => ['Rooftop City View'],
            ],
            [
                'code' => 'DEK-057', 'name' => 'Dekor Daun Palem Tropical',
                'price' => 110000,
                'description' => 'Set dekorasi tropical lush: 10 batang daun palem artifisial besar (monstera, banana leaf, palm frond) berukuran 60–100 cm dalam pot rotan, 5 buah bunga hibiskus merah dan kuning artificial, 20 batang bambu dekoratif setinggi 1,5 m sebagai penyekat area, 3 buah pot terracotta dengan sukulen plastik, dan backdrop banner bergambar pantai golden hour 2 m × 1 m. Semua elemen terbuat dari material anti-UV untuk outdoor.',
                'categories' => ['Backdrop'], 'themes' => ['Tropical / Beach Sunset'],
            ],
            [
                'code' => 'DEK-058', 'name' => 'Set Payung & Kursi Pantai',
                'price' => 130000,
                'description' => 'Paket beach party indoor/outdoor: 2 buah payung pantai diameter 2 m warna gradasi sunset (oranye-kuning-merah muda), 4 buah kursi lipat canvas bergaris merah-putih gaya beach chair, 2 buah papan selancar dekoratif (surfboard wall art) berukuran 1,5 m, 1 set ember pasir dengan aksesori (sekop, cetakan), dan 4 buah kelapa dekoratif (faux coconut). Area display total membutuhkan ruang ± 4 m × 4 m.',
                'categories' => ['Furniture'], 'themes' => ['Tropical / Beach Sunset'],
            ],
            [
                'code' => 'DEK-059', 'name' => 'Backdrop Retro 80s Neon',
                'price' => 170000,
                'description' => 'Backdrop 2,5 m × 2 m bergaya 80-an: latar hitam dengan motif grid neon pink dan biru (synthwave/vaporwave aesthetic), siluet matahari terbenam retro, dan tulisan "Born in the 80s" dengan font VHS klasik. Termasuk 4 buah neon sign kecil (kasihan, gitar, rollerskate, simbol bintang), 5 balon foil metalik warna neon, dan 10 kaset VHS dekorasi. Sangat cocok untuk tema "back to 80s" party.',
                'categories' => ['Backdrop'], 'themes' => ['Decade Theme (70s / 80s / 90s)'],
            ],
            [
                'code' => 'DEK-060', 'name' => 'Kostum Retro Disco 70s',
                'price' => 75000,
                'description' => 'Set kostum dan aksesori era Disco 70s untuk 4 orang: 4 buah wig afro besar (hitam dan coklat), 4 kacamata besar frame oranye/kuning gaya John Travolta, 4 dasi halter-top motif bunga psychedelic, 4 gelang dan kalung manik besar warna-warni, 2 buah topi baret bulu, dan 2 mantel mini bermotif zebra. Semua kostum berukuran free size dewasa. Dilengkapi papan "Studio 54" sebagai prop.',
                'categories' => ['Costume & Props'], 'themes' => ['Decade Theme (70s / 80s / 90s)'],
            ],
            [
                'code' => 'DEK-061', 'name' => 'Backdrop Movie Cyberpunk',
                'price' => 200000,
                'description' => 'Backdrop sinematik 3 m × 2,5 m bertema film cyberpunk futuristis: latar kota masa depan saat hujan malam, lampu neon biru dan ungu yang berpendar, karakter digital hologram, dan elemen UI futuristik. Material bahan canvas cetak resolusi 4K. Dilengkapi lampu LED strip ungu-biru yang mengelilingi frame backdrop, smoke machine mini untuk efek misterius, dan papan "Now Showing" yang bisa dikustomisasi nama tamu sebagai "Guest Star".',
                'categories' => ['Backdrop'], 'themes' => ['Movie / Series Fanatics'],
            ],
            [
                'code' => 'DEK-062', 'name' => 'Signage Movie Marquee',
                'price' => 95000,
                'description' => 'Papan marquee bergaya bioskop klasik Amerika: rangka besi hitam 80 cm × 60 cm dengan baris huruf plastik putih yang bisa diatur sesuka hati (termasuk 300+ huruf dan simbol), dikelilingi 60 pcs bohlam Edison mini LED warm white berkedip-kedip. Digunakan untuk menampilkan nama ulang tahun, quote film favorit, atau jadwal acara pesta. Tersedia kaki penyangga lipat atau bracket tembok. Instagrammable dan nostalgik!',
                'categories' => ['Signage & Cake Table'], 'themes' => ['Movie / Series Fanatics'],
            ],
        ];

        foreach ($units as $data) {
            $categoryNames = $data['categories'];
            $themeNames = $data['themes'];

            $unit = Unit::updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price_per_day' => $data['price'],
                    // Estimasi nilai ganti unit -> dasar hitung denda rusak/hilang saat validasi pengembalian.
                    'replacement_cost' => $data['price'] * 15,
                    'status' => 'tersedia',
                ]
            );

            $categoryIds = Category::whereIn('name', $categoryNames)->pluck('id');
            $unit->categories()->sync($categoryIds);

            if (! empty($themeNames)) {
                $themeIds = Theme::whereIn('name', $themeNames)->pluck('id');
                $unit->themes()->sync($themeIds);
            }
        }
    }
}
