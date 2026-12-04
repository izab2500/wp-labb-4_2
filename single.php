
<?php
/**
 * Single post template.
 *
 * @package Laboration_4_2
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('single-news'); ?>>

                <header class="single-news-header">

                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="single-news-back">
                        &larr; Tillbaka till nyheter
                    </a>

                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(get_the_date('j F Y')); ?>
                    </time>

                    <h1><?php the_title(); ?></h1>

                </header>

                <?php if (has_post_thumbnail()) : ?>

                    <div class="single-news-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>

                <?php endif; ?>

                <div class="single-news-content">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <p>Nyheten kunde inte hittas.</p>

    <?php endif; ?>

</main>

<?php
get_footer();
?>
