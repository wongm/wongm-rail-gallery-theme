<?php
/**
 * Merge multiple RSS feeds to one and display them on a web page
 *
 * https://geekylifestyle.com/best-way-merge-multiple-rss-feeds-with-php
 *
 * @package geekylifestyle
 */

$feed = array();
$nodeText = function( $node, $tag, $ns = null ) {
  $found = $ns ? $node->getElementsByTagNameNS( $ns, $tag ) : $node->getElementsByTagName( $tag );
  return $found->length ? $found->item( 0 )->nodeValue : '';
};
$urlarray = array(
  array( 'name' => 'From my blog',          'url' => 'https://wongm.com/category/trains,trams/feed/' ),
  array( 'name' => 'Tales from Europe',     'url' => 'https://www.eurogunzel.com/category/trains,trams/feed/' ),
  array( 'name' => 'Tales from Hong Kong',  'url' => 'https://www.checkerboardhill.com/category/transport/feed/' ),
);

foreach ( $urlarray as $url ) {
  // fresh document per feed, and skip any feed that failed to load
  $rss = new DOMDocument();
  if ( ! $rss->load( $url['url'] ) ) {
    continue;
  }

  foreach ( $rss->getElementsByTagName( 'item' ) as $node ) {
	if ( $node->getElementsByTagName( 'title' )->length == 0 ) {
	  continue;
	}

	array_push( $feed, array(
	  'site'  => $url['name'],
	  'title' => $nodeText( $node, 'title' ),
	  'description'  => $nodeText( $node, 'description' ),
	  'link'  => $nodeText( $node, 'link' ),
	  'pubDate'  => $nodeText( $node, 'pubDate' ),
	  'guid'  => $nodeText( $node, 'guid' ),
	  'content'  => $nodeText( $node, 'encoded', 'http://purl.org/rss/1.0/modules/content/' ),
	) );
  }
}

usort( $feed, function( $a, $b ) {
  return strtotime( $b['pubDate'] ) - strtotime( $a['pubDate'] );
});

header('Content-Type: text/xml');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0"
	xmlns:content="http://purl.org/rss/1.0/modules/content/"
	xmlns:wfw="http://wellformedweb.org/CommentAPI/"
	xmlns:dc="http://purl.org/dc/elements/1.1/"
	xmlns:atom="http://www.w3.org/2005/Atom"
	xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
	xmlns:slash="http://purl.org/rss/1.0/modules/slash/"
	xmlns:georss="http://www.georss.org/georss"
	xmlns:geo="http://www.w3.org/2003/01/geo/wgs84_pos#"
	>
	<channel>
		<title>Transport related blog posts by Marcus Wong</title>
		<atom:link href="https://railgallery.wongm.com/page/rss-transport-blogs" rel="self" type="application/rss+xml" />
		<description>Transport related blog posts by Marcus Wong</description>
		<lastBuildDate><?php echo date('r', time()); ?></lastBuildDate>
		<language>en-AU</language>
		<sy:updatePeriod>hourly</sy:updatePeriod>
		<sy:updateFrequency>1</sy:updateFrequency>
		<generator>ZenPhoto RSS Merger</generator>
<?php

$limit = 30;
for ( $x = 0; $x < min( $limit, count( $feed ) ); $x++ ) {
    $site = $feed[ $x ]['site'];
    $title = str_replace( ' & ', ' & ', $feed[ $x ]['title'] );
    $link = $feed[ $x ]['link'];
    $description = $feed[ $x ]['description'];
    $pubDate = $feed[ $x ]['pubDate'];
    $guid = $feed[ $x ]['guid'];
    $content = $feed[ $x ]['content'];
?>
<item>
    <title><?php echo $site; ?>: <?php echo $title; ?></title>
    <link><?php echo $link; ?></link>
    <description><![CDATA[<?php echo $description; ?>]]></description>
    <content:encoded><![CDATA[<?php echo $content; ?>]]></content:encoded>
    <guid isPermaLink="false"><?php echo $guid; ?></guid>
    <pubDate><?php echo $pubDate; ?></pubDate>
</item>
<?php
}
?>
</channel>
</rss>