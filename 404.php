<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package allmart
 */

get_header('blank');

$title_hide_wd = cs_get_option('x_bd_width_set');

?>

    <section  class="allmart-page-main-content-404 ">
        <div id="primary" class="container allmart-404-page text-center">
            <main id="main" class="site-main">

                <div class="container mx-auto error-404 not-found">
                    <div class="imga-404-box">
                        <h1>404</h1>
                    </div>
                    <div class="allmart-page-img">
                        <img class="image-404-one" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/kindpng.png" alt="">
                        <img class="image-404-two" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/CI2451.png" alt="">
                        <img class="image-404-three" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/router.png" alt="">
                        <img class="image-404-four" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/homepod.png" alt="">
                    </div>
                    <div class="page-header w-full">
                        <h3 class="page-title-404"><?php esc_html_e('Oops! That page can not be found.', 'allmart'); ?></h3>
                    </div><!-- .page-header -->
                    <div class="clearfix"></div>
                    <div class="page-content-404">
                        <p><?php esc_html_e('We are really sorry but we can not seem to find the page you were looking for.', 'allmart'); ?></p>

                        <a class="back-to-hm-btn" href="<?php echo esc_url(home_url('/')); ?>">
                            <?php esc_html_e('Back to Home', 'allmart'); ?>
                        </a>
                    </div><!-- .page-content -->
                </div><!-- .error-404 -->
                <div class="clearfix"></div>
            </main><!-- #main -->
        </div><!-- #primary -->
    </section>

    <div class="clearfix"></div>
<?php
get_footer('blank');
