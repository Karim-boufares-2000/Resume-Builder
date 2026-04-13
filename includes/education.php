<div class="accordion-item section-card">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eduInfo">
            <i class="bi bi-mortarboard me-2"></i>&nbsp; المسار الدراسي (التعليم)
        </button>
    </h2>
    <div id="eduInfo" class="accordion-collapse collapse">
        <div class="accordion-body" id="education-container">
            <div class="education-item border p-3 mb-3 bg-light rounded">
                <input type="text" name="edu_school[]" class="form-control mb-2" placeholder="الجامعة / المعهد">
                <input type="text" name="edu_degree[]" class="form-control mb-2" placeholder="الدرجة العلمية">
                <input type="text" name="edu_year[]" class="form-control" placeholder="سنة التخرج">
            </div>
            <button type="button" class="btn btn-outline-primary btn-add" onclick="addItem('education-container', 'edu')">
                <i class="bi bi-plus-circle"></i> إضافة تعليم آخر
            </button>
        </div>
    </div>
</div>