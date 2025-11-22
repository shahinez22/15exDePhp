<?php
// بدء الجلسة في أول السكريبت
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// معالجة النماذج
$form_message = '';
$upload_message = '';
$file_message = '';
$session_message = '';

// معالجة نموذج الاتصال
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_form'])) {
    $name_form = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name_form) || empty($email) || empty($message)) {
        $form_message = '<div class="error">جميع الحقول مطلوبة</div>';
    } else {
        $form_message = '<div class="success">';
        $form_message .= "<p><strong>تم الإرسال بنجاح:</strong></p>";
        $form_message .= "<p>الاسم: " . htmlspecialchars($name_form) . "</p>";
        $form_message .= "<p>البريد: " . htmlspecialchars($email) . "</p>";
        $form_message .= "<p>الرسالة: " . htmlspecialchars($message) . "</p>";
        $form_message .= '</div>';
    }
}

// معالجة رفع الملفات
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['uploaded_file']) && $_FILES['uploaded_file']['error'] != UPLOAD_ERR_NO_FILE) {
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file = $_FILES['uploaded_file'];
    
    if ($file['error'] === 0) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        
        if (in_array($file_type, $allowed)) {
            if ($file['size'] < 2097152) {
                $new_name = uniqid('img_', true) . "_" . basename($file['name']);
                $destination = $upload_dir . $new_name;
                
                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $upload_message = '<div class="success">تم رفع الملف بنجاح: ' . htmlspecialchars($new_name) . '</div>';
                } else {
                    $upload_message = '<div class="error">فشل حفظ الملف</div>';
                }
            } else {
                $upload_message = '<div class="error">حجم الملف أكبر من 2MB</div>';
            }
        } else {
            $upload_message = '<div class="error">نوع الملف غير مسموح (JPEG/PNG فقط)</div>';
        }
    } else {
        $upload_message = '<div class="error">حدث خطأ في رفع الملف</div>';
    }
}

// معالجة إضافة سطر للملف النصي
$text_file = 'data.txt';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_line'])) {
    $new_line = trim($_POST['text_line'] ?? '');
    if (!empty($new_line)) {
        $timestamp = date('Y-m-d H:i:s');
        $line = "[" . $timestamp . "] " . $new_line . "\n";
        if (file_put_contents($text_file, $line, FILE_APPEND | LOCK_EX) !== false) {
            $file_message = '<div class="success">تم إضافة السطر بنجاح</div>';
        } else {
            $file_message = '<div class="error">فشل إضافة السطر</div>';
        }
    }
}

// إنشاء الملف إذا لم يكن موجوداً
if (!file_exists($text_file)) {
    file_put_contents($text_file, "");
}

// معالجة الجلسات
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['set_session'])) {
    $username = trim($_POST['username'] ?? '');
    if (!empty($username)) {
        $_SESSION['username'] = $username;
        
        if (isset($_POST['remember'])) {
            setcookie('username', $username, time() + (7 * 24 * 60 * 60), '/', '', false, true);
        }
        $session_message = '<div class="success">تم حفظ الاسم بنجاح</div>';
    } else {
        $session_message = '<div class="error">الرجاء إدخال اسم المستخدم</div>';
    }
}

