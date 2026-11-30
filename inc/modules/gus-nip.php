<?php
/**
 * Dane firmy po NIP w zamówieniu: przycisk „Pobierz dane z GUS” przy polu NIP (moduł faktury).
 *
 * Źródła:
 * 1. GUS – BIR1.1 (baza REGON), klucz: stała FOX_GUS_KEY w wp-config.php albo Dostosuj → Narzędzia sklepu.
 *    Opcja „środowisko testowe GUS” używa publicznego klucza testowego (dane fikcyjne – tylko do sprawdzenia).
 * 2. Zapasowo (brak klucza / GUS nie odpowiada): biała lista VAT Ministerstwa Finansów – tylko czynni płatnicy VAT,
 *    limit 100 zapytań dziennie.
 *
 * Wynik zapamiętany 7 dni na NIP, najwyżej 10 sprawdzeń na 10 minut z jednego adresu. Do GUS / MF idzie tylko NIP.
 *
 * @package foxsklep
 */

defined( 'ABSPATH' ) || exit;

define( 'FX_GUS_PROD', 'https://wyszukiwarkaregon.stat.gov.pl/wsBIR/UslugaBIRzewnPubl.svc' );
define( 'FX_GUS_TEST', 'https://wyszukiwarkaregontest.stat.gov.pl/wsBIR/UslugaBIRzewnPubl.svc' );
define( 'FX_GUS_TEST_KEY', 'abcde12345abcde12345' ); // publiczny klucz środowiska testowego GUS (z dokumentacji)

/** Klucz: wp-config (FOX_GUS_KEY) → panel WooCommerce → Dane firmy (GUS) → dawne pole w Dostosuj. */
function fx_gus_key() {
	if ( defined( 'FOX_GUS_KEY' ) && FOX_GUS_KEY ) {
		return (string) FOX_GUS_KEY;
	}
	$k = trim( (string) get_option( 'fx_gus_key', '' ) );
	return '' !== $k ? $k : ( function_exists( 'fx_tool' ) ? trim( (string) fx_tool( 'gus_key' ) ) : '' );
}

function fx_gus_test_on() {
	return (bool) get_option( 'fx_gus_test', 0 ) || ( function_exists( 'fx_tool' ) && fx_tool( 'gus_test' ) );
}

/** [ adres usługi, klucz ] albo null (brak klucza). */
function fx_gus_conf() {
	if ( fx_gus_test_on() ) {
		return array( FX_GUS_TEST, FX_GUS_TEST_KEY );
	}
	$key = fx_gus_key();
	return '' !== $key ? array( FX_GUS_PROD, $key ) : null;
}

/** Zapytanie SOAP 1.2 do BIR1.1. Zwraca treść wyniku (…Result) albo null. */
function fx_gus_call( $url, $method, $inner, $sid = '' ) {
	$action = 'http://CIS/BIR/PUBL/2014/07/IUslugaBIRzewnPubl/' . $method;
	$body   = '<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:ns="http://CIS/BIR/PUBL/2014/07" xmlns:dat="http://CIS/BIR/PUBL/2014/07/DataContract">'
		. '<soap:Header xmlns:wsa="http://www.w3.org/2005/08/addressing"><wsa:To>' . $url . '</wsa:To><wsa:Action>' . $action . '</wsa:Action></soap:Header>'
		. '<soap:Body><ns:' . $method . '>' . $inner . '</ns:' . $method . '></soap:Body></soap:Envelope>';
	$headers = array( 'Content-Type' => 'application/soap+xml; charset=utf-8; action="' . $action . '"' );
	if ( $sid ) {
		$headers['sid'] = $sid;
	}
	$r = wp_remote_post( $url, array( 'timeout' => 8, 'headers' => $headers, 'body' => $body ) );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) {
		return null;
	}
	// Odpowiedź bywa w kopercie MTOM (multipart) – wynik wyciągamy z tekstu.
	if ( ! preg_match( '#<' . $method . 'Result>(.*?)</' . $method . 'Result>#s', (string) wp_remote_retrieve_body( $r ), $m ) ) {
		return '';
	}
	return html_entity_decode( $m[1], ENT_QUOTES | ENT_XML1, 'UTF-8' );
}

