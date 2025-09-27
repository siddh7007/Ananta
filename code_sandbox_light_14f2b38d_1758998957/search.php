<?php
/**
 * The template for displaying search results pages
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        
        <header class="page-header section-padding">
            <h1 class="page-title">
                <?php
                printf(
                    esc_html__('Search Results for: %s', 'ananta-cables'),
                    '<span class="search-query">' . get_search_query() . '</span>'
                );
                ?>
            </h1>
            
            <div class="search-form-container">
                <?php get_search_form(); ?>
            </div>
        </header><!-- .page-header -->
        
        <div class="search-results section-padding">
            <?php if (have_posts()) : ?>
                
                <div class="results-summary">
                    <p>
                        <?php
                        global $wp_query;
                        printf(
                            esc_html(_n(
                                'Found %d result for your search.',
                                'Found %d results for your search.',
                                $wp_query->found_posts,
                                'ananta-cables'
                            )),
                            $wp_query->found_posts
                        );
                        ?>
                    </p>
                </div>
                
                <div class="search-results-list">
                    <?php while (have_posts()) : ?>
                        <?php the_post(); ?>
                        
                        <article id="post-<?php the_ID(); ?>" <?php post_class('search-result-item'); ?>>
                            
                            <header class="entry-header">
                                <h2 class="entry-title">
                                    <a href="<?php the_permalink(); ?>" rel="bookmark">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                
                                <div class="entry-meta">
                                    <span class="post-type">
                                        <?php
                                        $post_type_obj = get_post_type_object(get_post_type());
                                        echo esc_html($post_type_obj->labels->singular_name);
                                        ?>
                                    </span>
                                    
                                    <?php if ('post' === get_post_type()) : ?>
                                        <span class="posted-on">
                                            <time class="entry-date published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                                <?php echo esc_html(get_the_date()); ?>
                                            </time>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </header>
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-thumbnail">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php esc_html_e('Read More', 'ananta-cables'); ?>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </footer>
                            
                        </article>
                        
                    <?php endwhile; ?>
                </div>
                
                <?php
                // Pagination
                the_posts_navigation(array(
                    'prev_text' => esc_html__('&larr; Previous Results', 'ananta-cables'),
                    'next_text' => esc_html__('More Results &rarr;', 'ananta-cables'),
                ));
                ?>
                
            <?php else : ?>
                
                <div class="no-results">
                    <h2><?php esc_html_e('Nothing Found', 'ananta-cables'); ?></h2>
                    <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'ananta-cables'); ?></p>
                    
                    <div class="search-suggestions">
                        <h3><?php esc_html_e('Search Suggestions:', 'ananta-cables'); ?></h3>
                        <ul>
                            <li><?php esc_html_e('Try different keywords or phrases', 'ananta-cables'); ?></li>
                            <li><?php esc_html_e('Use more general terms', 'ananta-cables'); ?></li>
                            <li><?php esc_html_e('Check your spelling', 'ananta-cables'); ?></li>
                            <li><?php esc_html_e('Try searching for related topics', 'ananta-cables'); ?></li>
                        </ul>
                    </div>
                    
                    <div class="popular-searches">
                        <h3><?php esc_html_e('Popular Searches:', 'ananta-cables'); ?></h3>
                        <div class="search-tags">
                            <a href="<?php echo esc_url(home_url('?s=custom+cables')); ?>" class="search-tag">Custom Cables</a>
                            <a href="<?php echo esc_url(home_url('?s=medical+cables')); ?>" class="search-tag">Medical Cables</a>
                            <a href="<?php echo esc_url(home_url('?s=aerospace')); ?>" class="search-tag">Aerospace</a>
                            <a href="<?php echo esc_url(home_url('?s=overmolding')); ?>" class="search-tag">Overmolding</a>
                            <a href="<?php echo esc_url(home_url('?s=assembly')); ?>" class="search-tag">Cable Assembly</a>
                        </div>
                    </div>
                    
                    <div class="helpful-links">
                        <h3><?php esc_html_e('Try These Pages Instead:', 'ananta-cables'); ?></h3>
                        <div class="link-grid">
                            <a href="<?php echo esc_url(home_url('/capabilities/')); ?>" class="helpful-link">
                                <i class="fas fa-cogs"></i>
                                <?php esc_html_e('Our Capabilities', 'ananta-cables'); ?>
                            </a>
                            <a href="<?php echo esc_url(home_url('/industries/')); ?>" class="helpful-link">
                                <i class="fas fa-industry"></i>
                                <?php esc_html_e('Industries We Serve', 'ananta-cables'); ?>
                            </a>
                            <a href="<?php echo esc_url(home_url('/configure-cable/')); ?>" class="helpful-link">
                                <i class="fas fa-tools"></i>
                                <?php esc_html_e('Configure Cable', 'ananta-cables'); ?>
                            </a>
                            <a href="<?php echo esc_url(home_url('/resources/')); ?>" class="helpful-link">
                                <i class="fas fa-book"></i>
                                <?php esc_html_e('Technical Resources', 'ananta-cables'); ?>
                            </a>
                        </div>
                    </div>
                </div>
                
            <?php endif; ?>
        </div>
        
    </div>
</main><!-- #primary -->

<style>
.search-query {
    color: #0066cc;
    font-style: italic;
}

.search-form-container {
    margin-top: 2rem;
}

.results-summary {
    background: #f8f9fa;
    padding: 1rem 2rem;
    border-radius: 8px;
    margin-bottom: 2rem;
}

.search-result-item {
    background: white;
    padding: 2rem;
    margin-bottom: 2rem;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.search-result-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.12);
}

.entry-title a {
    color: #333;
    text-decoration: none;
}

.entry-title a:hover {
    color: #0066cc;
}

.entry-meta {
    margin: 0.5rem 0 1rem 0;
    font-size: 0.875rem;
    color: #666;
}

.post-type {
    background: #0066cc;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.75rem;
    text-transform: uppercase;
    font-weight: 600;
}

.post-thumbnail {
    margin: 1rem 0;
}

.post-thumbnail img {
    border-radius: 8px;
}

.read-more {
    color: #0066cc;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.read-more:hover {
    color: #004499;
}

.read-more i {
    margin-left: 0.5rem;
    font-size: 0.875rem;
}

.no-results {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.search-suggestions ul {
    text-align: left;
    display: inline-block;
    margin: 1rem 0;
}

.search-tags {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.5rem;
    margin: 1rem 0;
}

.search-tag {
    background: #f8f9fa;
    color: #0066cc;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.search-tag:hover {
    background: #0066cc;
    color: white;
}

.link-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin: 2rem 0;
}

.helpful-link {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-decoration: none;
    color: #333;
    transition: transform 0.3s ease;
    text-align: center;
}

.helpful-link:hover {
    transform: translateY(-2px);
    color: #0066cc;
}

.helpful-link i {
    display: block;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    color: #0066cc;
}

@media (max-width: 768px) {
    .search-result-item {
        padding: 1.5rem;
    }
    
    .search-tags {
        justify-content: flex-start;
    }
    
    .link-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php get_footer(); ?>