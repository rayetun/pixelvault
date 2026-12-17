<?php
require_once '/wordpress/wp-load.php';

/* PixelVault preview seed. Best-effort and idempotent: never fatal, so a
   failure here can never break the Playground preview. */
if ( get_option( 'pixelvault_preview_seeded' ) ) { return; }
if ( ! class_exists( 'RayetunMediaNest_Folder_Service' ) ) { return; }
if ( ! class_exists( 'RayetunMediaNest_Taxonomy' ) ) { return; }

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

/* The activation hook may not have run inside Playground; dbDelta is idempotent. */
if ( class_exists( 'RayetunMediaNest_DB' ) && method_exists( 'RayetunMediaNest_DB', 'create_tables' ) ) {
	RayetunMediaNest_DB::create_tables();
}

function pv_prev_color( $term_id, $color ) {
	global $wpdb;
	if ( ! class_exists( 'RayetunMediaNest_DB' ) || ! method_exists( 'RayetunMediaNest_DB', 'get_table' ) ) { return; }
	$wpdb->update( RayetunMediaNest_DB::get_table(), array( 'color' => $color ), array( 'term_id' => (int) $term_id ) );
}

function pv_prev_folder( $name, $parent, $color ) {
	$id = RayetunMediaNest_Folder_Service::ensure_folder( $name, (int) $parent, 'attachment' );
	if ( is_wp_error( $id ) || ! $id ) { return 0; }
	pv_prev_color( (int) $id, $color );
	return (int) $id;
}

function pv_prev_image( $path, $w, $h, $rgb, $label ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) { return false; }
	$im = @imagecreatetruecolor( $w, $h );
	if ( ! $im ) { return false; }
	$bg = imagecolorallocate( $im, $rgb[0], $rgb[1], $rgb[2] );
	imagefilledrectangle( $im, 0, 0, $w, $h, $bg );
	$soft = imagecolorallocatealpha( $im, 255, 255, 255, 105 );
	imagefilledellipse( $im, (int) ( $w * 0.74 ), (int) ( $h * 0.30 ), (int) ( $w * 0.55 ), (int) ( $w * 0.55 ), $soft );
	imagefilledellipse( $im, (int) ( $w * 0.18 ), (int) ( $h * 0.88 ), (int) ( $w * 0.40 ), (int) ( $w * 0.40 ), $soft );
	$fg = imagecolorallocate( $im, 255, 255, 255 );
	if ( function_exists( 'imagestring' ) ) {
		imagestring( $im, 5, 22, $h - 44, $label, $fg );
	}
	$ok = @imagejpeg( $im, $path, 82 );
	imagedestroy( $im );
	return $ok;
}

function pv_prev_attach( $path, $title, $folder_ids, $caption = '' ) {
	if ( ! file_exists( $path ) ) { return 0; }
	$type = wp_check_filetype( basename( $path ), null );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => $title,
		'post_content'   => '',
		/* post_excerpt is the WordPress caption; the Gallery block shows it. */
		'post_excerpt'   => $caption ? $caption : $title,
		'post_status'    => 'inherit',
	), $path );
	if ( is_wp_error( $id ) || ! $id ) { return 0; }
	$meta = @wp_generate_attachment_metadata( $id, $path );
	if ( $meta && ! is_wp_error( $meta ) ) { wp_update_attachment_metadata( $id, $meta ); }
	$size = @filesize( $path );
	if ( $size ) { update_post_meta( $id, '_rmn_filesize', (int) $size ); }
	$folder_ids = array_filter( array_map( 'intval', (array) $folder_ids ) );
	if ( $folder_ids ) {
		wp_set_object_terms( $id, $folder_ids, RayetunMediaNest_Taxonomy::TAXONOMY, false );
	}
	return (int) $id;
}

$up  = wp_upload_dir();
$dir = untrailingslashit( $up['path'] );
if ( ! is_dir( $dir ) ) { wp_mkdir_p( $dir ); }

