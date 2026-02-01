<?php 
require 'config.php';
requirePermission('can_add'); // يحتاج صلاحية إضافة لإدارة التصنيفات

// معالجة إضافة تصنيف جديد
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $color = $_POST['color'] ?? '#3498db';
        $icon = $_POST['icon'] ?? '📁';
        
        $stmt = $conn->prepare("INSERT INTO categories (name, description, color, icon, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $description, $color, $icon, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $success = "تمت إضافة التصنيف بنجاح";
        } else {
            $error = "خطأ في الإضافة: " . $conn->error;
        }
    } 
    elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $color = $_POST['color'];
        $icon = $_POST['icon'];
        
        $stmt = $conn->prepare("UPDATE categories SET name=?, description=?, color=?, icon=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $description, $color, $icon, $id);
        
        if ($stmt->execute()) {
            $success = "تم تحديث التصنيف بنجاح";
        } else {
            $error = "خطأ في التحديث";
        }
    }
    elseif ($_POST['action'] == 'delete') {
        $id = (int)$_POST['id'];
        
        // التحقق من عدم وجود وثائق مرتبطة
        $check = $conn->query("SELECT COUNT(*) as cnt FROM documents WHERE category_id = $id");
        $row = $check->fetch_assoc();
        
        if ($row['cnt'] > 0) {
            $error = "لا يمكن حذف التصنيف لأنه يحتوي على {$row['cnt']} وثيقة";
        } else {
            $conn->query("DELETE FROM categories WHERE id = $id");
            $success = "تم حذف التصنيف بنجاح";
        }
    }
}

