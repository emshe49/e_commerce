<?= $this->extend('admin/layout') ?> 
<!-- Extends the main admin layout -->

<?= $this->section('content') ?> 
<!-- Starts the content section -->

<div class="card">
    <!-- Card container for categories table -->

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px" >
       
    <!-- Header section with title and add button -->

        <h3>Categories</h3>
        <!-- Page heading -->

        <a href="<?= site_url('admin/category/create') ?>" class="btn btn-success">
            <!-- Link to add new category -->
            + Add Category
        </a>
    </div>

    <table>
        <!-- Categories table -->

        <tr>
            <!-- Table headings -->
            <th>ID</th>
            <th>Category Name</th>
            <th>Action</th>
        </tr>

        <?php foreach($categories as $c): ?>
        <!-- Loop through all categories -->

        <tr>
            <!-- Single category row -->

            <td><?= $c['id'] ?></td>
            <!-- Category ID -->

            <td><?= esc($c['name']) ?></td>
            <!-- Category name (escaped for security) -->

            <td>
                <!-- Action buttons -->
                <a href="<?= site_url('admin/category/edit/'.$c['id']) ?>" class="btn btn-primary" style="margin-right: 10px;">Edit</a>
                <a href="<?= site_url('admin/category/delete/'.$c['id']) ?>" class="btn btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
            </td>
        </tr>

        <?php endforeach; ?>
        <!-- End category loop -->
    </table>
</div>

<?= $this->endSection() ?> 
<!-- Ends the content section -->

