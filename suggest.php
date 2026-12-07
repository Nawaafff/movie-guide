<?php
$name = trim(filter_input(INPUT_POST, "name", FILTER_UNSAFE_RAW) ?? "");
$title = trim(filter_input(INPUT_POST, "title", FILTER_UNSAFE_RAW) ?? "");
$genre = trim(filter_input(INPUT_POST, "genre", FILTER_UNSAFE_RAW) ?? "");

$errors = [];
if ($name === "") {
  $errors["name"] = "Enter your name.";
}
if ($title === "") {
  $errors["title"] = "Enter the movie title.";
}
if ($genre === "") {
  $errors["genre"] = "Choose a genre.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Suggest a Movie</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h1>Movie Guide</h1>
<p>Find a movie to watch</p>
</header>

<nav>
<a href="index.html">Home</a>
<a href="movies.html">Movies</a>
<a href="suggest.html">Suggest a Movie</a>
<a href="about.html">About</a>
</nav>

<section class="content">
<h2>Result</h2>

<?php if (isset($errors["name"])): ?>
<p class="error" role="alert"><?= htmlspecialchars($errors["name"], ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php if (isset($errors["title"])): ?>
<p class="error" role="alert"><?= htmlspecialchars($errors["title"], ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php if (isset($errors["genre"])): ?>
<p class="error" role="alert"><?= htmlspecialchars($errors["genre"], ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<?php if ($name !== "" && $title !== "" && $genre !== ""): ?>
<p class="success">Thanks <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>, we got your suggestion!</p>
<table>
<tr><th>Field</th><th>Value</th></tr>
<tr><td>Name</td><td><?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?></td></tr>
<tr><td>Movie</td><td><?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?></td></tr>
<tr><td>Genre</td><td><?= htmlspecialchars($genre, ENT_QUOTES, "UTF-8") ?></td></tr>
</table>
<?php else: ?>
<a href="suggest.html">Go back</a>
<?php endif; ?>
</section>

<footer>
<p>Movie Guide - CS0135 Project</p>
</footer>

</body>
</html>
