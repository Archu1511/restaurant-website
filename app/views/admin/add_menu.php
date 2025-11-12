<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-6">
        <h2 class="section-title mb-4">
            <i class="fas fa-utensils me-2"></i> Add Menu Item
        </h2>

        <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

        <div class="neumorphic-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-tag text-primary me-2"></i> Item Name
                    </label>
                    <input type="text" name="name" class="form-control" 
                           placeholder="e.g., Paneer Tikka" required>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-tag text-primary me-2"></i> Category
                        </label>
                        <select name="category" class="form-select" required>
                            <option value="">-- Select Category --</option>
                            <option value="starters">Starters</option>
                            <option value="soups">Soups</option>
                            <option value="main_course">Main Course</option>
                            <option value="tandoori_roti">Tandoori Roti</option>
                            <option value="rice_bowl">Rice Bowl</option>
                            <option value="rice_and_noodle_combos">Rice & Noodle Combos</option>
                            <option value="mocktails">Mocktails</option>
                            <option value="desserts">Desserts</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-rupee-sign text-primary me-2"></i> Price (₹)
                        </label>
                        <input type="number" name="price" class="form-control" 
                               placeholder="0.00" step="0.01" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-align-left text-primary me-2"></i> Description
                    </label>
                    <textarea name="description" class="form-control" 
                              placeholder="Describe the dish, ingredients, etc." rows="4"
                              style="resize: vertical;"></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-image text-primary me-2"></i> Item Image
                    </label>
                    <div class="form-control d-flex align-items-center justify-content-center" 
                         style="padding: 2rem; cursor: pointer; min-height: 150px; background: linear-gradient(135deg, #f3f4f6, #e5e7eb); border: 2px dashed #d1d5db; border-radius: 12px;">
                        <input type="file" name="image" id="imageInput" class="form-control" 
                               accept="image/*" style="display: none;">
                        <div id="dropZone" class="text-center w-100">
                            <i class="fas fa-cloud-upload-alt fa-3x text-secondary mb-3"></i>
                            <p class="mb-1 fw-600">Drag & drop your image here</p>
                            <p class="small text-secondary">or click to select (Max 2MB. JPG/PNG recommended)</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-success flex-grow-1">
                        <i class="fas fa-check me-2"></i> Add Item
                    </button>
                    <a href="<?= Utility::pathToQuery('/admin') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const imageInput = document.getElementById('imageInput');
    const dropZone = document.querySelector('[id="dropZone"]').parentElement;

    // Click to select
    dropZone.addEventListener('click', () => imageInput.click());

    // Drag and drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--accent)';
        dropZone.style.background = 'rgba(255, 107, 53, 0.05)';
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = '#d1d5db';
        dropZone.style.background = '';
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        if (e.dataTransfer.files.length) {
            imageInput.files = e.dataTransfer.files;
            dropZone.style.borderColor = '#d1d5db';
            dropZone.style.background = '';
        }
    });

    // Show preview when file is selected
    imageInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            const file = e.target.files[0];
            const reader = new FileReader();
            reader.onload = (event) => {
                document.getElementById('dropZone').innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                        <p class="mb-0 fw-600">${file.name}</p>
                        <small class="text-secondary">${(file.size / 1024).toFixed(2)} KB</small>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    });
</script>