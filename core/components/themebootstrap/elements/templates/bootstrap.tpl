<!DOCTYPE html>
<html lang="[[++cultureKey]]" data-bs-theme="[[++themebootstrap_color_mode:default=`light`]]">
	<head>
		[[$Head]]
	</head>
	<body>
		<a class="visually-hidden-focusable" href="#content">[[%themebootstrap_skip_to_content? &namespace=`themebootstrap`]]</a>
		<header>
			[[$Navbar]]
		</header>
		<main id="content" class="[[++themebootstrap_container:default=`container`]] mt-3" tabindex="-1">
			[[$Crumbs]]
			[[$Content]]
		</main>
		[[$Footer]]
	</body>
</html>