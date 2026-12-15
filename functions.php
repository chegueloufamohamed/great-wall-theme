<?php
/**
 * Great Wall Furniture functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package great-wall-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'great_wall_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function great_wall_setup() {
		// Make theme available for translation.
		load_theme_textdomain( 'great-wall-theme', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, WordPress will provide it.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// Register Navigation Menus.
		register_nav_menus(
			array(
				'primary-menu' => esc_html__( 'Primary Glassmorphic Header Navigation', 'great-wall-theme' ),
				'footer-menu-1' => esc_html__( 'Footer Collections Menu', 'great-wall-theme' ),
				'footer-menu-2' => esc_html__( 'Footer Showroom Menu', 'great-wall-theme' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add theme support for Custom Logo.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 250,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Declare Support for WooCommerce.
		add_theme_support( 'woocommerce' );
		// add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
endif;
add_action( 'after_setup_theme', 'great_wall_setup' );

/**
 * Enqueue scripts and styles.
 */
function great_wall_scripts() {
	// Enqueue Google Fonts directly.
	wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap', array(), null );

	// Enqueue main design system stylesheet directly (bypasses parent style.css @import chain).
	wp_enqueue_style( 'great-wall-styles', get_template_directory_uri() . '/assets/css/style.css', array(), filemtime( get_template_directory() . '/assets/css/style.css' ) );

	// Enqueue Remix Icons CDN.
	wp_enqueue_style( 'remix-icons', 'https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css', array(), '4.2.0' );

	// Enqueue main interactive javascript core.
	wp_enqueue_script( 'great-wall-js', get_template_directory_uri() . '/assets/js/main.js', array(), '2.2.2', true );

	wp_localize_script( 'great-wall-js', 'greatWallThemeParams', array(
		'checkout_url'   => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
		'is_woocommerce' => class_exists( 'WooCommerce' )
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'great_wall_scripts' );

/**
 * Defer non-critical enqueued scripts for performance.
 */
function great_wall_defer_scripts( $tag, $handle = '', $src = '' ) {
	if ( 'great-wall-js' === $handle ) {
		return '<script src="' . esc_url( $src ) . '" defer id="' . esc_attr( $handle ) . '-js"></script>' . "\n";
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'great_wall_defer_scripts', 10, 3 );

/**
 * Filter WooCommerce Cart fragments to update cart badge, drawer items, and subtotal via AJAX
 */
if ( class_exists( 'WooCommerce' ) ) {
	add_filter( 'woocommerce_add_to_cart_fragments', 'great_wall_cart_fragments' );
	function great_wall_cart_fragments( $fragments ) {
		// 1. Cart Count Badge
		ob_start();
		?>
		<span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
		<?php
		$fragments['span.cart-count'] = ob_get_clean();

		// 2. Cart Drawer Items
		ob_start();
		?>
		<div class="cart-items">
			<?php
			$cart_items = WC()->cart->get_cart();
			if ( ! empty( $cart_items ) ) {
				foreach ( $cart_items as $cart_item_key => $cart_item ) {
					$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 ) {
						$product_permalink = $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '';
						$thumbnail         = $_product->get_image();
						$product_name      = $_product->get_name();
						$product_subtotal  = WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] );
						?>
						<div class="cart-item" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>">
							<div class="cart-item-img">
								<?php if ( ! $product_permalink ) : ?>
									<?php echo $thumbnail; ?>
								<?php else : ?>
									<a href="<?php echo esc_url( $product_permalink ); ?>">
										<?php echo $thumbnail; ?>
									</a>
								<?php endif; ?>
							</div>
							<div class="cart-item-details">
								<div class="cart-item-title-row">
									<div class="cart-item-title">
										<?php if ( ! $product_permalink ) : ?>
											<?php echo esc_html( $product_name ); ?>
										<?php else : ?>
											<a href="<?php echo esc_url( $product_permalink ); ?>">
												<?php echo esc_html( $product_name ); ?>
											</a>
										<?php endif; ?>
									</div>
								</div>
								<div class="cart-item-bottom">
									<div class="cart-item-quantity">
										<span>Qty: <?php echo esc_html( $cart_item['quantity'] ); ?></span>
									</div>
									<div class="cart-item-price"><?php echo $product_subtotal; ?></div>
									<a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" class="cart-item-remove-wc" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>">Remove</a>
								</div>
							</div>
						</div>
						<?php
					}
				}
			} else {
				?>
				<div class="empty-cart-message" style="text-align: center; padding: 40px 20px; color: var(--color-muted);">
					<p style="margin-bottom: 20px;">Your shopping bag is empty.</p>
					<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="btn btn-primary drawer-close" style="display: inline-block;"><span>View Collections</span></a>
				</div>
				<?php
			}
			?>
		</div>
		<?php
		$fragments['div.cart-items'] = ob_get_clean();

		// 3. Subtotal Val
		ob_start();
		?>
		<span class="cart-subtotal-val"><?php echo WC()->cart->get_cart_subtotal(); ?></span>
		<?php
		$fragments['span.cart-subtotal-val'] = ob_get_clean();

		return $fragments;
	}
}

