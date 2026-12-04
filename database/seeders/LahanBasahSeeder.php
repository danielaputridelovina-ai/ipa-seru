<?php
namespace Database\Seeders;
use App\Models\Materi;
use Illuminate\Database\Seeder;
class LahanBasahSeeder extends Seeder
{
    public function run(): void
    {
        $box = fn($t) => '<div class="bg-yellow-100 border-l-8 border-yellow-400 rounded-xl p-3 my-3">💡 <b>Tahukah kamu?</b> ' . $t . '</div>';
        $isi = '<p>Pernahkah kamu melihat tempat yang tanahnya basah dan tergenang air, tetapi banyak tumbuhan dan hewan hidup di sana? Tempat seperti itu disebut lahan basah. Di bab ini kita mengenal pengertian lahan basah, lalu mengenal dua contohnya yang paling dekat dengan kita: <b>rawa</b> dan <b>sungai</b>.</p>'
            . '<h3>🌊 Pengertian Lahan Basah</h3><p>Lahan basah adalah <b>wilayah daratan yang selalu atau secara berkala digenangi air</b>, baik air tawar, air payau, maupun air asin. Tanahnya lembap atau tergenang air, sehingga menjadi tempat hidup berbagai jenis tumbuhan dan hewan.</p>'
            . '<ul><li><b>Selalu</b> digenangi air: airnya ada sepanjang waktu.</li><li><b>Berkala</b> digenangi air: airnya ada pada waktu-waktu tertentu saja.</li><li><b>Air tawar</b>: airnya tidak asin. <b>Air payau</b>: campuran air tawar dan air laut. <b>Air asin</b>: air laut.</li></ul>'
            . '<h3>📍 Contoh Lahan Basah di Indonesia</h3><p>Contoh yang sering ditemukan adalah <b>rawa, sungai, danau, hutan gambut, dan hutan mangrove</b>.</p>'
            . '<h3>🐸 Rawa</h3><p>Rawa adalah wilayah yang <b>tergenang air</b> dan biasanya ditumbuhi <b>tanaman air</b>. Rawa menjadi tempat hidup ikan, katak, dan hewan lainnya. Karena tanahnya jenuh air, hanya tumbuhan yang cocok dengan kondisi basah yang bisa tumbuh di sana. Di beberapa daerah, rawa dimanfaatkan masyarakat untuk pertanian dan perikanan.</p>'
            . '<h3>🏞️ Sungai</h3><p>Sungai juga termasuk lingkungan lahan basah karena memiliki <b>aliran air alami</b> yang menjadi tempat hidup berbagai organisme. Bedanya dengan rawa, air sungai mengalir, sedangkan air rawa cenderung menggenang. Sungai dimanfaatkan manusia untuk kegiatan seperti transportasi dan perikanan.</p>'
            . '<h3>🔍 Ciri-Ciri Lahan Basah</h3><ul><li>Tanah sering atau selalu tergenang air.</li><li>Tingkat kelembapan tinggi.</li><li>Ditumbuhi tanaman yang mampu hidup di tempat basah.</li><li>Menjadi habitat ikan, burung, katak, dan serangga.</li><li>Keanekaragaman hayati cukup tinggi.</li></ul>'
            . '<h3>🌿 Kaitannya dengan Tanah</h3><p>Di Bab 3 kita mengenal <b>tanah gambut</b>: lunak, berwarna gelap, banyak materi organik tetapi unsur haranya sedikit, dan dapat menahan air dalam waktu lama bahkan saat musim panas. Tanah gambut banyak ditemukan di lahan basah, misalnya hutan gambut, yang tanahnya terbentuk dari tumpukan sisa tumbuhan yang membusuk dalam waktu lama.</p>'
            . '<h3>🧒 Menjaga Rawa dan Sungai</h3><p>Rawa dan sungai bisa rusak oleh aktivitas manusia, misalnya membuang sampah ke sungai sehingga air tercemar. Seperti tanah, lahan basah juga perlu dijaga. Salah satu cara sederhananya adalah <b>tidak membuang sampah ke sungai atau rawa</b>.</p>'
            . $box('Lahan basah seperti rawa dan sungai menjadi rumah bagi banyak jenis makhluk hidup, sehingga keanekaragaman hayatinya cukup tinggi.');
        $soal = [
            ['Lahan basah adalah wilayah daratan yang ...', 'Selalu atau berkala digenangi air', 'Selalu kering', 'Berada di puncak gunung', 'Tidak pernah terkena air'],
            ['Air di lahan basah dapat berupa ...', 'Air tawar, payau, atau asin', 'Hanya air es', 'Hanya air hujan', 'Hanya air mineral'],
            ['Rawa adalah wilayah yang ...', 'Tergenang air dan ditumbuhi tanaman air', 'Selalu kering', 'Berbatu keras', 'Tanpa makhluk hidup'],
            ['Hewan yang hidup di rawa antara lain ...', 'Ikan dan katak', 'Unta', 'Beruang kutub', 'Kanguru'],
            ['Sungai termasuk lahan basah karena memiliki ...', 'Aliran air alami', 'Tanah gersang', 'Pasir kering', 'Batu besar saja'],
            ['Contoh lahan basah di Indonesia adalah ...', 'Rawa, sungai, danau, hutan gambut, dan mangrove', 'Gurun dan padang pasir', 'Gunung es dan salju', 'Gua dan tebing'],
            ['Salah satu ciri lahan basah adalah ...', 'Tanah sering atau selalu tergenang air', 'Tidak ada makhluk hidup', 'Kelembapan sangat rendah', 'Selalu kering'],
            ['Cara sederhana menjaga rawa dan sungai adalah ...', 'Tidak membuang sampah ke sungai atau rawa', 'Membuang sampah ke sungai', 'Membakar rawa', 'Menimbun sungai'],
        ];
        $m = Materi::updateOrCreate(['bab' => 6], ['emoji' => '🌊', 'judul' => 'Pengertian Lahan Basah: Rawa dan Sungai', 'isi' => $isi]);
        $m->soals()->delete();
        foreach ($soal as [$t, $benar, $x, $y, $z]) {
            $o = [$benar, $x, $y, $z];
            shuffle($o);
            $m->soals()->create(['tanya' => $t, 'a' => $o[0], 'b' => $o[1], 'c' => $o[2], 'd' => $o[3], 'benar' => array_search($benar, $o)]);
        }
    }
}