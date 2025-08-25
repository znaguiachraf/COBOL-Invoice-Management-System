<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/invoice.css'])
</head>
<body>
    <div class="container">
        <div class="invoice-container">
            <div class="invoice-header">
                <i class="fas fa-file-invoice icon-invoice"></i>
                <h1 class="mb-0">Create New Invoice</h1>
                <p class="mb-0 mt-2 opacity-75">COBOL Invoice Management System</p>
            </div>
            
            <div class="invoice-body">
                <div class="text-center mb-4">
                    <span class="info-badge">
                        <i class="fas fa-magic me-2"></i>
                        Powered by ZNAGUI ACHRAF
                    </span>
                </div>

                <form method="POST" action="/generate-invoice" class="needs-validation" novalidate>
                    @csrf
                    
                    <div class="form-card">
                        <h5 class="mb-4 text-center">
                            <i class="fas fa-edit me-2 text-primary"></i>
                            Invoice Details
                        </h5>

                        <div class="form-group">
                            <label for="product" class="form-label">
                                <i class="fas fa-box me-2"></i>Product Name
                            </label>
                            <div class="input-group">
                                <i class="fas fa-tag input-icon"></i>
                                <input type="text" 
                                       name="product" 
                                       id="product"
                                       class="form-control with-icon" 
                                       placeholder="Enter product name"
                                       maxlength="15"
                                       required>
                            </div>
                            <div class="validation-info">
                                <i class="fas fa-info-circle me-1"></i>
                                Maximum 15 characters
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="quantity" class="form-label">
                                <i class="fas fa-sort-numeric-up me-2"></i>Quantity
                            </label>
                            <div class="input-group">
                                <i class="fas fa-calculator input-icon"></i>
                                <input type="number" 
                                       name="quantity" 
                                       id="quantity"
                                       class="form-control with-icon" 
                                       placeholder="Enter quantity"
                                       min="1"
                                       max="999"
                                       required>
                            </div>
                            <div class="validation-info">
                                <i class="fas fa-info-circle me-1"></i>
                                Value between 1 and 999
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="unit_price" class="form-label">
                                <i class="fas fa-money-bill-wave me-2"></i>Unit Price
                            </label>
                            <div class="input-group">
                                <span class="currency-symbol"></span>
                                <input type="number" 
                                       name="unit_price" 
                                       id="unit_price"
                                       class="form-control currency" 
                                       placeholder="0.00"
                                       step="0.01"
                                       min="0"
                                       max="99999"
                                       required>
                            </div>
                            <div class="validation-info">
                                <i class="fas fa-info-circle me-1"></i>
                                Maximum value: 99,999.99Dh
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn-generate">
                                <i class="fas fa-cogs me-2"></i>
                                Generate Invoice
                            </button>
                        </div>
                    </div>
                </form>

                <div class="feature-list">
                    <h6 class="mb-3">
                        <i class="fas fa-star text-warning me-2"></i>
                        System Features
                    </h6>
                    <div class="feature-item">
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Automatic TVA calculation (20%)</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Real-time COBOL processing</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Professional invoice formatting</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Instant calculation results</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top text-center text-muted">
                    <small>
                        <i class="fas fa-shield-alt me-1"></i>
                        Secure & Reliable | COBOL Backend System | {{ date('Y') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/invoice.js'])
</body>
</html>
