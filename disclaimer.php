<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — Карьерный апгрейд и стратегии роста
    </title>

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect x='20' y='20' width='60' height='60' rx='10' fill='%23EF233C'/><path d='M35 65 L50 35 L65 65' stroke='white' stroke-width='6' fill='none'/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="style.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

    <header class="header" id="header">
        <div class="container">
            <nav class="nav">
                <a href="./#hero" class="logo">
                    <span class="logo__dot"></span>
                    <?= $domainTitle ?>
                </a>

                <ul class="menu">
                    <li><a href="./#hero" class="menu__link">Главная</a></li>
                    <li><a href="./#strategy" class="menu__link">Стратегия</a></li>
                    <li><a href="./#services" class="menu__link">Услуги</a></li>
                    <li><a href="./#reviews" class="menu__link">Отзывы</a></li>
                    <li><a href="./#blog" class="menu__link">Блог</a></li>
                </ul>

                <a href="./#contact" class="btn btn--header">
                    <span>Связаться</span>
                    <i data-lucide="arrow-up-right"></i>
                </a>

                <button class="burger" aria-label="Menu">
                    <span></span>
                </button>
            </nav>
        </div>
    </header>

<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-up">Отказ от ответственности (Дисклеймер)</h1>

            <p data-aos="fade-up" data-aos-delay="100">
                <strong>Общая информация:</strong> Все материалы, статьи, кейсы и стратегии,
                опубликованные на платформе <strong><?= $domainTitle ?></strong>, носят исключительно
                информационно-ознакомительный характер. Они представляют собой решения, которые меняют правила игры в теории, 
                но не должны рассматриваться как персональная юридическая рекомендация, профессиональный финансовый совет 
                или обязательная к исполнению публичная оферта.
            </p>

            <p data-aos="fade-up" data-aos-delay="200">
                <strong>Отсутствие гарантий:</strong> Команда <strong><?= $domainTitle ?></strong> использует методологии, 
                доказавшие эффективность в прошлом, однако мы не даем безусловных гарантий 
                относительно точности или актуальности информации в режиме реального времени. 
                Любые упоминания про «технологии для пассивного дохода», «карьерный апгрейд» или примеры успеха наших клиентов 
                не гарантируют аналогичных результатов для каждого пользователя. 
                Индивидуальный прогресс зависит от личных качеств, текущих рыночных условий в <strong>Великобритании</strong> и вашей готовности 
                внедрять практики, применимые уже сегодня.
            </p>

            <p data-aos="fade-up" data-aos-delay="300">
                <strong>Ограничение ответственности:</strong> Экспертная поддержка на всех этапах и использование 
                инновационной технологии анализа рынка предоставляются «как есть». Администрация <strong><?= $fullDomain ?></strong>, 
                ее владельцы и аффилированные лица не несут ответственности за 
                любые прямые или косвенные убытки, карьерные риски или действия, 
                предпринятые вами на основе контента данного ресурса. Вся ответственность за использование 
                предложенных AI-инструментов для реальных задач лежит исключительно на пользователе.
            </p>

            <p data-aos="fade-up" data-aos-delay="400">
                <strong>Предупреждение о рисках:</strong> Переосмысление подхода к развитию и смена профессиональной парадигмы 
                всегда сопряжены с определенным уровнем риска. Перед принятием 
                важных стратегических решений, касающихся вашего трудоустройства или инвестиций в обучение, 
                мы настоятельно рекомендуем провести собственное исследование или запросить доступ к 
                консультации независимого профильного специалиста.
            </p>

            <p data-aos="fade-up" data-aos-delay="500">
                <strong>Подтверждение пользователя:</strong> Продолжая использовать 
                ресурс <strong><?= $domainTitle ?></strong>, вы подтверждаете, что действуете по собственной воле, 
                полностью осознаете специфику карьерного консалтинга и принимаете все 
                упомянутые условия данного отказа от ответственности. Платформа уже доступна в Европе и Великобритании 
                для пользователей старше 18 лет.
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(0,0,0,0.05);" data-aos="fade-in" data-aos-delay="600">
                <p style="font-size: 0.9rem; opacity: 0.7;">Последнее обновление: Март 2026</p>
                <p style="font-size: 0.8rem; opacity: 0.5; margin-top: 10px;">
                    <?= $domainTitle ?> — Стратегия роста на базе инноваций.<br>
                    10 Margaret St, London, W1W 8RL, United Kingdom
                </p>
            </div>
        </div>
    </section>
</main>



    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo logo--footer">
                        <span class="logo__dot"></span>
                        <?= $domainTitle ?>
                    </a>
                    <p class="footer__text">
                        Технологии нового поколения для вашего профессионального роста. Решения, которые меняют правила
                        игры в вашей карьере.
                    </p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#strategy">Стратегия</a></li>
                        <li><a href="./#services">Услуги</a></li>
                        <li><a href="./#reviews">Отзывы</a></li>
                        <li><a href="./#blog">Блог</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Документы</h4>
                    <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contact">
                        <li>
                            <i data-lucide="phone"></i>
                            <a href="tel:+442066173059">+44 20 6617 3059</a>
                        </li>
                        <li>
                            <i data-lucide="mail"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@
                                <?= $fullDomain ?>
                            </a>
                        </li>
                        <li>
                            <i data-lucide="map-pin"></i>
                            <span>10 Margaret St, London, W1W 8RL, UK</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; 2026
                    <?= $domainTitle ?>. Все права защищены. Платформа уже доступна в Европе.
                </p>
            </div>
        </div>
    </footer>
<div class="mobile-menu" id="mobile-menu">
    <div class="mobile-menu__inner">
        <ul class="mobile-menu__list">
            <li><a href="./#hero" class="mobile-menu__link">Главная</a></li>
            <li><a href="./#strategy" class="mobile-menu__link">Стратегия</a></li>
            <li><a href="./#services" class="mobile-menu__link">Услуги</a></li>
            <li><a href="./#reviews" class="mobile-menu__link">Отзывы</a></li>
            <li><a href="./#blog" class="mobile-menu__link">Блог</a></li>
            <li><a href="./#contact" class="mobile-menu__link mobile-menu__link--btn">Связаться</a></li>
        </ul>
    </div>
</div>

<div class="cookie-popup" id="cookie-popup">
    <div class="cookie-popup__content">
        <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie
                политике</a>.</p>
        <button class="btn btn--primary btn--sm" id="cookie-accept">Принять</button>
    </div>
</div>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="script.js"></script>
</body>

</html>