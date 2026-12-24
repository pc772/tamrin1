
<?php

require_once __DIR__ . '/includes/init.php';

// ساخت شیء اعتبارسنجی
$validator = new Validator();

// متغیرهای فرم
$name = '';
$email = '';
$password = '';
$confirm = '';
$gender = '';
$interests = [];

// علاقه مندی های مجاز
$allowedInterests = [
    'programming',
    'sports',
    'music'
];

// اگر فرم ارسال شده باشد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // دریافت اطلاعات فرم
    $name = post_text('name');
    $email = post_text('email');
    $password = post_text('password', false);
    $confirm = post_text('confirm', false);
    $gender = post_text('gender');
    $interests = post_list('interests');

    // بررسی نام
    $validator->length(
        'name',
        $name,
        3,
        50,
        'نام باید بین ۳ تا ۵۰ نویسه باشد'
    );

    // بررسی ایمیل
    $validator->email(
        'email',
        $email,
        'ایمیل معتبر نیست'
    );

    // بررسی رمز عبور
    $validator->check(
        'password',
        mb_strlen($password) >= 8 &&
        preg_match('/[A-Za-z]/', $password) &&
        preg_match('/[0-9]/', $password),
        'رمز باید حداقل ۸ نویسه و شامل حرف انگلیسی و عدد باشد'
    );

    // بررسی تکرار رمز
    $validator->check(
        'confirm',
        $password === $confirm,
        'تکرار رمز با رمز عبور برابر نیست'
    );

    // بررسی جنسیت
    $validator->inList(
        'gender',
        $gender,
        ['male', 'female'],
        'جنسیت را انتخاب کنید'
    );

    // بررسی علاقه مندی ها
    $validator->check(
        'interests',
        count($interests) >= 1 &&
        count(array_diff($interests, $allowedInterests)) === 0,
        'حداقل یک علاقه مندی معتبر انتخاب کنید'
    );

    // بررسی پذیرش قوانین
    $validator->check(
        'agree',
        isset($_POST['agree']),
        'باید قوانین را قبول کنید'
    );

    // اگر خطایی وجود نداشت
    if (!$validator->hasErrors()) {

        $success = true;

    } else {

        $success = false;

    }

} else {

    $success = false;

}


// عنوان صفحه
$pageTitle = 'ثبت نام';

require __DIR__ . '/includes/header.php';

?>

<h1>فرم ثبت نام</h1>

<?php if ($success): ?>

    <div class="success">
        ثبت نام با موفقیت انجام شد.

        <p>نام: <?php echo e($name); ?></p>

        <p>ایمیل: <?php echo e($email); ?></p>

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

        <?php foreach ($interests as $interest): ?>

            <p><?php echo e($interest); ?></p>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<form method="post" novalidate>

    <div class="field">

        <label for="name">نام</label>

        <input type="text" id="name" name="name"
               value="<?php echo e($name); ?>">

        <?php show_error($validator->error('name')); ?>

    </div>


    <div class="field">

        <label for="email">ایمیل</label>

        <input type="email" id="email" name="email"
               value="<?php echo e($email); ?>">

        <?php show_error($validator->error('email')); ?>

    </div>


    <div class="field">

        <label for="password">رمز عبور</label>

        <input type="password" id="password" name="password">

        <?php show_error($validator->error('password')); ?>

    </div>


    <div class="field">

        <label for="confirm">تکرار رمز عبور</label>

        <input type="password" id="confirm" name="confirm">

        <?php show_error($validator->error('confirm')); ?>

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

        <?php show_error($validator->error('gender')); ?>

    </div>


    <div class="field">

        <label>علاقه مندی ها</label>

        <label>
            <input type="checkbox" name="interests[]"
                   value="programming"
                <?php if (in_array('programming', $interests)) echo 'checked'; ?>>
            برنامه نویسی
        </label>

        <label>
            <input type="checkbox" name="interests[]"
                   value="sports"
                <?php if (in_array('sports', $interests)) echo 'checked'; ?>>
            ورزش
        </label>

        <label>
            <input type="checkbox" name="interests[]"
                   value="music"
                <?php if (in_array('music', $interests)) echo 'checked'; ?>>
            موسیقی
        </label>

        <?php show_error($validator->error('interests')); ?>

    </div>


    <div class="field">

        <label>
            <input type="checkbox" name="agree" value="yes">
            قوانین را می پذیرم
        </label>

        <?php show_error($validator->error('agree')); ?>

    </div>


    <button type="submit">ثبت نام</button>

</form>


<?php require __DIR__ . '/includes/footer.php'; ?>
