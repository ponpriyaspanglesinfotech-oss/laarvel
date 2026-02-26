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
        <h3 class="mb-0">Invoice</h3>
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
              <h5 id="companyName">PSN COLLEGE OF NURSHING</h5>
              <div class="small-muted" id="companyAddress">123, Business Park, City, Country</div>
              <div class="small-muted" id="companyContact">Phone: +1 234 567 890 · Email: info@company.com</div>
            </div>
          </div>
          <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
            <h4 class="mb-0">Invoice</h4>
            <!-- <strong id="billToName">{{$per_name}}</strong> -->

            <div class="small-muted"><span id="invoiceNumber">{{$per_name}}</span></div>
            <div class="small-muted">#<span id="invoiceNumber">INV-{{$random}}</span></div>
            <div class="small-muted">Bill Date: <span id="issueDate">{{ Carbon\carbon::now()->format('d M Y') }}</span></div>

          </div>
        </div>

        <!-- <div class="row mb-4">
          <div class="col-sm-6">
            <h6>Bill To</h6>
            <strong id="billToName">{{$per_name}}</strong>
            <div class="small-muted" id="billToAddress">Client Address line 1<br>City, ZIP</div>
            <div class="small-muted" id="billToContact">client@example.com</div>
          </div>

          <div class="col-sm-6 text-sm-end">
            <h6>Payment Info</h6>
            <div class="small-muted">Method: <span id="paymentMethod">Bank Transfer</span></div>
            <div class="small-muted">Bank: <span id="bankName">ACME Bank</span></div>
            <div class="small-muted">Account: <span id="bankAccount">1234567890</span></div>
          </div>
        </div> -->

        <div class="table-responsive">
          <table class="table table-bordered table-products">
            <thead class="table-light">
              <tr>
                <th style="width: 55%">SNO</th>
                <th style="width: 55%">Expense Name</th>
                <th style="width: 10%" class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody id="itemsBody">
              @foreach ($val as $index=>$row)
              <tr>
                <td>{{$index+1}}</td>
                <td>{{$row['reason_id']}}</td>
                <td>{{$row['amt_val']}}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="row justify-content-end">
          <div class="col-md-5">
            <table class="table table-borderless">
              <tbody>
                <tr class="fw-bold border-top">
                  <td>Total</td>
                  <td class="text-end fs-5" id="grandTotal">₹ {{$totval}}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
<!-- 
        <div class="row mt-4">
          <div class="col-sm-8 small-muted">
            <p><strong>Notes:</strong> <span id="notes">Thank you for your business. Payment is due within 15 days.</span></p>
          </div>
        </div> -->

      </div>

    </div>
  </body>
</html>
