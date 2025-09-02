<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <title>Kompaniya Xizmatlari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #121212;
        color: #f1f1f1;
        scroll-behavior: smooth;
    }

    .navbar {
        background-color: rgba(0, 0, 0, 0.8);
    }

    .hero {
        background: url('assets/img/bg-main.jpg') no-repeat center center/cover;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .hero h1 {
        font-size: 3rem;
        color: #fff;
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#hero">Kompaniya</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#about">Biz haqimizda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Xizmatlar</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Aloqa</a></li>
                    <li class="nav-item">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#shartnomaModal">
                            Shartnoma tuzish
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>