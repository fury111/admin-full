document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchOrders');
    const statusFilter = document.getElementById('statusFilter');
    const userFilter = document.getElementById('userFilter');
    const filterBtn = document.getElementById('filterBtn');
    const rows = document.querySelectorAll('#ordersTable tbody tr');

    function applyFilters() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedStatus = statusFilter.value.trim().toLowerCase();
        const selectedUser = userFilter.value.trim().toLowerCase();

        rows.forEach(row => {
            const orderId = row.dataset.orderId.toLowerCase();
            const userName = row.dataset.userName;
            const status = row.dataset.status;

            const matchesSearch = searchTerm === '' ||
                orderId.includes(searchTerm) ||
                userName.includes(searchTerm);

            const matchesStatus = selectedStatus === '' || status === selectedStatus;
            const matchesUser = selectedUser === '' || userName === selectedUser;

            row.style.display = (matchesSearch && matchesStatus && matchesUser) ? '' : 'none';
        });
    }

    // Apply filters only when "Filter" button is clicked
    filterBtn.addEventListener('click', applyFilters);
});



document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchUsers');
    const rows = document.querySelectorAll('#usersTable tbody tr');

    searchInput.addEventListener('input', function () {
        const searchTerm = this.value.trim().toLowerCase();

        rows.forEach(row => {
            const userId = row.dataset.userId;
            const userName = row.dataset.userName;
            const email = row.dataset.email;

            const matches = searchTerm === '' ||
                userId.includes(searchTerm) ||
                userName.includes(searchTerm) ||
                email.includes(searchTerm);

            row.style.display = matches ? '' : 'none';
        });
    });
});





document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const filterBtn = document.getElementById('filterBtn');
    const rows = document.querySelectorAll('#productsTable tbody tr');

    function applyFilters() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedCategory = categoryFilter.value.trim().toLowerCase();

        rows.forEach(row => {
            const productId = row.dataset.productId.toLowerCase();
            const productName = row.dataset.productName;
            const category = row.dataset.category;

            const matchesSearch = searchTerm === '' ||
                productId.includes(searchTerm) ||
                productName.includes(searchTerm);

            const matchesCategory = selectedCategory === '' || category === selectedCategory;

            row.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
        });
    }

    filterBtn.addEventListener('click', applyFilters);
});