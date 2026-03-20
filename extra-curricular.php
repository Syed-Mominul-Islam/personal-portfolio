<?php
$pageTitle = "Extra Curricular – Syed Mominul Islam";
$metaDescription = "Certificates, awards, and social service activities of Syed Mominul Islam.";
include 'include/header.php';
?>

<section class="py-5">
    <div class="container">
        <h1 class="mb-5"><i class="fas fa-medal me-3"></i>Extra Curricular Activities</h1>

        <!-- Certificates Gallery -->
        <h3 class="mb-4">📜 Certificates & Awards</h3>
        <div class="row g-4">
            <?php
            // Simulate 15 certificate entries (you can replace with database or array)
            $certificates = [
                ['title' => 'BUET Robo Carnival 2023', 'desc' => 'Runners‑up, project presentation & firefighters', 'pdf' => 'assets/files/BUET Syed Mominul Islam.pdf'],
                ['title' => 'itech_Expo IUBAT 2022', 'desc' => 'Oil‑free motorcycle & plastic project', 'pdf' => 'assets/files/IUBAT Syed Mominul Islam_4.pdf'],
                ['title' => 'BEC Robo mania 2023, BUBT EEE Club', 'desc' => 'Participation certificate', 'pdf' => 'assets/files/BUBT Syed Mominul Islam_3.pdf'],
                ['title' => 'Wordpress malware removal and Hack website recovery from Udemy', 'desc' => 'Outstanding performance', 'pdf' => 'assets/files/malware remove from website.pdf'],
                ['title' => 'Volunteer Appreciation', 'desc' => 'Food distribution drive', 'img' => 'assets/files/Syed Mominul Islam_s volunteer Certificate .png'],
                ['title' => 'Master git and github from Udemy', 'desc' => 'Outstanding performance', 'pdf' => 'assets/files/GitHub udmy Certificate.pdf'],
                ['title' => 'CERTIFICATE of ETHICAL HACKING from CMBD', 'desc' => 'Outstanding performance', 'pdf' => 'assets/files/ethical hacking.pdf'],
                ['title' => 'English Spoken Certificate', 'desc' => 'Outstanding performance', 'pdf' => 'assets/files/DLI English Certificate.pdf'],
                ['title' => 'Certificate of Publication about MikroTik', 'desc' => 'Outstanding performance', 'pdf' => 'assets/files/Certificate of Publication.pdf'],
                ['title' => 'WORDPRESS & ECOMMERCE from CMBD', 'desc' => 'Outstanding performance', 'pdf' => 'assets/files/CMBD certificate.pdf'],
            ];
            foreach ($certificates as $cert) {
                $pdfPath = isset($cert['pdf']) ? addslashes($cert['pdf']) : '';
                $imgPath = isset($cert['img']) ? addslashes($cert['img']) : '';
                
                echo '<div class="col-md-4 col-sm-6 mb-4">';
                echo '<div class="card gallery-item h-100" data-bs-toggle="modal" data-bs-target="#certModal" style="cursor: pointer;" onclick="populateModal(\'' . addslashes($cert['title']) . '\', \'' . addslashes($cert['desc']) . '\', \'' . $pdfPath . '\', \'' . $imgPath . '\')">';
                echo '<div class="card-body text-center d-flex flex-column">';
                
                echo '<div class="mb-3 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 120px;">';
                echo '<i class="fas fa-certificate fa-3x text-primary"></i>';
                echo '</div>';
                
                echo '<h6>' . htmlspecialchars($cert['title']) . '</h6>';
                echo '<p class="small text-muted mt-auto mb-2">' . htmlspecialchars($cert['desc']) . '</p>';
                
                if ($pdfPath) {
                    echo '<div class="mt-2"><span class="badge bg-danger"><i class="fas fa-file-pdf me-1"></i> View PDF</span></div>';
                } elseif ($imgPath) {
                    echo '<div class="mt-2"><span class="badge bg-primary"><i class="fas fa-image me-1"></i> View Image</span></div>';
                }
                
                echo '</div></div></div>';
            }
            ?>
        </div>

        <!-- Social Service Activities (Facebook posts) -->
        <h3 class="mt-5 mb-4">🤝 Social Service Activities</h3>
        <div class="row g-4">
            <!-- Peace Foundation Iftar Event -->
            <div class="col-md-6">
                <div class="card p-3 h-100 shadow-sm border-0 social-card">
                    <h5 class="text-primary mb-3"><i class="fas fa-hand-holding-heart me-2"></i>Peace Foundation Ramadan Iftar</h5>
                    <p class="small text-muted mb-3" style="text-align: justify;">
                        We run a charity organization called Peace Foundation to the best of our ability. We have been raised with philanthropic thoughts since childhood as a family. We have built this organization based on that. Through this organization, we help different people at different times.
                        <br><br>
                        <strong>April 17, 2024. 27th Ramadan.</strong> A blessed moment. On this day we organize Iftar for about 200 to 300 people. Unfortunately, the stormy weather temporarily halted our event. After the weather is fine, we can complete our activities safely and deliver the food to the people.
                    </p>
                    <div class="mb-3">
                        <a href="https://web.facebook.com/watch/?v=7662862857067108" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm"><i class="fab fa-facebook me-2"></i>Watch Video on Facebook</a>
                    </div>
                    <div class="ratio ratio-16x9 bg-light mt-auto rounded overflow-hidden shadow-sm">
                        <iframe src="https://www.facebook.com/plugins/video.php?height=314&href=https%3A%2F%2Fweb.facebook.com%2Fwatch%2F%3Fv%3D7662862857067108&show_text=false&width=560&t=0" width="560" height="314" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowFullScreen="true"></iframe>
                    </div>
                </div>
            </div>

            <!-- Peace Foundation Winter Relief -->
            <div class="col-md-6">
                <div class="card p-3 h-100 shadow-sm border-0 social-card">
                    <h5 class="text-primary mb-3"><i class="fas fa-snowflake me-2"></i>Peace Foundation Winter Relief</h5>
                    <p class="small text-muted mb-3" style="text-align: justify;">
                        <strong>December 31, 2022.</strong> Extreme severity of winter. Common people are struggling to get the necessary equipment to fight the cold. It was then that the Peace Foundation came to the side of the people as much as they could. Blankets are given as gifts to the people of the village.
                    </p>
                    <div class="mb-3">
                        <a href="https://web.facebook.com/photo/?fbid=182123877758734&set=pcb.182124174425371&_rdc=1&_rdr" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm"><i class="fab fa-facebook me-2"></i>View Event Photos on Facebook</a>
                    </div>
                    <div class="ratio ratio-16x9 bg-light mt-auto rounded d-flex align-items-center justify-content-center shadow-sm" style="overflow: hidden; background-image: url('assets/images/profile.jpg'); background-size: cover; background-position: center;">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.5);">
                            <a href="https://web.facebook.com/photo/?fbid=182123877758734&set=pcb.182124174425371&_rdc=1&_rdr" target="_blank" class="text-white text-decoration-none">
                                <i class="fas fa-external-link-alt fa-2x mb-2 d-block text-center"></i>
                                <span>Click to view photo album</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COVID-19 Food Distribution -->
            <div class="col-md-6">
                <div class="card p-3 h-100 shadow-sm border-0 social-card">
                    <h5 class="text-primary mb-3"><i class="fas fa-utensils me-2"></i>COVID-19 Food Distribution</h5>
                    <p class="small text-muted mb-3" style="text-align: justify;">
                        <strong>July 26, 2020.</strong> It is a very difficult situation. There is a panic among people due to covid-19. Everything is shut down. People on the side of the road are starving. We arranged some food for them and distributed it among them myself.
                    </p>
                    <div class="mb-3">
                        <a href="https://www.youtube.com/shorts/5hiqKUyXqoA" target="_blank" class="btn btn-sm btn-outline-danger shadow-sm"><i class="fab fa-youtube me-2"></i>Watch on YouTube</a>
                    </div>
                    <div class="ratio ratio-16x9 bg-light mt-auto rounded overflow-hidden shadow-sm d-flex justify-content-center">
                        <iframe width="315" height="560" src="https://www.youtube.com/embed/5hiqKUyXqoA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style="max-width: 100%;"></iframe>
                    </div>
                </div>
            </div>

            <!-- August 2024 Flood Relief -->
            <div class="col-md-6">
                <div class="card p-3 h-100 shadow-sm border-0 social-card">
                    <h5 class="text-primary mb-3"><i class="fas fa-water me-2"></i>August 2024 Flood Relief</h5>
                    <p class="small text-muted mb-3" style="text-align: justify;">
                        <strong>August 21, 2024.</strong> A terrible flood arose towards the end of August. Although various areas of Bangladesh were affected, especially Comilla, Noakhali, Feni, Rangamati were flooded more. We tried to stand by the people there with gifts. It is really difficult/almost impossible to reach the remote areas with food. Under the guidance/supervision of the CO of Comilla Cantonment #Colonel_Ashraf_Saheb and with the help of the army brothers, we were able to complete this impossible task and reach the people in the remote areas with 16-17 necessary ingredients including drinking water, candle, Food etc.
                    </p>
                    <div class="mb-3">
                        <a href="https://web.facebook.com/syedmominulislam2001/posts/3888402768106811?_rdc=1&_rdr" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm mb-1"><i class="fab fa-facebook me-2"></i>View Photos</a>
                        <a href="https://web.facebook.com/watch/?v=1554430925455470&ref=sharing&_rdc=1&_rdr#" target="_blank" class="btn btn-sm btn-outline-danger shadow-sm mb-1"><i class="fas fa-video me-2"></i>Watch Video</a>
                    </div>
                    <div class="ratio ratio-16x9 bg-light mt-auto rounded overflow-hidden shadow-sm">
                        <iframe src="https://www.facebook.com/plugins/video.php?height=314&href=https%3A%2F%2Fweb.facebook.com%2Fwatch%2F%3Fv%3D1554430925455470&show_text=false&width=560&t=0" width="560" height="314" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowFullScreen="true"></iframe>
                    </div>
                </div>
            </div>

            <!-- Rajdhani Cleanliness Program -->
            <div class="col-md-6">
                <div class="card p-3 h-100 shadow-sm border-0 social-card">
                    <h5 class="text-primary mb-3"><i class="fas fa-broom me-2"></i>Rajdhani Cleanliness Program</h5>
                    <p class="small text-muted mb-3" style="text-align: justify;">
                        <strong>August 07, 2024.</strong> Charm Limited, Tizaraa, and Pioneer Group jointly organized the Rajdhani Cleanliness Program on August 7 and 8 in the light of the slogan 'We are in the work of the country in the cleanliness of the country, in the independent spirit.'
                    </p>
                    <div class="mb-3">
                        <a href="https://www.jagonews24.com/miscellaneous/news/960273" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm"><i class="fas fa-newspaper me-2"></i>Read Full Article on Jago News 24</a>
                    </div>
                    <div class="ratio ratio-16x9 bg-light mt-auto rounded d-flex align-items-center justify-content-center shadow-sm" style="overflow: hidden; background-image: url('assets/images/profile.jpg'); background-size: cover; background-position: center;">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.6);">
                            <a href="https://www.jagonews24.com/miscellaneous/news/960273" target="_blank" class="text-white text-decoration-none">
                                <i class="fas fa-external-link-alt fa-2x mb-2 d-block text-center"></i>
                                <span>Click to read article</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book Reading Encouragement -->
            <div class="col-md-6">
                <div class="card p-3 h-100 shadow-sm border-0 social-card">
                    <h5 class="text-primary mb-3"><i class="fas fa-book-open me-2"></i>Encouraging Reading Habits</h5>
                    <p class="small text-muted mb-3" style="text-align: justify;">
                        <strong>July 01, 2023.</strong> One of the best gifts in the world is the gift of books, which will change people inside and out. And people who change in this right and beautiful way will play a role in bringing about a beautiful change in the country and the world. A social organization, where work is done for the benefit of people. How to increase the quality of education in society? How to work to protect the environment? Always works to increase social awareness. I belong to this organization. In this context, we provide some valuable books. <br>
                        <em>"Read more books. Encourage others to read books."</em>
                    </p>
                    <div class="mb-3">
                        <a href="https://web.facebook.com/permalink.php?story_fbid=206104099068700&id=100090073320459&_rdc=1&_rdr#" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm"><i class="fab fa-facebook me-2"></i>View Post on Facebook</a>
                    </div>
                    <div class="ratio ratio-16x9 bg-light mt-auto rounded d-flex align-items-center justify-content-center shadow-sm" style="overflow: hidden; background-image: url('assets/images/profile.jpg'); background-size: cover; background-position: center 30%;">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.6);">
                            <a href="https://web.facebook.com/permalink.php?story_fbid=206104099068700&id=100090073320459&_rdc=1&_rdr#" target="_blank" class="text-white text-decoration-none">
                                <i class="fas fa-external-link-alt fa-2x mb-2 d-block text-center"></i>
                                <span>Click to view specific post & photos</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sunamganj Flood Relief 2022 -->
            <div class="col-md-6">
                <div class="card p-3 h-100 shadow-sm border-0 social-card">
                    <h5 class="text-primary mb-3"><i class="fas fa-life-ring me-2"></i>Sunamganj Flood Relief 2022</h5>
                    <p class="small text-muted mb-3" style="text-align: justify;">
                        <strong>June 27, 2022.</strong> Tahirpur upazila of Sunamganj District in Sylhet Division of Bangladesh was hit by a severe flood situation. About 70 to 75 percent sink under water. Affected 4.2 million and displace 90,000. <br><br>
                        Then while studying in the university, me and my friends formed a fund and helped there as much as we could. We provide various essential medical supplies including water purification tablets, food saline, etc. Also, we provide one meal to people in a shelter.
                    </p>
                    <div class="mb-3">
                        <a href="https://web.facebook.com/shariar.hossenimran.9/posts/776512176676958?_rdc=1&_rdr#" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm mb-1"><i class="fab fa-facebook me-2"></i>View Post 1</a>
                        <a href="https://web.facebook.com/shariar.hossenimran.9/posts/777920216536154?_rdc=1&_rdr#" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm mb-1"><i class="fab fa-facebook me-2"></i>View Post 2</a>
                    </div>
                    <div class="ratio ratio-16x9 bg-light mt-auto rounded d-flex align-items-center justify-content-center shadow-sm" style="overflow: hidden; background-image: url('assets/images/profile.jpg'); background-size: cover; background-position: center;">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.6);">
                            <a href="https://web.facebook.com/shariar.hossenimran.9/posts/776512176676958?_rdc=1&_rdr#" target="_blank" class="text-white text-decoration-none">
                                <i class="fas fa-external-link-alt fa-2x mb-2 d-block text-center"></i>
                                <span>Click to view photos</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add more as needed -->
        </div>
    </div>
