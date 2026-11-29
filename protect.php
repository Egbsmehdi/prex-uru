<?php
// يمكنك إضافة شروط هنا، مثلاً عدم تطبيق الحماية على المدير
$enable_protection = true;
?>

<?php if ($enable_protection): ?>
<script>
(function() {
    // 1) منع القائمة اليمنى (Right Click)
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });

    // 2) منع اختصارات لوحة المفاتيح
    document.addEventListener('keydown', function(e) {
        // F12
        if (e.key === 'F12' || e.keyCode === 123) {
            e.preventDefault();
            return false;
        }
        // Ctrl+Shift+I  /  Ctrl+Shift+J  /  Ctrl+Shift+C
        if (e.ctrlKey && e.shiftKey && ['I','J','C','i','j','c'].includes(e.key)) {
            e.preventDefault();
            return false;
        }
        // Ctrl+U (عرض المصدر)
        if (e.ctrlKey && (e.key === 'u' || e.key === 'U')) {
            e.preventDefault();
            return false;
        }
        // Ctrl+S (حفظ الصفحة)
        if (e.ctrlKey && (e.key === 's' || e.key === 'S')) {
            e.preventDefault();
            return false;
        }
    });

    // 3) كشف فتح DevTools عبر تغيّر حجم النافذة
    let threshold = 160;
    setInterval(function() {
        const widthDiff  = window.outerWidth  - window.innerWidth;
        const heightDiff = window.outerHeight - window.innerHeight;
        if (widthDiff > threshold || heightDiff > threshold) {
            document.body.innerHTML = 
                '<div style="text-align:center;padding:50px;font-family:Arial;">' +
                '<h1>⚠️ تم اكتشاف أدوات المطور</h1>' +
                '<p>الرجاء إغلاق أدوات المطور للمتابعة.</p></div>';
        }
    }, 1000);

    // 4) تعطيل console (اختياري)
    // console.log = function(){};
})();
</script>
<?php endif; ?>