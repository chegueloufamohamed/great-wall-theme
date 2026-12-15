<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
  <!-- Meta Pixel Code -->
  <script data-no-optimize="1" data-no-defer="1">
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '2375716356498627');
  fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=2375716356498627&ev=PageView&noscript=1"
  /></noscript>
  <!-- End Meta Pixel Code -->
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- ==========================================================================
       GLOBAL GLASSMORPHIC HEADER
       ========================================================================== -->
  <div class="site-header-wrapper">
    <!-- Premium Announcement/Top Bar -->
    <div class="top-bar">
      <div class="top-bar-content">
        <div class="top-bar-slider">
          <div class="top-bar-slide">FREE SHIPPING FOR ORDERS OVER AED 1000</div>
          <div class="top-bar-slide">DELIVERY WITHIN 2-4 BUSINESS DAYS IN UAE</div>
        </div>
      </div>
    </div>
    
    <header class="header transparent">
    <div class="header-container">
      
      <!-- Brand Logo -->
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
        <img src="https://greatwallfurniture.com/wp-content/uploads/2026/06/Logo.png" alt="<?php bloginfo( 'name' ); ?>" style="max-height: 48px; width: auto; display: block;">
      </a>
      
      <!-- Hardcoded Premium Navigation Menu with Mega Dropdown -->
      <nav class="nav-menu">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>">
          <span class="nav-text-original">Home</span>
          <span class="nav-text-hover">Home</span>
        </a>
        
        <!-- Shop Dropdown Container -->
        <div class="nav-item-dropdown">
          <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="nav-link has-dropdown <?php echo is_post_type_archive( 'product' ) || is_tax( 'product_cat' ) ? 'active' : ''; ?>">
            <span class="nav-text-original">Shop <i class="ri-arrow-down-s-line dropdown-arrow"></i></span>
            <span class="nav-text-hover">Shop <i class="ri-arrow-down-s-line dropdown-arrow"></i></span>
          </a>
          
          <!-- Mega Menu Panel -->
          <div class="mega-menu-panel">
            <div class="mega-menu-grid">
              
              <?php
              // Render all 5 columns with the 15 active categories
              foreach ( great_wall_get_category_menu_groups() as $col_key => $group ) :
                  $terms = great_wall_get_menu_group_terms( $group['slugs'] );
                  ?>
                  <div class="mega-menu-col">
                    <h4 class="mega-menu-title"><?php echo esc_html( $group['title'] ); ?></h4>
                    <ul class="mega-menu-list">
                      <?php
                      if ( ! empty( $terms ) ) {
                          foreach ( $terms as $cat ) {
                              $term_link = get_term_link( $cat );
                              if ( is_wp_error( $term_link ) ) {
                                  continue;
                              }
                              ?>
                              <li>
                                <a href="<?php echo esc_url( $term_link ); ?>">
                                  <?php echo esc_html( $cat->name ); ?>
                                  <?php
                                  if ( $cat->slug === 'workstations' ) {
                                      echo '<span class="mega-badge badge-new">' . esc_html__( 'New', 'great-wall-theme' ) . '</span>';
                                  } elseif ( $cat->slug === 'office-chairs' ) {
                                      echo '<span class="mega-badge badge-popular">' . esc_html__( 'Popular', 'great-wall-theme' ) . '</span>';
                                  } elseif ( $cat->slug === 'steel-storage' ) {
                                      echo '<span class="mega-badge badge-hot">' . esc_html__( 'Hot', 'great-wall-theme' ) . '</span>';
                                  }
                                  ?>
                                </a>
                              </li>
                              <?php
                          }
                      } else {
                          echo '<li><span style="font-size: 0.8rem; color: var(--color-muted);">' . esc_html__( 'No categories', 'great-wall-theme' ) . '</span></li>';
                      }
                      ?>
                    </ul>
                  </div>
              <?php endforeach; ?>
            </div>
            
            <div class="mega-menu-footer" style="margin-top: 24px; padding-top: 0; display: flex; justify-content: center; width: 100%;">
              <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="mega-menu-view-all">
                <span><?php esc_html_e( 'View All Products', 'great-wall-theme' ); ?></span>
                <i class="ri-arrow-right-line" style="font-size: 1rem; line-height: 1;"></i>
              </a>
            </div>
          </div>
        </div>
        
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="nav-link <?php echo is_page( 'about' ) ? 'active' : ''; ?>">
          <span class="nav-text-original">Our Story</span>
          <span class="nav-text-hover">Our Story</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nav-link <?php echo is_page( 'contact' ) ? 'active' : ''; ?>">
          <span class="nav-text-original">Showroom</span>
          <span class="nav-text-hover">Showroom</span>
        </a>
      </nav>
      
      <!-- Header Action Triggers -->
      <div class="header-actions">
        <?php
        if ( function_exists( 'pll_the_languages' ) ) {
          $languages = pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0, 'hide_current' => 0 ) );
          if ( ! empty( $languages ) ) {
            ?>
            <div class="lang-switcher">
              <?php
              $langs_out = array();
              foreach ( $languages as $lang ) {
                $active_class = $lang['current_lang'] ? 'active' : '';
                $display_name = strtoupper( $lang['slug'] );
                if ( $display_name === 'ZH' ) { $display_name = '中文'; }
                elseif ( $display_name === 'AR' ) { $display_name = 'العربية'; }
                
                $langs_out[] = '<a href="' . esc_url( $lang['url'] ) . '" class="lang-link ' . esc_attr( $active_class ) . '">' . esc_html( $display_name ) . '</a>';
              }
              echo implode( '<span class="lang-separator">|</span>', $langs_out );
              ?>
            </div>
            <?php
          }
        }
        ?>
        <div class="header-action-icons">
          <button class="action-btn search-trigger" title="<?php esc_attr_e( 'Search Products', 'great-wall-theme' ); ?>"><i class="ri-search-line"></i></button>
          
          <!-- Call Header Link -->
          <a href="#" onclick="toggleWhatsAppModal(event); return false;" class="action-btn call-header-btn" title="<?php esc_attr_e( 'Contact Us / Call', 'great-wall-theme' ); ?>">
            <i class="ri-phone-line"></i>
          </a>

          <!-- Wishlist Header Trigger -->
          <button class="action-btn wishlist-trigger" title="<?php esc_attr_e( 'Open Wishlist', 'great-wall-theme' ); ?>">
            <i class="ri-heart-line wishlist-header-icon"></i>
            <span class="wishlist-count" style="display: none;">0</span>
          </button>
          
          <button class="action-btn cart-trigger" title="<?php esc_attr_e( 'Open Shopping Bag', 'great-wall-theme' ); ?>">
            <i class="ri-shopping-bag-line"></i>
            <!-- Show WooCommerce active cart contents dynamically if active -->
            <span class="cart-count">
              <?php 
              if ( class_exists( 'WooCommerce' ) ) {
                echo esc_html( WC()->cart->get_cart_contents_count() );
              } else {
                echo '0';
              }
              ?>
            </span>
          </button>
        </div>
        
        <button class="action-btn menu-toggle menu-toggle-trigger" title="<?php esc_attr_e( 'Open Menu', 'great-wall-theme' ); ?>">
          <span class="custom-hamburger">
            <span class="bar bar-top"></span>
            <span class="bar bar-middle"></span>
            <span class="bar bar-bottom"></span>
          </span>
        </button>
      </div>
    </div>
  </header>
</div>
