<?php
session_start();
include 'koneksi.php';

// Cek jika pengguna belum login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$upload_dir = 'uploads/';

// ========== PROFIL LOGIC ==========
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_type']) && $_POST['form_type'] == 'profil') {
    $full_name = $_POST['full_name'];
    $birth_info = $_POST['birth_info'];
    $hobbies = $_POST['hobbies'];
    $aspirations = $_POST['aspirations'];
    $profile_image_path = $_POST['existing_image_path'];

    // Handle file upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $new_image_name = basename($_FILES["profile_image"]["name"]);
        $target_file = $upload_dir . $new_image_name;
        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
            $profile_image_path = $target_file; // Update path to new image
        }
    }

    $stmt = $conn->prepare("UPDATE personal_info SET full_name=?, birth_info=?, hobbies=?, aspirations=?, profile_image_path=? WHERE id=1");
    $stmt->bind_param("sssss", $full_name, $birth_info, $hobbies, $aspirations, $profile_image_path);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?status=profile_updated");
    exit();
}


// ========== ARTIKEL LOGIC ==========
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_type']) && $_POST['form_type'] == 'artikel') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_path = $_POST['image_path'];
    $source = $_POST['source'];
    
    if (isset($_POST['id']) && !empty($_POST['id'])) { // UPDATE
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE articles SET title=?, content=?, image_path=?, source=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $content, $image_path, $source, $id);
        $stmt->execute();
        $stmt->close();
    } else { // CREATE
        $stmt = $conn->prepare("INSERT INTO articles (title, content, image_path, source) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $content, $image_path, $source);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: admin.php?active_tab=artikel");
    exit();
}
if (isset($_GET['delete_article'])) {
    $id = $_GET['delete_article'];
    $stmt = $conn->prepare("DELETE FROM articles WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?active_tab=artikel");
    exit();
}

// ========== SKILLS LOGIC ==========
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_type']) && $_POST['form_type'] == 'skill') {
    $skill_name = $_POST['skill_name'];
    $description = $_POST['description'];
    $image_path = $_POST['existing_image_path'];

    if (isset($_FILES['skill_image']) && $_FILES['skill_image']['error'] == 0) {
        $new_image_name = time() . '_' . basename($_FILES["skill_image"]["name"]);
        $target_file = $upload_dir . $new_image_name;
        if (move_uploaded_file($_FILES["skill_image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) { // UPDATE
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE skills SET skill_name=?, description=?, image_path=? WHERE id=?");
        $stmt->bind_param("sssi", $skill_name, $description, $image_path, $id);
    } else { // CREATE
        $stmt = $conn->prepare("INSERT INTO skills (skill_name, description, image_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $skill_name, $description, $image_path);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?active_tab=skills");
    exit();
}
if (isset($_GET['delete_skill'])) {
    $id = $_GET['delete_skill'];
    $stmt = $conn->prepare("DELETE FROM skills WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?active_tab=skills");
    exit();
}

// Fetch data for forms
$profil = $conn->query("SELECT * FROM personal_info WHERE id=1")->fetch_assoc();
$articles = $conn->query("SELECT id, title FROM articles ORDER BY id DESC");
$skills = $conn->query("SELECT * FROM skills ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 2rem; max-width: 900px; margin: auto; }
        .form-section, .list-section { background-color: #f9f9f9; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: .5rem; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: .5rem; border: 1px solid #ddd; border-radius: 4px; }
        .form-group textarea { min-height: 150px; }
        .btn { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background-color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .tab-nav { border-bottom: 2px solid #dee2e6; margin-bottom: 1.5rem; }
        .tab-nav a { display: inline-block; padding: 10px 15px; border: 1px solid transparent; margin-bottom: -2px; text-decoration: none; color: #007bff; }
        .tab-nav a.active { border-color: #dee2e6 #dee2e6 #fff; border-bottom: 2px solid #fff; background-color: #fff; font-weight: bold; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <div class="admin-container">
        <nav>
            <a href="artikel.php">Lihat Situs</a>
            <a href="admin.php" class="active">Admin</a>
            <a href="logout.php" style="float: right;">Logout</a>
        </nav>

        <h1 style="text-align: center; margin-top: 2rem;">Admin Dashboard</h1>
        <p style="text-align: center;">Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>

        <div class="tab-nav">
            <a href="#profil" class="tab-link active">Kelola Profil</a>
            <a href="#artikel" class="tab-link">Kelola Artikel</a>
            <a href="#skills" class="tab-link">Kelola Skills</a>
        </div>

        <!-- Profil Tab -->
        <div id="profil" class="tab-content active">
            <section class="form-section">
                <h2>Update Informasi Profil</h2>
                <form action="admin.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="form_type" value="profil">
                    <input type="hidden" name="existing_image_path" value="<?php echo htmlspecialchars($profil['profile_image_path']); ?>">
                    <div class="form-group">
                        <label>Foto Profil Saat Ini</label>
                        <img src="<?php echo htmlspecialchars($profil['profile_image_path']); ?>" alt="Foto Profil" style="max-width: 150px; height: auto;">
                    </div>
                    <div class="form-group">
                        <label for="profile_image">Ganti Foto Profil</label>
                        <input type="file" id="profile_image" name="profile_image">
                    </div>
                    <div class="form-group">
                        <label for="full_name">Nama Lengkap</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($profil['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="birth_info">Info Kelahiran</label>
                        <input type="text" id="birth_info" name="birth_info" value="<?php echo htmlspecialchars($profil['birth_info']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="hobbies">Hobi</label>
                        <input type="text" id="hobbies" name="hobbies" value="<?php echo htmlspecialchars($profil['hobbies']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="aspirations">Cita-cita</label>
                        <input type="text" id="aspirations" name="aspirations" value="<?php echo htmlspecialchars($profil['aspirations']); ?>" required>
                    </div>
                    <button type="submit" class="btn">Update Profil</button>
                </form>
            </section>
        </div>

        <!-- Artikel Tab -->
        <div id="artikel" class="tab-content">
            <?php include 'admin_articles_partial.php'; ?>
        </div>
        
        <!-- Skills Tab -->
        <div id="skills" class="tab-content">
            <?php include 'admin_skills_partial.php'; ?>
        </div>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.tab-link');
        const tabContents = document.querySelectorAll('.tab-content');
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('active_tab') || 'profil';

        function switchTab(tabId) {
            tabs.forEach(t => t.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            const selectedTab = document.querySelector(`.tab-link[href="#${tabId}"]`);
            const selectedContent = document.getElementById(tabId);

            if (selectedTab) selectedTab.classList.add('active');
            if (selectedContent) selectedContent.classList.add('active');
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                const tabId = this.getAttribute('href').substring(1);
                switchTab(tabId);
                // Update URL for state persistence
                window.history.pushState({}, '', `admin.php?active_tab=${tabId}`);
            });
        });

        // Activate tab based on URL parameter
        switchTab(activeTab);
    });
    </script>
</body>
</html>