<?php
/**
 * NCTB Digital Library - Official Textbook Links by Class
 * Sources: nctb.gov.bd official portal
 */

declare(strict_types=1);

function getNctbPortalUrl(int $classNumber): string
{
    $portals = [
        6  => 'https://nctb.gov.bd/en/book-category/six/436',
        7  => 'https://nctb.gov.bd/en/book-category/seven/437',
        8  => 'https://nctb.gov.bd/en/book-category/eight/438',
        9  => 'https://nctb.gov.bd/en/book-category/nine/439',
        10 => 'https://nctb.gov.bd/en/book-category/ten/440',
    ];

    return $portals[$classNumber] ?? 'https://nctb.gov.bd/en/book-archive';
}

function getNctbBooksForClass(int $classNumber): array
{
    $books = [
        6 => [
            ['title' => 'আনন্দ পাঠ (বাংলা)'],
            ['title' => 'English For Today'],
            ['title' => 'গণিত'],
            ['title' => 'বিজ্ঞান'],
            ['title' => 'বাংলাদেশ ও বিশ্বপরিচয়'],
            ['title' => 'ইসলাম ও নৈতিক শিক্ষা'],
            ['title' => 'তথ্য ও যোগাযোগ প্রযুক্তি'],
        ],
        7 => [
            ['title' => 'সপ্তবর্ণা (বাংলা)'],
            ['title' => 'English For Today'],
            ['title' => 'গণিত'],
            ['title' => 'বিজ্ঞান'],
            ['title' => 'বাংলাদেশ ও বিশ্বপরিচয়'],
            ['title' => 'ইসলাম ও নৈতিক শিক্ষা'],
            ['title' => 'তথ্য ও যোগাযোগ প্রযুক্তি'],
            ['title' => 'কৃষি শিক্ষা'],
        ],
        8 => [
            ['title' => 'সাহিত্য-কণিকা (বাংলা)'],
            ['title' => 'English For Today'],
            ['title' => 'গণিত'],
            ['title' => 'বিজ্ঞান'],
            ['title' => 'বাংলাদেশ ও বিশ্বপরিচয়'],
            ['title' => 'ইসলাম ও নৈতিক শিক্ষা'],
            ['title' => 'তথ্য ও যোগাযোগ প্রযুক্তি'],
            ['title' => 'কর্ম ও জীবনমুখী শিক্ষা'],
        ],
        9 => [
            ['title' => 'বাংলা সাহিত্য'],
            ['title' => 'English For Today'],
            ['title' => 'উচ্চতর গণিত'],
            ['title' => 'পদার্থবিজ্ঞান'],
            ['title' => 'রসায়ন'],
            ['title' => 'জীববিজ্ঞান'],
            ['title' => 'বাংলাদেশ ও বিশ্বপরিচয়'],
            ['title' => 'তথ্য ও যোগাযোগ প্রযুক্তি'],
        ],
        10 => [
            ['title' => 'বাংলা সাহিত্য'],
            ['title' => 'English For Today'],
            ['title' => 'উচ্চতর গণিত'],
            ['title' => 'পদার্থবিজ্ঞান'],
            ['title' => 'রসায়ন'],
            ['title' => 'জীববিজ্ঞান'],
            ['title' => 'বাংলাদেশ ও বিশ্বপরিচয়'],
            ['title' => 'তথ্য ও যোগাযোগ প্রযুক্তি'],
        ],
    ];

    $classBooks = $books[$classNumber] ?? [];
    $portalUrl = getNctbPortalUrl($classNumber);

    foreach ($classBooks as &$book) {
        $book['url'] = $portalUrl;
    }
    unset($book);

    return [
        'portal_url' => $portalUrl,
        'archive_url' => 'https://nctb.gov.bd/en/book-archive',
        'books' => $classBooks,
    ];
}
