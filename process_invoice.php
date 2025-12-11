<?php
// Invoice Processing with Discount System

class InvoiceCalculator {
    // Discount calculation function
    public static function calculateDiscount($quantity, $unitPrice) {
        $discountPercentage = 0;
        $freeItems = 0;
        
        // Discount rules as per requirements
        if ($quantity > 50) {
            // 5 free items for every 30 items
            $freeItems = floor($quantity / 30) * 5;
        }
        
        // Percentage discount
        if ($quantity > 20) {
            $discountPercentage = 10;
        } else if ($quantity > 10) {
            $discountPercentage = 2;
        }

        // Calculate totals
        $itemSubtotal = $quantity * $unitPrice;
        $discountAmount = ($itemSubtotal * $discountPercentage) / 100;
        $freeItemsValue = $freeItems * $unitPrice;
        $totalDiscount = $discountAmount + $freeItemsValue;
        $finalPrice = $itemSubtotal - $totalDiscount;

        return [
            'quantity' => $quantity,
            'unitPrice' => $unitPrice,
            'subtotal' => $itemSubtotal,
            'discountPercentage' => $discountPercentage,
            'discountAmount' => $discountAmount,
            'freeItems' => $freeItems,
            'freeItemsValue' => $freeItemsValue,
            'totalDiscount' => $totalDiscount,
            'finalPrice' => $finalPrice
        ];
    }
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $customerName = htmlspecialchars($_POST['customer_name'] ?? '');
    $customerEmail = htmlspecialchars($_POST['customer_email'] ?? '');
    $customerPhone = htmlspecialchars($_POST['customer_phone'] ?? '');
    
    // Get items data from JSON
    $itemsData = json_decode($_POST['items_data'] ?? '[]', true);
    
    // Validate
    if (empty($customerName) || empty($customerEmail)) {
        die("Error: Customer name and email are required.");
    }
    
    if (empty($itemsData)) {
        die("Error: No items added to invoice.");
    }
    
    // Calculate invoice totals with discounts
    $invoiceItems = [];
    $subtotal = 0;
    $totalDiscount = 0;
    $totalFreeItems = 0;
    
    foreach ($itemsData as $item) {
        $name = htmlspecialchars($item['name']);
        $price = floatval($item['price']);
        $quantity = intval($item['quantity']);
        
        // Calculate discount for this item
        $discountData = InvoiceCalculator::calculateDiscount($quantity, $price);
        
        $invoiceItems[] = [
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'discountData' => $discountData
        ];
        
        $subtotal += $discountData['subtotal'];
        $totalDiscount += $discountData['totalDiscount'];
        $totalFreeItems += $discountData['freeItems'];
    }
    
    // Calculate tax and grand total
    $taxRate = 0.15; // 15% tax
    $tax = ($subtotal - $totalDiscount) * $taxRate;
    $grandTotal = $subtotal - $totalDiscount + $tax;
    
    // Generate invoice number
    $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $invoiceDate = date('F j, Y');
    
    // Display the invoice
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice - ABC Shop</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f5f5f5;
                padding: 20px;
            }
            .invoice-container {
                max-width: 1000px;
                margin: 0 auto;
                background: white;
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
            }
            .invoice-header {
                text-align: center;
                margin-bottom: 40px;
                padding-bottom: 20px;
                border-bottom: 3px solid #FFD700;
            }
            .invoice-title {
                font-size: 2.5rem;
                color: #0A2342;
                margin-bottom: 10px;
            }
            .customer-info {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 30px;
            }
            .invoice-table {
                width: 100%;
                border-collapse: collapse;
                margin: 30px 0;
            }
            .invoice-table th, .invoice-table td {
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }
            .invoice-table th {
                background: #0A2342;
                color: white;
            }
            .invoice-totals {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 8px;
                margin-top: 30px;
            }
            .total-row {
                display: flex;
                justify-content: space-between;
                padding: 10px 0;
                border-bottom: 1px dashed #ddd;
            }
            .grand-total {
                font-size: 1.5rem;
                font-weight: bold;
                color: #B91C1C;
                margin-top: 15px;
            }
            .discount-badge {
                background: #059669;
                color: white;
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 0.8rem;
                margin-left: 5px;
            }
            .print-btn {
                background: #FFD700;
                color: #000;
                border: none;
                padding: 15px 30px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 1rem;
                margin-top: 20px;
                display: inline-block;
            }
        </style>
    </head>
    <body>
        <div class="invoice-container">
            <div class="invoice-header">
                <h1 class="invoice-title">INVOICE</h1>
                <p>ABC Luxury Shop</p>
                <p>Invoice #: <?php echo $invoiceNumber; ?></p>
                <p>Date: <?php echo $invoiceDate; ?></p>
            </div>
            
            <div class="customer-info">
                <h3>Customer Information</h3>
                <p><strong>Name:</strong> <?php echo $customerName; ?></p>
                <p><strong>Email:</strong> <?php echo $customerEmail; ?></p>
                <p><strong>Phone:</strong> <?php echo $customerPhone ?: 'N/A'; ?></p>
            </div>
            
            <div style="background: #059669; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <i class="fas fa-tag"></i> <strong>Discount Policy Applied:</strong>
                <div style="margin-top: 5px;">
                    • Quantity > 10: 2% Discount<br>
                    • Quantity > 20: 10% Discount<br>
                    • Quantity > 50: 5 free items per 30 items
                </div>
            </div>
            
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Discount</th>
                        <th>Final Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoiceItems as $item): ?>
                        <?php $discount = $item['discountData']; ?>
                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <?php echo $item['quantity']; ?>
                                <?php if ($discount['freeItems'] > 0): ?>
                                    <span class="discount-badge">+<?php echo $discount['freeItems']; ?> free</span>
                                <?php endif; ?>
                            </td>
                            <td>Rs. <?php echo number_format($discount['subtotal'], 2); ?></td>
                            <td>
                                <?php if ($discount['totalDiscount'] > 0): ?>
                                    <span style="color: #059669;">
                                        Rs. <?php echo number_format($discount['totalDiscount'], 2); ?>
                                        <?php if ($discount['discountPercentage'] > 0): ?>
                                            <br><small>(<?php echo $discount['discountPercentage']; ?>% off)</small>
                                        <?php endif; ?>
                                    </span>
                                <?php else: ?>
                                    Rs. 0.00
                                <?php endif; ?>
                            </td>
                            <td>Rs. <?php echo number_format($discount['finalPrice'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="invoice-totals">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>Rs. <?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="total-row">
                    <span>Total Discount:</span>
                    <span style="color: #059669;">- Rs. <?php echo number_format($totalDiscount, 2); ?></span>
                </div>
                <div class="total-row">
                    <span>Free Items Value:</span>
                    <span style="color: #059669;">- Rs. <?php echo number_format($totalFreeItems * $invoiceItems[0]['price'], 2); ?></span>
                </div>
                <div class="total-row">
                    <span>Tax (15%):</span>
                    <span>Rs. <?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="total-row grand-total">
                    <span>Grand Total:</span>
                    <span>Rs. <?php echo number_format($grandTotal, 2); ?></span>
                </div>
            </div>
            
            <button class="print-btn" onclick="window.print()">
                <i class="fas fa-print"></i> Print Invoice
            </button>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
                <p>Thank you for shopping with ABC Luxury Shop!</p>
                <p><strong>Terms:</strong> Payment due within 30 days. Late payments subject to 5% interest.</p>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    // Redirect to form if accessed directly
    header('Location: invoice.html');
    exit();
}
?>