/** Sesja GUS (ważna ok. 60 min – trzymamy 50). */
function fx_gus_sid( $conf, $fresh = false ) {
	$key = 'fx_gus_sid_' . md5( $conf[0] . $conf[1] );
	$sid = $fresh ? '' : (string) get_transient( $key );
	if ( '' === $sid ) {
		$sid = (string) fx_gus_call( $conf[0], 'Zaloguj', '<ns:pKluczUzytkownika>' . esc_html( $conf[1] ) . '</ns:pKluczUzytkownika>' );
		if ( '' !== $sid ) {
			set_transient( $key, $sid, 50 * MINUTE_IN_SECONDS );
		}
	}
	return $sid;
}

/** Wynik DaneSzukajPodmioty (XML jako tekst) → dane firmy albo false (brak) / null (błąd). */
function fx_gus_parse( $xml ) {
	if ( null === $xml ) {
		return null;
	}
	if ( '' === trim( $xml ) || ! preg_match_all( '#<dane>(.*?)</dane>#s', $xml, $all ) ) {
		return false;
	}
	$best = null;
	foreach ( $all[1] as $chunk ) {
		$f = array();
		if ( preg_match_all( '#<(\w+)>(.*?)</\1>#s', $chunk, $mm, PREG_SET_ORDER ) ) {
			foreach ( $mm as $x ) {
				$f[ $x[1] ] = trim( html_entity_decode( $x[2], ENT_QUOTES | ENT_XML1, 'UTF-8' ) );
			}
		}
		if ( ! empty( $f['ErrorCode'] ) || empty( $f['Nazwa'] ) ) {
			continue;
		}
		$active = empty( $f['DataZakonczeniaDzialalnosci'] );
		if ( ! $best || ( $active && ! $best['active'] ) ) {
			$best = array( 'f' => $f, 'active' => $active );
		}
	}
	if ( ! $best ) {
		return false;
	}
	$f    = $best['f'];
	$nr   = trim( ( $f['NrNieruchomosci'] ?? '' ) . ( ! empty( $f['NrLokalu'] ) ? '/' . $f['NrLokalu'] : '' ) );
	$str  = ! empty( $f['Ulica'] ) ? $f['Ulica'] : ( $f['Miejscowosc'] ?? '' ); // wieś bez ulic: „Mokronos Dolny 12”
	$city = ! empty( $f['MiejscowoscPoczty'] ) ? $f['MiejscowoscPoczty'] : ( $f['Miejscowosc'] ?? '' );
	$pc   = preg_replace( '/\D/', '', (string) ( $f['KodPocztowy'] ?? '' ) );
	return array(
		'name'     => $f['Nazwa'],
		'street'   => trim( $str . ' ' . $nr ),
		'postcode' => 5 === strlen( $pc ) ? substr( $pc, 0, 2 ) . '-' . substr( $pc, 2 ) : (string) ( $f['KodPocztowy'] ?? '' ),
		'city'     => $city,
		'src'      => 'GUS',
	);
}

function fx_gus_lookup( $nip ) {
	$conf = fx_gus_conf();
	if ( ! $conf ) {
		return null;
	}
	$q = '<ns:pParametryWyszukiwania><dat:Nip>' . $nip . '</dat:Nip></ns:pParametryWyszukiwania>';
	for ( $try = 0; $try < 2; $try++ ) {
		$sid = fx_gus_sid( $conf, $try > 0 );
		if ( '' === $sid ) {
			return null;
		}
		$res = fx_gus_parse( fx_gus_call( $conf[0], 'DaneSzukajPodmioty', $q, $sid ) );
		if ( false !== $res || $try > 0 ) {
			return $res;
		}
		// Pusty wynik bywa skutkiem wygasłej sesji – jedna próba z nowym logowaniem.
	}
	return null;
}

/** Biała lista VAT (MF): dane czynnego płatnika VAT albo false / null. */
function fx_mf_lookup( $nip ) {
	$r = wp_remote_get( 'https://wl-api.mf.gov.pl/api/search/nip/' . $nip . '?date=' . wp_date( 'Y-m-d' ), array( 'timeout' => 8 ) );
	if ( is_wp_error( $r ) ) {
		return null;
	}
	$code = (int) wp_remote_retrieve_response_code( $r );
	$j    = json_decode( (string) wp_remote_retrieve_body( $r ), true );
	if ( 200 !== $code ) {
		return 400 === $code || 404 === $code ? false : null;
	}
	$s = $j['result']['subject'] ?? null;
	if ( ! $s || empty( $s['name'] ) ) {
		return false;
	}
	$addr = (string) ( $s['workingAddress'] ? $s['workingAddress'] : $s['residenceAddress'] );
	$out  = array( 'name' => $s['name'], 'street' => $addr, 'postcode' => '', 'city' => '', 'src' => 'MF' );
	if ( preg_match( '/^(.*?),\s*(\d{2}-\d{3})\s+(.+)$/u', $addr, $m ) ) {
		$out['street']   = trim( $m[1] );
		$out['postcode'] = $m[2];
		$out['city']     = trim( $m[3] );
	}
	return $out;
}