// معالجة حذف الجلسة
if (isset($_GET['logout'])) {
    unset($_SESSION['username']);
    setcookie('username', '', time() - 3600, '/');
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حلول تمارين PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background: #f5f5f5;
            line-height: 1.6;
        }
        
        .header {
            background: #4a90e2;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .exercise {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-right: 4px solid #4a90e2;
        }
        
        .exercise h2 {
            color: #4a90e2;
            margin-bottom: 15px;
        }
        
        .exercise h3 {
            color: #666;
            margin: 15px 0 10px;
        }
        
        .output {
            background: #f9f9f9;
            padding: 15px;
            margin: 10px 0;
            border-radius: 3px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin: 10px 0;
            border-radius: 3px;
            border-right: 4px solid #28a745;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin: 10px 0;
            border-radius: 3px;
            border-right: 4px solid #dc3545;
        }
        
        form {
            background: #f9f9f9;
            padding: 15px;
            margin: 10px 0;
            border-radius: 3px;
            border: 1px solid #e0e0e0;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
        }
        
        input[type="checkbox"] {
            width: auto;
            margin-left: 5px;
        }
        
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        button {
            background: #4a90e2;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        
        button:hover {
            background: #357abd;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            background: white;
        }
        
        table th {
            background: #4a90e2;
            color: white;
            padding: 10px;
            text-align: right;
        }
        
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        pre {
            background: #2d2d2d;
            color: #f8f8f8;
            padding: 15px;
            border-radius: 3px;
            overflow-x: auto;
            font-family: monospace;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .result-item {
            padding: 5px 0;
            border-bottom: 1px dashed #ddd;
        }
        
        .result-item:last-child {
            border-bottom: none;
        }
        
        .logout-btn {
            background: #dc3545;
            font-size: 12px;
            padding: 5px 10px;
            margin-right: 10px;
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>حلول تمارين PHP للمبتدئين</h1>
  
</div>

<!-- التمرين 1 -->
<div class="exercise">
    <h2>التمرين 1: طباعة نص ومتغيرات</h2>
    <?php
    $name = "علي";
    $greeting = "مرحبا";
    ?>
    <div class="output">
        <p><strong><?php echo htmlspecialchars($greeting . " يا " . $name); ?>!</strong></p>
        <p>المتغير الأول: <code>$name = "<?php echo htmlspecialchars($name); ?>"</code></p>
        <p>المتغير الثاني: <code>$greeting = "<?php echo htmlspecialchars($greeting); ?>"</code></p>
    </div>
</div>

<!-- التمرين 2 -->
<div class="exercise">
    <h2>التمرين 2: العمليات الحسابية</h2>
    <?php
    $num1 = 20;
    $num2 = 5;
    ?>
    <div class="output">
        <p><strong>الرقم الأول:</strong> <?php echo $num1; ?> | <strong>الرقم الثاني:</strong> <?php echo $num2; ?></p>
        <hr style="margin: 10px 0; border: none; border-top: 1px dashed #ddd;">
        <div class="result-item"><strong>الجمع:</strong> <?php echo $num1; ?> + <?php echo $num2; ?> = <?php echo ($num1 + $num2); ?></div>
        <div class="result-item"><strong>الطرح:</strong> <?php echo $num1; ?> - <?php echo $num2; ?> = <?php echo ($num1 - $num2); ?></div>
        <div class="result-item"><strong>الضرب:</strong> <?php echo $num1; ?> × <?php echo $num2; ?> = <?php echo ($num1 * $num2); ?></div>
        <div class="result-item"><strong>القسمة:</strong> <?php echo $num1; ?> ÷ <?php echo $num2; ?> = <?php echo ($num1 / $num2); ?></div>
        <div class="result-item"><strong>الباقي:</strong> <?php echo $num1; ?> % <?php echo $num2; ?> = <?php echo ($num1 % $num2); ?></div>
    </div>
</div>

<!-- التمرين 3 -->
<div class="exercise">
    <h2>التمرين 3: التحقق الشرطي</h2>
    <?php
    $number = -5;
    $result_class = '';
    $result_text = '';
    
    if ($number > 0) {
        $result_class = 'success';
        $result_text = 'الرقم موجب ✓';
    } elseif ($number < 0) {
        $result_class = 'error';
        $result_text = 'الرقم سالب';
    } else {
        $result_class = 'output';
        $result_text = 'الرقم صفر';
    }
    ?>
    <div class="output">
        <p><strong>الرقم المختبر:</strong> <?php echo $number; ?></p>
    </div>
    <div class="<?php echo $result_class; ?>">
        <p><?php echo $result_text; ?></p>
    </div>
</div>

<!-- التمرين 4 -->
<div class="exercise">
    <h2>التمرين 4: أيام الأسبوع (switch)</h2>
    <?php
    $dayNumber = 3;
    $dayName = '';
    
    switch ($dayNumber) {
        case 1: $dayName = "الأحد"; break;
        case 2: $dayName = "الإثنين"; break;
        case 3: $dayName = "الثلاثاء"; break;
        case 4: $dayName = "الأربعاء"; break;
        case 5: $dayName = "الخميس"; break;
        case 6: $dayName = "الجمعة"; break;
        case 7: $dayName = "السبت"; break;
        default: $dayName = "غير معروف";
    }
    ?>
    <div class="output">
        <p><strong>رقم اليوم:</strong> <?php echo $dayNumber; ?></p>
        <p><strong>اسم اليوم:</strong> <?php echo $dayName; ?></p>
    </div>
</div>

<!-- التمرين 5 -->
<div class="exercise">
    <h2>التمرين 5: الحلقات</h2>
    <h3>جدول الضرب للرقم 5 (for):</h3>
    <div class="output">
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "<div class='result-item'>5 × $i = " . (5 * $i) . "</div>";
        }
        ?>
    </div>
    
    <h3>العد التنازلي من 10 إلى 1 (while):</h3>
    <div class="output">
        <?php
        $counter = 10;
        $countdown = [];
        while ($counter >= 1) {
            $countdown[] = $counter;
            $counter--;
        }
        echo "<p>" . implode(", ", $countdown) . "</p>";
        ?>
    </div>
</div>

<!-- التمرين 6 -->
<div class="exercise">
    <h2>التمرين 6: المصفوفات</h2>
    <?php
    $students = ["أحمد", "فاطمة", "محمد", "سارة", "خالد"];
    ?>
    <div class="output">
        <p><strong>عدد الطلاب:</strong> <?php echo count($students); ?></p>
        <p><strong>قائمة الطلاب:</strong></p>
        <?php foreach ($students as $index => $student): ?>
            <div class="result-item"><?php echo ($index + 1); ?>. <?php echo htmlspecialchars($student); ?></div>
        <?php endforeach; ?>
        
        <?php $students[] = "ليلى"; ?>
        <p style="margin-top: 15px;"><strong>بعد إضافة طالبة جديدة:</strong></p>
        <p><?php echo implode(", ", array_map('htmlspecialchars', $students)); ?></p>
    </div>
</div>

<!-- التمرين 7 -->
<div class="exercise">
    <h2>التمرين 7: مصفوفات ترابطية</h2>
    <?php
    $student = [
        "nom" => "علي",
        "age" => 20,
        "fillere" => "علوم الحاسوب"
    ];
    ?>
    <div class="output">
        <p><strong><?php echo htmlspecialchars($student['nom']); ?></strong>: عمره <strong><?php echo $student['age']; ?></strong> سنة ويتخصص في <strong><?php echo htmlspecialchars($student['fillere']); ?></strong></p>
    </div>
</div>

<!-- التمرين 8 -->
<div class="exercise">
    <h2>التمرين 8: الدوال</h2>
    <?php
    function calculerMoyenne($notes) {
        if (empty($notes)) return 0;
        return array_sum($notes) / count($notes);
    }
    
    $marks = [15, 17, 13, 18, 16];
    $average = calculerMoyenne($marks);
    ?>
    <div class="output">
        <p><strong>العلامات:</strong> <?php echo implode(", ", $marks); ?></p>
        <p><strong>المجموع:</strong> <?php echo array_sum($marks); ?></p>
        <p><strong>عدد العلامات:</strong> <?php echo count($marks); ?></p>
        <p><strong>المتوسط:</strong> <?php echo number_format($average, 2); ?></p>
    </div>
</div>

<!-- التمرين 9 -->
<div class="exercise">
    <h2>التمرين 9: معالجة النصوص</h2>
    <?php
    $text = "أهلا بك في برمجة PHP";
    $length = mb_strlen($text, 'UTF-8');
    $uppercase = mb_strtoupper($text, 'UTF-8');
    $replaced = str_replace("PHP", "بي اتش بي", $text);
    ?>
    <div class="output">
        <div class="result-item"><strong>النص الأصلي:</strong> <?php echo htmlspecialchars($text); ?></div>
        <div class="result-item"><strong>الطول:</strong> <?php echo $length; ?> حرف</div>
        <div class="result-item"><strong>حروف كبيرة:</strong> <?php echo htmlspecialchars($uppercase); ?></div>
        <div class="result-item"><strong>بعد الاستبدال:</strong> <?php echo htmlspecialchars($replaced); ?></div>
    </div>
</div>

<!-- التمرين 10 -->
<div class="exercise">
    <h2>التمرين 10: النماذج ومعالجة POST</h2>
    <?php echo $form_message; ?>
    <form method="POST">
        <label>الاسم:</label>
        <input type="text" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
        
        <label>البريد الإلكتروني:</label>
        <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        
        <label>الرسالة:</label>
        <textarea name="message"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
        
        <button type="submit" name="submit_form">إرسال</button>
    </form>
</div>

<!-- التمرين 11 -->
<div class="exercise">
    <h2>التمرين 11: رفع الملفات</h2>
    <?php echo $upload_message; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>اختر صورة (JPEG/PNG، أقل من 2MB):</label>
        <input type="file" name="uploaded_file" accept="image/jpeg,image/png,image/jpg">
        <button type="submit">رفع الملف</button>
    </form>
</div>

<!-- التمرين 12 -->
<div class="exercise">
    <h2>التمرين 12: التعامل مع الملفات النصية</h2>
    <?php echo $file_message; ?>
    
    <form method="POST">
        <label>أضف سطراً جديداً:</label>
        <input type="text" name="text_line" placeholder="اكتب نصاً هنا...">
        <button type="submit" name="add_line">إضافة</button>
    </form>
    
    <h3>محتوى الملف:</h3>
    <?php
    if (file_exists($text_file) && filesize($text_file) > 0) {
        $content = file_get_contents($text_file);
        echo '<pre>' . htmlspecialchars($content) . '</pre>';
    } else {
        echo '<div class="output"><p>الملف فارغ حالياً</p></div>';
    }
    ?>
</div>

<!-- التمرين 13 -->
<div class="exercise">
    <h2>التمرين 13: الجلسات والكوكيز</h2>
    <?php echo $session_message; ?>
    
    <?php if (isset($_SESSION['username'])): ?>
        <div class="success">
            <p><strong>مرحباً بك:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <a href="?logout=1"><button type="button" class="logout-btn">تسجيل الخروج</button></a>
        </div>
    <?php elseif (isset($_COOKIE['username'])): ?>
        <div class="output">
            <p><strong>مرحباً من الكوكي:</strong> <?php echo htmlspecialchars($_COOKIE['username']); ?></p>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <label>اسم المستخدم:</label>
        <input type="text" name="username" placeholder="أدخل اسمك">
        
        <label style="display: flex; align-items: center; font-weight: normal;">
            <input type="checkbox" name="remember">
            <span>تذكرني لمدة أسبوع</span>
        </label>
        
        <button type="submit" name="set_session">حفظ</button>
    </form>
</div>

<!-- التمرين 14 -->
<div class="exercise">
    <h2>التمرين 14: معالجة الأخطاء</h2>
    <?php
    function divideNumbers($a, $b) {
        if ($b == 0) {
            throw new Exception("لا يمكن القسمة على صفر");
        }
        return $a / $b;
    }
    ?>
    <div class="output">
        <?php
        try {
            $result1 = divideNumbers(10, 2);
            echo '<div class="result-item success" style="background: #d4edda; padding: 10px; margin: 5px 0; border-radius: 3px;">نجح: 10 ÷ 2 = ' . $result1 . '</div>';
            
            $result2 = divideNumbers(10, 0);
            echo '<div class="result-item">10 ÷ 0 = ' . $result2 . '</div>';
        } catch (Exception $e) {
            echo '<div class="error">خطأ: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
    </div>
</div>

<!-- التمرين 15 -->
<div class="exercise">
    <h2>التمرين 15: البرمجة الكائنية (OOP)</h2>
    <?php
    class Produit {
        private $nom;
        private $prix;
        
        public function __construct($nom, $prix) {
            $this->nom = $nom;
            $this->prix = $prix;
        }
        
        public function getPrixTTC($taux) {
            return $this->prix * (1 + $taux / 100);
        }
        
        public function getNom() {
            return $this->nom;
        }
        
        public function getPrix() {
            return $this->prix;
        }
    }
    
    $products = [
        new Produit("حاسوب محمول", 50000),
        new Produit("هاتف ذكي", 25000),
        new Produit("طابعة", 8000)
    ];
    
    $tva = 19;
    ?>
    
    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>السعر الأصلي</th>
                <th>السعر + TVA (<?php echo $tva; ?>%)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo htmlspecialchars($product->getNom()); ?></td>
                <td><?php echo number_format($product->getPrix(), 2); ?> دج</td>
                <td><strong><?php echo number_format($product->getPrixTTC($tva), 2); ?> دج</strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>