<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>ورود | دینو</title>
    <link rel="stylesheet" href="../css/login.css" />
  </head>
  <body>
    <main>
      <?php 
        include("./header.html")
      ?>
      <section id="login-section">
        <div id="login-box">
          <h2>ورود به حساب کاربری</h2>
          <p>برای دسترسی به گاراژ ماشین‌ها و خرید، وارد شوید</p>

          <form id="login-form">
            <label for="email">ایمیل</label>
            <input type="email" id="email" name="email" placeholder="ایمیل خود را وارد کنید" required />

            <label for="password">رمز عبور</label>
            <input type="password" id="password" name="password" placeholder="رمز عبور خود را وارد کنید" required />

            <button type="submit">ورود</button>
          </form>

          <div id="extras">
            <a href="#">رمز عبور خود را فراموش کرده‌اید؟</a>
            <p>حساب ندارید؟ <a href="#">ثبت‌نام کنید</a></p>
          </div>
        </div>
      </section>
    </main>
  </body>
</html>
