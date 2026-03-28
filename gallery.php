<?php
$pageTitle = "Gallery – Syed Mominul Islam";
$metaDescription = "Moments from CLz, BSc, MSc, and Travel life.";
include 'include/header.php';
?>

<style>
    /* Custom styling for gallery sections */
    .gallery-section {
        padding: 60px 0;
        border-bottom: 1px solid #e9ecef;
    }
    .gallery-section:last-child {
        border-bottom: none;
    }
    .section-title {
        margin-bottom: 40px;
        font-weight: 600;
        color: #0d6efd;
    }
    .gallery-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        height: 100%;
    }
    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(13,110,253,0.1);
    }
    .carousel-inner {
        border-radius: 15px;
        overflow: hidden;
    }
    .carousel-item img {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }
    .card-title {
        margin-top: 20px;
        font-weight: 600;
        font-size: 1.3rem;
    }
    .card-description {
        color: #6c757d;
        font-size: 0.95rem;
        margin-top: 10px;
    }
    /* responsive */
    @media (max-width: 768px) {
        .gallery-section {
            padding: 40px 0;
        }
    }
</style>

<?php
$galleryDetails = [
    'India-Locknow-travell' => [
        'title' => 'Lucknow, India Travel Memories',
        'en' => 'Exploring the rich heritage, elegant architecture, and cultural charm of Lucknow—an unforgettable journey into history.',
        'bn' => 'ঐতিহ্যবাহী স্থাপত্য ও সংস্কৃতিতে ভরা লখনউ ভ্রমণ—ইতিহাসের মাঝে এক অবিস্মরণীয় অভিজ্ঞতা।'
    ],
    'Karamotia-Fazil-Madrasah-Memory' => [
        'title' => 'Karamotia Fazil Madrasah Memories',
        'en' => 'A meaningful chapter of my academic journey, filled with learning, discipline, and lifelong memories.',
        'bn' => 'আমার শিক্ষাজীবনের গুরুত্বপূর্ণ একটি অধ্যায়—শিক্ষা, শৃঙ্খলা ও স্মৃতিময় মুহূর্তে ভরা।'
    ],
    'Kazi-azhar-ali-collage-memmory' => [
        'title' => 'Kazi Azhar Ali College Memories',
        'en' => 'College life moments enriched with friendship, growth, and unforgettable experiences.',
        'bn' => 'বন্ধুত্ব, ব্যক্তিগত উন্নয়ন এবং স্মরণীয় অভিজ্ঞতায় ভরা কলেজ জীবনের মুহূর্তগুলো।'
    ],
    'Memory-with-Family' => [
        'title' => 'Family Moments',
        'en' => 'Precious moments spent with family—the true source of happiness and strength.',
        'bn' => 'পরিবারের সাথে কাটানো মূল্যবান সময়—যা জীবনের সুখ ও শক্তির আসল উৎস।'
    ],
    'Rajshahi-Travell' => [
        'title' => 'Rajshahi Travel Diaries',
        'en' => 'Discovering the beauty, culture, and serenity of Rajshahi through memorable travel experiences.',
        'bn' => 'রাজশাহীর সৌন্দর্য, সংস্কৃতি ও শান্ত পরিবেশের মাঝে কাটানো স্মরণীয় ভ্রমণ।'
    ],
    'bangladesh-university-convocation' => [
        'title' => 'University Convocation Day',
        'en' => 'A proud milestone marking the successful completion of my academic journey.',
        'bn' => 'শিক্ষাজীবনের সফল সমাপ্তির এক গর্বের মাইলস্টোন।'
    ],
    'bangladesh-university-logout-day' => [
        'title' => 'University Farewell Moments',
        'en' => 'Emotional farewell moments filled with gratitude, memories, and new beginnings.',
        'bn' => 'কৃতজ্ঞতা, স্মৃতি ও নতুন শুরুর আবেগঘন বিদায়ের মুহূর্ত।'
    ],
    'bangladesh-university-memory' => [
        'title' => 'Campus Life Memories',
        'en' => 'Everyday campus moments that shaped my journey and created lasting memories.',
        'bn' => 'প্রতিদিনের ক্যাম্পাস জীবনের ছোট ছোট মুহূর্ত, যা জীবনের সুন্দর স্মৃতি হয়ে আছে।'
    ],
    'first-research-thesis-defence' => [
        'title' => 'First Thesis Defense Experience',
        'en' => 'A significant achievement showcasing dedication, research, and academic growth.',
        'bn' => 'পরিশ্রম, গবেষণা ও সাফল্যের প্রতিফলন—প্রথম থিসিস ডিফেন্সের অভিজ্ঞতা।'
    ],
    'india-leh-ladakh-travell' => [
        'title' => 'Leh-Ladakh Adventure, India',
        'en' => 'An adventurous journey through breathtaking landscapes and high-altitude wonders.',
        'bn' => 'পাহাড় ও প্রাকৃতিক সৌন্দর্যে ভরা উচ্চভূমির এক রোমাঞ্চকর ভ্রমণ।'
    ],
    'india-pehelgam-kashmir-travell' => [
        'title' => 'Pahalgam, Kashmir Travel',
        'en' => 'A peaceful escape into the scenic beauty of Kashmir’s valleys and rivers.',
        'bn' => 'কাশ্মীরের মনোরম উপত্যকা ও নদীর মাঝে শান্তিপূর্ণ এক ভ্রমণ।'
    ],
    'india-sreenagar-dallake-travell' => [
        'title' => 'Srinagar Dal Lake Experience',
        'en' => 'Experiencing the calm beauty of Dal Lake with its iconic houseboats and serene surroundings.',
        'bn' => 'ডাল লেকের শান্ত পরিবেশ ও হাউসবোটের অনন্য অভিজ্ঞতা।'
    ],
    'jahangirnagar-university-memory' => [
        'title' => 'Jahangirnagar University Memories',
        'en' => 'Cherishing beautiful moments spent in a vibrant and green campus environment.',
        'bn' => 'সবুজে ঘেরা প্রাণবন্ত ক্যাম্পাসে কাটানো স্মরণীয় সময়।'
    ],
    'jammu-kashmir-travell' => [
        'title' => 'Jammu & Kashmir Journey',
        'en' => 'A remarkable journey through majestic mountains and breathtaking natural beauty.',
        'bn' => 'পাহাড় ও প্রকৃতির অপার সৌন্দর্যের মাঝে এক অসাধারণ ভ্রমণ।'
    ],
    'netrokona-kolmakanda travell' => [
        'title' => 'Kolmakanda, Netrokona Travel',
        'en' => 'A refreshing experience amidst rural landscapes and natural tranquility.',
        'bn' => 'গ্রামীণ প্রকৃতি ও শান্ত পরিবেশে কাটানো প্রশান্তিময় সময়।'
    ],
    'office-memory' => [
        'title' => 'Office Life Memories',
        'en' => 'Professional experiences, teamwork, and memorable moments from my career journey.',
        'bn' => 'পেশাগত জীবনের অভিজ্ঞতা, দলগত কাজ ও স্মরণীয় মুহূর্তগুলো।'
    ],
    'official-invitation-rajbari' => [
        'title' => 'Official Invitation – Rajbari Visit',
        'en' => 'A prestigious experience attending an official invitation at a historic Rajbari.',
        'bn' => 'ঐতিহাসিক রাজবাড়িতে অফিসিয়াল আমন্ত্রণে অংশগ্রহণের সম্মানজনক অভিজ্ঞতা।'
    ],
    'sajek-travell' => [
        'title' => 'Sajek Valley Travel',
        'en' => 'Witnessing the magical beauty of clouds and hills in the serene Sajek Valley.',
        'bn' => 'সাজেক ভ্যালির মেঘ ও পাহাড়ের অপূর্ব সৌন্দর্য উপভোগের অভিজ্ঞতা।'
    ],
    'shundarban-travell' => [
        'title' => 'Sundarbans Expedition',
        'en' => 'Exploring the world’s largest mangrove forest and its unique wildlife ecosystem.',
        'bn' => 'বিশ্বের বৃহত্তম ম্যানগ্রোভ বন সুন্দরবনের বন্যপ্রাণী ও প্রকৃতি অন্বেষণ।'
    ],
    'social-service-mohakhali-elevated-xpress-way-cleaning' => [
        'title' => 'Mohakhali Elevated Expressway Cleaning Drive',
        'en' => 'Contributing to society through environmental awareness and community service.',
        'bn' => 'পরিবেশ সচেতনতা ও সামাজিক সেবামূলক কাজে অংশগ্রহণের অভিজ্ঞতা।'
    ],
    'sreemongol-travell' => [
        'title' => 'Sreemangal Tea Garden Adventure',
        'en' => 'An unforgettable adventure with friends through the lush green tea gardens of Sreemangal—filled with hiking, exploration, and moments of pure joy.',
        'bn' => 'বন্ধুদের সাথে শ্রীমঙ্গলের সবুজ চা বাগানের মাঝে এক অবিস্মরণীয় অ্যাডভেঞ্চার—হাইকিং, ঘোরাঘুরি আর আনন্দময় মুহূর্তে ভরা এক বিশেষ ভ্রমণ।'
    ],
    'sylhet-besanakandi-travell' => [
        'title' => 'Bichanakandi, Sylhet Travel',
        'en' => 'Experiencing crystal-clear waters and scenic hills in one of Sylhet’s most beautiful locations.',
        'bn' => 'স্বচ্ছ পানি ও পাহাড়ঘেরা সিলেটের অন্যতম সুন্দর স্থান ভ্রমণের অভিজ্ঞতা।'
    ],
    'volunteree-work-noakhali' => [
        'title' => 'Volunteer Work in Noakhali',
        'en' => 'A meaningful journey of helping people and making a positive social impact.',
        'bn' => 'মানুষের পাশে দাঁড়িয়ে ইতিবাচক পরিবর্তন আনার এক মানবিক অভিজ্ঞতা।'
    ]
];

