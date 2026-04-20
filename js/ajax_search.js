document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('liveSearch');
    const tableBody = document.getElementById('fileTableBody');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value;

            fetch(`/search.php?q=${query}`)
                .then(response => response.text())
                .then(data => {
                    tableBody.innerHTML = data;
                })
                .catch(error => console.error('Error:', error));
        });
    }
});