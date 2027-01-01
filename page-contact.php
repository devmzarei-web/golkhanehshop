<?php
/**
 * Template Name: Contact Us Layout
 */
defined( 'ABSPATH' ) || exit;
get_header(); 

// Fetch from Customizer
$contact_phone    = get_theme_mod('contact_phone', '۰۲۱ - ۹۱۰۰XXXX');
$contact_phone_2  = get_theme_mod('contact_phone_2', '');
$contact_phone_3  = get_theme_mod('contact_phone_3', '');
$contact_email    = get_theme_mod('contact_email', 'info@golkhane.com');
$contact_address  = get_theme_mod('contact_address', 'تهران، نیاوران، خیابان عمار، پلاک ۱۲، واحد ۳');
$social_instagram = get_theme_mod('social_instagram', '#');
$social_telegram  = get_theme_mod('social_telegram', '#');
$social_whatsapp  = get_theme_mod('social_whatsapp', '#');
$social_rubika    = get_theme_mod('social_rubika', 'https://rubika.ir/golkhaneh_shop');
?>

<main class="site-container utility-page" dir="rtl" role="main">
    <div class="utility-page-wrapper">
        <header class="utility-header">
            <h1 class="utility-title"><?php the_title(); ?></h1>
        </header>

        <div class="contact-grid-layout">
            
            <div class="contact-info-panel">
                <h3>اطلاعات تماس گلخانه</h3>
                
                <div class="utility-content-text">
                    <?php the_content(); ?>
                </div>
                
                <ul class="contact-details-list">
                    <?php if ($contact_phone) : ?>
                        <li>
                            <div class="icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></div>
                            <div class="detail-text">
                                <strong>تلفن پشتیبانی و فروش (اصلی)</strong>
                                <span><a href="tel:<?php echo esc_attr(golkhane_clean_phone($contact_phone)); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html($contact_phone); ?></a></span>
                            </div>
                        </li>
                    <?php endif; ?>
                    <?php if ($contact_phone_2) : ?>
                        <li>
                            <div class="icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></div>
                            <div class="detail-text">
                                <strong>تلفن پشتیبانی دوم</strong>
                                <span><a href="tel:<?php echo esc_attr(golkhane_clean_phone($contact_phone_2)); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html($contact_phone_2); ?></a></span>
                            </div>
                        </li>
                    <?php endif; ?>
                    <?php if ($contact_phone_3) : ?>
                        <li>
                            <div class="icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></div>
                            <div class="detail-text">
                                <strong>تلفن پشتیبانی سوم</strong>
                                <span><a href="tel:<?php echo esc_attr(golkhane_clean_phone($contact_phone_3)); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html($contact_phone_3); ?></a></span>
                            </div>
                        </li>
                    <?php endif; ?>
                    <li>
                        <div class="icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg></div>
                        <div class="detail-text">
                            <strong>پست الکترونیک</strong>
                            <span><?php echo esc_html($contact_email); ?></span>
                        </div>
                    </li>
                    <?php if ($contact_address) : ?>
                        <li>
                            <div class="icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
                            <div class="detail-text">
                                <strong>آدرس گالری (با تعیین وقت قبلی)</strong>
                                <span><?php echo esc_html($contact_address); ?></span>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>

                <?php if ($social_instagram || $social_telegram || $social_whatsapp || $social_rubika) : ?>
                    <div class="contact-social-block">
                        <h4 class="contact-social-title">شبکه‌های اجتماعی گلخانه</h4>
                        <div class="contact-social-grid">
                            <?php if ($social_instagram) : ?>
                                <a href="<?php echo esc_url($social_instagram); ?>" class="contact-social-card" target="_blank" rel="noopener noreferrer" aria-label="اینستاگرام گلخانه">
                                    <span class="contact-social-icon" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                                    </span>
                                    <span class="contact-social-meta">
                                        <strong>اینستاگرام</strong>
                                        <span>صفحه رسمی گلخانه</span>
                                    </span>
                                    <svg class="contact-social-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="17" y1="17" x2="7" y2="7"></line><polyline points="7 17 7 7 17 7"></polyline></svg>
                                </a>
                            <?php endif; ?>

                            <?php if ($social_telegram) : ?>
                                <a href="<?php echo esc_url($social_telegram); ?>" class="contact-social-card" target="_blank" rel="noopener noreferrer" aria-label="تلگرام گلخانه">
                                    <span class="contact-social-icon" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                    </span>
                                    <span class="contact-social-meta">
                                        <strong>تلگرام</strong>
                                        <span>پشتیبانی و کانال</span>
                                    </span>
                                    <svg class="contact-social-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="17" y1="17" x2="7" y2="7"></line><polyline points="7 17 7 7 17 7"></polyline></svg>
                                </a>
                            <?php endif; ?>

                            <?php if ($social_whatsapp) : ?>
                                <a href="<?php echo esc_url($social_whatsapp); ?>" class="contact-social-card" target="_blank" rel="noopener noreferrer" aria-label="واتس‌اپ گلخانه">
                                    <span class="contact-social-icon" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                                    </span>
                                    <span class="contact-social-meta">
                                        <strong>واتس‌اپ</strong>
                                        <span>مشاوره و ثبت سفارش</span>
                                    </span>
                                    <svg class="contact-social-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="17" y1="17" x2="7" y2="7"></line><polyline points="7 17 7 7 17 7"></polyline></svg>
                                </a>
                            <?php endif; ?>

                            <?php if ($social_rubika) : ?>
                                <a href="<?php echo esc_url($social_rubika); ?>" class="contact-social-card" target="_blank" rel="noopener noreferrer" aria-label="روبیکا گلخانه">
                                    <span class="contact-social-icon" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.25L20.44 7.125V16.875L12 21.75L3.56 16.875V7.125L12 2.25Z"></path><path d="M12 7.25L16.11 9.625V14.375L12 16.75L7.89 14.375V9.625L12 7.25Z"></path><path d="M7.89 9.625L12 12L16.11 9.625"></path><line x1="12" y1="12" x2="12" y2="16.75"></line></svg>
                                    </span>
                                    <span class="contact-social-meta">
                                        <strong>روبیکا</strong>
                                        <span dir="ltr">@golkhaneh_shop</span>
                                    </span>
                                    <svg class="contact-social-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="17" y1="17" x2="7" y2="7"></line><polyline points="7 17 7 7 17 7"></polyline></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="contact-form-panel">
                <h3>ارسال پیام مستقیم</h3>
                <form id="golkhaneContactForm" class="custom-contact-form">
                    <div class="form-row">
                        <div class="form-col">
                            <label>نام و نام خانوادگی <span style="color:#d35400;">*</span></label>
                            <input type="text" name="full_name" placeholder="نام خود را وارد کنید..." required>
                        </div>
                        <div class="form-col">
                            <label>شماره تماس <span style="color:#d35400;">*</span></label>
                            <input type="tel" name="phone" placeholder="۰۹۱۲..." required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col" style="width: 100%;">
                            <label>موضوع پیام</label>
                            <input type="text" name="subject" placeholder="مثال: پیگیری سفارش شماره 1234">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col" style="width: 100%;">
                            <label>متن پیام <span style="color:#d35400;">*</span></label>
                            <textarea name="message" rows="5" placeholder="پیام خود را اینجا بنویسید..." required></textarea>
                        </div>
                    </div>
                    
                    <div id="contactFormResponse" style="margin-bottom: 1rem; font-weight: bold; font-size: 0.95rem; text-align: center; display: none;"></div>
                    
                    <button type="submit" id="contactSubmitBtn" class="btn-primary" style="width: 100%; border: none; cursor: pointer; padding: 1.2rem; font-family: var(--font-body); font-size: 1.1rem;">ارسال پیام</button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('golkhaneContactForm');
    const responseDiv = document.getElementById('contactFormResponse');
    const submitBtn = document.getElementById('contactSubmitBtn');

    if(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Visual Loading State
            submitBtn.textContent = 'در حال ارسال پیام...';
            submitBtn.style.opacity = '0.7';
            submitBtn.disabled = true;
            responseDiv.style.display = 'none';

            // Gather Data
            const formData = new FormData(form);
            formData.append('action', 'submit_golkhane_contact');

            // Send via AJAX
            fetch('/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                responseDiv.style.display = 'block';
                if(res.success) {
                    responseDiv.style.color = '#2b4c3f'; // Success Green
                    responseDiv.textContent = res.data;
                    form.reset(); // Clear the form
                } else {
                    responseDiv.style.color = '#d35400'; // Error Orange
                    responseDiv.textContent = res.data;
                }
            })
            .catch(err => {
                responseDiv.style.display = 'block';
                responseDiv.style.color = '#d35400';
                responseDiv.textContent = 'ارتباط با سرور برقرار نشد. لطفاً اینترنت خود را بررسی کنید.';
            })
            .finally(() => {
                // Restore Button State
                submitBtn.textContent = 'ارسال پیام';
                submitBtn.style.opacity = '1';
                submitBtn.disabled = false;
            });
        });
    }
});
</script>

<?php get_footer(); ?>