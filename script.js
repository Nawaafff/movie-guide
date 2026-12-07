const genreSelect = document.querySelector("#genre");
const list = document.querySelector("#list");
const message = document.querySelector("#message");
let movies = [];

function renderMovies(items) {
  list.textContent = "";
  items.forEach((movie) => {
    const card = document.createElement("div");
    card.classList.add("movie");

    const title = document.createElement("h3");
    title.textContent = movie.title;

    const genre = document.createElement("p");
    genre.textContent = "Genre: " + movie.genre;

    const year = document.createElement("p");
    year.textContent = "Year: " + movie.year;

    card.append(title, genre, year);
    list.append(card);
  });
}

function filterMovies(genre) {
  if (genre === "All") {
    return movies;
  }
  return movies.filter((movie) => movie.genre === genre);
}

async function loadMovies() {
  message.textContent = "Loading movies...";
  try {
    const response = await fetch("data/movies.json");
    if (!response.ok) {
      throw new Error("Could not load the movies");
    }
    movies = await response.json();
    message.textContent = "";
    renderMovies(movies);
  } catch (error) {
    message.textContent = "Error: could not load the movies.";
  }
}

genreSelect.addEventListener("input", () => {
  renderMovies(filterMovies(genreSelect.value));
});

loadMovies();
