<?php
// Set default values for meta tags if not defined
$pageTitle = $pageTitle ?? "Syed Mominul Islam – Portfolio";
$metaDescription = $metaDescription ?? "Academic portfolio of Syed Mominul Islam, researcher and software engineer.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Sticky Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="assets/images/icon2.png" alt="Logo" width="40" height="60" class="me-2">
                Syed Mominul Islam
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <?php
                    $current_page = basename($_SERVER['PHP_SELF']);
                    $nav_items = [
                        'index.php' => 'Home',
                        'education.php' => 'Education',
                        'research.php' => 'Research Experience',
                        'job-experience.php' => 'Job Experience',
                        'extra-curricular.php' => 'Extra Curricular',
                        'gallery.php' => 'Gallery',
                        'contact.php' => 'Contact'
                    ];
                    foreach ($nav_items as $page => $label) {
                        $active = ($current_page == $page) ? 'active' : '';
                        echo "<li class='nav-item'><a class='nav-link $active' href='$page'>$label</a></li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Main content starts here -->
    <main>