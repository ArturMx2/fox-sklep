<?php
/**
 * Przeceny – kampania (np. Black Week) z trzema progami rabatu:
 *  1) wyprzedaż Powerbike (status „Wyprzedaż” w importerze na airoh, dopasowanie po SKU / EAN) – np. −30%,
 *  2) półka – rozmiary leżące w sklepie stacjonarnym (stany z „Wysyłka dziś / sklep”) – np. −30%,
 *  3) pozostałe produkty – np. −20% (0 = bez rabatu),
 *  4) Auner – rozmiary dostępne tylko u dostawcy z dłuższym terminem (magazyny z tabeli „Termin wysyłki”,
 *     dziś Auner bl_47903 = 10 dni; lista „slow” z modułu stanów) – osobny rabat, domyślnie 0 = bez rabatu.
 *     Zastępuje pozostałe progi (także wyprzedaż Powerbike i Starszą kolekcję) – decyduje tylko ta rubryka.
 * Wariant dostaje największy pasujący rabat, liczony od ceny regularnej; głębsza istniejąca promocja
 * (np. z „Przecen Powerbike”) zostaje. Ceny nie są zapisywane w produktach – po końcu kampanii wracają same.
 * W koszyku rabat półki obejmuje tylko tyle sztuk, ile leży na półce; reszta dostaje swój próg.
 * Wykluczenia: produkty i kategorie (z podkategoriami); bony nigdy.
 * Panel: WooCommerce → Przeceny.
 *
 * @package foxsklep
 */

defined( 'ABSPATH' ) || exit;

define( 'FX_PROMO_OPT', 'fx_promo_settings' );
define( 'FX_PROMO_PB', 'fx_promo_pbsale' ); // [ 'at', 'ids' => [ id => 1 ], 'n', 'err' ]

function fx_promo_settings() {
	static $s = null;
	if ( null === $s ) {
		$d = array(
			'on'        => 0,
			'from'      => '',
			'to'        => '',
			'label'     => 'Black Week',
			'pct_pb'    => 30,
			'pct_shelf' => 30,
			'pct_rest'  => 20,
			'pct_auner' => 0,    // rozmiary tylko u Auner (dłuższy termin) – 0 = bez rabatu
			'ex_ids'    => array(),
			'ex_cats'   => array(),
			'stack'     => 0,
			'note'      => 1,
			'rounding'  => '',   // '' = jak w „Przecenach Powerbike”; none | int | 99
			'brands'    => 'FOX', // tylko te marki (po przecinku); puste = wszystkie
			// Starsza kolekcja – stały rabat (także poza kampanią) dla produktów dodanych dawno temu.
			'old_on'      => 0,
			'old_pct'     => 15,
			'old_days'    => 365,
			'old_scope'   => 'shelf', // shelf = tylko rozmiary na półce; all = wszystkie
			'old_label'   => 'Starsza kolekcja',
			'old_ex_cats' => null,    // null = domyślnie ochraniacze (moto i rower)
		);
		$v = get_option( FX_PROMO_OPT, array() );
		$s = array_merge( $d, is_array( $v ) ? $v : array() );
		$s['ex_ids']  = array_map( 'intval', (array) $s['ex_ids'] );
		$s['ex_cats'] = array_map( 'intval', (array) $s['ex_cats'] );
		foreach ( array( 'pct_pb', 'pct_shelf', 'pct_rest', 'pct_auner', 'old_pct' ) as $k ) {
			$s[ $k ] = max( 0, min( 90, (float) $s[ $k ] ) );
		}
		$s['old_days']  = max( 30, (int) $s['old_days'] );
		$s['old_scope'] = 'all' === $s['old_scope'] ? 'all' : 'shelf';
		$s['old_ex_cats'] = is_array( $s['old_ex_cats'] ) ? array_map( 'intval', $s['old_ex_cats'] ) : null; // null = domyślne (fx_promo_old_ex_cats)
	}
	return $s;
}

function fx_promo_ts( $v ) {
	if ( ! $v ) {
		return 0;
	}
	$d = DateTime::createFromFormat( 'Y-m-d\TH:i', $v, wp_timezone() );
	return $d ? $d->getTimestamp() : 0;
}

function fx_promo_active() {
	static $on = null;
	if ( null === $on ) {
		$s    = fx_promo_settings();
		$from = fx_promo_ts( $s['from'] );
		$to   = fx_promo_ts( $s['to'] );
		$now  = time();
		$on   = ! empty( $s['on'] ) && max( $s['pct_pb'], $s['pct_shelf'], $s['pct_rest'], $s['pct_auner'] ) > 0
			&& ( ! $from || $now >= $from ) && ( ! $to || $now < $to );
	}
	return $on;
}

/** Reguła „Starsza kolekcja” włączona (działa cały czas, niezależnie od kampanii). */
function fx_promo_old_on() {
	$s = fx_promo_settings();
	return ! empty( $s['old_on'] ) && $s['old_pct'] > 0;
}

/** Kampania albo „Starsza kolekcja” – czy jakikolwiek rabat z Przecen działa. */
function fx_promo_any() {
	return fx_promo_active() || fx_promo_old_on();
}

/** Granica wieku: produkty dodane przed tą chwilą (UTC) są „starszą kolekcją”. */
function fx_promo_old_cutoff() {
	static $c = null;
	if ( null === $c ) {
		$c = time() - fx_promo_settings()['old_days'] * DAY_IN_SECONDS;
	}
	return $c;
}

/** Kategorie wykluczone ze Starszej kolekcji; nieustawione = ochraniacze (moto i rower) z podkategoriami. */
function fx_promo_old_ex_cats() {
	static $ids = null;
	$set = fx_promo_settings()['old_ex_cats'];
	if ( is_array( $set ) ) {
		return $set;
	}
	if ( null === $ids ) {
		$found = array();
		foreach ( array( 'ochraniacze', 'ochraniacze-akcesoria-rowerowy' ) as $slug ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $t ) {
				$found[] = (int) $t->term_id;
			}
		}
		if ( ! did_action( 'init' ) ) {
			return $found; // kategorie jeszcze niezarejestrowane – nie zapamiętuj
		}
		$ids = $found;
	}
	return $ids;
}

