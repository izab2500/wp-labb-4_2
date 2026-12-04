
<?php
/**
 * Blog posts index template.
 *
 * @package Laboration_4_2
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="page-intro">
        <h1>Nyheter</h1>
        <p>Här hittar du de senaste nyheterna och uppdateringarna från IRONFORM.</p>
    </section>

    <section class="news-list">

        <h2 class="news-list-heading">Senaste nytt från IRONFORM</h2>

        <?php if (have_posts()) : ?>

            <div class="news-grid">

                <?php while (have_posts()) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('news-card'); ?>>

                        <?php if (has_post_thumbnail()) : ?>
                            <a class="news-card-image" href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large'); ?>
                            </a>
                        <?php endif; ?>

                        <div class="news-card-content">

                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date('j F Y')); ?>
                            </time>

                            <h3>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <div class="news-excerpt">
                                <?php the_excerpt(); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="news-read-more">
                                Läs hela nyheten
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

            <div class="news-pagination">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>

            <p>Det finns inga publicerade nyheter ännu.</p>

        <?php endif; ?>

    </section>

</main>

<?php
get_footer();
?>
