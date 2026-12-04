<?php
namespace Database\Seeders;
use App\Models\{Materi, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};
class DatabaseSeeder extends Seeder
{
  public function run(): void
  {
    // Bersihkan materi lama (akun tidak dihapus)
    DB::table('skors')->delete();
    DB::table('soals')->delete();
    DB::table('materis')->delete();
    User::firstOrCreate(['email' => 'guru@ipa.test'], ['name' => 'Guru IPA', 'password' => Hash::make('password'), 'role' => 'guru']);
    User::firstOrCreate(['email' => 'murid@ipa.test'], ['name' => 'Murid Contoh', 'password' => Hash::make('password'), 'role' => 'siswa']);

    $coba = fn($t) => '<div class="bg-emerald-100 border-l-8 border-emerald-400 rounded-xl p-3 my-3">🧑‍🔬 <b>Ayo Coba:</b> ' . $t . '</div>';
    $fakta = fn($t) => '<div class="bg-yellow-100 border-l-8 border-yellow-400 rounded-xl p-3 my-3">💡 <b>Fakta Sains:</b> ' . $t . '</div>';

    // format soal: [pertanyaan, jawaban benar, salah1, salah2, salah3] (pilihan diacak otomatis)
    $data = [

      // ================= BAB 1 =================
      [
        1,
        '🌍',
        'Mengapa Kita Perlu Belajar tentang Tanah?',
        '<p>Pernahkah kamu memperhatikan tanah di sekitarmu? Banyak orang menganggap tanah itu kotor, padahal manusia tidak bisa hidup tanpa tanah. Bab ini mengajakmu mengenal apa saja yang ada di dalam tanah dan bagaimana tanah memengaruhi hidup kita.</p>'
        . '<h3>🌍 Tanah, Penghubung Kehidupan</h3><p>Tanah adalah penghubung antara <b>air, udara, bebatuan, dan makhluk hidup</b>. Tanah terbentuk dari batuan lewat gabungan proses <b>fisika, kimiawi, dan biologis</b> selama ratusan tahun. Di alam, prosesnya dilakukan oleh angin, air, dan perubahan suhu. Karena begitu pentingnya, ada bidang ilmu khusus yang mempelajarinya, yaitu <b>pedologi</b>.</p>'
        . '<h3>🌱 1. Media Tumbuh bagi Tumbuhan</h3><p>Tanah menjadi tempat akar berkembang dan menyokong tumbuhan, sekaligus memenuhi kebutuhan tumbuhan akan air dan udara. Tanah yang subur menyediakan banyak <b>zat hara</b>, yaitu nutrisi yang membuat tumbuhan tumbuh dengan baik. Zat hara berasal dari penguraian bahan organik oleh bakteri dan pengurai di dalam tanah.</p>'
        . '<p>Ada juga cara menanam tanpa tanah, yaitu <b>hidroponik</b>. Nutrisi dilarutkan dalam air, dan akar ditopang media seperti kerikil, gabus, arang, sabut kelapa, atau sekam bakar. Hidroponik memakai air lebih sedikit dan tanaman tumbuh lebih cepat karena semua nutrisi sudah tersedia. Namun sebagian besar pertanian dunia masih memakai tanah, karena media lain belum bisa memenuhi kebutuhan pangan manusia secara besar-besaran. Tumbuhan juga menghasilkan oksigen lewat fotosintesis untuk kita bernapas.</p>'
        . $coba('Rancanglah percobaan untuk membandingkan pertumbuhan biji kacang hijau pada jenis tanah yang berbeda (Aktivitas 7.1). Amati selama 1 sampai 2 minggu dan jaga variabel kontrolnya.')
        . '<h3>💧 2. Penyedia Air dan Pencegah Banjir</h3><p>Air hujan meresap ke dalam tanah dan tersimpan di lapisan air bawah tanah. Peresapan ini disebut <b>infiltrasi</b>. Tanah juga menyaring air hujan sehingga menjadi air tanah yang bersih. Karena tanah menyerap air hujan, banjir bisa dicegah. Di kota yang penuh bangunan air lebih sulit meresap, sehingga banjir lebih sering terjadi dibanding desa yang punya banyak tanah terbuka. Infiltrasi yang cepat juga berarti kemungkinan erosi lebih kecil.</p>'
        . '<h3>🐛 3. Habitat Berbagai Organisme</h3><p>Di dalam tanah hidup cacing tanah, jangkrik, kaki seribu, tungau, siput, laba-laba, kumbang, rayap, dan semut. Ada pula hewan yang bersarang di tanah seperti ular, tikus, kadal, dan kalajengking. Namun yang terbanyak adalah <b>mikroba</b> yang tidak terlihat mata: bakteri, jamur, alga, aktinomisetes, dan protozoa.</p>'
        . '<h3>♻️ 4. Pendaur Ulang Alamiah</h3><p>Sisa tumbuhan, hewan, dan manusia akhirnya kembali ke tanah. Sisa makhluk hidup ini disebut <b>materi organik atau detritus</b>. Organisme di dalam tanah menguraikannya menjadi unsur hara yang berguna bagi tumbuhan. Kemampuan menguraikan ini bergantung pada <b>kandungan air, oksigen, suhu tanah, dan kandungan unsur hara</b>.</p>'
        . '<h3>🧪 Unsur Hara bagi Tumbuhan</h3><p>Tumbuhan memerlukan karbon, hidrogen, dan oksigen untuk respirasi, fotosintesis, dan energi. Ketiganya tersedia di udara dan air tanah. Selain itu ada tiga kelompok unsur hara:</p>'
        . '<ul><li><b>Primer</b> (dibutuhkan paling banyak): <b>Nitrogen (N)</b> untuk akar, batang, daun, klorofil, protein, dan lemak. <b>Fosfor (P)</b> untuk pertumbuhan akar dan mempercepat pembungaan serta pemasakan biji dan buah. <b>Kalium (K)</b> untuk pembentukan protein dan karbohidrat, menguatkan tanaman agar daun, bunga, dan buah tidak mudah gugur, serta menambah daya tahan terhadap kekeringan dan penyakit.</li>'
        . '<li><b>Sekunder</b> (lebih sedikit): <b>Magnesium (Mg)</b> untuk klorofil. <b>Kalsium (Ca)</b> untuk bulu akar, mengeraskan batang, dan pembentukan biji. <b>Sulfur (S)</b> untuk bintil akar dan pertumbuhan anakan.</li>'
        . '<li><b>Mikro</b> (sangat sedikit): besi (Fe), seng (Zn), boron (B), mangan (Mn), klorin (Cl), tembaga (Cu), molibdenum, nikel, dan kobalt. Kekurangan besi membuat daun muda menguning, kekurangan seng membuat daun berlubang dan tanaman kerdil, kekurangan tembaga membuat tanaman layu.</li></ul>'
        . '<h3>🌬️ 5. Menyeimbangkan Atmosfer</h3><p>Gas di atmosfer terdiri atas nitrogen 78%, oksigen 21%, dan karbon dioksida 0,04%. Nitrogen sangat berguna bagi tumbuhan, tetapi tidak bisa dipakai langsung dari udara. <b>Bakteri di dalam tanah</b> mengubah gas nitrogen menjadi <b>nitrat</b> yang dapat diserap tumbuhan.</p>'
        . '<h3>🏠 6. Bahan Bangunan dan Kerajinan</h3><p>Tanah adalah bahan dasar rumah, gedung, jalan, dan jembatan. Tanah liat dipakai membuat <b>genting, keramik, dan gerabah</b>. Tanah juga dipakai sebagai investasi karena harganya naik setiap tahun.</p>'
        . '<h3>⚠️ Mengapa Tanah Harus Dijaga?</h3><p>Makin banyak kebutuhan pangan dan bangunan, makin tinggi pemakaian tanah. Tanah yang terus ditanami tanpa dikembalikan kesuburannya akan kehilangan unsur hara, sehingga hasil panen menurun dari tahun ke tahun. Karena itu kita perlu belajar menjaga tanah.</p>'
        . $fakta('Dalam satu sendok tanah yang sangat subur ada lebih banyak organisme daripada jumlah manusia di bumi.'),
        [
          ['Ilmu yang mempelajari tanah disebut ...', 'Pedologi', 'Geologi', 'Biologi', 'Astronomi'],
          ['Menanam tanpa tanah dengan air sebagai media disebut ...', 'Hidroponik', 'Terasering', 'Rotasi', 'Infiltrasi'],
          ['Peresapan air hujan ke dalam tanah disebut ...', 'Infiltrasi', 'Erosi', 'Evaporasi', 'Kondensasi'],
          ['Unsur hara primer adalah ...', 'Nitrogen, fosfor, dan kalium', 'Besi, seng, dan boron', 'Magnesium, kalsium, dan sulfur', 'Oksigen, karbon, dan hidrogen'],
          ['Unsur hara sekunder adalah ...', 'Magnesium, kalsium, dan sulfur', 'Nitrogen, fosfor, dan kalium', 'Besi dan tembaga', 'Karbon dan oksigen'],
          ['Sisa organisme mati disebut ...', 'Materi organik atau detritus', 'Mineral', 'Batuan induk', 'Pestisida'],
          ['Bakteri tanah mengubah gas nitrogen menjadi ...', 'Nitrat', 'Pasir', 'Kapur', 'Detergen'],
          ['Tanah liat dapat digunakan untuk membuat ...', 'Genting, keramik, dan gerabah', 'Kaca', 'Besi', 'Plastik'],
        ]
      ],

      // ================= BAB 2 =================
      [
        2,
        '🪱',
        'Komponen dan Profil Tanah',
        '<p>Kalau kita menggali tanah dalam-dalam, kita akan melihat bahwa tanah tidak sama di setiap kedalaman. Ada lapisan yang gelap dan subur, ada yang terang, dan ada yang berupa batu keras. Mari kita kenali apa saja isi tanah dan bagaimana susunannya.</p>'
        . '<h3>🥧 Komponen Penyusun Tanah</h3><p>Rata-rata tanah tersusun atas empat komponen. Angkanya bisa sedikit berbeda bergantung pada jenis tanah, lokasi, dan iklim.</p>'
        . '<ul><li>⛰️ <b>Mineral: 45%</b>, komponen terbanyak, berasal dari pelapukan batuan.</li><li>💧 <b>Air: 25%</b>, dibutuhkan tumbuhan dan mikroba.</li><li>🌬️ <b>Udara: 25%</b>, dibutuhkan akar dan organisme tanah untuk bernapas.</li><li>🍂 <b>Materi organik: 5%</b>, sisa makhluk hidup yang menjadi sumber unsur hara.</li></ul>'
        . '<p>Walaupun materi organik hanya sedikit, perannya besar bagi kesuburan tanah.</p>'
        . '<h3>📚 Horizon dan Profil Tanah</h3><p>Tanah tersusun dalam lapisan-lapisan yang disebut <b>horizon</b>. Tiap horizon berbeda warna, ketebalan, serta sifat fisik, kimiawi, dan biologisnya. Susunan lapisan secara vertikal sampai kedalaman sekitar 1,5 sampai 2 meter disebut <b>profil tanah</b>. Ketebalan tiap horizon sangat bervariasi menurut kondisi dan lokasi tanah.</p>'
        . '<h3>🍂 Horizon O (Lapisan Organik)</h3><p>Tersusun dari sisa daun kering, ranting, serta bangkai tumbuhan dan hewan. Ini lapisan <b>paling subur</b> karena mengandung <b>humus</b>. Warnanya gelap karena kandungan zat haranya tinggi. Permukaan horizon O adalah bagian yang kita injak setiap hari. Di beberapa tempat horizon O tidak ada karena erosi tanah.</p>'
        . '<h3>🌱 Horizon A (Topsoil)</h3><p>Lapisan atas dengan tebal sekitar 10 sampai 15 cm. Isinya bahan organik yang sudah diuraikan dan sedikit mineral yang tercuci oleh air hujan, sehingga disebut juga <b>horizon eluviasi (pencucian)</b>. Warnanya gelap, mengandung humus, dan berpori sehingga menjadi tempat terbaik bagi akar tanaman, mikroba, cacing, dan organisme lain.</p>'
        . '<h3>🟤 Horizon B (Subsoil)</h3><p>Lapisan tengah dengan tebal sekitar 50 sampai 100 cm. Banyak mineral dan sedikit humus, sehingga warnanya lebih terang daripada horizon A. Terbentuk dari <b>pengendapan</b> senyawa yang terbawa dari horizon A. Lebih padat, sehingga hanya akar besar yang dapat menembusnya.</p>'
        . '<h3>🪨 Horizon C (Bahan Induk)</h3><p>Disebut juga <i>parents rock</i>. Terdiri atas batuan yang menjadi bahan pembentuk lapisan-lapisan di atasnya. Batuannya baru sedikit melapuk, tidak mengandung humus, keras dan padat, sehingga sulit ditembus akar.</p>'
        . '<h3>⛏️ Horizon R (Batuan Induk)</h3><p>Lapisan terdalam atau <i>bedrock</i>, tersusun atas batu kapur, granit, kuarsit, basalt, dan batuan pasir. Batuannya keras dan belum melapuk karena sulit ditembus air apalagi akar. <b>Jenis batuan di lapisan ini menentukan jenis tanah yang terbentuk di atasnya.</b></p>'
        . $coba('Buatlah model profil tanah dari karton, dus, atau koran bekas (Aktivitas 7.6). Beri warna berbeda untuk tiap horizon, lalu tambahkan akar tumbuhan dan mikroba pada horizon yang sesuai.')
        . $fakta('Untuk membentuk tanah setebal 2,5 cm dibutuhkan waktu sekitar 500 tahun.'),
        [
          ['Komponen terbanyak penyusun tanah adalah ...', 'Mineral (45%)', 'Air (25%)', 'Udara (25%)', 'Materi organik (5%)'],
          ['Persentase materi organik dalam tanah rata-rata sekitar ...', '5%', '45%', '25%', '80%'],
          ['Susunan lapisan tanah secara vertikal disebut ...', 'Profil tanah', 'Tekstur tanah', 'Erosi tanah', 'Infiltrasi'],
          ['Lapisan tanah paling subur karena mengandung humus adalah ...', 'Horizon O', 'Horizon C', 'Horizon R', 'Horizon B'],
          ['Horizon A juga disebut ...', 'Topsoil', 'Bedrock', 'Subsoil', 'Parents rock'],
          ['Horizon B disebut juga ...', 'Subsoil', 'Topsoil', 'Bedrock', 'Humus'],
          ['Lapisan batuan induk yang paling dalam adalah horizon ...', 'R (bedrock)', 'O', 'A', 'B'],
          ['Horizon C sulit ditembus akar karena ...', 'Keras dan padat', 'Terlalu basah', 'Terlalu banyak humus', 'Terlalu banyak cacing'],
        ]
      ],

      // ================= BAB 3 =================
      [
        3,
        '🎨',
        'Sifat-Sifat Tanah',
        '<p>Sifat-sifat tanah menjadi dasar kita memanfaatkannya. Tanah yang cocok untuk membuat gerabah belum tentu cocok untuk menanam sayur. Ada empat sifat yang kita pelajari: tekstur, warna, suhu, dan keasaman.</p>'
        . '<h3>🧱 1. Tekstur Tanah</h3><p>Berdasarkan ukuran butirannya, tanah dibagi menjadi tiga:</p>'
        . '<ul><li><b>Tanah berpasir</b>: butiran paling besar sehingga teksturnya paling kasar. Pori-pori besar membuat udara mengalir baik, tetapi air sangat mudah lewat dan tanah cepat kering. Nutrisinya tidak bisa dipakai tanaman karena tanah jarang lembap, terutama saat panas.</li>'
        . '<li><b>Tanah berdebu</b>: butiran halus, terasa lembek, menyerap udara dan air, lebih menahan lembap daripada tanah berpasir sehingga unsur haranya lebih banyak, dan lebih mudah diolah daripada tanah liat.</li>'
        . '<li><b>Tanah liat</b>: butiran paling halus. Saat basah lunak, mudah dibentuk, dan lengket; saat kering sangat keras. Menahan air dan udara sehingga lembap lama, mudah menyimpan unsur hara, tetapi sulit diolah saat kering.</li></ul>'
        . '<p>Tanah di bumi umumnya gabungan dua atau tiga jenis tekstur. Berdasarkan campurannya ada <b>12 kelas tekstur</b>, misalnya lempung, lempung berpasir, dan liat berdebu. <b>Tanah lempung</b> adalah campuran tanah liat, berpasir, dan berdebu. Ia menahan air dengan baik, banyak unsur haranya, serta mudah diolah dan dilalui udara.</p>'
        . '<h3>🪵 Jenis Tanah Lain</h3><ul><li><b>Tanah gambut</b>: lunak, gelap, banyak materi organik tetapi unsur haranya sedikit, dapat menahan air dalam waktu lama bahkan saat musim panas.</li><li><b>Tanah kapur</b>: berwarna putih atau terang, mudah kering, tidak menyimpan air, bersifat basa, dan sedikit unsur hara.</li></ul>'
        . $coba('Ambil tanah segenggam, saring, masukkan 1/3 stoples, tambah air, kocok, lalu diamkan 12 jam (Aktivitas 7.7). Lapisan paling atas adalah liat, tengah debu, dan paling bawah pasir. Hitung persentase tiap lapisan: tinggi lapisan dibagi tinggi seluruh lapisan, dikali 100%.')
        . '<p>Tekstur memengaruhi kecepatan infiltrasi. Air cepat melewati tanah berpasir karena porinya besar. Tanah liat menahan air lebih lama karena strukturnya sangat rapat. Tanah lempung berada di antara keduanya.</p>'
        . '<h3>🎨 2. Warna Tanah</h3><p>Warna sering menjadi petunjuk kesuburan: <b>makin gelap, makin subur</b> (dengan beberapa pengecualian).</p>'
        . '<ul><li>⚫ <b>Hitam atau cokelat tua</b>: banyak materi organik, unsur hara banyak.</li><li>🔴 <b>Merah</b>: ada besi yang berkarat karena bereaksi dengan oksigen. Menyimpan air dan udara dengan baik.</li><li>🟡 <b>Kuning</b>: besi dengan oksigen lebih sedikit, unsur hara tidak banyak.</li><li>🩶 <b>Abu-abu keputihan</b>: banyak pasir, kemampuan menyimpan air rendah.</li><li>⚪ <b>Putih</b>: mengandung kapur (kalsium karbonat), unsur hara terendah, menyimpan air dan udara sangat rendah.</li></ul>'
        . '<p>Urutan dari yang paling tidak produktif ke paling produktif: putih, kuning, kelabu, merah, cokelat-kekelabuan, cokelat kekaratan, cokelat, dan hitam.</p>'
        . '<h3>🌡️ 3. Suhu Tanah</h3><p>Suhu memengaruhi aktivitas mikroba pembentuk unsur hara. Suhu ideal bagi biota tanah adalah <b>18 sampai 30°C</b>. Di atas 40°C atau di bawah 10°C, banyak mikroba menjadi tidak aktif.</p>'
        . '<h3>🧫 4. Keasaman (pH) Tanah</h3><ul><li><b>Tanah asam</b>: pH di bawah 6,5, biasanya di daerah yang sering hujan.</li><li><b>Tanah netral</b>: pH 6,5 sampai 7,5.</li><li><b>Tanah basa</b>: pH 7,6 sampai 14, sering di daerah kering dengan curah hujan rendah.</li></ul>'
        . '<p>Nilai pH berkaitan dengan ketersediaan unsur hara. Karena itu pH juga menjadi indikator kesuburan tanah.</p>',
        [
          ['Tanah dengan butiran paling kasar adalah tanah ...', 'Berpasir', 'Liat', 'Berdebu', 'Gambut'],
          ['Tanah dengan butiran paling halus adalah tanah ...', 'Liat', 'Berpasir', 'Kapur', 'Lempung'],
          ['Campuran tanah liat, pasir, dan debu disebut tanah ...', 'Lempung', 'Kapur', 'Gambut', 'Pasir'],
          ['Tanah yang air mudah lewat dan cepat kering adalah tanah ...', 'Berpasir', 'Liat', 'Lempung', 'Gambut'],
          ['Warna tanah yang menandakan paling subur adalah ...', 'Hitam', 'Putih', 'Kuning', 'Abu-abu keputihan'],
          ['Tanah putih menandakan kandungan ...', 'Kapur', 'Humus', 'Besi', 'Air'],
          ['Suhu ideal untuk aktivitas biota tanah adalah ...', '18 sampai 30°C', '0 sampai 5°C', '50 sampai 60°C', '80 sampai 100°C'],
          ['Tanah asam memiliki pH ...', 'Di bawah 6,5', '6,5 sampai 7,5', '7,6 sampai 14', 'Tepat 14'],
        ]
      ],

      // ================= BAB 4 =================
      [
        4,
        '🔬',
        'Tanah dan Mikroba',
        '<p>Tanah bukan benda mati. Di dalamnya ada ekosistem yang sangat ramai. Kualitas tanah sangat dipengaruhi oleh makhluk-makhluk kecil yang tinggal di dalamnya.</p>'
        . '<h3>🐾 Fauna Tanah</h3><ul><li><b>Fauna makro</b> (terlihat mata): cacing tanah, bekicot, kepiting, kelabang, kaki seribu, belalang, semut, rayap, lalat, jangkrik, laba-laba, ular, tikus, dan kadal.</li><li><b>Fauna mikro</b>: nematoda (cacing gilig) dan protozoa.</li></ul>'
        . '<h3>🍄 Mikroflora</h3><p>Flora berukuran sangat kecil, misalnya jamur, ganggang hijau, ganggang hijau-biru, aktinomisetes, dan berbagai bakteri.</p>'
        . '<h3>🕸️ Ekosistem di dalam Tanah</h3><p>Organisme tanah membentuk jaring-jaring makanan. Daun kering dan sisa organisme diuraikan oleh jamur dan bakteri, lalu dimakan oleh hewan kecil seperti cacing nematoda, tungau, dan serangga ekor pegas, yang kemudian dimakan oleh predator. Mikroba ada yang berperan sebagai <b>produsen, konsumen, dan pengurai</b>. Adanya mikroba inilah yang membuat tanah subur, walau sebagian jenisnya dapat menyebabkan penyakit pada tanaman dan merugikan petani.</p>'
        . $coba('Amati mikroba tanah (Aktivitas 7.3): gali tanah ukuran 5 x 5 x 5 cm pada kedalaman 0-5, 5-10, 10-20, dan 20-30 cm. Bandingkan dengan tanah yang kondisinya berbeda (misalnya berumput dan gersang), lalu amati dengan lup atau mikroskop.')
        . '<h3>🏜️ Mengapa Tanah Berpasir Kurang Cocok bagi Mikroba?</h3><p>Partikel tanah berpasir besar sehingga air tidak tertahan. Mikroba tidak memperoleh air yang cukup, dan nutrisi di dalamnya sangat rendah. Suhu tanah berpasir juga tinggi, sehingga mikroba tidak dapat hidup dengan optimal.</p>'
        . '<h3>🧱 Mengapa Tanah Liat Kurang Cocok bagi Mikroba?</h3><p>Butiran tanah liat sangat kecil dan padat sehingga pergerakan udara dan air sulit terjadi. Walaupun mengandung banyak mineral, mineral itu terikat kuat pada tanah liat sehingga tidak dapat diserap tumbuhan. Selain itu pH tanah liat bersifat basa (7,5 sampai 10) sehingga kurang cocok bagi hidup mikroba.</p>'
        . '<h3>🌾 Tetap Bisa Ditanami</h3><p>Jika di sekitar kita hanya ada tanah berpasir atau tanah liat, tanaman tetap bisa dipelihara dengan cara bercocok tanam yang tepat. Carilah informasinya dari buku, petani, atau sumber terpercaya (Aktivitas 7.10).</p>'
        . $fakta('Dalam satu sendok tanah sangat subur ada lebih banyak organisme daripada jumlah manusia di bumi.'),
        [
          ['Organisme terbanyak di dalam tanah adalah ...', 'Mikroba', 'Ular', 'Tikus', 'Kadal'],
          ['Contoh fauna makro tanah adalah ...', 'Cacing tanah', 'Bakteri', 'Protozoa', 'Jamur'],
          ['Contoh mikroflora tanah adalah ...', 'Jamur dan bakteri', 'Rayap', 'Semut', 'Kadal'],
          ['Nematoda dan protozoa termasuk ...', 'Fauna mikro', 'Fauna makro', 'Tumbuhan', 'Batuan'],
          ['Mikroba yang menguraikan sisa makhluk hidup berperan sebagai ...', 'Pengurai', 'Produsen saja', 'Predator', 'Parasit saja'],
          ['Tanah berpasir kurang cocok bagi mikroba karena ...', 'Air tidak dapat tertahan', 'Terlalu banyak humus', 'Terlalu lembap', 'Terlalu gelap'],
          ['Tanah liat sulit bagi mikroba karena ...', 'Sangat padat sehingga udara dan air sulit bergerak', 'Pori-pori terlalu besar', 'Selalu kering', 'Terlalu banyak pasir'],
          ['Mikroba tertentu dapat menjadi ancaman bagi petani karena ...', 'Menyebabkan penyakit pada tumbuhan', 'Menyuburkan tanah', 'Menguraikan sampah', 'Menyimpan air'],
        ]
      ],

      // ================= BAB 5 =================
      [
        5,
        '🛡️',
        'Konservasi Tanah bagi Kehidupan Berkelanjutan',
        '<p>Tanah yang sehat menjaga air, udara, makanan, dan oksigen bagi kehidupan. Namun kualitas tanah bisa turun. Penurunan kualitas tanah disebut <b>degradasi tanah</b>. Apa penyebabnya dan bagaimana mencegahnya?</p>'
        . '<h3>☣️ 1. Pencemaran Tanah</h3><ul><li><b>Limbah pabrik</b> berisi zat berbahaya bagi mikroba. Suhunya yang tinggi, serta sifat asam atau basanya, membuat tanah tidak bisa dihuni mikroba.</li><li><b>Limbah pertambangan</b> berupa banjir lumpur dan buangan logam menghambat pertumbuhan mikroorganisme tanah.</li><li><b>Pestisida</b> membunuh mikroba tanah.</li><li><b>Detergen</b>: air bekas cucian yang pekat berbusa menutup pori-pori tanah sehingga pertukaran udara dan air terhambat. Bahan kimianya meracuni mikroba dan mengubah pH tanah.</li><li><b>Membakar sampah</b> di lokasi yang sama mengubah suhu tanah sehingga tidak optimal bagi mikroflora dan fauna tanah.</li></ul>'
        . '<h3>🌊 2. Erosi Tanah</h3><p>Lapisan tanah atas paling banyak mengandung nutrisi. Saat banjir, angin kencang, badai, atau hujan deras, lapisan ini terkikis dan terbawa, sehingga materi organik dan zat hara hilang dan tanah tidak lagi subur untuk pertanian. Tanah yang terbawa dapat mengendap di muara dan mendangkalkan sungai, danau, waduk, atau laut.</p>'
        . '<p>Erosi juga dapat merusak habitat dan menurunkan keanekaragaman hayati. Contohnya, erosi dari lahan pertanian dapat memicu <b>ledakan populasi alga</b> di perairan. Oksigen terlarut turun, air keruh dan berbau, ikan dan tumbuhan air mati, rantai makanan terganggu.</p>'
        . '<p>Penyebab erosi akibat <b>aktivitas manusia</b>: peternakan di lokasi yang sama terus-menerus, penggunaan pestisida berlebihan, pertambangan, penebangan hutan, serta pembangunan jalan dan jembatan.</p>'
        . '<h3>🌡️ 3. Tanah dan Perubahan Iklim</h3><p>Erosi menurunkan kesuburan sehingga tanaman berkurang. Padahal tanaman menyerap <b>karbon dioksida</b>, gas rumah kaca penyebab perubahan iklim. Hutan hujan tropis dan padang rumput yang diubah menjadi permukiman, pertanian, dan pertambangan memperparah keadaan. Menurut laporan IPCC 2019, tanpa konservasi, erosi tanah terjadi 100 kali lebih cepat daripada pembentukan tanah, dan kenaikan suhu global membuat potensi erosi makin besar.</p>'
        . '<h3>🛡️ 4. Konservasi Tanah</h3><p><b>Konservasi tanah</b> adalah usaha melindungi tanah dari kerusakan akibat erosi dan pencemaran, untuk menjaga <b>kesuburan, produktivitas, dan fungsi ekologis</b> tanah. Dengan konservasi, laju erosi menjadi lebih rendah dan tanah tetap menjadi sumber daya yang berkelanjutan. Caranya:</p>'
        . '<ul><li><b>Menanam tumbuhan</b> dan menghindari penebangan pohon. Bila tanah tidak bisa ditanami, permukaannya dapat ditutup batu kerikil untuk mengurangi erosi oleh angin.</li><li><b>Menanam jenis tanaman berbeda secara bergantian</b>, karena tiap tanaman menyerap unsur hara yang berbeda. Tanaman yang sudah dipanen dibiarkan layu agar diurai mikroba menjadi unsur hara baru.</li><li><b>Menghindari air berlebih</b> saat mengolah tanah agar lapisan kaya hara tidak terkikis.</li><li><b>Tidak menebang tanaman di tebing</b>, karena tebing gundul mudah erosi dan bisa longsor. Tanah yang terbawa akan mendangkalkan sungai, danau, atau laut.</li><li><b>Terasering</b>: lereng digali bertingkat untuk menampung air lebih efektif dan memperlambat aliran permukaan sehingga air meresap. Unsur hara yang terbawa air tetap tertahan di tingkat bawahnya. Cara ini biasa dipakai untuk menanam padi, dan hasilnya bisa menjadi wisata, misalnya di Tegalalang, Bali.</li></ul>'
        . $coba('Buat alat peraga erosi dari botol bekas (Aktivitas 7.11): satu botol hanya tanah, satu tanah dengan sedikit rumput serta daun dan ranting kering, satu tanah dengan tanaman. Tuang air dalam jumlah sama, lalu amati air yang tertampung. Tanah mana yang paling sedikit tererosi?')
        . '<h3>🤝 Tugas Kita Bersama</h3><p>Konservasi tanah harus melibatkan semua pihak: masyarakat, pemerintah, dan sektor swasta. Sebagai siswa, kamu bisa membuat karya kreatif untuk mengajak orang di sekitarmu menjaga tanah, misalnya poster, video, lagu, komik, atau podcast.</p>',
        [
          ['Penurunan kualitas tanah disebut ...', 'Degradasi tanah', 'Infiltrasi', 'Fotosintesis', 'Evaporasi'],
          ['Detergen pekat membahayakan tanah karena ...', 'Busanya menutup pori-pori dan meracuni mikroba', 'Menyuburkan tanah', 'Menambah mikroba', 'Menurunkan suhu'],
          ['Lapisan tanah yang paling kaya nutrisi dan terbawa saat erosi adalah ...', 'Lapisan tanah atas', 'Batuan induk', 'Bedrock', 'Lapisan paling dalam'],
          ['Tanah setebal 2,5 cm terbentuk dalam waktu sekitar ...', '500 tahun', '5 hari', '1 bulan', '1 tahun'],
          ['Erosi dari lahan pertanian dapat memicu ledakan ...', 'Alga', 'Mikroba tanah', 'Cacing tanah', 'Pohon'],
          ['Gas rumah kaca yang diserap tumbuhan adalah ...', 'Karbon dioksida', 'Nitrogen', 'Oksigen', 'Helium'],
          ['Konservasi tanah adalah usaha ...', 'Melindungi tanah dari erosi dan pencemaran', 'Merusak tanah', 'Menambang tanah', 'Membuang limbah'],
          ['Metode lereng bertingkat untuk menanam padi disebut ...', 'Terasering', 'Hidroponik', 'Infiltrasi', 'Pedologi'],
          ['Tebing sebaiknya ditanami tumbuhan agar tidak terjadi ...', 'Longsor', 'Hujan', 'Embun', 'Pasang surut'],
          ['Menanam jenis tanaman berbeda secara bergantian bertujuan ...', 'Menjaga unsur hara tanah', 'Menghabiskan unsur hara', 'Mengeringkan tanah', 'Menambah sampah'],
        ]
      ],

      // ================= BAB 6 (LAHAN BASAH) =================
      [
        6,
        '🌊',
        'Pengertian Lahan Basah: Rawa dan Sungai',
        '<p>Pernahkah kamu melihat tempat yang tanahnya basah dan tergenang air, tetapi banyak tumbuhan dan hewan hidup di sana? Tempat seperti itu disebut lahan basah. Di bab ini kita mengenal pengertian lahan basah, lalu dua contohnya yang paling dekat dengan kita: <b>rawa</b> dan <b>sungai</b>.</p>'
        . '<h3>🌊 Pengertian Lahan Basah</h3><p>Lahan basah adalah <b>wilayah daratan yang selalu atau secara berkala digenangi air</b>, baik air tawar, air payau, maupun air asin. Tanahnya lembap atau tergenang air, sehingga menjadi tempat hidup berbagai jenis tumbuhan dan hewan.</p>'
        . '<ul><li><b>Selalu</b> digenangi air: airnya ada sepanjang waktu.</li><li><b>Berkala</b> digenangi air: airnya ada pada waktu-waktu tertentu saja.</li><li><b>Air tawar</b>: airnya tidak asin. <b>Air payau</b>: campuran air tawar dan air laut. <b>Air asin</b>: air laut.</li></ul>'
        . '<h3>📍 Contoh Lahan Basah di Indonesia</h3><p>Contoh yang sering ditemukan adalah <b>rawa, sungai, danau, hutan gambut, dan hutan mangrove</b>.</p>'
        . '<h3>🐸 Rawa</h3><p>Rawa adalah wilayah yang <b>tergenang air</b> dan biasanya ditumbuhi <b>tanaman air</b>. Rawa menjadi tempat hidup ikan, katak, dan hewan lainnya. Karena tanahnya jenuh air, hanya tumbuhan yang cocok dengan kondisi basah yang bisa tumbuh di sana. Di beberapa daerah, rawa dimanfaatkan masyarakat untuk pertanian dan perikanan.</p>'
        . '<h3>🏞️ Sungai</h3><p>Sungai juga termasuk lingkungan lahan basah karena memiliki <b>aliran air alami</b> yang menjadi tempat hidup berbagai organisme. Bedanya dengan rawa, air sungai mengalir, sedangkan air rawa cenderung menggenang. Sungai dimanfaatkan manusia untuk kegiatan seperti transportasi dan perikanan.</p>'
        . '<h3>🔍 Ciri-Ciri Lahan Basah</h3><ul><li>Tanah sering atau selalu tergenang air.</li><li>Tingkat kelembapan tinggi.</li><li>Ditumbuhi tanaman yang mampu hidup di tempat basah.</li><li>Menjadi habitat ikan, burung, katak, dan serangga.</li><li>Keanekaragaman hayati cukup tinggi.</li></ul>'
        . '<h3>🌿 Kaitannya dengan Tanah</h3><p>Di Bab 3 kita mengenal <b>tanah gambut</b>: lunak, berwarna gelap, banyak materi organik tetapi unsur haranya sedikit, dan dapat menahan air dalam waktu lama bahkan saat musim panas. Tanah gambut banyak ditemukan di lahan basah, misalnya hutan gambut, yang tanahnya terbentuk dari tumpukan sisa tumbuhan yang membusuk dalam waktu lama.</p>'
        . '<h3>🧒 Menjaga Rawa dan Sungai</h3><p>Rawa dan sungai bisa rusak oleh aktivitas manusia, misalnya membuang sampah ke sungai sehingga air tercemar. Seperti tanah, lahan basah juga perlu dijaga. Salah satu cara sederhananya adalah <b>tidak membuang sampah ke sungai atau rawa</b>.</p>'
        . '<div class="bg-yellow-100 border-l-8 border-yellow-400 rounded-xl p-3 my-3">💡 <b>Tahukah kamu?</b> Lahan basah seperti rawa dan sungai menjadi rumah bagi banyak jenis makhluk hidup, sehingga keanekaragaman hayatinya cukup tinggi.</div>',
        [
          ['Lahan basah adalah wilayah daratan yang ...', 'Selalu atau berkala digenangi air', 'Selalu kering', 'Berada di puncak gunung', 'Tidak pernah terkena air'],
          ['Air di lahan basah dapat berupa ...', 'Air tawar, payau, atau asin', 'Hanya air es', 'Hanya air hujan', 'Hanya air mineral'],
          ['Rawa adalah wilayah yang ...', 'Tergenang air dan ditumbuhi tanaman air', 'Selalu kering', 'Berbatu keras', 'Tanpa makhluk hidup'],
          ['Hewan yang hidup di rawa antara lain ...', 'Ikan dan katak', 'Unta', 'Beruang kutub', 'Kanguru'],
          ['Sungai termasuk lahan basah karena memiliki ...', 'Aliran air alami', 'Tanah gersang', 'Pasir kering', 'Batu besar saja'],
          ['Contoh lahan basah di Indonesia adalah ...', 'Rawa, sungai, danau, hutan gambut, dan mangrove', 'Gurun dan padang pasir', 'Gunung es dan salju', 'Gua dan tebing'],
          ['Salah satu ciri lahan basah adalah ...', 'Tanah sering atau selalu tergenang air', 'Tidak ada makhluk hidup', 'Kelembapan sangat rendah', 'Selalu kering'],
          ['Cara sederhana menjaga rawa dan sungai adalah ...', 'Tidak membuang sampah ke sungai atau rawa', 'Membuang sampah ke sungai', 'Membakar rawa', 'Menimbun sungai'],
        ]
      ],
    ];

    foreach ($data as [$bab, $emoji, $judul, $isi, $soal]) {
      $m = Materi::create(compact('bab', 'emoji', 'judul', 'isi'));
      foreach ($soal as [$t, $benar, $x, $y, $z]) {
        $o = [$benar, $x, $y, $z];
        shuffle($o);
        $m->soals()->create(['tanya' => $t, 'a' => $o[0], 'b' => $o[1], 'c' => $o[2], 'd' => $o[3], 'benar' => array_search($benar, $o)]);
      }
    }
  }
}