/** Produkt główny objęty „Starszą kolekcją”: dodany dawniej niż próg, poza wykluczonymi kategoriami i bonami. */
function fx_promo_old_ok( $parent_id ) {
	static $cache = array();
	$parent_id = (int) $parent_id;
	if ( isset( $cache[ $parent_id ] ) ) {
		return $cache[ $parent_id ];
	}
	if ( ! fx_promo_old_on() ) {
		return $cache[ $parent_id ] = false;
	}
	$added = (int) get_post_time( 'U', true, $parent_id );
	if ( ! $added || $added > fx_promo_old_cutoff() ) {
		return $cache[ $parent_id ] = false;
	}
	$vouchers = function_exists( 'fx_tool' ) ? array_map( 'intval', explode( ',', (string) fx_tool( 'voucher_ids' ) ) ) : array();
	if ( in_array( $parent_id, $vouchers, true ) ) {
		return $cache[ $parent_id ] = false;
	}
	$ex = fx_promo_old_ex_cats();
	if ( $ex ) {
		foreach ( wc_get_product_cat_ids( $parent_id ) as $c ) {
			if ( array_intersect( array_merge( array( (int) $c ), array_map( 'intval', get_ancestors( $c, 'product_cat' ) ) ), $ex ) ) {
				return $cache[ $parent_id ] = false;
			}
		}
	}
	return $cache[ $parent_id ] = true;
}

/** Sztuk na półce (0 = brak albo moduł stanów sklepu wyłączony). */
function fx_promo_shelf_qty( $id ) {
	if ( ! function_exists( 'fx_ls_data' ) ) {
		return 0;
	}
	return max( 0, (int) ( fx_ls_data()['store'][ (int) $id ] ?? 0 ) );
}

/**
 * Rozmiar dostępny tylko u dostawcy z dłuższym terminem (Auner): lista „slow” z modułu stanów –
 * najszybszy magazyn ze stanem ma więcej dni niż „Pozostałe produkty” (np. Auner bl_47903 = 10 dni).
 */
function fx_promo_is_auner( $id ) {
	if ( ! function_exists( 'fx_ls_data' ) ) {
		return false;
	}
	return (int) ( fx_ls_data()['slow'][ (int) $id ] ?? 0 ) > 0;
}

/**
 * Produkty główne (i proste), których WSZYSTKIE dostępne rozmiary są tylko u Auner – do listy „Tylko promocje”.
 *
 * @return array [ parent_id => true ]
 */
function fx_promo_auner_only_parents() {
	static $out = null;
	if ( null !== $out ) {
		return $out;
	}
	$out = array();
	if ( ! function_exists( 'fx_ls_data' ) ) {
		return $out;
	}
	global $wpdb;
	$d    = fx_ls_data();
	$slow = array();
	foreach ( (array) $d['slow'] as $id => $days ) {
		if ( (int) $days > 0 ) {
			$slow[ (int) $id ] = (int) ( $d['parent'][ $id ] ?? $id );
		}
	}
	$parents = array();
	foreach ( $slow as $id => $p ) {
		if ( $p === $id ) {
			$out[ $p ] = true; // produkt prosty
		} else {
			$parents[ $p ] = true;
		}
	}
	foreach ( array_chunk( array_keys( $parents ), 500 ) as $chunk ) {
		$in   = implode( ',', array_map( 'intval', $chunk ) );
		$rows = $wpdb->get_results( "SELECT p.ID, p.post_parent FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_stock_status' AND m.meta_value IN ('instock','onbackorder') WHERE p.post_type = 'product_variation' AND p.post_status = 'publish' AND p.post_parent IN ({$in})" ); // phpcs:ignore
		$all  = array_fill_keys( array_map( 'intval', $chunk ), true );
		foreach ( (array) $rows as $r ) {
			if ( ! isset( $slow[ (int) $r->ID ] ) ) {
				$all[ (int) $r->post_parent ] = false; // jest rozmiar dostępny gdzie indziej
			}
		}
		foreach ( $all as $p => $only ) {
			if ( $only ) {
				$out[ $p ] = true;
			}
		}
	}
	return $out;
}

/** Warianty / produkty proste ze statusem „Wyprzedaż” w Powerbike. */
function fx_promo_pb_ids() {
	static $ids = null;
	if ( null === $ids ) {
		$d   = get_option( FX_PROMO_PB, array() );
		$ids = is_array( $d ) && ! empty( $d['ids'] ) ? $d['ids'] : array();
	}
	return $ids;
}

function fx_promo_excluded( $parent_id, $title = null ) {
	static $cache = array();
	$parent_id = (int) $parent_id;
	if ( isset( $cache[ $parent_id ] ) ) {
		return $cache[ $parent_id ];
	}
	$s = fx_promo_settings();
	if ( in_array( $parent_id, $s['ex_ids'], true ) ) {
		return $cache[ $parent_id ] = true;
	}
	$vouchers = function_exists( 'fx_tool' ) ? array_map( 'intval', explode( ',', (string) fx_tool( 'voucher_ids' ) ) ) : array();
	if ( in_array( $parent_id, $vouchers, true ) ) {
		return $cache[ $parent_id ] = true;
	}
	if ( ! fx_promo_brand_ok( $parent_id, $title ) ) {
		return $cache[ $parent_id ] = true;
	}
	if ( $s['ex_cats'] ) {
		foreach ( wc_get_product_cat_ids( $parent_id ) as $c ) {
			if ( array_intersect( array_merge( array( (int) $c ), array_map( 'intval', get_ancestors( $c, 'product_cat' ) ) ), $s['ex_cats'] ) ) {
				return $cache[ $parent_id ] = true;
			}
		}
	}
	return $cache[ $parent_id ] = false;
}

/**
 * Czy produkt jest jednej z marek kampanii: taksonomia marek (WooCommerce Brands), atrybut „Marka / Producent”,
 * a gdy produkt nie ma marki – słowo w nazwie (np. „… FOX …”).
 */
