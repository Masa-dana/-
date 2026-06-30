<?php
include 'db.php';
session_start();

// إعداد مجلد رفع الصور للتأكد من وجوده
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0757, true);
}

$message = "";

// 1. معالجة إضافة فئة جديدة أو تحديث فئة موجودة ذكياً
if (isset($_POST['save_category'])) {
    $cat_name = trim($_POST['category_name']);
    $cat_id = $_POST['category_id']; // إذا كان فيه رقم يعني ضغطتي تعديل يدوي
    $image_name = $_POST['current_image'];

    // فحص إذا تم رفع صورة جديدة
    if (!empty($_FILES['category_image']['name'])) {
        $file_name = time() . '_' . basename($_FILES['category_image']['name']);
        $target_file = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // السماح بصور محددة فقط
        if (in_array($file_type, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            if (move_uploaded_file($_FILES['category_image']['tmp_name'], $target_file)) {
                $image_name = $file_name; // اسم الصورة الجديدة
            } else {
                $message = "<div class='alert error'>عذراً، حدث خطأ أثناء رفع الصورة.</div>";
            }
        } else {
            $message = "<div class='alert error'>صيغة الملف غير مدعومة! يرجى رفع صور فقط (JPG, PNG, WEBP).</div>";
        }
    }

    if (empty($message)) {
        // الفحص الذكي: لو ما كنتِ كابسة تعديل، بنفحص لو الاسم موجود مسبقاً بقاعدة البيانات عشان نمنع التكرار
        if (empty($cat_id)) {
            $check_stmt = $conn->prepare("SELECT id, image FROM categories WHERE name = ?");
            $check_stmt->bind_param("s", $cat_name);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            
            if ($check_result && $check_result->num_rows > 0) {
                // الفئة موجودة مسبقاً! بنحول العملية لتحديث الصورة بدلاً من إضافة صف جديد
                $existing_cat = $check_result->fetch_assoc();
                $cat_id = $existing_cat['id'];
                // لو ما رفعتي صورة جديدة، بنحافظ على الصورة القديمة
                if (empty($_FILES['category_image']['name'])) {
                    $image_name = $existing_cat['image'];
                }
            }
        }

        if (!empty($cat_id)) {
            // تحديث فئة موجودة مسبقاً (سواء بالضغط على تعديل أو بسبب الفحص الذكي لمنع التكرار)
            $stmt = $conn->prepare("UPDATE categories SET name = ?, image = ? WHERE id = ?");
            $stmt->bind_param("ssi", $cat_name, $image_name, $cat_id);
            if ($stmt->execute()) {
                $message = "<div class='alert success'>تم تحديث الفئة [ $cat_name ] وصورتها بنجاح دون تكرار!</div>";
            }
        } else {
            // إضافة فئة جديدة بالكامل لأن الاسم غير مكرر
            $stmt = $conn->prepare("INSERT INTO categories (name, image) VALUES (?, ?)");
            $stmt->bind_param("ss", $cat_name, $image_name);
            if ($stmt->execute()) {
                $message = "<div class='alert success'>تم إضافة الفئة الجديدة [ $cat_name ] بنجاح!</div>";
            }
        }
    }
}

// 2. جلب بيانات فئة محددة عند الضغط على "تعديل"
$edit_cat = ['id' => '', 'name' => '', 'image' => ''];
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM categories WHERE id = $edit_id");
    if ($res && $res->num_rows > 0) {
        $edit_cat = $res->fetch_assoc();
    }
}

