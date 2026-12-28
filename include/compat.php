<?php
/**
 * Fonctions supprimées de PHP depuis la version 5, nécessaires au fonctionnement
 * du site sur PHP 8. Le code d'origine continue de les appeler sans modification.
 */

error_reporting(E_ERROR | E_PARSE);

/* ---- Extension mysql (supprimée en PHP 7) ---- */

if(!function_exists('mysql_connect')) {

	define('MYSQL_ASSOC',MYSQLI_ASSOC);
	define('MYSQL_NUM',MYSQLI_NUM);
	define('MYSQL_BOTH',MYSQLI_BOTH);

	mysqli_report(MYSQLI_REPORT_OFF);

	// Dernière connexion ouverte, utilisée quand aucune n'est précisée
	function _mysql_link($link=null) {
		static $last=null;
		if($link) $last=$link;
		return $last;
	}

	function mysql_connect($host='',$user='',$pass='') {
		static $links=array();
		$key=$host.'|'.$user.'|'.$pass;
		if(isset($links[$key])) return _mysql_link($links[$key]);
		$link=@mysqli_connect($host,$user,$pass);
		if(!$link) return false;
		// Les requêtes du site datent d'avant le mode strict de MySQL
		mysqli_query($link,"SET SESSION sql_mode=''");
		$links[$key]=$link;
		return _mysql_link($link);
	}

	function mysql_select_db($base,$link=null) { return mysqli_select_db($link?$link:_mysql_link(),$base); }

	function mysql_query($query,$link=null) {
		$link=$link?$link:_mysql_link();
		return $link && $query!=""?mysqli_query($link,$query):false;
	}

	function mysql_error($link=null) {
		$link=$link?$link:_mysql_link();
		return $link?mysqli_error($link):(string)mysqli_connect_error();
	}

	// La connexion est réutilisée par les requêtes suivantes et fermée par PHP en fin de script
	function mysql_close($link=null) { return true; }

	function mysql_fetch_array($req,$mode=MYSQL_BOTH) { $r=($req instanceof mysqli_result)?mysqli_fetch_array($req,$mode):null; return $r===null?false:$r; }
	function mysql_fetch_assoc($req) { return mysql_fetch_array($req,MYSQL_ASSOC); }
	function mysql_fetch_row($req) { return mysql_fetch_array($req,MYSQL_NUM); }
	function mysql_num_rows($req) { return ($req instanceof mysqli_result)?mysqli_num_rows($req):false; }
	function mysql_insert_id($link=null) { return mysqli_insert_id($link?$link:_mysql_link()); }
	function mysql_affected_rows($link=null) { return mysqli_affected_rows($link?$link:_mysql_link()); }
	function mysql_get_server_info($link=null) { return mysqli_get_server_info($link?$link:_mysql_link()); }
}

/* ---- Expressions régulières POSIX (supprimées en PHP 7) ---- */

if(!function_exists('ereg')) {

	function _ereg_pattern($pattern,$options='') {
		// Entre crochets, l'antislash est un caractère normal en POSIX
		$pattern=preg_replace_callback('/\\\\.|\[\^?\]?(?:\[:\w+:\]|[^\]])*\]/s',function($m) {
			return $m[0][0]=='['?str_replace('\\','\\\\',$m[0]):$m[0];
		},$pattern);
		return "\x01".$pattern."\x01".'sD'.$options;
	}

	function ereg($pattern,$string,&$regs=null,$options='') {
		if(!preg_match(_ereg_pattern($pattern,$options),(string)$string,$m)) return false;
		if(func_num_args()>2) $regs=$m;
		return strlen($m[0])?strlen($m[0]):1;
	}

	function eregi($pattern,$string,&$regs=null) { return ereg($pattern,$string,$regs,'i'); }

	function ereg_replace($pattern,$replace,$string,$options='') {
		return preg_replace(_ereg_pattern($pattern,$options),str_replace('$','\\$',$replace),(string)$string);
	}

	function eregi_replace($pattern,$replace,$string) { return ereg_replace($pattern,$replace,$string,'i'); }
}

/* ---- each (supprimée en PHP 8) ---- */

if(!function_exists('each')) {
	function each(&$array) {
		$key=key($array);
		if($key===null) return false;
		$value=current($array);
		next($array);
		return array(1=>$value,'value'=>$value,0=>$key,'key'=>$key);
	}
}
?>
