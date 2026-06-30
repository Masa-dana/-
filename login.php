<?php
include 'db.php';
session_start();

$message = "";
$message_type = "";
$step = 1; // الخطوة الافتراضية: إدخال رقم الهاتف

// 1. استقبال رقم الهاتف وتوليد الرمز
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'send_otp') {
    $country_code = $_POST['country_code'];
    $phone_number = trim($_POST['phone']);
    $full_phone = $country_code . ltrim($phone_number, '0');

    if (!empty($phone_number)) {
        $otp_code = 1234; // الرمز الثابت للتجربة بعد إخفائه
        
        $_SESSION['auth_phone'] = $full_phone;
        $_SESSION['auth_otp'] = $otp_code;

        $message = "تم إرسال رمز التحقق بنجاح إلى الرقم: " . $full_phone;
        $message_type = "success";
        $step = 2; // الانتقال لخطوة إدخال الرمز
    } else {
        $message = "الرجاء إدخال رقم هاتف صحيح.";
        $message_type = "error";
        $step = 1;
    }
}

// 2. التحقق من الرمز الذي أدخله المستخدم
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'verify_otp') {
    $user_otp = trim($_POST['otp_digit']);
    
    if (isset($_SESSION['auth_otp']) && $user_otp == $_SESSION['auth_otp']) {
        $_SESSION['user_name'] = "عميل محلي"; 
        unset($_SESSION['auth_otp']);
        header("Location: index.php");
        exit();
    } else {
        $message = "رمز التحقق غير صحيح، يرجى المحاولة مرة أخرى.";
        $message_type = "error";
        $step = 2; 
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | شركة السيوري</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #faf7f2;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #3d3115;
        }

        .auth-container {
            background-color: #ffffff;
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(182, 138, 35, 0.06);
            border: 1px solid #ebdcc5;
            text-align: center;
            box-sizing: border-box;
        }

        .icon-wrapper {
            width: 70px;
            height: 70px;
            background-color: #f2ede4;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px auto;
        }

        .icon-wrapper i {
            font-size: 28px;
            color: #b68a23;
        }

        h2 {
            font-size: 24px;
            margin: 0 0 8px 0;
            color: #3d3115;
            font-weight: bold;
        }

        .subtitle {
            font-size: 14px;
            color: #6e6249;
            margin-bottom: 25px;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            text-align: right;
            direction: rtl;
        }
        .alert.success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        .alert.error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .form-group {
            text-align: right;
            margin-bottom: 20px;
        }

        /* توسيط كل شيء في قسم الـ OTP */
        .form-group.center-version {
            text-align: center !important;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #3d3115;
            margin-bottom: 12px;
        }

        .input-row {
            display: flex;
            gap: 10px;
            direction: ltr;
        }

        .phone-input {
            flex: 1;
            padding: 14px;
            background-color: #f2ede4;
            border: 1px solid #ebdcc5;
            border-radius: 8px;
            font-size: 15px;
            color: #3d3115;
            outline: none;
            transition: border-color 0.3s;
        }

        /* تنسيق الأربعة صناديق المنفصلة وتوسيطها */
        .otp-boxes-container {
            display: flex;
            justify-content: center;
            gap: 12px;
            direction: ltr;
            margin-bottom: 15px;
        }

        .otp-box {
            width: 50px;
            height: 55px;
            background-color: #f2ede4;
            border: 1px solid #ebdcc5;
            border-radius: 8px;
            font-size: 22px;
            font-weight: bold;
            color: #3d3115;
            text-align: center;
            outline: none;
            transition: all 0.3s;
        }

        .otp-box:focus {
            border-color: #b68a23;
            background-color: #ffffff;
            box-shadow: 0 0 5px rgba(182, 138, 35, 0.2);
        }

        .country-select {
            width: 95px;
            padding: 14px;
            background-color: #f2ede4;
            border: 1px solid #ebdcc5;
            border-radius: 8px;
            font-size: 14px;
            color: #3d3115;
            outline: none;
            cursor: pointer;
            text-align: center;
        }

        .phone-input:focus, .country-select:focus {
            border-color: #b68a23;
        }

        .hint-text {
            font-size: 12px;
            color: #9c8e73;
            margin-top: 6px;
            text-align: right;
            direction: rtl;
        }
        
        .hint-text.center-text {
            text-align: center !important;
        }

        .btn-submit {
            width: 100%;
            background-color: #b68a23;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background-color: #946f19;
        }

        .divider {
            position: relative;
            margin: 30px 0;
            text-align: center;
        }

        .divider::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: #ebdcc5;
            z-index: 1;
        }

        .divider span {
            position: relative;
            background-color: #ffffff;
            padding: 0 15px;
            color: #9c8e73;
            font-size: 13px;
            z-index: 2;
        }

        .btn-guest {
            width: 100%;
            background-color: transparent;
            color: #6e6249;
            border: 1px solid #ebdcc5;
            padding: 14px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            box-sizing: border-box;
            transition: all 0.3s;
        }

        .btn-guest:hover {
            background-color: #f2ede4;
            color: #3d3115;
            border-color: #9c8e73;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="icon-wrapper">
        <i class="fa-solid <?php echo ($step == 1) ? 'fa-phone-flip' : 'fa-shield-halved'; ?>"></i>
    </div>

    <h2><?php echo ($step == 1) ? 'مرحباً بك' : 'تأكيد الرمز'; ?></h2>
    <div class="subtitle"><?php echo ($step == 1) ? 'أدخل رقم هاتفك للمتابعة' : 'يرجى إدخال رمز التحقق المرسل لك'; ?></div>

    <?php if(!empty($message)): ?>
        <div class="alert <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if($step == 1): ?>
        <!-- خطوة 1: إدخال الهاتف -->
        <form action="login.php" method="POST">
            <input type="hidden" name="action" value="send_otp">
            <div class="form-group">
                <label>رقم الهاتف</label>
                <div class="input-row">
                    <select name="country_code" class="country-select">
                        <option value="+972">IL +972</option>
                        <option value="+970">PS +970</option>
                    </select>
                    <input type="tel" name="phone" class="phone-input" placeholder="59 123 4567" required>
                </div>
                <div class="hint-text">سنرسل لك رمز التحقق عبر واتساب</div>
            </div>
            <button type="submit" class="btn-submit">
                إرسال الرمز <i class="fa-solid fa-arrow-left"></i>
            </button>
        </form>
    <?php else: ?>
        <!-- خطوة 2: الصناديق الـ 4 المنفصلة والموسطة بالكامل -->
        <form action="login.php" method="POST" id="otpForm">
            <input type="hidden" name="action" value="verify_otp">
            <input type="hidden" name="otp_digit" id="final_otp">

            <div class="form-group center-version">
                <label>رمز التحقق (OTP)</label>
                
                <div class="otp-boxes-container">
                    <input type="text" class="otp-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off">
                    <input type="text" class="otp-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off">
                    <input type="text" class="otp-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off">
                    <input type="text" class="otp-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off">
                </div>
                <div class="hint-text center-text">أدخل الرمز المكون من 4 أرقام لتأكيد الهوية</div>
            </div>
            <button type="submit" class="btn-submit" style="background-color: #2e7d32;">
                تأكيد الدخول <i class="fa-solid fa-circle-check"></i>
            </button>
        </form>

        <!-- كود سكريبت ذكي للتنقل التلقائي بين الصناديق عند الكتابة وتجميع الرقم -->
        <script>
        const inputs = document.querySelectorAll('.otp-box');
        const finalOtpInput = document.getElementById('final_otp');
        const form = document.getElementById('otpForm');

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if (e.target.value.length > 0 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                updateFinalOtp();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && e.target.value.length === 0 && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        </script>
    <?php endif; ?>

    <div class="divider">
        <span>أو</span>
    </div>

    <a href="index.php" class="btn-guest">المتابعة كزائر</a>
</div>

</body>
</html>