// 3. جلب جميع الفئات الحالية لعرضها في الجدول
$categories_result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | إدارة فئات المتجر الذكية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #faf7f2;
            margin: 0;
            padding: 20px;
            color: #3d3115;
        }
        .admin-container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .header-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #ebdcc5;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header-title h1 { margin: 0; font-size: 24px; color: #b68a23; }
        .view-shop-btn {
            background-color: #3d3115;
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
        }
        .grid-layout {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }
        @media (max-width: 768px) { .grid-layout { grid-template-columns: 1fr; } }
        
        .card {
            background: white;
            border: 1px solid #ebdcc5;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        }
        .card h3 { margin-top: 0; color: #3d3115; border-bottom: 1px solid #f2ede4; padding-bottom: 10px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ebdcc5;
            border-radius: 6px;
            background-color: #faf7f2;
            box-sizing: border-box;
            outline: none;
        }
        .btn-submit {
            background-color: #b68a23;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 15px;
        }
        .btn-submit:hover { background-color: #946f19; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px 15px;
            text-align: right;
            border-bottom: 1px solid #ebdcc5;
        }
        th { background-color: #f2ede4; color: #3d3115; font-weight: 600; }
        .cat-thumb {
            width: 50px;
            height: 50px;
            object-fit: contain;
            background: #faf7f2;
            border-radius: 6px;
            border: 1px solid #ebdcc5;
        }
        .action-btn {
            color: #b68a23;
            text-decoration: none;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .action-btn:hover { color: #3d3115; }
        
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: 600; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="header-title">
        <h1><i class="fa-solid fa-gauge"></i> لوحة تحكم متجر السيوري - إدارة الفئات الذكية</h1>
        <a href="index.php" target="_blank" class="view-shop-btn"><i class="fa-solid fa-eye"></i> عرض المتجر الرئيسي</a>
    </div>

    <?php echo $message; ?>

    <div class="grid-layout">
        <!-- نموذج الإضافة والتحديث التلقائي -->
        <div class="card">
            <h3><?php echo !empty($edit_cat['id']) ? 'تعديل فئة موجودة' : 'إضافة / تحديث صورة فئة'; ?></h3>
            <form action="admin_categories.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="category_id" value="<?php echo $edit_cat['id']; ?>">
                <input type="hidden" name="current_image" value="<?php echo $edit_cat['image']; ?>">

                <div class="form-group">
                    <label>اسم الفئة:</label>
                    <input type="text" name="category_name" class="form-control" value="<?php echo $edit_cat['name']; ?>" required placeholder="اكتبي الاسم (مثل: أظافر)">
                </div>

                <div class="form-group">
                    <label>رفع الصورة الحقيقية للقسم:</label>
                    <input type="file" name="category_image" class="form-control">
                    <?php if(!empty($edit_cat['image'])): ?>
                        <p style="font-size: 12px; color: #6e6249; margin-top: 5px;">
                            الصورة الحالية: <img src="uploads/<?php echo $edit_cat['image']; ?>" width="30" style="vertical-align: middle;">
                        </p>
                    <?php endif; ?>
                </div>

                <button type="submit" name="save_category" class="btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i> حفظ وتحديث القسم
                </button>
                
                <?php if(!empty($edit_cat['id'])): ?>
                    <a href="admin_categories.php" style="display:block; text-align:center; margin-top:10px; color:#9c8e73; text-decoration:none; font-size:13px;">إلغاء التعديل اليدوي</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- جدول الأقسام المخزنة فعلياً -->
        <div class="card" style="overflow-x: auto;">
            <h3>الأقسام المرفوعة حالياً بالداتا بيس</h3>
            <table>
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>اسم القسم</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($categories_result && $categories_result->num_rows > 0): ?>
                        <?php while($row = $categories_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($row['image'])): ?>
                                        <img src="uploads/<?php echo $row['image']; ?>" class="cat-thumb">
                                    <?php else: ?>
                                        <span style="font-size: 11px; color: #9c8e73;">لا يوجد صورة</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight: 600;"><?php echo $row['name']; ?></td>
                                <td>
                                    <a href="admin_categories.php?edit=<?php echo $row['id']; ?>" class="action-btn">
                                        <i class="fa-solid fa-pen-to-square"></i> تعديل مباشر
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: #9c8e73; padding: 30px;">
                                قاعدة البيانات فارغة تماماً الحين! ابدئي بكتابة الأقسام ورفع صورها من اليمين.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>