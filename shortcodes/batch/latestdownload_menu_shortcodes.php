<?php
/*
 * Copyright e107 Inc e107.org, Licensed under GNU GPL (http://www.gnu.org/licenses/gpl.txt)
 *
 * Forum plugin - view shortcodess
 *
*/
if (!defined('e107_INIT')) { exit; }

/////e107::plugLan('forum', 'front', true);
//var_dump ("34234234234242342342");
include_once (e_PLUGIN."download/download_shortcodes.php");
class plugin_edownload_latestdownload_menu_shortcodes extends download_shortcodes
{
	function sc_download_requested_datestamp()
	{
		return e107::getParser()->toDate($this->var['ultimo_datestamp'], "short");
	}

}