/**
 * Customize WooCommerce product archive loops wrappers
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

// Disable default WooCommerce loop titles and descriptions
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

add_action( 'woocommerce_before_main_content', 'great_wall_shop_hero_banner', 9 );
function great_wall_shop_hero_banner() {
	if ( is_shop() || is_product_category() || is_product_tag() ) {
		// Set title to 'Explore Our Products' as requested by the user
		$title = 'Explore Our Products';
		$desc = '';

		// Get category thumbnail
		$thumbnail_url = '';
		if ( is_product_category() ) {
			$cat = get_queried_object();
			$thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
			if ( $thumbnail_id ) {
				$thumbnail_url = wp_get_attachment_url( $thumbnail_id );
			}
		}
		if ( empty( $thumbnail_url ) ) {
			$thumbnail_url = get_template_directory_uri() . '/assets/images/dining_room.webp';
		}
		// Query top-level categories for the circular selector
		$cat_args = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'     => 0,
		);
		$terms = get_terms( $cat_args );
		$terms_list = array();
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( 'uncategorized' !== $term->slug ) {
					$terms_list[] = array(
						'name'   => $term->name,
						'slug'   => $term->slug,
						'link'   => get_term_link( $term ),
						'img'    => '',
						'id'     => $term->term_id,
						'active' => is_product_category( $term->slug )
					);
				}
			}
		}
		
		// If empty, let's load mock categories matching the screenshot design
		if ( empty( $terms_list ) ) {
			$mock_cats = array(
				array( 'name' => 'Coffee Tables', 'slug' => 'living', 'img' => 'sofa_isolated.webp' ),
				array( 'name' => 'Mattresses', 'slug' => 'bedroom', 'img' => 'luxury_bed.webp' ),
				array( 'name' => 'Wardrobes', 'slug' => 'bedroom', 'img' => 'timber_dresser.webp' ),
				array( 'name' => 'Dressers', 'slug' => 'bedroom', 'img' => 'table_lamp.webp' ),
				array( 'name' => 'Bar Stools', 'slug' => 'dining', 'img' => 'box_round_stool.webp' ),
				array( 'name' => 'Shelving Units', 'slug' => 'living', 'img' => 'designer_chair.webp' ),
			);
			foreach ( $mock_cats as $mc ) {
				$terms_list[] = array(
					'name'   => $mc['name'],
					'slug'   => $mc['slug'],
					'link'   => home_url( '/shop/?cat=' . $mc['slug'] ),
					'img'    => get_template_directory_uri() . '/assets/images/' . $mc['img'],
					'id'     => 0,
					'active' => false
				);
			}
		} else {
			// Populate images for actual categories
			foreach ( $terms_list as &$t ) {
				$term_thumb_id = get_term_meta( $t['id'], 'thumbnail_id', true );
				if ( $term_thumb_id ) {
					$t['img'] = wp_get_attachment_url( $term_thumb_id );
				}
				
				// Dynamically fetch a product image from the category if no thumbnail is set
				if ( empty( $t['img'] ) ) {
					$prod_args = array(
						'post_type'      => 'product',
						'posts_per_page' => 1,
						'post_status'    => 'publish',
						'fields'         => 'ids',
						'tax_query'      => array(
							array(
								'taxonomy' => 'product_cat',
								'field'    => 'term_id',
								'terms'    => $t['id'],
							),
						),
					);
					$prod_ids = get_posts( $prod_args );
					if ( ! empty( $prod_ids ) ) {
						$prod_id = $prod_ids[0];
						$prod_thumb_id = get_post_thumbnail_id( $prod_id );
						if ( $prod_thumb_id ) {
							$t['img'] = wp_get_attachment_url( $prod_thumb_id );
						}
					}
				}
				
				// Final static fallback if there are absolutely no products or images in the category
				if ( empty( $t['img'] ) ) {
					$name_l = strtolower( $t['name'] );
					if ( strpos( $name_l, 'living' ) !== false ) {
						$t['img'] = get_template_directory_uri() . '/assets/images/hero_sofa.webp';
					} elseif ( strpos( $name_l, 'bedroom' ) !== false ) {
						$t['img'] = get_template_directory_uri() . '/assets/images/luxury_bed.webp';
					} elseif ( strpos( $name_l, 'dining' ) !== false ) {
						$t['img'] = get_template_directory_uri() . '/assets/images/dining_room.webp';
					} elseif ( strpos( $name_l, 'accent' ) !== false || strpos( $name_l, 'chair' ) !== false ) {
						$t['img'] = get_template_directory_uri() . '/assets/images/designer_chair.webp';
					} else {
						$t['img'] = get_template_directory_uri() . '/assets/images/sofa_isolated.webp';
					}
				}
			}
			unset( $t );
		}

		// Perform slider page grouping (6 items per page, back-filling the last slide from previous slide items if needed)
		$chunks = array();
		$total_items = count( $terms_list );
		if ( $total_items > 0 ) {
			if ( $total_items <= 6 ) {
				$chunks[] = $terms_list;
			} else {
				$num_slides = ceil( $total_items / 6 );
				for ( $i = 0; $i < $num_slides; $i++ ) {
					if ( $i < $num_slides - 1 ) {
						$chunks[] = array_slice( $terms_list, $i * 6, 6 );
					} else {
						// For the last slide, if it has fewer than 6 items, slice the last 6 items of the array
						$start_idx = $total_items - 6;
						if ( $start_idx < 0 ) {
							$start_idx = 0;
						}
						$chunks[] = array_slice( $terms_list, $start_idx, 6 );
					}
				}
			}
		}
		?>
		<section class="shop-hero-banner" style="background-image: linear-gradient(rgba(30, 28, 25, 0.65), rgba(30, 28, 25, 0.65)), url('<?php echo esc_url( $thumbnail_url ); ?>');">
			<div class="container" style="position: relative; z-index: 5;">
				<h1 class="shop-hero-title"><?php echo esc_html( $title ); ?></h1>
				<?php if ( ! empty( $desc ) ) : ?>
					<div class="shop-hero-desc"><?php echo wp_kses_post( $desc ); ?></div>
				<?php endif; ?>
				<div class="breadcrumbs shop-hero-breadcrumbs">
					<?php 
					if ( function_exists( 'woocommerce_breadcrumb' ) ) {
						woocommerce_breadcrumb( array(
							'wrap_before' => '',
							'wrap_after'  => '',
						) );
					} else {
						?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
						<span>/</span>
						<span><?php echo esc_html( $title ); ?></span>
						<?php
					}
					?>
				</div>
				<?php 
				if ( ! empty( $chunks ) ) : 
					?>
					<div class="shop-categories-slider-container">
						<button class="shop-cat-slider-arrow prev-btn" aria-label="Previous Slide">
							<i class="ri-arrow-left-s-line"></i>
						</button>
						
						<div class="shop-categories-slider-viewport">
							<div class="shop-categories-slider-inner">
								<?php foreach ( $chunks as $index => $chunk ) : ?>
									<div class="shop-categories-slide <?php echo 0 === $index ? 'active' : ''; ?>">
										<?php foreach ( $chunk as $term_item ) : ?>
											<a href="<?php echo esc_url( $term_item['link'] ); ?>" class="hero-category-item <?php echo $term_item['active'] ? 'active' : ''; ?>">
												<div class="hero-category-circle">
													<img src="<?php echo esc_url( $term_item['img'] ); ?>" alt="<?php echo esc_attr( $term_item['name'] ); ?>">
												</div>
												<span class="hero-category-label"><?php echo esc_html( $term_item['name'] ); ?></span>
											</a>
										<?php endforeach; ?>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
						
						<button class="shop-cat-slider-arrow next-btn" aria-label="Next Slide">
							<i class="ri-arrow-right-s-line"></i>
						</button>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}

add_action( 'woocommerce_before_main_content', 'great_wall_wrapper_start', 10 );
function great_wall_wrapper_start() {
	if ( is_shop() || is_product_category() || is_product_tag() ) {
		$padding = '40px';
	} elseif ( is_product() ) {
		$padding = '95px'; /* Reduced from 140px to align tightly below the header */
	} else {
		$padding = '140px';
	}
	echo '<section class="section" style="padding-top: ' . $padding . ';"><div class="container">';
}

add_action( 'woocommerce_after_main_content', 'great_wall_wrapper_end', 10 );
function great_wall_wrapper_end() {
	echo '</div></section>';
}


// 3. Fallback short description if empty
// add_filter( 'woocommerce_short_description', 'great_wall_fallback_short_description', 10, 1 );
function great_wall_fallback_short_description( $post_excerpt ) {
	if ( empty( trim( $post_excerpt ) ) ) {
		return 'Experience the peak of contemporary craftsmanship. Hand-tailored from premium materials, this architectural piece brings quiet luxury and clean, minimalist lines to any modern space in Dubai. Custom dimensions and veneers available upon request.';
	}
	return $post_excerpt;
}

// 4. Fallback main content (description) if empty
add_filter( 'the_content', 'great_wall_fallback_content', 10, 1 );
function great_wall_fallback_content( $content ) {
	if ( is_singular( 'product' ) && empty( trim( $content ) ) ) {
		return '<h3>Design & Craftsmanship</h3><p>Every line and detail of this piece has been carefully considered to create a sense of harmony and understated elegance. Built with premium materials selected for their durability and natural beauty, it serves as a functional art piece in your home.</p><h3>Specifications</h3><ul><li>Premium grade materials and structure</li><li>Hand-finished with natural protective oils</li><li>Custom dimensions and materials available upon consultation with our showroom team</li></ul>';
	}
	return $content;
}

/**
 * Programmatically provision standard theme pages with premium luxury content if they do not exist
 */