/* ---- Folder tree (colour-coded, nested three deep) ---- */
$brand    = pv_prev_folder( 'Brand Assets',      0,         '#4f46e5' );
$logos    = pv_prev_folder( 'Logos',             $brand,    '#4f46e5' );
$icons    = pv_prev_folder( 'Icons',             $brand,    '#6366f1' );
$type     = pv_prev_folder( 'Colour & Type',     $brand,    '#818cf8' );
$mkt      = pv_prev_folder( 'Marketing',         0,         '#059669' );
$social   = pv_prev_folder( 'Social Posts',      $mkt,      '#059669' );
$campaign = pv_prev_folder( 'Campaigns',         $mkt,      '#10b981' );
$spring   = pv_prev_folder( 'Spring Launch',     $campaign, '#34d399' );
$email    = pv_prev_folder( 'Email',             $mkt,      '#047857' );
$product  = pv_prev_folder( 'Product Photos',    0,         '#db2777' );
$studio   = pv_prev_folder( 'Studio',            $product,  '#ec4899' );
$lifesty  = pv_prev_folder( 'Lifestyle',         $product,  '#f472b6' );
$docs     = pv_prev_folder( 'Documents',         0,         '#d97706' );
$contract = pv_prev_folder( 'Contracts',         $docs,     '#f59e0b' );
$reports  = pv_prev_folder( 'Reports',           $docs,     '#b45309' );
$clients  = pv_prev_folder( 'Clients',           0,         '#0ea5e9' );
$northw   = pv_prev_folder( 'Northwind Traders', $clients,  '#0284c7' );
$lakeside = pv_prev_folder( 'Lakeside Dental',   $clients,  '#38bdf8' );
$website  = pv_prev_folder( 'Website',           0,         '#8b5cf6' );
$heroes   = pv_prev_folder( 'Hero Images',       $website,  '#a78bfa' );
$blogimg  = pv_prev_folder( 'Blog Images',       $website,  '#7c3aed' );

/* ---- Demo images ----
   Dimensions and colours vary so Storage Analytics is not a flat bar and the
   Gallery block is not a wall of identical squares. Every folder holds a file
   directly, so nothing ever opens "empty". Thumbnails are limited to two sizes
   because the preview only ever shows small ones, and generating the full set
   for every file would make the sandbox slow to boot. */
add_filter( 'intermediate_image_sizes', function () { return array( 'thumbnail', 'medium' ); }, 99 );

