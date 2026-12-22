<?php
/*
* Copyright (c) e107 Inc e107.org, Licensed under GNU GPL (http://www.gnu.org/licenses/gpl.txt)
*
* Featurebox shortcode batch class - shortcodes available site-wide. ie. equivalent to multiple .sc files.
*/

if (!defined('e107_INIT')) { exit; }

class edownload_shortcodes extends e_shortcode// must match the plugin's folder name. ie. [PLUGIN_FOLDER]_shortcodes
{	
	public $override = true; // when set to true, existing core/plugin shortcodes matching methods below will be overridden. 
/*
	protected $forumObj;
	protected $viewforum_sc;
*/
//protected $news_sc;
protected $tp;
protected $sql_edown;
protected $pref;

	function __construct(){
		/*
			parent::__construct();
				$this->e107 = e107::getInstance();
		*/
/*			include_once(e_PLUGIN . "forum/forum_class.php");
			$this->forumObj = new e107forum();
*/

//			$this->viewforum_sc = e107::getScBatch('view', 'forum');   // Isto não funciona aqui, estoura....

//      $this->init();
		//    $this->scf = e107::getScBatch('forum');
		$this->tp = e107::getParser();
		//    $this->forumsc = e107::getScBatch('forum',TRUE);
		//    $this->menu['foruminfo'] = e107::getmenu()->isLoaded("foruminfo");
    $this->sql_edown = e107::getDb();
    $this->pref = e107::getPref();

		// O breadcrumb passou para o e_parse do eforum
		  }
		

// ###########################################
// ##### DOWNLOAD PLUGIN OVERRIDE SHORTCODES #####
// ###########################################


function sc_download_view_prev($parms = '')
{
//  $sql = e107::getDb();
//  $tp = e107::getParser();
  $sc = e107::getScBatch('download');
  $dlrow_id = intval($sc->var['download_id']);

  $icon = (deftrue('BOOTSTRAP')) ? $this->tp->toGlyph('fa-chevron-left') : '&lt;&lt;';
  $class = empty($parms['class']) ? 'e-tip page-link' : $parms['class'];

  if ($this->sql_edown->select("download", "*", "download_category='" . intval($sc->var['download_category_id']) . "' AND download_id < {$dlrow_id} AND download_active > 0 && download_visible IN (" . USERCLASS_LIST . ") ORDER BY download_datestamp DESC LIMIT 1"))
  {
    $dlrowrow = $this->sql_edown->fetch();

    $url = e107::url('download', 'item', $dlrowrow);


    return "<a class='" . $class . "' href='" . $url . "' title=\"" . $dlrowrow['download_name'] . "\">" . $icon . " " . LAN_PREVIOUS . "</a>\n";

    //	return "<a href='".e_PLUGIN_ABS."download/download.php?action=view&id=".$dlrowrow['download_id']."'>&lt;&lt; ".LAN_dl_33." [".$dlrowrow['download_name']."]</a>\n";
  }
  else
  {
//    $class .= ' disabled';
    return null;
  }
}

/**
 * {DOWNLOAD_VIEW_NEXT: x=y}
 */
function sc_download_view_next($parms = '')
{
//  $sql = e107::getDb();
//  $tp = e107::getParser();
  $sc = e107::getScBatch('download');
  $dlrow_id = intval($sc->var['download_id']);
  $icon = (deftrue('BOOTSTRAP')) ? $this->tp->toGlyph('fa-chevron-right') : '&gt;&gt;';
  $class = empty($parms['class']) ? 'e-tip page-link' : $parms['class'];

  if ($this->sql_edown->select("download", "*", "download_category='" . intval($sc->var['download_category_id']) . "' AND download_id > {$dlrow_id} AND download_active > 0 && download_visible IN (" . USERCLASS_LIST . ") ORDER BY download_datestamp ASC LIMIT 1"))
  {
    $dlrowrow = $this->sql_edown->fetch();
    extract($dlrowrow);
    $url = e107::url('download', 'item', $dlrowrow);


    return "<a class='" . $class . "' href='" . $url . "' title=\"" . $dlrowrow['download_name'] . "\">" . LAN_NEXT . " " . $icon . "</a>\n";

    //		return "<a href='".e_PLUGIN_ABS."download/download.php?action=view&id=".$dlrowrow['download_id']."'>[".$dlrowrow['download_name']."] ".LAN_dl_34." &gt;&gt;</a>\n";
  }
  else
  {
//    $class .= ' disabled';
    return null;

  }
}

function sc_download_view_image()
{
//  $tp = e107::getParser();
  $sc = e107::getScBatch('download');

  //$url = e107::url('download', 'image', $sc->var);
  //$url =  e_PLUGIN_ABS . "download/request.php?download." . $this->var['download_id'];

  if ($sc->var['download_thumb'])
  {
    $opts = array(
      'legacy' => "{e_FILE}downloadthumbs/",
      'class'  => 'download-image dl_image img-responsive img-fluid'
    );
    $image = $this->tp->toImage($this->var['download_thumb'], $opts);

//    return ($sc->var['download_image'] ? "<a href='" . $url . "'>" . $image . "</a>" : $image);
    return $image;
  }
  elseif ($sc->var['download_image'])
  {
    $opts = array(
      //'legacy' => "{e_FILE}downloadthumbs/",
      'class' => 'download-image dl_image img-responsive img-fluid',
      'w'     => 200
    );
    $image = $this->tp->toImage($sc->var['download_image'], $opts);

//    return "<a href='" . $url . "'>" . $image . "</a>";
    //return "<a href='" . $url . "'>" . LAN_dl_40 . "</a>";
    return $image;
  }
  else
  {
    return LAN_dl_75;
  }
}

function sc_download_back_to_list($parms = null)
{
  $sc = e107::getScBatch('download');
  /*
  echo "<pre>";
  var_dump ($sc->var);
  echo "</pre>";
  */
  $url = e107::url('download', 'category', $sc->var);
  // e_PLUGIN_ABS."download/download.php?action=list&id=".$this->var['download_category']

  $title = "Back to [x]";
  $class = empty($parms['class']) ? 'btn' : $parms['class'];

  return "<a class='" . $class . "' data-bs-original-title='" . e107::getParser()->lanVars($title, array('x' => $sc->var['download_category_name'])) . "' href='" . $url . "'>" . (empty($parms['glyph']) ? null : $this->tp->toGlyph($parms['glyph'])).LAN_BACK . "</a>";
}

function sc_download_back_to_category_list($parms = null)
{
  $sc = e107::getScBatch('download');
  /*
  echo "<pre>";
  var_dump ($sc->parent);
  var_dump ($sc->var);
  echo "</pre>";
  */
  if (!empty($sc->parent))
  {
    $link = e107::url('download', 'category', $sc->parent);
  }
  else
  {
    $link = ($sc->parent['download_category_id']) ? e107::url('download', 'category', $sc->parent) : null;
  }

  return "<a class='btn' href='" . $link . "'>" . (empty($parms['glyph']) ? null : $this->tp->toGlyph($parms['glyph'])).LAN_dl_9 . "</a>";
}

function sc_download_admin_edit()
{
  $icon = (deftrue('BOOTSTRAP')) ? e107::getParser()->toGlyph('fa-edit') : "<img src='" . e_IMAGE_ABS . "generic/edit.png' alt='*' style='padding:0px;border:0px' />";

  $url = e_PLUGIN_ABS . "download/admin_download.php?action=edit&id=" . $this->var['download_id'];

  return (ADMIN && getperms('6')) ? "<div class='d-inline-flex'><div class='spt_mod-bg'>Admin:&nbsp;</div><a class='e-tip btn btn-default spt_mod-btn hidden-print' href='" . $url . "' title='" . LAN_EDIT . "'>" . $icon .LAN_EDIT. "</a></div>" : null;
}


function sc_download_list_link($parms = null)
{
//  $tp = e107::getParser();
$sc = e107::getScBatch('download');
$img = '';

  if (defined('IMAGE_DOWNLOAD'))
  {
    $img = "<img src='" . IMAGE_DOWNLOAD . "' alt='" . LAN_DOWNLOAD . "' title='" . LAN_DOWNLOAD . "' />";
  }

  if (deftrue('BOOTSTRAP'))
  {
    $img = e107::getParser()->toGlyph('fa-download', false);
    //	$img = '<i class="icon-download"></i>';
  }

  return "<a" . $this->tp->toAttributes([
      "class"   => empty($parms['class']) ? 'e-tip' : $parms['class'],
      "title"   => defined("LAN_DOWNLOAD") ? LAN_DOWNLOAD : null,
      "href"    => $sc->var['download_mirror_type'] ?
        e_PLUGIN_ABS . "download/download.php?mirror." . $sc->var['download_id'] :
        $this->tp->parseTemplate("{DOWNLOAD_REQUEST_URL}", true, $sc),
      "onclick" => $this->getAgreeTextAsHtmlEventAttribute(),
    ]) . ">{$img}".(empty($parms['lan']) ? null:"&nbsp;".LAN_DOWNLOAD)."</a>";
}

