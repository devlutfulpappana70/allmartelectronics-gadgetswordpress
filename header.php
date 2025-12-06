<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Allmart
 */
$stickybarenable = cs_get_option('sticky_bar_enable');
$ldrebl = cs_get_option('enable_dbl_loader');
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
   
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php if ($ldrebl == "enabled") { ?>
    <div class="allmart-loader">
        <div class="allmart-spinner-box">
            <div class="circle-border">
                <div class="circle-core"></div>
            </div>
        </div>

    </div>
<?php } ?>
<?php wp_body_open(); ?>
<?php
if ($stickybarenable == 'enabled') {
    get_template_part('template-parts/header/header', 'sticky-notification');
}

?>



<?php allmart_header_builder(); ?>



