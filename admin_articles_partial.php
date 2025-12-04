<?php
// This is a partial file, intended to be included in admin.php
// It assumes $conn is available from the parent file.

// Handle pre-filling form for EDIT
$article_to_edit = [
    'id' => null, 'title' => '', 'content' => '', 'image_path' => '', 'source' => ''
];
$article_form_button_text = 'Tambah Artikel';
if (isset($_GET['edit_article'])) {
    $id = $_GET['edit_article'];
    $result = $conn->query("SELECT * FROM articles WHERE id = " . intval($id));
    if ($result->num_rows > 0) {
        $article_to_edit = $result->fetch_assoc();
        $article_form_button_text = 'Update Artikel';
    }
}
?>

<section class="form-section">
    <h2><?php echo $article_form_button_text; ?></h2>
    <form action="admin.php" method="POST">
        <input type="hidden" name="form_type" value="artikel">
        <?php if ($article_to_edit['id']): ?>
            <input type="hidden" name="id" value="<?php echo $article_to_edit['id']; ?>">
        <?php endif; ?>
        <div class="form-group">
            <label for="title">Judul</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($article_to_edit['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="content">Konten</label>
            <textarea id="content" name="content" required><?php echo htmlspecialchars($article_to_edit['content']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="image_path">Path Gambar (e.g., ayamayam/ayambakar.JPG)</label>
            <input type="text" id="image_path" name="image_path" value="<?php echo htmlspecialchars($article_to_edit['image_path']); ?>">
        </div>
        <div class="form-group">
            <label for="source">Sumber</label>
            <input type="text" id="source" name="source" value="<?php echo htmlspecialchars($article_to_edit['source']); ?>">
        </div>
        <button type="submit" class="btn"><?php echo $article_form_button_text; ?></button>
    </form>
</section>

<section class="list-section">
    <h2>Daftar Artikel</h2>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $articles_result = $conn->query("SELECT id, title FROM articles ORDER BY id DESC");
            if ($articles_result->num_rows > 0) {
                while($row = $articles_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                    echo "<td>";
                    echo "<a href='admin.php?active_tab=artikel&edit_article=" . $row['id'] . "'>Edit</a>";
                    echo "<a href='admin.php?delete_article=" . $row['id'] . "' onclick='return confirm(\"Yakin\");' style='color: red;'>Delete</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2'>Belum ada artikel.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>
