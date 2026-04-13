<?php
// 1. استيراد الإعدادات والبيانات
require_once 'config_pdf.php';

// 2. استيراد القالب التصميمي (سيتم ملء متغير $html)
require_once 'template_pdf.php';

// 3. توليد ملف الـ PDF
try {
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8', 
        'format' => 'A4', 
        'default_font' => 'amiri',
        'margin_left' => 0, 'margin_right' => 0, 'margin_top' => 0, 'margin_bottom' => 0
    ]);

    $mpdf->SetDirectionality('rtl');
    $mpdf->WriteHTML($html);
    
    $pdf_name = "CV_" . ($first_name ?: 'User') . ".pdf";
    $mpdf->Output($pdf_name, 'D');

} catch (\Mpdf\MpdfException $e) {
    echo "خطأ في إنشاء ملف PDF: " . $e->getMessage();
}