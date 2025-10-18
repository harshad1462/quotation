<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation Generator - HT. Associate</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            background-size: 200% 200%;
            animation: gradient 10s ease infinite;
            min-height: 100vh;
            padding: 15px;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        /* Header */
        .header-section {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            margin-bottom: 25px;
            color: white;
        }

        .company-logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: white;
            padding: 5px;
        }

        .company-info {
            flex: 1;
        }

        .company-name {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .company-tagline {
            font-size: 13px;
            font-style: italic;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .company-details {
            font-size: 12px;
            line-height: 1.6;
        }

        .company-details strong {
            font-weight: 700;
        }

        /* Title Row */
        .title-date-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .quotation-title {
            font-size: 28px;
            font-weight: 800;
            color: #667eea;
            letter-spacing: 2px;
        }

        .date-section {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .date-section label {
            font-weight: 700;
            color: #333;
        }

        .date-section input {
            padding: 10px;
            border: 2px solid #667eea;
            border-radius: 8px;
            font-weight: 600;
        }

        /* Client Section */
        .client-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .client-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .client-field label {
            display: block;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-size: 12px;
        }

        .client-field input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .client-field input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Table */
        .table-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        table th {
            color: white;
            padding: 12px 8px;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
        }

        table td {
            padding: 10px 8px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
            text-align: center;
        }

        .plane-row {
            background: #f0f7ff;
        }

        .running-row {
            background: #fff8f0;
        }

        .row-number {
            font-weight: 800;
            color: #667eea;
        }

        .description-select,
        .material-dropdown,
        .dimension-input,
        .rate-input {
            width: 100%;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 11px;
        }

        .description-select:focus,
        .material-dropdown:focus,
        .dimension-input:focus,
        .rate-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .custom-description-input,
        .custom-material-input {
            width: 100%;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 11px;
            margin-top: 5px;
        }

        .materials-list {
            margin-bottom: 5px;
        }

        .material-tag-item {
            display: flex;
            gap: 5px;
            margin-bottom: 5px;
        }

        .add-material-btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .add-material-btn:hover {
            background: #059669;
        }

        .remove-material-btn,
        .remove-btn,
        .remove-note-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .remove-material-btn:hover,
        .remove-btn:hover,
        .remove-note-btn:hover {
            background: #dc2626;
        }

        .area-input,
        .amount-input {
            background: transparent;
            border: none;
            font-weight: 800;
            color: #667eea;
        }

        .type-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .type-badge.plane {
            background: #3b82f6;
            color: white;
        }

        .type-badge.running {
            background: #f59e0b;
            color: white;
        }

        .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 15px;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Totals */
        .totals-container {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            background: white;
            font-weight: 700;
        }

        .subtotal-row {
            background: #e0e7ff;
            color: #4338ca;
            font-size: 16px;
        }

        .gst-toggle-row {
            padding: 15px;
            margin: 10px 0;
        }

        .gst-toggle-row label {
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .gst-row {
            background: #fef3c7;
            color: #92400e;
        }

        .grand-total-row {
            background: #d1fae5;
            color: #065f46;
            font-size: 18px;
        }

        .total-row input {
            border: none;
            background: transparent;
            text-align: right;
            font-weight: 700;
            font-size: inherit;
            color: inherit;
            width: 150px;
        }

        /* Notes */
        .notes-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .notes-section h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-weight: 800;
        }

        .note-item {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .note-input {
            flex: 1;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 13px;
        }

        .note-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .add-note-btn {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }

        .add-note-btn:hover {
            background: #d97706;
        }

        /* Submit */
        .submit-section {
            text-align: center;
            margin-top: 30px;
        }

        .generate-btn {
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
            color: white;
            border: none;
            padding: 18px 50px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.4);
        }

        .generate-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.5);
        }
    </style>
</head>
<body>
    <div class="container">
        <form id="quotationForm" method="POST" action="generate_pdf.php">
            
            <div class="header-section">
                <img src="logo.jpg" alt="House Trends Logo" class="company-logo">
                <div class="company-info">
                    <div class="company-name">HT. Associate</div>
                    <div class="company-tagline">Feel The Place</div>
                    <div class="company-details">
                        <div><strong>Address:</strong> Wakad, Pune-411033</div>
                        <div><strong>Mobile:</strong> 9370870031 / 9527764428</div>
                        <div><strong>Email:</strong> housetrends999@gmail.com</div>
                    </div>
                </div>
            </div>

            <input type="hidden" name="company_name" value="HT. Associate">
            <input type="hidden" name="address" value="Wakad, Pune-411033">
            <input type="hidden" name="mobile" value="9370870031 / 9527764428">
            <input type="hidden" name="email" value="housetrends999@gmail.com">

            <div class="title-date-row">
                <h1 class="quotation-title">QUOTATION</h1>
                <div class="date-section">
                    <label>Date:</label>
                    <input type="date" id="quotation_date" name="quotation_date" required>
                </div>
            </div>
            
            <div class="client-section">
                <div class="client-row">
                    <div class="client-field">
                        <label>Client Name:</label>
                        <input type="text" name="client_name" placeholder="Enter client name" required>
                    </div>
                    <div class="client-field">
                        <label>Project Name:</label>
                        <input type="text" name="project_name" placeholder="Enter project name" required>
                    </div>
                </div>
            </div>

            <div class="table-section">
                <table id="itemsTable">
                    <thead>
                        <tr>
                            <th style="width: 5%;">Sr.No</th>
                            <th style="width: 14%;">Description</th>
                            <th style="width: 16%;">Materials</th>
                            <th style="width: 12%;">Dimensions</th>
                            <th style="width: 7%;">Type</th>
                            <th style="width: 9%;">Area (sq.ft)</th>
                            <th style="width: 10%;">Rate (per sq.ft)</th>
                            <th style="width: 11%;">Amount (₹)</th>
                            <th style="width: 4%;">✕</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody"></tbody>
                </table>
                <button type="button" class="add-btn" onclick="addItemGroup()">+ Add Item</button>
            </div>

            <div class="totals-container">
                <div class="total-row subtotal-row">
                    <label>Subtotal:</label>
                    <input type="text" id="subtotal" name="subtotal" readonly value="₹ 0/-">
                </div>

                <div class="gst-toggle-row">
                    <label>
                        <input type="checkbox" id="gstToggle" name="include_gst" value="yes" onchange="toggleGST()">
                        Include GST (18%)
                    </label>
                </div>

                <div id="gstFields" style="display:none;">
                    <div class="total-row gst-row">
                        <label>CGST (9%):</label>
                        <input type="text" id="cgst" name="cgst" readonly value="₹ 0/-">
                    </div>
                    <div class="total-row gst-row">
                        <label>SGST (9%):</label>
                        <input type="text" id="sgst" name="sgst" readonly value="₹ 0/-">
                    </div>
                </div>

                <div class="total-row grand-total-row">
                    <label>Grand Total:</label>
                    <input type="text" id="grandTotal" name="grand_total" readonly value="₹ 0/-">
                </div>
            </div>

            <div class="notes-section">
                <h3>Terms & Conditions</h3>
                <div id="notesList">
                    <div class="note-item">
                        <input type="text" name="notes[]" value="Measurement as per actual site" class="note-input">
                        <button type="button" class="remove-note-btn" onclick="removeNote(this)">✕</button>
                    </div>
                    <div class="note-item">
                        <input type="text" name="notes[]" value="Payment: 50% advance, 50% on completion" class="note-input">
                        <button type="button" class="remove-note-btn" onclick="removeNote(this)">✕</button>
                    </div>
                </div>
                <button type="button" class="add-note-btn" onclick="addNote()">+ Add Term</button>
            </div>

            <div class="submit-section">
                <button type="submit" class="generate-btn">Generate PDF Quotation</button>
            </div>
        </form>
    </div>

    <script>
        let itemGroupCounter = 0;
        let materialCounter = 0;

        document.getElementById('quotation_date').valueAsDate = new Date();

        const materialOptionsHTML = `
            <option value="">Select Material</option>
            <optgroup label="Gypsum Board">
                <option value="Gyblock">Gyblock</option>
                <option value="Gyproc">Gyproc</option>
            </optgroup>
            <optgroup label="POP">
                <option value="Sadaf">Sadaf</option>
                <option value="Buildon">Buildon</option>
            </optgroup>
            <optgroup label="Bonded">
                <option value="Bonded">Bonded</option>
            </optgroup>
            <optgroup label="Others">
                <option value="PVC">PVC</option>
                <option value="WPVC">WPVC</option>
                <option value="Acrylic">Acrylic</option>
            </optgroup>
            <optgroup label="Channel Patti">
                <option value="GI Regular Premium">GI Regular Premium</option>
                <option value="Expert">Expert</option>
            </optgroup>
            <optgroup label="Accessories">
                <option value="Screw">Screw</option>
                <option value="Jali Tape">Jali Tape</option>
                <option value="Fasteners">Fasteners</option>
            </optgroup>
            <option value="custom">+ Custom</option>
        `;

        function addItemGroup() {
            const tbody = document.getElementById('itemsBody');
            const groupId = itemGroupCounter++;
            const materialId = materialCounter++;
            
            const planeRow = document.createElement('tr');
            planeRow.className = 'item-row plane-row';
            planeRow.setAttribute('data-group-id', groupId);
            
            planeRow.innerHTML = `
                <td class="row-number" rowspan="2">1</td>
                <td class="description-cell" rowspan="2">
                    <select name="description[]" class="description-select" required>
                        <option value="">Select</option>
                        <option value="Hall">Hall</option>
                        <option value="Bedroom">Bedroom</option>
                        <option value="Balcony">Balcony</option>
                        <option value="Kitchen">Kitchen</option>
                        <option value="Dry Balcony">Dry Balcony</option>
                        <option value="Bathroom">Bathroom</option>
                        <option value="Living Room">Living Room</option>
                        <option value="Dining Room">Dining Room</option>
                        <option value="Wall Paneling">Wall Paneling</option>
                        <option value="Ceiling Paneling">Ceiling Paneling</option>
                        <option value="custom">+ Custom</option>
                    </select>
                    <input type="text" name="custom_description[]" class="custom-description-input" placeholder="Enter custom" style="display:none;">
                </td>
                <td class="materials-cell" rowspan="2">
                    <div class="materials-list" id="materials-${materialId}">
                        <div class="material-tag-item">
                            <select name="materials[${materialId}][]" class="material-dropdown">
                                ${materialOptionsHTML}
                            </select>
                            <input type="text" name="custom_materials[${materialId}][]" class="custom-material-input" placeholder="Custom" style="display:none;">
                            <button type="button" class="remove-material-btn" onclick="removeMaterial(this)">✕</button>
                        </div>
                    </div>
                    <button type="button" class="add-material-btn" onclick="addMaterial(${materialId})">+</button>
                </td>
                <td><input type="text" name="dimensions[]" placeholder="L × W" class="dimension-input"></td>
                <td>
                    <input type="hidden" name="dimension_type[]" value="plane">
                    <span class="type-badge plane">Plane</span>
                </td>
                <td><input type="text" name="area[]" class="area-input" readonly></td>
                <td><input type="number" name="rate[]" placeholder="0" class="rate-input" step="0.01"></td>
                <td><input type="text" name="amount[]" class="amount-input" readonly></td>
                <td rowspan="2" class="delete-cell">
                    <button type="button" class="remove-btn" onclick="removeItemGroup(this)">✕</button>
                </td>
            `;
            
            const runningRow = document.createElement('tr');
            runningRow.className = 'item-row running-row';
            runningRow.setAttribute('data-group-id', groupId);
            
            runningRow.innerHTML = `
                <td><input type="text" name="dimensions[]" placeholder="Length" class="dimension-input"></td>
                <td>
                    <input type="hidden" name="dimension_type[]" value="running">
                    <span class="type-badge running">Running</span>
                </td>
                <td><input type="text" name="area[]" class="area-input" readonly></td>
                <td><input type="number" name="rate[]" placeholder="0" class="rate-input" step="0.01"></td>
                <td><input type="text" name="amount[]" class="amount-input" readonly></td>
            `;
            
            const hiddenDesc = document.createElement('input');
            hiddenDesc.type = 'hidden';
            hiddenDesc.name = 'description[]';
            hiddenDesc.className = 'hidden-description';
            runningRow.appendChild(hiddenDesc);
            
            const hiddenCustomDesc = document.createElement('input');
            hiddenCustomDesc.type = 'hidden';
            hiddenCustomDesc.name = 'custom_description[]';
            hiddenCustomDesc.className = 'hidden-custom-description';
            runningRow.appendChild(hiddenCustomDesc);
            
            tbody.appendChild(planeRow);
            tbody.appendChild(runningRow);
            
            materialCounter++;
            updateRowNumbers();
        }

        function removeItemGroup(btn) {
            const tbody = document.getElementById('itemsBody');
            const row = btn.closest('tr');
            const groupId = row.getAttribute('data-group-id');
            
            const groupRows = tbody.querySelectorAll(`tr[data-group-id="${groupId}"]`);
            if (tbody.querySelectorAll('.plane-row').length > 1) {
                groupRows.forEach(r => r.remove());
                updateRowNumbers();
                calculateGrandTotal();
            } else {
                alert('At least one item is required');
            }
        }

        function updateRowNumbers() {
            const planeRows = document.querySelectorAll('.plane-row');
            planeRows.forEach((row, index) => {
                row.querySelector('.row-number').textContent = index + 1;
            });
        }

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('description-select')) {
                const row = e.target.closest('tr');
                const customInput = row.querySelector('.custom-description-input');
                const groupId = row.getAttribute('data-group-id');
                const runningRow = document.querySelector(`.running-row[data-group-id="${groupId}"]`);
                
                if (e.target.value === 'custom') {
                    customInput.style.display = 'block';
                    e.target.style.display = 'none';
                } else {
                    customInput.style.display = 'none';
                }
                
                if (runningRow) {
                    runningRow.querySelector('.hidden-description').value = e.target.value;
                }
            }

            if (e.target.classList.contains('material-dropdown')) {
                const materialItem = e.target.closest('.material-tag-item');
                const customInput = materialItem.querySelector('.custom-material-input');
                if (e.target.value === 'custom') {
                    customInput.style.display = 'inline-block';
                    e.target.style.display = 'none';
                } else {
                    customInput.style.display = 'none';
                }
            }
        });

        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('custom-description-input')) {
                const row = e.target.closest('tr');
                const groupId = row.getAttribute('data-group-id');
                const runningRow = document.querySelector(`.running-row[data-group-id="${groupId}"]`);
                
                if (runningRow) {
                    runningRow.querySelector('.hidden-custom-description').value = e.target.value;
                }
            }
            
            if (e.target.classList.contains('dimension-input')) {
                let value = e.target.value;
                const row = e.target.closest('tr');
                
                if (row.classList.contains('plane-row') && value.includes(' ') && !value.includes('×')) {
                    value = value.replace(/\s+/g, ' × ');
                    e.target.value = value;
                }
                calculateRowTotal(row);
                calculateGrandTotal();
            }
            
            if (e.target.classList.contains('rate-input')) {
                calculateRowTotal(e.target.closest('tr'));
                calculateGrandTotal();
            }
        });

        function calculateRowTotal(row) {
            const dimensionInput = row.querySelector('.dimension-input').value.trim();
            const isPlane = row.classList.contains('plane-row');
            const rateInput = parseFloat(row.querySelector('.rate-input').value) || 0;
            const areaField = row.querySelector('.area-input');
            const amountField = row.querySelector('.amount-input');
            
            let area = 0;
            
            if (dimensionInput) {
                const cleanDim = dimensionInput.replace(/×/g, ' ');
                const parts = cleanDim.split(/\s+/).filter(p => p);
                
                if (isPlane && parts.length >= 2) {
                    const dim1 = parseFloat(parts[0]) || 0;
                    const dim2 = parseFloat(parts[1]) || 0;
                    area = dim1 * dim2;
                } else if (!isPlane && parts.length >= 1) {
                    area = parseFloat(parts[0]) || 0;
                }
            }
            
            areaField.value = area > 0 ? area.toFixed(2) : '';
            
            const amount = area * rateInput;
            amountField.value = amount > 0 ? amount.toFixed(0) + '/-' : '';
        }

        function addMaterial(materialId) {
            const materialsList = document.getElementById('materials-' + materialId);
            const newMaterial = document.createElement('div');
            newMaterial.className = 'material-tag-item';
            newMaterial.innerHTML = `
                <select name="materials[${materialId}][]" class="material-dropdown">
                    ${materialOptionsHTML}
                </select>
                <input type="text" name="custom_materials[${materialId}][]" class="custom-material-input" placeholder="Custom" style="display:none;">
                <button type="button" class="remove-material-btn" onclick="removeMaterial(this)">✕</button>
            `;
            materialsList.appendChild(newMaterial);
        }

        function removeMaterial(btn) {
            const materialsList = btn.closest('.materials-list');
            if (materialsList.querySelectorAll('.material-tag-item').length > 1) {
                btn.closest('.material-tag-item').remove();
            }
        }

        function toggleGST() {
            const gstToggle = document.getElementById('gstToggle');
            const gstFields = document.getElementById('gstFields');
            gstFields.style.display = gstToggle.checked ? 'block' : 'none';
            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            let subtotal = 0;
            document.querySelectorAll('.amount-input').forEach(input => {
                const value = parseFloat(input.value.replace('/-', '')) || 0;
                subtotal += value;
            });
            
            document.getElementById('subtotal').value = '₹ ' + subtotal.toFixed(0) + '/-';
            
            const gstToggle = document.getElementById('gstToggle');
            let grandTotal = subtotal;
            
            if (gstToggle.checked) {
                const cgst = subtotal * 0.09;
                const sgst = subtotal * 0.09;
                grandTotal = subtotal + cgst + sgst;
                
                document.getElementById('cgst').value = '₹ ' + cgst.toFixed(0) + '/-';
                document.getElementById('sgst').value = '₹ ' + sgst.toFixed(0) + '/-';
            }
            
            document.getElementById('grandTotal').value = '₹ ' + grandTotal.toFixed(0) + '/-';
        }

        function addNote() {
            const notesList = document.getElementById('notesList');
            const newNote = document.createElement('div');
            newNote.className = 'note-item';
            newNote.innerHTML = `
                <input type="text" name="notes[]" placeholder="Enter term or condition" class="note-input">
                <button type="button" class="remove-note-btn" onclick="removeNote(this)">✕</button>
            `;
            notesList.appendChild(newNote);
        }

        function removeNote(btn) {
            const notesList = document.getElementById('notesList');
            if (notesList.children.length > 1) {
                btn.closest('.note-item').remove();
            }
        }

        window.addEventListener('DOMContentLoaded', function() {
            addItemGroup();
        });
    </script>
</body>
</html>
