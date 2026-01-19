<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="max-width:500px;margin:auto;">
    <h3 style="color:var(--primary);text-align:center;"><?= isset($product) ? 'Edit Product' : 'Add Product' ?></h3>

    <form method="post"
          action="<?= isset($product)
            ? site_url('admin/product/update/'.$product['id'])
            : site_url('admin/product/store') ?>"
          enctype="multipart/form-data"
          style="margin-top:20px;">

        <label class="label">Category</label>
        <select name="category_id" class="input" required>
            <option value="">Select Category</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= isset($product) && $product['category_id']==$cat['id'] ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="label">Product Name</label>
        <input type="text" name="name" class="input" placeholder="Product Name"
               value="<?= $product['name'] ?? '' ?>" required>

        <label class="label">Price</label>
        <input type="number" name="price" class="input" placeholder="Price"
               value="<?= $product['price'] ?? '' ?>" required>

        <label class="label">Stock</label>
        <input type="number" name="stock" class="input" placeholder="Stock"
               value="<?= $product['stock'] ?? '' ?>" required>

        <label class="label">Product Image</label>
        <input type="file" name="image" class="input" id="imageInput" <?= isset($product) ? '' : 'required' ?>>

        <?php if(isset($product) && $product['image']): ?>
            <img src="<?= base_url('uploads/'.$product['image']) ?>" class="preview" style="max-width:120px;margin-top:10px;border-radius:6px;">
        <?php else: ?>
            <img src="" class="preview" id="imagePreview" style="max-width:120px;margin-top:10px;border-radius:6px;display:none;">
        <?php endif; ?>

        <button type="submit" class="btn btn-success" style="margin-top:15px;width:100%;">
            <?= isset($product) ? 'Update Product' : 'Add Product' ?>
        </button>

        <a href="<?= site_url('admin/product') ?>" class="btn btn-danger" style="margin-top:10px;width:100%;text-align:center;display:block;">
            Cancel
        </a>
    </form>
</div>

<script>
// Image preview
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');

if(imageInput){
    imageInput.addEventListener('change', function(){
        const file = this.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
                if(imagePreview){
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
            }
            reader.readAsDataURL(file);
        } else if(imagePreview){
            imagePreview.src = '';
            imagePreview.style.display = 'none';
        }
    });
}
</script>

<?= $this->endSection() ?>