// Function to format directory name if not in array
function formatDirName($dir) {
    $basename = basename($dir);
    $title = str_replace('-', ' ', $basename);
    return ucwords($title);
}

// Get all directories in the gallery folder
$galleryPath = 'assets/images/gallery';
$galleryDirs = glob($galleryPath . '/*', GLOB_ONLYDIR);
?>

<section class="gallery-section">
    <div class="container-fluid px-4 px-lg-5" style="max-width: 1500px;">
        <h2 class="section-title"><i class="fas fa-camera-retro me-3"></i>My Memories</h2>
        <div class="row g-4">
            <?php if (!empty($galleryDirs)): ?>
                <?php foreach ($galleryDirs as $index => $dir): ?>
                    <?php
                    // Get all common image formats in the directory
                    $images = glob($dir . '/*.{jpg,jpeg,png,JPG,JPEG,PNG,gif,GIF,webp,WEBP}', GLOB_BRACE);
                    
                    // Skip directory if no images found
                    if (empty($images)) continue;
                    
                    $basename = basename($dir);
                    $title = isset($galleryDetails[$basename]) ? $galleryDetails[$basename]['title'] : formatDirName($dir);
                    $descEn = isset($galleryDetails[$basename]) ? $galleryDetails[$basename]['en'] : '';
                    $descBn = isset($galleryDetails[$basename]) ? $galleryDetails[$basename]['bn'] : '';
                    $carouselId = 'galleryCarousel' . $index;
                    ?>
                    <div class="col-md-6 mb-4">
                        <div class="gallery-card">
                            <div id="<?= $carouselId ?>" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($images as $imgIndex => $img): ?>
                                        <div class="carousel-item <?= $imgIndex === 0 ? 'active' : '' ?>">
                                            <img src="<?= htmlspecialchars($img) ?>" class="d-block w-100" alt="<?= htmlspecialchars($title) ?> - Image <?= $imgIndex + 1 ?>">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($images) > 1): ?>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <h4 class="card-title"><?= htmlspecialchars($title) ?></h4>
                            <?php if ($descEn || $descBn): ?>
                                <div class="card-description">
                                    <?php if ($descEn): ?>
                                        <p class="mb-1 text-muted"><strong>EN:</strong> <?= htmlspecialchars($descEn) ?></p>
                                    <?php endif; ?>
                                    <?php if ($descBn): ?>
                                        <p class="mb-0 text-muted" style="font-family: 'Hind Siliguri', sans-serif;"><strong>BN:</strong> <?= htmlspecialchars($descBn) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-5">
                    <h5>No memory folders found. Please add folders to <code>assets/images/gallery</code>.</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'include/footer.php'; ?>