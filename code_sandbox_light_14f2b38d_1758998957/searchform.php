<?php
/**
 * Template for displaying search form
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="search-form-wrapper">
        <label for="search-field" class="screen-reader-text">
            <?php esc_html_e('Search for:', 'ananta-cables'); ?>
        </label>
        <input 
            type="search" 
            id="search-field"
            class="search-field" 
            placeholder="<?php esc_attr_e('Search cables, services, industries...', 'ananta-cables'); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s"
        />
        <button type="submit" class="search-submit">
            <i class="fas fa-search" aria-hidden="true"></i>
            <span class="screen-reader-text"><?php esc_html_e('Search', 'ananta-cables'); ?></span>
        </button>
    </div>
</form>

<style>
.search-form {
    max-width: 400px;
    margin: 0 auto;
}

.search-form-wrapper {
    position: relative;
    display: flex;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.search-field {
    flex: 1;
    padding: 12px 20px;
    border: 1px solid #ddd;
    border-right: none;
    font-size: 1rem;
    outline: none;
    background: white;
}

.search-field:focus {
    border-color: #0066cc;
}

.search-submit {
    padding: 12px 20px;
    background: #0066cc;
    color: white;
    border: 1px solid #0066cc;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.search-submit:hover {
    background: #004499;
    border-color: #004499;
}

@media (max-width: 768px) {
    .search-form {
        max-width: 100%;
    }
    
    .search-field {
        padding: 10px 15px;
        font-size: 0.9rem;
    }
    
    .search-submit {
        padding: 10px 15px;
    }
}
</style>