$images = array(
	array( 'brand-cover-art',       array(  67,  56, 202 ), 'Brand Cover',        array( $brand ),    1280, 860 ),
	array( 'logo-primary',          array(  79,  70, 229 ), 'Logo Primary',       array( $logos ),     640, 420 ),
	array( 'logo-mono',             array(  55,  48, 163 ), 'Logo Mono',          array( $logos ),     480, 320 ),
	array( 'logo-horizontal',       array(  67,  56, 202 ), 'Logo Horizontal',    array( $logos ),     900, 300 ),
	array( 'icon-set',              array(  99, 102, 241 ), 'Icon Set',           array( $icons ),     400, 300 ),
	array( 'icon-set-outline',      array( 129, 140, 248 ), 'Icon Set Outline',   array( $icons ),     400, 300 ),
	array( 'palette-sheet',         array(  79,  70, 229 ), 'Palette Sheet',      array( $type ),     1000, 700 ),
	array( 'type-specimen',         array(  55,  48, 163 ), 'Type Specimen',      array( $type ),     1100, 780 ),

	array( 'marketing-overview',    array(   6, 148, 108 ), 'Marketing Overview', array( $mkt ),      1100, 740 ),
	array( 'social-launch-post',    array(   5, 150, 105 ), 'Launch Post',        array( $social ),    900, 600 ),
	array( 'social-promo-card',     array(   4, 120,  87 ), 'Promo Card',         array( $social ),    560, 380 ),
	array( 'social-story-01',       array(  52, 211, 153 ), 'Story Frame',        array( $social ),    540, 960 ),
	/* Filed in TWO folders - shows PixelVault's many-to-many assignment. */
	array( 'campaign-hero-banner',  array(  16, 185, 129 ), 'Campaign Hero',      array( $campaign, $product ), 1400, 560 ),
	array( 'spring-keyvisual',      array(  52, 211, 153 ), 'Spring Key Visual',  array( $spring ),   1280, 720 ),
	array( 'spring-tile',           array(  16, 185, 129 ), 'Spring Tile',        array( $spring ),    800, 800 ),
	array( 'email-header',          array(   4, 120,  87 ), 'Email Header',       array( $email ),    1200, 400 ),

	/* The product set is deliberately off-brand and earthy: these are a
	   client's photographs, not PixelVault's own artwork. */
	array( 'product-shot-01',       array( 141, 110,  99 ), 'Product 01',         array( $product ),   820, 620 ),
	array( 'product-shot-02',       array( 109,  76,  65 ), 'Product 02',         array( $product ),   700, 520 ),
	array( 'product-shot-03',       array( 127, 140, 141 ), 'Product 03',         array( $product ),   760, 760 ),
	array( 'product-shot-04',       array( 191, 165, 138 ), 'Product 04',         array( $product ),   900, 600 ),
	array( 'product-shot-05',       array(  84, 110, 122 ), 'Product 05',         array( $product ),   640, 860 ),
	array( 'studio-01',             array( 161, 136, 127 ), 'Studio 01',          array( $studio ),   1200, 900 ),
	array( 'studio-02',             array( 120, 144, 156 ), 'Studio 02',          array( $studio ),   1200, 900 ),
	array( 'studio-03',             array(  84, 110, 122 ), 'Studio 03',          array( $studio ),   1000, 1000 ),
	array( 'lifestyle-01',          array( 158, 157,  36 ), 'Lifestyle 01',       array( $lifesty ),  1400, 930 ),
	array( 'lifestyle-02',          array( 192, 161, 107 ), 'Lifestyle 02',       array( $lifesty ),  1080, 1080 ),

	array( 'client-index-card',     array(  14, 165, 233 ), 'Client Index Card',  array( $clients ),   800, 500 ),
	array( 'northwind-storefront',  array(   2, 132, 199 ), 'Northwind Storefront', array( $northw ), 1400, 930 ),
	array( 'northwind-team',        array(  56, 189, 248 ), 'Northwind Team',     array( $northw ),   1200, 800 ),
	array( 'lakeside-reception',    array(  56, 189, 248 ), 'Lakeside Reception', array( $lakeside ), 1400, 930 ),

	array( 'website-og-image',      array( 139,  92, 246 ), 'Website OG Image',   array( $website ),  1200, 630 ),
	array( 'hero-home',             array( 167, 139, 250 ), 'Hero - Home',        array( $heroes ),   1400, 620 ),
	array( 'hero-about',            array( 124,  58, 237 ), 'Hero - About',       array( $heroes ),   1400, 620 ),
	array( 'blog-cover-01',         array( 139,  92, 246 ), 'Blog Cover 01',      array( $blogimg ),  1200, 675 ),
	array( 'blog-cover-02',         array( 124,  58, 237 ), 'Blog Cover 02',      array( $blogimg ),  1200, 675 ),
);
$seeded = array();
foreach ( $images as $img ) {
	$path = $dir . '/' . $img[0] . '.jpg';
	if ( pv_prev_image( $path, $img[4], $img[5], $img[1], $img[2] ) ) {
		$new = pv_prev_attach( $path, $img[2], $img[3] );
		if ( $new ) { $seeded[ $img[0] ] = $new; }
	}
}
update_option( 'pixelvault_preview_images', $seeded, false );

