document.addEventListener('DOMContentLoaded', function () {
    // Ajax Autocomplete for Search
    const searchInput = document.getElementById('ajax-search');
    const resultsContainer = document.getElementById('search-results');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value;

            if (query.length < 2) {
                resultsContainer.style.display = 'none';
                resultsContainer.innerHTML = '';
                return;
            }

            // Perform Ajax Request
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'search.php?ajax=1&q=' + encodeURIComponent(query), true);

            xhr.onload = function () {
                console.log("Ajax Search Response:", this.responseText);
                if (this.status === 200) {
                    if (this.responseText.trim() !== "") {
                        resultsContainer.innerHTML = this.responseText;
                        resultsContainer.style.display = 'block';
                    } else {
                        resultsContainer.style.display = 'none';
                    }
                }
            };

            xhr.send();
        });

        // Hide results when clicking outside
        document.addEventListener('click', function (e) {
            if (e.target !== searchInput && e.target !== resultsContainer) {
                resultsContainer.style.display = 'none';
            }
        });
    }
});

// Helper for selecting result safely
function selectResult(value) {
    const searchInput = document.getElementById('ajax-search');
    const resultsContainer = document.getElementById('search-results');
    if (searchInput) {
        searchInput.value = value;
    }
    if (resultsContainer) {
        resultsContainer.style.display = 'none';
    }
}
