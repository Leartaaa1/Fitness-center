document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('search');
    if (search) {
        search.addEventListener('input', function () {
            const val = this.value.toLowerCase();
            document.querySelectorAll('#members-table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
            });
        });
    }
});