<?php get_header(); ?>
<main class="mobile-container">
    <?php
    // 1. Announcement Bar
    $ann_text = get_field('announcement_text');
    $ann_link = get_field('announcement_link');
    if ($ann_text): ?>
        <section class="announcement-bar">
            <p>
                <?php the_field('announcement_text'); ?>
                <a href="<?php echo esc_url(get_field('announcement_link')); ?>" class="ann-link">
                    <?php the_field('announcement_link_text'); ?>
                </a>
            </p>
        </section>
    <?php endif; ?>
    <header class="main-header">
        <div class="menu-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 12H21M3 6H21M3 18H21" stroke="black" stroke-width="2" stroke-linecap="round" />
            </svg>
        </div>
        <h1 class="logo"><?php the_field('site_logo_text'); ?></h1>
        <div class="header-icons">
            <div class="icon-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="11" cy="11" r="7" stroke="black" stroke-width="2" />
                    <path d="M20 20L17 17" stroke="black" stroke-width="2" stroke-linecap="round" />
                </svg>
            </div>
            <div class="icon-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 6H22L20 15H7L5 2H2" stroke="black" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <circle cx="9" cy="20" r="1" fill="black" />
                    <circle cx="18" cy="20" r="1" fill="black" />
                </svg>
            </div>
            <div class="icon-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 21V19C20 16.7909 18.2091 15 16 15H8C5.79086 15 4 16.7909 4 19V21" stroke="black"
                        stroke-width="2" stroke-linecap="round" />
                    <circle cx="12" cy="7" r="4" stroke="black" stroke-width="2" />
                </svg>
            </div>
        </div>
    </header>

    <?php
    // 2. Hero Section
    $hero_img = get_field('hero_image');
    $hero_h = get_field('hero_title');
    $hero_s = get_field('hero_subtitle');
    $hero_bt = get_field('button_text');
    $hero_bl = get_field('button_link');
    if ($hero_h): ?>
        <section class="hero-section">
            <div class="hero-content">
                <h2 class="hero-title"><?php echo esc_html($hero_h); ?></h2>
                <p class="hero-subtitle"><?php echo esc_html($hero_s); ?></p>
                <?php if ($hero_bt): ?>
                    <a href="<?php echo esc_url($hero_bl); ?>" class="shop-now-btn">
                        <?php echo esc_html($hero_bt); ?>
                    </a>
                <?php endif; ?>
            </div>
            <div class="hero-stats">
                <?php for ($i = 1; $i <= 3; $i++):
                    $stat_num = get_field('stat_' . $i . '_number');
                    $stat_lab = get_field('stat_' . $i . '_label');
                    if ($stat_num): ?>
                        <div class="stat-item">
                            <strong><?php echo esc_html($stat_num); ?></strong>
                            <span class="label"><?php echo esc_html($stat_lab); ?></span>
                        </div>
                    <?php endif;
                endfor; ?>
            </div>
            <?php if ($hero_img): ?>
                <div class="hero-image-container">
                    <img src="<?php echo esc_url($hero_img); ?>" class="hero-img">
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
    <section class="brand-bar">
        <div class="brand-grid">
            <?php
            for ($i = 1; $i <= 5; $i++) {
                $logo = get_field('logo_' . $i);
                if ($logo): ?>
                    <img src="<?php echo esc_url($logo); ?>" alt="Brand Logo">
                <?php endif;
            } ?>
        </div>
    </section>
    <section class="new-arrivals">
        <h2 class="section-title"><?php the_field('arrivals_title'); ?></h2>

        <div class="product-grid">
            <?php
            $args = array(
                'post_type' => 'products',
                'posts_per_page' => 2
            );
            $query = new WP_Query($args);
            if ($query->have_posts()):
                while ($query->have_posts()):
                    $query->the_post(); ?>
                    <div class="product-card">
                        <div class="product-thumb">
                            <?php if (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else: ?>
                                <div class="placeholder-img"></div>
                            <?php endif; ?>
                        </div>
                        <h3 class="product-name"><?php the_title(); ?></h3>

                        <div class="rating-container">
                            <?php
                            $rating_value = get_field('product_rating');
                            $rating = (float) $rating_value;
                            $percentage = ($rating / 5) * 100;
                            ?>
                            <div class="stars-outer">
                                <div class="stars-inner" style="width: <?php echo $percentage; ?>%;"></div>
                            </div>
                            <span class="rating-num"><?php echo esc_html($rating); ?>/5</span>
                        </div>
                        <div class="price-row">
                            <span class="price">$<?php the_field('product_price'); ?></span>
                            <?php if (get_field('original_price')): ?>
                                <span class="old-price">$<?php the_field('original_price'); ?></span>
                                <?php if (get_field('discount_percent')): ?>
                                    <span class="discount">-<?php the_field('discount_percent'); ?>%</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata();
            endif; ?>
        </div>
        <a href="<?php echo esc_url(get_field('view_all_link')); ?>" class="view-all-btn">
            <?php the_field('view_all_button'); ?>
        </a>
    </section>
</main>

<?php get_footer(); ?>