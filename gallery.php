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
// Function to format directory name to a human-readable title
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
                    
                    $title = formatDirName($dir);
                    $carouselId = 'galleryCarousel' . $index;
                    ?>
                    <div class="col-md-6">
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
                            <!-- You can add descriptions dynamically later if needed -->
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