function fx_promo_brand_ok( $parent_id, $title = null ) {
	$want = array_filter( array_map( function ( $b ) {
		return sanitize_title( trim( $b ) );
	}, explode( ',', (string) fx_promo_settings()['brands'] ) ) );
	if ( ! $want ) {
		return true;
	}
	static $taxes = null;
	if ( null === $taxes ) {
		$taxes = array();
		foreach ( array( 'product_brand', 'pwb-brand', 'yith_product_brand' ) as $t ) {
			if ( taxonomy_exists( $t ) ) {
				$taxes[] = $t;
			}
		}
		foreach ( function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : array() as $a ) {
			if ( preg_match( '/^(marka|brand|producent|manufacturer)$/i', $a->attribute_name ) ) {
				$taxes[] = wc_attribute_taxonomy_name( $a->attribute_name );
			}
		}
	}
	$has = false;
	foreach ( $taxes as $t ) {
		$terms = wp_get_object_terms( $parent_id, $t, array( 'fields' => 'all' ) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			continue;
		}
		$has = true;
		foreach ( $terms as $term ) {
			if ( in_array( $term->slug, $want, true ) || in_array( sanitize_title( $term->name ), $want, true ) ) {
				return true;
			}
		}
	}
	if ( $has ) {
		return false; // ma markę, ale inną
	}
	$name = ' ' . sanitize_title( null === $title ? get_the_title( $parent_id ) : $title ) . ' ';
	$name = ' ' . str_replace( '-', ' ', trim( $name ) ) . ' ';
	foreach ( $want as $b ) {
		if ( false !== strpos( $name, ' ' . str_replace( '-', ' ', $b ) . ' ' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Rabat dla wariantu / produktu prostego: [ procent, źródło, procent bez półki ].
 * Źródła: 'pb' | 'shelf' | 'rest' | 'auner' (kampania), 'old' | 'oldshelf' (Starsza kolekcja; 'oldshelf' – tylko sztuki z półki).
 * [0, '', 0] = bez rabatu. Wygrywa największy rabat.
 */
function fx_promo_rule( $product ) {
	$none = array( 0, '', 0 );
	$act  = fx_promo_active();
	if ( ( ! $act && ! fx_promo_old_on() ) || ! $product instanceof WC_Product || ! empty( $GLOBALS['fx_promo_bypass'] ) ) {
		return $none;
	}
	if ( isset( $GLOBALS['fx_promo_priced'][ spl_object_id( $product ) ] ) ) {
		return $none; // pozycja koszyka z ceną już policzoną
	}
	if ( ! $product->is_type( 'simple' ) && ! $product->is_type( 'variation' ) ) {
		return $none;
	}
	$id     = $product->get_id();
	$parent = $product->is_type( 'variation' ) ? $product->get_parent_id() : $id;
	$s      = fx_promo_settings();
	$camp   = $act && ! fx_promo_excluded( $parent );
	$old    = fx_promo_old_ok( $parent );
	$cand   = array();
	if ( $camp ) {
		$cand['rest'] = $s['pct_rest'];
		$pb           = fx_promo_pb_ids();
		if ( isset( $pb[ $id ] ) || ( $product->is_type( 'variation' ) && isset( $pb[ $parent ] ) ) ) {
			$cand['pb'] = $s['pct_pb'];
		}
	}
	if ( $old && 'all' === $s['old_scope'] ) {
		$cand['old'] = $s['old_pct'];
	}
	$alt = $cand ? max( $cand ) : 0;
	$on_shelf = ( $camp || ( $old && 'shelf' === $s['old_scope'] ) ) && fx_promo_shelf_qty( $id ) > 0;
	if ( $camp && $on_shelf ) {
		$cand['shelf'] = $s['pct_shelf'];
	}
	if ( $old && 'shelf' === $s['old_scope'] && $on_shelf ) {
		$cand['oldshelf'] = $s['old_pct'];
	}
	// Auner (tylko u dostawcy z dłuższym terminem): osobna rubryka zamiast pozostałych progów.
	if ( ( $camp || $old ) && fx_promo_is_auner( $id ) ) {
		$cand = ( $camp && $s['pct_auner'] > 0 ) ? array( 'auner' => $s['pct_auner'] ) : array();
		$alt  = $cand ? $s['pct_auner'] : 0;
	}
	if ( ! $cand ) {
		return $none;
	}
	arsort( $cand );
	$pct = reset( $cand );
	return $pct > 0 ? array( (float) $pct, key( $cand ), (float) $alt ) : $none;
}

/** Źródło rabatu ograniczone do sztuk z półki (w koszyku rabat tylko na tyle sztuk, ile leży w sklepie). */
function fx_promo_src_shelf( $src ) {
	return in_array( $src, array( 'shelf', 'oldshelf' ), true );
}

/** Źródło rabatu = Starsza kolekcja (nie kampania). */
function fx_promo_src_old( $src ) {
	return in_array( $src, array( 'old', 'oldshelf' ), true );
}

/** Cena po rabacie (od ceny regularnej) albo null, gdy obecna jest niższa. */
function fx_promo_price( $product, $pct, $current = null ) {
	$reg = (float) $product->get_regular_price( 'edit' );
	if ( $reg <= 0 || $pct <= 0 ) {
		return null;
	}
	$deal = fx_promo_round( $reg * ( 1 - $pct / 100 ) );
	$cur  = null === $current ? (float) $product->get_price( 'edit' ) : (float) $current;
	$cur  = $cur > 0 ? $cur : $reg;
	return $deal < $cur ? $deal : null;
}

/** Zaokrąglenie ceny jak w „Przecenach Powerbike”: none = do grosza, int = w dół do złotówki, 99 = …,99 (nie wyżej niż wynik). */
function fx_promo_round( $x ) {
	$mode = (string) fx_promo_settings()['rounding'];
	if ( '' === $mode ) {
		$pbs  = get_option( 'pbs_settings', array() );
		$mode = is_array( $pbs ) && ! empty( $pbs['rounding'] ) ? (string) $pbs['rounding'] : 'none';
	}
	if ( 'int' === $mode ) {
		return floor( $x + 1e-9 );
	}
	if ( '99' === $mode ) {
		$v = floor( $x + 1e-9 ) + 0.99;
		return $v > $x + 1e-9 ? $v - 1 : $v;
	}
	return round( $x, wc_get_price_decimals() );
}

/* ---------- Ceny w sklepie ---------- */

$fx_promo_cb = function ( $value, $product ) {
	$r = fx_promo_rule( $product );
	if ( ! $r[0] ) {
		return $value;
	}
	$p = fx_promo_price( $product, $r[0] );
	return null === $p ? $value : $p;
};
foreach ( array( 'woocommerce_product_variation_get_price', 'woocommerce_product_variation_get_sale_price', 'woocommerce_product_get_price', 'woocommerce_product_get_sale_price', 'woocommerce_variation_prices_price', 'woocommerce_variation_prices_sale_price' ) as $fx_hook ) {
	add_filter( $fx_hook, $fx_promo_cb, 50, 2 );
}

add_filter( 'woocommerce_get_variation_prices_hash', function ( $hash ) {
	if ( fx_promo_any() ) {
		$s      = fx_promo_settings();
		$pb     = get_option( FX_PROMO_PB, array() );
		$hash[] = 'fxpromo|' . ( fx_promo_active() ? 1 : 0 ) . '|' . md5( wp_json_encode( array( $s['pct_pb'], $s['pct_shelf'], $s['pct_rest'], $s['pct_auner'], $s['ex_ids'], $s['ex_cats'], $s['brands'], $s['rounding'], fx_promo_old_on() ? array( $s['old_pct'], $s['old_days'], $s['old_scope'], fx_promo_old_ex_cats(), wp_date( 'Y-m-d' ) ) : 0 ) ) ) . '|' . (int) ( $pb['at'] ?? 0 ) . '|' . ( function_exists( 'fx_ls_data' ) ? (int) fx_ls_data()['at'] : 0 );
	}
	return $hash;
} );

/* „Tylko promocje” w kategoriach i przeliczanie etykiet – także produkty objęte kampanią i Starszą kolekcją. */
add_filter( 'fx_sale_ids', function ( $ids ) {
	if ( ! fx_promo_any() ) {
		return $ids;
	}
	static $extra = null;
	if ( null === $extra ) {
		global $wpdb;
		$s   = fx_promo_settings();
		$pb  = get_option( FX_PROMO_PB, array() );
		$act = fx_promo_active();
		$key = 'fx_promo_sale_' . md5( wp_json_encode( array( $s, $act, fx_promo_old_on() ? wp_date( 'Y-m-d' ) : 0, (int) ( $pb['at'] ?? 0 ), function_exists( 'fx_ls_data' ) ? (int) fx_ls_data()['at'] : 0 ) ) );
		$extra = get_transient( $key );
		if ( ! is_array( $extra ) ) {
			$extra  = array();
			$shelfp = array(); // produkty główne z czymś na półce
			if ( function_exists( 'fx_ls_data' ) ) {
				$d = fx_ls_data();
				foreach ( (array) $d['store'] as $id => $q ) {
					if ( $q > 0 ) {
						$shelfp[ (int) ( $d['parent'][ $id ] ?? $id ) ] = null;
					}
				}
			}
			if ( $act ) {
				$cand = array(); // id => tytuł (null = pobierz)
				if ( $s['pct_rest'] > 0 ) {
					foreach ( (array) $wpdb->get_results( "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish'" ) as $r ) { // phpcs:ignore
						$cand[ (int) $r->ID ] = $r->post_title;
					}
				} else {
					if ( $s['pct_shelf'] > 0 ) {
						$cand += $shelfp;
					}
					if ( $s['pct_pb'] > 0 ) {
						foreach ( (array) ( $pb['parents'] ?? array() ) as $p ) {
							$cand[ (int) $p ] = null;
						}
					}
					if ( $s['pct_auner'] > 0 ) {
						$cand += array_fill_keys( array_keys( fx_promo_auner_only_parents() ), null );
					}
				}
				foreach ( array_chunk( array_keys( $cand ), 500 ) as $chunk ) {
					update_object_term_cache( $chunk, 'product' ); // marki i kategorie jednym zapytaniem na partię
					foreach ( $chunk as $p ) {
						if ( ! fx_promo_excluded( $p, $cand[ $p ] ) ) {
							$extra[] = $p;
						}
					}
				}
			}
			if ( fx_promo_old_on() ) {
				$old = array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish' AND post_date_gmt <= %s", gmdate( 'Y-m-d H:i:s', fx_promo_old_cutoff() ) ) ) ); // phpcs:ignore
				if ( 'shelf' === $s['old_scope'] ) {
					$old = array_values( array_intersect( $old, array_keys( $shelfp ) ) );
				}
				foreach ( array_chunk( $old, 500 ) as $chunk ) {
					update_object_term_cache( $chunk, 'product' );
					foreach ( $chunk as $p ) {
						if ( fx_promo_old_ok( $p ) ) {
							$extra[] = $p;
						}
					}
				}
			}
			// Produkty dostępne wyłącznie u Auner, gdy rubryka Auner = 0% – bez rabatu, więc nie w „Tylko promocje”.
			if ( ! ( $act && $s['pct_auner'] > 0 ) ) {
				$extra = array_diff( $extra, array_keys( fx_promo_auner_only_parents() ) );
			}
			$extra = array_values( array_unique( $extra ) );
			set_transient( $key, $extra, HOUR_IN_SECONDS );
		}
	}
	return array_values( array_unique( array_merge( $ids, $extra ) ) );
} );

/* ---------- Karta produktu ---------- */
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	$s = fx_promo_settings();
	if ( ! fx_promo_any() || empty( $s['note'] ) || ! $product instanceof WC_Product ) {
		return;
	}
	$act = fx_promo_active();
	$best  = 0;
	$base  = 0;
	$shelf = array();
	$items = $product->is_type( 'variable' ) ? array_filter( array_map( 'wc_get_product', $product->get_children() ) ) : array( $product );
	foreach ( $items as $v ) {
		if ( ! $v->is_in_stock() ) {
			continue;
		}
		$r = fx_promo_rule( $v );
		if ( ! $r[0] || null === fx_promo_price( $v, $r[0] ) ) {
			continue;
		}
		$best = max( $best, $r[0] );
		$base = $base ? min( $base, $r[2] ? $r[2] : $r[0] ) : ( $r[2] ? $r[2] : $r[0] );
		if ( fx_promo_src_shelf( $r[1] ) && $r[0] > $r[2] && $v->is_type( 'variation' ) ) {
			$names = array();
			foreach ( $v->get_variation_attributes() as $tax => $val ) {
				$tax     = str_replace( 'attribute_', '', $tax );
				$t       = taxonomy_exists( $tax ) ? get_term_by( 'slug', $val, $tax ) : null;
				$names[] = $t ? $t->name : $val;
			}
			$shelf[] = function_exists( 'fx_size_label' ) ? fx_size_label( implode( ' / ', $names ) ) : implode( ' / ', $names );
		}
	}
	if ( ! $best ) {
		return;
	}
	$f    = function ( $x ) {
		return '−' . wc_format_localized_decimal( $x ) . '%';
	};
	$lab  = $act ? $s['label'] : $s['old_label']; // poza kampanią rabat może dawać tylko Starsza kolekcja
	$head = trim( $lab ) ? esc_html( $lab ) . ': ' : '';
	// Bez narracji o półce / rozmiarach od ręki – sam rabat kampanii („do”, gdy rozmiary mają różne).
	$text = '<strong>' . $head . ( $base && $base < $best ? 'do ' : '' ) . esc_html( $f( $best ) ) . '</strong>';
	$to = $act ? fx_promo_ts( $s['to'] ) : 0;
	if ( $to ) {
		$text .= ' · do ' . esc_html( wp_date( 'j.m, H:i', $to ) );
	}
	echo '<p class="fx-promo-note">' . $text . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}, 11 );

add_action( 'wp_head', function () {
	if ( fx_promo_any() && function_exists( 'is_product' ) && is_product() ) {
		echo '<style>.fx-promo-note{margin:10px 0 14px;padding:10px 14px;border-radius:10px;background:#0c0a08;color:#fff;font-size:14px;line-height:1.45}</style>';
	}
} );

/* ---------- Koszyk ---------- */
add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || ! $cart || ! fx_promo_any() ) {
		return;
	}
	$stack = ! empty( fx_promo_settings()['stack'] );
	foreach ( $cart->get_cart() as $k => $item ) {
		unset( $GLOBALS['fx_promo_priced'][ spl_object_id( $item['data'] ) ] );
		$id   = $item['variation_id'] ? (int) $item['variation_id'] : (int) $item['product_id'];
		$line = wc_get_product( $id );
		$r    = $line ? fx_promo_rule( $line ) : array( 0, '', 0 );
		if ( ! $r[0] ) {
			continue;
		}
		$GLOBALS['fx_promo_bypass'] = true;
		$normal = (float) wc_get_product( $id )->get_price(); // bez kampanii
		$GLOBALS['fx_promo_bypass'] = false;
		$deal = fx_promo_price( $line, $r[0], $normal );
		if ( null === $deal ) {
			continue;
		}
		$qty = max( 1, (int) $item['quantity'] );
		// Półka: rabat półki na tyle sztuk, ile leży; reszta – próg bez półki (wyprzedaż / pozostałe).
		$units = $qty;
		$rest  = $deal;
		if ( fx_promo_src_shelf( $r[1] ) ) {
			$units = min( $qty, fx_promo_shelf_qty( $id ) );
			$alt   = $r[2] ? fx_promo_price( $line, $r[2], $normal ) : null;
			$rest  = null === $alt ? $normal : $alt;
		}
		$now = (float) $item['data']->get_price(); // po rabacie za komplet / kask + gogle (liczonym od ceny kampanii)
		if ( ! $stack && $now < $deal ) {
			if ( isset( $GLOBALS['fx_kit_saved'] ) && ! empty( $item['fx_kit_units'] ) ) {
				$GLOBALS['fx_kit_saved'] = max( 0, $GLOBALS['fx_kit_saved'] - ( $deal - $now ) * $qty );
			}
			if ( isset( $GLOBALS['fx_hg_saved'] ) && ! empty( $item['fx_hg_units'] ) ) {
				$GLOBALS['fx_hg_saved'] = max( 0, $GLOBALS['fx_hg_saved'] - ( $deal - $now ) * $qty );
			}
			$cart->cart_contents[ $k ]['fx_kit_units'] = 0;
			$cart->cart_contents[ $k ]['fx_hg_units']  = 0;
			$now = $deal;
		}
		$price = $now + ( $rest - $deal ) * ( $qty - $units ) / $qty;
		$item['data']->set_price( round( $price, wc_get_price_decimals() ) );
		$GLOBALS['fx_promo_priced'][ spl_object_id( $item['data'] ) ] = true;
		$cart->cart_contents[ $k ]['fx_promo'] = array( $r[0], $r[1], $units, $qty );
	}
}, 40 );

