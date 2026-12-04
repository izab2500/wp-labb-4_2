
<?php
/**
 * Main template file.
 *
 * @package Laboration_4_2
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <div class="page-intro">
                    <h1><?php the_title(); ?></h1>
                </div>

                <div class="entry-content">
                    <?php
                    the_content();
                    ?>
                </div>

            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <section class="page-intro">
            <h1>Inget innehåll hittades</h1>
            <p>Det finns inget publicerat innehåll att visa.</p>
        </section>

    <?php endif; ?>

</main>

<?php
get_footer();
?>
