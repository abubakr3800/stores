// public/js/products.js
async function loadProducts() {
    const token = localStorage.getItem('token');
    const res = await axios.get('/api/products/index.php', {
        headers: { Authorization: `Bearer ${token}` }
    });

    const tbody = document.querySelector('#products-table tbody');
    res.data.data.forEach(p => {
        tbody.innerHTML += `
            <tr>
                <td>${p.sku}</td>
                <td>${p.name}</td>
                <td>${p.stock_quantity}</td>
                <td>${p.selling_price}</td>
            </tr>`;
    });
}

loadProducts();