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
            <h1 data-aos="fade-up">Политика конфиденциальности</h1>

            <p data-aos="fade-up" data-aos-delay="100">
                Настоящая Политика конфиденциальности распространяется на персональные данные,
                предоставляемые клиентами <strong><?= $domainTitle ?></strong> для реализации стратегий роста на базе инноваций. 
                Мы обеспечиваем защиту информации как при оказании консалтинговых услуг, так и при использовании 
                наших AI-инструментов для реальных задач, гарантируя экспертную поддержку на всех этапах взаимодействия.
            </p>

            <p data-aos="fade-up" data-aos-delay="200">
                <strong><?= $domainTitle ?></strong> оставляет за собой право обновлять положения Политики в соответствии с изменениями в законодательстве Великобритании (UK GDPR). 
                Обратите внимание, что наши решения, которые меняют правила игры в карьере, могут содержать ссылки на ресурсы третьих лиц. 
                В таких случаях <strong><?= $domainTitle ?></strong> не несет ответственности за соблюдение конфиденциальности сторонними компаниями. 
                Предоставляя свои данные, вы даете полное согласие на их обработку для вашего карьерного апгрейда.
            </p>

            <h2 data-aos="fade-up">Порядок сбора, хранения и защиты данных</h2>
            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> собирает данные исключительно для предоставления доступа к передовой цифровой инфраструктуре: 
                участия в стратегических сессиях, получения аналитики и персонализации блога. Для предотвращения утечек мы применяем 
                современные протоколы шифрования и методики, доказавшие эффективность в ЕС и Великобритании.
            </p>

            <p data-aos="fade-up">
                Срок хранения данных определяется необходимостью предоставления услуг по карьерному развитию. 
                Мы храним информацию до завершения профессионального цикла обслуживания или до момента официального отзыва согласия пользователем.
            </p>

            <h2 data-aos="fade-up">Категории собираемых данных</h2>
            
            <h3 data-aos="fade-up">Техническая информация:</h3>
            <ul data-aos="fade-up">
                <li>время доступа, IP-адрес и тип браузера;</li>
                <li>источники перехода на ресурс <strong><?= $fullDomain ?></strong>;</li>
                <li>посещаемые страницы и просмотры информационных блоков блога;</li>
                <li>номер телефона (при использовании кнопок прямой связи на сайте).</li>
            </ul>

            <h3 data-aos="fade-up">Информация для персонализации стратегий:</h3>
            <p data-aos="fade-up">
                При заполнении форм на бесплатную консультацию по всем вопросам мы собираем:
            </p>
            <ul data-aos="fade-up">
                <li>имя пользователя;</li>
                <li>контактный e-mail и номер телефона (формат Великобритании);</li>
                <li>сведения о запросах, отправленных через интерактивные формы сайта.</li>
            </ul>

            <h2 data-aos="fade-up">Цели обработки данных</h2>
            <ul data-aos="fade-up">
                <li>предоставление экспертной поддержки и доступа к инструментам карьерного роста;</li>
                <li>информирование о новых материалах, практиках, применимых уже сегодня, и закрытых программах;</li>
                <li>анализ пользовательского опыта для улучшения консалтинговой платформы;</li>
                <li>обеспечение быстрой и легкой адаптации сервисов под ваши задачи.</li>
            </ul>

            <h2 data-aos="fade-up">Передача данных третьим лицам</h2>
            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> не передает данные клиентов сторонним организациям, за исключением:
            </p>
            <ul data-aos="fade-up">
                <li>получения явного согласия пользователя для совместных партнерских программ в UK;</li>
                <li>требований компетентных органов Великобритании в рамках действующего законодательства;</li>
                <li>обеспечения работы технических сервисов (например, Three.js визуализаций).</li>
            </ul>

            <h2 data-aos="fade-up">Файлы cookie и аналитика</h2>
            <p data-aos="fade-up">
                Мы используем файлы cookie, чтобы запомнить ваши предпочтения (например, настройки региона Лондон) 
                и сделать использование <strong><?= $fullDomain ?></strong> максимально эффективным. Это позволяет нам предлагать контент, 
                который работает на вас. Вы можете отключить Cookies в настройках браузера в любой момент.
            </p>

            <h2 data-aos="fade-up">Ваши права (UK GDPR)</h2>
            <p data-aos="fade-up">
                Вы имеете право на доступ, исправление или полное удаление своих данных из нашей системы. 
                Для реализации этих прав, пожалуйста, свяжитесь с командой <strong><?= $domainTitle ?></strong> по адресу: 
                <br>
                <a href="mailto:support@<?= $fullDomain ?>" class="contact-link">support@<?= $fullDomain ?></a>
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(0,0,0,0.05);" data-aos="fade-in">
                <p style="font-size: 0.9rem; opacity: 0.7;">
                    Последнее обновление: Март 2026<br>
                    <?= $domainTitle ?> — Постройте карьеру, которая работает на вас.<br>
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