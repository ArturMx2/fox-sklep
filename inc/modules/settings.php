<?php
/**
 * Ustawienia narzędzi sklepu: Wygląd → Dostosuj → FOX.SKLEP.PL → Narzędzia sklepu.
 *
 * @package foxsklep
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wartości domyślne narzędzi.
 */
function fx_tool_defaults() {
	return array(
		'badge_new_days'   => 30,
		'badge_sale_pct'   => true,
		'badge_sale_min'   => 5,
		'badge_sale_tpl'   => '{rabat}',
		'badge_bw_on'      => true,
		'badge_bw_all'     => true,
		'badge_bw'         => 'BLACK WEEK {rabat}',
		'omni_on'          => true,
		'omni_loop'        => true,
		'omni_pct'         => true,
		'omni_strike'      => true,
		'omni_text'        => 'Najniższa cena z 30 dni przed obniżką:',
		'badge_low_stock'  => 2,
		'filter_size_attr'  => '',
		'filter_color_attr' => '',
		'kit_discount'     => 5,
		'bc_main'          => 'off-road, rowerowy, fox, czesci-i-akcesoria, mycie-i-pielegnacja, rowery',
		'bc_weak'          => 'prezenty, pomysl-na-prezent, wyprzedaz, nowosci-fox',
		'hg_pct'           => 20,
		'free_ship'        => 300,
		'ship_cta'         => true,
		'ship_hide_paid'   => true,
		'ship_keep_paid'   => 'pobranie',
		'cod_max'          => 300,
		'voucher_ids'      => '25473',
		'no_locker'        => '',
		'gus_key'          => '',
		'gus_test'         => false,
		'ship_cutoff'      => 15,
		'per_page'         => 12,
		'size_names'       => "OS = Uniwersalny\nYOS = Junior",
		'dla_unisex_words' => 'ochraniacz, zbroja, buzer, protektor, nakolannik, nalokietnik, kolnierz, neck brace, stabilizator, orteza, oslon, kamizelka ochronna, roost, guard',
		'dla_unisex_in'    => true,
		'filter_order'     => 'size,sale,wysylka24,wsklepie,przedsprzedaz,gender,color,params',
		'filter_open'      => '',
		'stock_alerts'     => true,
		'stock_alert_text' => 'Zapisując się, zgadzasz się na jednorazową wiadomość e-mail o dostępności produktu.',
	);
}

