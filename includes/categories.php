<?php 
require 'config.php';
requirePermission('can_view');

// جلب التصنيفات مع عدد الوثائق
$categories = $conn->query("
    SELECT c.*, COUNT(d.id) as doc_count
    FROM categories c
    LEFT JOIN documents d ON c.id = d.category_id
    GROUP BY c.id
    ORDER BY c.name ASC
");

?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>التصنيفات</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .categories-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }
        
        .category-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-right: 5px solid;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        .category-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }
        
        .category-title {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .category-description {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .category-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecf0f1;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            color: #34495e;
        }
        
        .stats-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-around;
            text-align: center;
        }
        
        .stat-item h3 {
            font-size: 36px;
            margin: 0;
            font-weight: bold;
        }
        
        .stat-item p {
            margin: 8px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <div class="breadcrumbs">
        <a href="index.php">الرئيسية</a>
        <span>/</span>
        <span>التصنيفات</span>
    </div>
    
    <main>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
            <h2>📂 التصنيفات</h2>
            <div style="display: flex; gap: 10px;">
                <?php if (hasPermission('can_add')): ?>
                    <a href="manage_categories.php" class="btn">⚙️ إدارة التصنيفات</a>
                <?php endif; ?>
                <a href="add_document.php" class="btn btn-primary">➕ إضافة وثيقة</a>
            </div>
        </div>

        <?php 
        // حساب الإحصائيات
        $total_categories = $categories->num_rows;
        $total_docs = $conn->query("SELECT COUNT(*) as cnt FROM documents")->fetch_assoc()['cnt'];
        ?>
        
        <div class="stats-summary">
            <div class="stat-item">
                <h3><?php echo $total_categories; ?></h3>
                <p>إجمالي التصنيفات</p>
            </div>
            <div class="stat-item">
                <h3><?php echo $total_docs; ?></h3>
                <p>إجمالي الوثائق</p>
            </div>
            <div class="stat-item">
                <h3><?php echo $total_categories > 0 ? round($total_docs / $total_categories, 1) : 0; ?></h3>
                <p>متوسط الوثائق لكل تصنيف</p>
            </div>
        </div>

        <?php if ($categories->num_rows > 0): ?>
            <div class="categories-container">
                <?php 
                $categories->data_seek(0); // إعادة تعيين المؤشر
                while ($cat = $categories->fetch_assoc()): 
                ?>
                    <a href="library.php?category_id=<?php echo $cat['id']; ?>" 
                       class="category-card" 
                       style="border-right-color: <?php echo htmlspecialchars($cat['color']); ?>">
                        <span class="category-icon"><?php echo htmlspecialchars($cat['icon']); ?></span>
                        <div class="category-title"><?php echo htmlspecialchars($cat['name']); ?></div>
                        <?php if ($cat['description']): ?>
                            <div class="category-description"><?php echo htmlspecialchars($cat['description']); ?></div>
                        <?php endif; ?>
                        <span class="category-count">
                            📄 <?php echo $cat['doc_count']; ?> وثيقة
                        </span>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📂</div>
                <h3>لا توجد تصنيفات</h3>
                <p>قم بإضافة تصنيفات لتنظيم وثائقك بشكل أفضل</p>
                <?php if (hasPermission('can_add')): ?>
                    <a href="manage_categories.php" class="btn btn-primary" style="margin-top: 20px;">➕ إضافة تصنيف الآن</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
