<?php http_response_code(410); ?>
<!DOCTYPE html>
<html lang="en-gb">
<head>
<title>NeMe forum</title>
<link rel="icon" href="https://forum.neme.org/favicon.ico" type="image/x-icon">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="NNeMe announcement about the closure of its web forum.">
<link rel="stylesheet" media="all" href="/default.css">

</head>
<body>

<header><img src="/neme_white.svg" width=60 height=60 alt="NeMe logo" class="logo"></header>

	<main>
		<h1>410 Gone</h1>
		<p>Dear NeMe forum Community,</p>
		<p>We apologise but &ldquo;<strong>forum.neme.org<?php $requested_path = htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8'); echo $requested_path; ?></strong>&rdquo; has been permanently deleted.</p> 
		<p>After serious consideration, we have made the difficult decision to close our online Forum.</p>
		<p>This was not a simple decision, and we appreciate your contributions and feedback over the years. The <em>NeMe Forum</em> was launched in 2006, responding to requests by some participants in the official <em>Manifesta 6</em> forum. In the spirit of open debate, free speech, the right to information, and the demand of accountability, this forum started as an alternative platform promoting openness and engagement.</p>
		<p>Through the years the community engagement has been reduced dramatically, as people moved to social media platforms, and updates of the software by the developers have become more sparse. As such, and although we are proud of the connections and discussions that have taken place here, the time has come to focus on developing our interests in the arts rather than struggling to keep a dying, under-supported software alive.</p>
		<p>Note that much of the forum content is archived and accessible on the <a rel="external noopener" href="https://web.archive.org/web/20230324133514/https://forum.neme.org/" title="Forum content in the Wayback Machine">Wayback Machine</a> and that we also have a complete backup of the database which we are happy to share in mysql format to verified researchers. Meanwhile, we encourage you to visit the archive should you wish to retrieve any information. For those seeking historical information about the <em>Manifesta 6</em> events, we recommend the <a rel="external noopener" href= "https://web.archive.org/web/20230324125540/https://forum.neme.org/viewforum.php?id=10" title="Discussion about the Manifesta 6 cancellation">M6</a> section which contains heated discussion about the cancellation of the Biennial.</p>
		<p>Alternatively, browse the rich content maintained at the <a rel="external noopener" href= "https://www.neme.org" title="NeMe home">NeMe</a> website, interact with us on <a rel="external noopener" href="https://bsky.app/profile/nemeorg.bsky.social" title="Blue Sky">Blue Sky</a>, <a rel="external noopener" href="https://twitter.com/nemeorg/" title="Twitter">Twitter</a>, <a rel="external noopener" href="https://instagram.com/nemeorg/" title="Instagram">Instagram</a>, <a rel="external noopener" href="https://www.facebook.com/nemeorg/" title="Facebook">Facebook</a>, and <a rel="external noopener" href="https://mastodon.social/@nemeorg" title="Mastodon">Mastodon</a>, or watch our videos on <a rel="external noopener" href="https://youtube.com/nemeorg" title="Youtube">Youtube</a>.</p>
		<h2>NeMe Announcements</h2>
		<?php echo file_get_contents('https://www.neme.org/?f=neme_announce'); ?>
		<p class="aright">The NeMe Team (7 November 2024)</p>
	</main>
	<footer>
		<p>&copy; NeMe, 2006 - <?php echo date("Y"); ?></p>
	</footer>
</body>
</html> 
