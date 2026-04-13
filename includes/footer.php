<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // دالة إضافة الحقول الديناميكية (الخبرة والتعليم)
    function addItem(containerId, type) {
        const container = document.getElementById(containerId);
        const div = document.createElement('div');
        div.className = (type === 'exp' ? 'experience-item' : 'education-item') + ' border p-3 mb-3 bg-light rounded';
        
        if (type === 'exp') {
            div.innerHTML = `... (كود الخبرة) ...`;
        } else {
            div.innerHTML = `... (كود التعليم) ...`;
        }
        container.insertBefore(div, container.lastElementChild);
    }

    // دالة إضافة الـ Tags (المهارات واللغات)
    function addTag(inputId, containerId, hiddenName) {
        const input = document.getElementById(inputId);
        const container = document.getElementById(containerId);
        const val = input.value.trim();
        if (val !== "") {
            const wrapper = document.createElement('div');
            wrapper.className = 'badge bg-secondary d-flex align-items-center p-2';
            wrapper.innerHTML = `${val} <input type="hidden" name="${hiddenName}" value="${val}"> <i class="bi bi-x-circle ms-2" style="cursor:pointer" onclick="this.parentElement.remove()"></i>`;
            container.appendChild(wrapper);
            input.value = "";
        }
    }
    </script>
    <script>
function addItem(containerId, type) {
    // 1. العثور على الحاوية التي سنضيف فيها (مثلاً: experience-container)
    const container = document.getElementById(containerId);
    
    // 2. إنشاء عنصر div جديد لوضع الحقول بداخله
    const div = document.createElement('div');
    
    if (type === 'exp') {
        div.className = 'experience-item border p-3 mb-3 bg-light rounded';
        div.innerHTML = `
            <input type="text" name="exp_company[]" class="form-control mb-2" placeholder="الشركة">
            <input type="text" name="exp_title[]" class="form-control mb-2" placeholder="المسمى الوظيفي">
            <div class="row g-2 mb-2">
                <div class="col"><input type="text" name="exp_start[]" class="form-control" placeholder="البدء (شهر/سنة)"></div>
                <div class="col"><input type="text" name="exp_end[]" class="form-control" placeholder="الانتهاء (أو الحالي)"></div>
            </div>
            <textarea name="exp_desc[]" class="form-control" placeholder="وصف المهام"></textarea>
            <button type="button" class="btn btn-danger btn-sm mt-2" onclick="this.parentElement.remove()">
                <i class="bi bi-trash"></i> حذف هذه الخبرة
            </button>
        `;
    } else if (type === 'edu') {
        div.className = 'education-item border p-3 mb-3 bg-light rounded';
        div.innerHTML = `
            <input type="text" name="edu_school[]" class="form-control mb-2" placeholder="الجامعة / المعهد">
            <input type="text" name="edu_degree[]" class="form-control mb-2" placeholder="الدرجة العلمية">
            <input type="text" name="edu_year[]" class="form-control" placeholder="سنة التخرج">
            <button type="button" class="btn btn-danger btn-sm mt-2" onclick="this.parentElement.remove()">
                <i class="bi bi-trash"></i> حذف
            </button>
        `;
    }
    
    // 3. إدراج العنصر الجديد "قبل" زر الإضافة مباشرة
    // الزر هو آخر عنصر في الـ container (container.lastElementChild)
    container.insertBefore(div, container.lastElementChild);
}
</script>
</body>
</html>