
<?php
$errors = [];

$name = '';
$email = '';
$gender = '';

$selected = [];
$success = false;

// علاقه مندی های مجاز
$interests = [
    'programming' => 'برنامه نویسی',
    'sports' => 'ورزش',
    'music' => 'موسیقی'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $selected = $_POST['interests'] ?? [];

    if (!is_array($selected)) {
        $selected = [];
    }

    // بررسی نام
    if ($name === '') {
        $errors['name'] = 'نام را وارد کنید';
    } elseif (mb_strlen($name) < 3 || mb_strlen($name) > 50) {
        $errors['name'] = 'نام باید بین ۳ تا ۵۰ نویسه باشد';
    }

    // بررسی ایمیل
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'ایمیل معتبر نیست';
    }

    // بررسی رمز عبور
    if (mb_strlen($password) < 8) {
        $errors['password'] = 'رمز باید حداقل ۸ نویسه باشد';
    } elseif (!preg_match('/[A-Za-z]/', $password) ||
              !preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'رمز باید شامل حرف انگلیسی و عدد باشد';
    }

    // بررسی تکرار رمز
    if ($confirm !== $password) {
        $errors['confirm'] = 'تکرار رمز با رمز عبور برابر نیست';
    }

    // بررسی جنسیت
    if ($gender !== 'male' && $gender !== 'female') {
        $errors['gender'] = 'جنسیت را انتخاب کنید';
    }

    // بررسی علاقه مندی ها
    if (count($selected) < 1) {
        $errors['interests'] = 'حداقل یک علاقه مندی انتخاب کنید';
    } elseif (count(array_diff($selected, array_keys($interests))) > 0) {
        $errors['interests'] = 'انتخاب شما معتبر نیست';
    }

    // بررسی قوانین
    if (!isset($_POST['agree'])) {
        $errors['agree'] = 'باید قوانین را قبول کنید';
    }

    if (count($errors) === 0) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ثبت نام</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav>
    <a href="index.php">صفحه اصلی</a>
    <a href="add_news.php">ثبت خبر</a>
    <a href="register.php">ثبت نام</a>
</nav>

<div class="container">

    <h1>فرم ثبت نام</h1>

    <?php if ($success): ?>

        <div class="success">
            ثبت نام با موفقیت انجام شد.
            <p>نام: <?php echo htmlspecialchars($name); ?></p>
            <p>ایمیل: <?php echo htmlspecialchars($email); ?></p>
            <p>
                جنسیت:
                <?php
                if ($gender === 'male') {
                    echo 'مرد';
                } else {
                    echo 'زن';
                }
                ?>
            </p>

            <p>علاقه مندی ها:</p>

            <?php foreach ($selected as $key): ?>
                <p>
                    <?php echo htmlspecialchars($interests[$key]); ?>
                </p>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>


    <form method="post" novalidate>

        <div class="field">
            <label>نام</label>
            <input type="text" name="name"
                   value="<?php echo htmlspecialchars($name); ?>">

            <?php if (isset($errors['name'])): ?>
                <span class="error">
                    <?php echo $errors['name']; ?>
                </span>
            <?php endif; ?>
        </div>


        <div class="field">
            <label>ایمیل</label>
            <input type="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>">

            <?php if (isset($errors['email'])): ?>
                <span class="error">
                    <?php echo $errors['email']; ?>
                </span>
            <?php endif; ?>
        </div>


        <div class="field">
            <label>رمز عبور</label>
            <input type="password" name="password">

            <?php if (isset($errors['password'])): ?>
                <span class="error">
                    <?php echo $errors['password']; ?>
                </span>
            <?php endif; ?>
        </div>


        <div class="field">
            <label>تکرار رمز عبور</label>
            <input type="password" name="confirm">

            <?php if (isset($errors['confirm'])): ?>
                <span class="error">
                    <?php echo $errors['confirm']; ?>
                </span>
            <?php endif; ?>
        </div>


        <div class="field">
            <label>جنسیت</label>

            <label>
                <input type="radio" name="gender" value="male"
                    <?php if ($gender === 'male') echo 'checked'; ?>>
                مرد
            </label>

            <label>
                <input type="radio" name="gender" value="female"
                    <?php if ($gender === 'female') echo 'checked'; ?>>
                زن
            </label>

            <?php if (isset($errors['gender'])): ?>
                <span class="error">
                    <?php echo $errors['gender']; ?>
                </span>
            <?php endif; ?>
        </div>


        <div class="field">
            <label>علاقه مندی ها</label>

            <div class="options">
                <?php foreach ($interests as $key => $label): ?>

                    <label>
                        <input type="checkbox"
                               name="interests[]"
                               value="<?php echo $key; ?>"
                            <?php
                            if (in_array($key, $selected)) {
                                echo 'checked';
                            }
                            ?>>
                        <?php echo $label; ?>
                    </label>

                <?php endforeach; ?>
            </div>

            <?php if (isset($errors['interests'])): ?>
                <span class="error">
                    <?php echo $errors['interests']; ?>
                </span>
            <?php endif; ?>
        </div>


        <div class="field">
            <label>
                <input type="checkbox" name="agree" value="yes">
                قوانین را می پذیرم
            </label>

            <?php if (isset($errors['agree'])): ?>
                <span class="error">
                    <?php echo $errors['agree']; ?>
                </span>
            <?php endif; ?>
        </div>


        <button type="submit">ثبت نام</button>

    </form>

</div>

</body>
</html>
