function printTable(tableName) {
    // البحث عن الجدول باستخدام الاسم
    const table = document.querySelector(`table[name="${tableName}"]`);
    if (!table) {
        alert('الجدول غير موجود!');
        return;
    }

    // الحصول على النص من وسم <h3>
    const pTitle = document.querySelector('p3')?.innerText || 'تقرير';

    // إنشاء محتوى HTML جديد للطباعة
    const printContent = `
        <html>
            <head>
                <title>تقرير للطباعة</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    th, td {
                        border: 1px solid #000;
                        padding: 8px;
                        text-align: right;
                    }
                    .report-title {
                        text-align: center;
                        margin-bottom: 20px;
                    }
                </style>
            </head>
            <body>
                <div class="report-title">
                    <h1>تقرير: ${pTitle}</h1>
                </div>
                ${table.outerHTML}
            </body>
        </html>
    `;

    // فتح نافذة جديدة وكتابة المحتوى فيها
    const printWindow = window.open('', '_blank');
    printWindow.document.write(printContent);
    printWindow.document.close();

    // طباعة المحتوى
    printWindow.print();
}