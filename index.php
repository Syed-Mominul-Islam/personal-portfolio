<?php
$pageTitle = "Syed Mominul Islam – Home";
$metaDescription = "Official portfolio of Syed Mominul Islam – researcher, software engineer, and founder.";
include 'include/header.php';
?>

<!-- Hero Section -->
<section class="hero d-flex align-items-center pt-5 pb-5" style="min-height: 80vh; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container mt-5">
        <div class="row align-items-center gy-5">
            <div class="col-lg-5 text-center text-lg-start position-relative">
                <!-- Professional picture placeholder -->
                <div class="position-relative d-inline-block mt-4 mb-4">
                    <img src="assets/images/profile.jpg" alt="Syed Mominul Islam" class="profile-img img-fluid rounded-circle shadow-lg border border-5 border-white" style="width: 450px; height: 450px; object-fit: cover;">
                    <div class="position-absolute bottom-0 end-0 bg-success text-white rounded-circle p-3 shadow" style="transform: translate(-15%, -15%); z-index: 2;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <span class="badge bg-primary px-3 py-2 rounded-pill mb-3">CEO | Researcher | Web Developer</span>
                <h1 class="display-3 fw-bold mb-3 text-dark">Hello, I'm <span class="text-primary">Syed Mominul</span></h1>
                <p class="lead text-muted mb-4 fs-4 border-start border-4 border-primary ps-3">BSc (CSE) | MSc (Jahangirnagar University) | CEO @ Globix.tech</p>
                <p class="mb-5 text-secondary fs-5" style="text-align: justify;">A dedicated researcher in deep learning & networking, an e‑commerce entrepreneur, and a passionate full-stack developer. Committed to leveraging advanced technology and innovation for sustainable agriculture, seamless connectivity, and social good.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="assets/CV of Syed Mominul Islam.pdf" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm" download><i class="fas fa-download me-2"></i>Download CV</a>
                    <a href="contact.php" class="btn btn-outline-dark btn-lg rounded-pill px-4 shadow-sm"><i class="fas fa-paper-plane me-2"></i>Contact Me</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- At a Glance Stats -->
