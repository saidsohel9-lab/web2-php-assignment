<?php
session_start();

// 1. مصفوفة الأنواع (البيانات الثابتة المطلوبة)
$genres = ["Fiction", "Non-Fiction", "Science", "History", "Biography", "Technology"];

// 2. تهيئة البيانات في الجلسة (Session)
if (!isset($_SESSION['books'])) {
    $_SESSION['books'] = [
        ["id" => 1, "title" => "Clean Code", "author" => "Robert Martin", "genre" => "Technology", "year" => 2008, "pages" => 464],
        ["id" => 2, "title" => "The Hobbit", "author" => "J.R.R. Tolkien", "genre" => "Fiction", "year" => 1937, "pages" => 310],
        ["id" => 3, "title" => "A Brief History of Time", "author" => "Stephen Hawking", "genre" => "Science", "year" => 1988, "pages" => 212],
    ];
}

$errors = [];
$old = []; // لحفظ البيانات المدخلة عند وجود خطأ

// 3. منطق إضافة كتاب جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_save'])) {
    // تنظيف البيانات (Sanitization)
    $title  = htmlspecialchars(trim($_POST['title']));
    $author = htmlspecialchars(trim($_POST['author']));
    $genre  = $_POST['genre'];
    $year   = $_POST['year'];
    $pages  = $_POST['pages'];

    $old = $_POST; // حفظ القيم للنموذج

    // التحقق من الشروط (Validation)
    if (strlen($title) < 3 || strlen($title) > 120) {
        $errors['title'] = "Title must be between 3 and 120 characters.";
    }
    if (str_word_count($author) < 2) {
        $errors['author'] = "Author name must contain at least two words.";
    }
    if (!in_array($genre, $genres)) {
        $errors['genre'] = "Please select a valid genre.";
    }
    if (!is_numeric($year) || $year < 1000 || $year > date("Y")) {
        $errors['year'] = "Enter a valid year (1000 - ".date("Y").").";
    }
    if (!is_numeric($pages) || $pages <= 0) {
        $errors['pages'] = "Pages must be a positive number.";
    }

    // إذا لم توجد أخطاء، نقوم بالإضافة[cite: 1]
    if (empty($errors)) {
        // توليد ID يدوي (أكبر ID + 1)[cite: 1]
        $maxId = 0;
        foreach ($_SESSION['books'] as $book) {
            if ($book['id'] > $maxId) $maxId = $book['id'];
        }

        $newBook = [
            "id"     => $maxId + 1,
            "title"  => $title,
            "author" => $author,
            "genre"  => $genre,
            "year"   => (int)$year,
            "pages"  => (int)$pages
        ];

        $_SESSION['books'][] = $newBook;
        $_SESSION['msg'] = "Success: Book added successfully!";
        header("Location: index.php");
        exit();
    }
}

// 4. منطق حذف كتاب[cite: 1]
if (isset($_GET['del_id'])) {
    $id = $_GET['del_id'];
    foreach ($_SESSION['books'] as $key => $book) {
        if ($book['id'] == $id) {
            unset($_SESSION['books'][$key]);
        }
    }
    $_SESSION['books'] = array_values($_SESSION['books']); // إعادة ترتيب الفهارس
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management - Suhail</title>
    <!-- Bootstrap 5 CDN[cite: 1] -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 40px; }
        .card { box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Library Management System</h2>

    <!-- رسالة النجاح[cite: 1] -->
    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- عمود نموذج الإضافة[cite: 1] -->
        <div class="col-md-4">
            <div class="card p-3">
                <h5 class="card-title">Add New Book</h5>
                <form action="index.php" method="POST">
                    <div class="mb-2">
                        <label>Book Title</label>
                        <input type="text" name="title" class="form-control <?php echo isset($errors['title'])?'is-invalid':''; ?>" value="<?php echo $old['title'] ?? ''; ?>">
                        <div class="invalid-feedback"><?php echo $errors['title'] ?? ''; ?></div>
                    </div>

                    <div class="mb-2">
                        <label>Author</label>
                        <input type="text" name="author" class="form-control <?php echo isset($errors['author'])?'is-invalid':''; ?>" value="<?php echo $old['author'] ?? ''; ?>">
                        <div class="invalid-feedback"><?php echo $errors['author'] ?? ''; ?></div>
                    </div>

                    <div class="mb-2">
                        <label>Genre</label>
                        <select name="genre" class="form-select <?php echo isset($errors['genre'])?'is-invalid':''; ?>">
                            <option value="">Choose...</option>
                            <?php foreach($genres as $g): ?>
                                <option value="<?php echo $g; ?>" <?php echo (isset($old['genre']) && $old['genre']==$g)?'selected':''; ?>><?php echo $g; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?php echo $errors['genre'] ?? ''; ?></div>
                    </div>

                    <div class="mb-2">
                        <label>Year</label>
                        <input type="number" name="year" class="form-control <?php echo isset($errors['year'])?'is-invalid':''; ?>" value="<?php echo $old['year'] ?? ''; ?>">
                        <div class="invalid-feedback"><?php echo $errors['year'] ?? ''; ?></div>
                    </div>

                    <div class="mb-3">
                        <label>Pages</label>
                        <input type="number" name="pages" class="form-control <?php echo isset($errors['pages'])?'is-invalid':''; ?>" value="<?php echo $old['pages'] ?? ''; ?>">
                        <div class="invalid-feedback"><?php echo $errors['pages'] ?? ''; ?></div>
                    </div>

                    <button type="submit" name="btn_save" class="btn btn-primary w-100">Add Book</button>
                </form>
            </div>
        </div>

        <!-- عمود عرض الجدول[cite: 1] -->
        <div class="col-md-8">
            <div class="card p-3">
                <h5 class="card-title">Books List</h5>
                <table class="table table-striped table-hover mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Genre</th>
                            <th>Year</th>
                            <th>Pages</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($_SESSION['books'] as $book): ?>
                            <tr>
                                <td><?php echo $book['id']; ?></td>
                                <td><?php echo $book['title']; ?></td>
                                <td><?php echo $book['author']; ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo $book['genre']; ?></span></td>
                                <td><?php echo $book['year']; ?></td>
                                <td><?php echo $book['pages']; ?></td>
                                <td>
                                    <a href="index.php?del_id=<?php echo $book['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
