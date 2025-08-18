<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="description"
        content="مكتب سلمان للمحاماة: استشارات قانونية، صياغة عقود، وتحكيم تجاري بمعايير عالية من السرّية والموثوقية." />

    <!-- Bootstrap RTL + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tajawal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}" />

    <style>
        :root {
            --navy: #15283f;
            --navy-2: #203a5a;
            --ink: #0f1115;
            --ivory: #f6f7f9;
            --stroke: #e6e8ee;
            --nav-h: 96px;
            --shadow: 0 14px 42px rgba(0, 0, 0, .08);
        }

        html {
            scroll-behavior: smooth
        }

        body {
            font-family: 'Tajawal', "Cairo", ui-sans-serif, system-ui;
            background: var(--ivory);
            color: var(--ink)
        }

        /* كل سكشن يتوقف أسفل الناف */
        section[id] {
            scroll-margin-top: var(--nav-h)
        }

        /* ===== NAVBAR (مخفي عند الفتح، يظهر مع سكرول) ===== */
        .navbar {
            position: fixed;
            inset-inline: 0;
            top: 0;
            z-index: 1000;
            backdrop-filter: saturate(120%) blur(10px);
            background: rgba(255, 255, 255, .86) !important;
            border-bottom: 1px solid var(--stroke);
            transform: translateY(-120%);
            opacity: 0;
            pointer-events: none;
            transition: transform .6s cubic-bezier(.2, .8, .2, 1), opacity .4s ease, box-shadow .25s ease, background .25s ease;
        }

        .navbar.nav-visible {
            transform: none;
            opacity: 1;
            pointer-events: auto;
            animation: dropIn .65s cubic-bezier(.16, .84, .44, 1)
        }

        .navbar.scrolled {
            background: #fff !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08)
        }

        @keyframes dropIn {
            0% {
                transform: translateY(-110%)
            }

            70% {
                transform: translateY(0)
            }

            85% {
                transform: translateY(-6px)
            }

            100% {
                transform: translateY(0)
            }
        }

        .brand-logo {
            height: 46px;
            width: auto
        }

        .nav-link {
            font-weight: 700;
            position: relative
        }

        .nav-link::after {
            content: "";
            position: absolute;
            inset-inline-end: 0;
            bottom: -6px;
            height: 2px;
            width: 0;
            background: linear-gradient(90deg, var(--navy), var(--navy-2));
            transition: width .25s
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 85%
        }

        /* ===== HERO ===== */
        .hero {
            min-height: 100svh;
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(60rem 36rem at 18% 12%, rgba(159, 194, 255, .14), transparent 55%),
                radial-gradient(50rem 32rem at 82% -10%, rgba(32, 58, 90, .35), transparent 60%),
                radial-gradient(38rem 26rem at 48% 110%, rgba(255, 255, 255, .08), transparent 60%),
                linear-gradient(135deg, var(--navy), var(--navy-2));
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-weight: 700;
            font-size: .95rem;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .18);
            padding: .35rem .7rem;
            border-radius: 999px
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #9fc2ff
        }

        /* بطاقات وأقسام */
        .divider {
            height: 3px;
            width: 50%;
            background: linear-gradient(90deg, var(--navy), var(--navy-2));
            border-radius: 3px
        }

        .card-soft {
            background: #fff;
            border: 1px solid var(--stroke);
            border-radius: 14px;
            box-shadow: var(--shadow)
        }

        /* بطاقات إحصائيات زجاجية للهيرو */
        .stat-card {
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .22);
            backdrop-filter: blur(8px) saturate(120%);
            color: #fff;
            border-radius: 14px;
            box-shadow: var(--shadow);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, .34);
            box-shadow: 0 18px 44px rgba(0, 0, 0, .18)
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            display: inline-grid;
            place-items: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .28);
            color: #fff;
            font-size: 1.05rem
        }

        .stat-caption {
            color: #e6eefb;
            opacity: .95
        }

        .counter {
            letter-spacing: .5px
        }

        .scroll-indicator {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 18px;
            opacity: .9;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .25rem;
            color: #e6eefb
        }

        .scroll-indicator .chev {
            width: 14px;
            height: 22px;
            border: 2px solid rgba(255, 255, 255, .6);
            border-radius: 20px;
            position: relative
        }

        .scroll-indicator .chev::after {
            content: "";
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 4px;
            width: 2px;
            height: 6px;
            background: #fff;
            border-radius: 2px;
            animation: wheel 1.6s infinite
        }

        @keyframes wheel {
            0% {
                opacity: 0;
                transform: translate(-50%, 0)
            }

            40% {
                opacity: 1
            }

            100% {
                opacity: 0;
                transform: translate(-50%, 8px)
            }
        }

        footer {
            background: var(--navy);
            color: #fff
        }

        /* تباين لحالة تقليل الحركة */
        @media (prefers-reduced-motion: reduce) {

            .navbar,
            .nav-link::after,
            .stat-card,
            .scroll-indicator .chev::after {
                transition: none !important;
                animation: none !important
            }
        }
    </style>