</section>

<!-- Certificate Modal (Bootstrap) -->
<div class="modal fade" id="certModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="certModalTitle">Certificate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="certModalIcon">
                    <i class="fas fa-image fa-5x text-secondary mb-3"></i>
                </div>
                <p id="certModalDesc" class="mb-4">Description</p>
                <div id="certModalPdfContainer" style="display:none; height: 60vh;">
                    <iframe id="certModalPdf" src="" width="100%" height="100%" frameborder="0"></iframe>
                </div>
                <div id="certModalImgContainer" style="display:none;">
                    <img id="certModalImg" src="" class="img-fluid rounded" alt="Certificate Image">
                </div>
                <div id="certModalDownload" style="display:none; margin-top:15px;">
                    <a id="certModalDownloadLink" href="" target="_blank" class="btn btn-primary">Open / Download Document</a>
                </div>
                <!-- You can add actual image here -->
            </div>
        </div>
    </div>
</div>

<script>
function populateModal(title, desc, pdfPath, imgPath) {
    document.getElementById('certModalTitle').innerText = title;
    document.getElementById('certModalDesc').innerText = desc;
    
    var iconContainer = document.getElementById('certModalIcon');
    var pdfContainer = document.getElementById('certModalPdfContainer');
    var pdfIframe = document.getElementById('certModalPdf');
    var imgContainer = document.getElementById('certModalImgContainer');
    var imgElement = document.getElementById('certModalImg');
    var downloadContainer = document.getElementById('certModalDownload');
    var downloadLink = document.getElementById('certModalDownloadLink');
    
    // Reset displays
    iconContainer.style.display = 'none';
    pdfContainer.style.display = 'none';
    imgContainer.style.display = 'none';
    downloadContainer.style.display = 'none';
    pdfIframe.src = '';
    imgElement.src = '';
    downloadLink.href = '';
    
    if (pdfPath && pdfPath.trim() !== '') {
        pdfContainer.style.display = 'block';
        pdfIframe.src = pdfPath;
        downloadContainer.style.display = 'block';
        downloadLink.href = pdfPath;
    } else if (imgPath && imgPath.trim() !== '') {
        imgContainer.style.display = 'block';
        imgElement.src = imgPath;
        downloadContainer.style.display = 'block';
        downloadLink.href = imgPath;
    } else {
        iconContainer.style.display = 'block';
    }
}
</script>

<?php include 'include/footer.php'; ?>