add_action( 'init', 'great_wall_provision_pages' );
function great_wall_provision_pages() {
	$pages_to_create = array(
		'about' => array(
			'title'   => 'Our Story',
			'content' => '<h3>Founded in 2005 &amp; Core Product Lines</h3><p><strong>Great Wall Furnitures Trading LLC</strong> was <strong>founded in 2005</strong> and specializes in <strong>furniture import and export trading in Dubai, UAE</strong>. The company has registered two brands in the UAE (<strong>PILOTEER</strong> and <strong>MOMENT</strong>). Its main products are divided into three categories: <strong>residential furniture</strong>, <strong>office furniture</strong>, and <strong>labor camp series products</strong>.</p><h3>20+ Years of Growth, End-to-End Service &amp; GCC Market Presence</h3><p>After <strong>more than 20 years</strong> of continuous development and improvement, the company has continued to launch new products and expand its business. It now has a <strong>well-established and independent operating system</strong> that provides customers with comprehensive services and professional support at every stage—from <strong>pre-sale ordering</strong> to <strong>goods transportation and assembly</strong>, and through to <strong>after-sales service</strong>. The company has a <strong>large warehouse</strong> to ensure an ample supply of stored goods; it has <strong>more than ten vehicles</strong> and a <strong>team of dozens of staff</strong>, ensuring that the entire service process—from product inquiry and order confirmation to <strong>timely delivery, installation, and after-sales service</strong>—is completed efficiently. At present, the company holds a <strong>considerable share of the UAE furniture market</strong> and enjoys high recognition in the furniture industry. It also maintains ongoing and close business relationships with customers in <strong>several neighboring Gulf countries</strong>.</p><h3>Oman Branch, Tianjin Headquarters &amp; Self-Operated Factories</h3><p>In <strong>2018</strong>, the company established a branch in the <strong>Sultanate of Oman</strong>, with its own <strong>showroom and large warehouse</strong>. The company\'s headquarters is located in <strong>Tianjin, China</strong>, and it owns <strong>two self-operated furniture factories</strong>, enabling effective and reasonable control of <strong>quality and cost</strong>. The company has a <strong>professional foreign trade team</strong> and very stable partner manufacturers across the country, which can meet customers\' diverse procurement needs. The company is committed to providing customers with <strong>diversified products at the best value for money</strong>.</p><h3>Long-Term Partnerships &amp; Core Principles</h3><p>Through unremitting efforts, the company has established close and lasting cooperative relationships with <strong>dozens of large multinational groups and enterprises in the UAE</strong>. We sincerely thank our new and old customers for their trust and support of <strong>Great Wall Furnitures Trading LLC</strong>! The company will continue to uphold the principles of <strong>&ldquo;integrity-based, service-first, win-win cooperation, and high cost-effectiveness,&rdquo;</strong> providing customers with all-round, multi-dimensional shopping services and ensuring a <strong>quality shopping experience</strong>.</p><hr><h3>品牌创立与三大核心板块</h3><p><strong>长城家具贸易有限公司（Great Wall Furnitures Trading LLC）</strong>始于<strong>2005年</strong>，在<strong>阿联酋迪拜</strong>专业从事家具进出口贸易，在阿联酋注册了两个品牌（<strong>PILOTEER</strong> 和 <strong>MOMENT</strong>）。公司主要产品分为<strong>民用家具</strong>、<strong>办公家具</strong>、<strong>劳工营系列产品</strong>三大板块。</p><h3>二十余年稳健发展与全方位运营体系</h3><p>经过<strong>二十余年</strong>持续发展，公司不断完善，持续推出新产品、拓展新业务，现已拥有<strong>完善且独立的运营体系</strong>，从<strong>售前预订</strong>到<strong>货物运输组装</strong>，再到<strong>售后</strong>，全过程各环节为客户提供全方位的服务和专业保障。公司拥有<strong>大型仓库</strong>，以保证仓储货源充足；拥有<strong>十余辆车</strong>和<strong>数十名团队成员</strong>，可确保从产品询价、确认订单、<strong>及时配送到安装售后</strong>的整体服务高效完成。目前公司在<strong>阿联酋家具市场占据相当份额</strong>，在家具行业具有很高的知名度，并与周边<strong>多个海湾国家</strong>的客户保持持续、密切的业务往来。</p><h3>阿曼分公司、天津总部与自营工厂优势</h3><p>公司于<strong>2018年</strong>在<strong>阿曼苏丹国</strong>成立分公司，拥有自己的<strong>展厅和大型仓库</strong>。公司总部设立于<strong>中国天津</strong>，持有<strong>两家自营家具工厂</strong>，可以有效、合理地控制<strong>质量和成本</strong>。公司拥有<strong>专业的外贸团队</strong>，在全国各地有非常稳定的合作厂家，可以满足客户的多种采购需求。公司致力于为客户提供<strong>多样化且性价比最高的产品</strong>。</p><h3>长期战略合作与服务宗旨</h3><p>经过不懈努力，公司与阿联酋<strong>数十家大型跨国集团和企业</strong>建立了密切、持久的合作关系。衷心感谢新老客户对<strong>长城家具贸易有限公司</strong>的信任和支持！公司将继续贯彻<strong>“诚信为本、服务至上、合作共赢、性价比高”</strong>的原则，为客户提供全方位、多维度的购物服务，保障客户的<strong>购物体验</strong>。</p>',
		),
		'contact' => array(
			'title'   => 'Contact Us',
			'content' => '<h2>Visit Our Showroom</h2><p>Experience the quality of our materials and construction in person. Our design consultants are available to help you select or customize the perfect pieces for your space.</p><p><strong>Address:</strong> Gate 3, Shop 15+16, Dubai Furniture Market, Nad Al Sheba 3, Dubai, United Arab Emirates</p><p><strong>English Phone:</strong> +971 58 217 6351</p><p><strong>Chinese Phone:</strong> +971 52 398 2539</p><p><strong>Email:</strong> info@greatwallfurnitures.com</p><h2>Book a Consultation</h2><p>Please contact our showroom team to schedule a private walkthrough or custom furniture consultation.</p>',
		),
		'privacy-policy' => array(
			'title'   => 'Privacy Policy',
			'content' => '<h2>Privacy Policy</h2><p>At Great Wall Furniture, we respect your privacy and protect your personal data. This privacy policy explains how we collect, use, and safeguard your information when you visit our website or showroom in Dubai.</p><h2>Data We Collect</h2><p>We collect contact information (name, email, phone) and delivery addresses when you request showroom consultations, subscribe to our newsletters, or place orders. We do not sell or share your data with third parties.</p>',
		),
		'terms-conditions' => array(
			'title'   => 'Terms and Conditions',
			'content' => '<h2>Terms and Conditions</h2><p>Welcome to Great Wall Furniture. By accessing our website or purchasing our products, you agree to comply with our terms of service.</p><h2>Custom Orders</h2><p>All custom-dimension and customized veneer orders require a 50% deposit before construction begins at our Dubai workshop. Delivery timelines are estimates and subject to material availability.</p>',
		),
	);

	foreach ( $pages_to_create as $slug => $page_data ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			if ( is_admin() ) {
				$new_page = array(
					'post_title'   => $page_data['title'],
					'post_content' => $page_data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_name'    => $slug,
				);
				wp_insert_post( $new_page );
			}
		} elseif ( 'about' === $slug && strpos( $page->post_content, '长城家具贸易有限公司' ) === false ) {
			wp_update_post( array(
				'ID'           => $page->ID,
				'post_content' => $page_data['content'],
			) );
		} elseif ( is_admin() && 'contact' === $slug && strpos( $page->post_content, 'Nad Al Sheba' ) === false ) {
			wp_update_post( array(
				'ID'           => $page->ID,
				'post_content' => $page_data['content'],
			) );
		}
	}
}

/**
 * Helper to retrieve WordPress navigation menu items for a specific theme location.
 * Verifies that the menu exists and contains items.
 *
 * @param string $location Theme location slug.
 * @return array|false Array of menu items, or false if not assigned or empty.
 */
function great_wall_get_menu_items( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		return false;
	}
	$locations = get_nav_menu_locations();
	if ( ! isset( $locations[ $location ] ) ) {
		return false;
	}
	$menu = wp_get_nav_menu_object( $locations[ $location ] );
	if ( ! $menu ) {
		return false;
	}
	$menu_items = wp_get_nav_menu_items( $menu->term_id );
	if ( empty( $menu_items ) ) {
		return false;
	}

	// Add active/current class context in-place if function exists
	if ( function_exists( '_wp_menu_item_classes_by_context' ) ) {
		_wp_menu_item_classes_by_context( $menu_items );
	}

	return $menu_items;
}

/**
 * Determine if a menu item is currently active.
 *
 * @param object $item Menu item post object.
 * @return bool True if active, false otherwise.
 */
function great_wall_is_menu_item_active( $item ) {
	global $wp;

	// Check if WP core navigation class indicates current/parent/ancestor
	if ( ! empty( $item->classes ) && is_array( $item->classes ) ) {
		$active_classes = array(
			'current-menu-item',
			'current-menu-parent',
			'current-menu-ancestor',
			'current_page_item',
		);
		foreach ( $active_classes as $class ) {
			if ( in_array( $class, $item->classes ) ) {
				return true;
			}
		}
	}

	// Fallback check against the current request URL
	$current_url = home_url( add_query_arg( array(), $wp->request ) );
	$current_url = rtrim( $current_url, '/' ) . '/';
	$item_url    = rtrim( $item->url, '/' ) . '/';

	if ( $current_url === $item_url ) {
		return true;
	}

	return false;
}

/**
 * The 15 product categories (all top-level), in the display order of the catalog list.
 * Single source of truth for the homepage grid, search drawer and shop page section order.
 *
 * @return array Category slugs.
 */
function great_wall_get_category_order() {
	return array(
		'office-chairs',     // Office Chairs
		'desks',             // Executive Desks
		'office-tables',     // Office Tables
		'workstations',      // Work Stations
		'conference-tables', // Meeting & Conference Tables
		'storage-cabinet',   // Book Racks
		'sofa',              // Sofas & Lounge Seating
		'coffee-tables',     // Coffee Tables
		'steel-storage',     // Steel Cabinets & Lockers
		'bunk-beds',         // Beds & Bedding
		'shoe-rack',         // Shoe Racks
		'partition-stands',  // Partition
		'folding-tables',    // Folding Tables
		'dinning-tables',    // Dining Tables & Chairs
		'court-hanger',      // Coat Stands & Simple Furniture
	);
}

/**
 * Navigation groups for the desktop mega menu and the mobile shop menu.
 * Each group lists its category slugs; empty or missing categories are skipped when rendering.
 *
 * @return array Groups keyed by column slug, each with 'title' and 'slugs'.
 */
