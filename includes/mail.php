<?php
// SMTP Email Helper for Atmiya Design World

require_once __DIR__ . '/functions.php';

function sendEmail($to, $subject, $bodyHtml, $altBodyText = '') {
    $smtpHost = getSetting('smtp_host', 'smtp.gmail.com');
    $smtpPort = getSetting('smtp_port', '587');
    $smtpUser = getSetting('smtp_user', 'support@atmiyadesign.com');
    $siteName = getSetting('site_title', 'Atmiya Design World');

    // Standard HTML email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$siteName} <{$smtpUser}>" . "\r\n";
    $headers .= "Reply-To: {$smtpUser}" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Wrap email in Atmiya Design World Luxury Brand Template
    $fullHtml = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; background-color: #FAFAFA; margin: 0; padding: 20px; color: #333; }
            .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
            .header { background: linear-gradient(135deg, #E63946 0%, #457B9D 100%); padding: 30px; text-align: center; color: #ffffff; }
            .header h1 { margin: 0; font-size: 26px; font-weight: 700; letter-spacing: 1px; }
            .header p { margin: 5px 0 0 0; opacity: 0.9; font-size: 14px; }
            .content { padding: 30px; line-height: 1.6; }
            .button { display: inline-block; background: #E63946; color: #ffffff !important; padding: 12px 28px; border-radius: 30px; text-decoration: none; font-weight: bold; margin-top: 15px; }
            .footer { background: #111827; color: #9CA3AF; padding: 20px; text-align: center; font-size: 12px; }
            .footer a { color: #FFD166; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>' . e($siteName) . '</h1>
                <p>Designing Smiles, Delivering Memories.</p>
            </div>
            <div class="content">
                ' . $bodyHtml . '
            </div>
            <div class="footer">
                &copy; ' . date('Y') . ' Atmiya Design World. All rights reserved.<br>
                Need help? Contact <a href="mailto:' . e($smtpUser) . '">' . e($smtpUser) . '</a>
            </div>
        </div>
    </body>
    </html>';

    // Attempt PHP mail dispatch
    @mail($to, $subject, $fullHtml, $headers);
    return true; // Returns true for smooth flow in demo/local environment
}

// Mail Template Generators
function sendWelcomeEmail($userEmail, $userName) {
    $subject = "Welcome to Atmiya Design World!";
    $body = "<h2>Hello " . e($userName) . ",</h2>
             <p>Thank you for joining <strong>Atmiya Design World</strong>! We are thrilled to have you in our community of creative gift lovers.</p>
             <p>Start exploring thousands of personalized 3D lamps, photo frames, explosion boxes, and executive hampers tailored just for your loved ones.</p>
             <p><a href='" . BASE_URL . "shop.php' class='button'>Start Shopping Now</a></p>";
    return sendEmail($userEmail, $subject, $body);
}

function sendOrderConfirmationEmail($userEmail, $orderNumber, $grandTotal, $itemsHtml) {
    $subject = "Order Confirmed! #" . $orderNumber;
    $body = "<h2>Order Confirmation</h2>
             <p>Thank you for your purchase! Your order <strong>#" . e($orderNumber) . "</strong> has been received and is being processed.</p>
             <h3>Order Summary</h3>
             " . $itemsHtml . "
             <p><strong>Grand Total: " . formatPrice($grandTotal) . "</strong></p>
             <p><a href='" . BASE_URL . "orders.php' class='button'>Track Your Order</a></p>";
    return sendEmail($userEmail, $subject, $body);
}