/** Ładniejszy zapis dużych liter z rejestrów („UL. PROSTA 1” → „ul. Prosta 1”), nazwa firmy bez zmian. */
function fx_gus_pretty( $s ) {
	if ( '' === $s || mb_strtoupper( $s, 'UTF-8' ) !== $s ) {
		return $s;
	}
	$s = mb_convert_case( mb_strtolower( $s, 'UTF-8' ), MB_CASE_TITLE, 'UTF-8' );
	$s = preg_replace_callback( '/\b(Ul|Al|Os|Pl)\.\s/u', function ( $m ) {
		return mb_strtolower( $m[1] ) . '. ';
	}, $s );
	return preg_replace_callback( '/\b[IVX]{1,4}\b/iu', function ( $m ) {
		return strtoupper( $m[0] ); // „Jana Pawła II”
	}, $s );
}

add_action( 'wc_ajax_fx_nip_lookup', function () {
	if ( ! function_exists( 'fx_nip_clean' ) ) {
		wp_send_json_error( array( 'message' => 'Wpisz dane firmy ręcznie.' ) );
	}
	$nip = isset( $_POST['nip'] ) ? fx_nip_clean( sanitize_text_field( wp_unslash( $_POST['nip'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! function_exists( 'fx_nip_valid' ) || ! preg_match( '/^\d{10}$/', $nip ) || ! fx_nip_valid( $nip ) ) {
		wp_send_json_error( array( 'message' => 'Sprawdź numer NIP – powinien mieć 10 cyfr.' ) );
	}
	$ck  = 'fx_nip_' . $nip . ( fx_gus_test_on() ? '_t' : '' );
	$hit = get_transient( $ck );
	if ( is_array( $hit ) ) {
		wp_send_json_success( $hit );
	}
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rk   = 'fx_nip_rl_' . md5( $ip );
	$used = (int) get_transient( $rk );
	if ( $used >= 10 ) {
		wp_send_json_error( array( 'message' => 'Zbyt wiele sprawdzeń – wpisz dane firmy ręcznie albo spróbuj za kilka minut.' ) );
	}
	set_transient( $rk, $used + 1, 10 * MINUTE_IN_SECONDS );
	$res = fx_gus_lookup( $nip );
	if ( ! $res && ! fx_gus_test_on() ) {
		$mf  = fx_mf_lookup( $nip );
		$res = $mf ? $mf : ( false === $res || false === $mf ? false : null );
	}
	if ( null === $res ) {
		wp_send_json_error( array( 'message' => 'Rejestr GUS chwilowo nie odpowiada – wpisz dane firmy ręcznie.' ) );
	}
	if ( false === $res ) {
		wp_send_json_error( array( 'message' => 'Nie znaleźliśmy firmy z tym NIP – wpisz dane ręcznie.' ) );
	}
	$res['street'] = fx_gus_pretty( $res['street'] );
	$res['city']   = fx_gus_pretty( $res['city'] );
	set_transient( $ck, $res, 7 * DAY_IN_SECONDS );
	wp_send_json_success( $res );
} );

/* ---------- Zamówienie: przycisk przy NIP ---------- */
add_action( 'woocommerce_after_checkout_form', function () {
	if ( ! function_exists( 'fx_nip_valid' ) ) {
		return;
	}
	?>
	<script>
	jQuery(function ($) {
		var $in = $('#vat_number_input'), $row = $('#vat_number_input_field');
		if (!$in.length) { return; }
		var url = <?php echo wp_json_encode( WC_AJAX::get_endpoint( 'fx_nip_lookup' ) ); ?>, last = '';
		var $btn = $('<button type="button" class="button fx-gus__btn">Pobierz dane z GUS</button>');
		var $msg = $('<p class="fx-gus__msg" role="status" aria-live="polite"></p>');
		$row.append($btn, $msg);
		function digits() { return ($in.val() || '').replace(/^PL/i, '').replace(/\D/g, ''); }
		function ok(n) {
			if (!/^\d{10}$/.test(n)) { return false; }
			var w = [6, 5, 7, 2, 3, 4, 5, 6, 7], s = 0;
			for (var i = 0; i < 9; i++) { s += +n[i] * w[i]; }
			return s % 11 !== 10 && s % 11 === +n[9];
		}
		function set(id, v) { var $f = $('#' + id); if ($f.length && v) { $f.val(v).trigger('change'); } }
		function run(auto) {
			var n = digits();
			if (!ok(n)) { if (!auto) { $msg.text('Sprawdź numer NIP – powinien mieć 10 cyfr.'); } return; }
			if (auto && n === last) { return; }
			last = n;
			$btn.prop('disabled', true).text('Pobieram…');
			$msg.text('');
			$.post(url, { nip: n }).done(function (r) {
				if (!r || !r.success) { $msg.text((r && r.data && r.data.message) || 'Nie udało się pobrać danych – wpisz je ręcznie.'); return; }
				var d = r.data;
				set('billing_company', d.name);
				set('billing_address_1', d.street);
				set('billing_postcode', d.postcode);
				set('billing_city', d.city);
				if ($('#billing_country').val() !== 'PL') { $('#billing_country').val('PL').trigger('change'); }
				$msg.text('Uzupełniliśmy dane firmy' + (d.src === 'MF' ? ' (wykaz podatników VAT)' : ' z GUS') + ' – sprawdź je przed zamówieniem.');
				$(document.body).trigger('update_checkout');
			}).fail(function () { $msg.text('Nie udało się pobrać danych – wpisz je ręcznie.'); })
				.always(function () { $btn.prop('disabled', false).text('Pobierz dane z GUS'); });
		}
		$btn.on('click', function () { run(false); });
		// Wpisany poprawny NIP, a nazwa firmy jeszcze pusta – pobieramy od razu.
		$in.on('input', function () { if (ok(digits()) && !$.trim($('#billing_company').val() || '')) { run(true); } });
	});
	</script>
	<?php
}, 20 );

/* =====================================================================
 * Panel: WooCommerce → Dane firmy (GUS) – klucz, tryb testowy, sprawdzenie połączenia
 * ===================================================================== */
add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Dane firmy po NIP (GUS)', 'Dane firmy (GUS)', 'manage_woocommerce', 'fx-gus', 'fx_gus_page' );
}, 61 );

add_action( 'admin_post_fx_gus_save', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'fx_gus_save' ) ) {
		wp_die( 'Brak uprawnień.' );
	}
	$key = isset( $_POST['gus_key'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_POST['gus_key'] ) ) : ''; // phpcs:ignore
	if ( '' !== $key ) {
		update_option( 'fx_gus_key', $key, false ); // puste pole = klucz bez zmian
	}
	if ( ! empty( $_POST['gus_del'] ) ) {
		delete_option( 'fx_gus_key' );
	}
	update_option( 'fx_gus_test', empty( $_POST['gus_test'] ) ? 0 : 1, false );
	if ( function_exists( 'set_theme_mod' ) ) {
		set_theme_mod( 'fx_t_gus_test', false ); // tryb testowy tylko z tego panelu
	}
	wp_safe_redirect( admin_url( 'admin.php?page=fx-gus&saved=1' ) );
	exit;
} );