function great_wall_get_category_menu_groups() {
	return array(
		'office-furniture' => array(
			'title' => 'Office Furniture',
			'slugs' => array( 'desks', 'office-tables', 'workstations', 'conference-tables', 'office-chairs', 'storage-cabinet' ),
		),
		'steel-furniture'  => array(
			'title' => 'Steel Furniture',
			'slugs' => array( 'steel-storage', 'shoe-rack' ),
		),
		'accommodation'    => array(
			'title' => 'Accommodation',
			'slugs' => array( 'bunk-beds', 'court-hanger' ),
		),
		'tables-dining'    => array(
			'title' => 'Tables & Dining',
			'slugs' => array( 'dinning-tables', 'coffee-tables', 'folding-tables' ),
		),
		'living-divider'   => array(
			'title' => 'Living & Divider',
			'slugs' => array( 'sofa', 'partition-stands' ),
		),
	);
}

/**
 * Resolve a menu group's slugs to non-empty product category terms, keeping the group order.
 *
 * @param array $slugs Category slugs.
 * @return WP_Term[] Terms that exist and have products.
 */
function great_wall_get_menu_group_terms( $slugs ) {
	$terms = array();
	foreach ( $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) && $term->count > 0 ) {
			$terms[] = $term;
		}
	}
	return $terms;
}

/**
 * Set default product catalog ordering to "date" (Latest first)
 */
add_filter( 'woocommerce_default_catalog_orderby', 'great_wall_default_catalog_orderby' );
function great_wall_default_catalog_orderby( $orderby ) {
	return 'date';
}

/**
 * Enforce sorting by latest first (date DESC) when default catalog sorting is selected on shop/archive queries
 */
add_filter( 'woocommerce_get_catalog_ordering_args', 'great_wall_catalog_ordering_args' );
function great_wall_catalog_ordering_args( $args ) {
	$orderby_value = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : 'menu_order';

	if ( 'menu_order' === $orderby_value ) {
		$args['orderby']  = 'date';
		$args['order']    = 'DESC';
		$args['meta_key'] = '';
	}
	return $args;
}

/**
 * Customize related products to strictly match the current product's category,
 * or prioritize only other "OC-" chairs if viewing an "OC-" office chair.
 */
add_filter( 'woocommerce_related_products', 'great_wall_custom_related_products', 99, 3 );
function great_wall_custom_related_products( $related_posts, $product_id, $args ) {
    if ( function_exists( 'wc_get_product' ) ) {
        $product = wc_get_product( $product_id );
        if ( ! $product ) {
            return $related_posts;
        }

        $title = $product->get_name();
        
        // If it is an office chair (OC-), query other OC- office chairs directly
        if ( stripos( $title, 'OC-' ) === 0 || stripos( $title, 'OC ' ) === 0 ) {
            global $wpdb;
            $query_ids = $wpdb->get_col( $wpdb->prepare( "
                SELECT ID FROM {$wpdb->posts}
                WHERE post_type = 'product'
                  AND post_status = 'publish'
                  AND ID != %d
                  AND (post_title LIKE 'OC-%%' OR post_title LIKE 'OC %%')
                LIMIT 8
            ", $product_id ) );
            
            if ( ! empty( $query_ids ) ) {
                return array_map( 'intval', $query_ids );
            }
        }
        
        // For other products, fetch products strictly matching the most specific (leaf) product categories
        $terms = get_the_terms( $product_id, 'product_cat' );
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
            // Filter out parent terms if their children are in the list, and ignore top-level parent terms
            $leaf_term_ids = array();
            foreach ( $terms as $term ) {
                $is_parent = false;
                foreach ( $terms as $other_term ) {
                    if ( $other_term->parent === $term->term_id ) {
                        $is_parent = true;
                        break;
                    }
                }
                if ( ! $is_parent ) {
                    // Exclude known top-level parent categories
                    if ( ! in_array( $term->slug, array( 'office-furniture', 'steel-furniture', 'accommodation', 'tables-dining', 'living-divider' ) ) ) {
                        $leaf_term_ids[] = $term->term_id;
                    }
                }
            }

            // Fallback to all terms if leaf_term_ids became empty
            if ( empty( $leaf_term_ids ) ) {
                $leaf_term_ids = wp_list_pluck( $terms, 'term_id' );
            }
            
            $query_args = array(
                'post_type'      => 'product',
                'post_status'    => 'publish',
                'posts_per_page' => 8,
                'post__not_in'   => array( $product_id ),
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'term_id',
                        'terms'    => $leaf_term_ids,
                        'operator' => 'IN',
                    ),
                ),
                'fields'         => 'ids',
            );
            
            $related_query = new WP_Query( $query_args );
            if ( ! empty( $related_query->posts ) ) {
                return array_map( 'intval', $related_query->posts );
            }
        }
    }
    return $related_posts;
}

/**
 * Remove the redundant WooCommerce "Additional Information" tab
 */
add_filter( 'woocommerce_product_tabs', 'great_wall_rename_description_tab', 98 );
function great_wall_rename_description_tab( $tabs ) {
    // Remove the redundant WooCommerce Additional Information tab
    if ( isset( $tabs['additional_information'] ) ) {
        unset( $tabs['additional_information'] );
    }
    // Remove the Reviews tab to render it as a standalone section instead
    if ( isset( $tabs['reviews'] ) ) {
        unset( $tabs['reviews'] );
    }
    return $tabs;
}

/**
 * Custom query parameter handler to allow adding multiple product IDs to the cart in a single request.
 * e.g., greatwallfurniture.com/?add-to-cart-multiple=123,456
 */
add_action( 'wp_loaded', 'great_wall_add_multiple_to_cart_handler' );
function great_wall_add_multiple_to_cart_handler() {
    if ( isset( $_GET['add-to-cart-multiple'] ) ) {
        $product_ids = explode( ',', $_GET['add-to-cart-multiple'] );
        if ( function_exists( 'WC' ) && ! empty( $product_ids ) ) {
            foreach ( $product_ids as $id ) {
                $id = intval( $id );
                if ( $id > 0 ) {
                    WC()->cart->add_to_cart( $id );
                }
            }
            // Clear checkout messages and redirect straight to the checkout page
            wp_safe_redirect( wc_get_checkout_url() );
            exit;
        }
    }
}

/**
 * Render a dynamic sticky add to cart and buy now bar on product details pages.
 */
add_action( 'wp_footer', 'great_wall_sticky_add_to_cart_bar' );
function great_wall_sticky_add_to_cart_bar() {
    if ( ! is_product() ) {
        return;
    }
    
    $product = wc_get_product( get_the_ID() );
	if ( ! $product ) {
		return;
	}
	
	$price = $product->get_price();
	$price_html = strip_tags( wc_price( $price ) );
	$stock_status = $product->is_in_stock() ? __( 'In stock', 'great-wall-theme' ) : __( 'Out of stock', 'great-wall-theme' );
	?>
	<div class="sticky-bar-global">
		<div class="sticky-bar-content">
			<div class="sticky-bar-info">
				<p class="sticky-bar-title"><?php echo esc_html( $product->get_name() ); ?></p>
				<span class="sticky-bar-meta"><span class="sticky-bar-price"><?php echo esc_html( $price_html ); ?></span> &middot; <?php echo esc_html( $stock_status ); ?></span>
			</div>
			<div class="sticky-bar-btns">
				<button class="sticky-bar-btn-buy" onclick="clickNativeBuy()"><?php esc_html_e( 'Buy now', 'great-wall-theme' ); ?></button>
				<button class="sticky-bar-btn-cart" onclick="clickNativeCart()"><?php esc_html_e( 'Add to cart', 'great-wall-theme' ); ?></button>
			</div>
		</div>
	</div>
	
	<script>
	function clickNativeCart() {
		const btn = document.querySelector('form.cart button.single_add_to_cart_button');
		if (btn) {
			btn.click();
		} else {
			window.location.href = window.location.pathname + '?add-to-cart=<?php echo esc_js( $product->get_id() ); ?>';
		}
	}
	function clickNativeBuy() {
		const btn = document.getElementById('detail-buy-now') || document.querySelector('form.cart .buy-now-theme-btn');
		if (btn) {
			btn.click();
		} else {
			window.location.href = '<?php echo esc_js( home_url( '/' ) ); ?>?add-to-cart-multiple=<?php echo esc_js( $product->get_id() ); ?>';
		}
	}
	
	// Sync sticky bar price dynamically when WooCommerce variations change
	jQuery(document).ready(function($) {
		$(document).on('found_variation', function(e, variation) {
			if (variation && variation.price_html) {
				var cleanPrice = $('<div>' + variation.price_html + '</div>').text().trim();
				if (cleanPrice) {
					$('.sticky-bar-price').text(cleanPrice);
				}
			}
		});
		$(document).on('reset_data', function() {
			$('.sticky-bar-price').text('<?php echo esc_js( $price_html ); ?>');
		});
	});
	</script>
	<?php
}

