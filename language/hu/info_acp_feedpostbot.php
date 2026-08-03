<?php
/**
 *
 * Feed post bot. An extension for the phpBB Forum Software package.
 * [Hungarian]
 *
 * @copyright (c) 2017, Ger, https://github.com/GerB
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}
$lang = array_merge($lang, array(
	'FPB_ACP_FORUM_ID'					=> 'Feed fórum',
	'FPB_ACP_FORUM_ID_EXPLAIN'			=> 'A fórum, ahova az új feed bejegyzéseket be kell helyezni.',
	'FPB_ACP_SETTINGS_EXPLAIN'			=> 'Az alábbi űrlap segítségével hozzáadhat RSS, ATOM vagy RDF feedeket. Kezdje a feed URL megadásával. Miután bevitte a feedeket, egy táblázat jelenik meg az alábbi paraméterekkel:',
	'FPB_ACP_FEEDPOSTBOT_SETTING_SAVED'	=> 'Feed post bot beállítások mentve',
	'FPB_ACP_FEEDPOSTBOT_TITLE'			=> 'Feed post bot',
    'FPB_ACP_FETCHED_ITEMS'             => array(
		1	=> 'Minden feed feldolgozva; %d új bejegyzés létrehozva',
		2	=> 'Minden feed feldolgozva; %d új bejegyzés létrehozva',
	),
    'FPB_ACP_NO_FETCHED_ITEMS'          => 'Nincs (új) elem feldolgozásra',
	'FPB_ADD_FEED'						=> 'Feed hozzáadása',
	'FPB_APPEND_LINK'					=> 'Link hozzáfűzése',
	'FPB_APPEND_LINK_EXPLAIN'			=> 'Hozzáfűz egy linket a feed elem forrásához',
	'FPB_FILTER'						=> 'Szűrő kulcsszavak',
	'FPB_FILTER_EXPLAIN'				=> 'Válasszon ki egy vagy több kulcsszót, vesszővel elválasztva. Csak azok a elemek lesznek beküldve, amelyek címe vagy leírása legalább egyet tartalmaz ezekből a kulcsszavakból. Hagja üresen az összes elem beküldéséhez.',
    'FPB_CRON_FREQUENCY'				=> 'Automatikus feed feldolgozás intervalluma (másodpercben). 0 az automatikus feldolgozás letiltásához.',
	'FPB_CURDATE'						=> 'Helyi dátum/idő',
	'FPB_CURDATE_EXPLAIN'				=> 'Jelölje be a feed lekérés időpontját a bejegyzés időpontjaként. Jelölje ki a feed PubDate használatához.',
	'FPB_FETCH_ALL_FEEDS'				=> 'Minden feed kézi feldolgozása',
	'FPB_FEED_TYPE'						=> 'Feed típus',
	'FPB_FEED_TYPE_EXPLAIN'				=> 'A feedek ATOM, RDF vagy RSS típusú lehetnek. Egy feed első megadása esetén a típus automatikusan felismerésre kerül. Ha a feed nem ad vissza elemeket a beküldéshez, próbálja meg a típus változtatását.',
	'FPB_FEED_URL'						=> 'Feed URL',
	'FPB_FEED_URL_EXPLAIN'				=> 'A feed valós URL címe, pl. <code>https://www.phpbb.com/feeds/rss/</code>. Minden feed URL-nek egyedinek kell lennie.',
	'FPB_FEED_URL_INVALID'				=> 'Érvénytelen feed URL. Ez az eredménye lehet a feed lista duplikált bejegyzésének, vagy egyszerűen egy URL-nak, amely nem felel meg a specifikációnak.',
    'FPB_FEEDS'                         => 'Feedek',
    'FPB_LOCKED_EXPLAIN'                => 'A feed feldolgozás elindult, de nem fejeződött be, ezért nem indulhat újra. Ha ez a hiba megmarad, a gombra kattintva szabadíthatja fel a folyamatot.',
	'FPB_LOG_FEED_ERROR'				=> 'XML hiba a feed forrásban<br />» %s',
	'FPB_LOG_FEED_FETCHED'				=> 'Feed feldolgozva<br />» %s',
	'FPB_LOG_FEED_TIMEOUT'				=> 'Feed timeout elért<br />» %s',
	'FPB_PREFIX'						=> 'Téma előtag',
	'FPB_PREFIX_EXPLAIN'				=> 'Választhat egy előtagot a téma címéhez, pl. „[phpBB RSS]”. Hagja üresen az előtag nélküli változathoz.',
	'FPB_NO_FEEDS'						=> 'Még nincsenek feedek megadva.',
	'FPB_READ_MORE'						=> 'Olvass tovább',
	'FPB_REQUIRE_SIMPLEXML'				=> 'A PHP <a href="http://php.net/manual/en/book.simplexml.php">SimpleXML kiterjesztés</a> nem érhető el a szerveren. A kiterjesztésnek szüksége van ehhez a feedek olvasásához, ezért nem telepíthető.',
	'FPB_REQUIRE_URL_FOPEN'				=> 'A PHP INI beállítás <a href="http://php.net/manual/en/filesystem.configuration.php">allow_url_fopen</a> letiltva van a szerveren. A kiterjesztésnek szüksége van ehhez a feedek olvasásához, ezért nem telepíthető.',
	'FPB_SOURCE'						=> 'Forrás:',
	'FPB_TEXTLIMIT'						=> 'Szöveghatár',
	'FPB_TEXTLIMIT_EXPLAIN'				=> 'A feed szövege korlátozva lesz a megadott számú karakterre a összefoglaló részhez. Figyelem: ez az érték a nyers feed szövegre vonatkozik és a szavak intactan maradnak. Az esetleges megszakadt HTML a feedből az BBcode konverzió előtt javításra kerül. Állítsa 0-ra a szöveghatár letiltásához.',
	'FPB_TIMEOUT'						=> 'Időkorlát',
	'FPB_TIMEOUT_EXPLAIN'				=> 'Időkorlát a feed URL lekéréséhez. Ha ez az idő lejár a válasz beérkezése előtt, a kérés megszakításra kerül.',
    'FPB_TYPE_ATOM'						=> 'ATOM',
	'FPB_TYPE_RDF'						=> 'RDF',
	'FPB_TYPE_RSS'						=> 'RSS',
	'FPB_USER_ID'						=> 'Feed felhasználói azonosító',
	'FPB_USER_ID_EXPLAIN'				=> 'A felhasználói azonosító, aki nevére a új bejegyzések létre lesznek hozva.',
));