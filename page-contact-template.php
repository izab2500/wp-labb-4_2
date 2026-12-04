
<?php
/**
 * Contact page template.
 *
 * @package Laboration_4_2
 *
 * Template Name: Kontaktsida
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="page-intro">
        <h1>Kontakta oss</h1>
        <p>
            Har du frågor eller vill komma igång med personlig träning?
            Vi hjälper dig gärna.
        </p>
    </section>

    <div class="contact-page-content">

        <section class="contact-information">

            <h2>Kontaktuppgifter</h2>

            <p>
                <strong>E-post:</strong><br>
                <a href="mailto:info@ironform.se">info@ironform.se</a>
            </p>

            <p>
                <strong>Telefon:</strong><br>
                <a href="tel:0701234567">070-123 45 67</a>
            </p>

            <p>
                <strong>Adress:</strong><br>
                Träningsgatan 10,<br>
                252 20 Staden
            </p>

        </section>

        <section class="contact-form-section">

            <h2>Skicka en förfrågan</h2>

            <div class="contact-form">
                <?php
                while (have_posts()) :
                    the_post();
                    the_content();
                endwhile;
                ?>
            </div>

        </section>

    </div>

</main>

<?php
get_footer();
?>