function fx_tool( $key ) {
	$d = fx_tool_defaults();
	return get_theme_mod( 'fx_t_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

add_action( 'customize_register', function ( $wp ) {
	$d = fx_tool_defaults();
	$wp->add_section(
		'fx_tools',
		array(
			'title' => 'Narzędzia sklepu',
			'panel' => 'fx_panel',
		)
	);
	$fields = array(
		'badge_new_days'   => array( 'number', 'Etykieta „Nowość” – przez ile dni od dodania produktu (0 = wyłączona)', 'absint' ),
		'badge_sale_pct'   => array( 'checkbox', 'Etykieta promocji z procentem rabatu (np. −20%)', 'fx_sanitize_bool' ),
		'badge_sale_min'   => array( 'number', 'Etykieta promocji – minimalny rabat w % (liczony od najniższej ceny z 30 dni); niżej bez etykiety', 'absint' ),
		'badge_sale_tpl'   => array( 'text', 'Etykieta zwykłej promocji ({rabat} = „−20%” albo „DO −30%”, {pct} = liczba)', 'sanitize_text_field' ),
		'badge_bw_on'      => array( 'checkbox', 'Etykiety kampanii z modułu Przeceny (tylko w trakcie kampanii)', 'fx_sanitize_bool' ),
		'badge_bw_all'     => array( 'checkbox', 'Etykieta kampanii na wszystkich przecenionych produktach (także spoza zakresu kampanii, np. wykluczonych)', 'fx_sanitize_bool' ),
		'badge_bw'         => array( 'text', 'Etykieta kampanii', 'sanitize_text_field' ),
		'omni_on'          => array( 'checkbox', 'Omnibus: pokazuj najniższą cenę z 30 dni przed obniżką (karta produktu)', 'fx_sanitize_bool' ),
		'omni_loop'        => array( 'checkbox', 'Omnibus: także na kafelkach w kategoriach i wyszukiwarce', 'fx_sanitize_bool' ),
		'omni_pct'         => array( 'checkbox', 'Omnibus: procent obniżki (etykieta −X%, „Kupujesz taniej o…”) liczony od najniższej ceny z 30 dni, a nie od ceny regularnej', 'fx_sanitize_bool' ),
		'omni_strike'      => array( 'checkbox', 'Omnibus: przekreślona cena = najniższa cena z 30 dni (zamiast regularnej)', 'fx_sanitize_bool' ),
		'omni_text'        => array( 'text', 'Omnibus: tekst przed ceną', 'sanitize_text_field' ),
		'badge_low_stock'  => array( 'number', 'Etykieta „Ostatnie sztuki”, gdy na stanie jest najwyżej tyle sztuk (0 = wyłączona)', 'absint' ),
		'size_names'       => array( 'textarea', 'Nazwy rozmiarów w sklepie (jedna linia: „OS = Uniwersalny”). Zmienia tylko wyświetlanie – w produktach i zamówieniach zostaje oryginał.', 'sanitize_textarea_field' ),
		'dla_unisex_words' => array( 'text', 'Filtr „Dla kogo”: ochraniacze i inne produkty Unisex – początki słów z nazwy lub kategorii, po przecinku (bez polskich znaków też działa). Damskie / Junior / Kids z nazwy mają pierwszeństwo; reszta bez oznaczenia = Męskie. Zmiana przelicza produkty w tle.', 'sanitize_text_field' ),
		'dla_unisex_in'    => array( 'checkbox', 'Filtr „Dla kogo”: wybór „Męskie” lub „Damskie” pokazuje też produkty Unisex (ochraniacze)', 'fx_sanitize_bool' ),
		'per_page'         => array( 'number', 'Kategorie: produktów na stronę (12 = jak w obecnym sklepie, te same strony /page/2/; 0 = wiersze × kolumny z ustawień WooCommerce)', 'absint' ),
		'free_ship'        => array( 'number', 'Koszyk: próg darmowej dostawy w zł (pasek „Brakuje Ci … do darmowej dostawy”; 0 = ukryty)', 'absint' ),
		'hg_pct'           => array( 'number', 'Kask + gogle: rabat na gogle w %, gdy w koszyku jest kask (jedne gogle na każdy kask; 0 = wyłączone)', 'absint' ),
		'kit_discount'     => array( 'number', 'Rabat za komplet w % – domyślny (gdy w koszyku są wszystkie części; 0 = bez rabatu). Każdy komplet może mieć własny: edycja produktu → „Komplet (zestaw)” → „Rabat za ten komplet”.', 'absint' ),
		'bc_main'          => array( 'text', 'Okruszki na karcie produktu: działy główne w kolejności ważności (adresy kategorii, po przecinku). Produkt w kilku działach trafia do tego, w którym ma więcej kategorii; przy remisie – wcześniejszy z listy.', 'sanitize_text_field' ),
		'bc_weak'          => array( 'text', 'Okruszki: kategorie pomocnicze, których nie pokazujemy jako ścieżki produktu (adresy, po przecinku; także ich podkategorie). Produkt nadal jest w nich widoczny.', 'sanitize_text_field' ),
		'ship_cta'         => array( 'checkbox', 'Karta produktu: komunikat o wysyłce z licznikiem (gdy działa „Termin wysyłki FOX” w Ustawieniach, liczą się tamte ustawienia)', 'fx_sanitize_bool' ),
		'ship_hide_paid'   => array( 'checkbox', 'Dostawa: gdy klient ma darmową dostawę, ukryj płatne metody (np. „Kurier InPost: 18,45 zł”)', 'fx_sanitize_bool' ),
		'ship_keep_paid'   => array( 'text', 'Dostawa: płatne metody, które zostają mimo darmowej dostawy – słowa z nazwy, po przecinku (np. pobranie)', 'sanitize_text_field' ),
		'cod_max'          => array( 'number', 'Pobranie: maksymalna wartość zamówienia w zł (powyżej znika „Kurier pobranie” i płatność przy odbiorze; 0 = bez limitu)', 'absint' ),
		'voucher_ids'      => array( 'text', 'Bony podarunkowe – ID produktów po przecinku. „E-Bon na email” pokazuje się tylko, gdy w koszyku są wyłącznie bony.', 'sanitize_text_field' ),
		'no_locker'        => array( 'textarea', 'Bez Paczkomatu – frazy w nazwie produktu (jedna w linii). Produkt z taką frazą w nazwie: w koszyku znika Paczkomat, zostaje kurier i odbiór osobisty. Puste = wyłączone. Uwaga na za krótkie frazy („kask” zablokuje wszystkie kaski).', 'sanitize_textarea_field' ),
		'gus_key'          => array( 'text', 'Dane firmy po NIP – klucz GUS (BIR1). Pewniej: stała FOX_GUS_KEY w wp-config.php (wtedy to pole jest pomijane). Puste = tylko wykaz podatników VAT (MF).', 'sanitize_text_field' ),
		'gus_test'         => array( 'checkbox', 'Dane firmy po NIP – środowisko testowe GUS (dane fikcyjne, tylko do sprawdzenia działania)', 'fx_sanitize_bool' ),
		'ship_cutoff'      => array( 'number', 'Godzina graniczna wysyłki tego samego dnia (używana, gdy nie ma ustawień „Termin wysyłki FOX”)', 'absint' ),
		'stock_alerts'     => array( 'checkbox', 'Formularz „Powiadom mnie o dostępności” przy niedostępnych rozmiarach', 'fx_sanitize_bool' ),
		'stock_alert_text' => array( 'textarea', 'Informacja pod formularzem powiadomienia (RODO)', 'sanitize_textarea_field' ),
	);
	// Atrybuty do filtrów: lista z WooCommerce.
	$attrs = array( '' => 'Wykryj automatycznie po nazwie' );
	if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
		foreach ( wc_get_attribute_taxonomies() as $a ) {
			$attrs[ $a->attribute_name ] = $a->attribute_label;
		}
	}
	foreach ( array( 'filter_size_attr' => 'Filtr „Rozmiar” – atrybut', 'filter_color_attr' => 'Filtr „Kolor” – atrybut' ) as $key => $label ) {
		$wp->add_setting( 'fx_t_' . $key, array( 'default' => '', 'sanitize_callback' => 'sanitize_title' ) );
		$wp->add_control( 'fx_t_' . $key, array( 'section' => 'fx_tools', 'label' => $label, 'type' => 'select', 'choices' => $attrs ) );
	}

	foreach ( $fields as $key => $f ) {
		$wp->add_setting(
			'fx_t_' . $key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => $f[2],
			)
		);
		$wp->add_control(
			'fx_t_' . $key,
			array(
				'section' => 'fx_tools',
				'label'   => $f[1],
				'type'    => $f[0],
			)
		);
	}
}, 20 );