add_action( 'wp_ajax_fx_gus_check', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_ajax_referer( 'fx_gus_check', 'nonce', false ) ) {
		wp_send_json_error( 'Brak uprawnień.' );
	}
	$nip  = isset( $_POST['nip'] ) ? preg_replace( '/\D/', '', (string) wp_unslash( $_POST['nip'] ) ) : ''; // phpcs:ignore
	$conf = fx_gus_conf();
	$out  = array();
	if ( ! $conf ) {
		$out[] = 'GUS: brak klucza.';
	} else {
		$t0    = microtime( true );
		$sid   = fx_gus_sid( $conf, true );
		$out[] = '' !== $sid ? 'GUS: logowanie OK (' . ( fx_gus_test_on() ? 'środowisko testowe' : 'produkcja' ) . ', ' . round( microtime( true ) - $t0, 1 ) . ' s).' : 'GUS: brak połączenia albo zły klucz – serwer sklepu nie zalogował się do GUS.';
		if ( '' !== $sid && preg_match( '/^\d{10}$/', $nip ) ) {
			$r     = fx_gus_lookup( $nip );
			$out[] = $r ? 'GUS – ' . $nip . ': ' . $r['name'] . ', ' . $r['street'] . ', ' . $r['postcode'] . ' ' . $r['city'] : ( false === $r ? 'GUS – ' . $nip . ': nie znaleziono.' : 'GUS – ' . $nip . ': błąd zapytania.' );
		}
	}
	if ( preg_match( '/^\d{10}$/', $nip ) && ! fx_gus_test_on() ) {
		$m     = fx_mf_lookup( $nip );
		$out[] = $m ? 'Wykaz VAT (MF): ' . $m['name'] . ', ' . $m['street'] . ', ' . $m['postcode'] . ' ' . $m['city'] : ( false === $m ? 'Wykaz VAT (MF): nie znaleziono (firma nie jest czynnym płatnikiem VAT).' : 'Wykaz VAT (MF): brak połączenia.' );
	}
	wp_send_json_success( implode( "\n", $out ) );
} );

