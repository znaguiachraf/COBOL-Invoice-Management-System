<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/result.css') }}">
</head>
<body>
    <div class="container">
        <div class="invoice-container">
            <div class="invoice-header">
                <i class="fas fa-file-invoice-dollar icon-invoice"></i>
                <h1 class="mb-0">Invoice Processing Result</h1>
                <p class="mb-0 mt-2 opacity-75">COBOL Invoice Management System</p>
            </div>
            
            <div class="invoice-body">
                <div class="text-center mb-4">
                    <span class="status-badge">
                        <i class="fas fa-check-circle me-2"></i>
                        Processing Completed
                    </span>
                </div>

                <div class="result-card">
                    <div class="row">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-receipt text-primary"></i>
                        </div>
                        <div class="col-md-10">
                            @php
                                // Parse the COBOL output
                                $parts = explode('|', $output);
                                $product = trim(str_replace('Product:', '', $parts[0] ?? ''));
                                $total = trim(str_replace('Total:', '', $parts[1] ?? ''));
                                $tva = trim(str_replace('TVA (20%):', '', $parts[2] ?? ''));

                                // Normalize currency strings: remove any currency symbols/letters
                                // e.g. "$8,050.00" -> "8,050.00"; "Dh8,050.00" -> "8,050.00"
                                $total = preg_replace('/[^\d\.,\-]/', '', $total);
                                $tva = preg_replace('/[^\d\.,\-]/', '', $tva);
                            @endphp
                            
                            <div class="detail-item">
                                <span class="detail-label">
                                    <i class="fas fa-box me-2"></i>Product Name:
                                </span>
                                <span class="detail-value">{{ $product }}</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">
                                    <i class="fas fa-calculator me-2"></i>Subtotal:
                                </span>
                                <span class="detail-value">{{ $total }}</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">
                                    <i class="fas fa-percentage me-2"></i>TVA (20%):
                                </span>
                                <span class="detail-value">{{ $tva }}</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">
                                    <i class="fas fa-money-bill-wave me-2"></i>Final Amount:
                                </span>
                                <span class="detail-value text-success">
                                    @php
                                        // Calculate total with VAT
                                        // Remove thousands separators (commas) and cast to float
                                        $subtotalValue = (float) str_replace(',', '', $total);
                                        $tvaValue = (float) str_replace(',', '', $tva);
                                        $finalAmount = $subtotalValue + $tvaValue;
                                        // Format with Dh prefix for display
                                        echo  number_format($finalAmount, 2) . ' Dh';
                                    @endphp
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ url()->previous() }}" class="btn-back">
                        <i class="fas fa-arrow-left me-2"></i>
                        Create New Invoice
                    </a>
                </div>

                <div class="mt-4 pt-3 border-top text-center text-muted">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Processed by COBOL Invoice System | {{ date('Y-m-d H:i:s') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
