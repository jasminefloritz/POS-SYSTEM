<?php
//admin\categories.php
include('../includes/header.php');
include('../config/db.php');


// if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
//     header("Location: ../auth/login.php");
//     exit();
// }

/* ADD CATEGORY */
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    // prevent duplicates
    $check = mysqli_query($conn, "SELECT id FROM categories WHERE name='$name'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "UPDATE categories SET is_active = 0 WHERE id=$id");
    header("Location: categories.php?msg=Category+deleted");
    exit();
}
$cats = mysqli_query($conn, "SELECT * FROM categories WHERE is_active = 1 ORDER BY name ASC");

// /* FETCH CATEGORIES */
// $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container d-flex justify-content-center">
    <div style="width: 100%; max-width: 800px;">
        <h3>Category Management</h3>

        <!-- ADD CATEGORY FORM -->
        <div class="card-box">
            <form method="POST" class="row g-2 align-items-end">
                <div class="col-md-9">
                    <input type="text" name="name" placeholder="Category Name" required class="form-control">
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" name="add" class="btn btn-success">Add Category</button>
                </div>
            </form>
        </div>

        <!-- CATEGORY TABLE -->
        <div id="successMsg" class="alert alert-success" style="display:none;"></div>
        <table class="table table-bordered table-striped" id="categoriesTable">
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th class="text-center" width="150">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($c = mysqli_fetch_assoc($cats)) { ?>
                    <tr data-id="<?= $c['id']; ?>">
                        <td class="category-name"><?= htmlspecialchars($c['name']); ?></td>
                        <td class="text-center">
                            <!-- Edit button -->
                            <button class="btn btn-primary btn-sm edit-btn" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <!-- Delete button -->
                            <a
                                href="?delete=<?= $c['id'] ?>"
                                onclick="return confirm('Delete this category?')"
                                class="btn btn-danger btn-sm"
                                title="Delete">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../assets/js/jquery-3.7.1.js"></script>
<script>
    $(document).ready(function() {

        // Click Edit button
        $('#categoriesTable').on('click', '.edit-btn', function() {
            let row = $(this).closest('tr');
            let nameCell = row.find('.category-name');
            let currentName = nameCell.text().trim();

            // Replace text with input
            nameCell.html('<input type="text" class="form-control form-control-sm" value="' + currentName + '">');
            nameCell.addClass('editing');

            // Change Edit button to Save button
            $(this)
                .removeClass('btn-primary edit-btn')
                .addClass('btn-success save-btn')
                .html('<i class="bi bi-check-lg"></i>')
                .attr('title', 'Save');
        });

        // Click Save button
        $('#categoriesTable').on('click', '.save-btn', function() {
            let row = $(this).closest('tr');
            let id = row.data('id');
            let nameInput = row.find('.category-name input');
            let newName = nameInput.val().trim();
            let button = $(this);

            if (newName === '') {
                alert('Category name cannot be empty!');
                return;
            }

            // AJAX request to update category
            $.post('../ajax/category_edit_ajax.php', {
                id: id,
                name: newName
            }, function(response) {
                response = response.trim();
                if (response === 'success') {
                    // Update table
                    row.find('.category-name').text(newName).removeClass('editing');

                    // Change button back to Edit
                    button
                        .removeClass('btn-success save-btn')
                        .addClass('btn-primary edit-btn')
                        .html('<i class="bi bi-pencil-square"></i>')
                        .attr('title', 'Edit');

                    $('#successMsg').text('Category updated successfully!').fadeIn().delay(2000).fadeOut();
                } else {
                    alert(response);
                }
            }).fail(function() {
                alert('AJAX request failed. Check console/network.');
            });
        });

    });
</script>