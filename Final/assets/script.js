// Login form validation
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            if (!username || !password) {
                alert('Please fill in both fields.');
                e.preventDefault();
            }
        });
    }
});

// Dashboard Interactivity
let assets = [];
let isGridView = true;

// DOM Elements
const assetGrid = document.getElementById('assetGrid');
const assetList = document.getElementById('assetList');
const assetCount = document.getElementById('assetCount');
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const addAssetBtn = document.getElementById('addAssetBtn');
const assetModal = document.getElementById('assetModal');
const closeModal = document.getElementById('closeModal');
const assetForm = document.getElementById('assetForm');
const modalTitle = document.getElementById('modalTitle');
const saveAssetBtn = document.getElementById('saveAssetBtn');
const gridViewBtn = document.getElementById('gridViewBtn');
const listViewBtn = document.getElementById('listViewBtn');
const reportModal = document.getElementById('reportModal');
const closeReportModal = document.getElementById('closeReportModal');
const generateReportBtn = document.getElementById('generateReportBtn');
const reportContent = document.getElementById('reportContent');
const backupBtn = document.getElementById('backupBtn');

// Fetch assets from backend
function fetchAssets() {
    fetch('php/assets.php?action=fetch')
        .then(res => res.json())
        .then(data => {
            assets = data;
            renderAssets();
        });
}

// Render assets (grid or list)
function renderAssets() {
    let filtered = assets.filter(asset => {
        const search = searchInput.value.toLowerCase();
        const status = statusFilter.value;
        return (
            (asset.name.toLowerCase().includes(search) || asset.code.toLowerCase().includes(search)) &&
            (status === '' || asset.status === status)
        );
    });
    assetCount.textContent = `Showing ${filtered.length} asset${filtered.length !== 1 ? 's' : ''}`;
    // Grid view
    if (isGridView) {
        assetGrid.style.display = '';
        assetList.style.display = 'none';
        assetGrid.innerHTML = filtered.map(asset => `
            <div class="asset-card">
                <span class="asset-code">${asset.code}</span>
                <span class="asset-status${asset.status === 'MAINTENANCE' ? ' maintenance' : ''}">${asset.status}</span>
                <h3>${asset.name}</h3>
                <div class="asset-type">${asset.type}</div>
                <div class="asset-details">
                    <span><b>QUANTITY</b><br>${asset.quantity}</span>
                    <span><b>PRICE</b><br>RWF ${parseFloat(asset.price).toFixed(2)}</span>
                </div>
                <div class="asset-actions">
                    <button class="edit-btn" onclick="openEditAsset(${asset.id})">Edit</button>
                    <button class="delete-btn" onclick="deleteAsset(${asset.id})">Delete</button>
                </div>
            </div>
        `).join('');
    } else {
        // List view
        assetGrid.style.display = 'none';
        assetList.style.display = '';
        assetList.innerHTML = `
            <table>
                <thead>
                    <tr>
                        <th>Code</th><th>Name</th><th>Type</th><th>Status</th><th>Quantity</th><th>Price</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${filtered.map(asset => `
                        <tr>
                            <td>${asset.code}</td>
                            <td>${asset.name}</td>
                            <td>${asset.type}</td>
                            <td><span class="asset-status${asset.status === 'MAINTENANCE' ? ' maintenance' : ''}">${asset.status}</span></td>
                            <td>${asset.quantity}</td>
                            <td>RWF ${parseFloat(asset.price).toFixed(2)}</td>
                            <td>
                                <button class="edit-btn" onclick="openEditAsset(${asset.id})">Edit</button>
                                <button class="delete-btn" onclick="deleteAsset(${asset.id})">Delete</button>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    }
}

// Open Add Asset Modal
if (addAssetBtn) {
    addAssetBtn.onclick = () => {
        assetForm.reset();
        document.getElementById('assetId').value = '';
        modalTitle.textContent = 'Add Asset';
        assetModal.style.display = 'flex';
    };
}
// Close Asset Modal
if (closeModal) closeModal.onclick = () => assetModal.style.display = 'none';
window.onclick = function (event) {
    if (event.target === assetModal) assetModal.style.display = 'none';
    if (event.target === reportModal) reportModal.style.display = 'none';
};

// Add/Edit Asset
if (assetForm) {
    assetForm.onsubmit = function (e) {
        e.preventDefault();
        const formData = new FormData(assetForm);
        const id = formData.get('id');
        fetch('php/assets.php?action=' + (id ? 'edit' : 'add'), {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(() => {
                assetModal.style.display = 'none';
                fetchAssets();
            });
    };
}

// Open Edit Asset Modal
window.openEditAsset = function (id) {
    const asset = assets.find(a => a.id == id);
    if (!asset) return;
    document.getElementById('assetId').value = asset.id;
    document.getElementById('assetCode').value = asset.code;
    document.getElementById('assetName').value = asset.name;
    document.getElementById('assetType').value = asset.type;
    document.getElementById('assetStatus').value = asset.status;
    document.getElementById('assetQuantity').value = asset.quantity;
    document.getElementById('assetPrice').value = asset.price;
    modalTitle.textContent = 'Edit Asset';
    assetModal.style.display = 'flex';
};

// Delete Asset
window.deleteAsset = function (id) {
    if (!confirm('Are you sure you want to delete this asset?')) return;
    fetch('php/assets.php?action=delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
        .then(res => res.json())
        .then(() => fetchAssets());
};

// Search and Filter
if (searchInput) searchInput.oninput = renderAssets;
if (statusFilter) statusFilter.onchange = renderAssets;

// Grid/List Toggle
if (gridViewBtn) gridViewBtn.onclick = () => { isGridView = true; gridViewBtn.classList.add('active'); listViewBtn.classList.remove('active'); renderAssets(); };
if (listViewBtn) listViewBtn.onclick = () => { isGridView = false; listViewBtn.classList.add('active'); gridViewBtn.classList.remove('active'); renderAssets(); };

// Report Modal
if (generateReportBtn) generateReportBtn.onclick = function () {
    let total = assets.reduce((sum, a) => sum + parseFloat(a.price) * parseInt(a.quantity), 0);
    let rows = assets.map(a => `<tr><td>${a.code}</td><td>${a.name}</td><td>${a.type}</td><td>${a.status}</td><td>${a.quantity}</td><td>RWF ${parseFloat(a.price).toFixed(2)}</td></tr>`).join('');
    reportContent.innerHTML = `
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Status</th><th>Quantity</th><th>Price</th></tr></thead>
            <tbody>${rows}</tbody>
        </table>
        <div style="margin-top:18px;font-weight:bold;">Total Asset Value: RWF ${total.toFixed(2)}</div>
    `;
    reportModal.style.display = 'flex';
};
if (closeReportModal) closeReportModal.onclick = () => reportModal.style.display = 'none';

// Make backupBtn trigger download
if (backupBtn) {
    backupBtn.onclick = function () {
        window.location.href = 'php/backup.php';
    };
}

// Initial fetch
if (assetGrid) fetchAssets();
