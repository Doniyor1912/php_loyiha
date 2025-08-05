<header class="header">
    <div class="header__wrapper _wrapper">
        <div class="header__content">
            <div class="header__container">
                <picture><img src="{{ asset('images/logo.png') }}" class="header__logo"></picture>
                <div class="header__main">
                    <div class="header__title">
                        WORLDWIDE OIL PORTAL
                    </div>
                    <form action="" method="get" class="header__search-forms">
                        <input type="search" name="search" placeholder="Search">
                    </form>
                    <nav class="header__menu">
                        <ul class="header__list">
                            <li class="header__item miniSel"><a href="{{ route('index') }}" class="header__link selector">Home</a></li>
                            <div class="hiddenMenu hiddenMenu_1">
                                <li class="header__item hide"><a href="{{ route('about') }}" class="header__link">About us</a></li>
                            </div>
                            <li class="header__item miniSel"><a href="#" class="header__link selector">Sale</a></li>
                            <div class="hiddenMenu hiddenMenu_2">
                                <li class="header__item hide"><a href="#" class="header__link">Equipment for Sale</a></li>
                                <li class="header__item hide"><a href="#" class="header__link">Business for Sale</a></li>
                            </div>
                            <li class="header__item"><a href="#" class="header__link">Rent</a></li>
                            <li class="header__item"><a href="{{ route('service') }}" class="header__link">Service</a></li>
                            <li class="header__item"><a href="#" class="header__link">Tender</a></li>
                            <li class="header__item"><a href="#" class="header__link">Auction</a></li>
                            <li class="header__item"><a href="#" class="header__link">Stocks</a></li>
                            <li class="header__item"><a href="#" class="header__link">Investments</a></li>
                            <li class="header__item miniSel"><a href="#" class="header__link selector">Job portal</a></li>
                            <div class="hiddenMenu hiddenMenu_3">
                                <li class="header__item hide"><a href="#" class="header__link">Job</a></li>
                                <li class="header__item hide"><a href="#" class="header__link">Freelance</a></li>
                            </div>
                            <li class="header__item"><a href="#" class="header__link">News</a></li>
                            <li class="header__item"><a href="#" class="header__link">Branches</a></li>
                            <li class="header__item miniSel"><a href="#" class="header__link selector">Partnership</a></li>
                            <div class="hiddenMenu hiddenMenu_4">
                                <li class="header__item hide"><a href="#" class="header__link">My links</a></li>
                                <li class="header__item hide"><a href="#" class="header__link">Results</a></li>
                                <li class="header__item hide"><a href="#" class="header__link">About the program</a></li>
                            </div>
                            <li class="header__item"><a href="#" class="header__link">Contacts</a></li>
                            <li class="header__item"><a href="#" class="header__link">Forum</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- <div class="header__user user">
                <a href="#" class="user__button">
                    <picture><source srcset="{{ asset('images/icons/icons.svg#user') }}" type="image/webp"><img src="images/icons/icons.svg"></picture>
                </a>
            </div>
            <div class="header__burger burger">
                <div class="burger__button">
                    <picture><source srcset="{{ asset('images/icons/icons.svg#burger') }}" type="image/webp"><img src="{{ asset('images/icons/icons.svg') }}"></picture>
                </div>
                <ul class="burger__list">
                    <li class="burger__item"><a href="#" class="burger__link">Home</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">About us</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Equipment for sale</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Business for sale</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Rent</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Service</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Tender</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Auction</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Stocks</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Investments</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Job</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Freelance</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">News</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Branches</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Contacts</a></li>
                    <li class="burger__item"><a href="#" class="burger__link">Forum</a></li>
                </ul>
            </div> -->
        </div>
        <div class="header__info">
            <div class="header__toggle-buttons">
                <div class="header__language-picker">
                    <div class="header__current-language selector">
                        <i class="flag-GB"></i> EN
                    </div>
                    <div class="header__language-list">
                        <a href="#" class="lang"><i class="flag-GB"></i> EN</a>
                        <a href="#" class="lang"><i class="flag-AE"></i> AR</a>
                        <a href="#" class="lang"><i class="flag-FR"></i> FR</a>
                        <a href="#" class="lang"><i class="flag-RU"></i> RU</a>
                    </div>
                </div>
                <div class="header__account-buttons">
                    <a href="{{ route('login') }}" class="header__acount-link">Login</a>
                    <span class="header__line">|</span>
                    <div class="header__acount-link selector">Register</div>
                    <div class="header__account-content">
                        <a href="{{ route('register') }}" class="aact User">User</a>
                        <a href="{{ route('register_comp') }}" class="aact Comapny">Company</a>
                    </div>
                </div>
            </div>
            <div class="header__text">
                <div class="header__info-word">
                    REGISTERED
                </div>
                <div class="header__statistics">
                    Companies: 20 from 9 countries<br>Users: 48 from 13 countries<br>Online: 1
                </div>
            </div>
        </div>
    </div>
</header>