/**
 * Render dynamic save percentage badge next to single product price.
 */
add_filter( 'woocommerce_get_price_html', 'great_wall_custom_sale_percentage_badge', 10, 2 );
function great_wall_custom_sale_percentage_badge( $price_html, $product ) {
    if ( is_admin() || ! is_product() ) {
        return $price_html;
    }
    if ( $product->is_on_sale() && $product->get_type() === 'simple' ) {
        $regular_price = $product->get_regular_price();
        $sale_price = $product->get_sale_price();
        if ( $regular_price > 0 ) {
            $percentage = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
            $price_html .= ' <span class="badge-sale">' . sprintf( esc_html__( 'Save %d%%', 'great-wall-theme' ), $percentage ) . '</span>';
        }
    } elseif ( $product->is_on_sale() && $product->get_type() === 'variable' ) {
        $available_variations = $product->get_available_variations();
        $max_percentage = 0;
        foreach ( $available_variations as $variation ) {
            $reg_price = $variation['display_regular_price'];
            $sal_price = $variation['display_price'];
            if ( $reg_price > 0 && $sal_price < $reg_price ) {
                $pct = round( ( ( $reg_price - $sal_price ) / $reg_price ) * 100 );
                if ( $pct > $max_percentage ) {
                    $max_percentage = $pct;
                }
            }
        }
        if ( $max_percentage > 0 ) {
            $price_html .= ' <span class="badge-sale">' . sprintf( esc_html__( 'Save %d%%', 'great-wall-theme' ), $max_percentage ) . '</span>';
        }
    }
    return $price_html;
}

/**
 * Render dynamic Tabby and Tamara installment breakdown calculator tabs.
 */
// add_action( 'woocommerce_single_product_summary', 'great_wall_render_bnpl_tabs', 15 );
function great_wall_render_bnpl_tabs() {
    global $product;
    if ( ! $product ) {
        return;
    }
    $price = $product->get_price();
    if ( ! $price || $price <= 0 ) {
        return;
    }
    
    $tabby_installment = number_format( $price / 4, 2 );
    $tamara_installment = number_format( $price / 3, 2 );
    ?>
    <div class="bnpl-container-detail">
        <p class="bnpl-header-title"><?php esc_html_e( 'Pay in installments with', 'great-wall-theme' ); ?></p>
        <div class="bnpl-tabs-detail">
            <div class="bnpl-tab-detail active" data-bnpl="tabby">
                <span class="bnpl-dot-detail tabby-dot"></span>
                <div class="bnpl-tab-meta">
                    <span class="bnpl-tab-name">Tabby</span>
                    <span class="bnpl-tab-sub">4 &times; AED <?php echo esc_html( $tabby_installment ); ?> &mdash; 0% interest</span>
                </div>
            </div>
            <div class="bnpl-tab-detail" data-bnpl="tamara">
                <span class="bnpl-dot-detail tamara-dot"></span>
                <div class="bnpl-tab-meta">
                    <span class="bnpl-tab-name">Tamara</span>
                    <span class="bnpl-tab-sub">3 &times; AED <?php echo esc_html( $tamara_installment ); ?> &mdash; 0% interest</span>
                </div>
            </div>
        </div>
        <div class="bnpl-strip-detail">
            <p id="bnpl-strip-text">Split into <strong class="bnpl-highlight">4 easy payments of AED <span id="bnpl-strip-amount"><?php echo esc_html( $tabby_installment ); ?></span></strong> with <span id="bnpl-strip-provider">Tabby</span> &mdash; zero interest, zero fees.</p>
        </div>
    </div>
    
    <script>
    window.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.bnpl-tab-detail');
        const amountText = document.getElementById('bnpl-strip-amount');
        const providerText = document.getElementById('bnpl-strip-provider');
        const highlightText = document.querySelector('.bnpl-highlight');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                
                const bnpl = tab.getAttribute('data-bnpl');
                if (bnpl === 'tabby') {
                    amountText.textContent = '<?php echo esc_js( $tabby_installment ); ?>';
                    providerText.textContent = 'Tabby';
                    highlightText.innerHTML = '4 easy payments of AED <?php echo esc_js( $tabby_installment ); ?>';
                } else {
                    amountText.textContent = '<?php echo esc_js( $tamara_installment ); ?>';
                    providerText.textContent = 'Tamara';
                    highlightText.innerHTML = '3 easy payments of AED <?php echo esc_js( $tamara_installment ); ?>';
                }
            });
        });
    });
    </script>
    <?php
}

/**
 * Render premium Trust Badges row right below the cart buttons.
 */
add_action( 'woocommerce_single_product_summary', 'great_wall_render_trust_badges', 35 );
function great_wall_render_trust_badges() {
    ?>
    <div class="product-trust-badges-row-new">
        <div class="trust-badge-item-new">
            <div class="trust-badge-circle">
                <i class="ri-shield-check-line"></i>
            </div>
            <span class="trust-badge-label"><?php echo wp_kses_post( __( 'Secured<br>payments', 'great-wall-theme' ) ); ?></span>
        </div>
        
        <div class="trust-badge-divider"></div>
        
        <div class="trust-badge-item-new">
            <div class="trust-badge-circle">
                <i class="ri-lock-line"></i>
            </div>
            <span class="trust-badge-label"><?php echo wp_kses_post( __( 'Privacy<br>protection', 'great-wall-theme' ) ); ?></span>
        </div>
        
        <div class="trust-badge-divider"></div>
        
        <div class="trust-badge-item-new">
            <div class="trust-badge-circle">
                <i class="ri-verified-badge-line"></i>
            </div>
            <span class="trust-badge-label"><?php echo wp_kses_post( __( 'Quality<br>guaranteed', 'great-wall-theme' ) ); ?></span>
        </div>
    </div>
    <?php
}

/**
 * Filter the product short description to dynamically remove the Specifications lines.
 */
// add_filter( 'woocommerce_short_description', 'great_wall_remove_specs_from_short_desc', 99 );
function great_wall_remove_specs_from_short_desc( $post_excerpt ) {
    if ( is_admin() || ! is_product() ) {
        return $post_excerpt;
    }
    
    // If the short description contains specifications tags or keywords, replace it entirely with the fallback description
    if ( strpos( $post_excerpt, 'product-specifications' ) !== false || 
         strpos( $post_excerpt, 'Specifications' ) !== false || 
         strpos( $post_excerpt, 'Dimensions:' ) !== false ||
         strpos( $post_excerpt, 'Weight:' ) !== false ) {
        
        return '<p>Experience the peak of contemporary craftsmanship. Hand-tailored from premium materials, this architectural piece brings quiet luxury and clean, minimalist lines to any modern space in Dubai.</p>';
    }
    
    return $post_excerpt;
}

/**
 * Remove brackets from all product titles globally on the front-end.
 */
add_filter( 'the_title', 'great_wall_strip_parentheses_from_title', 10, 2 );
function great_wall_strip_parentheses_from_title( $title, $id = null ) {
    if ( ! is_admin() && $id && get_post_type( $id ) === 'product' ) {
        return str_replace( array( '(', ')' ), '', $title );
    }
    return $title;
}

/**
 * Move WooCommerce breadcrumbs inside the single product summary column right above the title.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Customize WooCommerce breadcrumbs trail:
 * 1. Remove the product name from the end of the trail on single product pages.
 * 2. Ensure "Products" is the second item (Home / Products / ...).
 * 3. Change "Chair" category name to "Chairs".
 */
