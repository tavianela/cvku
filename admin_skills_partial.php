<?php
// This is a partial file, intended to be included in admin.php
// It assumes $conn is available from the parent file.

// Handle pre-filling form for EDIT
$skill_to_edit = [
    'id' => null, 'skill_name' => '', 'description' => '', 'image_path' => ''
];
$skill_form_button_text = 'Tambah Skill';
if (isset($_GET['edit_skill'])) {
    $id = $_GET['edit_skill'];
    $result = $conn->query("SELECT * FROM skills WHERE id = " . intval($id));
    if ($result->num_rows > 0) {
        $skill_to_edit = $result->fetch_assoc();
        $skill_form_button_text = 'Update Skill';
    }
}
?>

<section class="form-section">
    <h2><?php echo $skill_form_button_text; ?></h2>
    <form action="admin.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="form_type" value="skill">
        <?php if ($skill_to_edit['id']): ?>
            <input type="hidden" name="id" value="<?php echo $skill_to_edit['id']; ?>">
        <?php endif; ?>
        <input type="hidden" name="existing_image_path" value="<?php echo htmlspecialchars($skill_to_edit['image_path']); ?>">

        <div class="form-group">
            <label for="skill_name">Nama Skill</label>
            <input type="text" id="skill_name" name="skill_name" value="<?php echo htmlspecialchars($skill_to_edit['skill_name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($skill_to_edit['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Gambar Skill Saat Ini</label>
            <?php if (!empty($skill_to_edit['image_path'])): ?>
                <img src="<?php echo htmlspecialchars($skill_to_edit['image_path']); ?>" alt="Gambar Skill" style="max-width: 100px; height: auto;">
            <?php else: ?>
                <p>Tidak ada gambar.</p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="skill_image">Upload Gambar Baru (Opsional)</label>
            <input type="file" id="skill_image" name="skill_image">
        </div>
        <button type="submit" class="btn"><?php echo $skill_form_button_text; ?></button>
    </form>
</section>

<section class="list-section">
    <h2>Daftar Skills</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Skill</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $skills_result = $conn->query("SELECT id, skill_name, image_path FROM skills ORDER BY id DESC");
            if ($skills_result->num_rows > 0) {
                while($row = $skills_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['skill_name']) . "</td>";
                    echo "<td>";
                    if (!empty($row['image_path'])) {
                        echo "<img src='" . htmlspecialchars($row['image_path']) . "' alt='Gambar Skill' style='max-width: 50px; height: auto;'>";
                    } else {
                        echo "Tidak ada";
                    }
                    echo "</td>";
                    echo "<td>";
                    echo "<a href='admin.php?active_tab=skills&edit_skill=" . $row['id'] . "'>Edit</a>";
                    echo "<a href='admin.php?delete_skill=" . $row['id'] . "' onclick='return confirm(\"Yakin?\");' style='color: red;'>Delete</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Belum ada skills.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>
