<?php
/**
 * Front Page Template (Products Prioritized)
 */
defined( 'ABSPATH' ) || exit;
get_header(); ?>

<?php
// Fetch Customizer Data (with fallbacks)
$hero_badge           = get_theme_mod('hero_badge', 'PREMIUM INTERIOR COLLECTION');
$hero_title_main      = get_theme_mod('hero_title_main', 'تلفیق مدرنیته و اصالت <br>در چیدمان');
$hero_title_highlight = get_theme_mod('hero_title_highlight', 'لوکس خانه شما');
$hero_desc            = get_theme_mod('hero_desc', 'جزئیات ظریف دکوراسیون داخلی برند گلخانه، روح هنری عمیق و فضایی آرام و مینیمال را به خانه‌تان هدیه می‌دهد.');
$hero_btn1_text       = get_theme_mod('hero_btn1_text', 'ورود به فروشگاه گلخانه');
$hero_btn1_url        = get_theme_mod('hero_btn1_url', '/shop');
$hero_btn2_text       = get_theme_mod('hero_btn2_text', 'مشاهده کالکشن جدید');
$hero_btn2_url        = get_theme_mod('hero_btn2_url', '#new-arrivals');

// Image Fallbacks
$hero_img_1 = get_theme_mod('hero_image_1') ? get_theme_mod('hero_image_1') : get_template_directory_uri() . '/assets/images/hero-main.jpg';
$hero_img_2 = get_theme_mod('hero_image_2') ? get_theme_mod('hero_image_2') : get_template_directory_uri() . '/assets/images/hero-sub.jpg';
$hero_img_3 = get_theme_mod('hero_image_3') ? get_theme_mod('hero_image_3') : get_template_directory_uri() . '/assets/images/hero-3.jpg';
$hero_img_4 = get_theme_mod('hero_image_4') ? get_theme_mod('hero_image_4') : get_template_directory_uri() . '/assets/images/hero-4.jpg';

// URL Links for the Images (Link these to promos/categories via Customizer later)
$hero_url_1 = get_theme_mod('hero_url_1', '/shop');
$hero_url_2 = get_theme_mod('hero_url_2', '/shop');
$hero_url_3 = get_theme_mod('hero_url_3', '/shop');
$hero_url_4 = get_theme_mod('hero_url_4', '/shop');
?>