	/**
	 * Get the download agreement text as an HTML-stripped JSON string
	 *
	 * Configured in Admin-UI at `/e107_plugins/download/admin_download.php?mode=main&action=settings`
	 *
	 * @return string|null JSON string with the contents of the "agree_text" pref reformatted without HTML
	 *                     {@see null} if the "agree_flag" pref is not truthy or if the formatted "agree_text" is empty.
	 */
/*
	private function getAgreeTextAsHtmlAttributeJsonString()
	{
		if (!isset($this->pref['agree_flag']) || !$this->pref['agree_flag']) return null;

		$rawAgreeText = isset($this->pref['agree_text']) ? $this->pref['agree_text'] : "";
//		$tp = e107::getParser();

		if (!$rawAgreeText) return null;

    return $this->tp->toJSON($this->tp->toText($rawAgreeText), true);
	}
*/
  	/**
	 * Wrap the formatted download agreement text into an HTML JavaScript event that calls `confirm()`
	 *
	 * @return string
	 */
	private function getAgreeTextAsHtmlEventAttribute()
	{

		if (!isset($this->pref['agree_flag']) || !$this->pref['agree_flag']) return null;

		$rawAgreeText = $this->pref['agree_text'] ?? "";
//		$tp = e107::getParser();

		if (!$rawAgreeText) return null;

    return "return confirm(".$this->tp->toJSON($this->tp->toText($rawAgreeText), true).");";

//    $maybeJson = $this->getAgreeTextAsHtmlAttributeJsonString();

//		return empty($maybeJson) ? "" : "return confirm($maybeJson);";
	}
// ########## END OF REWRITEN ORIGINAL DOWNLOAD SHORTCODES ##############
// ####################################
// ##### PLUGIN GLOBAL SHORTCODES #####
// ####################################

	function sc_edownload_cat_main_id()
	{
      $sc = e107::getScBatch('download');
//    echo "<hr><hr><hr><hr><hr><hr><hr><hr><hr>»»»»»»»»»»»»»»»»»»»»»»";
//    var_dump($sc->var['download_category_id']);
		return $sc->var['download_category_id'];
	}
}