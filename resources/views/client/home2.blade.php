<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentCars - Location de voitures</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Header / Navigation */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 80px;
            background: white;
            position: relative;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .logo-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #1e88e5, #64b5f6);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        nav {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-size: 16px;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #1e88e5;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .sign-in {
            background: transparent;
            border: none;
            color: #333;
            font-size: 16px;
            cursor: pointer;
            padding: 10px 20px;
        }

        .sign-up {
            background: #1e88e5;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .sign-up:hover {
            background: #1565c0;
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 90vh;
            padding: 80px 80px 120px;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.7) 40%, rgba(255, 255, 255, 0) 70%);
            z-index: 2;
            pointer-events: none;
        }

        /* Car Image */
        .car-image {
            position: absolute;
            left: 0;
            top: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            max-width: 550px;
        }

        .hero h1 {
            font-size: 64px;
            line-height: 1.2;
            color: #1a1a1a;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8);
        }

        .hero h1 .highlight {
            color: #1e88e5;
            position: relative;
        }

        .hero h1 .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            right: 0;
            height: 4px;
            background: #1e88e5;
        }

        .hero p {
            font-size: 18px;
            color: #333;
            margin-bottom: 40px;
            line-height: 1.6;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8);
        }

        .app-buttons {
            display: flex;
            gap: 15px;
        }

        .app-button {
            height: 50px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .app-button:hover {
            transform: translateY(-3px);
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }
        /* Search Box */
        .search-box {
            position: absolute;
            bottom: 40px;
            left: 80px;
            background: white;
            padding: 20px;
            border-radius: 50px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10;
            max-width: 400px;
        }

        .search-box input {
            border: none;
            outline: none;
            padding: 10px 20px;
            font-size: 16px;
            flex: 1;
            color: #333;
        }

        .search-box input::placeholder {
            color: #999;
        }

        .search-btn {
            background: #1e88e5;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            white-space: nowrap;
        }

        .search-btn:hover {
            background: #1565c0;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .car-image {
                width: 60%;
                right: -10%;
            }
        }

        @media (max-width: 968px) {
            header {
                padding: 20px 40px;
            }

            nav {
                gap: 20px;
            }

            .hero {
                padding: 60px 40px 200px;
            }

            .hero h1 {
                font-size: 48px;
            }

            .car-image {
                width: 100%;
                height: 100%;
                position: relative;
            }
                left: 40px;
                max-width: 350px;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
            }

            nav {
                flex-direction: column;
                gap: 15px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .car-image {
                position: relative;
                width: 100%;
                right: 0;
                top: 0;
                margin-top: 40px;
            }

            .search-box {
                position: relative;
                left: 20px;
                margin-top: 40px;
                max-width: 100%;
            }

            .app-buttons {
                flex-direction: column;
            }

            .cards-container {
                grid-template-columns: 1fr;
                padding: 60px 20px;
            }
        }

        /* Cars Section */
        .cars-section {
            padding: 80px 80px;
            background: #f8f9fa;
        }

        .section-title {
            text-align: center;
            font-size: 42px;
            color: #1a1a1a;
            margin-bottom: 50px;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .car-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .car-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .car-card-image {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .car-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .discount-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff5252;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .car-card-content {
            padding: 25px;
        }

        .car-brand {
            color: #1e88e5;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .car-model {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
        }

        .car-price {
            font-size: 32px;
            font-weight: 700;
            color: #1e88e5;
            margin-bottom: 20px;
        }

        .car-price span {
            font-size: 16px;
            color: #666;
            font-weight: 400;
        }

        .card-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-buy {
            flex: 1;
            background: #1e88e5;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-buy:hover {
            background: #1565c0;
        }

        .btn-details {
            flex: 1;
            background: transparent;
            color: #1e88e5;
            border: 2px solid #1e88e5;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-details:hover {
            background: #1e88e5;
            color: white;
        }

        /* Footer Section */
        footer {
            background: #1a1a1a;
            color: #fff;
            padding: 60px 80px 30px;
        }

        /* Search Results Section */
        .search-results-section {
            padding: 80px 80px;
            background: #fff;
            display: none;
        }

        .search-results-section.active {
            display: block;
        }

        .search-results-header {
            margin-bottom: 40px;
        }

        .search-results-header h2 {
            font-size: 36px;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .search-results-count {
            color: #666;
            font-size: 16px;
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
        }

        .no-results h3 {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
        }

        .no-results p {
            color: #666;
            font-size: 16px;
        }

        @media (max-width: 968px) {
            .search-results-section {
                padding: 60px 40px;
            }
        }

        @media (max-width: 768px) {
            .search-results-section {
                padding: 40px 20px;
            }

            .search-results-header h2 {
                font-size: 28px;
            }
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #fff;
        }

        .footer-column p {
            color: #999;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column ul li a {
            color: #999;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-column ul li a:hover {
            color: #1e88e5;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: background 0.3s;
        }

        .social-links a:hover {
            background: #1e88e5;
        }

        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 30px;
            text-align: center;
            color: #999;
            font-size: 14px;
        }

        @media (max-width: 968px) {
            footer {
                padding: 50px 40px 30px;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            footer {
                padding: 40px 20px 30px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <div class="logo-icon">▷</div>
            RENTCARS
        </div>
        <nav>
            <a href="{{ route('client.home') }}">Home</a>
            @auth
                <a href="{{ route('cars.create') }}">Add Car</a>
            @endauth
            <a href="#deals">Rental deals</a>
            <a href="#why">Why choose us</a>
        </nav>
        <div class="auth-buttons">
            @auth
                <form action="{{ route('client.logout') }}" method="POST">
                    @csrf
                    <button class="sign-up">Log out</button>
                </form>
            @else
                <a href="{{ route('client.login') }}" class="sign-in">Log in</a>
                <a href="{{ route('client.register') }}" class="sign-up">Sign up</a>
            @endauth
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>
                Find, book and<br>
                rent a car <span class="highlight">Easily</span>
            </h1>
            <p>
                Get a car wherever and whenever you need it with your IOS and Android device.
            </p>
            <!--<div class="app-buttons">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" 
                     alt="Get it on Google Play" class="app-button">
                <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" 
                     alt="Download on App Store" class="app-button">
            </div>-->
        </div>

        <div class="car-image">
            <img src="Image/Porsche_GT3_Blue_Coupe_540586_1280x720.jpg" 
                 alt="Blue Porsche">
        </div>

        <form action="{{ route('cars.search') }}" method="GET">
            <div class="search-box">
                <input type="text" name="search" value="{{ request('search') }}" id="searchInput" placeholder="Search...">
                <button type="submit" class="search-btn">Search</button>
            </div>
        </form>
    </section>

    <!-- Search Results Section (Hidden by default) -->
    @if(request('search'))
        <section class="search-results-section" id="searchResultsSection">
            <div class="search-results-header">
                <div class="results-count" id="resultsCount">
                    Found {{ $cars->count() }} car{{ $cars->count() > 1 ? 's' : '' }}
                </div>
                <!-- <a href="{{ route('home') }}" class="clear-search-btn">Clear Search</a> -->
            </div>
            @if($cars->count() > 0)
                <div class="cards-container" id="searchResultsContainer">
                    @foreach($cars as $car)
                        <div class="car-card">
                            <div class="car-card-image">
                                <a href="{{ route('cars.show', $car->id_car) }}" class="view-details-icon" title="View Details">👁️</a>
                                <img src="{{ asset('Image/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}">
                                @if($car->discount > 0)
                                    <div class="discount-badge">-{{ intval($car->discount) }}%</div>
                                @endif
                            </div>
                            <div class="car-card-content">
                                <div class="car-brand">{{ $car->brand }}</div>
                                <div class="car-model">{{ $car->model }}</div>
                                <div class="car-price">
                                    @if($car->price)
                                        ${{ number_format($car->price, 2) }} <span>/ day</span>
                                    @else
                                        Prix non disponible
                                    @endif
                                </div>
                                @auth
                                    @if(Auth::id() === $car->user_id)
                                        <div class="card-buttons">
                                            <form action="{{ route('cars.destroy', $car->id_car) }}" method="POST" style="flex: 1;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette voiture?')">Delete</button>
                                            </form>
                                            <button class="btn-update" onclick="window.location.href='{{ route('cars.edit', $car->id_car) }}'">Update</button>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- </div> -->
                <div class="no-results" id="noResults">
                    No cars found matching "{{ request('search') }}"
                </div>
            @endif
        </section>
    @endif

    <!-- Cars Section -->
    <section class="cars-section">
        <h2 class="section-title">Available Cars</h2>
        @if($cars->count() > 0)
            <div class="cards-container">
                @foreach($cars as $car)
                    <div class="car-card">
                        <div class="car-card-image">
                            <img src="{{ asset('Image/' . $car->image) }}" alt="{{ $car->Marque }}">
                            @if($car->discount > 0)
                               <div class="discount-badge">-{{ floor($car->discount) }}%</div>
                            @endif
                        </div>
                        <div class="car-card-content">
                            <div class="car-brand">{{ $car->brand }}</div>
                            <div class="car-model">{{ $car->model }}</div>
                            <div class="car-price">${{ number_format($car->price, 2) }} <span>/ day</span></div>
                            <div class="card-buttons">
                                @if(Auth::guard('client')->check())
                                    <form method="POST" action="{{ route('client.checkout', $car->id_car) }}">
                                        @csrf
                                        <button type="submit" class="btn-buy">Rent Now</button>
                                    </form>
                                @else
                                    <a href="{{ route('client.login') }}" class="btn-buy"
                                    style="display:block;text-align:center;text-decoration:none;">
                                        Rent Now
                                    </a>
                                @endif
                                <button class="btn-details">Details</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-cars">
                <p>Aucune voiture disponible pour le moment.</p>
            </div>
        @endif
    </section>

    <!-- Footer Section -->
    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>RENTCARS</h3>
                <p>Your trusted partner for car rentals. Get a car wherever and whenever you need it with ease and convenience.</p>
                <div class="social-links">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Twitter">𝕏</a>
                    <a href="#" title="Instagram">📷</a>
                    <a href="#" title="LinkedIn">in</a>
                </div>
            </div>

            <div class="footer-column">
                <h3>Company</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Partners</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Become a Renter</a></li>
                    <li><a href="#">Rental Deals</a></li>
                    <li><a href="#">How it Works</a></li>
                    <li><a href="#">Why Choose Us</a></li>
                    <li><a href="#">Locations</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 RentCars. All rights reserved.</p>
        </div>
    </footer>


</body>
</html>