(function () {
  const root = document.documentElement;
  const body = document.body;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const gsap = window.gsap;
  const ScrollTrigger = window.ScrollTrigger;

  body.classList.add('is-loading');

  const loaderTextPaths = gsap && !reduceMotion ? gsap.utils.toArray('.site-loader__text-svg path').sort(function (pathA, pathB) {
    const boxA = pathA.getBBox();
    const boxB = pathB.getBBox();

    return boxA.x === boxB.x ? boxA.y - boxB.y : boxA.x - boxB.x;
  }) : [];
  if (loaderTextPaths.length) {
    const subtitlePaths = [];
    const titlePaths = [];

    loaderTextPaths.forEach(function (path) {
      if (path.getBBox().y > 88) {
        subtitlePaths.push(path);
      } else {
        titlePaths.push(path);
      }
    });

    titlePaths.forEach(function (path) {
      const length = path.getTotalLength();
      gsap.set(path, {
        stroke: '#3f342b',
        strokeWidth: 2.2,
        strokeLinecap: 'round',
        strokeLinejoin: 'round',
        strokeDasharray: length,
        strokeDashoffset: length,
        opacity: 1,
        fill: 'transparent'
      });
    });

    gsap.set(subtitlePaths, {
      fill: '#3f342b',
      opacity: 0,
      y: 5
    });

    const loaderTextTimeline = gsap.timeline({ delay: 0.12 });
    titlePaths.forEach(function (path, index) {
      const startAt = index * 0.18;

      loaderTextTimeline
        .to(path, {
          strokeDashoffset: 0,
          duration: 0.86,
          ease: 'sine.inOut'
        }, startAt)
        .to(path, {
          fill: '#3f342b',
          strokeOpacity: 0,
          duration: 0.38,
          ease: 'power1.out'
        }, startAt + 0.58);
    });

    loaderTextTimeline.to(subtitlePaths, {
      opacity: 1,
      y: 0,
      duration: 0.7,
      stagger: 0.08,
      ease: 'power2.out'
    }, '>-0.12');
  }

  window.addEventListener('load', function () {
    const delay = reduceMotion ? 100 : 3800;
    const finishLoading = function () {
      body.classList.remove('is-loading');
      body.classList.add('is-loaded');
    };

    if (gsap && !reduceMotion) {
      gsap.to('.site-loader', {
        autoAlpha: 0,
        duration: 0.7,
        delay: delay / 1000,
        ease: 'power2.out',
        onComplete: finishLoading
      });
    } else {
      window.setTimeout(finishLoading, delay);
    }

    if (ScrollTrigger) {
      ScrollTrigger.refresh();
    }
  });

  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      root.classList.toggle('is-menu-open', !expanded);
    });

    nav.addEventListener('click', function (event) {
      if (event.target.closest('a')) {
        toggle.setAttribute('aria-expanded', 'false');
        root.classList.remove('is-menu-open');
      }
    });
  }

  const hero = document.querySelector('.hero__slider');
  if (hero && window.Swiper) {
    new window.Swiper(hero, {
      effect: reduceMotion ? 'slide' : 'fade',
      loop: true,
      speed: reduceMotion ? 0 : 1200,
      autoplay: reduceMotion ? false : {
        delay: 4200,
        disableOnInteraction: false
      },
      pagination: {
        el: '.hero .swiper-pagination',
        clickable: true
      }
    });
  }

  if (!gsap || reduceMotion) {
    return;
  }

  if (ScrollTrigger) {
    gsap.registerPlugin(ScrollTrigger);
  }

  const revealDefaults = {
    opacity: 0,
    y: 26,
    duration: 0.9,
    ease: 'power3.out'
  };

  gsap.set('.hero__copy > *', { opacity: 0, y: 24 });
  gsap.set('.hero__slider', { opacity: 0 });

  gsap.timeline({ defaults: { ease: 'power3.out' } })
    .to('.hero__copy > *', {
      opacity: 1,
      y: 0,
      duration: 0.9,
      stagger: 0.12,
      clearProps: 'transform'
    })
    .fromTo('.hero__slider', {
      opacity: 0,
      y: 28,
      scale: 0.985
    }, {
      opacity: 1,
      y: 0,
      scale: 1,
      duration: 1.1,
      clearProps: 'transform'
    }, '-=0.55');

  gsap.from('.hero__slider img', {
    scale: 1.08,
    duration: 2.2,
    ease: 'power2.out'
  });

  if (document.querySelector('.products-hero')) {
    gsap.from('.products-hero > *', {
      opacity: 0,
      y: 24,
      duration: 0.9,
      stagger: 0.12,
      ease: 'power3.out'
    });
  }

  gsap.from('.page-main > .breadcrumb, .archive-header > *, .single-post__header > *', {
    opacity: 0,
    y: 22,
    duration: 0.82,
    stagger: 0.1,
    ease: 'power3.out'
  });

  if (ScrollTrigger) {
    gsap.utils.toArray('.section__heading, .story__text p, .story__ingredients, .story__photo, .story__note, .news-panel, .instagram-panel, .access__map-wrap, .products-page__note, .products-page__content, .news-category-nav, .single-post__body, .single-post__content > *, .single-post__image, .post-navigation, .pagination').forEach(function (element) {
      gsap.from(element, {
        ...revealDefaults,
        scrollTrigger: {
          trigger: element,
          start: 'top 82%',
          once: true
        }
      });
    });

    gsap.utils.toArray('.product-card, .post-card, .news-item, .instagram-grid img, .access__row').forEach(function (element) {
      gsap.from(element, {
        opacity: 0,
        y: 22,
        duration: 0.72,
        ease: 'power2.out',
        scrollTrigger: {
          trigger: element,
          start: 'top 86%',
          once: true
        }
      });
    });

    gsap.utils.toArray('.product-row').forEach(function (row, index) {
      const text = row.querySelector('.product-row__text');
      const image = row.querySelector('.product-row__image');
      const direction = index % 2 ? -1 : 1;

      gsap.from([text, image].filter(Boolean), {
        opacity: 0,
        x: function (_itemIndex, target) {
          return target === image ? 34 * direction : -22 * direction;
        },
        y: 18,
        duration: 0.9,
        stagger: 0.12,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: row,
          start: 'top 78%',
          once: true
        }
      });
    });
  }

  gsap.utils.toArray('.flower-decoration, .access__heading-icon, .products-hero img, .news-archive-header__flower, .single-post__header-flower').forEach(function (element, index) {
    gsap.to(element, {
      y: index % 2 ? -8 : 8,
      rotation: index % 2 ? -3 : 3,
      duration: 2.8 + (index % 3) * 0.35,
      ease: 'sine.inOut',
      repeat: -1,
      yoyo: true
    });
  });

  gsap.set('.products-page__note-flower', {
    '--note-flower-y': '0px',
    '--note-flower-rotation': '0deg'
  });

  gsap.to('.products-page__note-flower--right', {
    '--note-flower-y': '-8px',
    '--note-flower-rotation': '-3deg',
    duration: 3.15,
    ease: 'sine.inOut',
    repeat: -1,
    yoyo: true
  });

  gsap.to('.products-page__note-flower--left', {
    '--note-flower-y': '-8px',
    '--note-flower-rotation': '3deg',
    duration: 3.15,
    ease: 'sine.inOut',
    repeat: -1,
    yoyo: true
  });
})();
