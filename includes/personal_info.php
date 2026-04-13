<div class="accordion-item section-card">
    <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#personalInfo">
            <i class="bi bi-person-circle me-2"></i>&nbsp; المعلومات الشخصية والاتصال
        </button>
    </h2>
    <div id="personalInfo" class="accordion-collapse collapse show">
        <div class="accordion-body row g-3">
            <div class="col-md-6">
                <label class="form-label">الاسم الأول</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">اللقب</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">المسمى الوظيفي</label>
                <input type="text" name="job_title" class="form-control" placeholder="مثلاً: مهندس برمجيات">
            </div>
            <div class="col-md-6">
                <label class="form-label">الصورة الشخصية</label>
                <input type="file" name="profile_img" class="form-control" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">رقم الهاتف</label>
                <input type="tel" name="phone" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">العنوان</label>
                <input type="text" name="address" class="form-control" placeholder="المدينة، الدولة">
            </div>
            <div class="col-12">
                <label class="form-label">الروابط (LinkedIn / GitHub / Portfolio)</label>
                <div class="row g-2">
                    <div class="col-md-4"><input type="url" name="linkedin" class="form-control" placeholder="LinkedIn URL"></div>
                    <div class="col-md-4"><input type="url" name="github" class="form-control" placeholder="GitHub URL"></div>
                    <div class="col-md-4"><input type="url" name="portfolio" class="form-control" placeholder="Portfolio URL"></div>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">نبذة شخصية (Brief)</label>
                <textarea name="summary" class="form-control" rows="3" placeholder="تحدث عن نفسك بإيجاز..."></textarea>
            </div>
        </div>
    </div>
</div>