<?php    
	// determine language from cookie (whitelisted) at file scope so other includes can use it
	$site_lang = 'en';
	if (isset($_COOKIE['site_lang'])) {
		$allowed_langs = ['en', 'bn'];
		if (in_array($_COOKIE['site_lang'], $allowed_langs)) {
			$site_lang = $_COOKIE['site_lang'];
		}
	}

	function fetch_Layout($url) {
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

	function fetch_Layout_with_retry($url, $maxRetries = 2){
		$attempt = 0;
		while ($attempt <= $maxRetries) {
			$response = fetch_Layout($url);
			if ($response !== false) {
				return $response; // success
			}
			$attempt++;
			sleep(1); // small delay before retry (important)
		}
		return false;
	}
	$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
	$page_name = pathinfo(basename($path), PATHINFO_FILENAME);
	$page_name = $page_name ?? 'home';
	if ($page_name=="" || $page_name == "hamdard-demo" || $page_name == "index") {
		$page_name="home";
	}
	if (stripos($page_name, 'gallery') === 0) {
		$page_name = 'gallery';
	}
	if ($page_name === 'department-mid') {
		$page_name = 'department';
	}
	switch ($page_name) {
		case 'about':
			$page_fi="aboutus";
			break;
		case 'bod':
			$page_fi="board-of-director";
			break;
		case 'bot':
			$page_fi="board-of-trustees";
			break;
		case 'consultation':
			$page_fi="free-consultation";
			break;
		case 'healthcare-center':
			$page_fi="healthcare";
			break;
		case 'homepage':
			$page_fi="home";
			break;
		case 'humanitarian':
			$page_fi="humanitarian-activities";
			break;
		case 'human-activity':
			$page_fi="humanitarian-activities";
			break;	
		case 'register':
			$page_fi="registration";
			break;
		case 'leader-details':
			$page_fi="our-leader";
			break;
		case 'doctor-details':
			$page_fi="physician-details";
			break;
		default:
			$page_fi=$page_name;
			break;
			
	}
	
	$res = 	fetch_Layout_with_retry($API_URL.'/api/page-content/home/layout?page='.$page_fi, 2);
	if ($res === false) {
		header("Location: ./error");
		exit;
	}
	$data = json_decode($res, true);
	$la_data = $data["data"]['items'];
    $header_data = [];
	$footer_data = [];
	$offer_services = [];
	$footer_flags = [];
	$g_testimonial=[];
	$pageBranding=[];
	$rightBanner=[];
	$questionAnswers=[];
	$banner_data=[];
	if ($page_name=="career") {
		$career_gallery=$data["data"]['gallery'];
	}
	
	foreach ($la_data as $item) {
		switch ($item['section']) {
			case 'header':
				$header_data[] = $item;
				break;
			case 'footer':
				$footer_data[] = $item;
				break;
			case 'offer':
				$offer_services[] = $item;
				break;
			case 'flags':
				$footer_flags[] = $item;
				break;
			case 'testimonial':
				$g_testimonial[] = $item;
				break;
			case 'pageBranding':
				$pageBranding[] = $item;
				break;
			case 'rightBanner':
				$rightBanner[] = $item;
				break;
			case 'questionAnswer':
				$questionAnswers[] = $item;
				break;
			case 'banner':
				$banner_data[] = $item;
				break;
		}
		// if ($item['section'] === 'header') {
		// 	$header_data[] = $item;
		// } elseif ($item['section'] === 'footer') {
		// 	$footer_data[] = $item;
		// } elseif ($item['section'] === 'offer') {
		// 	$offer_services[] = $item;
		// } elseif ($item['section'] === 'flags') {
		// 	$footer_flags[] = $item;
		// } elseif ($item['section'] === 'testimonial') {
		// 	$g_testimonial[] = $item;
		// } elseif ($item['section'] === 'pageBranding') {
		// 	$pageBranding[] = $item;
		// }
	}
?>