// جلب جميع التصنيفات مع عدد الوثائق
$categories = $conn->query("
    SELECT c.*, 
           COUNT(d.id) as doc_count,
           u.full_name as created_by_name
    FROM categories c
    LEFT JOIN documents d ON c.id = d.category_id
    LEFT JOIN users u ON c.created_by = u.id
    GROUP BY c.id
    ORDER BY c.name ASC
");

?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة التصنيفات</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .category-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-right: 4px solid;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        
        .category-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .category-icon {
            font-size: 32px;
            line-height: 1;
        }
        
        .category-name {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            flex: 1;
        }
        
        .category-count {
            background: #ecf0f1;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            color: #7f8c8d;
        }
        
        .category-description {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .category-actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #ecf0f1;
        }
        
        .category-actions button,
        .category-actions a {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-view {
            background: #3498db;
            color: white;
        }
        
        .btn-edit {
            background: #f39c12;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-view:hover { background: #2980b9; }
        .btn-edit:hover { background: #e67e22; }
        .btn-delete:hover { background: #c0392b; }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .color-picker-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
            margin: 15px 0;
        }
        
        .color-option {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 8px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .color-option:hover {
            transform: scale(1.1);
        }
        
        .color-option.selected {
            border-color: #2c3e50;
            transform: scale(1.15);
        }
        
        .icon-picker-grid {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 8px;
            margin: 15px 0;
        }
        
        .icon-option {
            font-size: 28px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            border-radius: 8px;
            border: 2px solid transparent;
            transition: all 0.3s;
        }
        
        .icon-option:hover {
            background: #ecf0f1;
        }
        
        .icon-option.selected {
            border-color: #3498db;
            background: #e3f2fd;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <div class="breadcrumbs">
        <a href="index.php">الرئيسية</a>
        <span>/</span>
        <span>إدارة التصنيفات</span>
    </div>
    
    <main>
        <?php if (isset($success)): ?>
            <div class="toast" style="border-right-color: var(--success);">
                <strong>✓</strong> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="toast" style="border-right-color: var(--danger);">
                <strong>✗</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>📂 إدارة التصنيفات</h2>
            <button onclick="openAddModal()" class="btn btn-primary">➕ إضافة تصنيف جديد</button>
        </div>
        
        <?php if ($categories->num_rows > 0): ?>
            <div class="category-grid">
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <div class="category-card" style="border-right-color: <?php echo htmlspecialchars($cat['color']); ?>">
                        <div class="category-header">
                            <span class="category-icon"><?php echo htmlspecialchars($cat['icon']); ?></span>
                            <span class="category-name"><?php echo htmlspecialchars($cat['name']); ?></span>
                            <span class="category-count"><?php echo $cat['doc_count']; ?></span>
                        </div>
                        
                        <?php if ($cat['description']): ?>
                            <div class="category-description">
                                <?php echo htmlspecialchars($cat['description']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="category-actions">
                            <a href="library.php?category_id=<?php echo $cat['id']; ?>" class="btn-view">
                                👁️ عرض
                            </a>
                            <button onclick='openEditModal(<?php echo json_encode($cat); ?>)' class="btn-edit">
                                ✏️ تعديل
                            </button>
                            <?php if ($cat['doc_count'] == 0): ?>
                                <button onclick="deleteCategory(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars($cat['name']); ?>')" class="btn-delete">
                                    🗑️ حذف
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>لا توجد تصنيفات</h3>
                <p>قم بإضافة تصنيف جديد للبدء</p>
            </div>
        <?php endif; ?>
    </main>
    
    <!-- مودال الإضافة/التعديل -->
    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">إضافة تصنيف جديد</h3>
            <form method="POST" id="categoryForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="categoryId">
                
                <div class="form-group">
                    <label>📌 اسم التصنيف</label>
                    <input type="text" name="name" id="categoryName" required placeholder="مثال: مراسلات رسمية">
                </div>
                
                <div class="form-group">
                    <label>📝 الوصف</label>
                    <textarea name="description" id="categoryDescription" rows="3" placeholder="وصف مختصر للتصنيف (اختياري)"></textarea>
                </div>
                
                <div class="form-group">
                    <label>🎨 اختر اللون</label>
                    <input type="hidden" name="color" id="selectedColor" value="#3498db">
                    <div class="color-picker-grid">
                        <div class="color-option selected" style="background: #3498db;" onclick="selectColor('#3498db', this)"></div>
                        <div class="color-option" style="background: #2ecc71;" onclick="selectColor('#2ecc71', this)"></div>
                        <div class="color-option" style="background: #e74c3c;" onclick="selectColor('#e74c3c', this)"></div>
                        <div class="color-option" style="background: #9b59b6;" onclick="selectColor('#9b59b6', this)"></div>
                        <div class="color-option" style="background: #f39c12;" onclick="selectColor('#f39c12', this)"></div>
                        <div class="color-option" style="background: #1abc9c;" onclick="selectColor('#1abc9c', this)"></div>
                        <div class="color-option" style="background: #34495e;" onclick="selectColor('#34495e', this)"></div>
                        <div class="color-option" style="background: #e67e22;" onclick="selectColor('#e67e22', this)"></div>
                        <div class="color-option" style="background: #16a085;" onclick="selectColor('#16a085', this)"></div>
                        <div class="color-option" style="background: #95a5a6;" onclick="selectColor('#95a5a6', this)"></div>
                        <div class="color-option" style="background: #d35400;" onclick="selectColor('#d35400', this)"></div>
                        <div class="color-option" style="background: #c0392b;" onclick="selectColor('#c0392b', this)"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>😊 اختر الأيقونة</label>
                    <input type="hidden" name="icon" id="selectedIcon" value="📁">
                    <div class="icon-picker-grid">
                        <span class="icon-option selected" onclick="selectIcon('📁', this)">📁</span>
                        <span class="icon-option" onclick="selectIcon('📧', this)">📧</span>
                        <span class="icon-option" onclick="selectIcon('📋', this)">📋</span>
                        <span class="icon-option" onclick="selectIcon('💰', this)">💰</span>
                        <span class="icon-option" onclick="selectIcon('⚖️', this)">⚖️</span>
                        <span class="icon-option" onclick="selectIcon('🎓', this)">🎓</span>
                        <span class="icon-option" onclick="selectIcon('📝', this)">📝</span>
                        <span class="icon-option" onclick="selectIcon('👥', this)">👥</span>
                        <span class="icon-option" onclick="selectIcon('🧾', this)">🧾</span>
                        <span class="icon-option" onclick="selectIcon('🚀', this)">🚀</span>
                        <span class="icon-option" onclick="selectIcon('📄', this)">📄</span>
                        <span class="icon-option" onclick="selectIcon('📊', this)">📊</span>
                        <span class="icon-option" onclick="selectIcon('🔒', this)">🔒</span>
                        <span class="icon-option" onclick="selectIcon('🏢', this)">🏢</span>
                        <span class="icon-option" onclick="selectIcon('📑', this)">📑</span>
                        <span class="icon-option" onclick="selectIcon('🎯', this)">🎯</span>
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">💾 حفظ</button>
                    <button type="button" onclick="closeModal()" class="btn" style="flex: 1; background: #95a5a6; color: white;">✖️ إلغاء</button>
                </div>
            </form>
        </div>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'إضافة تصنيف جديد';
            document.getElementById('formAction').value = 'add';
            document.getElementById('categoryForm').reset();
            document.getElementById('categoryId').value = '';
            document.getElementById('selectedColor').value = '#3498db';
            document.getElementById('selectedIcon').value = '📁';
            
            // إعادة تحديد الخيارات الافتراضية
            document.querySelectorAll('.color-option').forEach(el => el.classList.remove('selected'));
            document.querySelector('.color-option[style*="#3498db"]').classList.add('selected');
            document.querySelectorAll('.icon-option').forEach(el => el.classList.remove('selected'));
            document.querySelector('.icon-option:first-child').classList.add('selected');
            
            document.getElementById('categoryModal').classList.add('active');
        }
        
        function openEditModal(category) {
            document.getElementById('modalTitle').textContent = 'تعديل التصنيف';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('categoryId').value = category.id;
            document.getElementById('categoryName').value = category.name;
            document.getElementById('categoryDescription').value = category.description || '';
            document.getElementById('selectedColor').value = category.color;
            document.getElementById('selectedIcon').value = category.icon;
            
            // تحديد اللون والأيقونة المحفوظة
            document.querySelectorAll('.color-option').forEach(el => {
                el.classList.remove('selected');
                if (el.style.background.includes(category.color.substring(1))) {
                    el.classList.add('selected');
                }
            });
            
            document.querySelectorAll('.icon-option').forEach(el => {
                el.classList.remove('selected');
                if (el.textContent === category.icon) {
                    el.classList.add('selected');
                }
            });
            
            document.getElementById('categoryModal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('categoryModal').classList.remove('active');
        }
        
        function selectColor(color, element) {
            document.getElementById('selectedColor').value = color;
            document.querySelectorAll('.color-option').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
        }
        
        function selectIcon(icon, element) {
            document.getElementById('selectedIcon').value = icon;
            document.querySelectorAll('.icon-option').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
        }
        
        function deleteCategory(id, name) {
            if (confirm('هل أنت متأكد من حذف التصنيف "' + name + '"؟')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // إغلاق المودال عند النقر خارجه
        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