add_filter( 'woocommerce_get_item_data', function ( $data, $item ) {
	if ( empty( $item['fx_promo'] ) || ! fx_promo_any() ) {
		return $data;
	}
	list( $pct, $src, $units, $qty ) = $item['fx_promo'];
	$s   = fx_promo_settings();
	$txt = '−' . wc_format_localized_decimal( $pct ) . '%';
	$lab = fx_promo_src_old( $src ) ? $s['old_label'] : $s['label'];
	$data[] = array( 'key' => trim( $lab ) ? $lab : 'Promocja', 'value' => $txt );
	return $data;
}, 10, 2 );

/* ---------- Wyprzedaż Powerbike: lista z importera ---------- */

/** Pobranie listy „Wyprzedaż” (warianty i produkty proste sklepu). */
function fx_promo_pb_refresh() {
	if ( ! function_exists( 'fxp_fetch' ) || ! function_exists( 'fxp_resolve' ) ) {
		return 'Brak modułu parametrów z importera.';
	}
	try {
		$items = fxp_fetch( 50, 2000, array( 'status' => 'Wyprzedaż', 'attributes' => 0 ) );
	} catch ( Exception $e ) {
		$old        = get_option( FX_PROMO_PB, array() );
		$old        = is_array( $old ) ? $old : array();
		$old['err'] = $e->getMessage();
		update_option( FX_PROMO_PB, $old, false ); // stara lista zostaje
		return $e->getMessage();
	}
	$un      = array();
	$found   = fxp_resolve( $items, $un, false );
	$ids     = array();
	$parents = array();
	foreach ( array_keys( $found ) as $id ) {
		$ids[ (int) $id ] = 1;
		$pp               = 'product_variation' === get_post_type( $id ) ? (int) wp_get_post_parent_id( $id ) : (int) $id;
		$parents[ $pp ]   = $pp;
	}
	update_option( FX_PROMO_PB, array( 'at' => time(), 'ids' => $ids, 'parents' => array_values( $parents ), 'n' => count( $items ), 'unmatched' => count( $un ), 'err' => '' ), false );
	return '';
}

