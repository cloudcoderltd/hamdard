<?php    
	// determine language from cookie (whitelisted) at file scope so other includes can use it
	$site_lang = 'en';
	if (isset($_COOKIE['site_lang'])) {
		$allowed_langs = ['en', 'bn'];
		if (in_array($_COOKIE['site_lang'], $allowed_langs)) {
			$site_lang = $_COOKIE['site_lang'];
		}
	}

	function fetch_Factory_Page($url) {
		global $site_lang;
		if (function_exists('curl_init')) {
			$ch = curl_init($url);

			curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_TIMEOUT        => 15, // safer
				CURLOPT_CONNECTTIMEOUT => 10,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYPEER => true, // IMPORTANT
				CURLOPT_HTTPHEADER     => [
					'x-lang: ' . $site_lang,
					'Accept: application/json'
				],
			]);

			$resp = curl_exec($ch);

			if ($resp === false) {
				$error = curl_error($ch);
				curl_close($ch);
				error_log('cURL Error: ' . $error);
				return false;
			}

			$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);

			if ($code >= 200 && $code < 300) {
				return $resp;
			}

			error_log("API HTTP Error: {$code}");
			return false;
		}

		// Fallback: file_get_contents
		if (ini_get('allow_url_fopen')) {
			$context = stream_context_create([
				'http' => [
					'method'  => 'GET',
					'timeout' => 15,
					'header'  => "x-lang: $site_lang\r\nAccept: application/json\r\n"
				]
			]);

			$resp = @file_get_contents($url, false, $context);

			if ($resp === false) {
				error_log('file_get_contents failed');
				return false;
			}
			return $resp;
		}
		return false;
	}

	function fetch_Factory_Page_with_retry($url, $maxRetries = 2){
		$attempt = 0;
		while ($attempt <= $maxRetries) {
			$response = fetch_Factory_Page($url);
			if ($response !== false) {
				return $response; // success
			}
			$attempt++;
			sleep(1); // small delay before retry (important)
		}
		return false;
	}

	$res = fetch_Factory_Page_with_retry($API_URL.'/api/page-content?page=factory', 2);
	if ($res === false) {
		header("Location: ./error");
		exit;
	}
	$data = json_decode($res, true);
	$factory_page_data = $data["data"]['items'];
    // $factory_page_data = $ci_data ? $ci_data[0]['values'] : [];
	$factory_gallery = [];
	$factory_overview = [];
	$factory_questionAnswer = [];
	foreach ($factory_page_data as $item) {
		if ($item['section'] === 'gallery') {
			$factory_gallery[] = $item;
		} elseif ($item['section'] === 'overview') {
			$factory_overview[] = $item;
		} elseif ($item['section'] === 'questionAnswer') {
			$factory_questionAnswer[] = $item;
		}
	}
?>