add_filter( 'woocommerce_get_breadcrumb', 'great_wall_custom_breadcrumbs', 10, 2 );
function great_wall_custom_breadcrumbs( $crumbs, $breadcrumb ) {
	if ( is_product() && ! empty( $crumbs ) ) {
		array_pop( $crumbs );
	}

	$new_crumbs = array();

	if ( ! empty( $crumbs ) ) {
		// Keep the first item (Home)
		$new_crumbs[] = $crumbs[0];

		// Check if the second item is Shop
		$has_shop = false;
		if ( isset( $crumbs[1] ) ) {
			$shop_page_id = wc_get_page_id( 'shop' );
			$shop_url     = $shop_page_id ? get_permalink( $shop_page_id ) : '';
			if ( $crumbs[1][0] === 'Shop' || ( $shop_url && strpos( $crumbs[1][1], $shop_url ) !== false ) ) {
				$crumbs[1][0] = 'Products';
				$has_shop     = true;
			}
		}

		if ( ! $has_shop ) {
			// Inject "Products" linking to shop
			$shop_page_id = wc_get_page_id( 'shop' );
			$shop_url     = $shop_page_id ? get_permalink( $shop_page_id ) : home_url( '/shop/' );
			$new_crumbs[] = array( 'Products', $shop_url );

			// Copy rest of crumbs
			for ( $i = 1; $i < count( $crumbs ); $i++ ) {
				$new_crumbs[] = $crumbs[ $i ];
			}
		} else {
			// Copy rest of crumbs
			for ( $i = 1; $i < count( $crumbs ); $i++ ) {
				$new_crumbs[] = $crumbs[ $i ];
			}
		}
	}

	// Rename any occurrence of "Chair" to "Chairs" in the trail labels
	foreach ( $new_crumbs as &$crumb ) {
		if ( strtolower( $crumb[0] ) === 'chair' ) {
			$crumb[0] = 'Chairs';
		}
	}

	return $new_crumbs;
}

/**
 * Customize default WooCommerce breadcrumb arguments to wrap items in spans
 */
add_filter( 'woocommerce_breadcrumb_defaults', 'great_wall_breadcrumb_defaults' );
function great_wall_breadcrumb_defaults( $defaults ) {
	$defaults['delimiter']   = ' <span>/</span> ';
	$defaults['before']      = '<span>';
	$defaults['after']       = '</span>';
	return $defaults;
}

/**
 * Force UAE Dirham currency symbol to render in English (AED) instead of Arabic (د.إ) with appropriate spacing.
 */
add_filter( 'woocommerce_currency_symbol', 'great_wall_force_aed_currency_symbol', 99, 2 );
function great_wall_force_aed_currency_symbol( $currency_symbol, $currency ) {
    if ( $currency === 'AED' ) {
        $pos = get_option( 'woocommerce_currency_pos' );
        if ( $pos === 'left' || $pos === 'left_space' ) {
            return 'AED ';
        } else {
            return ' AED';
        }
    }
    return $currency_symbol;
}

/**
 * Move WooCommerce single product tabs (Reviews & Specifications) outside the 2-column grid
 * so they render as a separate centered full-width section below the product columns.
 */
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
add_action( 'woocommerce_after_single_product', 'woocommerce_output_product_data_tabs', 5 );

/**
 * Move WooCommerce single product Related Products and Upsells outside the 2-column grid
 * and render them below the Reviews/Specs section (at priority 20 and 15).
 */
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

add_action( 'woocommerce_after_single_product', 'woocommerce_output_related_products', 20 );
add_action( 'woocommerce_after_single_product', 'woocommerce_upsell_display', 15 );

/**
 * Enable autoplay/slideshow for WooCommerce product gallery Flexslider.
 * Slides automatically unless hovered (on desktop) or touched/interacted.
 */
add_filter( 'woocommerce_single_product_carousel_options', 'great_wall_custom_carousel_options', 99 );
function great_wall_custom_carousel_options( $options ) {
	$options['slideshow']      = true;  // Enable automatic sliding
	$options['slideshowSpeed'] = 3500;  // Time between slides in milliseconds (3.5 seconds)
	$options['animationSpeed'] = 600;   // Transition duration (0.6 seconds)
	$options['pauseOnHover']   = true;  // Pause slideshow when mouse hovers over it
	return $options;
}

/**
 * Add a custom "Product Specifications" field in the product edit screen in Admin.
 */
add_action( 'woocommerce_product_options_general_product_data', 'great_wall_add_specs_custom_field' );
function great_wall_add_specs_custom_field() {
	echo '<div class="options_group">';
	woocommerce_wp_textarea_input( array(
		'id'          => '_product_specs',
		'label'       => __( 'Product Specifications', 'great-wall-theme' ),
		'placeholder' => __( "Paste markdown table or specifications text here...", 'great-wall-theme' ),
		'desc_tip'    => 'true',
		'description' => __( 'Pasted markdown tables will be automatically converted to clean tables on the website.', 'great-wall-theme' ),
		'style'       => 'height: 150px;',
	) );
	echo '</div>';
}

/**
 * Save the "Product Specifications" custom field value.
 */
add_action( 'woocommerce_process_product_meta', 'great_wall_save_specs_custom_field' );
function great_wall_save_specs_custom_field( $post_id ) {
	$product_specs = isset( $_POST['_product_specs'] ) ? $_POST['_product_specs'] : '';
	update_post_meta( $post_id, '_product_specs', $product_specs );
}

/**
 * Helper function to parse raw Markdown tables into clean HTML tables.
 */
function great_wall_parse_markdown_table( $content ) {
	$content = trim( $content );
	if ( empty( $content ) ) {
		return '';
	}

	$lines = explode( "\n", $content );
	$is_table = false;
	$parsed_rows = array();

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( empty( $line ) ) {
			continue;
		}

		if ( strpos( $line, '|' ) !== false ) {
			// Skip separator lines like |---|---|
			if ( preg_match( '/^[|:\s\-]+$/', $line ) ) {
				continue;
			}

			$cells = explode( '|', $line );
			// Remove the empty first and last cells if they exist (due to leading/trailing pipes)
			if ( empty( trim( $cells[0] ) ) && count( $cells ) > 1 ) {
				array_shift( $cells );
			}
			if ( ! empty( $cells ) && empty( trim( $cells[ count( $cells ) - 1 ] ) ) ) {
				array_pop( $cells );
			}

			$parsed_rows[] = array_map( 'trim', $cells );
			$is_table = true;
		} elseif ( strpos( $line, ':' ) !== false ) {
			// Split by the first colon only
			$parts = explode( ':', $line, 2 );
			$parsed_rows[] = array( trim( $parts[0] ), trim( $parts[1] ) );
			$is_table = true;
		}
	}

	if ( ! $is_table || empty( $parsed_rows ) ) {
		return wpautop( esc_html( $content ) );
	}

	$html = '<table class="shop-specs-table" style="width: 100%; border-collapse: collapse; margin: 20px 0;">';
	$html .= '<tbody>';

	foreach ( $parsed_rows as $row ) {
		if ( count( $row ) < 2 ) {
			$html .= '<tr><td colspan="2" style="border-bottom: 1px solid #e5e0d8; padding: 12px 16px; font-family: \'Plus Jakarta Sans\', sans-serif; font-weight: 600; color: #2e2a25; background-color: #FAF8F5;">' . esc_html( $row[0] ) . '</td></tr>';
			continue;
		}

		$bg_style = 'border-bottom: 1px solid #e5e0d8; padding: 12px 16px; font-family: \'Plus Jakarta Sans\', sans-serif; font-size: 0.95rem;';
		$html .= '<tr>';
		$html .= '<td style="' . $bg_style . ' font-weight: 500; color: #2e2a25; width: 30%;">' . esc_html( $row[0] ) . '</td>';
		$html .= '<td style="' . $bg_style . ' color: #76726c;">' . esc_html( $row[1] ) . '</td>';
		$html .= '</tr>';
	}

	$html .= '</tbody></table>';
	return $html;
}

/**
 * Register the custom "Specifications" product tab.
 */
add_filter( 'woocommerce_product_tabs', 'great_wall_add_specs_product_tab' );
function great_wall_add_specs_product_tab( $tabs ) {
	global $post;
	$specs = get_post_meta( $post->ID, '_product_specs', true );
	
	if ( ! empty( trim( $specs ) ) ) {
		$tabs['product_specifications'] = array(
			'title'    => __( 'Specifications', 'great-wall-theme' ),
			'priority' => 25,
			'callback' => 'great_wall_render_specs_tab_content'
		);
	}
	
	return $tabs;
}

function great_wall_render_specs_tab_content() {
	global $post;
	$specs = get_post_meta( $post->ID, '_product_specs', true );
	if ( ! empty( $specs ) ) {
		echo '<div class="product-specs-tab-content" style="max-width: 900px; margin: 0 auto;">';
		echo great_wall_parse_markdown_table( $specs );
		echo '</div>';
	}
}

/**
 * Remove default WooCommerce "Sale!" badge from product detail pages.
 */
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );

/**
 * Dequeue WooCommerce native gallery zoom scripts to completely prevent hover zooming.
 */
add_action( 'wp_enqueue_scripts', 'great_wall_dequeue_gallery_zoom', 999 );
function great_wall_dequeue_gallery_zoom() {
    wp_dequeue_script( 'zoom' );
}

/**
 * Output Wishlist Heart Button on Single Product Detail Page next to Add to Cart
 */