/* ---- Demo documents, so the Document Library has real files to serve ----
   Two of them are padded past 1 MB with random bytes: a library with nothing
   over the Large Files threshold makes that filter look broken, and random
   bytes are used because repeated text simply compresses away. */
function pv_prev_pdf( $path, $title, $pad = 0 ) {
	$body = 'BT /F1 22 Tf 64 740 Td (' . $title . ') Tj ET';
	$raw  = "%PDF-1.4\n"
		. "1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n"
		. "2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
		. "3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Resources<</Font<</F1 4 0 R>>>>/Contents 5 0 R>>endobj\n"
		. "4 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj\n"
		. '5 0 obj<</Length ' . strlen( $body ) . ">>stream\n" . $body . "\nendstream endobj\n"
		. "trailer<</Root 1 0 R>>\n%%EOF\n";
	/* Readers stop at %%EOF, so trailing bytes only change the file size. */
	if ( $pad > 0 && function_exists( 'random_bytes' ) ) {
		$raw .= @random_bytes( $pad );
	}
	return false !== @file_put_contents( $path, $raw );
}

$pdfs = array(
	array( 'pixelvault-brand-guidelines', 'Brand Guidelines',      $docs,     0 ),
	array( 'pixelvault-press-kit',        'Press Kit',             $docs,     0 ),
	array( 'service-agreement-2026',      'Service Agreement',     $contract, 0 ),
	array( 'q3-performance-report',       'Q3 Performance Report', $reports,  1150000 ),
);
foreach ( $pdfs as $pdf ) {
	$path = $dir . '/' . $pdf[0] . '.pdf';
	if ( pv_prev_pdf( $path, $pdf[1], (int) $pdf[3] ) ) {
		pv_prev_attach( $path, $pdf[1], array( $pdf[2] ) );
	}
}

/* A spreadsheet and a plain-text file, so the file-type breakdown has more
   than two slices. */
$csv = "File name,Folder,Type,Size\n";
foreach ( array( 'Brand Cover,Brand Assets,image/jpeg,96 KB', 'Logo Primary,Logos,image/jpeg,31 KB',
	'Campaign Hero,Campaigns,image/jpeg,74 KB', 'Studio 01,Studio,image/jpeg,88 KB',
	'Press Kit,Documents,application/pdf,4 KB' ) as $row ) {
	$csv .= $row . "\n";
}
$path = $dir . '/media-inventory.csv';
if ( false !== @file_put_contents( $path, $csv ) ) {
	pv_prev_attach( $path, 'Media Inventory', array( $reports ) );
}
$path = $dir . '/asset-usage-terms.txt';
$txt  = "Asset usage terms\n\nThese sample files are generated for the PixelVault preview.\n"
	. "They are not real client work, and the organisations named in them are invented.\n";
if ( false !== @file_put_contents( $path, $txt ) ) {
	pv_prev_attach( $path, 'Asset Usage Terms', array( $contract ) );
}

