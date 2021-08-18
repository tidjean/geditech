<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

$_content .= '
<div class="page">
    <h1>Plan du site '.HOST_NAME.'</h1>
    <p>
        Cette page vous présente le plan du site. Vous pouvez y trouver toutes les pages indispensables pour bien naviguer sur le site.
        <br />
        Vous avez trouvé une erreur, un lien manquant ou un lien mort ? Merci de bien vouloir nous prévenir directement par le <a href="contact.html" title="formulaire de contact">formulaire de contact</a>.
    </p>

    <img src="images/plan-du-site.gif" alt="plan" style="float:right;border:none" />
';


if (!file_exists(CMS_ASSETS.'sitemap.xml')) {
    $_content .= 'Indéxation du site en cours.';
    return;
}

// read xml
$xml = simplexml_load_file(CMS_ASSETS.'sitemap.xml');

// backup
$_file['_filename'] = $_file['filename'];

// show list
$_content .= '<ul class="sitemap">';
foreach ($xml->children() as $child) {
    $_href = parse_url($child->loc, PHP_URL_PATH);

    $_file['filename'] = pathinfo($_href, PATHINFO_FILENAME);

    if ($_file['filename'] == $_file['_filename']) {
        continue;
    }

    if (strpos($_file['filename'], 'temoignages-rachat-credit-') !== false) {
        continue;
    }

    include (CMS_PAGES.'_metatags.inc');

    $_content .= sprintf('<li><span>&nbsp;</span><a href="%s">%s</a><em>%s</em></li>', $child->loc, $html['meta_title'], $html['meta_description']);

    unset($_href);
}
unset($xml, $child);
$_content .= '</ul>';

// restore
$_file['filename'] = $_file['_filename'];
include (CMS_PAGES.'_metatags.inc');


$_content .= '</div><br /><hr />';
