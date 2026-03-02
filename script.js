document.addEventListener('DOMContentLoaded', () => {
    // 1. Инициализация иконок Lucide (превращает теги <i data-lucide="..."> в SVG)
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 2. Инициализация анимаций AOS (появление элементов при скролле)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });
    }

    // 3. Запуск Three.js анимации для Hero
    initHeroCanvas();

    // 4. Эффект хедера при скролле (прозрачный -> белый с тенью)
    const header = document.getElementById('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('header--scrolled');
        } else {
            header.classList.remove('header--scrolled');
        }
    });

    // 5. Мобильное меню (Логика открытия/закрытия)
    const burger = document.querySelector('.burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-menu__link');

    const toggleMenu = () => {
        burger.classList.toggle('burger--active');
        mobileMenu.classList.toggle('mobile-menu--active');
        // Блокируем скролл страницы при открытом меню
        document.body.style.overflow = mobileMenu.classList.contains('mobile-menu--active') ? 'hidden' : '';
    };

    if (burger) {
        burger.addEventListener('click', toggleMenu);
    }
    
    mobileLinks.forEach(link => {
        link.addEventListener('click', toggleMenu);
    });

    // 6. Форма обратной связи и валидация
    const form = document.getElementById('ajax-form');
    if (form) {
        const phoneInput = document.getElementById('phone-input');
        const successMsg = document.getElementById('form-success');
        const errorMsg = document.getElementById('form-error');

        // Валидация телефона: разрешаем только цифры и знак +
        phoneInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^\d+]/g, '');
        });

        // Генерация математической капчи
        const captchaQuestion = document.getElementById('captcha-question');
        const n1 = Math.floor(Math.random() * 10) + 1;
        const n2 = Math.floor(Math.random() * 10) + 1;
        const correctAnswer = n1 + n2;
        if (captchaQuestion) captchaQuestion.textContent = `${n1} + ${n2}`;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const userAnswer = parseInt(document.getElementById('captcha-answer').value);

            // Скрываем прошлые сообщения
            successMsg.style.display = 'none';
            errorMsg.style.display = 'none';

            if (userAnswer !== correctAnswer) {
                errorMsg.style.display = 'flex';
                errorMsg.innerHTML = '<i data-lucide="alert-circle"></i> Неверный ответ капчи!';
                lucide.createIcons(); // Обновляем иконку внутри сообщения
                return;
            }

            // Имитация отправки данных через AJAX
            const btn = form.querySelector('button');
            const btnOriginalText = btn.innerHTML;
            btn.innerHTML = '<span>Отправка...</span>';
            btn.disabled = true;

            setTimeout(() => {
                btn.innerHTML = btnOriginalText;
                btn.disabled = false;
                successMsg.style.display = 'flex';
                form.reset();
                lucide.createIcons();
            }, 1500);
        });
    }

    // 7. Cookie Popup (появляется через 2 секунды, если не был принят ранее)
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieAccept = document.getElementById('cookie-accept');

    if (cookiePopup && !localStorage.getItem('cookies-accepted')) {
        setTimeout(() => {
            cookiePopup.classList.add('cookie-popup--show');
        }, 2000);
    }

    if (cookieAccept) {
        cookieAccept.addEventListener('click', () => {
            localStorage.setItem('cookies-accepted', 'true');
            cookiePopup.classList.remove('cookie-popup--show');
        });
    }
});

/**
 * ФУНКЦИЯ ИНИЦИАЛИЗАЦИИ THREE.JS
 * Создает интерактивный фон из частиц в Hero секции
 */
function initHeroCanvas() {
    const container = document.getElementById('hero-canvas');
    if (!container || typeof THREE === 'undefined') return;

    // Сцена
    const scene = new THREE.Scene();
    
    // Камера
    const camera = new THREE.PerspectiveCamera(75, container.offsetWidth / container.offsetHeight, 0.1, 1000);
    camera.position.z = 5;

    // Рендерер
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    renderer.setSize(container.offsetWidth, container.offsetHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);

    // Геометрия частиц
    const geometry = new THREE.BufferGeometry();
    const particlesCount = 1500;
    const posArray = new Float32Array(particlesCount * 3);

    for(let i = 0; i < particlesCount * 3; i++) {
        posArray[i] = (Math.random() - 0.5) * 10;
    }
    geometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

    // Материал (Черные точки с легким свечением)
    const material = new THREE.PointsMaterial({
        size: 0.012,
        color: 0x1A1A1A,
        transparent: true,
        opacity: 0.6,
        blending: THREE.AdditiveBlending
    });
    
    const particlesMesh = new THREE.Points(geometry, material);
    scene.add(particlesMesh);

    // Взаимодействие с мышью
    let mouseX = 0;
    let mouseY = 0;

    window.addEventListener('mousemove', (event) => {
        mouseX = (event.clientX / window.innerWidth) * 2 - 1;
        mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
    });

    // Анимационный цикл
    const clock = new THREE.Clock();

    function animate() {
        const elapsedTime = clock.getElapsedTime();

        // Постоянное медленное вращение
        particlesMesh.rotation.y = elapsedTime * 0.05;
        particlesMesh.rotation.x = elapsedTime * 0.02;

        // Реакция на движение мыши
        camera.position.x += (mouseX * 0.5 - camera.position.x) * 0.05;
        camera.position.y += (mouseY * 0.5 - camera.position.y) * 0.05;
        camera.lookAt(scene.position);

        renderer.render(scene, camera);
        requestAnimationFrame(animate);
    }

    animate();

    // Обработка изменения размера окна
    window.addEventListener('resize', () => {
        camera.aspect = container.offsetWidth / container.offsetHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.offsetWidth, container.offsetHeight);
    });
}