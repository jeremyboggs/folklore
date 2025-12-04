<!DOCTYPE html>
<html lang="<?php echo get_html_lang(); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($author = option('author')): ?>
    <meta name="author" content="<?php echo $author; ?>" />
    <?php endif; ?>
    <?php if ($copyright = option('copyright')): ?>
    <meta name="copyright" content="<?php echo $copyright; ?>" />
    <?php endif; ?>
    <?php if ( $description = option('description')): ?>
    <meta name="description" content="<?php echo $description; ?>" />
    <?php endif; ?>
    <?php
    if (isset($title)) {
        $titleParts[] = strip_formatting($title);
    }
    $titleParts[] = option('site_title');
    ?>
    <title><?php echo implode(' &middot; ', $titleParts); ?></title>

    <?php echo auto_discovery_link_tags(); ?>

    <!-- Plugin Stuff -->
    <?php fire_plugin_hook('public_head', array('view'=>$this)); ?>

    <!-- Stylesheets -->
    <?php
    queue_css_file(array('style'));
    // queue_css_url('//fonts.googleapis.com/css?family=PT+Serif:400,700,400italic,700italic');
    echo head_css();

    echo theme_header_background();
    ?>
    <!-- JavaScripts -->
    <?php echo head_js(); ?>
</head>
<?php echo body_tag(array('id' => @$bodyid, 'class' => @$bodyclass)); ?>
    <div id="skipnav">
        <span class="spacer">&nbsp;</span>
        <a href="#content"><?php echo __('Skip to main content'); ?></a>
    </div>
    <?php fire_plugin_hook('public_body', array('view'=>$this)); ?>
    <header role="banner">
        <?php fire_plugin_hook('public_header', array('view'=>$this)); ?>
        <div id="site-title"><?php echo link_to_home_page(theme_logo()); ?></div>
        <div id="tagline">Where archival memory meets speculative worldmaking</div>
    </header>
    <nav id="primary-nav" role="navigation" aria-label="Main navigation">
        <?php echo public_nav_main(array('role' => 'navigation')); ?>
    </nav>
    <main id="main" role="main">
    <?php fire_plugin_hook('public_content_top', array('view'=>$this)); ?>
