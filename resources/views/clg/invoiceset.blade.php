<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice - Apex Admin</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      /* Print-friendly adjustments */
      @media print {
        .no-print { display: none !important; }
        body { -webkit-print-color-adjust: exact; }
      }

      .invoice {
        background: #fff;
        padding: 2rem;
        border-radius: .5rem;
        box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.06);
      }

      .table-products th, .table-products td { vertical-align: middle; }

      .logo-placeholder {
        width: 140px;
        height: 40px;
        background: linear-gradient(90deg,#f0f0f0,#e8eefc);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #444;
        font-weight: 600;
        border-radius: 4px;
      }

      .small-muted { color: #6c757d; font-size: .9rem; }
    </style>
  </head>
  <body class="bg-light py-4">

    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Apex Admin — Invoice</h3>
        <div class="no-print">
          <button class="btn btn-outline-primary me-2" onclick="printInvoice()">Print</button>
          <button class="btn btn-primary" id="downloadPdf">Download PDF</button>
        </div>
      </div>

      <div id="invoiceWrapper" class="invoice">
        <div class="row mb-4">
          <div class="col-sm-6">
            <div class="logo-placeholder">LOGO</div>
            <div class="mt-3">
              <h5 id="companyName">Your Company Pvt Ltd</h5>
              <div class="small-muted" id="companyAddress">123, Business Park, City, Country</div>
              <div class="small-muted" id="companyContact">Phone: +1 234 567 890 · Email: info@company.com</div>
            </div>
          </div>
          <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
            <h4 class="mb-0">Invoice</h4>
            <div class="small-muted">#<span id="invoiceNumber">INV-0001</span></div>
            <div class="small-muted">Issue Date: <span id="issueDate">2025-09-30</span></div>
            <div class="small-muted">Due Date: <span id="dueDate">2025-10-15</span></div>
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-sm-6">
            <h6>Bill To</h6>
            <strong id="billToName">Client Name</strong>
            <div class="small-muted" id="billToAddress">Client Address line 1<br>City, ZIP</div>
            <div class="small-muted" id="billToContact">client@example.com</div>
          </div>

          <div class="col-sm-6 text-sm-end">
            <h6>Payment Info</h6>
            <div class="small-muted">Method: <span id="paymentMethod">Bank Transfer</span></div>
            <div class="small-muted">Bank: <span id="bankName">ACME Bank</span></div>
            <div class="small-muted">Account: <span id="bankAccount">1234567890</span></div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-products">
            <thead class="table-light">
              <tr>
                <th style="width: 55%">Description</th>
                <th style="width: 10%" class="text-end">Qty</th>
                <th style="width: 15%" class="text-end">Unit Price</th>
                <th style="width: 10%" class="text-end">Tax</th>
                <th style="width: 10%" class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody id="itemsBody">
              <!-- JS will inject items here -->
            </tbody>
          </table>
        </div>

        <div class="row justify-content-end">
          <div class="col-md-5">
            <table class="table table-borderless">
              <tbody>
                <tr>
                  <td class="small-muted">Subtotal</td>
                  <td class="text-end" id="subtotal">₹0.00</td>
                </tr>
                <tr>
                  <td class="small-muted">Discount</td>
                  <td class="text-end" id="discount">-₹0.00</td>
                </tr>
                <tr>
                  <td class="small-muted">Tax (Total)</td>
                  <td class="text-end" id="taxTotal">₹0.00</td>
                </tr>
                <tr class="fw-bold border-top">
                  <td>Total</td>
                  <td class="text-end fs-5" id="grandTotal">₹0.00</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-sm-8 small-muted">
            <p><strong>Notes:</strong> <span id="notes">Thank you for your business. Payment is due within 15 days.</span></p>
          </div>
        </div>

      </div>

    </div>

    <!-- Minimal JS: replace invoice data and actions -->
    <script>
      // Sample data — replace with server-rendered values or AJAX in Apex Admin
      const invoiceData = {
        company: {
          name: 'Apex Solutions Pvt Ltd',
          address: '12/4 Industrial Area, Pune, Maharashtra, India',
          contact: 'Phone: +91 98765 43210 · Email: billing@apex.com'
        },
        invoiceNumber: 'APX-2025-1023',
        issueDate: '2025-09-30',
        dueDate: '2025-10-15',
        billTo: {
          name: 'Priya Sharma',
          address: 'Flat 5B, Green Residency, Mumbai, 400001',
          contact: 'priya.sharma@example.com'
        },
        payment: {
          method: 'UPI',
          bank: 'Axis Bank',
          account: 'UPI: apex@upi'
        },
        items: [
          { desc: 'Website design & development (initial)', qty: 1, unitPrice: 45000.00, taxPercent: 18 },
          { desc: 'Monthly hosting (6 months)', qty: 6, unitPrice: 1200.00, taxPercent: 18 },
          { desc: 'SEO setup (one-time)', qty: 1, unitPrice: 8000.00, taxPercent: 18 }
        ],
        discount: 1500.00,
        notes: 'Please make payment within 15 days. Late payments may attract a 2% monthly fee.'
      };

      function formatCurrency(num) {
        return new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(num);
      }

      function renderInvoice(data) {
        document.getElementById('companyName').textContent = data.company.name;
        document.getElementById('companyAddress').innerHTML = data.company.address.replace(/\n/g, '<br>');
        document.getElementById('companyContact').textContent = data.company.contact;

        document.getElementById('invoiceNumber').textContent = data.invoiceNumber;
        document.getElementById('issueDate').textContent = data.issueDate;
        document.getElementById('dueDate').textContent = data.dueDate;

        document.getElementById('billToName').textContent = data.billTo.name;
        document.getElementById('billToAddress').innerHTML = data.billTo.address.replace(/\n/g, '<br>');
        document.getElementById('billToContact').textContent = data.billTo.contact;

        document.getElementById('paymentMethod').textContent = data.payment.method;
        document.getElementById('bankName').textContent = data.payment.bank;
        document.getElementById('bankAccount').textContent = data.payment.account;

        document.getElementById('notes').textContent = data.notes || '';

        const tbody = document.getElementById('itemsBody');
        tbody.innerHTML = '';

        let subtotal = 0;
        let totalTax = 0;

        data.items.forEach(item => {
          const lineTotal = item.qty * item.unitPrice;
          const tax = (lineTotal * (item.taxPercent || 0)) / 100;

          subtotal += lineTotal;
          totalTax += tax;

          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>${item.desc}</td>
            <td class="text-end">${item.qty}</td>
            <td class="text-end">${formatCurrency(item.unitPrice)}</td>
            <td class="text-end">${item.taxPercent || 0}%</td>
            <td class="text-end">${formatCurrency(lineTotal + tax)}</td>
          `;
          tbody.appendChild(tr);
        });

        const discount = data.discount || 0;
        const grand = subtotal - discount + totalTax;

        document.getElementById('subtotal').textContent = formatCurrency(subtotal);
        document.getElementById('discount').textContent = '-' + formatCurrency(discount);
        document.getElementById('taxTotal').textContent = formatCurrency(totalTax);
        document.getElementById('grandTotal').textContent = formatCurrency(grand);
      }

      function printInvoice() {
        window.print();
      }

      // Optional: simple HTML -> PDF download using print (for browsers)
      document.getElementById('downloadPdf').addEventListener('click', () => {
        window.print();
      });

      // Render on load
      renderInvoice(invoiceData);
    </script>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