/* Two ZIPs: one large enough to show up under Large Files, one small. */
if ( class_exists( 'ZipArchive' ) && function_exists( 'random_bytes' ) ) {
	$zips = array(
		array( 'spring-campaign-assets', 'Spring Campaign Assets', $spring, 1400000 ),
		array( 'northwind-brand-pack',   'Northwind Brand Pack',   $northw,   90000 ),
	);
	foreach ( $zips as $z ) {
		$path = $dir . '/' . $z[0] . '.zip';
		$zip  = new ZipArchive();
		if ( true === $zip->open( $path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
			$zip->addFromString( 'readme.txt', "Sample archive for the PixelVault preview.\n" );
			$zip->addFromString( 'payload.bin', @random_bytes( (int) $z[3] ) );
			$zip->close();
			pv_prev_attach( $path, $z[1], array( $z[2] ) );
		}
	}
}

/* ---- Content Folders ----
   The taxonomy is registered for these post types on the next request, so the
   posts and pages themselves are filed by the second seed step. */
update_option( 'rayetun_medianest_content_folders', array( 'post', 'page' ), false );

/* Counts are cached for 120s; drop the cache so the sidebar is correct on first paint. */
if ( class_exists( 'RayetunMediaNest_Counts' ) && method_exists( 'RayetunMediaNest_Counts', 'flush_counts' ) ) {
	RayetunMediaNest_Counts::flush_counts();
}

/* ---- Front-end demo page built from the PixelVault blocks ---- */
/* Neither block declares align support, so the page is wrapped in a full-width
   Group with a wide constrained inner width. $sp is a 50px spacer between blocks. */
$sp = '<!-- wp:spacer {"height":"50px"} --><div style="height:50px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->';

$c  = '<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"1320px"}} --><div class="wp-block-group alignfull">';
$c .= '<!-- wp:paragraph --><p>PixelVault organises your media into folders inside the WordPress admin, and lets you publish any folder on the front end. Everything below is rendered live from this demo library - open <strong>Media &rarr; Library</strong> to see the folder sidebar behind it.</p><!-- /wp:paragraph -->';
$c .= $sp;
/* Three Document Library variants: every design preset, both layouts,
   three accent colours, with and without the folder sidebar. */
$c .= '<!-- wp:heading --><h2>Document Library 1 of 3: Cards view (grid)</h2><!-- /wp:heading -->';
$c .= '<!-- wp:paragraph --><p>The default. Cards preset, grid layout, 3 columns, indigo accent, folder sidebar on. Browse nested folders, search, and download a single file or a whole folder as a ZIP.</p><!-- /wp:paragraph -->';
$c .= '<!-- wp:rayetun-medianest/document-library {"root_folder_id":0,"preset":"cards","layout":"grid","columns":3,"accent":"#4f46e5"} /-->';
$c .= $sp;

$c .= '<!-- wp:heading --><h2>Document Library 2 of 3: Compact view (list)</h2><!-- /wp:heading -->';
$c .= '<!-- wp:paragraph --><p>Compact preset with the list layout and an emerald accent - a denser, row-based view that suits long document sets.</p><!-- /wp:paragraph -->';
$c .= '<!-- wp:rayetun-medianest/document-library {"root_folder_id":0,"preset":"compact","layout":"list","accent":"#059669"} /-->';
$c .= $sp;

$c .= '<!-- wp:heading --><h2>Document Library 3 of 3: Minimal view, single folder, no sidebar</h2><!-- /wp:heading -->';
$c .= '<!-- wp:paragraph --><p>Minimal preset with an amber accent, scoped to one folder (Product Photos) with the sidebar and breadcrumb switched off - for dropping a single folder into a page.</p><!-- /wp:paragraph -->';
$c .= '<!-- wp:rayetun-medianest/document-library {"root_folder_id":' . (int) $product . ',"preset":"minimal","layout":"grid","columns":2,"accent":"#d97706","show_sidebar":false,"show_breadcrumb":false} /-->';
$c .= $sp;

$c .= '<!-- wp:heading --><h2>Gallery block</h2><!-- /wp:heading -->';
$c .= '<!-- wp:paragraph --><p>Any folder can be inserted as a responsive gallery with a lightbox - no need to re-select images by hand. Hover an image to reveal its caption, or click to open the lightbox.</p><!-- /wp:paragraph -->';
$c .= '<!-- wp:rayetun-medianest/gallery {"folder_id":' . (int) $product . ',"columns":3,"captions":true} /-->';
$c .= '</div><!-- /wp:group -->';

$demo_page = wp_insert_post( array(
	'post_type'    => 'page',
	'post_title'   => 'PixelVault Demo',
	'post_name'    => 'pixelvault-demo',
	'post_status'  => 'publish',
	'post_content' => $c,
) );
if ( $demo_page && ! is_wp_error( $demo_page ) ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $demo_page );
}

update_option( 'pixelvault_preview_seeded', 1 );

