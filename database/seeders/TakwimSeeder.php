<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Takwim;

class TakwimSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['bil'=>'1','tarikh'=>'15-18 JANUARI 2025 (4 HARI)','promosi'=>'TRAVEX @2025, PERSADA JOHOR INTERNATIONAL CONVENTION CENTER','anjuran'=>'MOTAC'],
            ['bil'=>'2','tarikh'=>'16 JANUARI - 15 FEBRUARI 2025 (31 HARI)','promosi'=>'KARNIVAL CASHLESS MAYANG MALL','anjuran'=>'AFFIN BANK BERHAD (AFFINMY)'],
            ['bil'=>'3','tarikh'=>'21 JANUARI 2025 (1 HARI)','promosi'=>'PROGRAM KEMPEN INI KRAF MALAYSIA TAHUN 2025, JABATAN AUDIT NEGARA PUTRAJAYA','anjuran'=>'IBU PEJABAT KRAFTANGAN MALAYSIA'],
            ['bil'=>'4','tarikh'=>'22 JANUARI 2025 (1 HARI)','promosi'=>'JERAYAWARA KEMPEN "INI KRAF MALAYSIA", LEMBAGA KEMAJUAN TERENGGANU TENGAH (KETENGAH)','anjuran'=>'KRAFTANGAN MALAYSIA CAWANGAN TERENGGANU'],
            ['bil'=>'5','tarikh'=>'22-23 JANUARI 2025 (2 HARI)','promosi'=>'JUALAN USAHAWAN SEMPENA JUALAN RAHMAH (KETENGAH)','anjuran'=>'LEMBAGA KEMAJUAN TERENGGANU TENGAH (KETENGAH)'],
            ['bil'=>'6','tarikh'=>'22-26 JANUARI 2025 (5 HARI)','promosi'=>'PERKAMPUNGAN BUDAYA SELANGOR, DATARAN KEMERDEKAAN SHAH ALAM','anjuran'=>'UPEN SELANGOR'],
            ['bil'=>'7','tarikh'=>'29 JANUARI - 2 FEBRUARI 2025 (5 HARI)','promosi'=>'JOM SINGGAH PASAR PAYANG 2.0','anjuran'=>'PAYANG WALK'],
            ['bil'=>'8','tarikh'=>'28 JANUARI - 6 FEBRUARI 2025 (10 HARI)','promosi'=>'PAMERAN NOVEL KE KANVAS','anjuran'=>'PERSATUAN PELUKIS TERENGGANU (PeTer)'],
            ['bil'=>'9','tarikh'=>'30 JANUARI - 1 FEBRUARI 2025 (3 HARI)','promosi'=>'MATTA FAIR TERENGGANU, PAYA BUNGA SQUARE, KUALA TERENGGANU','anjuran'=>'MATTA TERENGGANU'],
            ['bil'=>'10','tarikh'=>'FEBRUARI 2025','promosi'=>'KARNIVAL BEAUTIFUL KEMAMAN, KEMAMAN ARENA SQUARE','anjuran'=>'PEJABAT DAERAH KEMAMAN'],
            ['bil'=>'11','tarikh'=>'FEBRUARI 2025','promosi'=>'SEMARAK SENI BUDAYA HULU TERENGGANU, DATARAN KUALA BERANG','anjuran'=>'PEJABAT DAERAH HULU TERENGGANU'],
            ['bil'=>'12','tarikh'=>'FEBRUARI 2025','promosi'=>'HIMPUNAN ANAK SENI & KEBUDAYAAN, KOTA PUTERA BESUT','anjuran'=>'PEJABAT DAERAH BESUT'],
            ['bil'=>'13','tarikh'=>'14-16 FEBRUARI 2025 (3 HARI)','promosi'=>'PESTA ANGIN TIMUR, ARAU PERLIS','anjuran'=>'MOTAC'],
            ['bil'=>'14','tarikh'=>'13-16 MAC 2025 (4 HARI)','promosi'=>'PELITA RAYA TERENGGANU','anjuran'=>'JABATAN PELANCONGAN NEGERI TERENGGANU (JPNT)'],
            ['bil'=>'15','tarikh'=>'2-4 MAC 2025 (3 HARI)','promosi'=>'JERAYAWARA KEMPEN "INI KRAF MALAYSIA", UTC KOTA BHARU, KELANTAN','anjuran'=>'KRAFTANGAN MALAYSIA CAWANGAN KELANTAN'],
            ['bil'=>'16','tarikh'=>'APRIL 2025','promosi'=>'PERTANDINGAN WAU NAIK/TEGAK, KAMPUNG MOK CHILI','anjuran'=>'JABATAN PELANCONGAN NEGERI TERENGGANU (JPNT)'],
            ['bil'=>'17','tarikh'=>'7-10 APRIL 2025 (4 HARI)','promosi'=>'MESYUARAT ASEAN (TREK KEWANGAN)','anjuran'=>'KEMENTERIAN KEWANGAN'],
            ['bil'=>'18','tarikh'=>'13 APRIL - 13 OKTOBER 2025 (6 BULAN)','promosi'=>'PROGRAM EKSPO DUNIA 2025, OSAKA JEPUN','anjuran'=>'MITI'],
            ['bil'=>'19','tarikh'=>'21 APRIL 2025 (1 HARI)','promosi'=>'JERAYAWARA KEMPEN "INI KRAF MALAYSIA", RAIA HOTEL KUALA TERENGGANU','anjuran'=>'KRAFTANGAN MALAYSIA CAWANGAN TERENGGANU'],
            ['bil'=>'20','tarikh'=>'1-3 MEI 2025 (3 HARI)','promosi'=>'MATTA FAIR TERENGGANU, PAYA BUNGA SQUARE, KUALA TERENGGANU','anjuran'=>'MATTA TERENGGANU'],
            ['bil'=>'21','tarikh'=>'21-24 MEI 2025 (4 HARI)','promosi'=>'PESTA WAU ANTARABANGSA KELANTAN, PANTAI IRAMA BACHOK','anjuran'=>'TIC KELANTAN'],
            ['bil'=>'22','tarikh'=>'24 MEI 2025 (1 HARI)','promosi'=>'FESTIVAL KESENIAN DAN RAKYAT KETEREH, DEWAN & KOMPLEKS SUKAN SAAD BIN ABI WAQQAS','anjuran'=>'MDKPI'],
            ['bil'=>'23','tarikh'=>'25 MEI 2025 (1 HARI)','promosi'=>'JERAYAWARA KEMPEN "INI KRAF MALAYSIA", PENJARA MARANG','anjuran'=>'KRAFTANGAN MALAYSIA CAWANGAN TERENGGANU'],
            ['bil'=>'24','tarikh'=>'17-18 MEI 2025 (2 HARI)','promosi'=>'PENDANG DRAGON BOAT REGATTA 2025, PENDANG LAKE RESORT','anjuran'=>'YAYASAN SULTANAH BAHIYAH KEDAH'],
            ['bil'=>'25','tarikh'=>'22 MEI - 3 JUN 2025 (13 HARI)','promosi'=>'FESTIVAL KRAF PANTAI TIMUR, EAST COAST MALL, KUANTAN','anjuran'=>'KRAFTANGAN MALAYSIA CAWANGAN PAHANG'],
            ['bil'=>'26','tarikh'=>'24-27 MEI 2025 (4 HARI)','promosi'=>'SIDANG KEMUNCAK ASEAN KE-46, PUSAT KONVENSYEN KUALA LUMPUR','anjuran'=>'KEMENTERIAN LUAR NEGERI'],
            ['bil'=>'27','tarikh'=>'27-29 MEI 2025 (3 HARI)','promosi'=>'KAMPUNG KEDAH (LENSA SENI DAN BUDAYA), UKIR MALL, ALOR SETAR','anjuran'=>'PKNK'],
            ['bil'=>'28','tarikh'=>'28 MEI - 1 JUN 2025 (5 HARI)','promosi'=>'KARNIVAL KOMPLEKS KRAF, KOMPLEKS KRAF LANGKAWI','anjuran'=>'KOMPLEKS KRAF LANGKAWI'],
            ['bil'=>'29','tarikh'=>'JUN 2025','promosi'=>'FESTIVAL KOPI KEMAMAN, PANTAI PENUNJUK KIJAL','anjuran'=>'PEJABAT DAERAH KEMAMAN'],
            ['bil'=>'30','tarikh'=>'13-15 JUN 2025 (3 HARI)','promosi'=>'KEDAH INTERNATIONAL RC POWERBOAT RACE 2025, PENDANG LAKE RESORT','anjuran'=>'KEDAH TOURISM'],
            ['bil'=>'31','tarikh'=>'20-22 JUN 2025 (3 HARI)','promosi'=>'PERTANDINGAN MENGENAL BURUNG ANTARABANGSA','anjuran'=>'TOURISM PAHANG'],
            ['bil'=>'32','tarikh'=>'21-29 JUN 2025 (8 HARI)','promosi'=>'ROMPIN FEST','anjuran'=>'MAJLIS DAERAH ROMPIN'],
            ['bil'=>'33','tarikh'=>'23-24 JUN 2025 (1 HARI)','promosi'=>'EAST COAST ENERGY FORUM 2025','anjuran'=>'JABATAN PELANCONGAN NEGERI TERENGGANU (JPNT)'],
            ['bil'=>'34','tarikh'=>'24-25 JUN 2025 (2 HARI)','promosi'=>'HARI PENYU SEDUNIA, PUSAT SAINS KUALA TERENGGANU','anjuran'=>'PSKT'],
        ];

        foreach ($rows as $row) {
            Takwim::updateOrCreate(
                ['bil' => $row['bil'], 'tarikh' => $row['tarikh']],
                ['promosi' => $row['promosi'], 'anjuran' => $row['anjuran']]
            );
        }
    }
}
