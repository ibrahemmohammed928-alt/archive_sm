<?php require 'config.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");

// جلب التصنيفات
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title'] ?? '');
    $doc_num = $_POST['document_number'];
    $category_id = (int)$_POST['category_id'];
    $desc = $_POST['description'];
    $doc_date = $_POST['document_date'] ?? null;
    $file = $_FILES['file'];
    $file_path = '';
    
    if ($file['name']) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $file_path = 'uploads/' . time() . '_' . $file['name'];
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        move_uploaded_file($file['tmp_name'], $file_path);
    }

    // إدراج الوثيقة
    $stmt = $conn->prepare("INSERT INTO documents (title, document_number, category_id, description, document_date, file_path, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisssi", $title, $doc_num, $category_id, $desc, $doc_date, $file_path, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        header("Location: index.php?msg=تمت الإضافة بنجاح");
    } else {
        $error = "خطأ في الإضافة: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة وثيقة</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .category-selector {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin: 15px 0;
        }
        
        .category-option {
            position: relative;
            cursor: pointer;
        }
        
        .category-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }
        
        .category-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            transition: all 0.3s;
            background: white;
            text-align: center;
        }
        
        .category-option input[type="radio"]:checked + .category-label {
            border-color: var(--primary);
            background: #e3f2fd;
            transform: scale(1.05);
        }
        
        .category-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }
        
        .category-name {
            font-size: 13px;
            font-weight: 600;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <div class="breadcrumbs">
        <a href="index.php">الرئيسية</a>
        <span>/</span>
        <a href="index.php">الوثائق</a>
        <span>/</span>
        <span>إضافة وثيقة</span>
    </div>
    <main>
        <?php 
        if (isset($error)) echo "<p class='error'>$error</p>"; 
        if (isset($_GET['msg'])) echo "<div class='toast' style='border-right-color: var(--success);'><strong>✓</strong> " . htmlspecialchars($_GET['msg']) . "</div>";
        ?>
        <form method="POST" enctype="multipart/form-data" class="form">
            <h3>📄 إضافة وثيقة جديدة</h3>
            
            <div class="form-group">
                <label>📌 عنوان الوثيقة</label>
                <input type="text" name="title" placeholder="أدخل عنوان الوثيقة" required>
            </div>
            
            <div class="form-group">
                <label>🔢 رقم الوثيقة</label>
                <input type="text" name="document_number" placeholder="أدخل رقم الوثيقة" required>
            </div>
            
            <div class="form-group">
                <label>📂 اختر التصنيف <span style="color: red;">*</span></label>
                <div class="category-selector">
                    <?php 
                    $categories->data_seek(0); // إعادة تعيين المؤشر
                    while ($cat = $categories->fetch_assoc()): 
                    ?>
                        <div class="category-option">
                            <input type="radio" name="category_id" id="cat_<?php echo $cat['id']; ?>" value="<?php echo $cat['id']; ?>" required>
                            <label for="cat_<?php echo $cat['id']; ?>" class="category-label" style="border-right: 3px solid <?php echo htmlspecialchars($cat['color']); ?>">
                                <span class="category-icon"><?php echo htmlspecialchars($cat['icon']); ?></span>
                                <span class="category-name"><?php echo htmlspecialchars($cat['name']); ?></span>
                            </label>
                        </div>
                    <?php endwhile; ?>
                </div>
                <small style="color: var(--gray); display: block; margin-top: 8px;">
                    لا تجد التصنيف المناسب؟ <a href="manage_categories.php" style="color: var(--primary);">أضف تصنيف جديد</a>
                </small>
            </div>
            
            <div class="form-group">
                <label>📅 تاريخ الوثيقة</label>
                <input type="date" name="document_date" placeholder="تاريخ الوثيقة" style="padding: 14px 18px;">
            </div>
            
            <div class="form-group">
                <label>📝 الوصف (اختياري)</label>
                <textarea name="description" placeholder="أدخل وصف الوثيقة" rows="4"></textarea>
            </div>
            
            <div class="form-group">
                <label>📎 الملف</label>
                <input type="file" name="file" id="file_input" accept=".pdf,.doc,.docx,.jpg,.png" style="padding: 10px;">
                <small style="color: var(--gray); display: block; margin-top: 5px;">يمكن رفع ملفات PDF, DOC, DOCX, JPG, PNG</small>
                <div id="ocr_status" style="margin-top: 10px; color: var(--primary);"></div>
            </div>
            
            <button type="submit" class="btn btn-primary">✅ إضافة الوثيقة</button>
        </form>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script>
        document.getElementById('file_input').addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            const ext = file.name.split('.').pop().toLowerCase();
            if (!['jpg', 'jpeg', 'png'].includes(ext)) return;
            const statusDiv = document.getElementById('ocr_status');
            statusDiv.textContent = 'جاري استخراج النص من الصورة...';
            const formData = new FormData();
            formData.append('file', file);
            fetch('ocr_process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    statusDiv.textContent = 'خطأ: ' + data.error;
                } else {
                    if (data.document_number) {
                        document.querySelector('input[name="document_number"]').value = data.document_number;
                    }
                    if (data.document_date) {
                        document.querySelector('input[name="document_date"]').value = data.document_date;
                    }
                    statusDiv.textContent = 'تم استخراج المعلومات تلقائياً.';
                }
            })
            .catch(error => {
                document.getElementById('ocr_status').textContent = 'خطأ في الاتصال.';
                console.error('Error:', error);
            });
        });
    </script>
</body>
</html>
