const form = document.getElementById('formTransaksi');
const search = document.getElementById('searchBarang');
const empty = document.getElementById('noProducts');
const previewButton = document.getElementById('btnPreview');
const summaryCount = document.getElementById('summaryCount');
const summaryTotal = document.getElementById('summaryTotal');
const products = [...form.querySelectorAll('.barang-row')].map(row => ({
    row,
    checkbox: row.querySelector('input[type=checkbox]'),
    quantity: row.querySelector('input[type=number]')
}));
const formatNumber = new Intl.NumberFormat('id-ID');
const modal = window.bootstrap ? new bootstrap.Modal(document.getElementById('modalPreview')) : null;

function filterProducts() {
    const keyword = search.value.toLowerCase().trim();
    let category;
    let visible = false;

    for (const row of document.querySelectorAll('#tabelBarang tr:not(#noProducts)')) {
        if (row.classList.contains('kategori-row')) {
            category = row;
            row.hidden = true;
        } else {
            row.hidden = !row.dataset.nama.toLowerCase().includes(keyword);
            if (!row.hidden) {
                if (category) category.hidden = false;
                visible = true;
            }
        }
    }

    empty.hidden = visible;
    empty.cells[0].textContent = keyword ? 'Tidak ada barang yang cocok.' : 'Belum ada barang dengan stok tersedia.';
}

function selection() {
    return products.filter(product => product.checkbox.checked).map(({checkbox, quantity}) => ({
        name: checkbox.dataset.nama,
        price: Number(checkbox.dataset.harga),
        units: quantity.valueAsNumber || 0
    }));
}

function updateSummary() {
    const items = selection();
    const total = items.reduce((sum, item) => sum + item.price * item.units, 0);
    summaryCount.textContent = formatNumber.format(items.length) + ' jenis barang dipilih';
    summaryTotal.textContent = 'Rp ' + formatNumber.format(total);
    previewButton.disabled = items.length === 0 || !modal;
}

for (const {row, checkbox, quantity} of products) {
    const sync = () => {
        quantity.disabled = !checkbox.checked;
        quantity.required = checkbox.checked;
        if (checkbox.checked && !quantity.value) quantity.value = '1';
        row.classList.toggle('selected-product', checkbox.checked);
        updateSummary();
    };
    checkbox.addEventListener('change', sync);
    quantity.addEventListener('input', updateSummary);
    quantity.disabled = !checkbox.checked;
    quantity.required = checkbox.checked;
    row.classList.toggle('selected-product', checkbox.checked);
}

search.addEventListener('input', filterProducts);
filterProducts();
updateSummary();

previewButton.addEventListener('click', () => {
    const invalidHidden = products.some(({row, quantity}) => row.hidden && !quantity.validity.valid);
    if (invalidHidden) {
        search.value = '';
        filterProducts();
    }
    if (!modal || !form.reportValidity()) return;

    const body = document.getElementById('previewBody');
    body.replaceChildren();
    for (const {name, price, units} of selection()) {
        const row = body.insertRow();
        row.insertCell().textContent = name;
        row.insertCell().textContent = formatNumber.format(units);
        row.insertCell().textContent = 'Rp ' + formatNumber.format(price);
        row.insertCell().textContent = 'Rp ' + formatNumber.format(price * units);
    }
    document.getElementById('previewTotal').textContent = summaryTotal.textContent;
    modal.show();
});
