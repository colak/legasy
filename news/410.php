<?php http_response_code(410); ?>
<!doctype html>
<html lang="en-gb">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>Respublika! 410</title>

<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="format-detection" content="telephone=no" />
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="Robots" content="noindex,follow" />
<meta name="revisit-after" content="60 days" />
<meta name="description" content="The Respublika!content has moved." />
<link rel="icon" href="https://respublika.neme.org/favicon.ico" type="image/x-icon" />

<link rel="stylesheet" media="all" href="/default.css">

</head>
<body>
<header><img src="/neme.svg" width="60" height="60"></header>
<main>
<h1>410 Gone</h1>

<p>Most of the content of this subdomain has been moved to <a rel="external noopener" href="https://www.neme.org/texts/">neme.org/texts/</a> and <a rel="external noopener" href="https://www.neme.org/blog/">neme.org/blog/</a> which reside in our main domain but the target page &ldquo;<strong>news.neme.org<?php $requested_path = htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8'); echo $requested_path; ?></strong>&rdquo; is no longer available or it never existed. This condition is likely to be permanent.</p>

<h2>NeMe Announcements</h2>
<?php echo file_get_contents('https://www.neme.org/?f=neme_announce'); ?>
</main>
<footer>
	<p>&copy; <a rel="external noopener" href="http://www.neme.org/">NeMe</a>, 2004 - <?php echo date("Y"); ?></p>
</footer>
</body>
</html>
