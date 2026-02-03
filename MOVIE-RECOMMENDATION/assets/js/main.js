/**
 * MovieHub - JavaScript Functionality
 * Live search, genre filtering, and form validation
 */

// Live Search Functionality Removed

// Genre Filter AJAX
const genreFilters = document.getElementById('genreFilters');
const movieGrid = document.getElementById('movieGrid');

if (genreFilters && movieGrid) {
    genreFilters.addEventListener('click', function (e) {
        if (e.target.classList.contains('genre-btn')) {
            const genre = e.target.dataset.genre;

            // Update active state
            document.querySelectorAll('.genre-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            e.target.classList.add('active');

            // Show loading state
            movieGrid.innerHTML = '<div class="loading" style="text-align: center; padding: 3rem; color: var(--text-muted);">Loading movies...</div>';

            // Fetch filtered movies
            const url = genre ? `api/filter.php?genre=${encodeURIComponent(genre)}` : 'api/filter.php';

            fetch(url, {
                method: 'GET',
                credentials: 'include'  // Include session cookies
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(movies => {
                    displayMovies(movies);
                })
                .catch(error => {
                    console.error('Filter error:', error);
                    movieGrid.innerHTML = '<div style="text-align: center; padding: 3rem; color: var(--text-muted);">Error loading movies</div>';
                });
        }
    });
}

function displayMovies(movies) {
    if (!movieGrid) return;

    if (movies.length === 0) {
        movieGrid.innerHTML = '<p class="no-results">No movies found in this genre.</p>';
        return;
    }

    const html = movies.map(movie => `
        <div class="movie-card">
            <div class="movie-poster">
                <img src="../assets/posters/${movie.poster}" 
                     alt="${escapeHtml(movie.title)}"
                     onerror="this.src='../assets/posters/default.jpg'">
                <div class="movie-overlay">
                    <a href="movie.php?id=${movie.id}" class="btn btn-primary">View Details</a>
                </div>
            </div>
            <div class="movie-info">
                <h3>${escapeHtml(movie.title)}</h3>
                <div class="movie-meta">
                    <span class="genre">${escapeHtml(movie.genre)}</span>
                    <span class="year">${movie.release_year}</span>
                    ${formatRating(movie.rating)}
                </div>
            </div>
        </div>
    `).join('');

    movieGrid.innerHTML = html;
}

// Delete Movie Confirmation
function deleteMovie(id, title) {
    if (confirm(`Are you sure you want to delete "${title}"?\n\nThis action cannot be undone.`)) {
        const form = document.getElementById('deleteForm');
        document.getElementById('deleteId').value = id;
        form.submit();
    }
}

// Client-side Form Validation
const addMovieForm = document.getElementById('addMovieForm');

if (addMovieForm) {
    addMovieForm.addEventListener('submit', function (e) {
        const title = document.getElementById('title').value.trim();
        const genre = document.getElementById('genre').value;
        const year = parseInt(document.getElementById('release_year').value);
        const rating = parseFloat(document.getElementById('rating').value);
        const description = document.getElementById('description').value.trim();

        const errors = [];

        if (title.length < 2) {
            errors.push('Title must be at least 2 characters long');
        }

        if (!genre) {
            errors.push('Please select a genre');
        }

        const currentYear = new Date().getFullYear();
        if (year < 1900 || year > currentYear + 5) {
            errors.push(`Release year must be between 1900 and ${currentYear + 5}`);
        }

        if (rating < 0 || rating > 10) {
            errors.push('Rating must be between 0 and 10');
        }

        if (description.length < 10) {
            errors.push('Description must be at least 10 characters long');
        }

        if (errors.length > 0) {
            e.preventDefault();
            alert('Please fix the following errors:\n\n' + errors.join('\n'));
        }
    });
}

// Utility Functions
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatRating(rating) {
    let className = 'rating-medium';
    if (rating >= 8.0) {
        className = 'rating-high';
    } else if (rating < 6.0) {
        className = 'rating-low';
    }
    return `<span class="rating ${className}">${parseFloat(rating).toFixed(1)}</span>`;
}

// Smooth scroll to top
window.addEventListener('scroll', function () {
    if (window.scrollY > 500) {
        if (!document.getElementById('scrollTop')) {
            const btn = document.createElement('button');
            btn.id = 'scrollTop';
            btn.innerHTML = '⬆';
            btn.style.cssText = 'position: fixed; bottom: 2rem; right: 2rem; width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border: none; cursor: pointer; font-size: 1.5rem; z-index: 1000; transition: var(--transition); box-shadow: 0 4px 12px rgba(0,0,0,0.3);';
            btn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            document.body.appendChild(btn);
        }
    } else {
        const btn = document.getElementById('scrollTop');
        if (btn) btn.remove();
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function () {
    console.log('MovieHub initialized');
});