/* Odświeżanie listy wyprzedaży: codziennie i na start kampanii; cache stron – na start i koniec. */
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'fx_promo_daily' ) ) {
		wp_schedule_event( time() + 600, 'twicedaily', 'fx_promo_daily' );
	}
} );
add_action( 'fx_promo_daily', function () {
	$s = fx_promo_settings();
	if ( ! empty( $s['on'] ) && $s['pct_pb'] > 0 ) {
		fx_promo_pb_refresh();
	}
} );
add_action( 'fx_promo_edge', function () {
	$s = fx_promo_settings();
	if ( ! empty( $s['on'] ) && $s['pct_pb'] > 0 ) {
		fx_promo_pb_refresh();
	}
	do_action( 'litespeed_purge_all' );
	if ( function_exists( 'fx_cache_touch' ) ) {
		fx_cache_touch();
	}
} );
function fx_promo_schedule() {
	wp_clear_scheduled_hook( 'fx_promo_edge' );
	$s = fx_promo_settings();
	foreach ( array( $s['from'], $s['to'] ) as $t ) {
		$ts = fx_promo_ts( $t );
		if ( $ts > time() ) {
			wp_schedule_single_event( $ts + 5, 'fx_promo_edge' );
		}
	}
}

/* =====================================================================
 * Panel: WooCommerce → Przeceny
 * ===================================================================== */
