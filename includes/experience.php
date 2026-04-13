<div class="accordion-item section-card">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#workInfo">
            <i class="bi bi-briefcase me-2"></i>&nbsp; المسار المهني (الخبرات)
        </button>
    </h2>
    <div id="workInfo" class="accordion-collapse collapse">
        <div class="accordion-body" id="experience-container">
            <div class="experience-item border p-3 mb-3 bg-light rounded">
                <input type="text" name="exp_company[]" class="form-control mb-2" placeholder="الشركة">
                <input type="text" name="exp_title[]" class="form-control mb-2" placeholder="المسمى الوظيفي">
                <div class="row g-2 mb-2">
                    <div class="col"><input type="text" name="exp_start[]" class="form-control" placeholder="البدء (شهر/سنة)"></div>
                    <div class="col"><input type="text" name="exp_end[]" class="form-control" placeholder="الانتهاء (أو الحالي)"></div>
                </div>
                <textarea name="exp_desc[]" class="form-control" placeholder="وصف المهام"></textarea>
            </div>
            <button type="button" class="btn btn-outline-primary btn-add" onclick="addItem('experience-container', 'exp')">
                <i class="bi bi-plus-circle"></i> إضافة خبرة أخرى
            </button>
        </div>
    </div>
</div>