<main id="primary" class="site-main" role="main">

    <section class="hero-section" aria-label="معرفی فروشگاه">
        <div class="site-container hero-grid">
            <div class="hero-content">
                <span class="hero-badge"><?php echo esc_html($hero_badge); ?></span>
                <h1 class="hero-title"><?php echo wp_kses_post($hero_title_main); ?> <span><?php echo esc_html($hero_title_highlight); ?></span></h1>
                <p class="hero-description"><?php echo esc_html($hero_desc); ?></p>
                <div class="hero-actions">
                    <a href="<?php echo esc_url($hero_btn1_url); ?>" class="btn-primary"><?php echo esc_html($hero_btn1_text); ?></a>
                    <a href="<?php echo esc_url($hero_btn2_url); ?>" class="btn-secondary"><?php echo esc_html($hero_btn2_text); ?></a>
                </div>
            </div>
            
            <div class="hero-3d-slider" id="autoHeroSlider">
                <div class="hero-slide slide-active">
                    <a href="/shop" style="display:block;width:100%;height:100%;">
                        <img src="<?php echo esc_url($hero_img_1); ?>" alt="Promo 1" onerror="this.style.display='none'">
                    </a>
                </div>
                <div class="hero-slide slide-next-1">
                    <a href="/shop" style="display:block;width:100%;height:100%;">
                        <img src="<?php echo esc_url($hero_img_2); ?>" alt="Promo 2" onerror="this.style.display='none'">
                    </a>
                </div>
                <div class="hero-slide slide-next-2">
                    <a href="/shop" style="display:block;width:100%;height:100%;">
                        <img src="<?php echo esc_url($hero_img_3); ?>" alt="Promo 3" onerror="this.style.display='none'">
                    </a>
                </div>
                <div class="hero-slide slide-hidden">
                    <a href="/shop" style="display:block;width:100%;height:100%;">
                        <img src="<?php echo esc_url($hero_img_4); ?>" alt="Promo 4" onerror="this.style.display='none'">
                    </a>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const slider = document.getElementById('autoHeroSlider');
                const slides = Array.from(slider.querySelectorAll('.hero-slide'));
                if (!slides.length) return;

                let currentIndex = 0;
                const desktopClasses = ['slide-active', 'slide-next-1', 'slide-next-2', 'slide-hidden'];

                function autoSlide() {
                    if (window.innerWidth <= 768) {
                        // Mobile Horizontal Auto-Swipe
                        currentIndex = (currentIndex + 1) % slides.length;
                        const scrollPos = slides[currentIndex].offsetLeft - slider.offsetLeft;
                        slider.scrollTo({ left: scrollPos, behavior: 'smooth' });
                    } else {
                        // PC 3D Stack Auto-Rotate
                        currentIndex = (currentIndex + 1) % slides.length;
                        slides.forEach((slide, i) => {
                            slide.classList.remove(...desktopClasses);
                            let classPos = (i - currentIndex + slides.length) % slides.length;
                            if (classPos < 3) {
                                slide.classList.add(desktopClasses[classPos]);
                            } else {
                                slide.classList.add('slide-hidden');
                            }
                        });
                    }
                }
                setInterval(autoSlide, 3500); // Rotates every 3.5 seconds
            });
        </script>
    </section>

    <?php
    // --- 2. SUGGESTED PRODUCTS CAROUSEL (پیشنهاد گلخانه) ---
    $suggested_products = array();

    if ( function_exists( 'wc_get_products' ) ) {
        // Query products marked with _golkhane_is_suggested = 'yes'
        $suggested_products = wc_get_products( array(
            'status'     => 'publish',
            'limit'      => 12,
            'meta_key'   => '_golkhane_is_suggested',
            'meta_value' => 'yes',
            'orderby'    => 'date',
            'order'      => 'DESC',
        ) );
    }

    // Direct WP_Query fallback check
    if ( empty( $suggested_products ) ) {
        $direct_sugg_query = new WP_Query( array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 12,
            'meta_query'     => array(
                array(
                    'key'     => '_golkhane_is_suggested',
                    'value'   => 'yes',
                    'compare' => '=',
                ),
            ),
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ) );

        if ( $direct_sugg_query->have_posts() ) {
            foreach ( $direct_sugg_query->posts as $p_post ) {
                $p_obj = wc_get_product( $p_post->ID );
                if ( $p_obj ) {
                    $suggested_products[] = $p_obj;
                }
            }
            wp_reset_postdata();
        }
    }

    if ( ! empty( $suggested_products ) ) :
    ?>
    <section id="suggested-products" class="product-carousel-section product-carousel-section--suggested">
        <div class="site-container">
            <div class="section-header section-header--flex">
                <div>
                    <h2>پیشنهاد گلخانه</h2>
                    <p>محصولات دکوراتیو منتخب برای شما</p>
                </div>
                <a href="<?php echo esc_url(wc_get_page_permalink( 'shop' )); ?>" class="view-all-link">مشاهده همه فروشگاه <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></a>
            </div>

            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <?php
                    foreach ( $suggested_products as $s_prod ) :
                        if ( ! is_object( $s_prod ) || ! $s_prod->is_visible() ) continue;
                        $s_id   = $s_prod->get_id();
                        $s_link = get_permalink( $s_id );
                        $attachment_ids = $s_prod->get_gallery_image_ids();
                        ?>
                        <article class="carousel-card">
                            <div class="product-card<?php echo ( is_a( $s_prod, 'WC_Product' ) && ! $s_prod->is_in_stock() ) ? ' is-out-of-stock' : ''; ?>">
                                <div class="product-card__gallery">
                                    <a href="<?php echo esc_url( $s_link ); ?>">
                                        <?php 
                                        $primary_img_id = $s_prod->get_image_id();
                                        if ( $primary_img_id ) {
                                            echo wp_get_attachment_image( $primary_img_id, 'full', false, array( 'class' => 'img-primary', 'alt' => esc_attr( $s_prod->get_name() ) ) );
                                        } else {
                                            echo wc_placeholder_img( 'full', array( 'class' => 'img-primary', 'alt' => esc_attr( $s_prod->get_name() ) ) );
                                        }
                                        if ( ! empty( $attachment_ids ) ) {
                                            echo wp_get_attachment_image( $attachment_ids[0], 'full', false, array( 'class' => 'img-hover', 'alt' => esc_attr( $s_prod->get_name() ) ) );
                                        }
                                        ?>
                                    </a>
                                    <?php if ( is_a( $s_prod, 'WC_Product' ) && ! $s_prod->is_in_stock() ) : ?>
                                        <span class="product-badge product-badge--outofstock">ناموجود</span>
                                    <?php else : ?>
                                        <span class="product-badge product-badge--suggested">پیشنهادی</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-card__content">
                                    <h3 class="product-title"><a href="<?php echo esc_url( $s_link ); ?>"><?php echo esc_html( $s_prod->get_name() ); ?></a></h3>
                                    <div class="product-meta"><?php echo wc_get_product_category_list( $s_id, ', ' ); ?></div>
                                    <div class="product-card__action-row">
                                        <div class="product-price"><?php echo $s_prod->get_price_html(); ?></div>
                                        <?php if ( is_a( $s_prod, 'WC_Product' ) && ! $s_prod->is_in_stock() ) : ?>
                                            <span class="product-card-cart-btn disabled" aria-disabled="true" title="این محصول ناموجود است">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                            </span>
                                        <?php else : ?>
                                            <a href="<?php echo esc_url( $s_prod->add_to_cart_url() ); ?>" data-quantity="1" class="product-card-cart-btn button product_type_<?php echo esc_attr( $s_prod->get_type() ); ?> add_to_cart_button ajax_add_to_cart" data-product_id="<?php echo esc_attr( $s_id ); ?>" aria-label="افزودن به سبد خرید" rel="nofollow">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section id="new-arrivals" class="product-carousel-section">
        <div class="site-container">
            <div class="section-header section-header--flex">
                <div>
                    <h2>جدیدترین کالکشن‌ها</h2>
                    <p>خلق فضایی متفاوت با آخرین دست‌سازه‌های گلخانه</p>
                </div>
                <a href="<?php echo esc_url(wc_get_page_permalink( 'shop' )); ?>" class="view-all-link">مشاهده همه فروشگاه <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></a>
            </div>

            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <?php
                    $args = array(
                        'post_type'      => 'product',
                        'posts_per_page' => 8,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                        'status'         => 'publish',
                        'post__not_in'   => wc_get_product_ids_on_sale() 
                    );
                    $loop = new WP_Query( $args );

                    if ( $loop->have_posts() ) :
                        while ( $loop->have_posts() ) : $loop->the_post();
                            global $product;
                            ?>
                            <article class="carousel-card">
                                <div class="product-card<?php echo ( is_a( $product, 'WC_Product' ) && ! $product->is_in_stock() ) ? ' is-out-of-stock' : ''; ?>">
                                    <div class="product-card__gallery">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php 
                                            echo woocommerce_get_product_thumbnail('full', array('class' => 'img-primary', 'alt' => get_the_title())); 
                                            $attachment_ids = $product->get_gallery_image_ids();
                                            if ( $attachment_ids ) {
                                                echo wp_get_attachment_image( $attachment_ids[0], 'full', false, array( 'class' => 'img-hover', 'alt' => get_the_title() ) );
                                            }
                                            ?>
                                        </a>
                                        <?php if ( is_a( $product, 'WC_Product' ) && ! $product->is_in_stock() ) : ?>
                                            <span class="product-badge product-badge--outofstock">ناموجود</span>
                                        <?php else : ?>
                                            <span class="product-badge product-badge--new">جدید</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-card__content">
                                        <h3 class="product-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                        <div class="product-meta"><?php echo wc_get_product_category_list( $product->get_id(), ', ' ); ?></div>
                                        <div class="product-card__action-row">
                                            <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                                            <?php if ( is_a( $product, 'WC_Product' ) && ! $product->is_in_stock() ) : ?>
                                                <span class="product-card-cart-btn disabled" aria-disabled="true" title="این محصول ناموجود است">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                                </span>
                                            <?php else : ?>
                                                <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" class="product-card-cart-btn button product_type_<?php echo esc_attr( $product->get_type() ); ?> add_to_cart_button ajax_add_to_cart" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="افزودن به سبد خرید" rel="nofollow">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <?php
                        endwhile;
                    endif;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </div>
    </section>

    <section class="product-carousel-section--highlight">
        <div class="site-container">
            <div class="highlight-wrapper">
                
                <div class="highlight-sidebar">
                    <span class="highlight-tag">پیشنهاد ویژه</span>
                    <h2>تخفیف‌های استثنایی</h2>
                    <p>فرصتی بی‌نظیر برای ارتقای دکوراسیون خانه شما با آثار دست‌ساز و لوکس گلخانه.</p>
                    <a href="<?php echo esc_url(wc_get_page_permalink( 'shop' )); ?>" class="btn-highlight">مشاهده حراجی‌ها</a>
                </div>

                <div class="carousel-wrapper carousel-wrapper--narrow">
                    <div class="carousel-track">
                        <?php
                        $sale_args = array(
                            'post_type'      => 'product',
                            'posts_per_page' => 6,
                            'post__in'       => wc_get_product_ids_on_sale(),
                            'status'         => 'publish'
                        );
                        $sale_loop = new WP_Query( $sale_args );

                        if ( $sale_loop->have_posts() ) :
                            while ( $sale_loop->have_posts() ) : $sale_loop->the_post();
                                global $product;
                                ?>
                                <article class="carousel-card carousel-card--bg-white">
                                    <div class="product-card<?php echo ( is_a( $product, 'WC_Product' ) && ! $product->is_in_stock() ) ? ' is-out-of-stock' : ''; ?>">
                                        <div class="product-card__gallery">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php 
                                                echo woocommerce_get_product_thumbnail('full', array('class' => 'img-primary', 'alt' => get_the_title())); 
                                                $attachment_ids = $product->get_gallery_image_ids();
                                                if ( $attachment_ids ) {
                                                    echo wp_get_attachment_image( $attachment_ids[0], 'full', false, array( 'class' => 'img-hover', 'alt' => get_the_title() ) );
                                                }
                                                ?>
                                            </a>
                                            <?php if ( is_a( $product, 'WC_Product' ) && ! $product->is_in_stock() ) : ?>
                                                <span class="product-badge product-badge--outofstock">ناموجود</span>
                                            <?php else : ?>
                                                <span class="product-badge product-badge--discount">حراج</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-card__content">
                                            <h3 class="product-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                            <div class="product-meta"><?php echo wc_get_product_category_list( $product->get_id(), ', ' ); ?></div>
                                            <div class="product-card__action-row">
                                                <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                                                <?php if ( is_a( $product, 'WC_Product' ) && ! $product->is_in_stock() ) : ?>
                                                    <span class="product-card-cart-btn disabled" aria-disabled="true" title="این محصول ناموجود است">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                                    </span>
                                                <?php else : ?>
                                                    <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" class="product-card-cart-btn button product_type_<?php echo esc_attr( $product->get_type() ); ?> add_to_cart_button ajax_add_to_cart" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="افزودن به سبد خرید" rel="nofollow">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                                <?php
                            endwhile;
                        else :
                            echo '<p style="padding:2rem;">در حال حاضر حراجی فعالی وجود ندارد.</p>';
                        endif;
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="categories-section">
        <div class="site-container">
            <div class="section-header">
                <h2>دسته‌بندی‌های برگزیده</h2>
                <p>فضای اطراف خود را آگاهانه تزیین کنید</p>
            </div>
            <div class="categories-grid">
                <?php
                $final_categories = array();
                
                $parent_terms = get_terms( array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => false,
                    'parent'     => 0,
                    'orderby'    => 'count',
                    'order'      => 'DESC',
                ) );
                
                if ( ! is_wp_error( $parent_terms ) && count($parent_terms) >= 3 ) {
                    $final_categories = $parent_terms;
                } else {
                    $all_terms = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => false,
                        'orderby'    => 'count',
                        'order'      => 'DESC',
                    ) );
                    if ( ! is_wp_error( $all_terms ) ) {
                        $final_categories = $all_terms;
                    }
                }
                
                $final_categories = array_slice($final_categories, 0, 3);

                if ( ! empty( $final_categories ) ) :
                    foreach ( $final_categories as $category ) :
                        $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                        if ( $thumbnail_id ) {
                            $image_url = wp_get_attachment_image_url( $thumbnail_id, 'large' );
                        } else {
                            $image_url = esc_url( wc_placeholder_img_src( 'woocommerce_single' ) );
                        }
                        ?>
                        
                        <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="category-block" style="background-image: url('<?php echo esc_url( $image_url ); ?>');">
                            <div class="category-block__title"><?php echo esc_html( $category->name ); ?></div>
                        </a>

                        <?php
                    endforeach;
                else : 
                ?>
                    <a href="#" class="category-block" style="background-image: url('<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>');">
                        <div class="category-block__title">آباژور و روشنایی</div>
                    </a>
                    <a href="#" class="category-block" style="background-image: url('<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>');">
                        <div class="category-block__title">گلدان‌های لوکس</div>
                    </a>
                    <a href="#" class="category-block" style="background-image: url('<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>');">
                        <div class="category-block__title">آینه‌های دکوراتیو</div>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="promo-banner-section">
        <div class="site-container promo-grid">
            <div class="promo-card promo-card--delivery">
                <h3>ارسال به سراسر ایران</h3>
                <p>سفارشات شما با مطمئن‌ترین روش‌های بسته‌بندی ارسال می‌شوند.</p>
                <a href="/terms" class="promo-btn">شرایط ارسال</a>
            </div>
            <div class="promo-card promo-card--consult">
                <h3>مشاوره تخصصی چیدمان</h3>
                <p>برای انتخاب بهترین المان‌ها با کارشناسان ما در ارتباط باشید.</p>
                <a href="/contact" class="promo-btn">درخواست مشاوره</a>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="site-container features-grid">
            <div class="feature-card">
                <div class="feature-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg></div>
                <div class="feature-card__info">
                    <h3>بسته‌بندی ایمن و لوکس</h3>
                    <p>تضمین سلامت فیزیکی</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div>
                <div class="feature-card__info">
                    <h3>ارسال سریع سفارشات</h3>
                    <p>ارسال رایگان خریدهای بالای ۳ میلیون</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></div>
                <div class="feature-card__info">
                    <h3>تضمین اصالت کالا</h3>
                    <p>تایید اصالت متریال</p>
                </div>
            </div>
        </div>
    </section>

    <section class="magazine-section">
        <div class="site-container">
            <div class="section-header section-header--flex">
                <div>
                    <h2>مجله دکوراسیون</h2>
                    <p>ایده‌های چیدمان و طراحی فضاهای لوکس</p>
                </div>
                <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="view-all-link">آرشیو مجله <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></a>
            </div>
            
            <div class="magazine-grid">
                <?php
                $mag_args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 4,
                    'status'         => 'publish'
                );
                $mag_loop = new WP_Query( $mag_args );

                if ( $mag_loop->have_posts() ) :
                    while ( $mag_loop->have_posts() ) : $mag_loop->the_post();
                        ?>
                        <article class="magazine-card">
                            <div class="magazine-thumb">
                                <a href="<?php the_permalink(); ?>">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <?php the_post_thumbnail( 'medium_large', array( 'alt' => get_the_title() ) ); ?>
                                    <?php else : ?>
                                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/placeholder.jpg" alt="<?php echo esc_attr(get_the_title()); ?>">
                                    <?php endif; ?>
                                </a>
                                <?php
                                $categories = get_the_category();
                                if ( ! empty( $categories ) ) {
                                    echo '<span class="magazine-tag">' . esc_html( $categories[0]->name ) . '</span>';
                                }
                                ?>
                            </div>
                            <div class="magazine-body">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="magazine-excerpt">
                                    <?php echo wp_trim_words( get_the_excerpt(), 12, '...' ); ?>
                                </div>
                            </div>
                        </article>
                        <?php
                    endwhile;
                else :
                    echo '<p style="text-align:center; grid-column: 1/-1;">هنوز مقاله‌ای منتشر نشده است.</p>';
                endif;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>