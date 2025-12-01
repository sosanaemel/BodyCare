    <?php
    require_once '../includes/db.php';
    require_once '../includes/header.php';
    $pdo = getPDO();

    // Fetch products and options to populate selects client-side
    $products = [];
    $options = ['size' => [], 'intensity' => [], 'scent' => []];
    try {
        $products = $pdo->query("SELECT id, name, category FROM products WHERE active = 1 ORDER BY name")->fetchAll();
        $optStmt = $pdo->query("SELECT product_id, option_type, value FROM product_options WHERE active = 1");
        while ($row = $optStmt->fetch()) {
            $options[$row['option_type']][] = $row;
        }
    } catch (Throwable $e) {}
    ?>
    <div class="container mt-4">
    <h1 class="mb-3">Build Your Package</h1>
    <p>Select items and options, add them to your package, then proceed to the contact page to submit your inquiry.</p>
    <div class="form-section mb-3">
        <form id="builderForm" onsubmit="return false;">
        <div class="row g-3">
            <div class="col-md-3">
            <label class="form-label">Product</label>
            <select id="productSelect" class="form-select" required>
                <option value="">Choose...</option>
                <?php foreach ($products as $p): ?>
                <option value="<?php echo (int)$p['id']; ?>"><?php echo h($p['name']); ?></option>
                <?php endforeach; ?>
            </select>
            </div>
            <div class="col-md-3">
            <label class="form-label">Size</label>
            <select id="sizeSelect" class="form-select" required>
                <option value="">Choose...</option>
            </select>
            </div>
            <div class="col-md-3">
            <label class="form-label">Intensity</label>
            <select id="intensitySelect" class="form-select" required>
                <option value="">Choose...</option>
            </select>
            </div>
            <div class="col-md-3">
            <label class="form-label">Scent</label>
            <select id="scentSelect" class="form-select" required>
                <option value="">Choose...</option>
            </select>
            </div>
            <div class="col-md-3">
            <label class="form-label">Quantity</label>
            <input type="number" id="quantityInput" class="form-control" min="1" value="1" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
            <button type="button" class="btn btn-outline-secondary w-100" onclick="addItem()">Add Item</button>
            </div>
        </div>
        </form>
    </div>

    <h2 class="mb-2">Package Items</h2>
    <div class="table-responsive">
        <table class="table table-striped align-middle" id="itemsTable">
        <thead>
            <tr>
            <th>Product</th>
            <th>Size</th>
            <th>Intensity</th>
            <th>Scent</th>
            <th>Qty</th>
            <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
        </table>
    </div>

    <form method="post" action="/bodycare/public/contact.php" class="mt-3">
        <input type="hidden" name="package_json" id="packageJsonInput">
        <button type="submit" class="btn btn-outline-success">Proceed to Contact</button>
    </form>
    </div>

    <script>
    const products = <?php echo json_encode($products, JSON_UNESCAPED_UNICODE); ?>;
    const optionsRaw = <?php echo json_encode($options, JSON_UNESCAPED_UNICODE); ?>;
    const optsByProduct = {};
    ['size','intensity','scent'].forEach(type => {
    optionsRaw[type].forEach(o => {
        const pid = o.product_id;
        optsByProduct[pid] = optsByProduct[pid] || { size: [], intensity: [], scent: [] };
        optsByProduct[pid][type].push(o.value);
    });
    });
    const items = [];

    function populateOptions() {
    const pid = document.getElementById('productSelect').value;
    const sizeSel = document.getElementById('sizeSelect');
    const intSel = document.getElementById('intensitySelect');
    const scentSel = document.getElementById('scentSelect');
    [sizeSel, intSel, scentSel].forEach(sel => sel.innerHTML = '<option value="">Choose...</option>');
    if (!pid || !optsByProduct[pid]) return;
    optsByProduct[pid].size.forEach(v => sizeSel.innerHTML += `<option value="${v}">${v}</option>`);
    optsByProduct[pid].intensity.forEach(v => intSel.innerHTML += `<option value="${v}">${v}</option>`);
    optsByProduct[pid].scent.forEach(v => scentSel.innerHTML += `<option value="${v}">${v}</option>`);
    }
    document.getElementById('productSelect').addEventListener('change', populateOptions);

    function addItem() {
    const pid = document.getElementById('productSelect').value;
    const size = document.getElementById('sizeSelect').value;
    const intensity = document.getElementById('intensitySelect').value;
    const scent = document.getElementById('scentSelect').value;
    const qty = parseInt(document.getElementById('quantityInput').value || '1', 10);
    if (!pid || !size || !intensity || !scent || qty <= 0) {
        alert('Please select product and all options, quantity must be >= 1.');
        return;
    }
    const productName = (products.find(p => String(p.id) === String(pid)) || {}).name || pid;
    const item = { product_id: Number(pid), product_name: productName, option_size: size, option_intensity: intensity, option_scent: scent, quantity: qty };
    items.push(item);
    renderItems();
    updatePackageJson();
    }

    function removeItem(idx) {
    items.splice(idx, 1);
    renderItems();
    updatePackageJson();
    }

    function renderItems() {
    const tbody = document.querySelector('#itemsTable tbody');
    tbody.innerHTML = '';
    items.forEach((it, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
        <td>${escapeHtml(it.product_name)}</td>
        <td>${escapeHtml(it.option_size)}</td>
        <td>${escapeHtml(it.option_intensity)}</td>
        <td>${escapeHtml(it.option_scent)}</td>
        <td>${it.quantity}</td>
        <td><button class="btn btn-sm btn-outline-danger" onclick="removeItem(${idx})">Remove</button></td>
        `;
        tbody.appendChild(tr);
    });
    }

    function updatePackageJson() {
    document.getElementById('packageJsonInput').value = JSON.stringify({ items });
    }

    function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;', "'":'&#039;'}[m]));
    }

    // Pre-populate defaults (small, strong, cheesecake) if available
    document.addEventListener('DOMContentLoaded', () => {
    updatePackageJson();
    });
    </script>
    <?php require_once '../includes/footer.php'; ?>