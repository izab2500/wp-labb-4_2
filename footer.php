
<?php
/**
 * Theme footer.
 *
 * @package Laboration_4_2
 */
?>

<footer class="site-footer">

    <?php if (is_active_sidebar('footer-widgets')) : ?>

        <div class="footer-widgets">
            <?php dynamic_sidebar('footer-widgets'); ?>
        </div>

    <?php endif; ?>

    <div class="footer-bottom">

        <p>
            &copy; <?php echo esc_html(wp_date('Y')); ?>
            IRONFORM. Alla rättigheter förbehållna.
        </p>

        <a href="<?php echo esc_url(home_url('/ai-dokumentation/')); ?>">
            AI-dokumentation
        </a>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>
