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
            <h1 data-aos="fade-up">Условия использования</h1>

            <p data-aos="fade-up" data-aos-delay="100">
                Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                (далее — «Условия») представляют собой юридически обязывающий договор между вами (далее — «Пользователь») 
                и командой <strong><?= $domainTitle ?></strong>. Используя нашу передовую цифровую инфраструктуру, 
                вы подтверждаете свое полное согласие с данными Условиями. Наши технологии нового поколения созданы 
                для вашего роста, и их использование подразумевает соблюдение установленных правил.
            </p>

            <h2 data-aos="fade-up">1. Предмет Соглашения</h2>
            <p data-aos="fade-up">
                Компания предоставляет Пользователю доступ к ресурсу <strong><?= $fullDomain ?></strong>, 
                включая инновационные методики, статьи экспертного блога, AI-инструменты для реальных задач 
                и услуги по карьерному консалтингу. Мы предлагаем решения, которые меняют правила игры, 
                и ожидаем от пользователей ответственного подхода к использованию предоставленного контента.
            </p>

            <h2 data-aos="fade-up">2. Обязанности и права Пользователя</h2>
            <p data-aos="fade-up">
                Вы обязуетесь использовать сайт исключительно для целей профессионального развития и карьерного апгрейда. 
                При взаимодействии с платформой <strong><?= $domainTitle ?></strong> <strong>запрещается</strong>:
            </p>
            <ul data-aos="fade-up">
                <li>
                    Распространять информацию, нарушающую авторские права или препятствующую экспертной поддержке других участников.
                </li>
                <li>
                    Предпринимать действия, направленные на дестабилизацию работы ИТ-систем или нарушение целостности цифровой инфраструктуры.
                </li>
                <li>
                    Использовать автоматизированные скрипты для сбора данных без официального запроса доступа.
                </li>
                <li>
                    Предоставлять недостоверные данные при регистрации на бесплатную консультацию по всем вопросам.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Интеллектуальная собственность</h2>
            <p data-aos="fade-up">
                Весь Контент, размещенный на <strong><?= $fullDomain ?></strong> (тексты, стратегии роста, графические элементы и программный код), 
                является интеллектуальной собственностью Компании. Вам предоставляется ограниченная лицензия на использование материалов 
                для личного карьерного роста. Любое коммерческое воспроизведение практик, применимых уже сегодня, 
                без письменного разрешения <strong><?= $domainTitle ?></strong> строго запрещено.
            </p>

            <h2 data-aos="fade-up">4. Ограничение ответственности</h2>
            <p data-aos="fade-up">
                Услуги предоставляются по принципу «как есть». Мы не гарантируем мгновенный результат, так как успех зависит 
                от индивидуальных факторов и волатильности рынка труда в <strong>Великобритании и Европе</strong>. 
                Компания не несет ответственности за убытки, возникшие в результате самостоятельной интерпретации 
                инновационных технологий, описанных в блоге.
            </p>

            <h2 data-aos="fade-up">5. Изменения и обновления</h2>
            <p data-aos="fade-up">
                Мы оставляем за собой право дополнять настоящие Условия, чтобы отразить внедрение новых AI-инструментов 
                или изменения в законодательстве. Актуальная версия всегда доступна на странице <strong><?= $fullDomain ?></strong>. 
                Продолжение использования сайта после обновлений означает ваше согласие с новой редакцией.
            </p>

            <h2 data-aos="fade-up">6. Юрисдикция и разрешение споров</h2>
            <p data-aos="fade-up">
                Все разногласия решаются путем переговоров в духе партнерства. В случае невозможности достижения согласия, 
                споры подлежат рассмотрению в соответствии с действующим законодательством по месту регистрации 
                Оператора в <strong>Лондоне, Великобритания</strong>.
            </p>

            <h2 data-aos="fade-up">7. Контактная информация</h2>
            <p data-aos="fade-up">
                Если у вас возникли вопросы по Условиям или вы хотите запросить доступ к расширенным функциям:
                <br><br>
                Email: <a href="mailto:support@<?= $fullDomain ?>" class="contact-link">support@<?= $fullDomain ?></a><br>
                Телефон: <a href="tel:+442066173059" class="contact-link">+44 20 6617 3059</a><br>
                Адрес: 10 Margaret St, London, W1W 8RL, United Kingdom
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(0,0,0,0.05);" data-aos="fade-in">
                <p style="font-size: 0.9rem; opacity: 0.7;">
                    © 2026 <?= $domainTitle ?>. Пошаговый путь, понятный каждому.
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