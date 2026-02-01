-- تحديث قاعدة البيانات لإضافة نظام تصنيفات محسّن

-- إنشاء جدول التصنيفات
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    color VARCHAR(7) DEFAULT '#3498db',
    icon VARCHAR(50) DEFAULT '📁',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- تعديل جدول الوثائق لاستخدام معرف التصنيف
ALTER TABLE documents 
ADD COLUMN category_id INT AFTER category,
ADD FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL;

-- إدراج بعض التصنيفات الافتراضية
INSERT INTO categories (name, description, color, icon) VALUES 
('مراسلات رسمية', 'جميع المراسلات والخطابات الرسمية', '#3498db', '📧'),
('عقود واتفاقيات', 'العقود والاتفاقيات القانونية', '#2ecc71', '📋'),
('تقارير مالية', 'التقارير والبيانات المالية', '#e74c3c', '💰'),
('قرارات إدارية', 'القرارات والمذكرات الإدارية', '#9b59b6', '⚖️'),
('شهادات ووثائق', 'الشهادات والوثائق الرسمية', '#f39c12', '🎓'),
('محاضر اجتماعات', 'محاضر الاجتماعات واللجان', '#1abc9c', '📝'),
('سجلات موظفين', 'ملفات وسجلات الموظفين', '#34495e', '👥'),
('فواتير ومشتريات', 'الفواتير وأوامر الشراء', '#e67e22', '🧾'),
('مشاريع', 'وثائق المشاريع والخطط', '#16a085', '🚀'),
('أخرى', 'وثائق متنوعة', '#95a5a6', '📄');
