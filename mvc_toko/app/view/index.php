<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MVC Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f3f7, #c9d6ff);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 90px;
            color: #333;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: #ffffff;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 10px 40px;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            color: #1f3a93 !important;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .navbar-nav .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.4s ease;
            position: relative;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            display: block;
            margin-top: 5px;
            right: 0;
            background: #1f3a93;
            transition: width 0.4s ease;
            -webkit-transition: width 0.4s ease;
        }

        .navbar-nav .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
            left: 0;
            background: #0d6efd;
        }

        .navbar-nav .nav-link:hover,
        .nav-link.active {
            color: #1f3a93 !important;
            font-weight: 600;
        }

        .welcome-section {
            width: 90%;
            max-width: 1200px;
            margin-bottom: 30px;
            padding: 20px;
        }

        .welcome-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #1f3a93;
            margin-bottom: 5px;
        }

        .welcome-subtitle {
            font-size: 1rem;
            color: #555;
            margin-bottom: 20px;
        }
        
        #live-time {
            position: absolute; 
            top: 20px; 
            right: 20px;
            text-align: right;
            line-height: 1.2;
        }
        
        .welcome-section {
            position: relative; 
            padding-right: 200px; }


        #current-time {
            font-size: 2.2rem;
            font-weight: 700;
            color: #6c757d; 
            letter-spacing: 1px;
            display: block; 
        }

        #current-date {
            font-size: 1rem; 
            font-weight: 500;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .welcome-section {
                padding-right: 20px; 
                padding-bottom: 70px; 
                text-align: center;
            }

            #live-time {
                position: static; 
                margin-top: 15px;
                text-align: center;
            }
            
            #current-time {
                font-size: 1.8rem; 
            }

            #current-date {
                font-size: 0.9rem;
            }
        }

        .dashboard-card {
            border-radius: 12px;
            color: white;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 200px;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
        }

        .card-bottom {
            background: rgba(0, 0, 0, 0.15);
            padding: 10px 20px;
            text-align: center;
        }

        .card-count {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .card-label {
            font-size: 1rem;
            font-weight: 400;
        }

        .card-icon {
            font-size: 3rem;
            opacity: 0.8;
        }

        .bg-pelanggan {
            background: linear-gradient(45deg, #1e90ff, #0d6efd);
        }

        .bg-produk {
            background: linear-gradient(45deg, #ffc107, #ffa000);
        }

        .bg-transaksi {
            background: linear-gradient(45deg, #28a745, #1e7e34);
        }

        .card-bottom a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: block;
            transition: color 0.2s ease;
        }

        .card-bottom a:hover {
            color: #eeeeee;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">🛍️ MVC Toko Sembako </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=pelanggan">Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=transaksi">Transaksi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="welcome-section">
        
        <h1 class="welcome-title">Selamat Datang, Bosku!</h1>
        <p class="welcome-subtitle">Semoga harimu menyenangkan dan produktif!</p>
        
        <div id="live-time">
            <div id="current-time"></div>
            <div id="current-date"></div>
        </div>
    </div>

    <div class="container">
        <div class="row g-4 justify-content-center">
            <!-- Card 2: PRODUK -->
            <div class="col-md-4 col-sm-6">
                <a href="index.php?action=produk" class="card-link">
                    <div class="dashboard-card bg-produk">
                        <div class="card-top">
                            <div>
                                <div class="card-label">Produk</div>
                            </div>
                            <i class="fas fa-box-open card-icon"></i>
                        </div>
                        <div class="card-bottom">
                            Lihat Detail
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 1: PELANGGAN -->
            <div class="col-md-4 col-sm-6">
                <a href="index.php?action=pelanggan" class="card-link">
                    <div class="dashboard-card bg-pelanggan">
                        <div class="card-top">
                            <div>
                                <div class="card-label">Pelanggan</div>
                            </div>
                            <i class="fas fa-users card-icon"></i>
                        </div>
                        <div class="card-bottom">
                            Lihat Detail
                        </div>
                    </div>
                </a>
            </div>



            <!-- Card 3: TRANSAKSI -->
            <div class="col-md-4 col-sm-6">
                <a href="index.php?action=transaksi" class="card-link">
                    <div class="dashboard-card bg-transaksi">
                        <div class="card-top">
                            <div>
                                <div class="card-label">Transaksi</div>
                            </div>
                            <i class="fas fa-shopping-cart card-icon"></i>
                        </div>
                        <div class="card-bottom">
                            Lihat Detail
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function updateClock() {
            const now = new Date();
            
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            const timeString = now.toLocaleTimeString('id-ID', timeOptions);
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('id-ID', dateOptions);

            const currentTimeElement = document.getElementById('current-time');
            const currentDateElement = document.getElementById('current-date');

            if (currentTimeElement) {
                currentTimeElement.textContent = timeString;
            }
            if (currentDateElement) {
                currentDateElement.textContent = dateString;
            }
        }

        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>

</html>