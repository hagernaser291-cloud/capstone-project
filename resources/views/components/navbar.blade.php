
<header class="navbar">

    <!-- اسم المنصة -->
    <a href="{{ route('capstone.home') }}" class="logo">
        <span>Ca</span>pstone
    </a>

    <!-- روابط التنقل -->
    <nav class="nav-links" aria-label="التنقل الرئيسي">

        <a href="{{ route('capstone.home') }}"
           class="{{ request()->routeIs('capstone.home') ? 'active' : '' }}">

            الرئيسية

        </a>

        <a href="{{ route('capstone.about') }}"
           class="{{ request()->routeIs('capstone.about') ? 'active' : '' }}">

            حول المنصة

        </a>

    </nav>

    <!-- أزرار الحساب -->
    <div class="nav-actions">

        <a href="{{ route('ui.login') }}"
           class="login-btn">

            تسجيل الدخول

        </a>

        <a href="{{ route('ui.register') }}"
           class="register-btn">

            إنشاء حساب

        </a>

    </div>

</header>