add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Przeceny', 'Przeceny', 'manage_woocommerce', 'fx-promo', 'fx_promo_page' );
}, 61 );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( false !== strpos( (string) $hook, 'fx-promo' ) ) {
		wp_enqueue_script( 'wc-enhanced-select' );
		wp_enqueue_style( 'woocommerce_admin_styles' );
	}
} );

add_action( 'admin_post_fx_promo', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Brak uprawnień.' );
	}
	check_admin_referer( 'fx_promo' );
	$in  = wp_unslash( $_POST ); // phpcs:ignore
	$msg = 'Zapisano. Cache stron wyczyszczony.';
	if ( 'pb' === ( $in['do'] ?? '' ) ) {
		$err = fx_promo_pb_refresh();
		$msg = $err ? 'Wyprzedaż Powerbike: ' . $err : 'Lista wyprzedaży Powerbike odświeżona.';
	} else {
		$dt  = function ( $v ) {
			$v = trim( (string) $v );
			return preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $v ) ? $v : '';
		};
		$num = function ( $v ) {
			return max( 0, min( 90, (float) str_replace( ',', '.', (string) $v ) ) );
		};
		update_option(
			FX_PROMO_OPT,
			array(
				'on'        => empty( $in['on'] ) ? 0 : 1,
				'from'      => $dt( $in['from'] ?? '' ),
				'to'        => $dt( $in['to'] ?? '' ),
				'label'     => sanitize_text_field( $in['label'] ?? '' ),
				'pct_pb'    => $num( $in['pct_pb'] ?? 0 ),
				'pct_shelf' => $num( $in['pct_shelf'] ?? 0 ),
				'pct_rest'  => $num( $in['pct_rest'] ?? 0 ),
				'pct_auner' => $num( $in['pct_auner'] ?? 0 ),
				'ex_ids'    => array_values( array_filter( array_map( 'absint', (array) ( $in['ex_ids'] ?? array() ) ) ) ),
				'ex_cats'   => array_values( array_filter( array_map( 'absint', (array) ( $in['ex_cats'] ?? array() ) ) ) ),
				'stack'     => empty( $in['stack'] ) ? 0 : 1,
				'note'      => empty( $in['note'] ) ? 0 : 1,
				'brands'    => sanitize_text_field( $in['brands'] ?? '' ),
				'rounding'  => in_array( $in['rounding'] ?? '', array( '', 'none', 'int', '99' ), true ) ? $in['rounding'] : '',
				'old_on'      => empty( $in['old_on'] ) ? 0 : 1,
				'old_pct'     => $num( $in['old_pct'] ?? 0 ),
				'old_days'    => max( 30, (int) ( $in['old_days'] ?? 365 ) ),
				'old_scope'   => 'all' === ( $in['old_scope'] ?? '' ) ? 'all' : 'shelf',
				'old_label'   => sanitize_text_field( $in['old_label'] ?? '' ),
				'old_ex_cats' => array_values( array_filter( array_map( 'absint', (array) ( $in['old_ex_cats'] ?? array() ) ) ) ),
			),
			false
		);
		if ( ! empty( $in['on'] ) && (float) ( $in['pct_pb'] ?? 0 ) > 0 ) {
			$err = fx_promo_pb_refresh();
			if ( $err ) {
				$msg .= ' Uwaga – lista wyprzedaży Powerbike: ' . $err;
			}
		}
		fx_promo_schedule();
	}
	if ( function_exists( 'fx_pl_restart' ) ) {
		fx_pl_restart(); // etykiety i filtr „Wielkość promocji” z nowymi % od razu
	}
	do_action( 'litespeed_purge_all' );
	if ( function_exists( 'fx_cache_touch' ) ) {
		fx_cache_touch();
	}
	wp_safe_redirect( add_query_arg( array( 'page' => 'fx-promo', 'msg' => rawurlencode( $msg ) ), admin_url( 'admin.php' ) ) );
	exit;
} );