<section class="py-5" style="margin-top: -50px; position: relative; z-index: 10;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-lg h-100 text-center p-4 social-card rounded-4">
                    <div class="text-primary mb-3"><i class="fas fa-graduation-cap fa-3x"></i></div>
                    <h5 class="fw-bold">Education</h5>
                    <p class="small text-muted mb-0">BSc (BU), MSc (JU)</p>
                    <a href="education.php" class="stretched-link"></a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-lg h-100 text-center p-4 social-card rounded-4">
                    <div class="text-success mb-3"><i class="fas fa-flask fa-3x"></i></div>
                    <h5 class="fw-bold">Research</h5>
                    <p class="small text-muted mb-0">4+ Published & Under Review</p>
                    <a href="research.php" class="stretched-link"></a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-lg h-100 text-center p-4 social-card rounded-4">
                    <div class="text-danger mb-3"><i class="fas fa-briefcase fa-3x"></i></div>
                    <h5 class="fw-bold">Experience</h5>
                    <p class="small text-muted mb-0">CEO, Founder, Engineer</p>
                    <a href="job-experience.php" class="stretched-link"></a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-lg h-100 text-center p-4 social-card rounded-4">
                    <div class="text-info mb-3"><i class="fas fa-hands-helping fa-3x"></i></div>
                    <h5 class="fw-bold">Social Work</h5>
                    <p class="small text-muted mb-0">Peace Foundation & Relief</p>
                    <a href="extra-curricular.php" class="stretched-link"></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Highlighted Experience & Projects -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Experience Snapshot -->
            <div class="col-lg-5">
                <h3 class="fw-bold mb-4 d-flex align-items-center"><i class="fas fa-building text-primary me-2"></i> Current Roles</h3>
                <div class="d-flex mb-4">
                    <div class="me-3 mt-1 text-primary"><i class="fas fa-check-circle fa-lg"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">CEO @ Globix.tech</h5>
                        <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i>Sep 2025 – Present</p>
                        <p class="small mb-0">Leading tech startup, strategic planning and software development.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="me-3 mt-1 text-primary"><i class="fas fa-check-circle fa-lg"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Founder & Director @ Mia Bari Shop</h5>
                        <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i>Jun 2020 – Present</p>
                        <p class="small mb-0">Organic food and traditional clothing e‑commerce marketplace.</p>
                    </div>
                </div>
                <!-- <div class="d-flex">
                    <div class="me-3 mt-1 text-primary"><i class="fas fa-check-circle fa-lg"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Web Developer @ Tizaraa</h5>
                        <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i>Jul 2023 – Aug 2025</p>
                        <p class="small mb-0">Developed and maintained client websites using modern tech stacks.</p>
                    </div>
                </div> -->
                <a href="job-experience.php" class="btn btn-link px-0 mt-3 fw-bold text-decoration-none">View Full Experience <i class="fas fa-arrow-right ms-1"></i></a>
            </div>

            <!-- Featured Projects -->
            <div class="col-lg-7">
                <h3 class="fw-bold mb-4 d-flex align-items-center"><i class="fas fa-laptop-code text-primary me-2"></i> Featured Projects</h3>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="card p-3 shadow-sm border-0 social-card h-100 bg-light rounded-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-globe me-2 text-primary"></i>Tizaraa IT</h6>
                            <a href="https://it.tizaraa.com/" target="_blank" class="text-decoration-none small stretched-link">Visit Website <i class="fas fa-external-link-alt ms-1"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card p-3 shadow-sm border-0 social-card h-100 bg-light rounded-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-globe me-2 text-primary"></i>Eng Alliance</h6>
                            <a href="https://eng-alliance.com/" target="_blank" class="text-decoration-none small stretched-link">Visit Website <i class="fas fa-external-link-alt ms-1"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card p-3 shadow-sm border-0 social-card h-100 bg-light rounded-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-globe me-2 text-primary"></i>Creatif BD</h6>
                            <a href="https://creatifbd.com/" target="_blank" class="text-decoration-none small stretched-link">Visit Website <i class="fas fa-external-link-alt ms-1"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card p-3 shadow-sm border-0 social-card h-100 bg-light rounded-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-globe me-2 text-primary"></i>GPDL BD</h6>
                            <a href="https://gpdl-bd.com/" target="_blank" class="text-decoration-none small stretched-link">Visit Website <i class="fas fa-external-link-alt ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Research Highlights -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h3 class="fw-bold mb-0"><i class="fas fa-microscope text-primary me-2"></i> Research Highlights</h3>
            <a href="research.php" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm d-none d-md-inline-block">View All Research</a>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card p-4 shadow-sm border-0 social-card h-100 rounded-4">
                    <span class="badge bg-success mb-3 align-self-start px-3 py-2"><i class="fas fa-check-circle me-1"></i>Published</span>
                    <h5 class="fw-bold text-dark">Reconnaissance Threats and Its Remediation</h5>
                    <p class="text-muted small mb-3">Bangladesh University | Nov 2024</p>
                    <p class="small" style="text-align: justify;">Explored network reconnaissance and mitigated risks to critical infrastructure through penetration testing and OSINT.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-4 shadow-sm border-0 social-card h-100 rounded-4 border-start border-4 border-primary">
                    <span class="badge bg-info mb-3 align-self-start px-3 py-2"><i class="fas fa-spinner fa-spin me-1"></i>Ongoing (MSc Thesis)</span>
                    <h5 class="fw-bold text-dark">AppleNet V1 (CNN Model)</h5>
                    <p class="text-muted small mb-3">Jahangirnagar University</p>
                    <p class="small" style="text-align: justify;">A robust deep learning framework achieving 99.57% accuracy in apple leaf disease detection, integrated with a Native (Bengali) Streamlit web Interface.</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-4 d-md-none">
            <a href="research.php" class="btn btn-primary rounded-pill px-4 shadow-sm">View All Research</a>
        </div>
    </div>
</section>

<!-- Modern Skills -->
<section class="py-5 mb-5 bg-white">
    <div class="container">
        <h3 class="fw-bold mb-4 text-center"><i class="fas fa-cogs text-primary me-2"></i> Technical Proficiency</h3>
        <div class="row justify-content-center text-center g-3">
            <div class="col-auto"><span class="badge bg-light text-dark border p-3 fs-6 rounded-pill shadow-sm"><i class="fab fa-python text-primary me-2"></i>Python / ML </span></div>
            <div class="col-auto"><span class="badge bg-light text-dark border p-3 fs-6 rounded-pill shadow-sm"><i class="fab fa-php text-primary me-2"></i>PHP / Laravel </span></div>
            <div class="col-auto"><span class="badge bg-light text-dark border p-3 fs-6 rounded-pill shadow-sm"><i class="fab fa-js text-primary me-2"></i>JavaScript </span></div>
            <div class="col-auto"><span class="badge bg-light text-dark border p-3 fs-6 rounded-pill shadow-sm"><i class="fas fa-database text-primary me-2"></i>MySQL </span></div>
            <div class="col-auto"><span class="badge bg-light text-dark border p-3 fs-6 rounded-pill shadow-sm"><i class="fas fa-network-wired text-primary me-2"></i>MikroTik / Networking</span></div>
            <div class="col-auto"><span class="badge bg-light text-dark border p-3 fs-6 rounded-pill shadow-sm"><i class="fas fa-brain text-primary me-2"></i>Deep Learning (CNN)</span></div>
            <div class="col-auto"><span class="badge bg-light text-dark border p-3 fs-6 rounded-pill shadow-sm"><i class="fab fa-wordpress text-primary me-2"></i>WordPress Elementor</span></div>
        </div>
    </div>
</section>

<?php include 'include/footer.php'; ?>