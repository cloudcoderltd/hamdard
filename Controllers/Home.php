<?php    
	// determine language from cookie (whitelisted) at file scope so other includes can use it
	$site_lang = 'en';
	if (isset($_COOKIE['site_lang'])) {
		$allowed_langs = ['en', 'bn'];
		if (in_array($_COOKIE['site_lang'], $allowed_langs)) {
			$site_lang = $_COOKIE['site_lang'];
		}
	}

	function fetch_Home_Content($url) {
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
					'Accept: application/json',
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

	function fetch_Home_Content_with_retry($url, $maxRetries = 2){
		$attempt = 0;
		while ($attempt <= $maxRetries) {
			$response = fetch_Home_Content($url);
			if ($response !== false) {
				return $response; // success
			}
			$attempt++;
			sleep(1); // small delay before retry (important)
		}
		return false;
	}
	$res = 	fetch_Home_Content_with_retry($API_URL.'/api/page-content/home', 2);
	if ($res === false) {
		header("Location: ./error");
		exit;
	}
	$data = json_decode($res, true);
	// $ci_data = $data["data"]['items'];
    $home_sections =$data["data"]['items'] ? $data["data"]['items'] : [];
    function getSectionValues(array $items, string $section)
    {
        foreach ($items as $item) {
            if ($item['section'] === $section) {
                return $item['values'];
            }
        }
        return [];
    }

    $banners = getSectionValues($home_sections, 'banner');
    $career = getSectionValues($home_sections, 'career');
    $vision = getSectionValues($home_sections, 'vision');
	$founder_message = getSectionValues($home_sections, 'founder');
	$certifications = getSectionValues($home_sections, 'certifications');
	$what_we_offers = getSectionValues($home_sections, 'offer');
	$home_flags = getSectionValues($home_sections, 'flags');
	$home_testimonials = getSectionValues($home_sections, 'testimonial');
	$home_questionAnswer = getSectionValues($home_sections, 'questionAnswer');
	$home_gallery = getSectionValues($home_sections, 'gallery');
	$home_map=  getSectionValues($home_sections, 'map');
	$home_products = $data["data"]['products'] ? $data["data"]['products'] : [];
	$home_blogs = $data["data"]['blogs'] ? $data["data"]['blogs'] : [];
	$gallery = $data["data"]['gallery'] ? $data["data"]['gallery'] : [];

?>