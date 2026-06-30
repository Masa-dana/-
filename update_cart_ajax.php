<?php
session_start();

// تأكيد إرسال الاستجابة بصيغة JSON الذكية
header('Content-Type: application/json');

// التأكد من وصول معرف المنتج والعملية المطلوبة
if (isset($_GET['id']) && isset($_GET['action'])) {
    $product_id = intval($_GET['id']);
    $action = $_GET['action'];

    // التأكد من أن السلة مفعّلة وموجودة
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // فحص العملية المطلوبة: زيادة أم نقصان
    if (isset($_SESSION['cart'][$product_id])) {
        if ($action === 'plus') {
            $_SESSION['cart'][$product_id]++;
        } elseif ($action === 'minus') {
            $_SESSION['cart'][$product_id]--;
            
            // إذا وصلت الكمية إلى صفر أو أقل، يتم حذف المنتج تماماً من السلة
            if ($_SESSION['cart'][$product_id] <= 0) {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        
        // إرجاع نتيجة النجاح لـ JavaScript في صفحة الـ index
        echo json_with_status(true);
        exit;
    }
}

// في حال وجود أي خطأ أو معاملات ناقصة
echo json_with_status(false);
exit;

// دالة مساعدة لتوليد نص الـ JSON
function json_with_status($status) {
    return json_encode(['success' => $status]);
}