function fx_promo_page() {
	$s      = fx_promo_settings();
	$active = fx_promo_active();
	$pb     = get_option( FX_PROMO_PB, array() );
	$d      = function_exists( 'fx_ls_data' ) ? fx_ls_data() : array( 'store' => array(), 'at' => 0 );
	$shelf  = 0;
	foreach ( (array) $d['store'] as $q ) {
		$shelf += $q > 0 ? 1 : 0;
	}
	$msg = isset( $_GET['msg'] ) ? sanitize_text_field( wp_unslash( $_GET['msg'] ) ) : ''; // phpcs:ignore
	$fmt = function ( $t ) {
		return $t ? wp_date( 'j.m.Y H:i', (int) $t ) : 'brak';
	};
	?>
	<div class="wrap">
		<h1>Przeceny</h1>
		<p>Kampania rabatowa (np. Black Week) bez zapisu cen w produktach: w podanym czasie ceny w sklepie, w koszyku i w feedach są obniżone, po końcu wracają same. Każdy rozmiar dostaje <strong>największy pasujący rabat</strong>, liczony od ceny regularnej; jeśli produkt ma już głębszą promocję (np. z „Przecen Powerbike”), zostaje ta głębsza.</p>
		<?php if ( $msg ) : ?><div class="notice notice-info"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>
		<?php
		$fx_prog = function_exists( 'fx_pl_progress' ) ? fx_pl_progress() : null;
		if ( $fx_prog ) :
			$fx_due  = wp_next_scheduled( 'fx_pl_begin' );
			$fx_late = ! $fx_prog[1] && $fx_due && $fx_due < time() - 120;
			?>
			<div class="notice notice-warning" id="fx-pl-box" data-nonce="<?php echo esc_attr( wp_create_nonce( 'fx_pl_run' ) ); ?>" data-auto="1">
				<p><strong>Etykiety rabatu w kategoriach i filtr „Wielkość promocji” czekają na przeliczenie</strong> <span id="fx-pl-st"><?php echo $fx_prog[1] ? '– ' . (int) $fx_prog[0] . ' z ' . (int) $fx_prog[1] . ' produktów' : ''; ?></span></p>
				<p><button type="button" class="button button-primary" id="fx-pl-go">Przelicz teraz</button> <span class="description">Przeliczanie rusza samo po wejściu na tę stronę i liczy porcjami – nie zamykaj jej do końca. Kafelki do tego czasu liczą rabat na bieżąco.</span></p>
				<?php if ( $fx_late ) : ?><p class="description">Zadanie w tle nie wystartowało (WP-Cron nie uruchamia zadań) – przeliczanie ruszyło z tej strony.</p><?php endif; ?>
			</div>
			<script>
			(function(){var box=document.getElementById('fx-pl-box');if(!box)return;var b=document.getElementById('fx-pl-go'),st=document.getElementById('fx-pl-st'),run=false;
			function step(){var fd=new FormData();fd.append('action','fx_pl_run');fd.append('nonce',box.dataset.nonce);
			fetch(ajaxurl,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(r){
			if(!r||!r.success){throw new Error((r&&r.data)||'błąd')}var d=r.data;
			if(d.done){st.textContent='– gotowe. Cache stron wyczyszczony.';b.textContent='Gotowe';box.className='notice notice-success';return}
			st.textContent='– '+d.i+' z '+d.n+' produktów…';setTimeout(step,300)}).catch(function(e){st.textContent='– przerwane ('+e.message+'), kliknij ponownie.';b.disabled=false;run=false})}
			function go(){if(run)return;run=true;b.disabled=true;b.textContent='Przeliczam…';step()}
			b.addEventListener('click',go);if(box.dataset.auto==='1'){go()}})();
			</script>
		<?php endif; ?>
		<?php
		$pbs_on = class_exists( 'PBS_Engine' );
		if ( $pbs_on ) :
			global $wpdb;
			$pbs_n   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = %s", '_pbs_discount' ) ); // phpcs:ignore
			$pbs_s   = get_option( 'pbs_settings', array() );
			$pbs_run = (int) get_option( 'pbs_last_run' );
			?>
			<div class="card" style="max-width:900px;margin:12px 0">
				<h2 style="margin-top:0">Stała wyprzedaż – „Przeceny Powerbike”</h2>
				<p>Działa przez cały rok i zapisuje ceny promocyjne w produktach: <strong>−<?php echo esc_html( wc_format_localized_decimal( (float) ( $pbs_s['percent'] ?? 0 ) ) ); ?>%</strong> na pozycje „Wyprzedaż” (<?php echo (int) $pbs_n; ?> rozmiarów / produktów, automat: <?php echo empty( $pbs_s['auto'] ) ? 'wyłączony' : 'co ' . (int) ( $pbs_s['hours'] ?? 6 ) . ' h'; ?>, ostatnio: <?php echo esc_html( $fmt( $pbs_run ) ); ?>). <a href="<?php echo esc_url( admin_url( 'admin.php?page=pb-sale-sync' ) ); ?>">Ustawienia</a></p>
				<p class="description">Kampania poniżej działa na nią „z wierzchu”: w czasie kampanii wygrywa większy rabat, po kampanii zostaje stała wyprzedaż. Nic nie trzeba wyłączać.</p>
			</div>
		<?php endif; ?>
		<div class="notice <?php echo $active ? 'notice-success' : 'notice-warning'; ?> inline"><p><strong><?php echo $active ? 'Kampania TRWA' : 'Kampania nieaktywna'; ?></strong><?php echo $s['to'] ? ' · koniec: ' . esc_html( $fmt( fx_promo_ts( $s['to'] ) ) ) : ''; ?></p></div>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'fx_promo' ); ?><input type="hidden" name="action" value="fx_promo">
			<table class="form-table">
				<tr><th>Włączona</th><td><label><input type="checkbox" name="on" value="1" <?php checked( $s['on'] ); ?>> kampania działa w podanym czasie</label></td></tr>
				<tr><th>Od – do</th><td><input type="datetime-local" name="from" value="<?php echo esc_attr( $s['from'] ); ?>"> – <input type="datetime-local" name="to" value="<?php echo esc_attr( $s['to'] ); ?>"><p class="description">Czas polski. Puste „od” = od razu. Na start i koniec cache stron czyści się sam.</p></td></tr>
				<tr><th>Nazwa</th><td><input type="text" name="label" value="<?php echo esc_attr( $s['label'] ); ?>" class="regular-text"><p class="description">Na karcie produktu i przy pozycji w koszyku.</p></td></tr>
				<tr><th>Wyprzedaż Powerbike</th><td><input type="number" name="pct_pb" value="<?php echo esc_attr( $s['pct_pb'] ); ?>" min="0" max="90" step="0.5" style="width:80px"> %
					<p class="description">Rozmiary ze statusem „Wyprzedaż” w importerze (lista: <?php echo (int) count( (array) ( $pb['ids'] ?? array() ) ); ?> rozmiarów / produktów, odświeżona <?php echo esc_html( $fmt( $pb['at'] ?? 0 ) ); ?><?php echo ! empty( $pb['err'] ) ? ' – <strong>błąd: ' . esc_html( $pb['err'] ) . '</strong>' : ''; ?>). Odświeża się przy zapisie, na start kampanii i 2× dziennie.</p></td></tr>
				<tr><th>Półka (sklep stacjonarny)</th><td><input type="number" name="pct_shelf" value="<?php echo esc_attr( $s['pct_shelf'] ); ?>" min="0" max="90" step="0.5" style="width:80px"> %
					<p class="description">Rozmiary leżące w sklepie (teraz: <?php echo (int) $shelf; ?>, stany z <?php echo esc_html( $fmt( $d['at'] ?? 0 ) ); ?>). W koszyku – tylko tyle sztuk, ile leży na półce.</p></td></tr>
				<tr><th>Pozostałe produkty</th><td><input type="number" name="pct_rest" value="<?php echo esc_attr( $s['pct_rest'] ); ?>" min="0" max="90" step="0.5" style="width:80px"> %<p class="description">Wszystko inne (0 = bez rabatu).</p></td></tr>
				<?php
				$fx_slow_n = 0;
				foreach ( (array) ( $d['slow'] ?? array() ) as $q ) {
					$fx_slow_n += $q > 0 ? 1 : 0;
				}
				?>
				<tr><th>Auner (dłuższy termin)</th><td><input type="number" name="pct_auner" value="<?php echo esc_attr( $s['pct_auner'] ); ?>" min="0" max="90" step="0.5" style="width:80px"> %
					<p class="description">Rozmiary dostępne tylko u Auner – czyli w magazynach z dłuższym terminem w tabeli „Termin wysyłki” (dziś bl_47903), gdy nie ma ich na półce ani u Powerbike (teraz: <?php echo (int) $fx_slow_n; ?>, stany z <?php echo esc_html( $fmt( $d['at'] ?? 0 ) ); ?>). Ta rubryka zastępuje pozostałe progi – także wyprzedaż Powerbike i Starszą kolekcję. <strong>0 = bez rabatu.</strong></p></td></tr>
				<tr><th>Tylko marki</th><td><input type="text" name="brands" value="<?php echo esc_attr( $s['brands'] ); ?>" class="regular-text"><p class="description">Po przecinku, np. „FOX”. Marka z pola marki produktu albo atrybutu „Marka”, a gdy produkt jej nie ma – z nazwy. Puste = wszystkie marki.</p></td></tr>
				<tr><th>Wyklucz produkty</th><td>
					<select class="wc-product-search" multiple style="width:100%;max-width:600px" name="ex_ids[]" data-placeholder="Szukaj produktu…" data-action="woocommerce_json_search_products">
						<?php foreach ( $s['ex_ids'] as $pid ) : $p = wc_get_product( $pid ); if ( $p ) : ?>
							<option value="<?php echo (int) $pid; ?>" selected><?php echo esc_html( wp_strip_all_tags( $p->get_formatted_name() ) ); ?></option>
						<?php endif; endforeach; ?>
					</select><p class="description">Wykluczone produkty nie mają żadnego rabatu kampanii (bony podarunkowe – zawsze).</p></td></tr>
				<tr><th>Wyklucz kategorie</th><td>
					<select class="wc-enhanced-select" multiple style="width:100%;max-width:600px" name="ex_cats[]" data-placeholder="Wybierz kategorie…">
						<?php foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $t ) : ?>
							<option value="<?php echo (int) $t->term_id; ?>" <?php selected( in_array( (int) $t->term_id, $s['ex_cats'], true ) ); ?>><?php echo esc_html( $t->name . ( $t->parent && get_term( $t->parent ) ? ' (' . get_term( $t->parent )->name . ')' : '' ) ); ?></option>
						<?php endforeach; ?>
					</select><p class="description">Z podkategoriami.</p></td></tr>
				<tr><th>Łączenie rabatów</th><td><label><input type="checkbox" name="stack" value="1" <?php checked( $s['stack'] ); ?>> dolicz rabat za komplet i „kask + gogle” do ceny z kampanii</label><p class="description">Odznaczone: klient dostaje korzystniejszy rabat, nie oba. Kupony działają według swoich ustawień (np. „Wyklucz produkty w promocji”).</p></td></tr>
				<tr><th>Zaokrąglenie cen</th><td><select name="rounding">
					<?php foreach ( array( '' => 'jak w „Przecenach Powerbike”', 'none' => 'do grosza (139,30 zł)', 'int' => 'w dół do pełnych złotych (139 zł)', '99' => 'na …,99 (138,99 zł)' ) as $k => $l ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>" <?php selected( (string) $s['rounding'], $k ); ?>><?php echo esc_html( $l ); ?></option>
					<?php endforeach; ?></select></td></tr>
				<tr><th>Karta produktu</th><td><label><input type="checkbox" name="note" value="1" <?php checked( $s['note'] ); ?>> pasek z rabatem (np. „Black Week: do −30%”)</label></td></tr>
			</table>

			<h2 id="fx-old" style="margin-top:28px">Starsza kolekcja – stały rabat</h2>
			<?php
			$fx_old_n = 0;
			if ( fx_promo_old_on() ) {
				global $wpdb;
				$fx_old_n = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish' AND post_date_gmt <= %s", gmdate( 'Y-m-d H:i:s', fx_promo_old_cutoff() ) ) ); // phpcs:ignore
			}
			?>
			<p>Działa cały czas, także poza kampanią: produkty <strong>dodane do sklepu dawniej niż podana liczba dni</strong> dostają rabat od ceny regularnej. Z kampanią i innymi promocjami wygrywa większy rabat; po kampanii zostaje ten. Codziennie dochodzą produkty, które przekroczyły wiek.</p>
			<table class="form-table">
				<tr><th>Włączona</th><td><label><input type="checkbox" name="old_on" value="1" <?php checked( $s['old_on'] ); ?>> rabat dla starszej kolekcji</label><?php echo fx_promo_old_on() ? '<p class="description">Produktów dodanych przed ' . esc_html( wp_date( 'j.m.Y', fx_promo_old_cutoff() ) ) . ': ' . (int) $fx_old_n . ' (przed wykluczeniami i bez sprawdzania półki).</p>' : ''; ?></td></tr>
				<tr><th>Rabat</th><td><input type="number" name="old_pct" value="<?php echo esc_attr( $s['old_pct'] ); ?>" min="0" max="90" step="0.5" style="width:80px"> %</td></tr>
				<tr><th>Wiek produktu</th><td>dodany ponad <input type="number" name="old_days" value="<?php echo esc_attr( $s['old_days'] ); ?>" min="30" step="1" style="width:90px"> dni temu<p class="description">365 = rok. Liczy się data dodania produktu do sklepu (data publikacji).</p></td></tr>
				<tr><th>Zakres</th><td>
					<label><input type="radio" name="old_scope" value="shelf" <?php checked( 'shelf', $s['old_scope'] ); ?>> tylko rozmiary leżące na półce (upłynnianie magazynu; w koszyku rabat na tyle sztuk, ile leży w sklepie)</label><br>
					<label><input type="radio" name="old_scope" value="all" <?php checked( 'all', $s['old_scope'] ); ?>> wszystkie rozmiary, także zamawiane u dostawcy</label></td></tr>
				<tr><th>Wyklucz kategorie</th><td>
					<select class="wc-enhanced-select" multiple style="width:100%;max-width:600px" name="old_ex_cats[]" data-placeholder="Wybierz kategorie…">
						<?php foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $t ) : ?>
							<option value="<?php echo (int) $t->term_id; ?>" <?php selected( in_array( (int) $t->term_id, fx_promo_old_ex_cats(), true ) ); ?>><?php echo esc_html( $t->name . ( $t->parent && get_term( $t->parent ) ? ' (' . get_term( $t->parent )->name . ')' : '' ) ); ?></option>
						<?php endforeach; ?>
					</select><p class="description">Z podkategoriami. Domyślnie ochraniacze (moto i rower). Bony podarunkowe – zawsze bez rabatu.</p></td></tr>
				<tr><th>Nazwa</th><td><input type="text" name="old_label" value="<?php echo esc_attr( $s['old_label'] ); ?>" class="regular-text"><p class="description">Poza kampanią: pasek na karcie produktu i opis pozycji w koszyku.</p></td></tr>
			</table>
			<p><?php submit_button( 'Zapisz', 'primary', 'submit', false ); ?> <button class="button" name="do" value="pb">Odśwież listę wyprzedaży Powerbike</button></p>
		</form>
	</div>
	<?php
}
