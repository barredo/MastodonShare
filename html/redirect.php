<?php
/**
 * After the instance is known (either from cookie or GET parameter) this script builds 
 * the final share URL and redirects the user to their Mastodon instance.
 */
$url = URL;

if($_SESSION['instance']) {
  $url   = 'https://'.$_SESSION['instance'];
  $share = '';

  if(!empty($_SESSION['text']) && !empty($_SESSION['url'])) {
    $share = trim($_SESSION['text'])."\n\n".trim($_SESSION['url']);
  } elseif(empty($_SESSION['text']) && !empty($_SESSION['url'])) {
    $share = trim($_SESSION['url']);
  } elseif(!empty($_SESSION['text']) && empty($_SESSION['url'])) {
    $share = trim($_SESSION['text']);
  } elseif(!empty($_GET['text']) && !empty($_GET['url'])) {
    $share = trim($_GET['text'])."\n\n".trim($_GET['url']);
  } elseif(empty($_GET['text']) && !empty($_GET['url'])) {
    $share = trim($_GET['url']);
  } elseif(!empty($_GET['text']) && empty($_GET['url'])) {
    $share = trim($_GET['text']);
  }

  if(!empty($_SESSION['note'])) {
    $share .= "\n\n".trim($_SESSION['note']);
  } elseif(!empty($_GET['note'])) {
    $share .= "\n\n".trim($_GET['note']);
  }

  if(!empty($share)) {
    $url = $url.'/share?text='.urlencode($share);
  }

}

$_SESSION = false;
session_destroy();

header("Location: ".$url);
exit;