function fx_gus_page() {
	$has  = '' !== fx_gus_key();
	$cfg  = defined( 'FOX_GUS_KEY' ) && FOX_GUS_KEY;
	$mask = $has ? substr( fx_gus_key(), 0, 4 ) . str_repeat( '•', 8 ) . substr( fx_gus_key(), -3 ) : '';
	?>
	<div class="wrap">
		<h1>Dane firmy po NIP (GUS)</h1>
		<p>W zamówieniu, przy fakturze na firmę, klient wpisuje NIP, a sklep sam uzupełnia nazwę firmy i adres – z GUS (baza REGON), a gdy GUS nie odpowiada, z wykazu podatników VAT.</p>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore ?><div class="notice notice-success"><p>Zapisano.</p></div><?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="fx_gus_save">
			<?php wp_nonce_field( 'fx_gus_save' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="gus_key">Klucz użytkownika GUS</label></th>
					<td>
						<?php if ( $cfg ) : ?>
							<p>Klucz jest ustawiony w pliku wp-config.php (<code><?php echo esc_html( $mask ); ?></code>) – to pole jest pomijane.</p>
						<?php else : ?>
							<input type="password" id="gus_key" name="gus_key" class="regular-text" autocomplete="off" placeholder="<?php echo $has ? esc_attr( 'zapisany: ' . $mask ) : 'wklej klucz z maila od GUS'; ?>">
							<p class="description"><?php echo $has ? 'Klucz jest zapisany. Puste pole = bez zmian.' : 'Klucz z maila „dane dostępowe do środowiska produkcyjnego usługi BIR1”.'; ?></p>
							<?php if ( $has && get_option( 'fx_gus_key' ) ) : ?><label><input type="checkbox" name="gus_del" value="1"> usuń zapisany klucz</label><?php endif; ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row">Tryb testowy</th>
					<td><label><input type="checkbox" name="gus_test" value="1" <?php checked( fx_gus_test_on() ); ?>> środowisko testowe GUS (dane fikcyjne – tylko do sprawdzenia, potem wyłącz)</label></td>
				</tr>
			</table>
			<?php submit_button( 'Zapisz' ); ?>
		</form>

		<h2>Sprawdź połączenie</h2>
		<p><input type="text" id="fx-gus-nip" class="regular-text" placeholder="NIP do sprawdzenia (opcjonalnie)" inputmode="numeric"> <button type="button" class="button" id="fx-gus-go">Sprawdź</button></p>
		<pre id="fx-gus-out" style="background:#fff;border:1px solid #dcdcde;padding:10px;max-width:760px;white-space:pre-wrap" hidden></pre>
		<script>
		(function(){var b=document.getElementById('fx-gus-go'),o=document.getElementById('fx-gus-out');b.addEventListener('click',function(){b.disabled=true;o.hidden=false;o.textContent='Sprawdzam…';
		var f=new FormData();f.append('action','fx_gus_check');f.append('nonce',<?php echo wp_json_encode( wp_create_nonce( 'fx_gus_check' ) ); ?>);f.append('nip',document.getElementById('fx-gus-nip').value);
		fetch(ajaxurl,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(r){o.textContent=r&&r.data?r.data:'Błąd.'}).catch(function(){o.textContent='Błąd połączenia z panelem.'}).then(function(){b.disabled=false})})})();
		</script>
	</div>
	<?php
}
