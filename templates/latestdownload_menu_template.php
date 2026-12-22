<?php
/**
 * Copyright (C) e107 Inc (e107.org), Licensed under GNU GPL (http://www.gnu.org/licenses/gpl.txt)
 * $Id$
 * 
 * News menus templates
 */

if (!defined('e107_INIT'))  exit;

/*
// category menu
$LATESTDOWNLOAD_MENU_TEMPLATE['category']['start']       = '<ul class="list-group news-menu-category">';
$LATESTDOWNLOAD_MENU_TEMPLATE['category']['end']         = '</ul>';
$LATESTDOWNLOAD_MENU_TEMPLATE['category']['item']        = '
	<li class="list-group-item d-flex justify-content-between align-items-center"><a class="e-menu-link newscats{ACTIVE}" href="{NEWS_CATEGORY_URL}">{NEWS_CATEGORY_TITLE}</a><span class="badge bg-primary rounded-pill">{NEWS_CATEGORY_NEWS_COUNT=raw}</span></li>
';





// @deprecated months menu - use news archive instead.
$LATESTDOWNLOAD_MENU_TEMPLATE['months']['start']       = '<ul class="list-group news-menu-months">';
$LATESTDOWNLOAD_MENU_TEMPLATE['months']['end']         = '</ul>';
$LATESTDOWNLOAD_MENU_TEMPLATE['months']['item']        = '
	<li class="list-group-item d-flex justify-content-between align-items-center"><a class="e-menu-link newsmonths{active}" href="{url}">{month}</a> <span class="badge bg-primary rounded-pill">{count}</span></li>
';
*/
// sends value to tablestyle / $options['footer'];
// $LATESTDOWNLOAD_MENU_TEMPLATE['months']['footer']   = '<div class="e-menu-link news-menu-archive" ><a class="btn btn-default btn-secondary btn-sm btn-block" href="{e_PLUGIN}blogcalendar_menu/archive.php">{LAN=BLOGCAL_L2}</a></div>';;

//$LATESTDOWNLOAD_MENU_TEMPLATE['months']['separator']   = '<br />';

$LATESTDOWNLOAD_MENU_WRAPPER['default']['DOWNLOAD_VIEW_LINK'] = "
<a class='e-tip btn' href={---} title='{DOWNLOAD_VIEW_LINK_LAN} {DOWNLOAD_LIST_NAME=nolink}'>
	{GLYPH=download}
</a>
";

// latest menu
$LATESTDOWNLOAD_MENU_TEMPLATE['default']['start']       = '<div class="media-list news-menu-latest">';
$LATESTDOWNLOAD_MENU_TEMPLATE['default']['end']         = '</div>'; // Example: $LATESTDOWNLOAD_MENU_TEMPLATE['latest']['end']  '<br />{currentTotal} from {total}';
$LATESTDOWNLOAD_MENU_TEMPLATE['default']['item']        = '
  <div class="row">
    <div class="col-auto media-body mb-2">
    	{SETIMAGE: w=60&h=60&crop=1}
		{DOWNLOAD_LIST_THUMB}
    </div>
    <div class="ps-0 col" id="breaking-news">
	    <ul class="newsticker">
        	<li class="media-heading m-0">{DOWNLOAD_LIST_NAME}</li>
		</ul>
    </div>
    <div class="newscatitem ps-0 col d-flex align-items-center">
        <small class="news-info mt-1 text-muted muted">{LAN=DOWNLOAD_MENU_001} {DOWNLOAD_LIST_DATESTAMP}</small>
    </div>
    <div class="newscatitem ps-0 col d-flex align-items-center">
        <small class="news-info mt-1 text-muted muted">{DOWNLOAD_VIEW_REQUESTED} {DOWNLOAD_VIEW_REQUESTED_LAN}</small>
    </div>
    <div class="col-auto media-body mb-2">
		{DOWNLOAD_VIEW_LINK:type=href}
    </div>
  </div>
';

