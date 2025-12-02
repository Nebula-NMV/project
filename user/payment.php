<?php
session_start();
require __DIR__ . "/../vendor/autoload.php";
require __DIR__ . "/../system/connect.php";
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

$user_id = $_SESSION['user_id'] ; 
// $user_id =  7;
$order_id = intval($_GET['order_id'] );
// echo $user_id;

if (!$order_id) {
    die("❌ ไม่พบหมายเลขคำสั่งซื้อ");
    header("Location: ./cart.php");
    exit;
}

$sql = "SELECT o.*, s.shop_name FROM orders o
        INNER JOIN shop s ON o.shop_id = s.shop_id
        WHERE o.order_id = $order_id AND o.user_id = $user_id";
$res = $connect->query($sql);
$order = $res->fetch_assoc();

if (!$order) {
    die("❌ ไม่พบคำสั่งซื้อที่ถูกต้องสำหรับผู้ใช้รายนี้");
        header("Location: ./cart.php");
        exit;

}

$sql_user = "SELECT email FROM member WHERE user_id = $user_id";
$res_user = $connect->query($sql_user);
$user = $res_user->fetch_assoc();
$user_email = $user['email'] ?? null;

// The key change is here: add the 'receipt_email' parameter to the PaymentIntent creation.
$paymentIntent = \Stripe\PaymentIntent::create([
    'amount' => intval($order['total_price'] * 100),
    'currency' => 'thb',
    'payment_method_types' => ['promptpay'],
    'receipt_email' => $user_email,
    'metadata' => [
        'order_id' => $order_id,
        'user_id' => $user_id
    ]
]);



$clientSecret = $paymentIntent->client_secret;
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ชำระเงิน — PromptPay (Stripe)</title>
    <script src="https://js.stripe.com/v3/"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-header {
            background-color: #0d6efd;
            color: white;
        }

        .btn-custom {
            background-color: #6772e5;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #5560c5;
            color: white;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header text-center py-4">
                        <h1 class="h3 fw-bold mb-0">ชำระเงินด้วย PromptPay</h1>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="card mb-4 bg-light border-0">
                            <div class="card-body">
                                <h2 class="h5 mb-3 fw-bold"><i class="fas fa-file-invoice me-2"></i>รายละเอียดคำสั่งซื้อ</h2>
                                <ul class="list-unstyled mb-0">
                                    <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span class="text-muted">หมายเลขออเดอร์:</span>
                                        <strong class="text-primary">#<?= $order_id ?></strong>
                                    </li>
                                    <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span class="text-muted">ร้านค้า:</span>
                                        <span class="fw-bold"><?= htmlspecialchars($order['shop_name']) ?></span>
                                    </li>
                                    <li class="d-flex justify-content-between align-items-center py-2">
                                        <span class="h5 fw-bold text-muted">ยอดชำระ:</span>
                                        <span class="h4 fw-bold text-danger"><?= number_format($order['total_price'], 2) ?> บาท</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <h2 class="h5 mb-3 fw-bold"><i class="fas fa-qrcode me-2"></i>สแกนเพื่อชำระเงิน</h2>
                        <div id="payment-element" class="card shadow-sm p-3 mb-4">
                        </div>

                        <button id="submit-button" class="btn btn-custom w-100 btn-lg shadow-sm">
                            <span id="button-text">ชำระด้วย PromptPay</span>
                            <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const stripe = Stripe('pk_live_51Rq57RR8tsjQnmByOvSw1iMCYs6gE3tqci8BMaXiDZZ5dPmxh3dGEUaJ4RNCzcOOs5JSB631inUfh0iQsNjEJtfL00PWNlv8vE');
        const elements = stripe.elements({
            clientSecret: '<?= $clientSecret ?>'
        });
        const userEmail = '<?= $user_email ?>'; // ดึงอีเมลจาก PHP

        const paymentElement = elements.create('payment', {
            fields: {
                billingDetails: {
                    name: 'never', // ไม่แสดงฟิลด์ชื่อ
                    email: 'never', // ไม่แสดงฟิลด์อีเมล
                }
            }
        });
        paymentElement.mount('#payment-element');

        const button = document.getElementById('submit-button');
        const buttonText = document.getElementById('button-text');
        const spinner = document.getElementById('spinner');

        button.addEventListener('click', async () => {
            button.disabled = true;
            buttonText.textContent = 'กำลังดำเนินการ...';
            spinner.classList.remove('d-none');

            const {
                error
            } = await stripe.confirmPayment({
                elements,
                confirmParams: {
                    return_url: 'http://localhost/market1/user/confirm_payment.php?order_id=<?= $order_id ?>',
                    payment_method_data: {
                        billing_details: {
                            name: 'ลูกค้า',
                            email: userEmail // ส่งอีเมลไปในขั้นตอนนี้
                        }
                    }
                },
            });

            if (error) {
                alert('เกิดข้อผิดพลาด: ' + error.message);
                button.disabled = false;
                buttonText.textContent = 'ชำระด้วย PromptPay';
                spinner.classList.add('d-none');
            }
        });
    </script>

</body>

</html>