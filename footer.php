<footer id="swv-footer">
    <div class="swv-footer-inner">

        <?php
        // Chaque colonne : la zone de widgets « Pied de page N » si elle
        // contient quelque chose, sinon le menu rattaché à l'emplacement
        // « Pied de page N » (Apparence → Menus). Colonne vide : masquée.
        $swv_footer_actives = array_filter( array( 1, 2, 3 ), function ( $i ) {
            return is_active_sidebar( 'swv-footer-' . $i ) || has_nav_menu( 'footer-' . $i );
        } );
        if ( $swv_footer_actives ) : ?>
            <div class="swv-footer-widgets">
                <?php foreach ( $swv_footer_actives as $i ) : ?>
                    <div class="swv-footer-widget-col">
                        <?php if ( is_active_sidebar( 'swv-footer-' . $i ) ) :
                            dynamic_sidebar( 'swv-footer-' . $i );
                        else :
                            $swv_lieux = get_nav_menu_locations();
                            $swv_menu  = wp_get_nav_menu_object( $swv_lieux[ 'footer-' . $i ] ?? 0 ); ?>
                            <div class="swv-footer-widget">
                                <?php if ( $swv_menu ) : ?><h4 class="widget-title"><?php echo esc_html( $swv_menu->name ); ?></h4><?php endif; ?>
                                <?php wp_nav_menu( array( 'theme_location' => 'footer-' . $i, 'container' => 'nav', 'depth' => 1, 'fallback_cb' => false ) ); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="swv-footer-bottom">
            <span>
                &copy; <?php echo date('Y'); ?>
                <a href="<?php echo esc_url( home_url('/') ); ?>"
                   style="color:rgba(255,255,255,.6);"><?php bloginfo('name'); ?></a>
            </span>
            <span><?php esc_html_e( 'Propulsé par Seliweb', 'seliweb-view' ); ?></span>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
