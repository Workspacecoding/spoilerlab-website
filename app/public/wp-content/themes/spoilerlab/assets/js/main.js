(function () {
    var toggle = document.querySelector('.menu-toggle');
    var nav = document.querySelector('.main-navigation');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            nav.classList.toggle('is-open');
        });
    }

    var article = document.querySelector('.article-content');
    var toc = document.querySelector('.toc-list');

    if (article && toc) {
        var headings = article.querySelectorAll('h2, h3');
        headings.forEach(function (heading, index) {
            if (!heading.id) {
                heading.id = 'section-' + (index + 1);
            }

            var item = document.createElement('li');
            var link = document.createElement('a');
            link.href = '#' + heading.id;
            link.textContent = heading.textContent;
            item.appendChild(link);
            toc.appendChild(item);
        });

        if (!headings.length) {
            var box = document.querySelector('.toc-box');
            if (box) {
                box.style.display = 'none';
            }
        }
    }

    var progress = document.querySelector('.reading-progress span');
    if (progress && article) {
        var updateProgress = function () {
            var rect = article.getBoundingClientRect();
            var readable = rect.height - window.innerHeight;
            var read = Math.min(Math.max(-rect.top, 0), readable > 0 ? readable : rect.height);
            var percent = readable > 0 ? (read / readable) * 100 : 0;
            progress.style.width = Math.min(100, Math.max(0, percent)) + '%';
        };

        updateProgress();
        window.addEventListener('scroll', updateProgress, { passive: true });
        window.addEventListener('resize', updateProgress);
    }

    document.querySelectorAll('[data-hero-carousel]').forEach(function (hero) {
        var slides = hero.querySelectorAll('.hero-slide');
        var dots = document.createElement('div');
        var current = 0;
        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (slides.length < 2) {
            return;
        }

        dots.className = 'hero-dots';
        slides.forEach(function (slide, index) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'hero-dot';
            dot.setAttribute('aria-label', '切換 Hero 圖片 ' + (index + 1));
            dot.addEventListener('click', function () {
                slides[current].classList.remove('is-active');
                current = index;
                slides[current].classList.add('is-active');
                updateDots();
            });
            dots.appendChild(dot);
        });
        hero.appendChild(dots);

        var updateDots = function () {
            dots.querySelectorAll('.hero-dot').forEach(function (dot, index) {
                dot.classList.toggle('is-active', index === current);
                dot.setAttribute('aria-current', index === current ? 'true' : 'false');
            });
        };

        updateDots();

        if (prefersReducedMotion) {
            return;
        }

        window.setInterval(function () {
            slides[current].classList.remove('is-active');
            current = (current + 1) % slides.length;
            slides[current].classList.add('is-active');
            updateDots();
        }, 5000);
    });

    document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
        var track = carousel.querySelector('[data-carousel-track]');
        var prev = carousel.querySelector('[data-carousel-prev]');
        var next = carousel.querySelector('[data-carousel-next]');
        var timer = null;
        var interval = 4200;
        var dots = document.createElement('div');
        var pageCount = 1;

        if (!track || !prev || !next) {
            return;
        }

        dots.className = 'carousel-dots';
        dots.setAttribute('aria-label', '輪播頁面');
        carousel.appendChild(dots);

        var getStep = function () {
            return track.clientWidth;
        };

        var getMaxScroll = function () {
            return Math.max(0, track.scrollWidth - track.clientWidth);
        };

        var updateControls = function () {
            var maxScroll = getMaxScroll();
            pageCount = maxScroll > 0 ? Math.ceil(maxScroll / Math.max(1, track.clientWidth)) + 1 : 1;
            dots.innerHTML = '';

            for (var i = 0; i < pageCount; i += 1) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'carousel-dot';
                dot.setAttribute('aria-label', '前往第 ' + (i + 1) + ' 批');
                dot.dataset.carouselPage = i;
                dots.appendChild(dot);
            }

            var disabled = pageCount <= 1;
            prev.hidden = disabled;
            next.hidden = disabled;
            dots.hidden = disabled;
        };

        var updateDots = function () {
            var maxScroll = getMaxScroll();
            var active = maxScroll > 0 ? Math.round((track.scrollLeft / maxScroll) * (pageCount - 1)) : 0;

            dots.querySelectorAll('.carousel-dot').forEach(function (dot, index) {
                dot.classList.toggle('is-active', index === active);
                dot.setAttribute('aria-current', index === active ? 'true' : 'false');
            });
        };

        var go = function (direction) {
            var maxScroll = getMaxScroll();
            var nearEnd = track.scrollLeft >= maxScroll - 8;
            var nearStart = track.scrollLeft <= 8;

            if (direction > 0 && nearEnd) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                return;
            }

            if (direction < 0 && nearStart) {
                track.scrollTo({ left: maxScroll, behavior: 'smooth' });
                return;
            }

            track.scrollBy({ left: getStep() * direction, behavior: 'smooth' });
        };

        var goToPage = function (page) {
            var maxScroll = getMaxScroll();
            var target = pageCount > 1 ? (maxScroll / (pageCount - 1)) * page : 0;
            track.scrollTo({ left: target, behavior: 'smooth' });
        };

        var stop = function () {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        var start = function () {
            stop();
            if (carousel.getAttribute('data-autoplay') === 'true') {
                timer = window.setInterval(function () {
                    go(1);
                }, interval);
            }
        };

        prev.addEventListener('click', function () {
            stop();
            go(-1);
            start();
        });

        next.addEventListener('click', function () {
            stop();
            go(1);
            start();
        });

        dots.addEventListener('click', function (event) {
            var dot = event.target.closest('.carousel-dot');
            if (!dot) {
                return;
            }

            stop();
            goToPage(Number(dot.dataset.carouselPage));
            start();
        });

        track.addEventListener('scroll', updateDots, { passive: true });
        window.addEventListener('resize', function () {
            updateControls();
            updateDots();
        });

        carousel.addEventListener('mouseenter', stop);
        carousel.addEventListener('mouseleave', start);
        carousel.addEventListener('focusin', stop);
        carousel.addEventListener('focusout', start);

        updateControls();
        updateDots();
        start();
    });

    document.querySelectorAll('[data-topic-carousel]').forEach(function (carousel) {
        var track = carousel.querySelector('[data-topic-track]');
        var prev = carousel.querySelector('[data-topic-prev]');
        var next = carousel.querySelector('[data-topic-next]');

        if (!track || !prev || !next) {
            return;
        }

        var go = function (direction) {
            var maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            var nearEnd = track.scrollLeft >= maxScroll - 8;
            var nearStart = track.scrollLeft <= 8;

            if (direction > 0 && nearEnd) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                return;
            }

            if (direction < 0 && nearStart) {
                track.scrollTo({ left: maxScroll, behavior: 'smooth' });
                return;
            }

            track.scrollBy({ left: track.clientWidth * direction, behavior: 'smooth' });
        };

        prev.addEventListener('click', function () {
            go(-1);
        });

        next.addEventListener('click', function () {
            go(1);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                track.scrollTo({ left: 0 });
            }
        });
    });
})();
