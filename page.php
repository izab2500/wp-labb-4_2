
<?php
/**
 * Default page template.
 *
 * @package Laboration_4_2
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php
    while (have_posts()) :
        the_post();
    ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <section class="page-intro">
                <h1><?php the_title(); ?></h1>
            </section>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer();
?>