function great_wall_single_wishlist_button() {
    global $product;
    if ( ! $product ) return;
    $product_id = $product->get_id();
    $product_name = esc_js( $product->get_name() );
    $product_price = esc_js( strip_tags( $product->get_price_html() ) );
    
    // Get correct thumbnail image URL
    $img_id = $product->get_image_id();
    $product_img = $img_id ? esc_url( wp_get_attachment_image_url( $img_id, 'thumbnail' ) ) : esc_url( wc_placeholder_img_src( 'thumbnail' ) );
    $product_link = esc_url( get_permalink( $product_id ) );
    ?>
    <button type="button" class="btn-wishlist-toggle single-wishlist-btn" data-product-id="<?php echo esc_attr( $product_id ); ?>" data-product-name="<?php echo esc_attr( $product_name ); ?>" data-product-price="<?php echo esc_attr( $product_price ); ?>" data-product-img="<?php echo esc_attr( $product_img ); ?>" data-product-link="<?php echo esc_attr( $product_link ); ?>" title="<?php esc_attr_e( 'Add to Wishlist', 'great-wall-theme' ); ?>">
      <i class="ri-heart-line wishlist-icon"></i>
    </button>
    <?php
}

/**
 * Output Wishlist Heart Button inside Loop Product Cards (Catalog Grids)
 */
add_action( 'woocommerce_before_shop_loop_item', 'great_wall_loop_wishlist_button', 5 );
function great_wall_loop_wishlist_button() {
    global $product;
    if ( ! $product ) return;
    $product_id = $product->get_id();
    $product_name = esc_js( $product->get_name() );
    $product_price = esc_js( strip_tags( $product->get_price_html() ) );
    
    // Get correct thumbnail image URL
    $img_id = $product->get_image_id();
    $product_img = $img_id ? esc_url( wp_get_attachment_image_url( $img_id, 'thumbnail' ) ) : esc_url( wc_placeholder_img_src( 'thumbnail' ) );
    $product_link = esc_url( get_permalink( $product_id ) );
    ?>
    <button type="button" class="btn-wishlist-toggle card-wishlist-btn" data-product-id="<?php echo esc_attr( $product_id ); ?>" data-product-name="<?php echo esc_attr( $product_name ); ?>" data-product-price="<?php echo esc_attr( $product_price ); ?>" data-product-img="<?php echo esc_attr( $product_img ); ?>" data-product-link="<?php echo esc_attr( $product_link ); ?>" title="<?php esc_attr_e( 'Add to Wishlist', 'great-wall-theme' ); ?>">
      <i class="ri-heart-line wishlist-icon"></i>
    </button>
    <?php
}

/**
 * Remove Default WooCommerce Sale Flash Badges
 */
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );

/**
 * Register the custom "FAQs" product tab.
 */
add_filter( 'woocommerce_product_tabs', 'great_wall_add_faq_product_tab' );
function great_wall_add_faq_product_tab( $tabs ) {
	$tabs['product_faq'] = array(
		'title'    => __( 'FAQs', 'great-wall-theme' ),
		'priority' => 30,
		'callback' => 'great_wall_render_faq_tab_content'
	);
	
	return $tabs;
}

function great_wall_render_faq_tab_content() {
	?>
	<div class="product-faqs-container">
		<div class="faq-item">
			<details>
				<summary><span>How long does delivery take within the UAE?</span> <i class="ri-add-line"></i></summary>
				<div class="faq-content">
					<p>We deliver within 2 to 4 business days to all locations across the UAE (Dubai, Abu Dhabi, Sharjah, Ajman, Umm Al Quwain, Ras Al Khaimah, and Fujairah).</p>
				</div>
			</details>
		</div>
		
		<div class="faq-item">
			<details>
				<summary><span>Do you provide free shipping?</span> <i class="ri-add-line"></i></summary>
				<div class="faq-content">
					<p>Yes, we offer free shipping on all orders over AED 1000. For orders below AED 1000, shipping rates are calculated at checkout based on your location.</p>
				</div>
			</details>
		</div>

		<div class="faq-item">
			<details>
				<summary><span>Can I order custom sizes or colors for office desks and partitions?</span> <i class="ri-add-line"></i></summary>
				<div class="faq-content">
					<p>Absolutely! We specialize in custom office layouts, partitions, workstation desks, bunk beds, and steel lockers. Please get in touch with our design team through the WhatsApp bubble or contact page to discuss your project requirements.</p>
				</div>
			</details>
		</div>

		<div class="faq-item">
			<details>
				<summary><span>Is assembly and installation included with delivery?</span> <i class="ri-add-line"></i></summary>
				<div class="faq-content">
					<p>Yes, our delivery team provides free professional on-site installation and assembly for all modular desks, systems, chairs, and beds to make sure they are set up perfectly.</p>
				</div>
			</details>
		</div>

		<div class="faq-item">
			<details>
				<summary><span>Do your products come with a warranty?</span> <i class="ri-add-line"></i></summary>
				<div class="faq-content">
					<p>Yes, all our office seating, commercial chairs, steel cabinetry, and beds are covered by a manufacturer warranty against any defects. Please refer to our support team for product-specific details.</p>
				</div>
			</details>
		</div>

		<div class="faq-item">
			<details>
				<summary><span>Can I visit your showroom to see the items before purchasing?</span> <i class="ri-add-line"></i></summary>
				<div class="faq-content">
					<p>Yes, you are welcome to visit our physical showroom in Dubai to experience the quality of our office seating, desks, bunk beds, and other collections first-hand. Please find our coordinates on the contact page.</p>
				</div>
			</details>
		</div>
	</div>
	<?php
}

/**
 * Add "Free Shipping and Fixing" badge under the product price on single product pages.
 */
add_action( 'woocommerce_single_product_summary', 'great_wall_add_free_shipping_fixing_badge', 15 );
function great_wall_add_free_shipping_fixing_badge() {
	echo '<div class="free-shipping-fixing-badge-wrapper">';
	echo '<div class="free-shipping-fixing-badge">' . esc_html__( 'Free Shipping and Fixing: Dubai, Sharjah, Ajman', 'great-wall-theme' ) . '</div>';
	echo '</div>';
}

/**
 * Add "Free shipping" badge inside product loop cards.
 */
add_action( 'woocommerce_after_shop_loop_item', 'great_wall_add_free_shipping_loop_badge', 15 );
function great_wall_add_free_shipping_loop_badge() {
	echo '<div class="card-free-shipping-badge" data-tooltip="For Dubai • Sharjah • Ajman">';
	echo '<i class="ri-truck-fill"></i>';
	echo '<span>' . esc_html__( 'Free Shipping and Fixing', 'great-wall-theme' ) . '</span>';
	echo '</div>';
}

/**
 * Display linked variations/cross-sells under the product image/gallery on the left.
 */
add_action( 'great_wall_after_product_gallery', 'great_wall_display_single_product_variations_links', 50 );
function great_wall_display_single_product_variations_links() {
	global $product;
	if ( ! $product ) {
		return;
	}

	$cross_sells = $product->get_cross_sell_ids();
	
	if ( empty( $cross_sells ) ) {
		return;
	}

	$linked_products = array();
	
	// Add current product first in the swatches grid
	$linked_products[] = $product;

	// Add linked cross-sells
	foreach ( $cross_sells as $id ) {
		$linked_prod = wc_get_product( $id );
		if ( $linked_prod && $linked_prod->is_visible() ) {
			$linked_products[] = $linked_prod;
		}
	}

	if ( count( $linked_products ) <= 1 ) {
		return;
	}

	?>
	<div class="product-variation-links">
		<h4><?php esc_html_e( 'Available Sizes & Options', 'great-wall-theme' ); ?></h4>
		<div class="variation-links-grid">
			<?php foreach ( $linked_products as $lp ) : 
				$is_current = ( $lp->get_id() === $product->get_id() );
				$label = great_wall_get_variation_label( $lp );
				$price = strip_tags( wc_price( $lp->get_price() ) );
				
				// Fetch variation image thumbnail
				$image_id = $lp->get_image_id();
				$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : wc_placeholder_img_src( 'thumbnail' );
				
				// Fetch dimensions
				$dimensions = '';
				if ( $lp->has_dimensions() ) {
					$dimensions = wc_format_dimensions( $lp->get_dimensions( false ) );
				}
				if ( empty( $dimensions ) ) {
					$dimensions = $lp->get_attribute( 'dimensions' );
				}
				?>
				<a href="<?php echo esc_url( get_permalink( $lp->get_id() ) ); ?>" class="variation-link-btn<?php echo $is_current ? ' active' : ''; ?>">
					<div class="variation-link-thumb">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $label ); ?>">
					</div>
					<div class="variation-link-content">
						<span class="variation-link-label"><?php echo esc_html( $label ); ?></span>
						<div class="variation-link-meta-row">
							<?php if ( ! empty( $dimensions ) ) : ?>
								<span class="variation-link-dimensions"><?php echo esc_html( $dimensions ); ?></span>
								<span class="variation-link-separator">&bull;</span>
							<?php endif; ?>
							<span class="variation-link-price"><?php echo wp_kses_post( $price ); ?></span>
						</div>
						<?php if ( $is_current ) : ?>
							<span class="variation-link-badge"><?php esc_html_e( 'Current', 'great-wall-theme' ); ?></span>
						<?php endif; ?>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	<script>
		jQuery(document).ready(function($) {
			function moveSwatchesToBottom() {
				var $gallery = $('.woocommerce-product-gallery');
				var $swatches = $('.product-variation-links');
				if ($gallery.length && $swatches.length) {
					if (!$swatches.is(':last-child')) {
						$gallery.append($swatches);
					}
				}
			}
			$(document).on('wc-product-gallery-after-init', moveSwatchesToBottom);
			moveSwatchesToBottom();
			setTimeout(moveSwatchesToBottom, 150);
			setTimeout(moveSwatchesToBottom, 600);
		});
	</script>
	<?php
}

