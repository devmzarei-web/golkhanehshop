<?php
/**
 * The Template for displaying product archives, including the main shop page.
 * Optimized for SEO and clean DOM structure.
 */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' ); ?>

<main class="site-container shop-archive-page" dir="rtl" role="main">
    
    <header class="shop-custom-header">
        <nav class="shop-breadcrumbs" aria-label="Breadcrumb">
            <?php woocommerce_breadcrumb(); ?>
        </nav>
        
        <div class="shop-header-inner">
            <h1 class="page-title"><?php woocommerce_page_title(); ?></h1>
            
            <div class="shop-header-actions">
                <?php
                if ( woocommerce_product_loop() ) {
                    woocommerce_result_count();
                    woocommerce_catalog_ordering();
                }
                ?>
            </div>
        </div>
        
        <?php do_action( 'woocommerce_archive_description' ); ?>
    </header>

    <div class="shop-layout-grid">
        
        <aside class="shop-sidebar" role="complementary">
            <div class="shop-sidebar-sticky">
                <?php if ( is_active_sidebar( 'shop-sidebar' ) ) : ?>
                    <?php dynamic_sidebar( 'shop-sidebar' ); ?>
                <?php else: ?>
                    <div class="shop-widget">
                        <p class="empty-sidebar">ابزارک‌های فیلتر را از بخش نمایش > ابزارک‌ها به سایدبار فروشگاه اضافه کنید.</p>
                    </div>
                <?php endif; ?>
            </div>
        </aside>

        <section class="shop-main-content">
            <?php
            if ( woocommerce_product_loop() ) {
                woocommerce_product_loop_start();

                if ( wc_get_loop_prop( 'total' ) ) {
                    while ( have_posts() ) {
                        the_post();
                        do_action( 'woocommerce_shop_loop' );
                        wc_get_template_part( 'content', 'product' );
                    }
                }

                woocommerce_product_loop_end();
                woocommerce_pagination();
            } else {
                do_action( 'woocommerce_no_products_found' );
            }
            ?>
        </section>

    </div>
</main>

<?php get_footer( 'shop' ); ?>