// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Get elements
    const fileInput = document.getElementById('post');
    const uploadBtn = document.querySelector('.upload-btn');
    const ifNoImageSelected = document.querySelector('.ifNoImageSelected');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const changeBtn = document.querySelector('.change-btn');
    const shareBtn = document.getElementById('shareBtn');
    const captionInput = document.getElementById('captionInput');
    
    let selectedFile = null;

    // File input change event
    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            handleImageSelect(file);
        }
    });

    // Click on upload area to trigger file input
    uploadBtn.addEventListener('click', function(event) {
        event.preventDefault();
        if (!selectedFile) {
            fileInput.click();
        }
    });

    // Change button functionality
    changeBtn.addEventListener('click', function(event) {
        event.preventDefault();
        event.stopPropagation();
        changeImage();
    });

    // Drag and drop functionality
    uploadBtn.addEventListener('dragover', function(event) {
        event.preventDefault();
        uploadBtn.style.backgroundColor = '#f0f0f0';
    });

    uploadBtn.addEventListener('dragleave', function(event) {
        event.preventDefault();
        uploadBtn.style.backgroundColor = '';
    });

    uploadBtn.addEventListener('drop', function(event) {
        event.preventDefault();
        uploadBtn.style.backgroundColor = '';
        
        const files = event.dataTransfer.files;
        if (files.length > 0) {
            // Set the file to the input
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            fileInput.files = dt.files;
            
            handleImageSelect(files[0]);
        }
    });

    // Caption input for enabling/disabling share button
    captionInput.addEventListener('input', function() {
        checkFormValid();
    });

    // Handle image selection and preview
    function handleImageSelect(file) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!validTypes.includes(file.type.toLowerCase())) {
            alert('Please select a valid image file (JPEG, PNG, GIF, or WebP)');
            fileInput.value = '';
            return;
        }

        // Validate file size (max 10MB)
        const maxSize = 10 * 1024 * 1024; // 10MB in bytes
        if (file.size > maxSize) {
            alert('File size must be less than 10MB');
            fileInput.value = '';
            return;
        }

        selectedFile = file;
        
        // Create file reader to preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            showImagePreview();
            checkFormValid();
        };
        reader.readAsDataURL(file);
    }

    // Show image preview and hide upload area
    function showImagePreview() {
        ifNoImageSelected.style.display = 'none';
        imagePreview.style.display = 'block';
    }

    // Hide image preview and show upload area
    function hideImagePreview() {
        ifNoImageSelected.style.display = 'flex';
        imagePreview.style.display = 'none';
    }

    // Change image functionality
    function changeImage() {
        hideImagePreview();
        fileInput.value = '';
        selectedFile = null;
        previewImg.src = '';
        checkFormValid();
    }

    // Check if form is valid and enable/disable share button
    function checkFormValid() {
        const hasImage = selectedFile !== null;
        
        if (hasImage) {
            shareBtn.disabled = false;
            shareBtn.style.opacity = '1';
            shareBtn.style.cursor = 'pointer';
        } else {
            shareBtn.disabled = true;
            shareBtn.style.opacity = '0.5';
            shareBtn.style.cursor = 'not-allowed';
        }
    }

    // Form submission handling
    const form = document.querySelector('.create-post-form');
    form.addEventListener('submit', function(event) {
        if (!selectedFile) {
            event.preventDefault();
            alert('Please select an image first');
            return false;
        }
        
        // Show loading state
        shareBtn.textContent = 'Sharing...';
        shareBtn.disabled = true;
        
        // Form will submit normally to CreatePost.php
        return true;
    });

    // Initialize form state
    checkFormValid();
    
    // Initially hide image preview
    imagePreview.style.display = 'none';
});

// Additional CSS to make it work properly (add this to your CSS file)
const additionalCSS = `
.upload-btn {
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    border: 2px dashed #dbdbdb;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
}

.upload-btn:hover {
    border-color: #0095f6;
    background-color: #fafafa;
}

.ifNoImageSelected {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 40px;
}

.image-preview {
    position: relative;
    width: 100%;
    height: 100%;
    display: none;
}

.preview-img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 8px;
}

.change-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
}

.change-btn:hover {
    background: rgba(0, 0, 0, 0.9);
}

#shareBtn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.upload-icon {
    width: 96px;
    height: 96px;
    margin-bottom: 16px;
    opacity: 0.6;
}
`;