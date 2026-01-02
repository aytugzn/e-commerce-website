<?php
session_start();

include('index-components/navbar.php');

$formType = 'login';

if (isset($_GET['form']) && $_GET['form'] == 'register') {
    $formType = 'register';
}

if ($formType == 'login') {
    $pageTitle = 'Giriş Yapın';
    $formAction = 'handlers/login-handler.php';
} else {
    $pageTitle = 'Hesap Oluşturun';
    $formAction = 'handlers/register-handler.php';
}

$errorClass = '';
$passwordErrorClass = '';
$phoneErrorClass = '';

if (isset($_SESSION['login_error'])) {
    $errorClass = 'input-error';
}

if (isset($_SESSION['password_error'])) {
    $passwordErrorClass = 'input-error';
}

if (isset($_SESSION['phone_error'])) {
    $phoneErrorClass = 'input-error';
}
?>

<div class='account-card'>
    <img src='./assets/account-image.png' class='account-image' draggable="false" />

    <div class='card-wrapper'>
        <h2 class='account-header'><?php echo $pageTitle; ?></h2>

        <?php
        if ($formType == 'login') {
        ?>
            <form method='POST' action='<?php echo $formAction; ?>' class='card-inputs'>
                <div class='login-inputs'>

                    <?php
                    if (isset($_GET['redirect'])) {
                        $redirectUrl = $_GET['redirect'];
                        echo "<input type='hidden' name='redirect' value='$redirectUrl'>";
                    }
                    ?>

                    <label class='account-label' for='email'>Email</label>
                    <input type='email' name='email' id='email' class='input <?php echo $errorClass; ?>' />

                    <label class="account-label" for='password'>Şifre</label>
                    <input type='password' name='password' id='password' class='input <?php echo $errorClass; ?>' required />
                </div>

                <div class="loginbtn-wrapper">
                    <button type="submit" class="btn btn-checkout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                            <path fill-rule="evenodd" d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                        </svg>
                        <span>Giriş Yap</span>
                    </button>
                </div>

                <hr />

                <a href="account.php?form=register" class="btn btn-addcart">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-plus" viewBox="0 0 16 16">
                        <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H1s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C9.516 10.68 8.289 10 6 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                        <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5" />
                    </svg>
                    <span>Yeni Hesap Oluştur</span>
                </a>

            </form>

        <?php
        } else {
        ?>
            <form method='POST' action='<?php echo $formAction; ?>' class='card-inputs'>

                <div class='register-inputs'>

                    <div class='name'>
                        <label class='account-label' for='first_name'>Ad
                            <input type='text' name='first_name' id='first_name' class='input' required />
                        </label>

                        <label class="account-label" for='last_name'>Soyad
                            <input type='text' name='last_name' id='last_name' class='input' required />
                        </label>
                    </div>

                    <label class='account-label' for='email'>Email
                        <input type='email' name='email' id='email' class='input' required />
                    </label>

                    <label class='account-label' for='password_reg'>Şifre
                        <input type='password' name='password_reg' id='password_reg' class='input <?php echo $passwordErrorClass; ?>' required />
                    </label>

                    <label class='account-label' for='password_regre'>Şifre Tekrar
                        <input type='password' name='password_regre' id='password_regre' class='input <?php echo $passwordErrorClass; ?>' required />
                    </label>

                    <label class="account-label" for='phone_number'>Telefon Numarası
                        <input type='tel' name='phone_number' id='phone_number' class='input <?php echo $phoneErrorClass; ?>' required />
                    </label>
                </div>

                <div class="loginbtn-wrapper">
                    <button type="submit" class="btn btn-checkout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-plus" viewBox="0 0 16 16">
                            <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H1s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C9.516 10.68 8.289 10 6 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                            <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5" />
                        </svg>
                        <span>Kayıt Ol</span>
                    </button>
                </div>

                <hr />

                <a href="account.php?form=login" class="btn btn-addcart">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                        <path fill-rule="evenodd" d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                    </svg>
                    <span>Zaten hesabın var mı? Giriş Yap</span>
                </a>

            </form>
        <?php } ?>

    </div>
</div>