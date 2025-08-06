<?php
/**
 * Add Gold Cart field to quick edit
 */
function indgc_add_quick_edit_field($column_name, $post_type) {
    if ($column_name !== 'gold_cart' || $post_type !== 'product') {
        return;
    }
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label class="alignleft">
                <input type="checkbox" name="indgc_premium_only" value="yes" />
                <span class="checkbox-title"><?php _e('Gold Cart Members Only', 'gold-cart'); ?></span>
            </label>
        </div>
    </fieldset>
    <?php
}

// Hook to quick edit
add_action('quick_edit_custom_box', 'indgc_add_quick_edit_field', 10, 2);