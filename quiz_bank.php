<?php
/**
 * EduBengal - NCTB Curriculum MCQ Question Bank
 */

declare(strict_types=1);

function normalizeSubjectKey(string $subject): string
{
    $map = [
        'Bangla' => 'bangla',
        'English For Today' => 'english',
        'Mathematics' => 'math',
        'Science' => 'science',
        'Bangladesh and Global Studies' => 'bgs',
        'Islam and Moral Education' => 'islam',
        'Information and Communication Technology' => 'ict',
        'Physical Education and Health' => 'pe',
        'Agriculture Studies' => 'agri',
        'Work and Life Oriented Education' => 'worklife',
        'Physics' => 'physics',
        'Chemistry' => 'chemistry',
        'Biology' => 'biology',
    ];

    return $map[$subject] ?? 'science';
}

function getQuizQuestionBank(): array
{
    return [
        'math' => [
            ['q' => '২৫ এর বর্গমূল কত?', 'options' => ['৪', '৫', '৬', '৭'], 'answer' => 1],
            ['q' => '০.৫ × ০.২ = ?', 'options' => ['০.১', '০.২', '১.০', '০.০৫'], 'answer' => 0],
            ['q' => 'একটি ত্রিভুজের কোণের সমষ্টি কত ডিগ্রি?', 'options' => ['৯০°', '১৮০°', '২৭০°', '৩৬০°'], 'answer' => 1],
            ['q' => '১২ এবং ১৮ এর গ.সা.গু. কত?', 'options' => ['২', '৩', '৬', '৯'], 'answer' => 2],
            ['q' => '২³ × ২² = ?', 'options' => ['২⁵', '২⁶', '৪⁵', '৮'], 'answer' => 0],
            ['q' => 'বৃত্তের পরিধি সূত্র C = ?', 'options' => ['πr', '2πr', 'πr²', '2πr²'], 'answer' => 1],
            ['q' => '√144 = ?', 'options' => ['১০', '১১', '১২', '১৪'], 'answer' => 2],
            ['q' => '৫% = ? (ভগ্নাংশ)', 'options' => ['১/১০', '১/২০', '১/৫', '১/২৫'], 'answer' => 1],
        ],
        'science' => [
            ['q' => 'উদ্ভিদ কোষের কোন অংশ সালোকসংশ্লেষণ ঘটায়?', 'options' => ['নিউক্লিয়াস', 'ক্লোরোপ্লাস্ট', 'মাইটোকন্ড্রিয়া', 'সাইটোপ্লাজম'], 'answer' => 1],
            ['q' => 'পানির রাসায়নিক সংকেত কী?', 'options' => ['O₂', 'H₂O', 'CO₂', 'NaCl'], 'answer' => 1],
            ['q' => 'মানব দেহে হৃদযন্ত্র কতটি?', 'options' => ['১', '২', '৩', '৪'], 'answer' => 0],
            ['q' => 'বিদ্যুৎ পরিবাহী পদার্থ কোনটি?', 'options' => ['কাচ', 'রবার', 'তামা', 'কাঠ'], 'answer' => 2],
            ['q' => 'সূর্য থেকে পৃথিবীতে আলো আসতে কত সময় লাগে?', 'options' => ['৮ মিনিট', '৮ ঘণ্টা', '৮ সেকেন্ড', '৮ দিন'], 'answer' => 0],
            ['q' => 'জীবের বংশগতির বাহক কী?', 'options' => ['RNA', 'DNA', 'প্রোটিন', 'লিপিড'], 'answer' => 1],
            ['q' => 'Magnesium এর সংকেত?', 'options' => ['Mg', 'Mn', 'Mo', 'Na'], 'answer' => 0],
            ['q' => 'খাদ্য শৃঙ্খলে প্রথম স্তর কোনটি?', 'options' => ['উৎপাদক', 'ভোক্তা', 'পরভোক্তা', 'মৃতজীব'], 'answer' => 0],
        ],
        'english' => [
            ['q' => 'Choose the correct article: ___ honest man.', 'options' => ['A', 'An', 'The', 'No article'], 'answer' => 1],
            ['q' => 'Past tense of "go" is —', 'options' => ['goed', 'went', 'gone', 'going'], 'answer' => 1],
            ['q' => 'Synonym of "Happy" is —', 'options' => ['Sad', 'Joyful', 'Angry', 'Tired'], 'answer' => 1],
            ['q' => 'Which is a noun?', 'options' => ['Run', 'Beautiful', 'Book', 'Quickly'], 'answer' => 2],
            ['q' => 'Correct spelling:', 'options' => ['Recieve', 'Receive', 'Receve', 'Recive'], 'answer' => 1],
            ['q' => 'Plural of "child" is —', 'options' => ['childs', 'children', 'childes', 'child'], 'answer' => 1],
            ['q' => 'Antonym of "Hot" is —', 'options' => ['Warm', 'Cold', 'Heat', 'Fire'], 'answer' => 1],
            ['q' => 'She ___ to school every day.', 'options' => ['go', 'goes', 'going', 'gone'], 'answer' => 1],
        ],
        'bangla' => [
            ['q' => 'বাংলা সাহিত্যের আদিকবি কে?', 'options' => ['রবীন্দ্রনাথ', 'মাইকেল মধুসূদন', 'কবি জসীমউদ্দীন', 'চণ্ডীদাস'], 'answer' => 3],
            ['q' => '"পদ্য" এর বিপরীত শব্দ কোনটি?', 'options' => ['গদ্য', 'কবিতা', 'ছড়া', 'গান'], 'answer' => 0],
            ['q' => 'বাংলা বর্ণমালায় স্বরবর্ণ কয়টি?', 'options' => ['৯', '১০', '১১', '১২'], 'answer' => 2],
            ['q' => '"অমর" শব্দের সন্ধি বিচ্ছেদ?', 'options' => ['অ + মর', 'অম + র', 'অ + ম + র', 'অমর'], 'answer' => 0],
            ['q' => 'কোনটি ক্রিয়া?', 'options' => ['সুন্দর', 'দৌড়ানো', 'নদী', 'লাল'], 'answer' => 1],
            ['q' => '"বাংলাদেশ" কোন সমাস?', 'options' => ['দ্বন্দ্ব', 'তৎপুরুষ', 'বহুব্রীহি', 'অব্যয়ীভাব'], 'answer' => 1],
            ['q' => 'রবীন্দ্রনাথের জন্ম সাল?', 'options' => ['১৮৬১', '১৮৬৩', '১৮৬৫', '১৮৭০'], 'answer' => 1],
            ['q' => '"আ" এর মাত্রা কোন দিকে?', 'options' => ['উপরে', 'নিচে', 'ডানে', 'বামে'], 'answer' => 0],
        ],
        'bgs' => [
            ['q' => 'বাংলাদেশের রাজধানী কোথায়?', 'options' => ['চট্টগ্রাম', 'ঢাকা', 'রাজশাহী', 'খুলনা'], 'answer' => 1],
            ['q' => 'বাংলাদেশের স্বাধীনতা দিবস?', 'options' => ['২১ ফেব্রুয়ারি', '২৬ মার্চ', '১৬ ডিসেম্বর', '১৪ এপ্রিল'], 'answer' => 1],
            ['q' => 'জাতীয় স্মৃতিসৌধ কোথায়?', 'options' => ['চট্টগ্রাম', 'ঢাকা', 'সিলেট', 'রংপুর'], 'answer' => 1],
            ['q' => 'বাংলাদেশের মুক্তিযুদ্ধ কত সালে?', 'options' => ['১৯৭০', '১৯৭১', '১৯৭২', '১৯৪৭'], 'answer' => 1],
            ['q' => 'জাতীয় ক্রীড়া কোনটি?', 'options' => ['ফুটবল', 'হাডুডু', 'Cricket', 'টেনিস'], 'answer' => 1],
            ['q' => 'বাংলাদেশের জাতীয় ফুল?', 'options' => ['গোলাপ', 'Shapla', 'জবা', 'বেলি'], 'answer' => 1],
            ['q' => 'UN এর পূর্ণরূপ?', 'options' => ['United Nations', 'Universal Network', 'Union Nation', 'United Network'], 'answer' => 0],
            ['q' => 'বাংলাদেশ কতটি বিভাগে বিভক্ত?', 'options' => ['৬', '৭', '৮', '৯'], 'answer' => 2],
        ],
        'ict' => [
            ['q' => 'CPU এর পূর্ণরূপ?', 'options' => ['Central Processing Unit', 'Computer Personal Unit', 'Central Program Unit', 'Core Processing Utility'], 'answer' => 0],
            ['q' => '১ KB = ? bytes', 'options' => ['১০০', '৫১২', '১০২৪', '১০০০'], 'answer' => 2],
            ['q' => 'ইন্টারনেটের জনক?', 'options' => ['Bill Gates', 'Tim Berners-Lee', 'Steve Jobs', 'Mark Zuckerberg'], 'answer' => 1],
            ['q' => 'RAM কী ধরনের মেমোরি?', 'options' => ['স্থায়ী', 'অস্থায়ী', 'চুম্বকীয়', 'অপটিক্যাল'], 'answer' => 1],
            ['q' => 'HTML এর পূর্ণরূপ?', 'options' => ['Hyper Text Markup Language', 'High Tech Modern Language', 'Home Tool Markup Language', 'Hyper Transfer Mark Language'], 'answer' => 0],
            ['q' => 'বাংলাদেশের প্রথম স্যাটেলাইট?', 'options' => ['Bangabandhu-1', 'Rohingya-1', 'Bangladesh-1', 'Dhaka-1'], 'answer' => 0],
            ['q' => 'OS এর উদাহরণ?', 'options' => ['Microsoft Word', 'Windows', 'Photoshop', 'Chrome'], 'answer' => 1],
            ['q' => 'ইমেইলে @ চিহ্নের নাম?', 'options' => ['Hash', 'At sign', 'Star', 'Percent'], 'answer' => 1],
        ],
        'physics' => [
            ['q' => 'আলোর বেগ (শূন্য মাধ্যমে)?', 'options' => ['৩×১০⁶ m/s', '৩×১০⁸ m/s', '৩×১০¹⁰ m/s', '৩×১০⁴ m/s'], 'answer' => 1],
            ['q' => 'F = ma সূত্রটি কার?', 'options' => ['আইনস্টাইন', 'নিউটন', 'গ্যালিলিও', 'ফ্যারাডে'], 'answer' => 1],
            ['q' => 'বিদ্যুতের একক?', 'options' => ['Joule', 'Watt', 'Ampere', 'Volt'], 'answer' => 2],
            ['q' => 'অ্যামপিয়ারের সূত্র কোন ক্ষেত্র?', 'options' => ['চুম্বক', 'তাপ', 'আলো', 'শব্দ'], 'answer' => 0],
            ['q' => 'g (অভিকর্ষজ ত্বरण) ≈ ?', 'options' => ['৯.৮ m/s²', '৯.৮ m/s', '৯.৮ cm/s²', '১ m/s²'], 'answer' => 0],
            ['q' => 'পানির ঘনত্ব?', 'options' => ['১০০০ kg/m³', '১ kg/m³', '১০ kg/m³', '১০০ kg/m³'], 'answer' => 0],
            ['q' => 'তাপের একক (SI)?', 'options' => ['Calorie', 'Joule', 'Watt', 'Kelvin only'], 'answer' => 1],
            ['q' => 'লেন্সের ক্ষমতার একক?', 'options' => ['Meter', 'Diopter', 'Newton', 'Watt'], 'answer' => 1],
        ],
        'chemistry' => [
            ['q' => 'পানির pH?', 'options' => ['০', '৭', '১৪', '১'], 'answer' => 1],
            ['q' => 'NaCl এ Na এর সংযোজন?', 'options' => ['+1', '-1', '+2', '০'], 'answer' => 0],
            ['q' => 'Periodic table এ H এর পারমাণবিক সংখ্যা?', 'options' => ['১', '২', '৬', '৮'], 'answer' => 0],
            ['q' => 'CO₂ গ্যাসের নাম?', 'options' => ['Carbon monoxide', 'Carbon dioxide', 'Carbon trioxide', 'Carbon'], 'answer' => 1],
            ['q' => 'সোডিয়ামের সংকেত?', 'options' => ['So', 'Na', 'Sd', 'N'], 'answer' => 1],
            ['q' => 'অ্যাসিড + ক্ষার = ?', 'options' => ['লবণ + পানি', 'গ্যাস', 'ধাতু', 'অ্যালকোহল'], 'answer' => 0],
            ['q' => 'Au কোন ধাতু?', 'options' => ['Silver', 'Gold', 'Aluminium', 'Argon'], 'answer' => 1],
            ['q' => 'Avogadro সংখ্যা ≈ ?', 'options' => ['৬.০২×১০²³', '৬.০২×১০²²', '৩×১০⁸', '৯.৮'], 'answer' => 0],
        ],
        'biology' => [
            ['q' => 'মানব দেহে কতটি chromosome?', 'options' => ['২৩', '৪৬', '৪৮', '২২'], 'answer' => 1],
            ['q' => 'হৃদপিণ্ড কতটি প্রকোষ্ঠ?', 'options' => ['২', '৩', '৪', '৫'], 'answer' => 2],
            ['q' => 'সালোকসংশ্লেষণে কোন গ্যাস ব্যবহৃত?', 'options' => ['O₂', 'CO₂', 'N₂', 'H₂'], 'answer' => 1],
            ['q' => 'রক্তের লাল রং কিসের জন্য?', 'options' => ['প্লেটলেট', 'হিমোগ্লোবিন', 'প্লাজমা', 'লোহিত কণিকা'], 'answer' => 1],
            ['q' => 'মানব দেহের বৃহত্তম organ?', 'options' => ['হৃদয়', 'যকৃত', 'ত্বক', 'ফুসফুস'], 'answer' => 2],
            ['q' => 'DNA এর পূর্ণরূপ?', 'options' => ['Deoxyribonucleic Acid', 'Dynamic Nucleic Acid', 'Dual Nuclear Acid', 'Dense Nucleic Atom'], 'answer' => 0],
            ['q' => 'উদ্ভিদের খাদ্য তৈরির প্রক্রিয়া?', 'options' => ['শ্বসন', 'সালোকসংশ্লেষণ', 'প্রস্বেদন', 'পরাগায়ন'], 'answer' => 1],
            ['q' => 'মানব দেহে kidney কয়টি?', 'options' => ['১', '২', '৩', '৪'], 'answer' => 1],
        ],
        'islam' => [
            ['q' => 'ইসলামের প্রথম কালিমা?', 'options' => ['কালিমা শাহাদাত', 'কালিমা তায়yibah', 'কালিমা তাওহীদ', 'কালিমা ইস্তিগফার'], 'answer' => 2],
            ['q' => 'নামাজ দৈনিক কত ওয়াক্ত?', 'options' => ['৩', '৪', '৫', '৬'], 'answer' => 2],
            ['q' => 'রমজান মাসে কী ফরজ?', 'options' => ['হজ', 'সাওম', 'জাকাত', 'সদকা'], 'answer' => 1],
            ['q' => 'পবিত্র কুরআন কতটি সূরায় বিভক্ত?', 'options' => ['১০০', '১১৪', '১২০', '৯৯'], 'answer' => 1],
            ['q' => 'হজ কোন শহরে?', 'options' => ['মদিনা', 'মক্কা', 'জেরুজালেম', 'কায়রো'], 'answer' => 1],
            ['q' => 'ইসলামের শেষ নবী?', 'options' => ['ঈসা (আ.)', 'মুহামmad (স.)', 'মূসা (আ.)', 'দাউদ (আ.)'], 'answer' => 1],
            ['q' => 'যাকাত কতটি স্তম্ভ?', 'options' => ['তৃতীয়', 'চতুর্থ', 'পঞ্চম', 'দ্বিতীয়'], 'answer' => 2],
            ['q' => 'কাবা কোথায়?', 'options' => ['মদিনা', 'মক্কা', 'ইরাক', 'সিরিয়া'], 'answer' => 1],
        ],
        'pe' => [
            ['q' => 'সুস্থ জীবনের জন্য দৈনিক exercise?', 'options' => ['৫ মিনিট', '৩০ মিনিট', '৫ ঘণ্টা', '১ মিনিট'], 'answer' => 1],
            ['q' => 'মানব দেহে কতটি হাড়?', 'options' => ['১০৬', '২০৬', '৩০৬', '৫০৬'], 'answer' => 1],
            ['q' => 'Vitamin D এর উৎস?', 'options' => ['আলো', 'মাংস', 'চিনি', 'তেল'], 'answer' => 0],
            ['q' => 'পানি দেহের কত %?', 'options' => ['১০%', '৩০%', '৬০-৭০%', '৯০%'], 'answer' => 2],
            ['q' => 'ফুটবলে এক দলে কতজন?', 'options' => ['৯', '১০', '১১', '১২'], 'answer' => 2],
        ],
        'agri' => [
            ['q' => 'বাংলাদেশের প্রধান ফসল?', 'options' => ['গম', 'ধান', 'ভুট্টা', 'আলু'], 'answer' => 1],
            ['q' => 'সবুজ বিপ্লবের জনক?', 'options' => ['নোবেল', 'Norman Borlaug', 'Darwin', 'Pasteur'], 'answer' => 1],
            ['q' => 'নাইট্রোজেন স্থিরকরণ কোন ব্যাকটেরিয়া?', 'options' => ['Rhizobium', 'E.coli', 'Salmonella', 'Streptococcus'], 'answer' => 0],
            ['q' => 'কম্পোস্ট কী?', 'options' => ['রাসায়নিক সার', 'জৈব সার', 'কীটনাশক', 'বীজ'], 'answer' => 1],
            ['q' => 'বাংলাদেশে কৃষির মৌসুম?', 'options' => ['১', '২', '৩', '৪'], 'answer' => 2],
        ],
        'worklife' => [
            ['q' => 'বাজেট management কী?', 'options' => ['আয়-ব্যয় পরিকল্পনা', 'রান্না', 'খেলা', 'গান'], 'answer' => 0],
            ['q' => 'উদ্যোক্তা হতে হলে?', 'options' => ['অলস থাকা', 'সৃজনশীলতা', 'ঘুম', 'ভয়'], 'answer' => 1],
            ['q' => 'CV এর পূর্ণরূপ?', 'options' => ['Curriculum Vitae', 'Central Value', 'Career Vision', 'Common View'], 'answer' => 0],
            ['q' => 'দলগত কাজের সুবিধা?', 'options' => ['একাকী কাজ', 'সমন্বিত ফলাফল', 'অসহযোগিতা', 'বিলম্ব'], 'answer' => 1],
            ['q' => 'সময় management এর নিয়ম?', 'options' => ['PRIORITY', 'LAZY', 'DELAY', 'IGNORE'], 'answer' => 0],
        ],
    ];
}

function getRandomQuizQuestions(string $subjectName, int $count = 5): array
{
    $bank = getQuizQuestionBank();
    $key = normalizeSubjectKey($subjectName);
    $pool = $bank[$key] ?? $bank['science'];

    shuffle($pool);
    $selected = array_slice($pool, 0, min($count, count($pool)));

    $questions = [];
    foreach ($selected as $index => $item) {
        $questions[] = [
            'id' => $index,
            'question' => $item['q'],
            'options' => $item['options'],
            'correct' => $item['answer'],
        ];
    }

    return $questions;
}
