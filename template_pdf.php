<?php
$html = '
<style>
    @page { margin: 0; padding: 0; }
    body { font-family: "amiri", sans-serif; direction: rtl; color: #333; margin: 0; }
    .sidebar { width: 30%; background: #2c3e50; color: white; height: 297mm; position: absolute; right: 0; top: 0; padding: 30px 20px; }
    .main-content { width: 62%; margin-right: 38%; padding: 40px 30px; }
    .profile-img { width: 130px; height: 130px; border-radius: 50%; border: 4px solid #3498db; margin-bottom: 15px; object-fit: cover; }
    h3.side-title { color: #3498db; border-bottom: 1px solid #555; padding-bottom: 5px; margin-top: 25px; font-size: 13pt; }
    .contact-item { font-size: 10pt; margin-bottom: 8px; color: #ecf0f1; word-wrap: break-word; }
    .contact-item a { color: #3498db; text-decoration: none; font-size: 9pt; }
    .section-title { color: #2c3e50; border-right: 5px solid #3498db; padding-right: 12px; margin-top: 25px; margin-bottom: 15px; font-size: 16pt; font-weight: bold; }
    .item-header { font-weight: bold; color: #2980b9; font-size: 12pt; margin-top: 10px; }
    .item-sub { color: #7f8c8d; font-size: 10pt; margin-bottom: 4px; }
    .item-desc { font-size: 10pt; line-height: 1.6; margin-bottom: 12px; }
    .skill-badge { display: inline-block; background: #34495e; color: white; padding: 4px 10px; border-radius: 4px; font-size: 9pt; margin: 3px; border: 1px solid #444; }
</style>

<div class="sidebar">
    <div style="text-align: center;">
        ' . $image_html . '
        <h2 style="font-size: 18pt; margin-bottom: 5px;">' . $first_name . ' ' . $last_name . '</h2>
        <p style="color: #3498db; font-weight: bold;">' . $job_title . '</p>
    </div>

    <h3 class="side-title">التواصل</h3>
    ' . (hasData($address) ? '<div class="contact-item">العنوان: ' . $address . '</div>' : '') . '
    ' . (hasData($phone) ? '<div class="contact-item">الهاتف: ' . $phone . '</div>' : '') . '
    ' . (hasData($email) ? '<div class="contact-item">الإيميل: ' . $email . '</div>' : '') . '

    ' . (hasData($linkedin) || hasData($github) || hasData($portfolio) ? '<h3 class="side-title">الروابط</h3>' : '') . '
    ' . (hasData($linkedin) ? '<div class="contact-item"><a href="' . $linkedin . '">' . $linkedin . '</a></div>' : '') . '
    ' . (hasData($github) ? '<div class="contact-item"><a href="' . $github . '">' . $github . '</a></div>' : '') . '
    ' . (hasData($portfolio) ? '<div class="contact-item"><a href="' . $portfolio . '">' . $portfolio . '</a></div>' : '') . '

  ' . (hasData($skills) ? '<h3 class="side-title">المهارات</h3>' : '') . '

    <ul style="list-style: none; padding: 0;">';

    foreach ($skills as $skill) {

        if(!empty($skill)) $html .= '<li class="contact-item">• '  . htmlspecialchars($skill) . '</li>';

    }

    $html .= '</ul>



    ' . (hasData($languages) ? '<h3 class="side-title">اللغات</h3>' : '') . '

    <ul style="list-style: none; padding: 0;">';

    foreach ($languages as $lang) {

        if(!empty($lang)) $html .= '<li class="contact-item">• ' . htmlspecialchars($lang) . '</li>';

    }

    $html .= '</ul>
    
</div>

<div class="main-content">
    ' . (hasData($summary) ? '<div class="section-title">الملخص المهني</div><p class="item-desc">' . nl2br($summary) . '</p>' : '') . '

    ' . (isset($_POST['exp_company']) && hasData($_POST['exp_company'][0]) ? '<div class="section-title">الخبرة العملية</div>' : '');
    if (isset($_POST['exp_company'])) {
        foreach ($_POST['exp_company'] as $k => $comp) {
            if (empty($comp)) continue;
            $html .= '<div class="item-header">' . htmlspecialchars($comp) . ' | ' . htmlspecialchars($_POST['exp_title'][$k] ?? '') . '</div>';
            $html .= '<div class="item-sub">' . htmlspecialchars($_POST['exp_start'][$k] ?? '') . ' - ' . htmlspecialchars($_POST['exp_end'][$k] ?? '') . '</div>';
            $html .= '<div class="item-desc">' . nl2br(htmlspecialchars($_POST['exp_desc'][$k] ?? '')) . '</div>';
        }
    }

    if (isset($_POST['edu_school']) && hasData($_POST['edu_school'][0])) {
        $html .= '<div class="section-title">المسار الدراسي</div>';
        foreach ($_POST['edu_school'] as $k => $sch) {
            if (empty($sch)) continue;
            $html .= '<div class="item-header">' . htmlspecialchars($sch) . '</div>';
            $html .= '<div class="item-sub">' . htmlspecialchars($_POST['edu_degree'][$k] ?? '') . ' | ' . htmlspecialchars($_POST['edu_year'][$k] ?? '') . '</div>';
        }
    }

    if (hasData($projects)) {
        $html .= '<div class="section-title">المشاريع</div><div class="item-desc">' . nl2br($projects) . '</div>';
    }

    if (hasData($certs)) {
        $html .= '<div class="section-title">الشهادات والدورات</div><div class="item-desc">' . nl2br($certs) . '</div>';
    }

$html .= '</div>';