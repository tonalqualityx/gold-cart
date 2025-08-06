export default {
    init() {
        console.log('Gold Cart: Quick Edit initialized');
        
        // Store original inline edit post function
        const originalInlineEditPost = window.inlineEditPost ? window.inlineEditPost.edit : null;
        
        if (!originalInlineEditPost) {
            return;
        }
        
        // Override the function
        window.inlineEditPost.edit = function(id) {
            // Call original function
            originalInlineEditPost.apply(this, arguments);
            
            // Get the post ID
            let postId = 0;
            if (typeof(id) === 'object') {
                postId = parseInt(this.getId(id));
            }
            
            if (postId > 0) {
                // Get the edit row
                const editRow = document.getElementById('edit-' + postId);
                const postRow = document.getElementById('post-' + postId);
                
                if (editRow && postRow) {
                    // Get the current Gold Cart status from the column
                    const goldCartColumn = postRow.querySelector('.column-gold_cart .indgc-premium-badge');
                    const isPremium = goldCartColumn ? true : false;
                    
                    // Set the checkbox in quick edit
                    const checkbox = editRow.querySelector('input[name="indgc_premium_only"]');
                    if (checkbox) {
                        checkbox.checked = isPremium;
                    }
                }
            }
        };
        
        // Add save handler
        this.initSaveHandler();
    },
    
    initSaveHandler() {
        // Listen for save button clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('save') && e.target.closest('.inline-edit-row')) {
                const row = e.target.closest('.inline-edit-row');
                const postId = row.id.replace('edit-', '');
                
                // After save, update the column display
                setTimeout(() => {
                    this.updateColumnDisplay(postId);
                }, 1000);
            }
        });
    },
    
    updateColumnDisplay(postId) {
        const postRow = document.getElementById('post-' + postId);
        if (!postRow) return;
        
        // Check if we need to update via AJAX
        const checkbox = document.querySelector('#edit-' + postId + ' input[name="indgc_premium_only"]');
        const column = postRow.querySelector('.column-gold_cart');
        
        if (checkbox && column) {
            if (checkbox.checked) {
                column.innerHTML = '<span class="indgc-premium-badge" data-product-id="' + postId + '" style="color: #d4af37; font-size: 20px;" title="Gold Cart Members Only">★</span>';
            } else {
                column.innerHTML = '<span class="indgc-standard-badge" data-product-id="' + postId + '" style="color: #ccc;">–</span>';
            }
        }
    }
};