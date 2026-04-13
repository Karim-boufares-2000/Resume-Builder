<?php include 'includes/header.php'; ?>

<div class="container mb-5">
    <form action="generate_pdf.php" method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="accordion" id="cvAccordion">
                    <?php 
                        include 'includes/personal_info.php';
                        include 'includes/experience.php';
                        include 'includes/education.php';
                        include 'includes/skills_langs.php';
                        include 'includes/extra_info.php';
                    ?>
                </div>
            </div>

            <div class="col-lg-4">
                <?php include 'includes/sidebar.php'; ?>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>