/**
 * Helper to clean and extract variation size labels from product names/attributes.
 */
function great_wall_get_variation_label( $lp ) {
	$size = $lp->get_attribute( 'size' );
	if ( ! empty( $size ) ) {
		return $size;
	}
	$dimensions = $lp->get_attribute( 'dimensions' );
	if ( ! empty( $dimensions ) ) {
		return $dimensions;
	}

	$name = $lp->get_name();
	
	// Try parsing standard delimiters
	if ( strpos( $name, '-' ) !== false ) {
		$parts = explode( '-', $name );
		$label = trim( end( $parts ) );
		if ( strlen( $label ) > 0 && strlen( $label ) < 25 ) {
			return $label;
		}
	}
	
	if ( strpos( $name, ':' ) !== false ) {
		$parts = explode( ':', $name );
		$label = trim( end( $parts ) );
		if ( strlen( $label ) > 0 && strlen( $label ) < 25 ) {
			return $label;
		}
	}

	return $name;
}

/**
 * Enqueue custom JavaScript to convert standard select dropdown variations to premium button list swatches.
 */
add_action( 'wp_footer', 'great_wall_enqueue_custom_swatches_script' );
function great_wall_enqueue_custom_swatches_script() {
	if ( ! is_product() ) {
		return;
	}
	?>
	<script>
		jQuery(document).ready(function($) {
			function initCustomSwatches() {
				$('.single-product table.variations select').each(function() {
					var $select = $(this);
					if ($select.siblings('.custom-swatches-wrapper').length) {
						return;
					}
					
					// Ensure select remains functional in background
					$select.css({
						'display': 'none',
						'visibility': 'hidden',
						'height': '0',
						'width': '0',
						'opacity': '0',
						'position': 'absolute'
					});
					
					var $wrapper = $('<div class="custom-swatches-wrapper"></div>');
					var $grid = $('<div class="custom-swatches-list"></div>');
					
					$select.find('option').each(function() {
						var $opt = $(this);
						var val = $opt.val();
						var label = $opt.text();
						if (!val) return;
						
						var isSelected = ($select.val() === val);
						var $swatch = $('<div class="custom-swatch-item' + (isSelected ? ' active' : '') + '" data-value="' + val + '">' + label + '</div>');
						$grid.append($swatch);
					});
					
					$wrapper.append($grid);
					$select.after($wrapper);
					
					$grid.on('click', '.custom-swatch-item', function() {
						var $item = $(this);
						var val = $item.data('value');
						$item.addClass('active').siblings().removeClass('active');
						$select.val(val).trigger('change');
					});
				});
			}
			
			// Initialize on ready and on variation load events
			initCustomSwatches();
			$(document).on('woocommerce_variation_has_changed check_variations show_variation reset_data', initCustomSwatches);
			
			// Keep active states in sync with WooCommerce variation core state resets
			$(document).on('woocommerce_variation_has_changed', function() {
				$('.single-product table.variations select').each(function() {
					var $select = $(this);
					var currentVal = $select.val();
					var $swatches = $select.siblings('.custom-swatches-wrapper').find('.custom-swatch-item');
					$swatches.removeClass('active');
					if (currentVal) {
						$swatches.filter('[data-value="' + currentVal + '"]').addClass('active');
					}
				});
			});
		});
	</script>
	<?php
}

/**
 * Hide the main price range for variable products on single product page summaries.
 */
add_filter( 'woocommerce_variable_price_html', 'great_wall_hide_variable_price_range', 10, 2 );
function great_wall_hide_variable_price_range( $price, $product ) {
	if ( is_product() ) {
		return '';
	}
	return $price;
}

/**
 * Change WooCommerce Variable Product Add to Cart Button Text to 'Check Option'
 */
// Custom variables add-to-cart button text override
add_filter( 'woocommerce_product_add_to_cart_text', 'great_wall_custom_variable_add_to_cart_text', 10, 2 );
function great_wall_custom_variable_add_to_cart_text( $text, $product ) {
	if ( $product->is_type( 'variable' ) ) {
		return __( 'Check Option', 'great-wall-theme' );
	}
	return $text;
}

/**
 * Hide SKU display on the frontend while keeping SKUs enabled in the admin panel for inventory and search
 */
add_filter( 'wc_product_sku_enabled', 'great_wall_hide_sku_on_frontend' );
function great_wall_hide_sku_on_frontend( $enabled ) {
	if ( ! is_admin() ) {
		return false;
	}
	return $enabled;
}

/**
 * Restrict WooCommerce search queries to product titles and SKUs (including variation SKUs),
 * excluding description/excerpt content.
 */
add_filter( 'posts_search', 'great_wall_product_search_by_title_and_sku', 20, 2 );
function great_wall_product_search_by_title_and_sku( $search, $wp_query ) {
	global $wpdb;

	if ( is_admin() || empty( $search ) ) {
		return $search;
	}

	$post_type = $wp_query->get( 'post_type' );
	$is_product_search = ( 'product' === $post_type || ( is_array( $post_type ) && in_array( 'product', $post_type, true ) ) );

	if ( ! $is_product_search ) {
		return $search;
	}

	$search_terms = $wp_query->get( 'search_terms' );
	if ( empty( $search_terms ) ) {
		$s = $wp_query->get( 's' );
		if ( ! empty( $s ) ) {
			$search_terms = array( $s );
		} else {
			return $search;
		}
	}

	$conditions = array();
	foreach ( $search_terms as $term ) {
		$like = '%' . $wpdb->esc_like( $term ) . '%';
		$conditions[] = $wpdb->prepare(
			"(
				({$wpdb->posts}.post_title LIKE %s)
				OR ({$wpdb->posts}.ID IN (
					SELECT post_id FROM {$wpdb->postmeta}
					WHERE meta_key = '_sku' AND meta_value LIKE %s
				))
				OR ({$wpdb->posts}.ID IN (
					SELECT p.post_parent FROM {$wpdb->posts} p
					INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
					WHERE p.post_type = 'product_variation'
					  AND p.post_parent > 0
					  AND pm.meta_key = '_sku'
					  AND pm.meta_value LIKE %s
				))
			)",
			$like,
			$like,
			$like
		);
	}

	if ( ! empty( $conditions ) ) {
		$search = ' AND (' . implode( ' AND ', $conditions ) . ') ';
		if ( ! is_user_logged_in() ) {
			$search .= " AND ({$wpdb->posts}.post_password = '') ";
		}
	}

	return $search;
}

/**
 * Automatically purge LiteSpeed Cache whenever the theme version is bumped,
 * so header/footer updates (such as tracking pixels) go live immediately.
 */
add_action( 'init', 'great_wall_purge_cache_on_theme_update' );
function great_wall_purge_cache_on_theme_update() {
	$current_version = wp_get_theme()->get( 'Version' );
	if ( empty( $current_version ) ) {
		return;
	}

	if ( get_option( 'great_wall_last_purged_version' ) !== $current_version ) {
		update_option( 'great_wall_last_purged_version', $current_version );
		if ( has_action( 'litespeed_purge_all' ) ) {
			do_action( 'litespeed_purge_all' );
		}
		if ( ! headers_sent() ) {
			header( 'X-LiteSpeed-Purge: *' );
		}
	}
}
