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
<?php
$name = htmlspecialchars($_POST["name"]);
$title = htmlspecialchars($_POST["title"]);
$genre = htmlspecialchars($_POST["genre"]);
$error = false;

if ($name == "") {
echo "<p class='error'>Error: you must enter your name</p>";
$error = true;
}
if ($title == "") {
echo "<p class='error'>Error: you must enter the movie title</p>";
$error = true;
}
if ($genre == "") {
echo "<p class='error'>Error: you must choose a genre</p>";
$error = true;
}

if ($error == true) {
echo "<a href='suggest.html'>Go back</a>";
} else {
echo "<p class='success'>Thanks $name, we got your suggestion!</p>";
echo "<table>";
echo "<tr><th>Field</th><th>Value</th></tr>";
echo "<tr><td>Name</td><td>$name</td></tr>";
echo "<tr><td>Movie</td><td>$title</td></tr>";
echo "<tr><td>Genre</td><td>$genre</td></tr>";
echo "</table>";
}
?>
</section>

<footer>
<p>Movie Guide - CS0135 Project</p>
</footer>

</body>
</html>
