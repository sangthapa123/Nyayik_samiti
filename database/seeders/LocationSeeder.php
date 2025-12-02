<?php

namespace Database\Seeders;

use App\Models\LocationDistrict;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pradesh =['','1 No. Province','Madhesh Province','Bagmati Province','Gandaki Province','Karnali Province','Pradesh 6','7 No. Province',];
        $pradeshNepali =['','१ नं प्रदेश','मधेश प्रदेश','बाग्मति प्रदेश','गण्डकी प्रदेश','लुम्बिनी प्रदेश','कर्णाली प्रदेश','७ नं प्रदेश',];
        $all_districts = [
            [
                "id" => 1,
                "name" => "Bhojpur",
                "province_id" => "1"
            ],
            [
                "id" => 2,
                "name" => "Dhankuta",
                "province_id" => "1"
            ],
            [
                "id" => 3,
                "name" => "Ilam",
                "province_id" => "1"
            ],
            [
                "id" => 4,
                "name" => "Jhapa",
                "province_id" => "1"
            ],
            [
                "id" => 5,
                "name" => "Khotang",
                "province_id" => "1"
            ],
            [
                "id" => 6,
                "name" => "Morang",
                "province_id" => "1"
            ],
            [
                "id" => 7,
                "name" => "Okhaldhunga",
                "province_id" => "1"
            ],
            [
                "id" => 8,
                "name" => "Panchthar",
                "province_id" => "1"
            ],
            [
                "id" => 9,
                "name" => "Sankhuwasabha",
                "province_id" => "1"
            ],
            [
                "id" => 10,
                "name" => "Solukhumbu",
                "province_id" => "1"
            ],
            [
                "id" => 11,
                "name" => "Sunsari",
                "province_id" => "1"
            ],
            [
                "id" => 12,
                "name" => "Taplejung",
                "province_id" => "1"
            ],
            [
                "id" => 13,
                "name" => "Terhathum",
                "province_id" => "1"
            ],
            [
                "id" => 14,
                "name" => "Udayapur",
                "province_id" => "1"
            ],
            [
                "id" => 15,
                "name" => "Bara",
                "province_id" => "2"
            ],
            [
                "id" => 16,
                "name" => "Dhanusha",
                "province_id" => "2"
            ],
            [
                "id" => 17,
                "name" => "Mahottari",
                "province_id" => "2"
            ],
            [
                "id" => 18,
                "name" => "Parsa",
                "province_id" => "2"
            ],
            [
                "id" => 19,
                "name" => "Rautahat",
                "province_id" => "2"
            ],
            [
                "id" => 20,
                "name" => "Saptari",
                "province_id" => "2"
            ],
            [
                "id" => 21,
                "name" => "Sarlahi",
                "province_id" => "2"
            ],
            [
                "id" => 22,
                "name" => "Siraha",
                "province_id" => "2"
            ],
            [
                "id" => 23,
                "name" => "Bhaktapur",
                "province_id" => "3"
            ],
            [
                "id" => 24,
                "name" => "Chitwan",
                "province_id" => "3"
            ],
            [
                "id" => 25,
                "name" => "Dhading",
                "province_id" => "3"
            ],
            [
                "id" => 26,
                "name" => "Dolakha",
                "province_id" => "3"
            ],
            [
                "id" => 27,
                "name" => "Kathmandu",
                "province_id" => "3"
            ],
            [
                "id" => 28,
                "name" => "Kavrepalanchok",
                "province_id" => "3"
            ],
            [
                "id" => 29,
                "name" => "Lalitpur",
                "province_id" => "3"
            ],
            [
                "id" => 30,
                "name" => "Makwanpur",
                "province_id" => "3"
            ],
            [
                "id" => 31,
                "name" => "Nuwakot",
                "province_id" => "3"
            ],
            [
                "id" => 32,
                "name" => "Ramechhap",
                "province_id" => "3"
            ],
            [
                "id" => 33,
                "name" => "Rasuwa",
                "province_id" => "3"
            ],
            [
                "id" => 34,
                "name" => "Sindhuli",
                "province_id" => "3"
            ],
            [
                "id" => 35,
                "name" => "Sindhupalchok",
                "province_id" => "3"
            ],
            [
                "id" => 36,
                "name" => "Baglung",
                "province_id" => "4"
            ],
            [
                "id" => 37,
                "name" => "Gorkha",
                "province_id" => "4"
            ],
            [
                "id" => 38,
                "name" => "Kaski",
                "province_id" => "4"
            ],
            [
                "id" => 39,
                "name" => "Lamjung",
                "province_id" => "4"
            ],
            [
                "id" => 40,
                "name" => "Manang",
                "province_id" => "4"
            ],
            [
                "id" => 41,
                "name" => "Mustang",
                "province_id" => "4"
            ],
            [
                "id" => 42,
                "name" => "Myagdi",
                "province_id" => "4"
            ],
            [
                "id" => 43,
                "name" => "Nawalpur",
                "province_id" => "4"
            ],
            [
                "id" => 44,
                "name" => "Parbat",
                "province_id" => "4"
            ],
            [
                "id" => 45,
                "name" => "Syangja",
                "province_id" => "4"
            ],
            [
                "id" => 46,
                "name" => "Tanahun",
                "province_id" => "4"
            ],
            [
                "id" => 47,
                "name" => "Arghakhanchi",
                "province_id" => "5"
            ],
            [
                "id" => 48,
                "name" => "Banke",
                "province_id" => "5"
            ],
            [
                "id" => 49,
                "name" => "Bardiya",
                "province_id" => "5"
            ],
            [
                "id" => 50,
                "name" => "Dang",
                "province_id" => "5"
            ],
            [
                "id" => 51,
                "name" => "EasternRukum",
                "province_id" => "5"
            ],
            [
                "id" => 52,
                "name" => "Gulmi",
                "province_id" => "5"
            ],
            [
                "id" => 53,
                "name" => "Kapilvastu",
                "province_id" => "5"
            ],
            [
                "id" => 54,
                "name" => "Parasi",
                "province_id" => "5"
            ],
            [
                "id" => 55,
                "name" => "Palpa",
                "province_id" => "5"
            ],
            [
                "id" => 56,
                "name" => "Pyuthan",
                "province_id" => "5"
            ],
            [
                "id" => 57,
                "name" => "Rolpa",
                "province_id" => "5"
            ],
            [
                "id" => 58,
                "name" => "Rupandehi",
                "province_id" => "5"
            ],
            [
                "id" => 59,
                "name" => "Dailekh",
                "province_id" => "6"
            ],
            [
                "id" => 60,
                "name" => "Dolpa",
                "province_id" => "6"
            ],
            [
                "id" => 61,
                "name" => "Humla",
                "province_id" => "6"
            ],
            [
                "id" => 62,
                "name" => "Jajarkot",
                "province_id" => "6"
            ],
            [
                "id" => 63,
                "name" => "Jumla",
                "province_id" => "6"
            ],
            [
                "id" => 64,
                "name" => "Kalikot",
                "province_id" => "6"
            ],
            [
                "id" => 65,
                "name" => "Mugu",
                "province_id" => "6"
            ],
            [
                "id" => 66,
                "name" => "Salyan",
                "province_id" => "6"
            ],
            [
                "id" => 67,
                "name" => "Surkhet",
                "province_id" => "6"
            ],
            [
                "id" => 68,
                "name" => "WesternRukum",
                "province_id" => "6"
            ],
            [
                "id" => 69,
                "name" => "Achham",
                "province_id" => "7"
            ],
            [
                "id" => 70,
                "name" => "Baitadi",
                "province_id" => "7"
            ],
            [
                "id" => 71,
                "name" => "Bajhang",
                "province_id" => "7"
            ],
            [
                "id" => 72,
                "name" => "Bajura",
                "province_id" => "7"
            ],
            [
                "id" => 73,
                "name" => "Dadeldhura",
                "province_id" => "7"
            ],
            [
                "id" => 74,
                "name" => "Darchula",
                "province_id" => "7"
            ],
            [
                "id" => 75,
                "name" => "Doti",
                "province_id" => "7"
            ],
            [
                "id" => 76,
                "name" => "Kailali",
                "province_id" => "7"
            ],
            [
                "id" => 77,
                "name" => "Kanchanpur",
                "province_id" => "7"
            ]
        ];
        $all_districts_nepali = [
            [
                "id" => 1,
                "name" => "भोजपुर",
                "province_id" => "1"
            ],
            [
                "id" => 2,
                "name" => "धनकुटा",
                "province_id" => "1"
            ],
            [
                "id" => 3,
                "name" => "ईलाम",
                "province_id" => "1"
            ],
            [
                "id" => 4,
                "name" => "झापा",
                "province_id" => "1"
            ],
            [
                "id" => 5,
                "name" => "खोटाङ",
                "province_id" => "1"
            ],
            [
                "id" => 6,
                "name" => "मोरंग",
                "province_id" => "1"
            ],
            [
                "id" => 7,
                "name" => "ओखलढुंगा",
                "province_id" => "1"
            ],
            [
                "id" => 8,
                "name" => "पाँचथर",
                "province_id" => "1"
            ],
            [
                "id" => 9,
                "name" => "संखुवासभा",
                "province_id" => "1"
            ],
            [
                "id" => 10,
                "name" => "सोलुखुम्बु",
                "province_id" => "1"
            ],
            [
                "id" => 11,
                "name" => "सुनसरी",
                "province_id" => "1"
            ],
            [
                "id" => 12,
                "name" => " ताप्लेजुङ ",
                "province_id" => "1"
            ],
            [
                "id" => 13,
                "name" => "तेहथुम",
                "province_id" => "1"
            ],
            [
                "id" => 14,
                "name" => "उदयपुर",
                "province_id" => "1"
            ],
            [
                "id" => 15,
                "name" => "वारा",
                "province_id" => "2"
            ],
            [
                "id" => 16,
                "name" => "धनुषा ",
                "province_id" => "2"
            ],
            [
                "id" => 17,
                "name" => "महोत्तरी",
                "province_id" => "2"
            ],
            [
                "id" => 18,
                "name" => "पर्सा",
                "province_id" => "2"
            ],
            [
                "id" => 19,
                "name" => "रौतहट",
                "province_id" => "2"
            ],
            [
                "id" => 20,
                "name" => "सप्तरी",
                "province_id" => "2"
            ],
            [
                "id" => 21,
                "name" => "सर्लाही",
                "province_id" => "2"
            ],
            [
                "id" => 22,
                "name" => "सिराहा",
                "province_id" => "2"
            ],
            [
                "id" => 23,
                "name" => "भक्तपुर",
                "province_id" => "3"
            ],
            [
                "id" => 24,
                "name" => "चितवन",
                "province_id" => "3"
            ],
            [
                "id" => 25,
                "name" => "धादिङ",
                "province_id" => "3"
            ],
            [
                "id" => 26,
                "name" => "दोलखा",
                "province_id" => "3"
            ],
            [
                "id" => 27,
                "name" => " काठमाडौं",
                "province_id" => "3"
            ],
            [
                "id" => 28,
                "name" => "काभ्रेपलाञ्चोक",
                "province_id" => "3"
            ],
            [
                "id" => 29,
                "name" => "ललितपुर",
                "province_id" => "3"
            ],
            [
                "id" => 30,
                "name" => "मकवानपुर ",
                "province_id" => "3"
            ],
            [
                "id" => 31,
                "name" => "नुवाकोट",
                "province_id" => "3"
            ],
            [
                "id" => 32,
                "name" => "रामेछाप",
                "province_id" => "3"
            ],
            [
                "id" => 33,
                "name" => " रसुवा ",
                "province_id" => "3"
            ],
            [
                "id" => 34,
                "name" => " सिन्धुली",
                "province_id" => "3"
            ],
            [
                "id" => 35,
                "name" => " सिन्धुपाल्चोक",
                "province_id" => "3"
            ],
            [
                "id" => 36,
                "name" => "बागलुङ",
                "province_id" => "4"
            ],
            [
                "id" => 37,
                "name" => "गोरखा",
                "province_id" => "4"
            ],
            [
                "id" => 38,
                "name" => "कास्की",
                "province_id" => "4"
            ],
            [
                "id" => 39,
                "name" => "लमजुङ",
                "province_id" => "4"
            ],
            [
                "id" => 40,
                "name" => "मनाङ ",
                "province_id" => "4"
            ],
            [
                "id" => 41,
                "name" => " मुस्ताङ ",
                "province_id" => "4"
            ],
            [
                "id" => 42,
                "name" => "म्याग्दी",
                "province_id" => "4"
            ],
            [
                "id" => 43,
                "name" => "नवलपुर",
                "province_id" => "4"
            ],
            [
                "id" => 44,
                "name" => " पर्वत",
                "province_id" => "4"
            ],
            [
                "id" => 45,
                "name" => "स्याङ्जा",
                "province_id" => "4"
            ],
            [
                "id" => 46,
                "name" => "तनहुँ",
                "province_id" => "4"
            ],
            [
                "id" => 47,
                "name" => " अर्घाखाँची",
                "province_id" => "5"
            ],
            [
                "id" => 48,
                "name" => "बाँके ",
                "province_id" => "5"
            ],
            [
                "id" => 49,
                "name" => " बर्दिया",
                "province_id" => "5"
            ],
            [
                "id" => 50,
                "name" => "दाङ",
                "province_id" => "5"
            ],
            [
                "id" => 51,
                "name" => "पूर्वी रुकुम",
                "province_id" => "5"
            ],
            [
                "id" => 52,
                "name" => "गुल्मी ",
                "province_id" => "5"
            ],
            [
                "id" => 53,
                "name" => "कपिलवस्तु",
                "province_id" => "5"
            ],
            [
                "id" => 54,
                "name" => "परासी ",
                "province_id" => "5"
            ],
            [
                "id" => 55,
                "name" => "पाल्पा ",
                "province_id" => "5"
            ],
            [
                "id" => 56,
                "name" => "प्यूठान",
                "province_id" => "5"
            ],
            [
                "id" => 57,
                "name" => "रोल्पा",
                "province_id" => "5"
            ],
            [
                "id" => 58,
                "name" => "रुपन्देही",
                "province_id" => "5"
            ],
            [
                "id" => 59,
                "name" => "दैलेख",
                "province_id" => "6"
            ],
            [
                "id" => 60,
                "name" => "डोल्पा",
                "province_id" => "6"
            ],
            [
                "id" => 61,
                "name" => "हुम्ला ",
                "province_id" => "6"
            ],
            [
                "id" => 62,
                "name" => "जाजरकोट",
                "province_id" => "6"
            ],
            [
                "id" => 63,
                "name" => "जुम्ला",
                "province_id" => "6"
            ],
            [
                "id" => 64,
                "name" => "कालिकोट",
                "province_id" => "6"
            ],
            [
                "id" => 65,
                "name" => "मुगु ",
                "province_id" => "6"
            ],
            [
                "id" => 66,
                "name" => "सल्यान",
                "province_id" => "6"
            ],
            [
                "id" => 67,
                "name" => "सुर्खेत ",
                "province_id" => "6"
            ],
            [
                "id" => 68,
                "name" => "पश्चिमी रुकुम",
                "province_id" => "6"
            ],
            [
                "id" => 69,
                "name" => "अछाम",
                "province_id" => "7"
            ],
            [
                "id" => 70,
                "name" => "बैतडी",
                "province_id" => "7"
            ],
            [
                "id" => 71,
                "name" => "बझाङ",
                "province_id" => "7"
            ],
            [
                "id" => 72,
                "name" => "बाजुरा",
                "province_id" => "7"
            ],
            [
                "id" => 73,
                "name" => " डडेलधुरा",
                "province_id" => "7"
            ],
            [
                "id" => 74,
                "name" => "दार्चुला",
                "province_id" => "7"
            ],
            [
                "id" => 75,
                "name" => " डोटी",
                "province_id" => "7"
            ],
            [
                "id" => 76,
                "name" => " कैलाली",
                "province_id" => "7"
            ],
            [
                "id" => 77,
                "name" => " कञ्चनपुर",
                "province_id" => "7"
            ]
        ];

        $localBodies = [
            'Achham' => [
                "Bannigadi Jayagad Rural Municipality",
                "Chaurpati Rural Municipality",
                "Dhakari Rural Municipality",
                "Kamalbazar Municipality",
                "Mangalsen Municipality",
                "Mellekh Rural Municipality",
                "Panchadeval Binayak Municipality",
                "Ramaroshan Rural Municipality",
                "Sanphebagar Municipality",
                "Turmakhand Rural Municipality"
            ],
            'Arghakhanchi'=> [
                "Bhumikasthan Municipality",
                "Chhatradev Rural Municipality",
                "Malarani Rural Municipality",
                "Paadini Rural Municipality",
                "Sandhikharka Municipality",
                "Sitganga Municipality"
            ],
            'Baglung'=> [
                "Badigaadh Rural Municipality",
                "Baglung Municipality",
                "Bareng Rural Municipality",
                "Dhorpatan Rural Municipality",
                "Galkot Municipality",
                "Jaimini Municipality",
                "Kathekhola Rural Municipality",
                "Nishikhola Rural Municipality",
                "Taman Khola Rural Municipality",
                "Tarakhola Rural Municipality"
            ],
            'Baitadi'=> [
                "Dasharath Chand Municipality",
                "Dilasaini Rural Municipality",
                "Dogada Kedar Rural Municipality",
                "Melauni Municipality",
                "Pancheshwor Rural Municipality",
                "Patan Municipality",
                "Purchaudi Municipality",
                "Shivanath Rural Municipality",
                "Sigash Rural Municipality",
                "Surnaya Rural Municipality"
            ],
            'Bajhang'=> [
                "Bitthadachir Minicipality",
                "Bungal Municipality",
                "Chabbish Pathivara Rural Municipality",
                "Durgathali Rural Municipality",
                "Jayaprithivi Municipality",
                "Kaada Rural Municipality",
                "Kedarsyuu Rural Municipality",
                "Khaptad Channa Rural Municipality",
                "Masta Rural Municipality",
                "Surma Rural Municipality",
                "Talkot Rural Municipality",
                "Thalara Rural Municipality"
            ],
            'Bajura'=> [
                "Badimalika Municipality",
                "Budiganga Municipality",
                "Budinanda Municipality",
                "Chededaha Rural Municipality",
                "Gaumul Rural Municipality",
                "Himali Rural Municipality",
                "Pandavgufa Rural Municipality",
                "Swami Kartik Rural Municipality",
                "Triveni Municipality"
            ],
            'Banke'=> [
                "Bajainath Rural Municipality",
                "Daduwa Rural Municipality",
                "Janaki Rural Municipality",
                "Khajura Rural Municipality",
                "Kohalpur Municipality",
                "Narainapur Rural Municipality",
                "Nepalgunj Sub Metropolitan City",
                "Rapti Sonari Rural Municipality"
            ],
            'Bara'=> [
                "Aadarshkotwal Rural Municipality",
                "Baragadhi Rural Municipality",
                "Bishrampur Rural Municipality",
                "Devtal Rural Municipality",
                "Fota Rural Municipality",
                "Jitpur-Simara Sub-Metropolitan City",
                "Kalaiya Sub-Metropolitan City",
                "Karaiyamai Rural Municipality",
                "Kolhawi Municipality",
                "Mahagadimai Municipality",
                "Nijgadh Municipality",
                "Pachraita Municipality",
                "Parwanipur Rural Municipality",
                "Prasauni Rural Municipality",
                "Simraungadh Municipality",
                "Suwarna Rural Municipality"
            ],
            'Bardiya'=> [
                "Baashgadhi Municipality",
                "Badaiya Tal Rural Municipality",
                "Bharabardiya Municipality",
                "Geruwa Rural Municipality",
                "Gulariya Municipality",
                "Madhuwan Municipality",
                "Rajapur Municipality",
                "Thakurbaba Municipality"
            ],
            'Bhaktapur'=> [
                "Bhaktapur Municipality",
                "Changunarayan Municipality",
                "Madhyapur Thimi Municipality",
                "Suryabinayak Municipality"
            ],
            'Bhojpur'=> [
                "Aamchwok Rural Municipality",
                "Arun Rural Municipality",
                "Bhojpur Municipality",
                "Hatuwagadhi Rural Municipality",
                "Pauwadhungma Rural Municipality",
                "Ramprasad Rai Rural Municipality",
                "Sadananda Municipality",
                "Salpasillicho Rural Municipality",
                "Tyamke-Maiyunm Rural Municipality"
            ],
            'Chitwan'=> [
                "Bharatpur Metropolitan City",
                "Ichchhakamana Rural Municipality",
                "Kalika Municipality",
                "Khairahani Municipality",
                "Madi Municipality",
                "Rapti Municipality",
                "Ratnanagar Municipality"
            ],
            'Dadeldhura'=> [
                "Aalital Rural Municipality",
                "Ajayameru Rural Municipality",
                "Amargadhi Municipality",
                "Bhageshwor Rural Municipality",
                "Ganyapadhura Rural Municipality",
                "Navadurga Rural Municipality",
                "Parshuram Municipality"
            ],
            'Dailekh'=> [
                "Aathbis Municipality",
                "Bhagawatimai Rural Municipality",
                "Bhairabi Rural Municipality",
                "Chamunda Bindrasaini Municipality",
                "Dullu Municipality",
                "Dungeshwar Rural Municipality",
                "Gurans Rural Municipality",
                "Mahabu Rural Municipality",
                "Narayan Municipality",
                "Naumule Rural Municipality",
                "Thantikandh Rural Municipality"
            ],
            'Dang'=> [
                "Babai Rural Municipality",
                "Bangala CHuli Rural Municipality",
                "Dangisharan Rural Municipality",
                "Gadwa Rural Municipality",
                "Ghorahi Sub Metropolitan City",
                "Lamahi Metropolitan City",
                "Rajpur Rural Municipality",
                "Rapti Rural Municipality",
                "Shantinagar Rural Municipality",
                "Tulsipur Sub Metropolitan City"
            ],
            'Darchula'=> [
                "Api Himal Rural Municipality",
                "Byash Rural Municipality",
                "Duhuu Rural Municipality",
                "Lekam Rural Municipality",
                "Mahakali Municipality",
                "Malirjun Rural Municipality",
                "Marma Rural Municipality",
                "Naugadh Rural Municipality",
                "Sailyashikhar Municipality"
            ],
            'Dhading'=> [
                "Benighat-Rorang Rural Municipality",
                "Dhunibesi Municipality",
                "Gajuri Rural Municipality",
                "Galchi Rural Municipality",
                "Gangajamuna Rural Municipality",
                "Jwalamukhi Rural Municipality",
                "Khaniyabash Rural Municipality",
                "Netrawati Rural Municipality",
                "Nilkhantha Municipality",
                "Ruby Valley Rural Municipality",
                "Siddha Khola Rural Municipality",
                "Tharke Rural Municipality",
                "Tripura Sundari Rural Municipality"
            ],
            'Dhankuta'=> [
                "Chathar Jorpati Rural Municipality",
                "Chaubise Rural Municipality",
                "Dhankuta Municipality",
                "Khalsha Chhintang Sahidbhumi Rural Municipality",
                "Mahalakshmi Municipality",
                "Pakhribash Municipality",
                "Sangurigadhigadhi Rural Municipality"
            ],
            'Dhanusha'=> [
                "Aurahi Municipality",
                "Bateshwor Rural Municipality",
                "Bideha Municipality",
                "Chireshwornath Municipality",
                "Dhanauji Rural Municipality",
                "Dhanushadham Municipality",
                "Ganeshman-Charnath Municipality",
                "Hanshapur Municipality",
                "Janak Nandini Rural Municipality",
                "Janakpur Sub-Metropolitan City",
                "Kamala Municipality",
                "Lashminiya Rural Municipality",
                "Mithila Birahi Municipality",
                "Mithila Municipality",
                "Mukhiyapatti Musaharmiya Rural Municipality",
                "Nagarain Municipality",
                "Sahidnagar Municipality",
                "Sawaila Municipality"
            ],
            'Dolakha'=> [
                "Baiteshwor Rural Municipality",
                "Bhimeswor Municipality",
                "Bigu Rural Municipality",
                "Gaurishankar Rural Municipality",
                "Jiri Municipality",
                "Kalinchok Rural Municipality",
                "Melung Rural Municipality",
                "Sailung Rural Municipality",
                "Tamakoshi Rural Municipality"
            ],
            'Dolpa'=> [
                "Chharka Tangsong Rural Municipality",
                "Dolpo Buddha Rural Municipality",
                "Jagadulla Rural Municipality",
                "Kaike Rural Municipality",
                "Mudkechula Rural Municipality",
                "She Phoksundo Rural Municipality",
                "Thuli Bheri Municipality",
                "Tripurasundari Municipality"
            ],
            'Doti'=> [
                "Aadarsh Rural Municipality",
                "Badi Kedar Rural Municipality",
                "Bogatan Phudsil Rural Municipality",
                "Dipayal Silgadh Municipality",
                "Jorayl Rural Municipality",
                "K.I.Singh Rural Municipality",
                "Purvichauki Rural Municipality",
                "Sayal Rural Municipality",
                "Shikhar Municipality"
            ],
            'EasternRukum'=> [
                "Bhume Rural Municipality",
                "Putha Uttarganga Rural Municipality",
                "Sisne Rural Municipality"
            ],
            'Gorkha'=> [
                "Aarughat Rural Municipality",
                "Ajirkot Rural Municipality",
                "Bhimsne Thapa Rural Municipality",
                "Tsum Nubri Rural Municipality",
                "Dharche Rural Municipality",
                "Gandaki Rural Municipality",
                "Barpak Gorkha Municipality",
                "Palungtar Municipality",
                "Sahid Lakhan Rural Municipality",
                "Siranchwok Rural Municipality",
                "Sulikot Rural Municipality"
            ],
            'Gulmi'=> [
                "Chandrakot Rural Municipality",
                "Chhatrakot Rural Municipality",
                "Dhurkot Rural Municipality",
                "Gulmi Durbar Rural Municipality",
                "Ishma Municipality",
                "Kaligandaki Rural Municipality",
                "Madane Rural Municipality",
                "Malika Rural Municipality",
                "Musikot Municipality",
                "Resunga Municipality",
                "Ruru Kshetra Rural Municipality",
                "Satyawati Rural Municipality"
            ],
            'Humla'=> [
                "Adanchuli Rural Municipality",
                "Chankheli Rural Municipality",
                "Kharpunath Rural Municipality",
                "Namkha Rural Municipality",
                "Sarkegad Rural Municipality",
                "Simkot Rural Municipality",
                "Tajakot Rural Municipality"
            ],
            'Ilam'=> [
                "Chulachuli Rural Municipality",
                "Deumai Municipality",
                "Fakfothum Rural Municipality",
                "Ilam Municipality",
                "Mai Jogmai Rural Municipality",
                "Mai Municipality",
                "Mangseung Rural Municipality",
                "Rong Rural Municipality",
                "Sandakpur Rural Municipality",
                "Suryodaya Municipality"
            ],
            'Jajarkot'=> [
                "Barekot Rural Municipality",
                "Bheri Municipality",
                "Chhedagad Municipality",
                "Junichande Rural Municipality",
                "Kushe Rural Municipality",
                "Shivalaya Rural Municipality",
                "Tribeni Nalgad Municipality"
            ],
            'Jhapa'=> [
                "Arjundhara Municipality",
                "Barhadashi Rural Municipality",
                "Bhadrapur Municipality",
                "Birtamod Municipality",
                "Buddhashanti Rural Municipality",
                "Damak Municipality",
                "Gauradaha Municipality",
                "Gaurigunj Rural Municipality",
                "Haldibari Rural Municipality",
                "Jhapa Rural Municipality",
                "Kachankawal Rural Municipality",
                "Kamal Rural Municipality",
                "Kankai Municipality",
                "Mechinagar Municipality",
                "Shivasatakshi Municipality"
            ],
            'Jumla'=> [
                "Chandannath Municipality",
                "Guthichaur Rural Municipality",
                "Hima Rural Municipality",
                "Kankasundari Rural Municipality",
                "Patarasi Rural Municipality",
                "Sinja Rural Municipality",
                "Tatopani Rural Municipality",
                "Tila Rural Municipality"
            ],
            'Kailali'=> [
                "Bargagoriya Rural Municipality",
                "Bhajani Municipality",
                "Chure Rural Municipality",
                "Dhangadi Sub Metropolitan City",
                "Gauriganga Municipality",
                "Ghodaghodi Municipality",
                "Godavari Municipality",
                "Janaki Rural Municipality",
                "Joshipur Rural Municipality",
                "Kailari Rural Municipality",
                "Lamki Chuha Municipality",
                "Mohanyal Rural Municipality",
                "Tikapur Municipality"
            ],
            'Kalikot'=> [
                "Khandachakra Municipality",
                "Mahawai Rural Municipality",
                "Narharinath Rural Municipality",
                "Pachaljharana Rural Municipality",
                "Palata Rural Municipality",
                "Raskot Municipality",
                "Sanni Triveni Rural Municipality",
                "Shubha Kalika Rural Municipality",
                "Tilagufa Municipality"
            ],
            'Kanchanpur'=> [
                "Beldandi Rural Municipality",
                "Belauri Municipality",
                "Bhimdutta Municipality",
                "Krishnapur Municipality",
                "Laljhadi Rural Municipality",
                "Mahakali Municipality",
                "Punarwash Municipality",
                "Shuklaphata Municipality",
                "Vedkot Municipality"
            ],
            'Kapilvastu'=> [
                "Baadganga Municipality",
                "Bijayanagar Rural Municipality",
                "Buddhabhumi Municipality",
                "Kapilvastu Municipality",
                "Krishnanagar Municipality",
                "Maharajgunj Municipality",
                "Mayadevi Rural Municipality",
                "Shivaraj Municipality",
                "Suddhodhan Rural Municipality",
                "Yashodhara Rural Municipality"
            ],
            'Kaski'=> [
                "Annapurna Rural Municipality",
                "Macchapucchre Rural Municipality",
                "Madi Rural Municipality",
                "Pokhara Lekhnath Metropolitan City",
                "Rupa Rural Municipality"
            ],
            'Kathmandu'=> [
                "Budhanilkantha Municipality",
                "Chandragiri Municipality",
                "Dakshinkali Municipality",
                "Gokarneshwor Municipality",
                "Kageshwori-Manohara Municipality",
                "Kathmandu Metropolitan City",
                "Kirtipur Municipality",
                "Nagarjun Municipality",
                "Shankhapur Municipality",
                "Tarakeshwor Municipality",
                "Tokha Municipality"
            ],
            'Kavrepalanchok'=> [
                "Banepa Municipality",
                "Bethanchwok Rural Municipality",
                "Chaurideurali Rural Municipality",
                "Dhulikhel Municipality",
                "Khanikhola Rural Municipality",
                "Mahabharat Rural Municipality",
                "Mandandeupur Municipality",
                "Namobuddha Municipality",
                "Panauti Municipality",
                "Panchkhal Municipality",
                "Roshi Rural Municipality",
                "Temal Rural Municipality",
                "Vullu Rural Municipality"
            ],
            'Khotang'=> [
                "Aishelukharka Rural Municipality",
                "Brahapokhari Rural Municipality",
                "Diprung Rural Municipality",
                "Halesi-Tuwachung Municipality",
                "Jantedhunga Rural Municipality",
                "Khotehang Rural Municipality",
                "Kepilashgadhi Rural Municipality",
                "Rawabeshi Rural Municipality",
                "Diktel Rupakot-Majhuwagadhi Municipality",
                "Saakelaa Rural Municipality"
            ],
            'Lalitpur'=> [
                "Bagmati Rural Municipality",
                "Godavari Municipality",
                "Konjayoshom Rural Municipality",
                "Lalitpur Metropolitan City",
                "Mahalakshmi Municipality",
                "Mahankal Rural Municipality"
            ],
            'Lamjung'=> [
                "Besisahar Municipality",
                "Dordi Rural Municipality",
                "Dudhpokhari Rural Municipality",
                "Kwaholasothar Rural Municipality",
                "Madhya Nepal Municipality",
                "Marshyangdi Rural Municipality",
                "Rainash Municipality",
                "Sundarbazar Rural Municipality"
            ],
            'Mahottari'=> [
                "Aurahi Municipality",
                "Balawa Municipality",
                "Bardibash Municipality",
                "Bhagaha Municipality",
                "Ekdara Rural Municipality",
                "Gaushala Municipality",
                "Jaleshwor Municipality",
                "Loharpatti Municipality",
                "Mahottari Rural Municipality",
                "Manara Sishawa Municipality",
                "Matihani Municipality",
                "Pipara Rural Municipality",
                "Ramgopalpur Municipality",
                "Samshi Rural Municipality",
                "Sonama Rural Municipality"
            ],
            'Makwanpur'=> [
                "Bagmati Rural Municipality",
                "Bakaiya Rural Municipality",
                "Bhimfedi Rural Municipality",
                "Hetauda Sub-Metropolitan City",
                "Inadra Sarowar Rural Municipality",
                "Kailsh Rural Municipality",
                "Makwanpur Gadhi Rural Municipality",
                "Manhari Rural Municipality",
                "Rakshirang Rural Municipality",
                "Thaha Municipality"
            ],
            'Manang'=> [
                "Chame Rural Municipality",
                "Narpa Bhumi Rural Municipality",
                "Nasong Rural Municipality",
                "Manang Ngisyang Rural Municipality"
            ],
            'Morang'=> [
                "Belwari Municipality",
                "Biratnagar Metropolitan City",
                "Budiganga Rural Municipality",
                "Dhanpalthan Rural Municipality",
                "Gramthan Rural Municipality",
                "Jahada Rural Municipality",
                "Kanepohari Rural Municipality",
                "Katahari Rural Municipality",
                "Kerabari Rural Municipality",
                "Letang Municipality",
                "Miklajung Rural Municipality",
                "Pathari-Sanishchare Municipality",
                "Rangeli Municipality",
                "Ratuwamai Municipality",
                "Sundar Haraicha Municipality",
                "Sunwarshi Municipality",
                "Urlabari Municipality"
            ],
            'Mugu'=> [
                "Chhayanath Rara Municipality",
                "Khatyad Rural Municipality",
                "Mugum Karmarong Rural Municipality",
                "Soru Rural Municipality"
            ],
            'Mustang'=> [
                "Gharapjhong Rural Municipality",
                "Lo-Ghekar Damodarkunda Rural Municipality",
                "Lo Manthang Rural Municipality",
                "Thasang Rural Municipality",
                "Varagung Muktichhetra Rural Municipality"
            ],
            'Myagdi'=> [
                "Annapurna Rural Municipality",
                "Beni Municipality",
                "Dhawalagiri Rural Municipality",
                "Malika Rural Municipality",
                "Mangala Rural Municipality",
                "Raghuganga Rural Municipality"
            ],
            'Nawalpur'=> [
                "Binayi Tribeni Rural Municipality",
                "Bulingtar Rural Municipality",
                "Baudikali Rural Municipality",
                "Devachuli Municipality",
                "Gaindakot Municipality",
                "Hupsekot Rural Municipality",
                "Kawasoti Municipality",
                "Madhyabindu Municipality"
            ],
            'Nuwakot'=> [
                "Belkot Gadhi Municipality",
                "Bidur Municipality",
                "Gupeteshwor Rural Municipality",
                "Kakani Rural Municipality",
                "Kispang Rural Municipality",
                "Likhu Rural Municipality",
                "Meghang Rural Municipality",
                "Panchakanya Rural Municipality",
                "Shivapuri Rural Municipality",
                "Suryagadhi Rural Municipality",
                "Tadi Rural Municipality",
                "Tarakeshwor Rural Municipality"
            ],
            'Okhaldhunga'=> [
                "Champadevi Rural Municipality",
                "Chisankhugadhi Rural Municipality",
                "Khijidemba Rural Municipality",
                "Likhu Rural Municipality",
                "Mane Bhanjyang Rural Municipality",
                "Molung Rural Municipality",
                "Siddhicharan Municipality",
                "Sunkoshi Rural Municipality"
            ],
            'Palpa'=> [
                "Bagnashkali Rural Municipality",
                "Mathagadhi Rural Municipality",
                "Nishdi Rural Municipality",
                "Purwakhola Rural Municipality",
                "Rainadevi Chahara Rural Municipality",
                "Rambha Rural Municipality",
                "Rampur Municipality",
                "Ribdikot Rural Municipality",
                "Tansen Municipality",
                "Tinau Rural Municipality"
            ],
            'Panchthar'=> [
                "Falelung Rural Municipality",
                "Falgunanda Rural Municipality",
                "Fidim Municipality",
                "Hilihang Rural Municipality",
                "Kummayak Rural Municipality",
                "Miklajung Rural Municipality",
                "Tumbewa Rural Municipality",
                "yangwarak Rural Municipality"
            ],
            'Parasi'=> [
                "Bardghat Municipality",
                "Palhinandan Rural Municipality",
                "Pratappur Rural Municipality",
                "Ramgram Municipality",
                "Sarawal Rural Municipality",
                "Sunwal Municipality",
                "Susta Rural Municipality"
            ],
            'Parbat'=> [
                "Bihadi Rural Municipality",
                "Jaljala rural municipality",
                "Kusma Municipality",
                "Mahashila Rural Municipality",
                "Modi Rural Municipality",
                "Paiyun Rural Municipality",
                "Phalewas Municipality"
            ],
            'Parsa'=> [
                "Bahudarmai Municipality",
                "Bindabashini Rural Municipality",
                "Birgunj Metropolitan City",
                "Chipaharmai Rural Municipality",
                "Dhobini Rural Municipality",
                "Jagarnathpur Rural Municipality",
                "Jirabhawani Rural Municipality",
                "Kalikamai Rural Municipality",
                "Pakaha Mainapur Rural Municipality",
                "Parsha Gadhi Municipality",
                "Pokhariya Municipality",
                "Praterwa Sugauli Rural Municipality",
                "Sakhuwa Prasaini Rural Municipality",
                "Thori Rural Municipality"
            ],
            'Pyuthan'=> [
                "Airawati Rural Municipality",
                "Gaumukhi Rural Municipality",
                "Jhimruk Rural Municipality",
                "Mallarani Rural Municipality",
                "Mandawi Rural Municipality",
                "Nauwahini Rural Municipality",
                "Pyuthan Municipality",
                "Sarumarani Rural Municipality",
                "Sworgadwari Municipality"
            ],
            'Ramechhap'=> [
                "Doramba Rural Municipality",
                "Gokulganga Rural Municipality",
                "Khandadevi Rural Municipality",
                "Likhu Tamakoshi Rural Municipality",
                "Manthali Municipality",
                "Ramechhap Municipality",
                "Sunpati Rural Municipality",
                "Umakunda Rural Municipality"
            ],
            'Rasuwa'=> [
                "Gosaikunda Rural Municipality",
                "Kalika Rural Municipality",
                "Naukunda Rural Municipality",
                "Parwatikunda Rural Municipality",
                "Uttargaya Rural Municipality"
            ],
            'Rautahat'=> [
                "Baudhimai Municipality",
                "Brindrwan Municipality",
                "Chandrapur Municipality",
                "Devahi Gonahi Municipality",
                "Durgabhawani Rural Municipality",
                "Fatuwa Narayan Municipality",
                "Gadhimai Municipality",
                "Gujara Municipality",
                "Garuda Municipality",
                "Gaur Municipality",
                "Ishnath Municipality",
                "Katahariya Municipality",
                "Madhav Narayan Municipality",
                "Maulapur Minicipality",
                "Paroha Municipality",
                "Rajdevi Municipality",
                "Rajpur Municipality",
                "Yamunamai Rural Municipality"
            ],
            'Rolpa'=> [
                "Duikhola Rural Municipality",
                "Lungri Rural Municipality",
                "Maadi Rural Municipality",
                "Ropla Municipality",
                "Runtigadhi Rural Municipality",
                "Shuki Daha Rural Municipality",
                "Sunchahari Rural Municipality",
                "SurwadwatiRural Municipality",
                "Thawang Rural Municipality",
                "Triveni Rural Municipality"
            ],
            'Rupandehi'=> [
                "Butwal Sub-Metropolitan City",
                "Devdaha Municipality",
                "Gaidahawa Rural Municipality",
                "Kanchan Rural Municipality",
                "Kothiai Rural Municipality",
                "Lumbini Sanskritik Municiplaity",
                "Marchawari Rural Municipality",
                "Mayadevi Rural Municipality",
                "Omsatiya Rural Municipality",
                "Rohini Rural Municipality",
                "Sainamaina Municipality",
                "Samarimai Rural Municipality",
                "Siddarthanagar Municipality",
                "Siyari Rural Municipality",
                "Suddhodhan Rural Municipality",
                "Tilottama Municipality"
            ],
            'Salyan'=> [
                "Bagchaur Municipality",
                "Bangad Kupinde Municipality",
                "Chatreshwari Rural Municipality",
                "Darma Rural Municipality",
                "Kalimati Rural Municipality",
                "Kapurkot Rural Municipality",
                "Kumakhmalika Rural Municipality",
                "Shaarda Municipality",
                "Siddha Kumakh Rural Municipality",
                "Tribeni Rural Municipality"
            ],
            'Sankhuwasabha'=> [
                "Bhotkhola Rural Municipality",
                "Chainpur Municipality",
                "Chichila Rural Municipality",
                "Dharmadevi Municipality",
                "Khadwari Municipality",
                "Maadi Municipality",
                "Makalu Rural Municipality",
                "Panchkhapan Municipality",
                "Sabhaa Pokhari Rural Municipality",
                "Silichong Rural Municipality"
            ],
            'Saptari'=> [
                "Agnisain Krishnasawaran Rural Municipality",
                "Belhi-Chapena Rural Municipality",
                "Bishnupur Rural Municipality",
                "Bodewarsain Municipality",
                "Chinnamasta Rural Municipality",
                "Dakneshwori Municipality",
                "Hanumannagar Kankalini Municipality",
                "Kanchanrup Municipality",
                "Khadak Municipality",
                "Mahadeva Rural Municipality",
                "Rajbiraj Municipality",
                "Rupani Rural Municipality",
                "Sambhunath Municipality",
                "Saptakoshi Municipality",
                "Tilathi-Koiladi Rural Municipality",
                "Tirhut Rural Municipality",
            ],
            'Sarlahi'=> [
                "Bagmati Municipalty",
                "Balara Municipality",
                "Barahathawa Municipality",
                "Basbariya Rural Municipality",
                "Bishnu Rural Municipality",
                "Brahmapuri Rural Municipality",
                "Chakaraghatta Rural Municipality",
                "Chandranagar Rural Municipality",
                "Dhankaul Rural Municipality",
                "Godaita Municipality",
                "Haripur Municipality",
                "Haripurwa Municipality",
                "Hariwan Municipality",
                "Ishwarpur Municipality",
                "Kabilashi Municipality",
                "Kaudena Rural Municipality",
                "Lalbandhi Municipality",
                "Malangwa Municipality",
                "Parsa Rural Municipality",
                "Ramnagar Rural Municipality"
            ],
            'Sindhuli'=> [
                "Dudhauli Minicipality",
                "Fikkal Rural Municipality",
                "Ghyanglekh Rural Municipality",
                "Golanjor Rural Municipality",
                "Hariharpurgadhi Rural Municipality",
                "Kamalamai Municipality",
                "Maring Rural Municipality",
                "Sunkoshi Rural Municipality",
                "Teenpatan Rural Municipality"
            ],
            'Sindhupalchok'=> [
                "Barahbise Municipality",
                "Bhalephi Rural Municipality",
                "Bhotekoshi Rural Municipality",
                "Chautara-Sangachwok Gadhi Municipality",
                "Helambu Rural Municipality",
                "Indrawati Rural Municipality",
                "Jugal Rural Municipality",
                "Lisankhu Rural Municipality",
                "Melamchi Municipality",
                "Panchpokhari-Thangpaal Rural Municipality",
                "Sunkoshi Rural Municipality",
                "Tripura Sundari Rural Municipality",
            ],
            'Siraha'=> [
                "Arnama Rural Municipality",
                "Aurahi Rural Municipality",
                "Bariyarpatti Rural Municipality",
                "Bhagwanpur Rural Municipality",
                "Bishnupur Rural Municipality",
                "Dhangadhimai Municipality",
                "Golbajar Municipality",
                "Kalyanpur Municipality",
                "Karjanha Municipality",
                "Lahan Municipality",
                "Lakhsmipur Patari Rural Municipality",
                "Mirchaiya Municipality",
                "Naraha Rural Municipality",
                "Nawarajpur Rural Municipality",
                "Sakhuwanankarkatti Rural Municipality",
                "Siraha Municipality",
                "Sukhipur Municipality"
            ],
            'Solukhumbu'=> [
                "Dudh Kausika Rural Municipality",
                "Dudh Koshi Municipality",
                "Khumbu-Pasanglamu Rural Municipality",
                "Likhupike Rural Municipality",
                "Mahakulung Rural Municipality",
                "Necha Salyan Rural Municipality",
                "Solu-Dudhkunda Municipality",
                "Sotang Rural Municipality"
            ],
            'Sunsari'=> [
                "Barahakshetra Municipality",
                "Barju Rural Municipality",
                "Bhokraha Rural Municipality",
                "Devgunj Rural Municipality",
                "Dharan Sub-Metropolitan City",
                "Duhawi Municipality",
                "Gadhi Rural Municipality",
                "Harinagara Rural Municipality",
                "Inaruwa Municipality",
                "Itahari Sub-Metropolitan City",
                "Koshi Rural Municipality",
                "Ramdhuni Municipality"
            ],
            'Surkhet'=> [
                "Barahatal Rural Municipality",
                "Bheriganga Municipality",
                "Birendranagar Municipality",
                "Chaukune Rural Municipality",
                "Chingad Rural Municipality",
                "Gurbha Kot Municipality",
                "Lekbesi Municipality",
                "Panchapuri Municipality",
                "Simta Rural Municipality"
            ],
            'Syangja'=> [
                "Aandhikhola Rural Municipality",
                "Arjun Chaupari Rural Municipality",
                "Bheerkot Municipality",
                "Biruwa Rural Municipality",
                "Chapakot Municipality",
                "Galyang Municipality",
                "Harinas Rural Municipality",
                "Kaligandaki Rural Municipality",
                "Phedikhola Rural Municipality",
                "Putalibazar Municipality",
                "Waling Municipality"
            ],
            'Tanahun'=> [
                "Anbu Khaireni Rural Municipality",
                "Bandipur Rural Municipality",
                "Bhanu Municipality",
                "Bhimad Municipality",
                "Byas Municipality",
                "Devghat Rural Municipality",
                "Ghiring Rural Municipality",
                "Myagde Rural Municipality",
                "Rhishing Rural Municipality",
                "Shuklagandaki Municipality"
            ],
            'Taplejung'=> [
                "Aathrai-Triveni Rural Municipality",
                "Faktalung Rural Municipality",
                "Fungling Municipality",
                "Maiwakhola Rural Municipality",
                "Meringden Rural Municipality",
                "Mikwakhola Rural Municipality",
                "Sidingwa Rural Municipality",
                "Sirijangha Rural Municipality",
                "Yangwarak Rural Municipality"
            ],
            'Terhathum'=> [
                "Aathrai Rural Municipality",
                "Chathar Rural Municipality",
                "Fedap Rural Municipality",
                "Laligurans Municipality",
                "Menchhayamem Rural Municipality",
                "Myanglung Municipality"
            ],
            'Udayapur'=> [
                "Belaka Municipality",
                "Chaudandi Gadhi Municipality",
                "Katari Municipality",
                "Rauta Mai Rural Municipality",
                "Sunkoshi Rural Municipality",
                "Taapli Rural Municipality",
                "Triyuga Municipality",
                "Udayapurgadhi Rural Municipality"
            ],
            'WesternRukum'=> [
                "Aathbiskot Municipality",
                "Banphikot Rural Municipality",
                "Chaurjahari Municipality",
                "Musikot Municipality",
                "Sani Bheri Rural Municipality",
                "Tribeni Rural Municipality"
            ]];

        $localBodiesNepali = [
                'Achham' => [
                    "बान्नीगढी जयगढ गाउँपालिका",
                    "चौरपाटी गाउँपालिका",
                    "ढकारी गाउँपालिका",
                    "कमलबजार नगरपालिका",
                    "मंगलसेन नगरपालिका",
                    "मेल्लेख गाउँपालिका",
                    "पंचदेवल विनायक नगरपालिका ",
                    "रामारोशन गाउँपालिका",
                    "साँफेवगर नगरपालिका",
                    "तुर्माखाँद गाउँपालिका"
                ],
                'Arghakhanchi'=> [
                    "भुमिकास्थान नगरपालिका",
                    "छत्रदेव गाउँपालिका",
                    "मालारानी गाउँपालिका",
                    "पाणिनी गाउँपालिका ",
                    "सन्धिखर्क नगरपालिका",
                    "शितगंगा नगरपालिका "
                ],
                'Baglung'=> [
                    "वडिगाड गाउँपालिका",
                    "बाग्लुङ नगरपालिका",
                    "बरेङ गाउँपालिका",
                    "ढोरपाटन नगरपालिका",
                    "गल्कोट नगरपालिका ",
                    "जैमिनी नगरपालिका",
                    "काठेखोला गाउँपालिका",
                    "निसीखोला गाउँपालिका",
                    "तमानखोला गाउँपालिका",
                    "ताराखोला गाउँपालिका"
                ],
                'Baitadi'=> [
                    "दशरथचन्द नगरपालिका",
                    "डिलासैनी गाउँपालिका",
                    "दोगडाकेदार गाउँपालिका",
                    "मेलुङ गाउँपालिका",
                    "पञ्चेश्वर गाउँपालिका",
                    "पाटन नगरपालिका",
                    "पुर्चौडी नगरपालिका",
                    "शिवनाथ गाउँपालिका",
                    "सिगास गाउँपालिका",
                    "सुर्नया गाउँपालिका "
                ],
                'Bajhang'=> [
                    "बित्थडचिर नगरपालिका",
                    "बुङ्गल नगरपालिका",
                    "छबिसपाथिभेरा गाँउपालिका",
                    "दुर्गाथली गाँउपालिका",
                    "जयपृथ्वी नगरपालिका",
                    "काँडा गाउँपालिका",
                    "केदारस्यु गाँउपालिका",
                    "खप्तड छान्ना गाउँपालिका",
                    "मष्टा गाउँपालिका",
                    "सूर्मा गाउँपालिका",
                    "तलकोट गाँउपालिका",
                    "थलारा गाउँपालिका"
                ],
                'Bajura'=> [
                    "बढिमालिका नगरपालिका",
                    "बुढीगंगा नगरपालिका",
                    "बुढीनन्दा नगरपालिका ",
                    "छेडेदह गाउँपालिका",
                    "गौमूल गाउँपालिका",
                    "हिमाली गाउँपालिका",
                    "पाण्डव गुफा गाउँपालिका",
                    "स्वामीकार्तिक गाउँपालिका",
                    "त्रिवेणी नगरपालिका"
                ],
                'Banke'=> [
                    "बैजनाथ गाउँपालिका",
                    "डढुवा गाउँपालिका",
                    "जानकी गाउँपालिका",
                    "खजुरा गाउँपालिका",
                    "कोहलपुर नगरपालिका",
                    "नरैनापुर गाउँपालिका",
                    "नेपालगन्ज उप-महानगरपालिका",
                    "राप्ती सोनारी गाउँपालिका "
                ],
                'Bara'=> [
                    "आदर्श कोतवाल गाउँपालिका",
                    "बारागढी गाउँपालिका",
                    "विश्रामपुर गाउँपालिका",
                    "देवताल गाउँपालिका",
                    "फेटा गाउँपालिका",
                    "जितपुर उप-महानगरपालिका",
                    "कलैया उप-महानगरपालिका",
                    "करैयामाई गाउँपालिका",
                    "कोल्हवी नगरपालिका ",
                    "महागढीमाई नगरपालिका",
                    "निजगढ नगरपालिका",
                    "पचरौता नगरपालिका",
                    "परवानीपुर गाउँपालिका",
                    "प्रसौनी गाउँपालिका",
                    "सिम्रौनगढ नगरपालिका",
                    "सुवर्ण गाउँपालिका"
                ],
                'Bardiya'=> [
                    "बाँसगढी नगरपालिका",
                    "बढैयाताल गाउँपालिका",
                    "बारबर्दिया नगरपालिका",
                    "गेरुवा गाउँपालिका",
                    "गुलरिया नगरपालिका",
                    "मधुवन नगरपालिका",
                    "राजापुर नगरपालिका",
                    "ठाकुरबाबा नगरपालिका "
                ],
                'Bhaktapur'=> [
                    "भक्तपुर नगरपालिका",
                    "चाँगुनारायण नगरपालिका",
                    "मध्यपुर थिमि नगरपालिका",
                    "सूर्यविनायक नगरपालिका"
                ],
                'Bhojpur'=> [
                    "आमचोक गाउँपालिका",
                    "अरुण गाउँपालिका",
                    "भोजपुर नगरपालिका",
                    "हतुवागढी गाउँपालिका",
                    "पौवादुङमा गाउँपालिका",
                    "रामप्रसादराई गाउँपालिका",
                    "षडानन्द नगरपालिका ",
                    "साल्पासिलिछो गाउँपालिका",
                    "टेम्केमैयुङ गाउँपालिका"
                ],
                'Chitwan'=> [
                    "भरतपुर महानगरपालिका",
                    "इच्छाकामना गाउँपालिका",
                    "कालिका गाउँपालिका",
                    "खैरहनी नगरपालिका",
                    "माडी नगरपालिका",
                    "राप्ती नगरपालिका",
                    "रत्ननगर नगरपालिका"
                ],
                'Dadeldhura'=> [
                    "आलिताल गाँउपालिका ",
                    "अजयमेरु गाँउपालिका",
                    "अमरगढी नगरपालिका",
                    "भागेश्वोर गाउँपालिका",
                    "गन्यापधुरा गाउँपालिका ",
                    "नवदुर्गा गाउँपालिका",
                    "परशुराम नगरपालिका"
                ],
                'Dailekh'=> [
                    "आठबीस नगरपालिका ",
                    "भगवतीमाई गाउँपालिका",
                    "भैरवी गाउँपालिका",
                    "चामुण्डा बिन्द्रासैनी नगरपालिका",
                    "दुल्लू नगरपालिका",
                    "डुङ्गेश्वर गाउँपालिका",
                    "गुराँस गाउँपालिका",
                    "महाबु गाउँपालिका",
                    "नारायण नगरपालिका",
                    "नौमुले गाउँपालिका",
                    "ठाटीकाँध गाउँपालिका"
                ],
                'Dang'=> [
                    "बबई गाउँपालिका",
                    "बंगलाचुली गाउँपालिका",
                    "दंगीशरण गाउँपालिका",
                    "गढवा गाउँपालिका",
                    "घोराही उप-महानगरपालिका",
                    "लमही नगरपालिका",
                    "राजपुर गाउँपालिका",
                    "राप्ती गाउँपालिका",
                    "शान्तिनगर गाउँपालिका",
                    "तुल्सिपुर उप-महानगरपालिका"
                ],
                'Darchula'=> [
                    "अपिहिमाल गाउँपालिका ",
                    "व्यास गाउँपालिका",
                    "दुहुँ गाउँपालिका",
                    "लेकम गाउँपालिका ",
                    "महाकाली नगरपालिका",
                    "मालिकार्जुन गाउँपालिका",
                    "मार्मा गाउँपालिका",
                    "नौगाड गाउँपालिका",
                    "शैल्यशिखर नगरपालिका"
                ],
                'Dhading'=> [
                    "वेनीघाट रोराङ गाँउपालिका",
                    "धुनिवेशी नगरपालिका",
                    "धुनिवेशी नगरपालिका",
                    "गल्छी गाउँपालिका",
                    "गंगाजमुना गाउँपालिका",
                    "ज्वालामूखी गाउँपालिका",
                    "खनियाबास गाँउपालिका",
                    "नेत्रावती गाउपालिका",
                    "नीलकण्ठ नगरपालिका",
                    "रुवी भ्याली गाउँपालिका",
                    "सिद्धलेक गाउँपालिका",
                    "थाक्रे गाउँपालिका ",
                    "त्रिपुरासुन्दरी गाउँपालिका"
                ],
                'Dhankuta'=> [
                    "छथर जोरपाटी गाउँपालिका",
                    "चौविसे गाउँपालिका",
                    "धनकुटा नगरपालिका",
                    "खाल्सा छिन्ताङ सहीदभूमि गाउँपालिका",
                    "महालक्ष्मी नगरपालिका",
                    "पाख्रिबास नगरपालिका",
                    "साँगुरीगढी गाउँपालिका"
                ],
                'Dhanusha'=> [
                    "औरही नगरपालिका",
                    "बटेश्वर गाउँपालिका",
                    "विदेह नगरपालिका",
                    "क्षिरेश्वरनाथ नगरपालिका",
                    "धनौजी गाउँपालिका",
                    "धनुषाधाम नगरपालिका",
                    "गणेशमान चारनाथ नगरपालिका",
                    "हंसपुर नगरपालिका",
                    "जनकनन्दिनी गाउँपालिका",
                    "जनकपुरधाम उपमहानगरपालिका",
                    "कमला नगरपालिका",
                    "लक्ष्मीनिया गाउँपालिका",
                    "मिथिला बिहारी नगरपालिका",
                    "मिथिला नगरपालिका",
                    "मुखियापट्टी मुसहरनिया गाउँपालिका",
                    "नगराईन नगरपालिका",
                    "शहीदनगर नगरपालिका",
                    "सवैला नगरपालिका"
                ],
                'Dolakha'=> [
                    "वैतेश्वर गाउँपालिका",
                    "भिमेश्वर नगरपालिका",
                    "बिगु गाउँपालिका",
                    "गौरीशंकर गाउँपालिका ",
                    "जिरी नगरपालिका",
                    "कालिन्चोक गाँउपालिका",
                    "मेलुङ गाउँपालिका",
                    "शैलुङ गाउँपालिका",
                    "तामाकोशी गाउँपालिका",
                ],
                'Dolpa'=> [
                    "छार्का ताङसोङ गाउँपालिका",
                    "डोल्पो बुद्ध गाउँपालिका",
                    "जगदुल्ला गाउँपालिका",
                    "काईके गाउँपालिका",
                    "मुड्केचुला गाउँपालिका",
                    "शे फोक्सुण्डो गाउँपालिका",
                    "ठुली भेरी नगरपालिका",
                    "त्रिपुरासुन्दरी गाउँपालिका"
                ],
                'Doti'=> [
                    "आदर्श गाउँपालिका ",
                    "बड्डी केदार गाउँपालिका",
                    "बोगटान फुड्सिल गाउँपालिका",
                    "दिपायल सिलगढी नगरपालिका",
                    "जोरायल गाउँपालिका",
                    "के.आई.सिंह गाउँपालिका",
                    "पूर्वीचौकी गाउँपालिका",
                    "सायल गाउँपालिका",
                    "शिखर नगरपालिका"
                ],
                'EasternRukum'=> [
                    "भूमे गाउँपालिका",
                    "पुथा उत्तरगंगा गाउँपालिका",
                    "सिस्ने गाउँपालिका"
                ],
                'Gorkha'=> [
                    "आरूघाट गाउँपालिका",
                    "अजिरकोट गाँउपालिका",
                    "भिमसेनथापा गाउँपालिका",
                    "चुमनुव्री गाउँपालिका",
                    "धार्चे गाउँ कार्यपालिका",
                    "गण्डकी गाउँपालिका",
                    "गोरखा नगरपालिका",
                    "पालुङटार नगरपालिका",
                    "शहिद लखन गाउँपालिका",
                    "सिरानचोक गाउँपालिका",
                    "बारपाक सुलिकोट गाउँपालिका "
                ],
                'Gulmi'=> [
                    "चन्द्रकोट गाउँपालिका",
                    "छत्रकोट गाउँपालिका",
                    "धुर्कोट गाउँपालिका",
                    "गुल्मी दरबार गाउँपालिका",
                    "इस्मा गाउँपालिका",
                    "कालिगण्डकी गाउँपालिका",
                    "मदाने गाउँपालिका",
                    "मालिका गाउँपालिका",
                    "मुसिकोट नगरपालिका",
                    "रेसुङ्गा नगरपालिका",
                    "रुरुक्षेत्र गाउँपालिका",
                    "सत्यवती गाउँपालिका"
                ],
                'Humla'=> [
                    "अदानचुली गाउँपालिका",
                    "चंखेली गाउँपालिका",
                    "खार्पुनाथ गाउँपालिका",
                    "नाम्खा गाउँपालिका",
                    "सर्केगाड गाउँपालिका",
                    "सिमकोट गाउँपालिका",
                    "ताँजाकोट गाउँपालिका"
                ],
                'Ilam'=> [
                    "चुलाचुली गाउँपालिका",
                    "देउमाई नगरपालिका",
                    "फाकफोकथुम गाउँपालिका",
                    "इलाम नगरपालिका",
                    "माईजोगमाई गाउँपालिका",
                    "माई नगरपालिका",
                    "माङसेबुङ्ग गाउँपालिका",
                    "रोङ गाउँपालिका",
                    "सन्दकपुर गाउँपालिका",
                    "सूर्योदय नगरपालिका"
                ],
                'Jajarkot'=> [
                    "बारेकोट गाउँपालिका",
                    "भेरी नगरपालिका",
                    "छेडागाड नगरपालिका",
                    "जुनीचाँदे गाउँपालिका",
                    "कुसे गाउँपालिका",
                    "शिवालय गाउँपालिका",
                    "नलगाड नगरपालिका"
                ],
                'Jhapa'=> [
                    "अर्जुनधारा नगरपालिका",
                    "बाह्रदशी गाउँपालिका",
                    "भद्रपुर नगरपालिका",
                    "बिर्तामोड नगरपालिका",
                    "बुद्धशान्ति गाउँपालिका ",
                    "दमक नगरपालिका",
                    "गौरादह नगरपालिका",
                    "गौरीगंज गाउँपालिका",
                    "हल्दिबारी गाउँपालिका",
                    "झापा गाउँपालिका",
                    "कचनकवल गाउँपालिका",
                    "कमल गाउँपालिका",
                    "कनकाई नगरपालिका",
                    "मेचीनगर नगरपालिका",
                    "शिवसताक्षी नगरपालिका"
                ],
                'Jumla'=> [
                    "चन्दननाथ नगरपालिका",
                    "गुठिचौर गाउँपालिका",
                    "हिमा गाउँपालिका",
                    "कनकासुन्दरी गाउँपालिका",
                    "पातारासी गाउँपालिका",
                    "सिंजा गाउँपालिका",
                    "तातोपानी गाउँपालिका",
                    "तिला गाउँपालिका"
                ],
                'Kailali'=> [
                    "बर्दगोरिया गाउँपालिका",
                    "भजनी नगरपालिका",
                    "चुरे गाउँपालिका",
                    "धनगढी उप-महानगरपालिका",
                    "गौरीगङ्गा नगरपालिका",
                    "घोडाघोडी नगरपालिका",
                    "गोदावरी नगरपालिका",
                    "जानकी गाउँपालिका",
                    "जोशीपुर गाउँपालिका",
                    "कैलारी गाउँपालिका",
                    "लम्किचुहा नगरपालिका",
                    "मोहन्याल गाउँपालिका",
                    "टिकापुर नगरपालिका"
                ],
                'Kalikot'=> [
                    "खाँडाचक्र नगरपालिका",
                    "महावै गाउँपालिका",
                    "नरहरिनाथ गाउँपालिका",
                    "पचालझरना गाउँपालिका",
                    "पलाँता गाउँपालिका",
                    "रास्कोट नगरपालिका",
                    "सान्नी त्रिवेणी गाउँपालिका",
                    "शुभ कालिका गाउँपालिका",
                    "तिलागुफा नगरपालिका"
                ],
                'Kanchanpur'=> [
                    "बेलडाँडी गाउँपालिका ",
                    "बेलौरी नगरपालिका",
                    "भीमदत्त नगरपालिका",
                    "कृष्णपुर नगरपालिका",
                    "लालझाडी गाउँपालिका",
                    "महाकाली नगरपालिका",
                    "पुनर्वास नगरपालिका",
                    "शुक्लाफाँटा नगरपालिका",
                    "बेदकोट नगरपालिका"
                ],
                'Kapilvastu'=> [
                    "बाणगङ्गा नगरपालिका",
                    "विजयनगर गाउँपालिका",
                    "बुद्धभूमि नगरपालिका",
                    "कपिलवस्तु नगरपालिका",
                    "कृष्णनगर नगरपालिका",
                    "महाराजगंज नगरपालिका",
                    "मायादेवी गाउँपालिका",
                    "शिवराज नगरपालिका",
                    "शुद्धोधन गाउँपालिका ",
                    "यसोधरा गाउँपालिका"
                ],
                'Kaski'=> [
                    "अन्नपूर्ण गाउँपालिका",
                    "माछापुच्छ्रे गाउँपालिका",
                    "मादी गाउँपालिका",
                    "पोखरा महानगरपालिका",
                    "रूपा गाउँपालिका"
                ],
                'Kathmandu'=> [
                    "बूढानिलकण्ठ नगरपालिका",
                    "चन्द्रागिरि नगरपालिका",
                    "दक्षिणकाली नगरपालिका",
                    "गोकर्णेश्वर नगरपालिका",
                    "कागेश्वरी मनोहरा नगरपालिका",
                    "काठमाडौँ महानगरपालिका",
                    "कीर्तिपुर नगरपालिका",
                    "नागार्जुन नगरपालिका",
                    "शंखरापुर नगरपालिका",
                    "तारकेश्वर नगरपालिका",
                    "टोखा नगरपालिका"
                ],
                'Kavrepalanchok'=> [
                    "बनेपा नगरपालिका",
                    "बेथानचोक गाउँपालिका",
                    "चौंरीदेउराली गाउँपालिका",
                    "धुलिखेल नगरपालिका",
                    "खानीखोला गाँउपालिका",
                    "महाभारत गाउँपालिका",
                    "मण्डनदेउपुर नगरपालिका",
                    "नमोबुद्ध नगरपालिका",
                    "पनौती नगरपालिका",
                    "पाँचखाल नगरपालिका",
                    "रोशी गाँउपालिका",
                    "तेमाल गाउँपालिका",
                    "भुम्लु गाउँपालिका"
                ],
                'Khotang'=> [
                    "ऐसेलुखर्क गाउँपालिका",
                    "बराहपोखरी गाउँपालिका",
                    "दिप्रुङ चुइचुम्मा गाउँपालिका",
                    "हलेसी तुवाचुङ नगरपालिका",
                    "जन्तेढुङ्गा गाउँपालिका",
                    "खोटेहाङ गाउँपालिका",
                    "केपिलासगढी गाउँपालिका",
                    "रावा बेसी गाउँपालिका",
                    "दिक्तेल रुपाकोट मझुवागढी नगरपालिका",
                    "साकेला गाउँपालिका"
                ],
                'Lalitpur'=> [
                    "बागमती गाउँपालिका ",
                    "गोदावरी नगरपालिका",
                    "कोन्ज्योसोम गाउँपालिका",
                    "ललितपुर महानगरपालिका",
                    "महालक्ष्मी नगरपालिका",
                    "महाङ्काल गाउँपालिका"
                ],
                'Lamjung'=> [
                    "बेसीशहर नगरपालिका",
                    "दोर्दी गाउँपालिका",
                    "दूधपोखरी गाउँपालिका",
                    "क्व्होलासोथार गाउँपालिका",
                    "मध्यनेपाल नगरपालिका",
                    "मर्स्याङदी गाउँपालिका",
                    "राइनास नगरपालिका",
                    "सुन्दरबजार नगरपालिका"
                ],
                'Mahottari'=> [
                    "औरही नगरपालिका ",
                    "बलवा नगरपालिका",
                    "बर्दिवास नगरपालिका",
                    "भँगाहा नगरपालिका",
                    "एकडारा गाउँपालिका",
                    "गौशाला नगरपालिका ",
                    "जलेश्वर नगरपालिका",
                    "लोहरपट्टी नगरपालिका",
                    "महोत्तरी गाउँपालिका",
                    "मनरा शिसवा नगरपालिका",
                    "मटिहानी नगरपालिका",
                    "पिपरा गाउँपालिका",
                    "रामगोपालपुर नगरपालिका",
                    "साम्सी गाउँपालिका",
                    "सोनमा गाउपालिका"
                ],
                'Makwanpur'=> [
                    "बागमती गाउँपालिका",
                    // "Bailash Rural Municipality",
                    "बकैया गाउँपालिका",
                    "भीमफेदी गाउँपालिका",
                    "हेटौडा उपमहानगरपालिका",
                    "इन्द्रसरोवर गाउँपालिका",
                    "कैलाश गाउँपालिका",
                    "मकवानपुरगढी गाँउपालिका",
                    "मनहरी गाउँपालिका",
                    "राक्सिराङ्ग गाउँपालिका",
                    "थाहा नगरपालिका"
                ],
                'Manang'=> [
                    "चामे गाउँपालिका",
                    "नार्पा भूमि गाउँपालिका",
                    "नाशोङ गाउँपालिका",
                    "मनाङ ङिस्याङ गाउँपालिका"
                ],
                'Morang'=> [
                    "बेलबारी नगरपालिका",
                    "विराटनगर महानगरपालिका",
                    "बुढीगंगा गाउँपालिका,",
                    "धनपालथान गाउँपालिका",
                    "ग्रामथान गाउँपालिका",
                    "जहदा गाउँपालिका",
                    "कानेपोखरी गाउँपालिका",
                    "कटहरी गाउँपालिका",
                    "केराबारी गाउँपालिका",
                    "लेटाङ नगरपालिका ",
                    "मिक्लाजुङ गाउँपालिका",
                    "पथरी शनिश्चरे नगरपालिका",
                    "रंगेली नगरपालिका",
                    "रतुवामाई नगरपालिका",
                    "सुन्दरहरैँचा नगरपालिका",
                    "सुनवर्षी नगरपालिका",
                    "उर्लाबारी नगरपालिका"
                ],
                'Mugu'=> [
                    "छायाँनाथ रारा नगरपालिका",
                    "खत्याड गाउँपालिका",
                    "मुगूम कार्मारोङ गाउँपालिका",
                    "सोरु गाउँपालिका"
                ],
                'Mustang'=> [
                    "घरपझोङ गाउँपालिका",
                    "लो-घेकर दामोदरकुण्ड गाउँपालिका",
                    "लोमन्थाङ गाउँपालिका",
                    "थासाङ गाउँपालिका",
                    "वारागुङ मुक्तिक्षेत्र गाउँपालिका"
                ],
                'Myagdi'=> [
                    "अन्नपूर्ण गाउँपालिका",
                    "बेनी नगरपालिका",
                    "धवलागिरी गाउँपालिका",
                    "मालिका गाउँपालिका",
                    "मंगला गाउँपालिका",
                    "रघुगंगा गाउँपालिका"
                ],
                'Nawalpur'=> [
                    "विनयी-त्रिवेणी गाउँपालिका",
                    "बुलिङटार गाउँपालिका",
                    "बौदीकाली गाउँपालिका",
                    "देवचुली नगरपालिका",
                    "गैडाकोट नगरपालिका",
                    "हुप्सेकोट गाउँपालिका",
                    "कावासोती नगरपालिका",
                    "मध्यबिन्दु नगरपालिका"
                ],
                'Nuwakot'=> [
                    "बेलकोटगढी नगरपालिका",
                    "विदुर नगरपालिका",
                    "दुप्चेश्वर गाउँपालिका ",
                    "ककनी गाउँपालिका",
                    "किस्पाङ गाउँपालिका",
                    "लिखु गाउँपालिका",
                    "म्यागङ गाउँपालिका",
                    "पञ्चकन्या गाउँपालिका",
                    "शिवपुरी गाउँपालिका",
                    "सुर्यगढी गाउँपालिका",
                    "तादी गाउँपालिका",
                    "तारकेश्वर गाउँपालिका"
                ],
                'Okhaldhunga'=> [
                    "चम्पादेवी गाउँपालिका",
                    "चिशंखुगढी गाउँपालिका ",
                    "खिजिदेम्बा गाउँपालिका",
                    "लिखु गाउँपालिका",
                    "मानेभञ्ज्याङ गाउँपालिका",
                    "मोलुङ गाउँपालिका",
                    "सिद्धिचरण नगरपालिका",
                    "सुनकोशी गाउँपालिका"
                ],
                'Palpa'=> [
                    "बगनासकाली गाउँपालिका",
                    "माथागढी गाउँपालिका",
                    "निस्दी गाउँपालिका",
                    "पूर्वखोला गाउँपालिका",
                    "रैनादेवी छहरा गाउँपालिका",
                    "रम्भा गाउँपालिका",
                    "रामपुर नगरपालिका",
                    "रिब्दीकोट गाउँपालिका",
                    "तानसेन नगरपालिका",
                    "तिनाउ गाउँपालिका"
                ],
                'Panchthar'=> [
                    "फालेलुङ गाउँपालिका",
                    "फाल्गुनन्द गाउँपालिका",
                    "फिदिम नगरपालिका",
                    "हिलिहाङ गाउँपालिका",
                    "कुम्मायक गाउपालिका",
                    "मिक्लाजुङ गाउँपालिका",
                    "तुम्वेवा गाउँपालिका",
                    "याङवरक गाउँपालिका"
                ],
                'Parasi'=> [
                    "बर्दघाट नगरपालिका",
                    "पाल्हीनन्दन गाउँपालिका",
                    "प्रतापपुर गाउँपालिका",
                    "रामग्राम नगरपालिका",
                    "सरावल गाउँपालिका",
                    "सुनवल नगरपालिका",
                    "सुस्ता गाउँपालिका"
                ],
                'Parbat'=> [
                    "विहादी गाउँपालिका",
                    "जलजला गाउँपालिका",
                    "कुश्मा नगरपालिका",
                    "महाशिला गाउँपालिका",
                    "मोदी गाउँपालिका",
                    "पैयूँ गाउँपालिका",
                    "फलेवास नगरपालिका"
                ],
                'Parsa'=> [
                    "बहुदरमाई नगरपालिका",
                    "बिन्दबासिनी गाउँपालिका",
                    "वीरगंज महानगरपालिका",
                    "छिपहरमाई गाउँपालिका",
                    "धोबीनी गाउँपालिका",
                    "जगरनाथपुर गाउँपालिका ",
                    "जिराभवानी गाउँपालिका",
                    "कालिकामाई गाउँपालिका",
                    "पकहाँ मैनपुर गाउँपालिका",
                    "पर्सागढी नगरपालिका ",
                    "पोखरिया नगरपालिका",
                    "पटेर्वा सुगौली गाउँपालिका",
                    "सखुवा प्रसौनी गाउँपालिका",
                    "ठोरी गाउँपालिका"
                ],
                'Pyuthan'=> [
                    "ऐरावती गाउँपालिका",
                    "गौमुखी गाउँपालिका",
                    "झिमरुक गाउँपालिका",
                    "मल्लरानी गाउँपालिका",
                    "माण्डवी गाउँपालिका",
                    "नौबहिनी गाउँपालिका",
                    "प्यूठान नगरपालिका",
                    "सरुमारानी गाउँपालिका",
                    "स्वर्गद्वारी नगरपालिका"
                ],
                'Ramechhap'=> [
                    "दोरम्बा गाउँपालिका",
                    "गोकुलगंगा गाउँपालिका",
                    "खाँडादेवी गाउँपालिका",
                    "लिखु तामाकोशी गाउँपालिका",
                    "मन्थली नगरपालिका",
                    "रामेछाप नगरपालिका ",
                    "सुनापति गाउँपालिका",
                    "उमाकुण्ड गाउँपालिका"
                ],
                'Rasuwa'=> [
                    "गोसाईकुण्ड गाउँपालिका",
                    "कालिका गाउँपालिका",
                    "नौकुण्ड गाउँपालिका",
                    "पार्वती कुण्ड गाउँपालिका",
                    "उत्तरगया गाउँपालिका"
                ],
                'Rautahat'=> [
                    "बौधीमाई नगरपालिका",
                    "बृन्दावन नगरपालिका",
                    "चन्द्रपुर नगरपालिका",
                    "देवाही गोनाही नगरपालिका",
                    "दुर्गा भगवती गाउँपालिका ",
                    "फतुवा विजयपुर नगरपालिका",
                    "गढीमाई नगरपालिका",
                    "गुजरा नगरपालिका",
                    "गरुडा नगरपालिका",
                    "गौर नगरपालिका",
                    "ईशनाथ नगरपालिका",
                    "कटहरिया नगरपालिका",
                    "माधव नारायण नगरपालिका",
                    "मौलापुर नगरपालिका",
                    "परोहा नगरपालिका",
                    "राजदेवी नगरपालिका",
                    "राजपुर नगरपालिका",
                    "यमुनामाई गाउँपालिका"
                ],
                'Rolpa'=> [
                    "दुइखोला गाउँपालिका",
                    "लुङग्री गाउँपालिका",
                    "माडी गाउँपालिका",
                    "रोल्पा नगरपालिका",
                    "रुन्टीगढी गाउँपालिका",
                    "शुकीदह गाउँपालिका",
                    "सुनछहरी गाउँपालिका",
                    "सुवर्णवती गाउँपालिका",
                    "थबाङ गाउँपालिका",
                    "त्रिवेणी गाउँपालिका"
                ],
                'Rupandehi'=> [
                    "बुटवल उप-महानगरपालिका",
                    "देवदह नगरपालिका",
                    "गैडहवा गाउँपालिका",
                    "कञ्चन गाउँपालिका",
                    "कोटहीमाई गाउँपालिका ",
                    "लुम्बिनी साँस्कृतिक नगरपालिका",
                    "मर्चवारी गाउँपालिका",
                    "मायादेवी गाउँपालिका",
                    "ओमसतिया गाउँपालिका",
                    "रोहिणी गाउँपालिका",
                    "सैनामैना नगरपालिका",
                    "सम्मरीमाई गाउँपालिका",
                    "सिद्धार्थनगर नगरपालिका",
                    "सियारी गाउँपालिका ",
                    "शुद्धोधन गाउँपालिका",
                    "तिलोत्तमा नगरपालिका"
                ],
                'Salyan'=> [
                    "बागचौर नगरपालिका",
                    "बनगाड कुपिण्डे नगरपालिका",
                    "छत्रेश्‍वरी गाउँपालिका",
                    "दार्मा गाउँपालिका",
                    "कालिमाटी गाउँपालिका",
                    "कपुरकोट गाउँपालिका",
                    "कुमाख गाउँपालिका ",
                    "शारदा नगरपालिका",
                    "सिद्ध कुमाख गाउँपालिका",
                    "त्रिवेणी गाउँपालिका "
                ],
                'Sankhuwasabha'=> [
                    "भोटखोला गाउँपालिका",
                    "चैनपुर नगरपालिका",
                    " चिचिला गाउँपालिका",
                    "धर्मदेवी नगरपालिका",
                    "खाँदवारी नगरपालिका",
                    "मादी नगरपालिका",
                    "मकालु गाउँपालिका",
                    "पाँचखपन नगरपालिका",
                    "सभापोखरी गाउँपालिका",
                    "सिलीचोङ गाउँपालिका"
                ],
                'Saptari'=> [
                    "अग्निसाइर कृष्णासवरन गाउँपालिका",
                    "बेल्हीचपेना गाउँपालिका",
                    "बिष्णुपुर गाउँपालिका",
                    "बोदेबर्साइन नगरपालिका",
                    "छिन्नमस्ता गाउँपालिका",
                    "डाक्नेश्वरी नगरपालिका",
                    "हनुमाननगर कङ्‌कालिनी नगरपालिका",
                    "कञ्चनरुप नगरपालिका ",
                    "खडक नगरपालिका",
                    "महादेवा गाउँपालिका",
                    "राजविराज नगरपालिका",
                    "रुपनी गाउँपालिका",
                    "शम्भुनाथ नगरपालिका",
                    "सप्तकोशी नगरपालिका",
                    "तिलाठी कोईलाडी गाउँपालिका",
                    "तिरहुत गाउँपालिका",
                ],
                'Sarlahi'=> [
                    "बागमती नगरपालिका",
                    "बलारा नगरपालिका",
                    "बरहथवा नगरपालिका",
                    "बसबरीया गाउँपालिका",
                    "विष्णु गाउँपालिका",
                    "ब्रह्मपुरी गाउँपालिका",
                    "चक्रघट्टा गाउँपालिका",
                    "चन्द्रनगर गाउँपालिका",
                    "धनकौल गाउँपालिका",
                    "गोडैटा नगरपालिका",
                    "हरिपुर नगरपालिका",
                    "हरिपुर्वा नगरपालिका",
                    "हरिवन नगरपालिका",
                    "ईश्वरपुर नगरपालिका",
                    "कविलासी नगरपालिका",
                    "कौडेना गाउँपालिका",
                    "लालबन्दी नगरपालिका",
                    "मलंगवा नगरपालिका",
                    "पर्सा गाउँपालिका",
                    "रामनगर गाउँपालिका"
                ],
                'Sindhuli'=> [
                    "दुधौली नगरपालिका",
                    "फिक्कल गाउँपालिका",
                    "घ्याङलेख गाउँपालिका",
                    "गोलन्जोर गाउँपालिका",
                    "हरिहरपुरगढी गाउँपालिका",
                    "कमलामाई नगरपालिका",
                    "मरिण गाउँपालिका",
                    "मरिण गाउँपालिका",
                    "तीनपाटन गाउपालिका"
                ],
                'Sindhupalchok'=> [
                    "बाह्रविसे नगरपालिका",
                    "बलेफी गाउँपालिका",
                    "भोटकोशी गाउँपालिका",
                    "चौतारा साँगाचोकगढी नगरपालिका",
                    "हेलम्बु गाउँपालिका",
                    "ईन्द्रावती गाउँपालिका",
                    "जुगल गाउँपालिका",
                    "लिसंखु पाखर गाउँपालिका",
                    "मेलम्ची नगरपालिका",
                    "पाँचपोखरी थाङपाल गाउँपालिका",
                    "सुनकोशी गाउँपालिका",
                    "त्रिपुरासुन्दरी गाउँपालिका",
                ],
                'Siraha'=> [
                    "अर्नमा गाउँपालिका",
                    "औरही नगरपालिका ",
                    "बरियारपट्टी गाउँपालिका",
                    "भगवानपुर गाउँपालिका",
                    "बिष्णुपुर गाउँपालिका",
                    "धनगढीमाई नगरपालिका",
                    "गोलबजार नगरपालिका",
                    "कल्याणपुर नगरपालिका",
                    "कर्जन्हा नगरपालिका",
                    "लहान नगरपालिका",
                    "लक्ष्मीपुर पतारी गाउँपालिका",
                    "मिर्चैया नगरपालिका",
                    "नरहा गाउँपालिका",
                    "नवराजपुर गाउँपालिका",
                    "सखुवानन्कारकट्टी गाउँपालिका",
                    "सिरहा नगरपालिका",
                    "सुखीपुर नगरपालिका"
                ],
                'Solukhumbu'=> [
                    "दूधकौशिका गाउँपालिका",
                    "दुधकोसी गाउँपालिका",
                    "खुम्बु पासाङल्हामु गाउँपालिका",
                    "लिखु पिके गाउँपालिका",
                    "महाकुलुङ गाउँपालिका",
                    "नेचा सल्यान गाउँपालिका",
                    "सोलुदुधकुण्ड नगरपालिका",
                    "सोताङ गाउँपालिका"
                ],
                'Sunsari'=> [
                    "बराहक्षेत्र नगरपालिका",
                    "बर्जु गाउँपालिका",
                    "भोक्राहा गाउँपालिका",
                    "देवानगञ्ज गाउँपालिका",
                    "धरान उपमहानगरपालिका",
                    "दुहबी नगरपालिका",
                    "गढी गाउँपालिका",
                    "हरिनगर गाउँपालिका",
                    "इनरुवा नगरपालिका",
                    "इटहरी उप-महानगरपालिका",
                    "कोशी गाउँपालिका",
                    "रामधुनी नगरपालिका"
                ],
                'Surkhet'=> [
                    "बराहताल गाउँपालिका",
                    "भेरीगंगा नगरपालिका",
                    "वीरेन्द्रनगर नगरपालिका",
                    "चौकुने गाउँपालिका",
                    "चिङ्गाड गाउँपालिका",
                    "गुर्भाकोट नगरपालिका",
                    "लेकबेशी नगरपालिका",
                    "पञ्चपुरी नगरपालिका ",
                    "सिम्ता गाउँपालिका"
                ],
                'Syangja'=> [
                    "आँधिखोला गाउँपालिका",
                    "अर्जुनचौपारी गाउँपालिका",
                    "भीरकोट नगरपालिका",
                    "विरुवा गाउँपालिका",
                    "चापाकोट नगरपालिका",
                    "गल्याङ नगरपालिका",
                    "हरिनास गाउँपालिका",
                    "कालिगण्डकी गाउँपालिका",
                    "फेदीखोला गाउँपालिका",
                    "पुतलीबजार नगरपालिका",
                    "वालिङ नगरपालिका"
                ],
                'Tanahun'=> [
                    "आँबुखैरेनी गाउँपालिका",
                    "बन्दिपुर गाउँपालिका",
                    "भानु नगरपालिका",
                    "भिमाद नगरपालिका",
                    "व्यास नगरपालिका",
                    "देवघाट गाउँपालिका",
                    "घिरिङ गाउँपालिका",
                    "म्याग्दे गाउँपालिका",
                    "ऋषिङ्ग गाउँपालिका",
                    "शुक्लागण्डकी नगरपालिका"
                ],
                'Taplejung'=> [
                    "आठराई त्रिवेणी गाउँपालिका",
                    "फक्ताङलुङ गाउँपालिका",
                    "फुङलिङ नगरपालिका",
                    "मैवाखोला गाउँपालिका",
                    "मेरिङदेन गाउँपालिका",
                    "मिक्वाखोला गाउँपालिका",
                    "सिदिङ्वा गाउँपालिका",
                    "सिरीजङ्घा गाउँपालिका",
                    "याङवरक गाउँपालिका"
                ],
                'Terhathum'=> [
                    "आठराई गाउँपालिका",
                    "छथर गाउँपालिका",
                    "फेदाप गाउँपालिका",
                    "लालीगुराँस नगरपालिका ",
                    "मेन्छयायेम गाउँपालिका",
                    "म्याङलुङ नगरपालिका"
                ],
                'Udayapur'=> [
                    "वेलका नगरपालिका",
                    "चौदण्डीगढी नगरपालिका",
                    "कटारी नगरपालिका",
                    "रौतामाई गाउँपालिका",
                    "सुनकोशी गाउँपालिका",
                    "ताप्ली गाउँपालिका",
                    "त्रियुगा नगरपालिका",
                    "उदयपुरगढी गाउँपालिका"
                ],
                'WesternRukum'=> [
                    "आठबिसकोट नगरपालिका",
                    "बाँफिकोट गाउँपालिका",
                    "चौरजहारी नगरपालिका",
                    "मुसिकोट नगरपालिका",
                    "सानी भेरी गाउँपालिका",
                    "त्रिवेणी गाउँपालिका"
                ]];

            foreach ($pradesh as $key=>$pr){
            if($pr){
                $pradesh = LocationState::create([
                    'name' => $pr,
                    'name_np' => $pradeshNepali[$key],
                ]);
                foreach(array_filter($all_districts,function($dist) use($key) {return $dist['province_id']==$key;}) as $d_key => $district){
                    $district = LocationDistrict::create([
                        'state_id'=> $pradesh->id,
                        'name'=> $district['name'],
                        'name_np'=> $all_districts_nepali[$d_key]['name'],
                    ]);
                    foreach ($localBodies[$district['name']] as $local_key => $body){
                        LocationMunicipality::create([
                            'state_id' => $pradesh->id,
                            'district_id' => $district->id,
                            'name' => $body,
                            'name_np' => $localBodiesNepali[$district['name']][$local_key],
                        ]);
                    }
                }
            }
        }
    }
}