/*

// Other News Menu. 
$LATESTDOWNLOAD_MENU_TEMPLATE['other']['caption'] 	= TD_MENU_L1;
$LATESTDOWNLOAD_MENU_TEMPLATE['other']['start']		= "<div id='otherNews' data-interval='false' data-bs-interval='false' class='carousel slide othernews-block'>
												<div class='carousel-inner'>
												{SETIMAGE: w=400&h=200&crop=1}"; // set the {NEWSIMAGE} dimensions. 								
$LATESTDOWNLOAD_MENU_TEMPLATE['other']['item']		= '<div class="carousel-item item {ACTIVE}">
												{NEWSTHUMBNAIL=placeholder}
              									<h3>{NEWSTITLE}</h3>
              									<p>{NEWSSUMMARY}</p>
              									<p class="text-right text-end"><a class="btn btn-sm btn-primary btn-othernews" href="{NEWSURL}">{LAN=READ_MORE} &raquo;</a></p>
            									</div>';									
$LATESTDOWNLOAD_MENU_TEMPLATE['other']['end']			= "</div></div>";








// Other News Menu. 2 

$LATESTDOWNLOAD_MENU_TEMPLATE['other2']['caption'] 	= TD_MENU_L2;
$LATESTDOWNLOAD_MENU_TEMPLATE['other2']['start'] 	= "<ul class='media-list unstyled list-unstyled othernews2-block'>{SETIMAGE: w=100&h=100&crop=1}"; // set the {NEWSIMAGE} dimensions.
$LATESTDOWNLOAD_MENU_TEMPLATE['other2']['item'] 	= "<li class='media d-flex'>
										<span class='media-object pull-left float-left mr-3 me-3'>{NEWSTHUMBNAIL=placeholder}</span> 
										<div class='media-body'><h4>{NEWSTITLELINK}</h4>
										<p class='text-right text-end'><a class='btn btn-sm btn-primary btn-othernews2' href='{NEWSURL}'>{LAN=READ_MORE} &raquo;</a></p>
										</div>
										</li>\n";
										
$LATESTDOWNLOAD_MENU_TEMPLATE['other2']['end'] 	= "</ul>";




// Grid Menu
// Moved to news_grid_template.php


// $LATESTDOWNLOAD_MENU_WRAPPER['grid']['NEWSTITLE'] = "<span style='color:red'>{---}</span>"; // example

*/
/* Carousel Menu */
/*
$LATESTDOWNLOAD_MENU_TEMPLATE['carousel']['start'] = '
										    <div id="news-carousel" class="carousel slide" data-ride="carousel" data-bs-ride="carousel">
										        <div class="row">
										      <!-- Wrapper for slides -->
										      <div id="news-carousel-images" class="col-md-8">
										      <div class="carousel-inner">';


$LATESTDOWNLOAD_MENU_TEMPLATE['carousel']['end'] = '

										      </div><!-- End Carousel Inner -->
											</div>
												<div id="news-carousel-titles" class="col-md-4 ">
													<ul id="news-carousel-nav" class="nav nav-inverse nav-stacked pull-right float-right float-end">{NAV}</ul>
												</div>
											</div><!-- End Carousel -->
											</div>
										 ';


$LATESTDOWNLOAD_MENU_TEMPLATE['carousel']['item'] = '<!-- Start Item -->
											<div class="carousel-item item {ACTIVE}">{SETIMAGE: w=800&h=370&crop=1}
									          {NEWS_IMAGE: class=img-responsive img-fluid}
									           <div class="carousel-caption">
									            <small>{NEWS_DATE=dd MM, yyyy}</small>
									            <h1>{NEWS_TITLE}</h1>

									          </div>
									        </div><!-- End Item -->';



$LATESTDOWNLOAD_MENU_TEMPLATE['carousel']['nav'] = '<li data-target="#news-carousel" data-slide-to="{COUNT}" data-bs-slide-to="{COUNT}" class="{ACTIVE}"><a href="#">{NEWS_SUMMARY}</a></li>';



$LATESTDOWNLOAD_MENU_TEMPLATE['archive']['start']       = '<ul class="list-group news-archive-menu">';
$LATESTDOWNLOAD_MENU_TEMPLATE['archive']['end']         = '</ul>';

$LATESTDOWNLOAD_MENU_TEMPLATE['archive']['year_start']        = "<li class='list-group-item' >
												<a class='e-expandit {EXPANDOPEN}' href='#{YEAR_ID}' style='display:block'>{YEAR_NAME}</a>
												<ul id='{YEAR_ID}' class='news-archive-menu-months' style='display:{YEAR_DISPLAY}'>
												";
$LATESTDOWNLOAD_MENU_TEMPLATE['archive']['year_end']        = '</ul></li>';

$LATESTDOWNLOAD_MENU_TEMPLATE['archive']['month_start']        = "<li>
													 <a class='e-expandit' href='#{MONTH_ID}'>{MONTH_NAME}</a>
													 <ul id='{MONTH_ID}' class='news-archive-menu-items' style='display:none'>
													 ";
$LATESTDOWNLOAD_MENU_TEMPLATE['archive']['month_end']        = '</ul></li>';

$LATESTDOWNLOAD_MENU_TEMPLATE['archive']['item']        = "<li><a href='{ITEM_URL}'>{ITEM_TITLE}</a></li>\n";


*/