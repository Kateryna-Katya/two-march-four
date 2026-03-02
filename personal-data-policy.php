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
            <h1 data-aos="fade-up">Политика обработки персональных данных</h1>

            <h2 data-aos="fade-up">1. Общие положения</h2>
            <p data-aos="fade-up">
                Настоящая политика обработки персональных данных (далее —
                «Политика») определяет порядок и условия обработки данных, предпринимаемые платформой 
                <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                устанавливает меры по обеспечению безопасности этих данных в соответствии с международными стандартами и <strong>UK GDPR</strong>.
            </p>
            <p data-aos="fade-up">
                1.1. Важнейшей целью Оператора является соблюдение прав и свобод человека при
                обработке его персональных данных, включая защиту права на неприкосновенность частной жизни в процессе предоставления экспертной поддержки на всех этапах карьеры.
            </p>
            <p data-aos="fade-up">
                1.2. Настоящая Политика применяется ко всей информации, которую
                Оператор может получить о посетителях (далее — «Пользователи»)
                веб-сайта <strong><?= $fullDomain ?></strong>.
            </p>

            <h2 data-aos="fade-up">2. Основные понятия</h2>
            <ul data-aos="fade-up">
                <li>
                    <strong>Веб-сайт</strong> — цифровая инфраструктура <strong><?= $fullDomain ?></strong>, обеспечивающая доступ к консалтинговым услугам.
                </li>
                <li><strong>Пользователь</strong> — любой посетитель, стремящийся к технологиям нового поколения и профессиональному росту.</li>
                <li>
                    <strong>Персональные данные</strong> — любая информация, позволяющая идентифицировать личность для разработки индивидуальной стратегии роста.
                </li>
                <li>
                    <strong>Обработка персональных данных</strong> — любые действия с данными, совершаемые для реализации функций платформы и AI-инструментов.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Категории обрабатываемых данных</h2>
            <p data-aos="fade-up">Оператор может обрабатывать следующие данные:</p>
            <ul data-aos="fade-up">
                <li>
                    <strong>Данные, предоставляемые Пользователем:</strong>
                    <ul>
                        <li>Фамилия, имя, отчество;</li>
                        <li>Адрес электронной почты;</li>
                        <li>Номера телефонов (валидация по стандартам <strong>Великобритании</strong>).</li>
                    </ul>
                </li>
                <li>
                    <strong>Технические данные:</strong>
                    <ul>
                        <li>
                            Сбор обезличенных данных (в т.ч. «cookie») для анализа эффективности методологий карьерного роста через Google Аналитику.
                        </li>
                    </ul>
                </li>
            </ul>

            <h2 data-aos="fade-up">4. Цели обработки данных</h2>
            <ul data-aos="fade-up">
                <li>Предоставление доступа к решениям, которые меняют правила игры в карьере.</li>
                <li>Установление обратной связи для проведения бесплатных консультаций по всем вопросам.</li>
                <li>Информирование о новых практиках, применимых уже сегодня, через email-рассылки.</li>
                <li>Оптимизация работы платформы на базе инновационных технологий.</li>
            </ul>

            <h2 data-aos="fade-up">5. Правовые основания</h2>
            <p data-aos="fade-up">
                Обработка данных на сайте <strong><?= $domainTitle ?></strong> осуществляется на основании:
            </p>
            <ul data-aos="fade-up">
                <li>Добровольного согласия Пользователя при заполнении форм регистрации или запроса деталей.</li>
                <li>Настроек браузера Пользователя, позволяющих использовать файлы «cookie».</li>
            </ul>

            <h2 data-aos="fade-up">6. Безопасность и хранение</h2>
            <ul data-aos="fade-up">
                <li>
                    Оператор применяет передовую цифровую инфраструктуру для защиты данных от неправомерного доступа.
                </li>
                <li>
                    Данные Пользователя не передаются третьим лицам, за исключением случаев исполнения договоров на услуги в Великобритании и ЕС.
                </li>
                <li>
                    Вы можете в любой момент отозвать согласие, направив запрос на 
                    <a href="mailto:support@<?= $fullDomain ?>" class="contact-link">support@<?= $fullDomain ?></a>.
                </li>
            </ul>

            <h2 data-aos="fade-up">7. Заключительные положения</h2>
            <p data-aos="fade-up">
                Актуальная версия Политики доступна на сайте <strong><?= $fullDomain ?></strong>. Оператор оставляет за собой право обновлять документ для отражения изменений в инновационных технологиях защиты данных.
            </p>
            
            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(0,0,0,0.05);" data-aos="fade-in">
                <p style="font-size: 0.9rem; opacity: 0.7;">
                    Контролер данных: <?= $domainTitle ?> Team<br>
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