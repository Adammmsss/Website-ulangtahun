
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>For Someone Special ❤️</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --gold: #f3d59b;
            --pink: #ffc5dc;
            --cream: #fff2e8;
            --muted: #d8c7e6;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: white;
            background:
                radial-gradient(ellipse at 15% 10%, #51325e 0%, transparent 42%),
                radial-gradient(ellipse at 85% 85%, #352650 0%, transparent 45%),
                linear-gradient(145deg, #100d20, #24162f 55%, #151126);
            overflow-x: hidden;
        }

        button {
            font-family: inherit;
        }

        .stars {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .star {
            position: absolute;
            color: var(--gold);
            animation: twinkle 2.5s ease-in-out infinite alternate;
        }

        @keyframes twinkle {
            from {
                opacity: .15;
                transform: scale(.7) rotate(0deg);
            }
            to {
                opacity: .95;
                transform: scale(1.2) rotate(35deg);
            }
        }

        /* HALAMAN PEMBUKA */

        .intro {
            position: fixed;
            inset: 0;
            z-index: 5;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            text-align: center;
            background: transparent;
            transition:
                opacity .9s ease,
                visibility .9s ease,
                transform .9s ease;
        }

        .intro.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: scale(1.08);
        }

        .intro-content {
            width: 100%;
            max-width: 440px;
            animation: rise 1.2s ease both;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .intro h1 {
            margin: 20px 0 12px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(37px, 8vw, 55px);
            line-height: 1.2;
            font-weight: 500;
            background: linear-gradient(110deg, #fff0d0, #f2c9e2, #e7d5ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .intro p {
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
        }

        .envelope-button {
            display: block;
            position: relative;
            width: 190px;
            height: 135px;
            margin: 48px auto 35px;
            border: none;
            background: transparent;
            cursor: pointer;
            animation: float 3s ease-in-out infinite;
        }

        .envelope {
            position: absolute;
            inset: 15px 0 0;
            border-radius: 8px;
            background: linear-gradient(145deg, #e9b7d0, #bc8ec7);
            box-shadow: 0 15px 50px #0005, 0 0 35px #eab8d322;
            overflow: hidden;
        }

        .envelope::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, transparent 49%, #d5a0c5 50%);
            clip-path: polygon(0 100%, 50% 42%, 100% 100%);
            z-index: 2;
        }

        .envelope::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(35deg, #d9a6c8, #f1c9dc);
            clip-path: polygon(0 0, 50% 58%, 100% 0);
            transform-origin: top;
            transition: transform .7s ease;
            z-index: 3;
        }

        .letter {
            position: absolute;
            left: 15px;
            right: 15px;
            top: 15px;
            height: 90px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 5px;
            color: #895d8c;
            background: #fff8f0;
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            transition: transform .8s ease;
            z-index: 1;
        }

        .seal {
            position: absolute;
            left: 50%;
            top: 58%;
            transform: translate(-50%, -50%);
            z-index: 4;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(135deg, #ad668e, #754a81);
            box-shadow: 0 3px 10px #54305255;
            transition: opacity .3s ease;
        }

        .envelope-button.open .envelope::after {
            transform: rotateX(180deg);
        }

        .envelope-button.open .letter {
            transform: translateY(-65px);
        }

        .envelope-button.open .seal {
            opacity: 0;
        }

        .tap-hint {
            color: var(--gold);
            font-size: 11px !important;
            letter-spacing: 2px;
            animation: pulse 1.7s infinite;
        }

        @keyframes pulse {
            50% { opacity: .45; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* HALAMAN UCAPAN */

        .birthday {
            position: relative;
            z-index: 1;
            width: min(700px, 92%);
            margin: 0 auto;
            padding: 65px 0 35px;
            text-align: center;
            opacity: 0;
            visibility: hidden;
            transform: translateY(25px);
            transition:
                opacity 1s ease,
                transform 1s ease,
                visibility 1s ease;
        }

        .birthday.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .birthday-label {
            display: inline-block;
            padding: 9px 17px;
            border: 1px solid #b9a0c366;
            border-radius: 50px;
            color: var(--gold);
            background: #ffffff09;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .birthday h1 {
            margin-top: 25px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(48px, 10vw, 86px);
            line-height: 1.1;
            font-weight: 600;
            background: linear-gradient(100deg, #ffe6b8, #ffc9e2, #d8c4ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .birthday-subtitle {
            margin-top: 15px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        .cake {
            margin: 24px 0;
            font-size: 67px;
            animation: float 3s ease-in-out infinite;
        }

        .card {
            margin-top: 15px;
            padding: 32px 25px;
            border: 1px solid #ffffff20;
            border-radius: 26px;
            background: linear-gradient(145deg, #ffffff12, #ffffff05);
            box-shadow: 0 20px 65px #0002;
            backdrop-filter: blur(12px);
        }

        .photo {
            display: none;
            width: 145px;
            height: 145px;
            padding: 5px;
            margin: 0 auto 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f3d59b, #ffc5dc, #cbb6ff);
            box-shadow: 0 0 35px #e4bce622;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 4px solid #fff;
            border-radius: 50%;
        }

        .photo.visible {
            display: block;
        }

        .recipient {
            margin-bottom: 17px;
            color: #ffd8eb;
            font-family: 'Playfair Display', serif;
            font-size: 32px;
        }

        .message {
            color: #e6d9ed;
            font-size: 13px;
            line-height: 2.1;
        }

        .message strong {
            color: var(--gold);
            font-weight: 500;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 19px;
            border: 1px solid #d5b9e066;
            border-radius: 40px;
            color: white;
            background: #ffffff09;
            font-size: 12px;
            cursor: pointer;
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-3px);
            border-color: var(--gold);
        }

        .btn.primary {
            color: #342039;
            border: none;
            background: linear-gradient(120deg, #f3d59b, #ffc5dc);
            font-weight: 600;
        }

        .special-message {
            display: none;
            margin-top: 22px;
            padding: 22px 17px;
            border: 1px solid #eac9e526;
            border-radius: 18px;
            color: #f4e5f2;
            background: #ffffff09;
            font-size: 13px;
            line-height: 2;
        }

        .special-message.show {
            display: block;
            animation: rise .7s ease;
        }

        .special-message h3 {
            margin-bottom: 12px;
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .footer {
            margin-top: 25px;
            color: #b8a4c9;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .confetti {
            position: fixed;
            top: -35px;
            z-index: 10;
            pointer-events: none;
            animation: fall linear forwards;
        }

        @keyframes fall {
            to {
                transform: translateY(110vh) rotate(720deg);
                opacity: 0;
            }
        }

        @media (max-width: 480px) {
            .intro h1 { font-size: 39px; }
            .birthday { padding-top: 35px; }
            .card { padding: 26px 18px; }
            .recipient { font-size: 28px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
            }
        }

        
/* ===== SURAT CINTA DIGITAL UNTUK YUNI ===== */
.love-letter-section {
    width: min(92%, 480px);
    margin: 35px auto;
    text-align: center;
    color: #fff1f7;
}

.love-letter-section h2 {
    color: #f5d69a;
    font-size: 25px;
    margin-bottom: 10px;
}

.love-letter-section .letter-intro {
    color: #e8cddd;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 20px;
}

.letter-open-btn {
    border: 1px solid #f2d59c;
    border-radius: 30px;
    padding: 13px 24px;
    background: linear-gradient(135deg, #f2d59c, #f5b8d2);
    color: #45233e;
    font-weight: bold;
    font-size: 14px;
    cursor: pointer;
    box-shadow: 0 0 25px #f5b8d233;
    transition: transform .25s, box-shadow .25s;
}

.letter-open-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 32px #f5b8d266;
}

.love-letter {
    display: none;
    margin-top: 22px;
    padding: 25px 22px;
    text-align: left;
    line-height: 1.9;
    font-size: 14px;
    color: #55334a;
    background: linear-gradient(145deg, #fff9f0, #ffe6ef);
    border: 2px solid #f2d59c;
    border-radius: 8px 22px 8px 22px;
    box-shadow: 0 12px 40px #00000030;
    animation: letterAppear .8s ease both;
}

.love-letter h3 {
    text-align: center;
    color: #b34f7e;
    font-size: 21px;
    margin: 0 0 18px;
}

.love-letter .letter-sign {
    text-align: right;
    color: #a34675;
    font-weight: bold;
    margin-top: 22px;
}

.love-letter.show {
    display: block;
}

@keyframes letterAppear {
    from {
        opacity: 0;
        transform: translateY(18px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@media (max-width: 480px) {
    .love-letter-section h2 {
        font-size: 22px;
    }

    .love-letter {
        padding: 20px 17px;
        font-size: 13px;
    }
}

    /* ===== EFEK HATI MELAYANG ROMANTIS UNTUK YUNI ===== */
.floating-heart {
    position: fixed;
    bottom: -50px;
    left: 0;
    z-index: 2;
    pointer-events: none;
    user-select: none;
    line-height: 1;
    opacity: 0;
    filter: drop-shadow(0 0 8px #ff8fc9);
    animation: floatingHeartUp 9s linear forwards;
    will-change: transform, opacity;
}

@keyframes floatingHeartUp {
    0% {
        transform: translate3d(0, 0, 0) rotate(0deg) scale(0.7);
        opacity: 0;
    }

    10% {
        opacity: 0.8;
    }

    35% {
        transform: translate3d(25px, -35vh, 0) rotate(15deg) scale(1);
        opacity: 0.75;
    }

    65% {
        transform: translate3d(-20px, -65vh, 0) rotate(-15deg) scale(1.1);
        opacity: 0.65;
    }

    90% {
        opacity: 0.35;
    }

    100% {
        transform: translate3d(20px, -115vh, 0) rotate(25deg) scale(0.8);
        opacity: 0;
    }
}

/* Mengurangi animasi jika pengunjung memilih gerakan minimal */
@media (prefers-reduced-motion: reduce) {
    .floating-heart {
        display: none;
        animation: none;
    }
}


        /* ===== GALERI POLAROID FOTO YUNI ===== */
.yuni-gallery {
    width: min(920px, 92%);
    margin: 45px auto 35px;
    text-align: center;
}

.yuni-gallery-title {
    margin-bottom: 10px;
    color: #f3d59b;
    font-family: 'Playfair Display', serif;
    font-size: clamp(27px, 6vw, 36px);
}

.yuni-gallery-subtitle {
    margin-bottom: 28px;
    color: #d8c7e6;
    font-size: 13px;
    line-height: 1.9;
}

.yuni-gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
    align-items: start;
}

.yuni-polaroid {
    padding: 10px 10px 20px;
    border-radius: 4px;
    background: linear-gradient(145deg, #fffdf7, #fff0f4);
    box-shadow: 0 12px 35px #0004;
    color: #67445c;
    transform: rotate(-2deg);
    opacity: 0;
    animation: polaroidAppear .8s ease forwards;
    transition: transform .35s ease, box-shadow .35s ease;
}

.yuni-polaroid:nth-child(2) {
    transform: rotate(2deg);
    animation-delay: .2s;
}

.yuni-polaroid:nth-child(3) {
    transform: rotate(-1deg);
    animation-delay: .4s;
}

.yuni-polaroid:hover {
    transform: translateY(-8px) rotate(0deg) scale(1.03);
    box-shadow: 0 18px 40px #0006;
}

.yuni-polaroid-photo {
    width: 100%;
    aspect-ratio: 3 / 4;
    display: block;
    object-fit: cover;
    border-radius: 2px;
    background: #eadbe7;
    cursor: zoom-in;
}

.yuni-polaroid-caption {
    padding: 15px 3px 0;
    font-family: 'Playfair Display', serif;
    font-size: 15px;
    line-height: 1.6;
}

.yuni-polaroid-heart {
    margin-top: 7px;
    color: #c76b98;
    font-size: 17px;
}

@keyframes polaroidAppear {
    from {
        opacity: 0;
        translate: 0 25px;
    }
    to {
        opacity: 1;
        translate: 0 0;
    }
}

/* Tampilan foto besar saat diklik */
.yuni-lightbox {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: none;
    justify-content: center;
    align-items: center;
    padding: 22px;
    background: #100b1deF;
    backdrop-filter: blur(10px);
}

.yuni-lightbox.show {
    display: flex;
    animation: rise .3s ease;
}

.yuni-lightbox-content {
    position: relative;
    width: min(420px, 100%);
    max-height: 90vh;
    padding: 12px 12px 20px;
    overflow-y: auto;
    border-radius: 8px;
    background: #fff8f3;
    text-align: center;
    box-shadow: 0 15px 60px #0007;
}

.yuni-lightbox-image {
    display: block;
    width: 100%;
    max-height: 68vh;
    object-fit: contain;
    border-radius: 3px;
    background: #eee4eb;
}

.yuni-lightbox-caption {
    margin-top: 15px;
    color: #754766;
    font-family: 'Playfair Display', serif;
    font-size: 17px;
    line-height: 1.7;
}

.yuni-lightbox-close {
    position: absolute;
    top: 18px;
    right: 18px;
    z-index: 1;
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 50%;
    color: white;
    background: #321a35dd;
    font-size: 23px;
    cursor: pointer;
}

@media (max-width: 650px) {
    .yuni-gallery-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .yuni-polaroid:nth-child(3) {
        grid-column: 1 / -1;
        width: min(75%, 260px);
        justify-self: center;
    }

    .yuni-polaroid-caption {
        font-size: 13px;
    }
}

@media (max-width: 360px) {
    .yuni-gallery-grid {
        grid-template-columns: 1fr;
    }

    .yuni-polaroid,
    .yuni-polaroid:nth-child(2),
    .yuni-polaroid:nth-child(3) {
        grid-column: auto;
        width: min(100%, 280px);
        justify-self: center;
    }
}

    </style>
</head>

<body>

    <div class="stars" id="stars"></div>

    <!-- HALAMAN PEMBUKA -->
    <section class="intro" id="intro">
        <div class="intro-content">
            <p class="eyebrow">A little surprise for you</p>

            <h1>There's something<br>for you, love.</h1>

            <p>
                Aku punya sesuatu yang ingin aku sampaikan.<br>
                Buka perlahan, ya. ❤️
            </p>

            <button
                class="envelope-button"
                id="envelopeButton"
                onclick="openEnvelope()"
                aria-label="Buka amplop spesial"
            >
                <span class="envelope">
                    <span class="letter">For You 💌</span>
                    <span class="seal">♥</span>
                </span>
            </button>

            <p class="tap-hint">✦ TAP THE ENVELOPE TO OPEN ✦</p>
        </div>
    </section>

    <!-- HALAMAN UCAPAN UTAMA -->
    <main class="birthday" id="birthday">
        <p class="birthday-label">✦ TODAY IS ALL ABOUT YOU ✦</p>

        <h1>Happy<br>Birthday</h1>

        <p class="birthday-subtitle">
            Untuk seseorang yang punya tempat istimewa<br>
            di dalam hatiku. ❤️
        </p>

        
<div class="photo visible">
    <img
        src="{{ asset('images/yuni.jpeg') }}"
        alt="Foto Yuni"
        onerror="this.parentElement.style.display='none'; console.error('Foto gagal dimuat:', this.src)"
    >
</div>

    
<!-- SURAT CINTA DIGITAL UNTUK YUNI -->
<section class="love-letter-section">
    <h2>💌 A Letter For You</h2>

    <p class="letter-intro">
        Ada sesuatu yang ingin aku sampaikan dari hati.
        Buka surat kecil ini, ya, sayangku ❤️
    </p>

    <button
        type="button"
        class="letter-open-btn"
        id="letterOpenBtn"
        onclick="toggleLoveLetter()"
    >
        💗 Buka Surat Cinta
    </button>

    <div class="love-letter" id="loveLetter">
        <h3>Untuk Yuni, Sayangku ❤️</h3>

        <p>
            Happy birthday, sayangku Yuni. 🥹❤️
        </p>

        <p>
            Hari ini adalah hari spesial karena seseorang yang
            begitu berarti hadir di dunia. Aku mungkin belum bisa
            memberikan semua hal yang kamu inginkan, tetapi aku
            ingin kamu tahu bahwa kehadiranmu punya arti besar
            buat aku.
        </p>

        <p>
            Terima kasih sudah menjadi bagian dari hari-hariku.
            Terima kasih untuk senyummu, perhatianmu, dan setiap
            momen kecil yang membuat aku bahagia.
        </p>

        <p>
            Di hari ulang tahunmu ini, aku berharap kamu selalu
            sehat, bahagia, dimudahkan dalam setiap langkah,
            dan dikelilingi oleh banyak hal baik.
        </p>

        <p>
            Aku nggak janji hubungan kita akan selalu sempurna.
            Tapi aku berharap kita bisa terus belajar memahami,
            menjaga, dan menghargai satu sama lain.
        </p>

        <p>
            Semoga semakin banyak ulang tahun yang bisa kita rayakan,
            semakin banyak cerita yang kita buat, dan semakin banyak
            alasan untuk tetap tersenyum bersama.
        </p>

        <p>
            Sekali lagi, selamat ulang tahun, Yuni.
            Jangan lupa bahagia, ya. Kamu pantas mendapatkan
            banyak hal indah dalam hidupmu. 🫶
        </p>

        <p class="letter-sign">
            With all my love,<br>
            Someone who loves you ❤️
        </p>
    </div>
</section>


        <section class="card">
            <div class="photo" id="photoFrame">
                <img
                    src="{{ asset('images/foto.jpg') }}"
                    alt="Foto kesayangan"
                    onload="this.parentElement.classList.add('visible')"
                    onerror="this.parentElement.classList.remove('visible')"
                >
            </div>

            <!-- Ganti nama di bawah ini -->
            <h2 class="recipient">To My Love, ❤️</h2>

            <p class="message">
                Selamat ulang tahun, sayangku. 🤍<br>
                Hari ini adalah hari yang spesial, karena seseorang
                yang begitu berarti bagiku bertambah usia.
                <br><br>

                Aku berharap kamu selalu diberi kesehatan,
                kebahagiaan, ketenangan hati, dan kekuatan
                untuk melewati setiap hal dalam hidupmu.
                <br><br>

                <strong>
                    Semoga semua impianmu satu per satu menjadi nyata,
                    semua doa baikmu dikabulkan, dan kamu selalu
                    punya alasan untuk tersenyum.
                </strong>
                <br><br>

                Terima kasih sudah hadir dan menjadi bagian indah
                dalam hidupku. Aku mungkin tidak selalu bisa
                memberikan hal yang sempurna, tetapi aku berharap
                kamu selalu merasa dihargai, disayangi, dan didukung.
                <br><br>

                <strong>Happy birthday, my favorite person. I love you. 💗</strong>
            </p>

            <div class="actions">
                <button class="btn primary" onclick="toggleMessage()">
                    💌 Pesan dari Hati
                </button>

                <button class="btn" onclick="celebrate()">
                    ✨ Make a Wish
                </button>

                <button class="btn" id="musicButton" onclick="toggleMusic()">
                    🎵 Putar Musik
                </button>
            </div>

            <div class="special-message" id="specialMessage">
                <h3>A Wish Just For You ✨</h3>

                <p>
                    Kalau aku boleh menitipkan satu harapan untukmu,
                    aku ingin kamu selalu bahagia, bahkan saat hidup
                    sedang tidak mudah.
                    <br><br>

                    Semoga kamu tidak pernah merasa sendirian,
                    semoga langkahmu selalu menemukan arah,
                    dan semoga cinta serta kebaikan selalu
                    menemanimu ke mana pun kamu pergi.
                    <br><br>

                    <strong>
                        Selamat bertambah usia, sayang.
                        Semoga tahun ini menjadi salah satu
                        bab terindah dalam hidupmu. ❤️
                    </strong>
                </p>
            </div>
        </section>

        <p class="footer">MADE WITH LOVE, JUST FOR YOU ♡</p>

        <!-- ===== GALERI KENANGAN YUNI ===== -->
<section class="yuni-gallery" id="yuniGallery">

    <h2 class="yuni-gallery-title">Little Memories of You 💗</h2>

    <p class="yuni-gallery-subtitle">
        Tiga foto, banyak hal indah tentangmu.<br>
        Karena kamu selalu punya tempat istimewa di hatiku. ✨
    </p>

    <div class="yuni-gallery-grid">

        <!-- FOTO 1 -->
        <article class="yuni-polaroid">
            <img
                class="yuni-polaroid-photo"
                src="{{ asset('images/yuni-1.jpeg') }}"
                alt="Foto Yuni pertama"
                loading="lazy"
                onclick="openYuniPhoto(this)"
                onerror="this.style.opacity='0.3'; console.error('Foto tidak ditemukan:', this.src)"
            >

            <p class="yuni-polaroid-caption">
                Senyummu selalu punya cara membuat hariku indah. 💗
            </p>
            <div class="yuni-polaroid-heart">♡</div>
        </article>

        <!-- FOTO 2 -->
        <article class="yuni-polaroid">
            <img
                class="yuni-polaroid-photo"
                src="{{ asset('images/yuni-2.jpeg') }}"
                alt="Foto Yuni kedua"
                loading="lazy"
                onclick="openYuniPhoto(this)"
                onerror="this.style.opacity='0.3'; console.error('Foto tidak ditemukan:', this.src)"
            >

            <p class="yuni-polaroid-caption">
                Ada hal sederhana tentangmu yang selalu aku suka. 🌸
            </p>
            <div class="yuni-polaroid-heart">♡</div>
        </article>

        <!-- FOTO 3 -->
        <article class="yuni-polaroid">
            <img
                class="yuni-polaroid-photo"
                src="{{ asset('images/yuni-3.jpeg') }}"
                alt="Foto Yuni ketiga"
                loading="lazy"
                onclick="openYuniPhoto(this)"
                onerror="this.style.opacity='0.3'; console.error('Foto tidak ditemukan:', this.src)"
            >

            <p class="yuni-polaroid-caption">
                Semoga kamu selalu punya alasan untuk bahagia. ❤️
            </p>
            <div class="yuni-polaroid-heart">♡</div>
        </article>

    </div>
</section>

<!-- PEMBESAR FOTO SAAT DIKLIK -->
<div
    class="yuni-lightbox"
    id="yuniLightbox"
    onclick="closeYuniPhoto(event)"
    aria-hidden="true"
>
    <div class="yuni-lightbox-content">

        <button
            type="button"
            class="yuni-lightbox-close"
            onclick="closeYuniPhoto(event, true)"
            aria-label="Tutup foto"
        >×</button>

        <img
            class="yuni-lightbox-image"
            id="yuniLightboxImage"
            src=""
            alt="Foto Yuni ukuran besar"
        >

        <p class="yuni-lightbox-caption" id="yuniLightboxCaption"></p>

    </div>
</div>
    </main>

    <!-- MUSIK: masukkan file public/music/lagu.mp3 -->
    <audio id="birthdayMusic" loop preload="none">
        <source src="{{ asset('music/lagu-ultah.mp3') }}" type="audio/mpeg">
    </audio>

    <script>
        // Membuat bintang-bintang dekorasi
        const stars = document.getElementById('stars');

        for (let i = 0; i < 55; i++) {
            const star = document.createElement('span');

            star.className = 'star';
            star.textContent = Math.random() > 0.5 ? '✦' : '✧';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.fontSize = (8 + Math.random() * 15) + 'px';
            star.style.animationDelay = Math.random() * 3 + 's';

            stars.appendChild(star);
        }

        // Membuka amplop lalu menampilkan halaman ucapan
        let envelopeOpened = false;

       

    function openEnvelope() {
        if (envelopeOpened) return;

    envelopeOpened = true;

    const envelope = document.getElementById('envelopeButton');
    const intro = document.getElementById('intro');
    const birthday = document.getElementById('birthday');
    const music = document.getElementById('birthdayMusic');
    const musicButton = document.getElementById('musicButton');

    // Buka amplop
    envelope.classList.add('open');

    // Coba putar musik saat amplop diklik
    if (music) {
        music.volume = 0.7;

        music.play()
            .then(() => {
                if (musicButton) {
                    musicButton.textContent = '⏸ Jeda Musik';
                }
                console.log('Musik berhasil diputar.');
            })
            .catch((error) => {
                console.error('Musik gagal diputar:', error);
            });
    }

    // Tampilkan halaman ulang tahun
    setTimeout(() => {
        intro.classList.add('hide');
        birthday.classList.add('show');
        celebrate();
    }, 900);
}



        // Membuka atau menyembunyikan pesan rahasia
        function toggleMessage() {
            const message = document.getElementById('specialMessage');

            message.classList.toggle('show');

            if (message.classList.contains('show')) {
                message.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        }

        // Efek hujan emoji
        function celebrate() {
            const emojis = ['✨', '💖', '🌸', '🎉', '💕', '⭐'];

            for (let i = 0; i < 45; i++) {
                const item = document.createElement('span');

                item.className = 'confetti';
                item.textContent =
                    emojis[Math.floor(Math.random() * emojis.length)];

                item.style.left = Math.random() * 100 + 'vw';
                item.style.fontSize = (14 + Math.random() * 17) + 'px';
                item.style.animationDuration =
                    (2.5 + Math.random() * 3) + 's';

                document.body.appendChild(item);

                setTimeout(() => item.remove(), 6000);
            }
        }

        // Memutar dan menjeda musik
        async function toggleMusic() {
            const music = document.getElementById('birthdayMusic');
            const button = document.getElementById('musicButton');

            if (music.paused) {
                try {
                    await music.play();
                    button.textContent = '⏸ Jeda Musik';
                } catch (error) {
                    alert(
                        'Musik belum dapat diputar. ' +
                        'Periksa file public/music/lagu.mp3.'
                    );
                }
            } else {
                music.pause();
                button.textContent = '🎵 Putar Musik';
            }
        }

        
function toggleLoveLetter() {
    const letter = document.getElementById('loveLetter');
    const button = document.getElementById('letterOpenBtn');

    if (!letter || !button) return;

    const isOpen = letter.classList.toggle('show');

    button.textContent = isOpen
        ? '💌 Tutup Surat Cinta'
        : '💗 Buka Surat Cinta';

    if (isOpen) {
        letter.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
}


    // ===== ANIMASI HATI MELAYANG UNTUK YUNI =====
(function startFloatingHearts() {
    // Hormati pengaturan gerakan minimal di perangkat pengunjung
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const heartEmojis = ['💗', '💕', '💖', '💘', '💓', '❤️', '🤍'];
    const maxHearts = 18;

    function createFloatingHeart() {
        // Batasi jumlah hati agar website tetap ringan
        if (document.querySelectorAll('.floating-heart').length >= maxHearts) {
            return;
        }

        const heart = document.createElement('span');

        heart.className = 'floating-heart';
        heart.setAttribute('aria-hidden', 'true');

        // Pilih emoji hati secara acak
        heart.textContent =
            heartEmojis[Math.floor(Math.random() * heartEmojis.length)];

        // Posisi horizontal acak
        heart.style.left = Math.random() * 100 + 'vw';

        // Ukuran hati acak
        heart.style.fontSize = (14 + Math.random() * 20) + 'px';

        // Kecepatan naik berbeda-beda
        heart.style.animationDuration = (7 + Math.random() * 6) + 's';

        // Sedikit variasi transparansi
        heart.style.opacity = (0.5 + Math.random() * 0.5).toString();

        document.body.appendChild(heart);

        // Hapus hati setelah animasi selesai
        heart.addEventListener('animationend', function () {
            heart.remove();
        }, { once: true });
    }

    // Munculkan hati pertama
    createFloatingHeart();

    // Tambahkan hati secara berkala
    setInterval(createFloatingHeart, 650);
})();


    // ===== GALERI FOTO YUNI: LIHAT FOTO UKURAN BESAR =====

function openYuniPhoto(photo) {
    const lightbox = document.getElementById('yuniLightbox');
    const lightboxImage = document.getElementById('yuniLightboxImage');
    const lightboxCaption = document.getElementById('yuniLightboxCaption');

    if (!lightbox || !lightboxImage || !lightboxCaption) {
        return;
    }

    // Ambil foto yang diklik
    lightboxImage.src = photo.src;
    lightboxImage.alt = photo.alt;

    // Ambil caption dari bingkai polaroid
    const polaroid = photo.closest('.yuni-polaroid');
    const caption = polaroid.querySelector('.yuni-polaroid-caption');

    lightboxCaption.textContent = caption
        ? caption.textContent.trim()
        : 'Untuk Yuni, dengan penuh cinta ❤️';

    lightbox.classList.add('show');
    lightbox.setAttribute('aria-hidden', 'false');

    // Cegah halaman belakang ikut bergulir
    document.body.style.overflow = 'hidden';
}

function closeYuniPhoto(event, forceClose = false) {
    const lightbox = document.getElementById('yuniLightbox');

    if (!lightbox) return;

    // Tutup jika tombol X ditekan atau area gelap diklik
    if (
        forceClose ||
        event.target === lightbox
    ) {
        lightbox.classList.remove('show');
        lightbox.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';
    }
}

// Bisa menutup foto dengan tombol Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const lightbox = document.getElementById('yuniLightbox');

        if (lightbox && lightbox.classList.contains('show')) {
            lightbox.classList.remove('show');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    }
});
    </script>

    


<!-- MUSIK ULANG TAHUN YUNI -->
<audio id="birthdayMusic" loop preload="auto">
    <source src="{{ asset('music/lagu-ultah.mp3') }}" type="audio/mpeg">
    Browser kamu tidak mendukung pemutar audio.
</audio>




</body>
</html>