</head>

<body data-bs-spy="scroll" data-bs-target="#primaryNav" tabindex="0">

    <!-- NAVBAR -->
    <nav id="mainNav" class="navbar navbar-expand-lg navbar-light">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#home"
                aria-label="الانتقال إلى بداية الصفحة">
                <img src="{{ asset('assets/images/logo-dark.png') }}" alt="شعار المكتب" class="brand-logo"
                    loading="lazy">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNav"
                aria-controls="primaryNav" aria-expanded="false" aria-label="فتح القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="primaryNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#about">من نحن</a></li>
                    <li class="nav-item"><a class="nav-link" href="#areas">الممارسة</a></li>
                    <li class="nav-item"><a class="nav-link" href="#process">خطوات</a></li>
                    <li class="nav-item"><a class="nav-link" href="#highlights">إنجازات</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">الأسئلة</a></li>
                </ul>
                <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-3">دخول النظام</a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <header id="home" class="hero">
        <div class="container py-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7 text-white">
                    <span class="eyebrow"><span class="dot"></span> مكتب قانوني مرخّص</span>
                    <h1 class="display-4 mt-3 fw-bold">مستشارك القانوني بثقة وهدوء</h1>
                    <p class="fs-5 mb-4 text-light">نمزج بين الخبرة الدقيقة والتواصل الواضح لنقدّم حلولًا عملية ونتائج
                        قابلة للقياس.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="tel:+966550648888" class="btn btn-light px-4" aria-label="الاتصال الآن">
                            <i class="bi bi-telephone"></i> اتصل الآن
                        </a>
                        <a href="https://wa.me/966550648888" target="_blank" rel="noopener"
                            class="btn btn-outline-light px-4" aria-label="مراسلة واتساب">
                            <i class="bi bi-whatsapp"></i> واتساب
                        </a>
                    </div>

                    <div class="row row-cols-1 row-cols-sm-3 g-3 mt-4" id="stats">
                        <div class="col">
                            <div class="stat-card text-center p-3">
                                <div class="stat-icon mb-1"><i class="bi bi-trophy" aria-hidden="true"></i></div>
                                <div class="h3 fw-bolder mb-0">
                                    <span class="counter" data-count="1200" data-suffix="+"
                                        aria-label="عدد القضايا الناجحة">0</span>
                                </div>
                                <small class="stat-caption">قضية ناجحة</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="stat-card text-center p-3">
                                <div class="stat-icon mb-1"><i class="bi bi-award" aria-hidden="true"></i></div>
                                <div class="h3 fw-bolder mb-0">
                                    <span class="counter" data-count="10" data-suffix="+"
                                        aria-label="سنوات الخبرة">0</span>
                                </div>
                                <small class="stat-caption">سنوات خبرة</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="stat-card text-center p-3">
                                <div class="stat-icon mb-1"><i class="bi bi-emoji-smile" aria-hidden="true"></i>
                                </div>
                                <div class="h3 fw-bolder mb-0">
                                    <span class="counter" data-count="98" data-suffix="%"
                                        aria-label="نسبة رضا العملاء">0</span>
                                </div>
                                <small class="stat-caption">رضا العملاء</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <img src="{{ asset('assets/images/logo.png') }}" class="img-fluid rounded-3 shadow"
                        alt="الشعار" loading="lazy">
                    <div class="text-center mt-2">
                        <p class="mb-0">المحامي سلمان الزهراتي</p>
                        <small class="text-secondary">
                            للمحاماة والاستشارات القانونية
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ABOUT -->
    <section id="about" class="py-5 bg-white">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h1 fw-bold text-dark mb-0">من نحن</h2>
                <div class="divider"></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card-soft p-4 h-100">
                        <p class="mb-0 fs-5 text-secondary">
                            نحن نوفّر منظومة متكاملة من الخدمات القانونية تشمل التقاضي أمام جميع المحاكم، وصياغة العقود
                            المحلية والدولية، والتحكيم التجاري وحل النزاعات، وذلك وفق أعلى معايير السرّية والشفافية.
                            نعمل على بناء استراتيجيات مدروسة بعناية، مع خطط تنفيذ دقيقة وجدول زمني واضح، إضافة إلى
                            تحديثات مرحلية منتظمة تضمن لعملائنا متابعة مستمرة وثقة راسخة في كل خطوة.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card-soft p-3 h-100 feature-card">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="feature-icon"><i class="bi bi-shield-lock"></i></span>
                                    <div>
                                        <div class="fw-bold">سرّية وموثوقية</div>
                                        <small class="text-secondary d-block">
                                            حماية بياناتك أولوية مطلقة مع أنظمة أمان متقدّمة وتقارير متابعة دورية.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card-soft p-3 h-100 feature-card">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="feature-icon"><i class="bi bi-lightning-charge"></i></span>
                                    <div>
                                        <div class="fw-bold">استجابة سريعة</div>
                                        <small class="text-secondary d-block">
                                            تواصل لحظي عبر الهاتف والبريد والواتساب مع التزام بمواعيد مرنة.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card-soft p-3 h-100 feature-card">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="feature-icon"><i class="bi bi-file-earmark-text"></i></span>
                                    <div>
                                        <div class="fw-bold">صياغة دقيقة</div>
                                        <small class="text-secondary d-block">
                                            عقود واتفاقيات مصاغة باحترافية، مع مراجعات قانونية متقنة تراعي أدق التفاصيل.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card-soft p-3 h-100 feature-card">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="feature-icon"><i class="bi bi-briefcase"></i></span>
                                    <div>
                                        <div class="fw-bold">تمثيل محترف</div>
                                        <small class="text-secondary d-block">
                                            فريق متخصّص في التقاضي والتحكيم التجاري والدولي بخبرة طويلة وإنجازات بارزة.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- عنصر إضافي -->
                        <div class="col-12">
                            <div class="card-soft p-3 h-100 feature-card">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="feature-icon"><i class="bi bi-graph-up-arrow"></i></span>
                                    <div>
                                        <div class="fw-bold">تقارير شفافة</div>
                                        <small class="text-secondary d-block">
                                            تحديثات مرحلية واضحة وتقارير تقدّم شهرية تمنحك صورة دقيقة عن مسار عملك.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- AREAS -->
    <section id="areas" class="py-5">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h1 fw-bold text-dark mb-0">مجالات الممارسة</h2>
                <div class="divider"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex align-items-start gap-3">
                            <span class="feature-icon"><i class="bi bi-building"></i></span>
                            <div>
                                <div class="fw-bold">القانون التجاري</div>
                                <small class="text-secondary d-block">العقود — الامتثال — النزاعات</small>
                                <p class="text-muted small mb-0">حماية مصالح الشركات وضمان سير أعمالك وفق الأطر
                                    القانونية.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex align-items-start gap-3">
                            <span class="feature-icon"><i class="bi bi-house-door"></i></span>
                            <div>
                                <div class="fw-bold">المدني والعقاري</div>
                                <small class="text-secondary d-block">الملكية — الإيجارات — إزالة الشيوع</small>
                                <p class="text-muted small mb-0">حلول شاملة لقضايا العقارات وحماية حقوق الملكية.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex align-items-start gap-3">
                            <span class="feature-icon"><i class="bi bi-people"></i></span>
                            <div>
                                <div class="fw-bold">العمالي</div>
                                <small class="text-secondary d-block">حقوق العامل — المنازعات</small>
                                <p class="text-muted small mb-0">دفاع متوازن يضمن العدالة والإنصاف للعامل وصاحب العمل.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex align-items-start gap-3">
                            <span class="feature-icon"><i class="bi bi-shield-exclamation"></i></span>
                            <div>
                                <div class="fw-bold">الجزاء</div>
                                <small class="text-secondary d-block">تمثيل ودفاع جزائي</small>
                                <p class="text-muted small mb-0">دفاع قوي قائم على الحجة القانونية وحماية الحقوق
                                    الفردية.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex align-items-start gap-3">
                            <span class="feature-icon"><i class="bi bi-person-hearts"></i></span>
                            <div>
                                <div class="fw-bold">تخطيط التركات</div>
                                <small class="text-secondary d-block">وصايا — صناديق — حماية الأصول</small>
                                <p class="text-muted small mb-0">استراتيجيات لحماية أصولك وضمان انتقالها بسلاسة للأجيال
                                    القادمة.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex align-items-start gap-3">
                            <span class="feature-icon"><i class="bi bi-handshake"></i></span>
                            <div>
                                <div class="fw-bold">التحكيم والوساطة</div>
                                <small class="text-secondary d-block">حلول سريعة خارج القضاء</small>
                                <p class="text-muted small mb-0">تسوية النزاعات بشكل ودي وفعّال بعيدًا عن تعقيدات
                                    المحاكم.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- PROCESS -->
    <section id="process" class="py-5 bg-white">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h1 fw-bold text-dark mb-0">خطوات العمل</h2>
                <div class="divider"></div>
            </div>

            <div class="row g-4">
                <!-- ١ -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-bg-primary rounded-pill">١</span>
                                <strong>استشارة أولية</strong>
                            </div>
                            <span class="feature-icon"><i class="bi bi-chat-dots"></i></span>
                        </div>
                        <p class="text-secondary mb-2">تواصل مباشر لفهم احتياجات العميل وتوضيح التوجهات الأولية.</p>
                        <ul class="text-muted small ps-3 mb-0">
                            <li>تقييم الملف</li>
                            <li>تحديد الأهداف</li>
                        </ul>
                    </div>
                </div>

                <!-- ٢ -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-bg-primary rounded-pill">٢</span>
                                <strong>تحليل شامل</strong>
                            </div>
                            <span class="feature-icon"><i class="bi bi-search"></i></span>
                        </div>
                        <p class="text-secondary mb-2">دراسة المخاطر والخيارات القانونية المتاحة مع عرض بدائل وحلول.
                        </p>
                        <ul class="text-muted small ps-3 mb-0">
                            <li>تحليل المستندات</li>
                            <li>صياغة التوصيات</li>
                        </ul>
                    </div>
                </div>

                <!-- ٣ -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-bg-primary rounded-pill">٣</span>
                                <strong>خطة عمل</strong>
                            </div>
                            <span class="feature-icon"><i class="bi bi-journal-check"></i></span>
                        </div>
                        <p class="text-secondary mb-2">وضع استراتيجية زمنية واضحة وخطوات تنفيذية محددة.</p>
                        <ul class="text-muted small ps-3 mb-0">
                            <li>تحديد المراحل</li>
                            <li>جدول زمني وتكاليف</li>
                        </ul>
                    </div>
                </div>

                <!-- ٤ -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-bg-primary rounded-pill">٤</span>
                                <strong>تنفيذ ومتابعة</strong>
                            </div>
                            <span class="feature-icon"><i class="bi bi-gear"></i></span>
                        </div>
                        <p class="text-secondary mb-2">إجراءات قانونية دقيقة مع تواصل مستمر وتقديم تقارير مرحلية.</p>
                        <ul class="text-muted small ps-3 mb-0">
                            <li>ترافع وتقديم مذكرات</li>
                            <li>متابعة القضايا أولًا بأول</li>
                        </ul>
                    </div>
                </div>

                <!-- ٥ -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-soft p-4 h-100 feature-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-bg-primary rounded-pill">٥</span>
                                <strong>إغلاق وتقييم</strong>
                            </div>
                            <span class="feature-icon"><i class="bi bi-flag-checkered"></i></span>
                        </div>
                        <p class="text-secondary mb-2">إنهاء الملف بنجاح مع تقييم التجربة وتقديم توصيات مستقبلية.</p>
                        <ul class="text-muted small ps-3 mb-0">
                            <li>تقرير نهائي</li>
                            <li>اقتراح تحسينات مستقبلية</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- HIGHLIGHTS -->
    <section id="highlights" class="py-5 bg-light">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h1 fw-bold text-dark mb-0">إنجازات مختارة</h2>
                <div class="divider"></div>
            </div>

            <div class="row g-4">
                <!-- إنجاز ١ -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-soft p-4 h-100 feature-card text-center">
                        <span class="feature-icon mb-3"><i class="bi bi-briefcase-fill"></i></span>
                        <div class="fw-bold mb-1">تسوية نزاع تجاري</div>
                        <small class="text-secondary d-block mb-2">خفض التكلفة 40%</small>
                        <p class="text-muted small mb-0">تفاوض استراتيجي أدى إلى إنهاء النزاع خلال فترة قياسية وبأقل
                            التكاليف.</p>
                    </div>
                </div>

                <!-- إنجاز ٢ -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-soft p-4 h-100 feature-card text-center">
                        <span class="feature-icon mb-3"><i class="bi bi-file-earmark-text-fill"></i></span>
                        <div class="fw-bold mb-1">عقد امتياز</div>
                        <small class="text-secondary d-block mb-2">هيكلة حقوق متوازنة</small>
                        <p class="text-muted small mb-0">صياغة عقد امتياز شامل يضمن حقوق جميع الأطراف ويحافظ على مصالح
                            العميل.</p>
                    </div>
                </div>

                <!-- إنجاز ٣ -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-soft p-4 h-100 feature-card text-center">
                        <span class="feature-icon mb-3"><i class="bi bi-people-fill"></i></span>
                        <div class="fw-bold mb-1">قضية عمالية</div>
                        <small class="text-secondary d-block mb-2">استعادة مستحقات كاملة</small>
                        <p class="text-muted small mb-0">نجاح في تمثيل العمالة أمام القضاء وضمان الحصول على جميع
                            حقوقهم.</p>
                    </div>
                </div>

                <!-- إنجاز ٤ -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-soft p-4 h-100 feature-card text-center">
                        <span class="feature-icon mb-3"><i class="bi bi-house-fill"></i></span>
                        <div class="fw-bold mb-1">ملف عقاري</div>
                        <small class="text-secondary d-block mb-2">إزالة شيوع ناجحة</small>
                        <p class="text-muted small mb-0">معالجة ملف عقاري معقد وتحقيق توزيع عادل وحل قانوني مستدام.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- FAQ -->
    <section id="faq" class="py-5 bg-white">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h1 fw-bold text-dark mb-0">الأسئلة الشائعة</h2>
                <div class="divider"></div>
            </div>

            <div class="accordion" id="faqAcc">
                <!-- Q1 -->
                <div class="accordion-item card-soft mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="collapse" data-bs-target="#q1" aria-expanded="true" aria-controls="q1">
                            <i class="bi bi-cash-coin"></i>
                            كيف تُحدد الأتعاب؟
                        </button>
                    </h2>
                    <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                        <div class="accordion-body text-secondary">
                            تُحدَّد الأتعاب وفق طبيعة العمل، ومدته، وتعقيد إجراءاته، مع تقديم عرض تفصيلي مكتوب يتضمن
                            <span class="badge text-bg-light border">نطاق الخدمة</span>
                            و
                            <span class="badge text-bg-light border">الجدول الزمني</span>
                            و
                            <span class="badge text-bg-light border">آلية السداد</span>.
                        </div>
                    </div>
                </div>

                <!-- Q2 -->
                <div class="accordion-item card-soft mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="collapse" data-bs-target="#q2" aria-expanded="false" aria-controls="q2">
                            <i class="bi bi-patch-question"></i>
                            هل الاستشارة الأولى مدفوعة؟
                        </button>
                    </h2>
                    <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                        <div class="accordion-body text-secondary">
                            نعم، وهي تُخصم غالبًا من الأتعاب عند التعاقد على الخدمة. نوفر خيار
                            <span class="badge text-bg-success">جلسة قصيرة</span>
                            للتقييم الأولي عبر الهاتف أو الاجتماع المباشر.
                        </div>
                    </div>
                </div>

                <!-- Q3 -->
                <div class="accordion-item card-soft mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="collapse" data-bs-target="#q3" aria-expanded="false" aria-controls="q3">
                            <i class="bi bi-clock-history"></i>
                            متى يتم التواصل بعد الطلب؟
                        </button>
                    </h2>
                    <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                        <div class="accordion-body text-secondary">
                            يتم الرد خلال <strong>24 ساعة عمل</strong> كحد أقصى. في الحالات العاجلة، وفّر لنا إشارة بذلك
                            في نموذج
                            التواصل لنُعطي طلبك أولوية قصوى.
                        </div>
                    </div>
                </div>

                <!-- Q4 (جديد) -->
                <div class="accordion-item card-soft">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
                            <i class="bi bi-shield-lock"></i>
                            كيف نضمن سرّية المعلومات؟
                        </button>
                    </h2>
                    <div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                        <div class="accordion-body text-secondary">
                            نلتزم بسياسات صارمة لحماية البيانات، تشمل اتفاقيات عدم إفشاء <span
                                class="badge text-bg-light border">NDA</span>،
                            وتخزينًا آمنًا للمستندات، وقنوات تواصل مشفّرة.
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA تحت الأسئلة -->
            <div class="text-center mt-4">
                <a href="tel:+966550648888" class="btn btn-primary rounded-3 me-2">
                    <i class="bi bi-telephone"></i> تواصل الآن
                </a>
                <a href="https://wa.me/966550648888" target="_blank" rel="noopener"
                    class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-whatsapp"></i> واتساب سريع
                </a>
            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="py-5 bg-dark text-light">
        <div class="container">
            <div class="row g-4 align-items-center">

                <!-- الشعار + المعلومات -->
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img src="{{ asset('assets/images/logo-sm.png') }}" alt="شعار المكتب" width="42"
                            height="42" class="rounded">
                        <span class="fw-bold">مكتب سلمان للمحاماة</span>
                    </div>
                    <p class="small opacity-75 mb-1">
                        خدمات قانونية متكاملة — استشارات، تقاضي، صياغة عقود، وتحكيم تجاري بمعايير عالمية.
                    </p>
                    <p class="small opacity-75 mb-1">
                        الجبيل، طريق الملك عبدالعزيز، برج 101 للأعمال
                    </p>
                    <p class="small opacity-75 mb-0">
                        ترخيص رقم: <strong>463160 / س</strong> — حوالة: <strong>7049965184</strong>
                    </p>
                </div>


                <!-- تواصل معنا -->
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">تواصل معنا</h6>
                    <div class="d-flex flex-column gap-2 small">
                        <a href="tel:0550648888" class="link-light text-decoration-none">
                            <i class="bi bi-telephone"></i> 0550648888
                        </a>
                        <a href="mailto:info@example.com" class="link-light text-decoration-none">
                            <i class="bi bi-envelope"></i> info@example.com
                        </a>
                        <div class="d-flex gap-2 mt-1">
                            <a href="https://wa.me/966550648888" target="_blank" rel="noopener"
                                class="btn btn-success btn-sm rounded-circle" aria-label="واتساب">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <a href="#" class="btn btn-primary btn-sm rounded-circle" aria-label="فيسبوك">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-info btn-sm rounded-circle" aria-label="لينكدإن">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center small opacity-75">
                <span>© <span id="year"></span> مكتب سلمان للمحاماة — جميع الحقوق محفوظة.</span>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-3">دخول النظام</a>
            </div>
        </div>
    </footer>



    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const nav = document.getElementById('mainNav');
        const hero = document.querySelector('.hero');

        // تحديث قيمة --nav-h للـ offset عند الأنكور
        const setNavH = () => {
            const h = nav.offsetHeight || 96;
            document.documentElement.style.setProperty('--nav-h', h + 'px');
        };
        setNavH();
        addEventListener('resize', setNavH);

        // إظهار الناف عند بدء السكرول + ظل
        const onScroll = () => {
            if (scrollY > 1) nav.classList.add('nav-visible');
            else nav.classList.remove('nav-visible');
            if (scrollY > 10) nav.classList.add('scrolled');
            else nav.classList.remove('scrolled');
        };
        onScroll();
        addEventListener('scroll', onScroll, {
            passive: true
        });

        // عدادات الهيرو (مع لاحقة ديناميكية)
        const counters = document.querySelectorAll('[data-count]');
        const runCounters = () => counters.forEach(c => {
            const target = +c.dataset.count;
            const suffix = c.dataset.suffix || '';
            let cur = 0;
            const step = Math.ceil(target / 40);
            const tick = () => {
                cur = Math.min(cur + step, target);
                c.textContent = cur.toLocaleString('ar-EG') + suffix;
                if (cur < target) requestAnimationFrame(tick);
            };
            tick();
        });

        const io = new IntersectionObserver(entries => entries.forEach(e => {
            if (e.isIntersecting) {
                runCounters();
                io.disconnect();
            }
        }), {
            threshold: .2
        });
        io.observe(hero);

        // ScrollSpy
        new bootstrap.ScrollSpy(document.body, {
            target: '#primaryNav',
            offset: parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-h')) || 96
        });

        // سنة الفوتر
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>

</html>
