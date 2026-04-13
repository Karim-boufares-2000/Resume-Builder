<div class="accordion-item section-card">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#skillsInfoSection">
            <i class="bi bi-stars me-2"></i>&nbsp; مهارات، لغات، واهتمامات
        </button>
    </h2>
    <div id="skillsInfoSection" class="accordion-collapse collapse">
        <div class="accordion-body">
            <div class="mb-4">
                <label class="form-label font-bold">المهارات التقنية</label>
                <div class="input-group mb-2">
                    <input type="text" id="skill-input" class="form-control" placeholder="مثلاً: PHP">
                    <button class="btn btn-primary" type="button" onclick="addTag('skill-input', 'skills-container', 'skills[]')">إضافة</button>
                </div>
                <div id="skills-container" class="d-flex flex-wrap gap-2"></div>
            </div>

            <div class="mb-4">
                <label class="form-label font-bold">اللغات</label>
                <div class="input-group mb-2">
                    <input type="text" id="lang-input" class="form-control" placeholder="مثلاً: الإنجليزية">
                    <button class="btn btn-primary" type="button" onclick="addTag('lang-input', 'langs-container', 'languages[]')">إضافة</button>
                </div>
                <div id="langs-container" class="d-flex flex-wrap gap-2"></div>
            </div>
        </div>
    </div>
</div>